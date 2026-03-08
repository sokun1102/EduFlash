<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Trang tổng quan cho học viên.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        $enrolledCourses = $user->courses()
            ->withCount(['lessons', 'quizzes'])
            ->orderBy('title')
            ->get();

        $recentAttempts = $user->quizAttempts()
            ->with('quiz.course')
            ->latest()
            ->limit(5)
            ->get();

        $recentSubmissions = $user->submissions()
            ->with('assignment.lesson.course')
            ->latest('submitted_at')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'enrolledCourses',
            'recentAttempts',
            'recentSubmissions',
        ));
    }
}

