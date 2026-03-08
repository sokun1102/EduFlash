@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="surface-card h-100" style="background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); border-color: #bfdbfe;">
                <div class="small text-primary fw-semibold mb-1">Tổng khóa học đã đăng ký</div>
                <div class="display-6 fw-bold text-primary">{{ $enrolledCourses->count() }}</div>
                <div class="small text-secondary">Tiếp tục học để hoàn thành lộ trình.</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="surface-card h-100" style="background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%); border-color: #bbf7d0;">
                <div class="small text-success fw-semibold mb-1">Quiz đã thực hiện</div>
                <div class="display-6 fw-bold text-success">{{ $recentAttempts->count() }}</div>
                <div class="small text-secondary">Làm quiz thường xuyên để ôn luyện.</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="surface-card h-100" style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border-color: #fde68a;">
                <div class="small text-warning-emphasis fw-semibold mb-1">Bài tập đã nộp</div>
                <div class="display-6 fw-bold text-warning-emphasis">{{ $recentSubmissions->count() }}</div>
                <div class="small text-secondary">Giữ thói quen nộp bài đúng hạn.</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <h2 class="h5 mb-3">Khóa học của tôi</h2>

            @if ($enrolledCourses->isEmpty())
                <p class="text-muted">Bạn chưa đăng ký khóa học nào.</p>
            @else
                <div class="d-grid gap-3">
                    @foreach ($enrolledCourses as $course)
                        <div class="surface-card">
                            <div class="fw-semibold mb-1">{{ $course->title }}</div>
                            <div class="text-muted small mb-2">
                                {{ $course->lessons_count }} bài học • {{ $course->quizzes_count }} quiz
                            </div>
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-primary rounded-pill">
                                Vào học
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <h2 class="h5 mb-3">Lần làm quiz gần đây</h2>

            @if ($recentAttempts->isEmpty())
                <p class="text-muted">Chưa có lần làm quiz nào.</p>
            @else
                <div class="d-grid gap-3">
                    @foreach ($recentAttempts as $attempt)
                        <div class="surface-card">
                            <div class="fw-semibold">
                                {{ $attempt->quiz?->title }}
                            </div>
                            <div class="text-muted small">
                                Khóa học: {{ $attempt->quiz?->course?->title }}
                            </div>
                            <div class="mt-2 d-flex justify-content-between align-items-center">
                                <span>
                                    Điểm: <strong>{{ $attempt->score }}%</strong>
                                </span>
                                <span class="text-muted small">
                                    {{ $attempt->finished_at?->format('d/m/Y H:i') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="col-lg-4">
            <h2 class="h5 mb-3">Bài nộp gần đây</h2>

            @if ($recentSubmissions->isEmpty())
                <p class="text-muted">Chưa có bài nộp nào.</p>
            @else
                <div class="d-grid gap-3">
                    @foreach ($recentSubmissions as $submission)
                        <div class="surface-card">
                            <div class="fw-semibold">
                                {{ $submission->assignment?->title }}
                            </div>
                            <div class="text-muted small">
                                Khóa học: {{ $submission->assignment?->lesson?->course?->title }}
                            </div>
                            <div class="text-muted small mt-1">
                                Nộp lúc: {{ $submission->submitted_at?->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection

