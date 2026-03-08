@extends('layouts.app')

@section('title', $course->title)

@section('content')
    @php
        $levelLabel = match($course->level ?? 'beginner') {
            'advanced' => 'Nâng cao',
            'intermediate' => 'Trung cấp',
            default => 'Cơ bản',
        };
        $assignmentCount = $course->lessons->sum(fn ($lesson) => $lesson->assignments->count());
    @endphp

    <style>
        .course-hero {
            border: 1px solid #bfdbfe;
            border-radius: 18px;
            background: linear-gradient(135deg, #eff6ff 0%, #e0f2fe 100%);
            padding: 20px;
        }
        .course-stat {
            background: #fff;
            border: 1px solid #dbeafe;
            border-radius: 14px;
            padding: 14px;
        }
        .course-section {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px;
        }
        .lesson-card {
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px;
            background: #f8fafc;
        }
        .lesson-order {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
        }
        .assignment-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border: 1px solid #cbd5e1;
            border-radius: 999px;
            background: #fff;
            text-decoration: none;
            color: #0f172a;
            font-size: 0.82rem;
        }
        .quiz-card {
            border: 1px solid #dbeafe;
            border-radius: 14px;
            padding: 14px;
            background: #f8fbff;
        }
    </style>

    <div class="course-hero mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="badge text-bg-light border">Cấp độ: {{ $levelLabel }}</span>
                    <span class="badge text-bg-light border">{{ $course->quizzes->count() }} quiz</span>
                </div>
                <h1 class="h4 mb-1">{{ $course->title }}</h1>
                <p class="text-secondary mb-0">{{ $course->description }}</p>
            </div>
            <form action="{{ route('courses.enroll', $course) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary px-4">Đăng ký khóa học</button>
            </form>
        </div>
        <div class="row g-2">
            <div class="col-md-4">
                <div class="course-stat">
                    <div class="small text-secondary">Tổng bài học</div>
                    <div class="h5 mb-0">{{ $course->lessons->count() }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="course-stat">
                    <div class="small text-secondary">Bài tập</div>
                    <div class="h5 mb-0">{{ $assignmentCount }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="course-stat">
                    <div class="small text-secondary">Quiz</div>
                    <div class="h5 mb-0">{{ $course->quizzes->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="course-section mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Lộ trình bài học</h2>
                    <span class="small text-secondary">{{ $course->lessons->count() }} bài</span>
                </div>
                @if ($course->lessons->isEmpty())
                    <p class="text-muted mb-0">Chưa có bài học nào.</p>
                @else
                    <div class="d-grid gap-2">
                        @foreach ($course->lessons as $lesson)
                            <div class="lesson-card">
                                <div class="d-flex gap-2 align-items-start">
                                    <span class="lesson-order">{{ $loop->iteration }}</span>
                                    <div class="w-100">
                                        <div class="fw-semibold">{{ $lesson->title }}</div>
                                        <div class="small text-secondary mb-2">{{ \Illuminate\Support\Str::limit($lesson->content, 130) }}</div>

                                        @if ($lesson->assignments->isNotEmpty())
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach ($lesson->assignments as $assignment)
                                                    <a href="{{ route('assignments.show', $assignment) }}" class="assignment-link">
                                                        Assignment: {{ $assignment->title }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="course-section">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 mb-0">Bài quiz trong khóa học</h2>
                    <span class="small text-secondary">{{ $course->quizzes->count() }} quiz</span>
                </div>
                @if ($course->quizzes->isEmpty())
                    <p class="text-muted mb-0">Chưa có quiz nào.</p>
                @else
                    <div class="row g-2">
                        @foreach ($course->quizzes as $quiz)
                            <div class="col-md-6">
                                <div class="quiz-card h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="fw-semibold mb-1">{{ $quiz->title }}</div>
                                        <div class="small text-secondary mb-2">{{ $quiz->description ?: 'Kiểm tra mức độ nắm bài của bạn.' }}</div>
                                    </div>
                                    <a href="{{ route('quizzes.show', $quiz) }}" class="btn btn-outline-primary btn-sm mt-2">Làm quiz</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="course-section mb-3">
                <h6 class="mb-2">Mục tiêu khóa học</h6>
                <p class="small text-secondary mb-0">Hoàn thành bài học theo thứ tự, nộp đủ assignment và làm quiz cuối mỗi phần để cải thiện độ chính xác.</p>
            </div>
            <div class="course-section">
                <h6 class="mb-2">Gợi ý học nhanh</h6>
                <ul class="small text-secondary ps-3 mb-0">
                    <li>Học 1-2 bài mỗi ngày.</li>
                    <li>Làm quiz ngay sau khi học xong phần đó.</li>
                    <li>Nộp assignment trước hạn để tăng điểm tích lũy.</li>
                </ul>
            </div>
        </div>
    </div>
@endsection

