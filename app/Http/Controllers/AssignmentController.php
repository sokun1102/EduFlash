<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    /**
     * Hiển thị chi tiết bài tập và form nộp bài.
     */
    public function show(Assignment $assignment, Request $request): View
    {
        $assignment->load(['lesson.course', 'submissions.user']);

        $user = $request->user();

        $userSubmission = null;

        if ($user !== null) {
            $userSubmission = $assignment->submissions()
                ->where('user_id', $user->id)
                ->latest('submitted_at')
                ->first();
        }

        return view('assignments.show', [
            'assignment' => $assignment,
            'course' => $assignment->lesson?->course,
            'userSubmission' => $userSubmission,
        ]);
    }
}

