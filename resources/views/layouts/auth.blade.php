<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Đăng nhập') - EduMini</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: system-ui, -apple-system, sans-serif;
        }

        .auth-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .auth-header {
            padding: 20px 40px;
        }
        .auth-header .logo-text {
            font-size: 1.25rem;
            font-weight: 700;
            color: #1e293b;
        }
        .auth-header .nav-link-auth {
            color: #64748b;
            font-size: 0.9rem;
            text-decoration: none;
        }
        .auth-header .nav-link-auth:hover {
            color: #334155;
        }

        .auth-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            max-width: 960px;
        }

        .auth-hero {
            background: linear-gradient(180deg, #f1f5f9 0%, #e2e8f0 100%);
            height: 100%;
            min-height: 420px;
        }
        .auth-hero .hero-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            line-height: 1.3;
        }
        .auth-hero .hero-desc {
            font-size: 0.9rem;
            color: #64748b;
            line-height: 1.6;
        }
        .auth-hero .hero-illus {
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-hero .hero-illus img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .auth-form-area {
            padding: 2.5rem 2.5rem 2rem;
        }
        .auth-form-area .form-control {
            border-radius: 12px;
            padding: 10px 16px;
            border-color: #e2e8f0;
        }
        .auth-form-area .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .btn-auth-primary {
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
            width: 100%;
        }
        .btn-auth-primary:hover {
            background: #1d4ed8;
            color: #fff;
        }
        .auth-divider {
            display: none;
        }
        .btn-social {
            border: 1px solid #e2e8f0;
            background: #fff;
            border-radius: 12px;
            padding: 10px 16px;
            font-size: 0.9rem;
            color: #475569;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            flex: 1;
        }
        .btn-social:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #334155;
        }

        .auth-footer {
            padding: 24px 40px;
            border-top: 1px solid #f1f5f9;
        }
        .auth-footer .copyright {
            font-size: 0.8rem;
            color: #94a3b8;
        }
        .auth-footer .footer-links {
            font-size: 0.8rem;
            color: #94a3b8;
            text-decoration: none;
        }
        .auth-footer .footer-links:hover {
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <header class="auth-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <span class="rounded-circle bg-primary d-inline-flex align-items-center justify-content-center text-white fw-bold" style="width: 36px; height: 36px; font-size: 1rem;">E</span>
                <span class="logo-text">EduMini</span>
            </div>
            <nav class="d-flex align-items-center gap-4">
                <a href="{{ route('courses.index') }}" class="nav-link-auth">Khóa học</a>
                <a href="{{ route('about') }}" class="nav-link-auth">Về chúng tôi</a>
                <a href="{{ route('contact') }}" class="nav-link-auth">Liên hệ</a>
                @if (request()->routeIs('login'))
                    <a href="{{ route('register') }}" class="btn btn-primary rounded-3 px-4 py-2" style="font-weight: 600;">Đăng ký</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-3 px-4 py-2">Đăng nhập</a>
                @endif
            </nav>
        </header>

        <main class="flex-grow-1 d-flex align-items-center justify-content-center py-4 px-3">
            <div class="auth-card row g-0 w-100">
                <div class="col-lg-6 auth-hero d-flex flex-column justify-content-center p-5">
                    <h1 class="hero-title mb-3">Học tập thông minh hơn cùng EduMini</h1>
                    <p class="hero-desc mb-4">
                        Tham gia cùng hàng ngàn học sinh đang chinh phục kiến thức mỗi ngày thông qua nền tảng học tập tương tác hiện đại nhất.
                    </p>
                    <div class="hero-illus mt-2" style="aspect-ratio: 1; max-height: 280px;">
                        <img src="{{ asset('images/lms-hero.png') }}" alt="LMS - Nền tảng học tập" class="w-100 h-100" style="object-fit: contain;">
                    </div>
                </div>
                <div class="col-lg-6 auth-form-area">
                    @yield('content')
                </div>
            </div>
        </main>

        <footer class="auth-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="copyright">© {{ date('Y') }} EduMini. Tất cả quyền được bảo lưu.</span>
            <div class="d-flex gap-3">
                <a href="#" class="footer-links">Điều khoản dịch vụ</a>
                <a href="#" class="footer-links">Chính sách bảo mật</a>
                <a href="#" class="footer-links">Trợ giúp</a>
            </div>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
