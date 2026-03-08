@extends('layouts.app')

@section('title', 'Profile')

@section('content')
@php
    $activeTab = null;
    if ($errors->has('name') || $errors->has('email') || $errors->has('avatar')) {
        $activeTab = 'personal';
    } elseif ($errors->has('current_password') || $errors->has('password') || $errors->has('password_confirmation')) {
        $activeTab = 'security';
    } elseif ($errors->has('plan_type')) {
        $activeTab = 'subscription';
    }
@endphp

<style>
    .pf-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 20px 24px;
    }
    .pf-avatar {
        width: 72px; height: 72px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e5e7eb;
        flex-shrink: 0;
    }
    .pf-name { font-size: 1.35rem; font-weight: 700; color: #111827; margin: 0; }
    .pf-handle { font-size: 0.85rem; color: #6b7280; margin: 2px 0 0; }
    .pf-joined { font-size: 0.8rem; color: #9ca3af; margin-top: 4px; }
    .pf-btn-outline {
        background: #fff; border: 1px solid #d1d5db; color: #374151;
        padding: 7px 18px; border-radius: 8px; font-size: 0.85rem;
        font-weight: 500; cursor: pointer; transition: background .15s;
    }
    .pf-btn-outline:hover { background: #f9fafb; }
    .pf-btn-primary {
        background: #2563eb; border: 1px solid #2563eb; color: #fff;
        padding: 7px 18px; border-radius: 8px; font-size: 0.85rem;
        font-weight: 500; cursor: pointer; transition: background .15s;
    }
    .pf-btn-primary:hover { background: #1d4ed8; }

    .stat-card {
        background: #fff; border: 1px solid #e5e7eb;
        border-radius: 14px; padding: 18px 22px;
    }
    .stat-label { font-size: 0.8rem; color: #6b7280; margin-bottom: 4px; }
    .stat-value { font-size: 2rem; font-weight: 700; color: #111827; line-height: 1.1; }
    .stat-sub { font-size: 0.78rem; margin-top: 6px; }
    .stat-bar { height: 3px; background: #f1f5f9; border-radius: 999px; margin-top: 10px; overflow: hidden; }
    .stat-bar-fill { height: 100%; border-radius: 999px; transition: width .6s ease; }

    .badge-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .badge-item {
        background: #f9fafb; border: 1px solid #e5e7eb;
        border-radius: 12px; padding: 16px 12px; text-align: center;
        transition: box-shadow .2s, transform .2s, border-color .2s;
    }
    .badge-item.achieved {
        background: #fff;
        border-color: #bfdbfe;
        box-shadow: 0 0 0 0 rgba(37,99,235,.25);
        animation: badgeGlow 2.5s ease-in-out infinite;
    }
    @keyframes badgeGlow {
        0%, 100% { box-shadow: 0 0 0 0 rgba(37,99,235,.15); }
        50% { box-shadow: 0 0 0 6px rgba(37,99,235,.0); }
    }
    .badge-item.achieved:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(37,99,235,.15); border-color: #93c5fd; }
    .badge-icon-wrap {
        width: 44px; height: 44px; border-radius: 10px;
        display: inline-flex; align-items: center; justify-content: center;
        margin-bottom: 10px;
    }
    .badge-icon-wrap svg { width: 22px; height: 22px; }
    .badge-item .badge-title { font-size: 0.83rem; font-weight: 600; color: #111827; margin: 0; }
    .badge-item .badge-desc { font-size: 0.73rem; color: #9ca3af; margin-top: 2px; }
    .badge-item .badge-status {
        font-size: 0.7rem; margin-top: 8px; font-weight: 600;
        display: inline-flex; align-items: center; gap: 4px;
    }
    .badge-check {
        width: 14px; height: 14px; border-radius: 50%;
        background: #16a34a; display: inline-flex;
        align-items: center; justify-content: center;
    }
    .badge-check svg { width: 8px; height: 8px; }

    .settings-list-item {
        display: flex; align-items: center; gap: 14px;
        padding: 14px 0; border-top: 1px solid #f3f4f6;
        cursor: pointer; text-decoration: none; color: inherit;
        width: 100%; background: none; border-left: 0; border-right: 0; border-bottom: 0;
        transition: background .1s;
    }
    .settings-list-item:first-child { border-top: 0; }
    .settings-list-item:hover { background: #f9fafb; border-radius: 8px; padding-left: 8px; }
    .settings-list-item .si-icon {
        width: 34px; height: 34px; border-radius: 8px;
        background: #eff6ff; border: 1px solid #dbeafe;
        display: flex; align-items: center;
        justify-content: center; flex-shrink: 0; transition: background .15s;
    }
    .settings-list-item:hover .si-icon { background: #dbeafe; }
    .settings-list-item .si-icon svg { width: 16px; height: 16px; color: #2563eb; }
    .settings-list-item .si-title { font-size: 0.92rem; font-weight: 600; color: #111827; }
    .settings-list-item .si-desc { font-size: 0.78rem; color: #6b7280; margin-top: 1px; }
    .settings-list-item .si-arrow { color: #9ca3af; margin-left: auto; font-size: 1rem; flex-shrink: 0; }

    /* Form overlay modal-style */
    .settings-modal-backdrop {
        display: none; position: fixed; inset: 0;
        background: rgba(0,0,0,.35); z-index: 1000;
        align-items: center; justify-content: center;
    }
    .settings-modal-backdrop.open { display: flex; }
    .settings-modal {
        background: #fff; border-radius: 16px;
        padding: 32px; width: 100%; max-width: 560px;
        max-height: 90vh; overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0,0,0,.18);
        position: relative;
    }
    .settings-modal-title { font-size: 1.15rem; font-weight: 700; color: #111827; margin: 0 0 4px; }
    .settings-modal-sub { font-size: 0.83rem; color: #6b7280; margin-bottom: 24px; }
    .settings-modal-close {
        position: absolute; top: 18px; right: 20px;
        background: none; border: 0; font-size: 1.2rem;
        cursor: pointer; color: #6b7280; line-height: 1;
    }
    .fm-label { font-size: 0.85rem; font-weight: 500; color: #374151; display: block; margin-bottom: 6px; }
    .fm-input {
        width: 100%; padding: 10px 14px; border: 1px solid #d1d5db;
        border-radius: 8px; font-size: 0.9rem; box-sizing: border-box;
        transition: border-color .15s;
    }
    .fm-input:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
    .fm-group { margin-bottom: 18px; }
    .fm-footer { display: flex; gap: 10px; justify-content: flex-end; margin-top: 24px; }
    .fm-btn-cancel {
        background: #f3f4f6; border: 1px solid #d1d5db; color: #374151;
        padding: 9px 20px; border-radius: 8px; font-size: 0.88rem;
        font-weight: 500; cursor: pointer;
    }
    .fm-btn-save {
        background: #2563eb; border: 1px solid #2563eb; color: #fff;
        padding: 9px 20px; border-radius: 8px; font-size: 0.88rem;
        font-weight: 500; cursor: pointer;
    }
    .fm-btn-save:hover { background: #1d4ed8; }
    .noti-row {
        display: flex; align-items: flex-start; justify-content: space-between;
        padding: 14px 0; border-bottom: 1px solid #f3f4f6; gap: 16px;
    }
    .noti-row:last-child { border-bottom: 0; }
    .noti-title { font-size: 0.9rem; font-weight: 600; color: #111827; }
    .noti-desc { font-size: 0.8rem; color: #6b7280; margin-top: 3px; }
    .toggle-sw { position: relative; display: inline-block; width: 42px; height: 22px; flex-shrink: 0; margin-top: 2px; }
    .toggle-sw input { opacity: 0; width: 0; height: 0; }
    .toggle-sl {
        position: absolute; cursor: pointer; inset: 0;
        background: #d1d5db; border-radius: 22px; transition: .2s;
    }
    .toggle-sl:before {
        content: ''; position: absolute;
        height: 16px; width: 16px; left: 3px; bottom: 3px;
        background: #fff; border-radius: 50%; transition: .2s;
    }
    input:checked + .toggle-sl { background: #2563eb; }
    input:checked + .toggle-sl:before { transform: translateX(20px); }

    .plan-option {
        border: 2px solid #e5e7eb; border-radius: 10px; padding: 14px 16px;
        cursor: pointer; margin-bottom: 10px; transition: border-color .15s;
    }
    .plan-option:hover { border-color: #93c5fd; }
    .plan-option input[type=radio] { display: none; }
    .plan-option.selected { border-color: #2563eb; background: #eff6ff; }
</style>

{{-- Profile Header --}}
<div class="pf-card mb-3 d-flex align-items-center gap-3 flex-wrap">
    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="pf-avatar">
    <div class="flex-grow-1">
        <p class="pf-name">{{ $user->name }}</p>
        <p class="pf-handle">{{ '@' . \Illuminate\Support\Str::slug($user->name, '_') }}</p>
        <p class="pf-joined" style="display:flex;align-items:center;gap:5px;">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Tham gia từ {{ $user->created_at?->format('m/Y') }}
        </p>
    </div>
    <div class="d-flex gap-2">
        <button class="pf-btn-outline" type="button" data-open-modal="personal">Edit Profile</button>
        <button id="share-btn" class="pf-btn-primary" type="button" data-share-url="{{ $shareUrl }}">Share Profile</button>
    </div>
</div>

{{-- Stats --}}
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-label">Thẻ đã thành thạo</div>
            <div class="stat-value">{{ number_format($profileStats['mastered_cards']) }}</div>
            <div class="stat-sub text-success">Độ chính xác {{ $profileStats['average_accuracy'] }}%</div>
            <div class="stat-bar">
                <div class="stat-bar-fill" style="width:{{ min(100, $profileStats['average_accuracy']) }}%;background:#22c55e;"></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-label">Tổng điểm XP</div>
            <div class="stat-value">{{ number_format($profileStats['total_xp']) }}</div>
            <div class="stat-sub text-primary">{{ $profileStats['attempts_count'] }} lần làm quiz</div>
            <div class="stat-bar">
                <div class="stat-bar-fill" style="width:{{ min(100, $profileStats['attempts_count'] * 5) }}%;background:#2563eb;"></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-label">Huy hiệu đạt được</div>
            <div class="stat-value">{{ $profileStats['badges_earned'] }}</div>
            <div class="stat-sub" style="color:#f59e0b;">{{ $profileStats['study_streak'] }} ngày liên tiếp</div>
            <div class="stat-bar">
                <div class="stat-bar-fill" style="width:{{ min(100, $profileStats['study_streak'] * 10) }}%;background:#f59e0b;"></div>
            </div>
        </div>
    </div>
</div>

{{-- Badges + Account Settings --}}
<div class="row g-3">
    <div class="col-lg-5">
        <div class="pf-card h-100">
            <div class="fw-semibold mb-3" style="font-size:.95rem;">Huy hiệu gần đây</div>
            <div class="badge-grid">
                @php
                    $badgeSvgs = [
                        'Speed Demon'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>',
                        '7 Day Streak'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>',
                        'Mastered Mind' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 00-.491 6.347A48.62 48.62 0 0112 20.904a48.62 48.62 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.636 50.636 0 00-2.658-.813A59.906 59.906 0 0112 3.493a59.903 59.903 0 0110.399 5.84 51.39 51.39 0 00-2.658.814m-15.482 0A50.717 50.717 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5"/>',
                        'Top Accuracy'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"/>',
                    ];
                @endphp
                @foreach ($badges as $badge)
                    <div class="badge-item {{ $badge['achieved'] ? 'achieved' : '' }}">
                        <div class="badge-icon-wrap" style="background:{{ $badge['achieved'] ? '#dbeafe' : '#f3f4f6' }};">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6"
                                 stroke="{{ $badge['achieved'] ? '#2563eb' : '#9ca3af' }}">
                                {!! $badgeSvgs[$badge['title']] ?? '<circle cx="12" cy="12" r="4"/>' !!}
                            </svg>
                        </div>
                        <p class="badge-title">{{ $badge['title'] }}</p>
                        <p class="badge-desc">{{ $badge['subtitle'] }}</p>
                        @if ($badge['achieved'])
                            <p class="badge-status" style="color:#16a34a;">
                                <span class="badge-check">
                                    <svg viewBox="0 0 8 8" fill="none" stroke="#fff" stroke-width="1.5" stroke-linecap="round"><polyline points="1,4 3,6 7,2"/></svg>
                                </span>
                                Đã đạt
                            </p>
                        @else
                            <p class="badge-status" style="color:#d1d5db;">Chưa đạt</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="pf-card h-100">
            <div class="fw-semibold mb-1" style="font-size:.95rem;">Cài đặt tài khoản</div>
            <div class="text-secondary mb-3" style="font-size:.8rem;">Quản lý thông tin cá nhân và bảo mật tài khoản của bạn.</div>

            @php
                $settingsItems = [
                    ['modal' => 'personal',      'title' => 'Thông tin cá nhân', 'desc' => 'Cập nhật tên, email và ảnh đại diện.',
                     'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>'],
                    ['modal' => 'notifications',  'title' => 'Thông báo',         'desc' => 'Quản lý thời điểm và cách nhận nhắc học.',
                     'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>'],
                    ['modal' => 'security',       'title' => 'Bảo mật',           'desc' => 'Cập nhật mật khẩu và tăng cường bảo mật.',
                     'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>'],
                    ['modal' => 'subscription',   'title' => 'Gói & Thanh toán', 'desc' => 'Quản lý gói dịch vụ và lịch sử giao dịch.',
                     'svg' => '<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/>'],
                ];
            @endphp
            @foreach ($settingsItems as $item)
                <button class="settings-list-item w-100 text-start" type="button" data-open-modal="{{ $item['modal'] }}">
                    <div class="si-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            {!! $item['svg'] !!}
                        </svg>
                    </div>
                    <div>
                        <div class="si-title">{{ $item['title'] }}</div>
                        <div class="si-desc">{{ $item['desc'] }}</div>
                    </div>
                    <svg class="si-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
                </button>
            @endforeach
        </div>
    </div>
</div>

{{-- ===== MODALS ===== --}}

{{-- Personal --}}
<div class="settings-modal-backdrop {{ $activeTab === 'personal' ? 'open' : '' }}" id="modal-personal">
    <div class="settings-modal">
        <button class="settings-modal-close" data-close-modal>✕</button>
        <p class="settings-modal-title">Thông tin cá nhân</p>
        <p class="settings-modal-sub">Cập nhật tên hiển thị, email và ảnh đại diện của bạn.</p>

        <form method="POST" action="{{ route('profile.personal.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="d-flex align-items-center gap-3 mb-4">
                <img src="{{ $user->avatarUrl() }}" style="width:64px;height:64px;border-radius:50%;object-fit:cover;border:2px solid #e5e7eb;" alt="">
                <div>
                    <input type="file" name="avatar" id="avatar" accept="image/*" class="fm-input @error('avatar') is-invalid @enderror">
                    <div style="font-size:0.75rem;color:#9ca3af;margin-top:4px;">JPG, PNG, GIF — tối đa 4MB</div>
                    @error('avatar')<div class="text-danger" style="font-size:0.75rem;">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row g-3 mb-2">
                <div class="col-6">
                    <div class="fm-group">
                        <label class="fm-label">Họ và tên</label>
                        <input type="text" name="name" class="fm-input @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name')<div class="text-danger" style="font-size:0.75rem;">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-6">
                    <div class="fm-group">
                        <label class="fm-label">Tên người dùng</label>
                        <input type="text" class="fm-input" value="{{ '@' . \Illuminate\Support\Str::slug($user->name, '_') }}" readonly style="background:#f9fafb;color:#9ca3af;">
                        <div style="font-size:0.72rem;color:#9ca3af;margin-top:3px;">Tự động tạo từ tên của bạn</div>
                    </div>
                </div>
            </div>
            <div class="fm-group">
                <label class="fm-label">Địa chỉ Email</label>
                <input type="email" name="email" class="fm-input @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                @error('email')<div class="text-danger" style="font-size:0.75rem;">{{ $message }}</div>@enderror
            </div>
            <div class="fm-footer">
                <button type="button" class="fm-btn-cancel" data-close-modal>Hủy bỏ</button>
                <button type="submit" class="fm-btn-save">Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>

{{-- Notifications --}}
<div class="settings-modal-backdrop {{ $activeTab === 'notifications' ? 'open' : '' }}" id="modal-notifications">
    <div class="settings-modal">
        <button class="settings-modal-close" data-close-modal>✕</button>
        <p class="settings-modal-title">Cài đặt thông báo</p>
        <p class="settings-modal-sub">Quản lý cách bạn nhận thông báo và nhắc nhở từ EduFlash.</p>

        <form method="POST" action="{{ route('profile.notifications.update') }}">
            @csrf
            <div class="fw-semibold mb-2" style="font-size:.85rem;color:#374151;">Thông báo trong ứng dụng</div>
            <div class="noti-row">
                <div>
                    <div class="noti-title">Nhắc nhở học tập</div>
                    <div class="noti-desc">Nhận thông báo khi đến giờ ôn tập thẻ ghi nhớ hàng ngày.</div>
                </div>
                <label class="toggle-sw"><input type="checkbox" name="notify_study_reminder" value="1" {{ $user->notify_study_reminder ? 'checked' : '' }}><span class="toggle-sl"></span></label>
            </div>
            <div class="noti-row">
                <div>
                    <div class="noti-title">Nội dung mới</div>
                    <div class="noti-desc">Thông báo khi khóa học bạn theo dõi có bài học mới.</div>
                </div>
                <label class="toggle-sw"><input type="checkbox" disabled><span class="toggle-sl"></span></label>
            </div>

            <div class="fw-semibold mt-4 mb-2" style="font-size:.85rem;color:#374151;">Liên lạc qua Email</div>
            <div class="noti-row">
                <div>
                    <div class="noti-title">Cảnh báo bảo mật & Tài khoản</div>
                    <div class="noti-desc">Thông báo quan trọng về đăng nhập mới và thay đổi mật khẩu.</div>
                </div>
                <label class="toggle-sw"><input type="checkbox" name="notify_email" value="1" {{ $user->notify_email ? 'checked' : '' }}><span class="toggle-sl"></span></label>
            </div>
            <div class="noti-row">
                <div>
                    <div class="noti-title">Email Marketing & Ưu đãi</div>
                    <div class="noti-desc">Nhận thông tin về tính năng mới và chương trình khuyến mãi.</div>
                </div>
                <label class="toggle-sw"><input type="checkbox" disabled><span class="toggle-sl"></span></label>
            </div>

            <div class="fm-footer">
                <button type="button" class="fm-btn-cancel" data-close-modal>Hủy bỏ</button>
                <button type="submit" class="fm-btn-save">Lưu cài đặt</button>
            </div>
        </form>
    </div>
</div>

{{-- Security --}}
<div class="settings-modal-backdrop {{ $activeTab === 'security' ? 'open' : '' }}" id="modal-security">
    <div class="settings-modal">
        <button class="settings-modal-close" data-close-modal>✕</button>
        <p class="settings-modal-title">Bảo mật tài khoản</p>
        <p class="settings-modal-sub">Cập nhật mật khẩu để bảo vệ tài khoản của bạn.</p>

        <form method="POST" action="{{ route('profile.security.update') }}">
            @csrf
            <div class="fm-group">
                <label class="fm-label">Mật khẩu hiện tại</label>
                <input type="password" name="current_password" class="fm-input @error('current_password') is-invalid @enderror" autocomplete="current-password" required>
                @error('current_password')<div class="text-danger" style="font-size:0.75rem;">{{ $message }}</div>@enderror
            </div>
            <div class="fm-group">
                <label class="fm-label">Mật khẩu mới</label>
                <input type="password" name="password" class="fm-input @error('password') is-invalid @enderror" autocomplete="new-password" required>
                @error('password')<div class="text-danger" style="font-size:0.75rem;">{{ $message }}</div>@enderror
            </div>
            <div class="fm-group">
                <label class="fm-label">Nhập lại mật khẩu mới</label>
                <input type="password" name="password_confirmation" class="fm-input" autocomplete="new-password" required>
            </div>
            <div class="fm-footer">
                <button type="button" class="fm-btn-cancel" data-close-modal>Hủy bỏ</button>
                <button type="submit" class="fm-btn-save">Đổi mật khẩu</button>
            </div>
        </form>
    </div>
</div>

{{-- Subscription --}}
<div class="settings-modal-backdrop {{ $activeTab === 'subscription' ? 'open' : '' }}" id="modal-subscription">
    <div class="settings-modal">
        <button class="settings-modal-close" data-close-modal>✕</button>
        <p class="settings-modal-title">Gói & Thanh toán</p>
        <p class="settings-modal-sub">Quản lý gói dịch vụ và lịch sử thanh toán của bạn.</p>

        <form method="POST" action="{{ route('profile.subscription.update') }}">
            @csrf
            <label class="plan-option {{ ($user->plan_type ?? 'free') === 'free' ? 'selected' : '' }}" id="plan-free">
                <input type="radio" name="plan_type" value="free" {{ ($user->plan_type ?? 'free') === 'free' ? 'checked' : '' }}>
                <div class="fw-semibold">Gói Miễn phí</div>
                <div style="font-size:.8rem;color:#6b7280;">Học cơ bản, giới hạn tính năng AI.</div>
            </label>
            <label class="plan-option {{ ($user->plan_type ?? 'free') === 'pro' ? 'selected' : '' }}" id="plan-pro">
                <input type="radio" name="plan_type" value="pro" {{ ($user->plan_type ?? 'free') === 'pro' ? 'checked' : '' }}>
                <div class="fw-semibold">Gói Pro</div>
                <div style="font-size:.8rem;color:#6b7280;">Không giới hạn, AI tạo thẻ, phân tích nâng cao.</div>
            </label>
            <div class="fm-footer">
                <button type="button" class="fm-btn-cancel" data-close-modal>Hủy bỏ</button>
                <button type="submit" class="fm-btn-save">Cập nhật gói</button>
            </div>
        </form>

        <div style="padding-top:16px;border-top:1px solid #f3f4f6;margin-top:16px;">
            <form method="POST" action="{{ route('profile.share.regenerate') }}">
                @csrf
                <button type="submit" style="background:none;border:none;color:#6b7280;font-size:.8rem;cursor:pointer;padding:0;">↻ Tạo lại liên kết chia sẻ</button>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    /* Share Profile */
    const shareBtn = document.getElementById('share-btn');
    if (shareBtn) {
        shareBtn.addEventListener('click', async () => {
            const url = shareBtn.dataset.shareUrl;
            try { await navigator.clipboard.writeText(url); } catch { window.prompt('Copy link:', url); return; }
            shareBtn.textContent = '✓ Đã sao chép!';
            setTimeout(() => shareBtn.textContent = 'Share Profile', 1500);
        });
    }

    /* Open modal */
    document.querySelectorAll('[data-open-modal]').forEach(btn => {
        btn.addEventListener('click', () => {
            const id = 'modal-' + btn.dataset.openModal;
            const modal = document.getElementById(id);
            if (modal) modal.classList.add('open');
        });
    });

    /* Close modal */
    function closeAll() {
        document.querySelectorAll('.settings-modal-backdrop').forEach(m => m.classList.remove('open'));
    }

    document.querySelectorAll('[data-close-modal]').forEach(btn => {
        btn.addEventListener('click', closeAll);
    });

    document.querySelectorAll('.settings-modal-backdrop').forEach(backdrop => {
        backdrop.addEventListener('click', e => {
            if (e.target === backdrop) closeAll();
        });
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') closeAll();
    });

    /* Plan radio highlight */
    document.querySelectorAll('.plan-option input[type=radio]').forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.plan-option').forEach(o => o.classList.remove('selected'));
            radio.closest('.plan-option').classList.add('selected');
        });
    });
})();
</script>
@endsection
