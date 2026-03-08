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
            background: #f1f5f9;
            color: #0f172a;
            margin: 0;
        }

        /* ── Layout shell ── */
        .app-shell { min-height: 100vh; }

        /* ── Sidebar ── */
        .sidebar {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 0;
            min-height: calc(100vh - 2rem);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Brand header */
        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 18px 18px 14px;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
        }
        .sidebar-brand-dot {
            width: 34px; height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, #2563eb 0%, #38bdf8 100%);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1rem;
            flex-shrink: 0;
        }
        .sidebar-brand-text { font-weight: 700; font-size: 1rem; color: #0f172a; }
        .sidebar-brand-tag { font-size: 0.72rem; color: #94a3b8; margin-top: 1px; }

        /* Nav */
        .sidebar-nav { padding: 12px 10px; flex: 1; }
        .sidebar-section-label {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: #94a3b8;
            padding: 0 8px;
            margin: 14px 0 6px;
        }
        .sidebar-section-label:first-child { margin-top: 2px; }
        .s-nav-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 10px;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 500;
            color: #475569;
            text-decoration: none;
            transition: all .15s;
            margin-bottom: 2px;
        }
        .s-nav-link:hover { background: #f1f5f9; color: #0f172a; }
        .s-nav-link.active {
            background: #eff6ff;
            color: #2563eb;
            font-weight: 600;
        }
        .s-nav-link.active .s-nav-dot { background: #2563eb; }
        .s-nav-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: #cbd5e1;
            flex-shrink: 0;
            transition: background .15s;
        }

        /* Sidebar bottom user card */
        .sidebar-user-card {
            margin: 0 10px 10px;
            padding: 12px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        .sidebar-user-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e2e8f0;
            flex-shrink: 0;
        }
        .sidebar-user-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-user-streak {
            font-size: 0.72rem;
            color: #64748b;
            margin-top: 1px;
        }

        /* Streak badge */
        .streak-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            background: linear-gradient(135deg, #eff6ff 0%, #e0f2fe 100%);
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 7px 10px;
            margin-top: 8px;
        }
        .streak-badge-num {
            font-size: 1rem;
            font-weight: 800;
            color: #2563eb;
            line-height: 1;
        }
        .streak-badge-label {
            font-size: 0.72rem;
            color: #64748b;
            line-height: 1.3;
        }

        /* ── Main content ── */
        .main-content {
            min-height: calc(100vh - 2rem);
            border-radius: 16px;
            background: #fff;
            border: 1px solid #e2e8f0;
            padding: 0;
            overflow: hidden;
        }

        /* Topbar */
        .app-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 24px;
            border-bottom: 1px solid #f1f5f9;
            background: #fff;
        }
        .topbar-title { font-size: 1.25rem; font-weight: 700; color: #0f172a; }
        .topbar-subtitle { font-size: 0.82rem; color: #94a3b8; margin-top: 2px; }

        /* Topbar avatar dropdown */
        .topbar-profile-wrap { position: relative; }
        .topbar-profile-btn {
            display: flex; align-items: center; gap: 8px;
            background: #f8fafc; border: 1px solid #e2e8f0;
            border-radius: 999px; padding: 5px 14px 5px 5px;
            cursor: pointer; font-size: 0.85rem; font-weight: 500;
            color: #0f172a; transition: all .15s;
        }
        .topbar-profile-btn:hover { background: #f1f5f9; border-color: #cbd5e1; }
        .topbar-avatar {
            width: 28px; height: 28px; border-radius: 50%;
            object-fit: cover; border: 2px solid #e2e8f0; flex-shrink: 0;
        }
        .topbar-profile-name {
            max-width: 110px;
            overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
        }
        .topbar-dropdown {
            display: none;
            position: absolute; top: calc(100% + 8px); right: 0;
            background: #fff; border: 1px solid #e5e7eb;
            border-radius: 14px; min-width: 210px;
            box-shadow: 0 10px 40px rgba(0,0,0,.12);
            z-index: 999; overflow: hidden;
        }
        .topbar-dropdown.open { display: block; }
        .td-header { display: flex; align-items: center; gap: 10px; padding: 14px 16px; }
        .td-avatar { width: 36px; height: 36px; border-radius: 50%; object-fit: cover; border: 2px solid #e2e8f0; flex-shrink: 0; }
        .td-name { font-size: 0.88rem; font-weight: 700; color: #0f172a; }
        .td-email { font-size: 0.73rem; color: #9ca3af; margin-top: 1px; word-break: break-all; }
        .td-sep { height: 1px; background: #f3f4f6; }
        .td-item { display: block; padding: 10px 16px; font-size: 0.875rem; color: #374151; text-decoration: none; background: none; border: none; cursor: pointer; transition: background .1s; width: 100%; text-align: left; }
        .td-item:hover { background: #f8fafc; color: #0f172a; }
        .td-item-danger { color: #dc2626; }
        .td-item-danger:hover { background: #fef2f2; color: #b91c1c; }

        /* Main content body */
        .main-body { padding: 20px 24px 28px; }

        /* Surface card */
        .surface-card { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px; padding: 16px; }
    </style>
</head>
<body>
    <div class="container-fluid app-shell py-3 py-md-3">
        <div class="row g-3">
            {{-- ── Sidebar ── --}}
            <aside class="col-md-3 col-lg-2">
                <div class="sidebar">
                    {{-- Brand --}}
                    <a href="{{ route('home') }}" class="sidebar-brand">
                        <span class="sidebar-brand-dot">E</span>
                        <div>
                            <div class="sidebar-brand-text">EduFlash</div>
                            <div class="sidebar-brand-tag">Nền tảng LMS</div>
                        </div>
                    </a>

                    {{-- Nav --}}
                    <nav class="sidebar-nav">
                        <div class="sidebar-section-label">Chính</div>
                        <a href="{{ route('home') }}" class="s-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                            <span class="s-nav-dot"></span> Trang chủ
                        </a>
                        @auth
                            <a href="{{ route('dashboard') }}" class="s-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                <span class="s-nav-dot"></span> Dashboard
                            </a>
                        @endauth
                        <a href="{{ route('courses.index') }}" class="s-nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                            <span class="s-nav-dot"></span> Khóa học
                        </a>

                        @auth
                            <div class="sidebar-section-label">Học tập</div>
                            <a href="{{ route('statistics') }}" class="s-nav-link {{ request()->routeIs('statistics') ? 'active' : '' }}">
                                <span class="s-nav-dot"></span> Thống kê
                            </a>
                            <a href="{{ route('profile') }}" class="s-nav-link {{ request()->routeIs('profile') ? 'active' : '' }}">
                                <span class="s-nav-dot"></span> Profile
                            </a>
                        @endauth

                        <div class="sidebar-section-label">Khám phá</div>
                        <a href="{{ route('about') }}" class="s-nav-link {{ request()->routeIs('about') ? 'active' : '' }}">
                            <span class="s-nav-dot"></span> Về chúng tôi
                        </a>
                        <a href="{{ route('contact') }}" class="s-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                            <span class="s-nav-dot"></span> Liên hệ
                        </a>
                    </nav>

                    {{-- Bottom user card --}}
                    @auth
                        <div class="sidebar-user-card">
                            <div class="sidebar-user-row">
                                <img src="{{ auth()->user()->avatarUrl() }}"
                                     alt="{{ auth()->user()->name }}"
                                     class="sidebar-user-avatar">
                                <div style="min-width:0;">
                                    <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                                    <div class="sidebar-user-streak">
                                        🔥 {{ auth()->user()->streak_count ?? 0 }} ngày streak
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="px-3 pb-3">
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm w-100 rounded-3 mb-2">Đăng nhập</a>
                            <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-sm w-100 rounded-3">Đăng ký</a>
                        </div>
                    @endauth
                </div>
            </aside>

            {{-- ── Main content ── --}}
            <main class="col-md-9 col-lg-10">
                <div class="main-content">
                    {{-- Topbar --}}
                    <div class="app-topbar">
                        <div>
                            <div class="topbar-title">@yield('title', 'Trang chủ')</div>
                            <div class="topbar-subtitle">Tiếp tục học tập và nâng cao kỹ năng cùng EduFlash.</div>
                        </div>
                        @auth
                            <div class="topbar-profile-wrap">
                                <button class="topbar-profile-btn" id="topbarProfileBtn" type="button">
                                    <img src="{{ auth()->user()->avatarUrl() }}"
                                         alt="{{ auth()->user()->name }}"
                                         class="topbar-avatar">
                                    <span class="topbar-profile-name">{{ auth()->user()->name }}</span>
                                    <svg width="13" height="13" viewBox="0 0 14 14" fill="none" style="opacity:.4;flex-shrink:0;">
                                        <path d="M3 5l4 4 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                                <div class="topbar-dropdown" id="topbarDropdown">
                                    <div class="td-header">
                                        <img src="{{ auth()->user()->avatarUrl() }}"
                                             alt="{{ auth()->user()->name }}"
                                             class="td-avatar">
                                        <div>
                                            <div class="td-name">{{ auth()->user()->name }}</div>
                                            <div class="td-email">{{ auth()->user()->email }}</div>
                                        </div>
                                    </div>
                                    <div class="td-sep"></div>
                                    <a href="{{ route('dashboard') }}" class="td-item">Dashboard</a>
                                    <a href="{{ route('profile') }}" class="td-item">Profile</a>
                                    <a href="{{ route('statistics') }}" class="td-item">Thống kê</a>
                                    <div class="td-sep"></div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="td-item td-item-danger">Đăng xuất</button>
                                    </form>
                                </div>
                            </div>
                        @endauth
                    </div>

                    {{-- Flash messages --}}
                    <div class="main-body pb-0 pt-3">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                    </div>

                    {{-- Page content --}}
                    <div class="main-body">
                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const btn = document.getElementById('topbarProfileBtn');
            const dropdown = document.getElementById('topbarDropdown');
            if (!btn || !dropdown) return;
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                dropdown.classList.toggle('open');
            });
            document.addEventListener('click', function () {
                dropdown.classList.remove('open');
            });
            dropdown.addEventListener('click', function (e) { e.stopPropagation(); });
        })();
    </script>
</body>
</html>
