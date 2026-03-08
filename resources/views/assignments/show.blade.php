@extends('layouts.app')

@section('title', $assignment->title)

@section('content')
    @php
        $isLate = $assignment->due_date ? now()->greaterThan($assignment->due_date) : false;
    @endphp

    <style>
        .assignment-hero {
            border: 1px solid #bfdbfe;
            border-radius: 18px;
            background: linear-gradient(135deg, #eff6ff 0%, #e0f2fe 100%);
            padding: 20px;
        }
        .assignment-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            background: #fff;
            padding: 16px;
        }
        .assignment-meta {
            background: #fff;
            border: 1px solid #dbeafe;
            border-radius: 12px;
            padding: 10px 12px;
        }
    </style>

    <div class="assignment-hero mb-3">
        <div class="d-flex flex-wrap gap-2 mb-2">
            <span class="badge text-bg-light border">Assignment</span>
            @if ($assignment->due_date)
                <span class="badge {{ $isLate ? 'text-bg-danger' : 'text-bg-primary' }}">
                    {{ $isLate ? 'Đã quá hạn' : 'Còn hạn nộp' }}
                </span>
            @endif
        </div>
        <h1 class="h4 mb-2">{{ $assignment->title }}</h1>
        <div class="text-secondary small">
            @if ($course)
                Khóa học: <strong>{{ $course->title }}</strong>
            @endif
            @if ($assignment->lesson)
                • Bài học: <strong>{{ $assignment->lesson->title }}</strong>
            @endif
        </div>
        @if ($assignment->description)
            <p class="text-secondary mt-3 mb-0">{{ $assignment->description }}</p>
        @endif
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="assignment-card">
                <h2 class="h5 mb-3">Nộp bài</h2>
                <form method="POST" action="{{ route('assignments.submit', $assignment) }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="content" class="form-label">Nội dung bài làm</label>
                        <textarea
                            name="content"
                            id="content"
                            rows="6"
                            class="form-control @error('content') is-invalid @enderror"
                            placeholder="Mô tả cách làm, kết quả và ghi chú của bạn..."
                            required
                        >{{ old('content', $userSubmission?->content) }}</textarea>
                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="attachment" class="form-label">Đính kèm file</label>
                        <input
                            type="file"
                            name="attachment"
                            id="attachment"
                            class="form-control @error('attachment') is-invalid @enderror"
                        >
                        @error('attachment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Tối đa 5MB (PDF, DOCX, PPTX, hình ảnh...)</div>
                    </div>

                    <button type="submit" class="btn btn-primary px-4">Nộp bài</button>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="assignment-card mb-3">
                <h6 class="mb-2">Thông tin hạn nộp</h6>
                <div class="assignment-meta mb-2">
                    <div class="small text-secondary">Hạn cuối</div>
                    <div class="fw-semibold">{{ $assignment->due_date ? $assignment->due_date->format('d/m/Y H:i') : 'Không giới hạn' }}</div>
                </div>
                <div class="assignment-meta">
                    <div class="small text-secondary">Trạng thái</div>
                    <div class="fw-semibold {{ $isLate ? 'text-danger' : 'text-primary' }}">{{ $isLate ? 'Đã quá hạn nộp' : 'Đang trong hạn' }}</div>
                </div>
            </div>

            <div class="assignment-card">
                <h6 class="mb-2">Bài nộp gần nhất</h6>
                @if ($userSubmission)
                    <div class="small text-secondary mb-1">Nộp lúc: {{ $userSubmission->submitted_at?->format('d/m/Y H:i') }}</div>
                    @if ($userSubmission->file_path)
                        <a href="{{ asset('storage/' . $userSubmission->file_path) }}" target="_blank" class="btn btn-outline-primary btn-sm mt-1">Xem file đính kèm</a>
                    @endif
                @else
                    <div class="small text-secondary">Bạn chưa nộp bài lần nào.</div>
                @endif
            </div>
        </div>
    </div>
@endsection

