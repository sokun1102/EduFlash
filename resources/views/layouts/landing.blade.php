<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduFlash — @yield('title', 'Trang chủ')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #fff;
            color: #0f172a;
            margin: 0;
        }

        /* ── Shared Navbar ── */
        .l-nav {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 200;
        }
        .l-nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 0;
            gap: 20px;
            position: relative;
        }
        .l-nav-brand {
            display: flex;
            align-items: center;
            gap: 9px;
            text-decoration: none;
        }
        .l-nav-brand-dot {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: #38bdf8;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.95rem;
        }
        .l-nav-brand-name {
            font-weight: 700;
            font-size: 1.05rem;
            color: #0f172a;
        }
        .l-nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }
        .l-nav-link {
            font-size: 0.875rem;
            font-weight: 500;
            color: #64748b;
            text-decoration: none;
            transition: color .15s;
        }
        .l-nav-link:hover { color: #0f172a; }
        .l-nav-link.active { color: #2563eb; font-weight: 600; }
        .l-nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .l-nav-btn-ghost {
            font-size: 0.875rem;
            font-weight: 500;
            color: #64748b;
            text-decoration: none;
        }
        .l-nav-btn-ghost:hover { color: #0f172a; }
        .l-nav-btn {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 8px 18px;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background .15s;
        }
        .l-nav-btn:hover { background: #1d4ed8; color: #fff; }

        /* Profile dropdown */
        .l-nav-profile-wrap { position: relative; }
        .l-nav-profile-btn {
            display: flex; align-items: center; gap: 8px;
            background: #f8fafc; border: 1px solid #e2e8f0;
            border-radius: 999px; padding: 4px 12px 4px 4px;
            cursor: pointer; font-size: 0.875rem; font-weight: 500;
            color: #0f172a; transition: all .15s;
        }
        .l-nav-profile-btn:hover { background: #f1f5f9; border-color: #cbd5e1; }
        .l-nav-avatar {
            width: 30px; height: 30px; border-radius: 50%;
            object-fit: cover; flex-shrink: 0;
            border: 2px solid #e2e8f0;
        }
        .l-nav-profile-name {
            max-width: 120px;
            overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        }
        .l-nav-dropdown {
            display: none;
            position: absolute; top: calc(100% + 10px); right: 0;
            background: #fff; border: 1px solid #e5e7eb;
            border-radius: 14px; min-width: 220px;
            box-shadow: 0 10px 40px rgba(0,0,0,.12);
            z-index: 999; overflow: hidden;
        }
        .l-nav-dropdown.open { display: block; }
        .l-nav-dd-header {
            display: flex; align-items: center; gap: 10px;
            padding: 14px 16px;
        }
        .l-nav-dd-avatar {
            width: 38px; height: 38px; border-radius: 50%;
            object-fit: cover; flex-shrink: 0;
            border: 2px solid #e2e8f0;
        }
        .l-nav-dd-name { font-size: 0.88rem; font-weight: 700; color: #0f172a; }
        .l-nav-dd-email { font-size: 0.75rem; color: #9ca3af; margin-top: 1px; word-break: break-all; }
        .l-nav-dd-sep { height: 1px; background: #f3f4f6; }
        .l-nav-dd-item {
            display: block; padding: 10px 16px;
            font-size: 0.875rem; color: #374151;
            text-decoration: none; background: none; border: none;
            cursor: pointer; transition: background .1s;
        }
        .l-nav-dd-item:hover { background: #f8fafc; color: #0f172a; }
        .l-nav-dd-logout { color: #dc2626; }
        .l-nav-dd-logout:hover { background: #fef2f2; color: #b91c1c; }

        /* ── Footer nhiều cột ── */
        .l-footer {
            background: #1e293b;
            color: #fff;
            padding: 64px 0 24px;
            position: relative;
        }
        .l-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: repeating-linear-gradient(
                45deg,
                transparent,
                transparent 10px,
                rgba(255,255,255,.02) 10px,
                rgba(255,255,255,.02) 20px
            );
            pointer-events: none;
        }
        .l-footer-inner { position: relative; z-index: 1; }
        .footer-main {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        .footer-col h4 {
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
            margin-bottom: 16px;
        }
        .footer-col p {
            font-size: 0.88rem;
            color: #cbd5e1;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .footer-link {
            display: block;
            font-size: 0.875rem;
            color: #94a3b8;
            text-decoration: none;
            margin-bottom: 10px;
            transition: color .15s;
        }
        .footer-link:hover { color: #fff; }
        .footer-apps {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 20px;
        }
        .footer-app-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 8px;
            color: #fff;
            text-decoration: none;
            font-size: 0.8rem;
            transition: background .15s;
        }
        .footer-app-btn:hover { background: rgba(255,255,255,.15); color: #fff; }
        .footer-social {
            display: flex;
            gap: 12px;
        }
        .footer-social-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: rgba(255,255,255,.1);
            border: 1px solid rgba(255,255,255,.15);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            text-decoration: none;
            transition: background .15s;
        }
        .footer-social-btn:hover { background: rgba(255,255,255,.2); color: #fff; }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,.1);
            padding-top: 24px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }
        .footer-copy { font-size: 0.8rem; color: #94a3b8; }
        .footer-bottom-links { display: flex; gap: 16px; flex-wrap: wrap; }
        .footer-bottom-link {
            font-size: 0.8rem;
            color: #94a3b8;
            text-decoration: none;
            transition: color .15s;
        }
        .footer-bottom-link:hover { color: #fff; }
        .footer-bottom-link:not(:last-child)::after {
            content: '·';
            margin-left: 16px;
            color: #64748b;
        }

        /* Floating Action Buttons — màu xanh dương */
        .fab-container {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 20px;
            align-items: center;
        }
        .fab-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }
        .fab-btn {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #2563eb;
            border: none;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 16px rgba(37,99,235,.4);
            cursor: pointer;
            transition: transform .2s, box-shadow .2s;
        }
        .fab-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 24px rgba(37,99,235,.5);
        }
        .fab-btn svg {
            width: 24px;
            height: 24px;
        }
        .fab-text {
            font-size: 0.75rem;
            color: #475569;
            font-weight: 500;
            white-space: nowrap;
        }

        /* Modal Forms — header xanh dương */
        .feedback-modal .modal-content {
            border-radius: 20px 20px 12px 12px;
            border: none;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
        }
        .feedback-modal .modal-header {
            background: #2563eb;
            border: none;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .feedback-modal .modal-title {
            font-weight: 700;
            color: #fff;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .feedback-modal .modal-title svg {
            width: 20px;
            height: 20px;
        }
        .feedback-modal .btn-close {
            filter: brightness(0) invert(1);
            opacity: 1;
        }
        .feedback-modal .modal-body {
            padding: 24px;
        }
        .feedback-info {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: #eff6ff;
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 20px;
        }
        .feedback-info-icon {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #2563eb;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 0.75rem;
            font-weight: 700;
            margin-top: 1px;
        }
        .feedback-info-text {
            font-size: 0.875rem;
            color: #1e40af;
            line-height: 1.5;
            margin: 0;
        }
        .feedback-modal .form-label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }
        .feedback-modal .form-label .required {
            color: #dc2626;
        }
        .feedback-modal .form-control {
            border-radius: 10px;
            border-color: #d1d5db;
            padding: 11px 14px;
            font-size: 0.9rem;
        }
        .feedback-modal .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,.1);
        }
        .feedback-modal .btn-submit {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.95rem;
            transition: background .15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .feedback-modal .btn-submit:hover { background: #1d4ed8; }
        .feedback-modal .btn-submit svg {
            width: 18px;
            height: 18px;
        }

        /* ── Page-specific kept in each view's <style> ── */

        /* Homepage shared */
        .hero-section {
            padding: 72px 0 44px;
            background: linear-gradient(180deg, #fff 0%, #f8fafc 100%);
        }
        .hero-title {
            font-weight: 800;
            line-height: 1.2;
            font-size: clamp(1.8rem, 3vw, 3rem);
        }
        .hero-card {
            background: linear-gradient(135deg, #bae6fd 0%, #e0f2fe 100%);
            border-radius: 24px;
            padding: 18px;
        }
        .hero-visual-shell {
            background: linear-gradient(145deg, #c7ecfb 0%, #bde7fa 100%);
            border-radius: 18px;
            min-height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 20px;
        }
        .hero-quiz-card {
            width: 100%;
            max-width: 320px;
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 14px 30px rgba(15,23,42,.16);
            padding: 16px;
        }
        .hero-line { height: 8px; border-radius: 999px; background: #e2e8f0; }
        .hero-line.progress { width: 72%; background: #38bdf8; }
        .hero-badge {
            position: absolute; left: 18px; bottom: 18px;
            background: #fff; border-radius: 12px;
            padding: 8px 12px; box-shadow: 0 10px 20px rgba(15,23,42,.12);
            font-size: 0.8rem; color: #334155;
        }
        .stats-row { background: #fff; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; }
        .feature-card { background: #fff; border-radius: 16px; border: 1px solid #e2e8f0; height: 100%; }
        .cta-section {
            background: linear-gradient(135deg, #0f3b67 0%, #241f72 100%);
            color: #fff; border-radius: 24px; padding: 48px 24px;
        }

        /* Legacy alias kept for home page */
        .brand-dot { width:32px;height:32px;border-radius:50%;background:#38bdf8;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-weight:700; }
        .landing-navbar { background:#fff; border-bottom:1px solid #e2e8f0; }
        .landing-footer { border-top:1px solid #e2e8f0;color:#64748b;font-size:.9rem;background:#fff; }
    </style>
</head>
<body>
    {{-- ── Shared Navbar ── --}}
    <nav class="l-nav">
        <div class="container l-nav-inner">
            <a href="{{ route('home') }}" class="l-nav-brand">
                <span class="l-nav-brand-dot">E</span>
                <span class="l-nav-brand-name">EduFlash</span>
            </a>

            <div class="l-nav-links">
                <a href="{{ route('home') }}"
                   class="l-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Trang chủ</a>
                <a href="{{ route('courses.index') }}"
                   class="l-nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">Khóa học</a>
                <a href="{{ route('about') }}"
                   class="l-nav-link {{ request()->routeIs('about') ? 'active' : '' }}">Về chúng tôi</a>
                <a href="{{ route('contact') }}"
                   class="l-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Liên hệ</a>
            </div>

            <div class="l-nav-actions">
                @auth
                    <div class="l-nav-profile-wrap" id="lNavProfileWrap">
                        <button class="l-nav-profile-btn" id="lNavProfileBtn" type="button">
                            <img src="{{ auth()->user()->avatarUrl() }}"
                                 alt="{{ auth()->user()->name }}"
                                 class="l-nav-avatar">
                            <span class="l-nav-profile-name">{{ auth()->user()->name }}</span>
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" style="opacity:.5;flex-shrink:0;">
                                <path d="M3 5l4 4 4-4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <div class="l-nav-dropdown" id="lNavDropdown">
                            <div class="l-nav-dd-header">
                                <img src="{{ auth()->user()->avatarUrl() }}"
                                     alt="{{ auth()->user()->name }}"
                                     class="l-nav-dd-avatar">
                                <div>
                                    <div class="l-nav-dd-name">{{ auth()->user()->name }}</div>
                                    <div class="l-nav-dd-email">{{ auth()->user()->email }}</div>
                                </div>
                            </div>
                            <div class="l-nav-dd-sep"></div>
                            <a href="{{ route('dashboard') }}" class="l-nav-dd-item">Dashboard</a>
                            <a href="{{ route('profile') }}" class="l-nav-dd-item">Profile</a>
                            <a href="{{ route('statistics') }}" class="l-nav-dd-item">Thống kê</a>
                            <div class="l-nav-dd-sep"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="l-nav-dd-item l-nav-dd-logout w-100 text-start">Đăng xuất</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="l-nav-btn-ghost">Đăng nhập</a>
                    <a href="{{ route('register') }}" class="l-nav-btn">Đăng ký</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- ── Page content ── --}}
    @yield('content')

    {{-- ── Footer nhiều cột ── --}}
    <footer class="l-footer">
        <div class="container l-footer-inner">
            <div class="footer-main">
                <div class="footer-col">
                    <h4>EduFlash</h4>
                    <p>Nền tảng học tập thông minh với phương pháp lặp lại ngắt quãng và AI, giúp bạn ghi nhớ lâu hơn và học hiệu quả hơn.</p>
                    <div class="footer-social">
                        <a href="https://www.facebook.com/truongdeeptryyyy/" target="_blank" class="footer-social-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="https://www.facebook.com/messages/e2ee/t/1347541866611639/" target="_blank" class="footer-social-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.568 8.16l-3.542 5.66c-.14.224-.388.36-.656.36h-.016c-.268 0-.516-.136-.656-.36L9.432 8.16c-.14-.224-.14-.504 0-.728.14-.224.388-.36.656-.36h6.824c.268 0 .516.136.656.36.14.224.14.504 0 .728z"/></svg>
                        </a>
                    </div>
                </div>
                <div class="footer-col">
                    <h4>Dành cho học viên</h4>
                    <a href="{{ route('courses.index') }}" class="footer-link">Khóa học</a>
                    <a href="{{ route('courses.index') }}" class="footer-link">Làm quiz</a>
                    <a href="{{ route('courses.index') }}" class="footer-link">Nộp bài tập</a>
                    <a href="{{ route('statistics') }}" class="footer-link">Xem thống kê</a>
                    <a href="{{ route('profile') }}" class="footer-link">Quản lý hồ sơ</a>
                </div>
                <div class="footer-col">
                    <h4>Về nền tảng</h4>
                    <a href="{{ route('about') }}" class="footer-link">Về chúng tôi</a>
                    <a href="{{ route('contact') }}" class="footer-link">Liên hệ</a>
                    <a href="#" class="footer-link">Cơ chế bảo vệ</a>
                    <a href="#" class="footer-link">Tuyển dụng</a>
                </div>
                <div class="footer-col">
                    <h4>Tài nguyên</h4>
                    <a href="#" class="footer-link">Trung tâm trợ giúp</a>
                    <a href="#" class="footer-link">Blog & Tin tức</a>
                    <a href="#" class="footer-link">Cộng đồng học tập</a>
                    <a href="#" class="footer-link">Hướng dẫn sử dụng</a>
                </div>
                <div class="footer-col">
                    <h4>Pháp lý</h4>
                    <a href="#" class="footer-link">Điều khoản dịch vụ</a>
                    <a href="#" class="footer-link">Chính sách bảo mật</a>
                    <a href="#" class="footer-link">Quy định sử dụng</a>
                </div>
            </div>
            <div class="footer-bottom">
                <span class="footer-copy">© {{ date('Y') }} EduFlash. Đã đăng ký bản quyền.</span>
                <div class="footer-bottom-links">
                    <a href="#" class="footer-bottom-link">Điều khoản</a>
                    <a href="#" class="footer-bottom-link">Bảo mật</a>
                    <a href="#" class="footer-bottom-link">Cookie</a>
                    <a href="#" class="footer-bottom-link">Sitemap</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Floating Action Buttons --}}
    <div class="fab-container">
        <div class="fab-item">
            <button type="button" class="fab-btn" data-bs-toggle="modal" data-bs-target="#feedbackModal">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
            </button>
            <span class="fab-text">Góp ý</span>
        </div>
        <div class="fab-item">
            <button type="button" class="fab-btn" data-bs-toggle="modal" data-bs-target="#supportModal">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z"/></svg>
            </button>
            <span class="fab-text">Hỗ trợ</span>
        </div>
    </div>

    {{-- Modal Góp ý --}}
    <div class="modal fade feedback-modal" id="feedbackModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
                        Góp ý
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="feedback-info">
                        <div class="feedback-info-icon">i</div>
                        <p class="feedback-info-text">Ý kiến của bạn giúp chúng tôi cải thiện dịch vụ tốt hơn!</p>
                    </div>
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Email <span class="required">*</span></label>
                            <input type="email" class="form-control" placeholder="email@example.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nội dung <span class="required">*</span></label>
                            <textarea class="form-control" rows="4" placeholder="Nhập góp ý của bạn..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-submit w-100">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                            Gửi góp ý
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Hỗ trợ --}}
    <div class="modal fade feedback-modal" id="supportModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456zM16.894 20.567L16.5 21.75l-.394-1.183a2.25 2.25 0 00-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 001.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 001.423 1.423l1.183.394-1.183.394a2.25 2.25 0 00-1.423 1.423z"/></svg>
                        Hỗ trợ
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="feedback-info">
                        <div class="feedback-info-icon">i</div>
                        <p class="feedback-info-text">Chúng tôi sẽ phản hồi yêu cầu hỗ trợ của bạn trong thời gian sớm nhất!</p>
                    </div>
                    <form>
                        <div class="mb-3">
                            <label class="form-label">Email <span class="required">*</span></label>
                            <input type="email" class="form-control" placeholder="email@example.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Chủ đề <span class="required">*</span></label>
                            <select class="form-control" required>
                                <option value="">Chọn chủ đề...</option>
                                <option>Vấn đề kỹ thuật</option>
                                <option>Hướng dẫn sử dụng</option>
                                <option>Khác</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mô tả vấn đề <span class="required">*</span></label>
                            <textarea class="form-control" rows="4" placeholder="Mô tả chi tiết vấn đề bạn gặp phải..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-submit w-100">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                            Gửi yêu cầu hỗ trợ
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const btn = document.getElementById('lNavProfileBtn');
            const dropdown = document.getElementById('lNavDropdown');
            if (!btn || !dropdown) return;

            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                dropdown.classList.toggle('open');
            });

            document.addEventListener('click', function () {
                dropdown.classList.remove('open');
            });

            dropdown.addEventListener('click', function (e) {
                e.stopPropagation();
            });
        })();
    </script>
</body>
</html>
