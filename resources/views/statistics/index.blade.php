@extends('layouts.app')

@section('title', 'Thống kê học tập')

@section('content')
    <style>
        .stats-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px;
            height: 100%;
        }
        .stats-metric {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1.1;
        }
        .heatmap-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 6px;
        }
        .heatmap-weekdays {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 6px;
            margin-bottom: 8px;
            color: #64748b;
            font-size: 0.75rem;
            text-align: center;
            font-weight: 600;
        }
        .heatmap-cell {
            width: 100%;
            padding-top: 100%;
            border-radius: 6px;
            background: #e2e8f0;
            position: relative;
        }
        .heatmap-cell.padding {
            background: transparent;
        }
        .heatmap-cell.future {
            background: #f1f5f9;
            border: 1px dashed #cbd5e1;
        }
        .heatmap-cell.level-1 { background: #dbeafe; }
        .heatmap-cell.level-2 { background: #93c5fd; }
        .heatmap-cell.level-3 { background: #60a5fa; }
        .heatmap-cell.level-4 { background: #3b82f6; }
    </style>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="small text-muted mb-2">Tổng số thẻ</div>
                <div class="stats-metric">{{ number_format($totalCards) }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="small text-muted mb-2">Thẻ đã thành thạo</div>
                <div class="stats-metric">{{ number_format($masteredCards) }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="small text-muted mb-2">Điểm tích lũy</div>
                <div class="stats-metric">{{ number_format($learningPoints) }}</div>
                <div class="small text-muted mt-1">{{ number_format($submissionCount) }} bài nộp • {{ $studyStreak }} ngày streak</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="small text-muted mb-2">Độ chính xác trung bình</div>
                <div class="stats-metric">{{ $averageAccuracy }}%</div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-8">
            <div class="stats-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="mb-1">Thời gian học trong tuần</h5>
                        <p class="small text-muted mb-0">Tổng quan thời gian học 7 ngày gần đây.</p>
                    </div>
                    <span class="badge bg-light text-dark">7 ngày gần nhất</span>
                </div>
                <div class="d-flex align-items-end justify-content-between" style="height: 220px;">
                    @php $maxMinutes = max(30, $weeklyStudy->max('minutes')); @endphp
                    @foreach ($weeklyStudy as $day)
                        @php
                            $maxBarHeight = 150;
                            $barHeight = $day['minutes'] > 0
                                ? max(12, (int) round(($day['minutes'] / $maxMinutes) * $maxBarHeight))
                                : 6;
                        @endphp
                        <div class="text-center">
                            <div class="mx-auto rounded-top bg-primary" style="width: 34px; height: {{ $barHeight }}px;"></div>
                            <div class="small text-muted mt-2">{{ $day['label'] }}</div>
                            <div class="small text-muted">{{ $day['minutes'] }}p</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="stats-card h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="mb-1">Nhật ký hoạt động</h5>
                        <p class="small text-muted mb-3">Mỗi ô vuông tương ứng 1 ngày trong tháng hiện tại</p>
                    </div>
                    <div class="text-end">
                        <div class="small fw-semibold text-primary">{{ $heatmapMonthLabel }}</div>
                        <div class="small text-muted">{{ $heatmapDateRange }}</div>
                    </div>
                </div>
                <div class="heatmap-weekdays">
                    <span>T2</span>
                    <span>T3</span>
                    <span>T4</span>
                    <span>T5</span>
                    <span>T6</span>
                    <span>T7</span>
                    <span>CN</span>
                </div>
                <div class="heatmap-grid mb-3">
                    @foreach ($heatmapDays as $day)
                        @if ($day['is_padding'] ?? false)
                            <div class="heatmap-cell padding"></div>
                        @else
                            <div class="heatmap-cell level-{{ $day['level'] }} {{ ($day['is_future'] ?? false) ? 'future' : '' }}" title="{{ \Carbon\Carbon::parse($day['date'])->format('d/m/Y') }} - {{ $day['activity_count'] }} hoạt động"></div>
                        @endif
                    @endforeach
                </div>
                <div class="small d-flex justify-content-between mb-2">
                    <span class="text-muted">Mục tiêu ngày</span>
                    <strong>{{ $todayMinutes }} / {{ $dailyGoal }} phút</strong>
                </div>
                <div class="small d-flex justify-content-between">
                    <span class="text-muted">Trung bình tháng</span>
                    <strong>{{ $monthlyAvg }} phút/ngày</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="stats-card">
        <h5 class="mb-1">Mức độ thành thạo theo môn</h5>
        <p class="small text-muted mb-3">Tiến độ học tập theo từng nhóm kiến thức</p>
        <div class="d-grid gap-3">
            @forelse($subjectMastery as $subject)
                <div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-semibold">{{ $subject['title'] }}</span>
                        <span class="small text-muted">{{ $subject['progress'] }}% • {{ $subject['cards'] }} thẻ</span>
                    </div>
                    <div class="progress" style="height: 9px;">
                        <div class="progress-bar bg-{{ $subject['color'] }}" style="width: {{ $subject['progress'] }}%;"></div>
                    </div>
                </div>
            @empty
                <p class="text-muted small mb-0">Chưa có dữ liệu khóa học để thống kê.</p>
            @endforelse
        </div>
    </div>
@endsection

