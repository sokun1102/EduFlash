<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    private const MIN_QUIZ_DURATION_SECONDS = 300;
    private const SECONDS_PER_QUESTION = 90;
    private const SUBMIT_GRACE_SECONDS = 5;

    /**
     * Tính thời lượng làm bài theo số câu hỏi.
     */
    private function getQuizDurationSeconds(Quiz $quiz): int
    {
        return max(
            self::MIN_QUIZ_DURATION_SECONDS,
            $quiz->questions->count() * self::SECONDS_PER_QUESTION
        );
    }

    /**
     * Hiển thị form làm quiz với danh sách câu hỏi và đáp án.
     */
    public function show(Quiz $quiz): View
    {
        $quiz->load(['questions.options', 'course']);
        $durationSeconds = $this->getQuizDurationSeconds($quiz);
        $startedKey = 'quiz_started_at_' . $quiz->id;
        $deadlineKey = 'quiz_deadline_at_' . $quiz->id;

        $startedAtRaw = session($startedKey);
        $deadlineAtRaw = session($deadlineKey);
        $now = now();

        $startedAt = $startedAtRaw ? Carbon::parse($startedAtRaw) : null;
        $deadlineAt = $deadlineAtRaw ? Carbon::parse($deadlineAtRaw) : null;

        if ($startedAt === null || $deadlineAt === null || $deadlineAt->lessThanOrEqualTo($now)) {
            $startedAt = $now;
            $deadlineAt = $now->copy()->addSeconds($durationSeconds);
            session([
                $startedKey => $startedAt->toDateTimeString(),
                $deadlineKey => $deadlineAt->toDateTimeString(),
            ]);
        }

        return view('quizzes.show', compact('quiz', 'deadlineAt', 'durationSeconds'));
    }

    /**
     * Nhận bài làm quiz, chấm điểm và lưu kết quả.
     */
    public function submit(Request $request, Quiz $quiz): RedirectResponse
    {
        $user = $request->user();

        if ($user === null) {
            return redirect()->route('quizzes.show', $quiz)
                ->with('error', 'Bạn cần đăng nhập để làm quiz.');
        }

        $quiz->load('questions.options');

        $data = $request->input('answers', []);

        $correctCount = 0;
        $totalQuestions = $quiz->questions->count();

        $startedAtRaw = $request->session()->get('quiz_started_at_' . $quiz->id);
        $deadlineAtRaw = $request->session()->get('quiz_deadline_at_' . $quiz->id);
        $startedAt = $startedAtRaw ? Carbon::parse($startedAtRaw) : now();
        $durationSeconds = $this->getQuizDurationSeconds($quiz);
        $deadlineAt = $deadlineAtRaw ? Carbon::parse($deadlineAtRaw) : $startedAt->copy()->addSeconds($durationSeconds);
        $actualFinishedAt = now();
        $timedOut = $actualFinishedAt->greaterThan($deadlineAt->copy()->addSeconds(self::SUBMIT_GRACE_SECONDS));
        $finishedAt = $timedOut ? $deadlineAt : $actualFinishedAt;

        $attempt = QuizAttempt::create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'score' => 0,
            'started_at' => $startedAt,
            'finished_at' => $finishedAt,
        ]);

        foreach ($quiz->questions as $question) {
            $selectedOptionId = $data[$question->id] ?? null;

            if ($selectedOptionId === null) {
                continue;
            }

            $option = $question->options->firstWhere('id', (int) $selectedOptionId);
            if ($option === null) {
                continue;
            }

            $isCorrect = (bool) $option->is_correct;

            if ($isCorrect) {
                $correctCount++;
            }

            QuizAnswer::create([
                'quiz_attempt_id' => $attempt->id,
                'question_id' => $question->id,
                'option_id' => $option->id,
                'is_correct' => $isCorrect,
            ]);
        }

        if ($totalQuestions > 0) {
            $score = (int) round(($correctCount / $totalQuestions) * 100);
        } else {
            $score = 0;
        }

        $attempt->update([
            'score' => $score,
            'finished_at' => $finishedAt,
        ]);
        $request->session()->forget('quiz_started_at_' . $quiz->id);
        $request->session()->forget('quiz_deadline_at_' . $quiz->id);

        $message = 'Bạn đã nộp bài quiz. Điểm: ' . $score . '%.';
        if ($timedOut) {
            $message = 'Hết giờ làm bài. Hệ thống tự chốt bài. Điểm: ' . $score . '%.';
        }

        return redirect()
            ->route('quizzes.result', $attempt)
            ->with('success', $message);
    }

    /**
     * Hiển thị kết quả một lần làm quiz.
     */
    public function result(QuizAttempt $attempt): View
    {
        $attempt->load(['quiz.course', 'answers.question', 'answers.option']);

        return view('quizzes.result', [
            'attempt' => $attempt,
            'quiz' => $attempt->quiz,
        ]);
    }
}

