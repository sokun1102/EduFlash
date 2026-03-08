<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Question;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Trang chủ (landing).
     */
    public function index(): View
    {
        $featuredCourses = Course::withCount(['lessons', 'quizzes'])
            ->where('status', 'published')
            ->latest()
            ->take(6)
            ->get();

        $totalUsers = User::count();
        $totalCards = (int) Course::withCount('questions')->get()->sum('questions_count');
        $averageAccuracy = (int) round((float) (QuizAttempt::avg('score') ?? 0));

        $totalAnswers = QuizAnswer::count();
        $correctAnswers = QuizAnswer::where('is_correct', true)->count();
        $satisfactionRate = $totalAnswers > 0
            ? (int) round(($correctAnswers / $totalAnswers) * 100)
            : 0;

        $heroQuestion = Question::query()
            ->whereHas('quiz.course', function ($query) {
                $query->where('status', 'published');
            })
            ->with('quiz.course')
            ->latest()
            ->first();

        return view('home.index', compact(
            'featuredCourses',
            'totalUsers',
            'totalCards',
            'averageAccuracy',
            'satisfactionRate',
            'heroQuestion',
        ));
    }
}
