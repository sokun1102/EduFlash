@extends('layouts.app')

@section('title', 'Khóa học')

@section('content')
    @php
        $tuKhoaHienTai = mb_strtolower($keyword ?? '');
    @endphp

    <style>
        .library-tabs .nav-link {
            color: #64748b;
            border: none;
            border-bottom: 2px solid transparent;
            border-radius: 0;
            font-weight: 500;
            padding: 0.5rem 0.75rem;
        }
        .library-tabs .nav-link.active {
            color: #0284c7;
            border-bottom-color: #38bdf8;
            background: transparent;
        }
        .stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px;
        }
        .deck-card {
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            overflow: hidden;
            background: #fff;
            transition: 0.2s ease;
        }
        .deck-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        }
        .deck-cover {
            height: 110px;
        }
        .deck-progress {
            height: 7px;
            border-radius: 999px;
            background: #e2e8f0;
            overflow: hidden;
        }
        .deck-progress .bar {
            height: 100%;
            border-radius: 999px;
        }
    </style>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
        <h2 class="h4 fw-bold mb-0">Thư viện của tôi</h2>
        <div class="d-flex align-items-center gap-2">
            <form action="{{ route('courses.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <input
                    type="text"
                    name="q"
                    value="{{ $keyword ?? '' }}"
                    class="form-control form-control-sm rounded-pill px-3"
                    style="width: 260px;"
                    placeholder="Tìm kiếm bộ thẻ..."
                >
                <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill">Tìm kiếm</button>
            </form>
            <a href="{{ route('home') }}" class="btn btn-primary btn-sm rounded-pill px-3">+ Tạo bộ thẻ</a>
        </div>
    </div>

    <ul class="nav library-tabs mb-4 border-bottom">
        <li class="nav-item">
            <a class="nav-link {{ $tuKhoaHienTai === '' ? 'active' : '' }}" href="{{ route('courses.index') }}">Tất cả bộ thẻ</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tuKhoaHienTai === 'ngôn ngữ' ? 'active' : '' }}" href="{{ route('courses.index', ['q' => 'ngôn ngữ']) }}">Ngôn ngữ</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tuKhoaHienTai === 'thiết kế' ? 'active' : '' }}" href="{{ route('courses.index', ['q' => 'thiết kế']) }}">Thiết kế</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tuKhoaHienTai === 'khoa học' ? 'active' : '' }}" href="{{ route('courses.index', ['q' => 'khoa học']) }}">Khoa học</a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tuKhoaHienTai === 'lập trình' ? 'active' : '' }}" href="{{ route('courses.index', ['q' => 'lập trình']) }}">Lập trình</a>
        </li>
    </ul>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card h-100">
                <div class="text-uppercase small text-secondary fw-semibold">Tổng số thẻ</div>
                <div class="h2 fw-bold mb-0">{{ number_format($totalCards) }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card h-100">
                <div class="text-uppercase small text-secondary fw-semibold">Tỷ lệ thành thạo</div>
                <div class="h2 fw-bold mb-0">{{ $masteryRate }}%</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card h-100">
                <div class="text-uppercase small text-secondary fw-semibold">Lượt ôn cần làm</div>
                <div class="h2 fw-bold mb-0">{{ $reviewsDue }}</div>
            </div>
        </div>
    </div>

    @if ($courses->isEmpty())
        <div class="text-center py-5">
            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="text-muted" viewBox="0 0 16 16">
                    <path d="M8 4.754a3.246 3.246 0 1 0 0 6.492 3.246 3.246 0 0 0 0-6.492zM5.754 8a2.246 2.246 0 1 1 4.492 0 2.246 2.246 0 0 1-4.492 0z"/>
                    <path d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-1.255.52l-.292-.16c-1.64-.892-3.433.902-2.54 2.541l.159.292a.873.873 0 0 1-.52 1.255l-.319.094c-1.79.527-1.79 3.065 0 3.592l.319.094a.873.873 0 0 1 .52 1.255l-.16.292c-.892 1.64.901 3.434 2.541 2.54l.292-.159a.873.873 0 0 1 1.255.52l.094.319c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 1.255-.52l.292.16c1.64.893 3.434-.902 2.54-2.541l-.159-.292a.873.873 0 0 1 .52-1.255l.319-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.52-1.255l.16-.292c.893-1.64-.902-3.433-2.541-2.54l-.292.159a.873.873 0 0 1-1.255-.52l-.094-.319z"/>
                </svg>
            </div>
            <h2 class="h5 fw-semibold mb-2">Không tìm thấy khóa học phù hợp</h2>
            <p class="text-muted small mb-0">Thử từ khóa khác hoặc xóa bộ lọc tìm kiếm.</p>
        </div>
    @else
        <div class="row g-4">
            @foreach ($courses as $course)
                @php
                    $updatedAgo = $course->updated_at?->locale('vi')->diffForHumans() ?? 'vừa cập nhật';
                    $progress = $progressByCourse[$course->id] ?? 0;
                    $soThe = $course->questions_count;
                    $cardAccent = match($loop->iteration % 4) {
                        1 => 'linear-gradient(135deg, #bae6fd 0%, #93c5fd 100%)',
                        2 => 'linear-gradient(135deg, #ddd6fe 0%, #c4b5fd 100%)',
                        3 => 'linear-gradient(135deg, #bbf7d0 0%, #99f6e4 100%)',
                        default => 'linear-gradient(135deg, #fed7aa 0%, #fdba74 100%)',
                    };
                @endphp
                <div class="col-sm-6 col-lg-4">
                    <div class="deck-card h-100">
                        <div class="deck-cover d-flex align-items-center justify-content-center text-white" style="background: {{ $cardAccent }};">
                            <svg xmlns="http://www.w3.org/2000/svg" width="34" height="34" fill="currentColor" opacity="0.9" viewBox="0 0 16 16">
                                <path d="M2 2a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V2zm4.5 0a.5.5 0 0 0 0 1h3a.5.5 0 0 0 0-1h-3zM8 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                            </svg>
                        </div>
                        <div class="p-3">
                            <h3 class="h5 fw-semibold mb-1 text-dark">{{ $course->title }}</h3>
                            <div class="text-secondary small mb-2">
                                {{ $soThe }} thẻ • Cập nhật {{ $updatedAgo }}
                            </div>
                            <p class="text-muted small mb-2">Tiến độ</p>
                            <div class="deck-progress mb-2">
                                <div class="bar bg-primary" style="width: {{ $progress }}%;"></div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="small text-secondary">{{ $progress }}%</span>
                                <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-primary rounded-pill px-3">Mở</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="col-sm-6 col-lg-4">
                <div class="deck-card h-100 border border-primary-subtle border-dashed d-flex align-items-center justify-content-center" style="min-height: 245px;">
                    <div class="text-center">
                        <div class="display-6 mb-2">+</div>
                        <div class="fw-semibold text-secondary">Tạo bộ thẻ mới</div>
                    </div>
                </div>
            </div>
        </div>

        @if ($courses->hasPages())
            <div class="d-flex justify-content-center mt-4 pt-3">
                {{ $courses->links() }}
            </div>
        @endif
    @endif
@endsection
