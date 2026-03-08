<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\QuizAnswer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    /**
     * Hiển thị danh sách khóa học.
     */
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));

        $categoryKeywordMap = [
            'ngôn ngữ' => ['toeic', 'english', 'vocabulary', 'ngôn ngữ', 'language', 'reading', 'listening'],
            'thiết kế' => ['design', 'ui', 'ux', 'wireframe', 'prototype', 'typography'],
            'khoa học' => ['science', 'biology', 'calculus', 'data analysis', 'python', 'khoa học'],
            'lập trình' => ['laravel', 'react', 'mysql', 'coding', 'code', 'lập trình', 'php'],
        ];

        $normalizedKeyword = mb_strtolower($keyword);
        $expandedTerms = [$keyword];

        if ($normalizedKeyword !== '' && isset($categoryKeywordMap[$normalizedKeyword])) {
            $expandedTerms = $categoryKeywordMap[$normalizedKeyword];
        }

        $query = Course::withCount(['lessons', 'quizzes', 'questions'])
            ->when($keyword !== '', function ($query) use ($expandedTerms) {
                $query->where(function ($subQuery) use ($expandedTerms) {
                    foreach ($expandedTerms as $term) {
                        $subQuery->orWhere('title', 'like', '%' . $term . '%')
                            ->orWhere('description', 'like', '%' . $term . '%');
                    }
                });
            });

        $statsCourses = (clone $query)->get();
        $courseIds = $statsCourses->pluck('id');

        $totalCards = (int) $statsCourses->sum('questions_count');
        $masteryRate = 0;
        $reviewsDue = 0;
        $progressByCourse = [];

        if ($request->user()) {
            $user = $request->user();

            $correctAnswers = QuizAnswer::query()
                ->where('is_correct', true)
                ->whereHas('attempt', function ($attemptQuery) use ($user, $courseIds) {
                    $attemptQuery->where('user_id', $user->id)
                        ->whereHas('quiz', function ($quizQuery) use ($courseIds) {
                            $quizQuery->whereIn('course_id', $courseIds);
                        });
                })
                ->count();

            $totalAnswers = QuizAnswer::query()
                ->whereHas('attempt', function ($attemptQuery) use ($user, $courseIds) {
                    $attemptQuery->where('user_id', $user->id)
                        ->whereHas('quiz', function ($quizQuery) use ($courseIds) {
                            $quizQuery->whereIn('course_id', $courseIds);
                        });
                })
                ->count();

            $masteryRate = $totalAnswers > 0 ? (int) round(($correctAnswers / $totalAnswers) * 100) : 0;

            $answeredQuestionsCount = QuizAnswer::query()
                ->whereHas('attempt', function ($attemptQuery) use ($user, $courseIds) {
                    $attemptQuery->where('user_id', $user->id)
                        ->whereHas('quiz', function ($quizQuery) use ($courseIds) {
                            $quizQuery->whereIn('course_id', $courseIds);
                        });
                })
                ->distinct()
                ->count('question_id');

            $reviewsDue = max(0, $totalCards - $answeredQuestionsCount);

            $attemptsByCourse = $user->quizAttempts()
                ->whereHas('quiz', function ($quizQuery) use ($courseIds) {
                    $quizQuery->whereIn('course_id', $courseIds);
                })
                ->with('quiz:id,course_id')
                ->get()
                ->groupBy(fn ($attempt) => $attempt->quiz?->course_id);

            foreach ($attemptsByCourse as $courseId => $attempts) {
                $progressByCourse[$courseId] = (int) round((float) $attempts->avg('score'));
            }
        }

        $courses = $query
            ->paginate(9)
            ->withQueryString();

        return view('courses.index', compact(
            'courses',
            'keyword',
            'totalCards',
            'masteryRate',
            'reviewsDue',
            'progressByCourse',
        ));
    }

    /**
     * Hiển thị chi tiết một khóa học.
     */
    public function show(Course $course): View
    {
        $course->load(['lessons.assignments', 'quizzes']);

        return view('courses.show', compact('course'));
    }

    /**
     * Đăng ký (enroll) vào khóa học cho user đang đăng nhập.
     */
    public function enroll(Request $request, Course $course): RedirectResponse
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->route('courses.show', $course)
                ->with('error', 'Bạn cần đăng nhập để đăng ký khóa học.');
        }

        $user->courses()->syncWithoutDetaching([$course->id]);

        return redirect()->route('courses.show', $course)
            ->with('success', 'Đăng ký khóa học thành công.');
    }
}

