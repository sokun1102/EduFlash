@extends('layouts.app')

@section('title', 'Làm quiz: ' . $quiz->title)

@section('content')
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h4 mb-1">{{ $quiz->title }}</h1>
            @if ($quiz->course)
                <p class="text-muted small mb-0">
                    Khóa học: {{ $quiz->course->title }}
                </p>
            @endif
        </div>
        <div class="text-end">
            <div class="small text-muted">Thời gian còn lại</div>
            <div class="fw-semibold text-danger" id="quiz-timer">--:--</div>
            <div class="small text-muted mt-2">Tiến độ quiz</div>
            <div class="progress" style="width: 180px; height: 6px;">
                <div class="progress-bar bg-primary" style="width: 0%;"></div>
            </div>
        </div>
    </div>

    @if ($quiz->description)
        <p class="mb-4">{{ $quiz->description }}</p>
    @endif

    @if ($quiz->questions->isEmpty())
        <div class="alert alert-info">
            Quiz này chưa có câu hỏi.
        </div>
    @else
        <form action="{{ route('quizzes.submit', $quiz) }}" method="POST" id="quiz-form">
            @csrf

            @foreach ($quiz->questions as $index => $question)
                <div class="mb-4 p-4 rounded-4 border bg-light">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="fw-semibold">
                            Câu {{ $index + 1 }} · {{ $question->content }}
                        </div>
                    </div>

                    <div class="row g-3">
                        @foreach ($question->options as $option)
                            <div class="col-md-6">
                                <label class="w-100">
                                    <input
                                        class="btn-check"
                                        type="radio"
                                        name="answers[{{ $question->id }}]"
                                        id="q{{ $question->id }}_opt{{ $option->id }}"
                                        value="{{ $option->id }}"
                                    >
                                    <div class="btn btn-outline-primary w-100 text-start">
                                        {{ $option->content }}
                                    </div>
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-primary px-4">
                    Nộp bài
                </button>
            </div>
        </form>

        <script>
            (function () {
                const form = document.getElementById('quiz-form');
                const timerEl = document.getElementById('quiz-timer');
                const deadline = new Date(@json($deadlineAt->toIso8601String())).getTime();
                let submittedByTimer = false;

                function formatTime(totalSeconds) {
                    const mins = Math.floor(totalSeconds / 60);
                    const secs = totalSeconds % 60;
                    return String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
                }

                function tick() {
                    const now = Date.now();
                    const diffSeconds = Math.max(0, Math.floor((deadline - now) / 1000));
                    timerEl.textContent = formatTime(diffSeconds);

                    if (diffSeconds <= 60) {
                        timerEl.classList.add('text-danger');
                    }

                    if (diffSeconds === 0 && !submittedByTimer) {
                        submittedByTimer = true;
                        form.submit();
                    }
                }

                tick();
                setInterval(tick, 1000);
            })();
        </script>
    @endif
@endsection

