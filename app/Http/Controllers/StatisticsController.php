<?php

namespace App\Http\Controllers;

use App\Models\QuizAnswer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatisticsController extends Controller
{
    /**
     * Trang thống kê học tập.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $enrolledCourses = $user->courses()->withCount(['lessons', 'quizzes'])->get();
        $attempts = $user->quizAttempts()
            ->with(['quiz.course'])
            ->withCount('answers')
            ->get();

        $submissions = $user->submissions()->get();

        $totalCards = (int) $attempts->sum('answers_count');
        $masteredCards = QuizAnswer::query()
            ->whereHas('attempt', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('is_correct', true)
            ->count();

        $averageAccuracy = (int) round((float) ($attempts->avg('score') ?? 0));
        $submissionCount = (int) $submissions->count();
        $learningPoints = (int) (($masteredCards * 10) + ($submissionCount * 25));

        $days = collect(range(6, 0))->map(function ($offset) {
            return now()->subDays($offset)->startOfDay();
        });

        $weeklyStudy = $days->map(function ($day) use ($attempts, $submissions) {
            $attemptCount = $attempts->filter(function ($attempt) use ($day) {
                return optional($attempt->finished_at)->isSameDay($day);
            })->count();

            $attemptMinutes = $attempts->filter(function ($attempt) use ($day) {
                return optional($attempt->finished_at)->isSameDay($day);
            })->sum(function ($attempt) {
                if ($attempt->started_at && $attempt->finished_at) {
                    return max(0, $attempt->started_at->diffInMinutes($attempt->finished_at));
                }

                return 0;
            });

            $submissionCount = $submissions->filter(function ($submission) use ($day) {
                return optional($submission->submitted_at)->isSameDay($day);
            })->count();

            // Submission chưa có tracking thời gian, dùng 0 phút thực tế.
            $minutes = (int) $attemptMinutes;

            return [
                'label' => ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'][$day->dayOfWeekIso - 1],
                'minutes' => $minutes,
                'activities' => $attemptCount + $submissionCount,
                'date' => $day->toDateString(),
            ];
        });

        $monthStart = now()->startOfMonth();
        $monthEnd = now()->endOfMonth();
        $today = now()->startOfDay();

        $leadingEmptyCells = $monthStart->dayOfWeekIso - 1; // T2 là cột đầu.
        $heatmapDays = collect();

        for ($i = 0; $i < $leadingEmptyCells; $i++) {
            $heatmapDays->push([
                'is_padding' => true,
                'level' => 0,
                'activity_count' => 0,
                'date' => null,
            ]);
        }

        for ($dayNumber = 1; $dayNumber <= $monthStart->daysInMonth; $dayNumber++) {
            $day = $monthStart->copy()->day($dayNumber)->startOfDay();
            $isFuture = $day->greaterThan($today);

            $attemptCount = $attempts->filter(function ($attempt) use ($day) {
                return optional($attempt->finished_at)->isSameDay($day);
            })->count();

            $submissionCount = $submissions->filter(function ($submission) use ($day) {
                return optional($submission->submitted_at)->isSameDay($day);
            })->count();

            $activityCount = $attemptCount + $submissionCount;
            $level = match (true) {
                $activityCount >= 6 => 4,
                $activityCount >= 4 => 3,
                $activityCount >= 2 => 2,
                $activityCount >= 1 => 1,
                default => 0,
            };

            $heatmapDays->push([
                'is_padding' => false,
                'is_future' => $isFuture,
                'level' => $isFuture ? 0 : $level,
                'activity_count' => $isFuture ? 0 : $activityCount,
                'date' => $day->toDateString(),
            ]);
        }

        $heatmapMonthLabel = 'Tháng ' . $monthStart->format('m/Y');
        $heatmapDateRange = $monthStart->format('d/m/Y') . ' - ' . $monthEnd->format('d/m/Y');

        $todayMinutes = (int) ($weeklyStudy->last()['minutes'] ?? 0);
        $dailyGoal = 60;

        $monthlyDays = collect(range(29, 0))->map(function ($offset) {
            return now()->subDays($offset)->startOfDay();
        });
        $monthlyTotalMinutes = $monthlyDays->sum(function ($day) use ($attempts) {
            return $attempts->filter(function ($attempt) use ($day) {
                return optional($attempt->finished_at)->isSameDay($day);
            })->sum(function ($attempt) {
                if ($attempt->started_at && $attempt->finished_at) {
                    return max(0, $attempt->started_at->diffInMinutes($attempt->finished_at));
                }

                return 0;
            });
        });
        $monthlyAvg = (int) round($monthlyTotalMinutes / 30);

        $subjectMastery = $enrolledCourses->map(function ($course) use ($attempts) {
            $courseAttempts = $attempts->filter(function ($attempt) use ($course) {
                return optional(optional($attempt->quiz)->course)->id === $course->id;
            });

            $progress = (int) round((float) ($courseAttempts->avg('score') ?? 0));
            $cards = (int) $courseAttempts->sum('answers_count');

            $color = match (true) {
                $progress >= 80 => 'primary',
                $progress >= 60 => 'success',
                $progress >= 40 => 'warning',
                default => 'secondary',
            };

            return [
                'title' => $course->title,
                'progress' => $progress,
                'cards' => $cards,
                'color' => $color,
            ];
        })->sortByDesc('progress')->values();

        return view('statistics.index', [
            'totalCards' => $totalCards,
            'masteredCards' => $masteredCards,
            'submissionCount' => $submissionCount,
            'learningPoints' => $learningPoints,
            'studyStreak' => $user->streak_count ?? 0,
            'averageAccuracy' => $averageAccuracy,
            'weeklyStudy' => $weeklyStudy,
            'heatmapDays' => $heatmapDays,
            'heatmapMonthLabel' => $heatmapMonthLabel,
            'heatmapDateRange' => $heatmapDateRange,
            'dailyGoal' => $dailyGoal,
            'todayMinutes' => $todayMinutes,
            'monthlyAvg' => $monthlyAvg,
            'subjectMastery' => $subjectMastery,
        ]);
    }
}

