<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Submission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    /**
     * Lưu bài nộp cho một bài tập.
     */
    public function store(Request $request, Assignment $assignment): RedirectResponse
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()
                ->route('assignments.show', $assignment)
                ->with('error', 'Bạn cần đăng nhập để nộp bài.');
        }

        $data = $request->validate([
            'content' => ['required', 'string'],
            'attachment' => ['nullable', 'file', 'max:5120'],
        ]);

        $filePath = null;

        if ($request->hasFile('attachment')) {
            $filePath = $request->file('attachment')->store('submissions', 'public');
        }

        Submission::create([
            'assignment_id' => $assignment->id,
            'user_id' => $user->id,
            'content' => $data['content'],
            'file_path' => $filePath,
            'submitted_at' => now(),
        ]);

        return redirect()
            ->route('assignments.show', $assignment)
            ->with('success', 'Nộp bài thành công.');
    }
}

