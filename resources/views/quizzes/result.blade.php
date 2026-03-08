@extends('layouts.app')

@section('title', 'Kết quả quiz')

@section('content')
    <h1 class="h3 mb-3">
        Kết quả quiz: {{ $quiz->title }}
    </h1>

    @if ($quiz->course)
        <p class="text-muted">
            Khóa học: {{ $quiz->course->title }}
        </p>
    @endif

    <div class="alert alert-info">
        Điểm của bạn: <strong>{{ $attempt->score }}%</strong>
    </div>

    <h2 class="h5 mt-4">Chi tiết câu trả lời</h2>

    <div class="list-group">
        @foreach ($attempt->answers as $index => $answer)
            <div class="list-group-item">
                <p class="fw-semibold mb-1">
                    Câu {{ $index + 1 }}: {{ $answer->question?->content }}
                </p>
                <p class="mb-1">
                    Bạn chọn:
                    <strong>{{ $answer->option?->content ?? 'Không chọn' }}</strong>
                </p>
                <p class="mb-0">
                    @if ($answer->is_correct)
                        <span class="badge bg-success">Đúng</span>
                    @else
                        <span class="badge bg-danger">Sai</span>
                    @endif
                </p>
            </div>
        @endforeach
    </div>

    <a href="{{ route('courses.show', $quiz->course) }}" class="btn btn-secondary mt-3">
        Quay lại khóa học
    </a>
@endsection

