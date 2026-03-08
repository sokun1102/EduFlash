@extends('layouts.landing')

@section('title', 'Trang chủ')

@section('content')
<style>
    body { background: #fff; }

    /* Hero gradient giống Về chúng tôi / Liên hệ */
    .home-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #2563eb 100%);
        padding: 80px 0 88px;
        position: relative;
        overflow: hidden;
    }
    .home-hero::before {
        content: '';
        position: absolute;
        top: -80px; right: -100px;
        width: 420px; height: 420px;
        background: rgba(56,189,248,.1);
        border-radius: 50%;
    }
    .home-hero::after {
        content: '';
        position: absolute;
        bottom: -60px; left: 10%;
        width: 240px; height: 240px;
        background: rgba(255,255,255,.04);
        border-radius: 50%;
    }
    .home-hero-inner { position: relative; z-index: 1; }
    .home-tag {
        display: inline-block;
        background: rgba(56,189,248,.2);
        border: 1px solid rgba(56,189,248,.35);
        color: #7dd3fc;
        font-size: 0.72rem; font-weight: 700;
        letter-spacing: .09em; text-transform: uppercase;
        padding: 5px 14px; border-radius: 999px; margin-bottom: 20px;
    }
    .home-hero h1 {
        font-size: clamp(2rem, 4vw, 3.2rem);
        font-weight: 800; color: #fff;
        line-height: 1.15; margin-bottom: 18px;
    }
    .home-hero h1 span { color: #38bdf8; }
    .home-hero p { color: rgba(255,255,255,.72); font-size: 1rem; max-width: 480px; line-height: 1.7; }
    .home-hero-btns { margin-top: 28px; display: flex; gap: 12px; flex-wrap: wrap; }
    .btn-hero-primary {
        background: #38bdf8; color: #0f172a;
        border: none; padding: 12px 24px;
        border-radius: 8px; font-weight: 700; font-size: 0.9rem;
        cursor: pointer; text-decoration: none; transition: background .15s;
    }
    .btn-hero-primary:hover { background: #7dd3fc; color: #0f172a; }
    .btn-hero-ghost {
        background: rgba(255,255,255,.1);
        border: 1px solid rgba(255,255,255,.3);
        color: #fff; padding: 12px 24px;
        border-radius: 8px; font-weight: 600; font-size: 0.9rem;
        cursor: pointer; text-decoration: none; transition: all .15s;
    }
    .btn-hero-ghost:hover { background: rgba(255,255,255,.2); color: #fff; }

    /* Stats bar — gây ấn tượng, hiệu ứng border chạy */
    .home-stats {
        background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e5e7eb;
        padding: 40px 0;
    }
    .hstat {
        text-align: center;
        background: #fff;
        border-radius: 16px;
        padding: 24px 16px;
        border: 1px solid #e2e8f0;
        position: relative;
        transition: transform .25s ease, box-shadow .25s ease;
    }
    .hstat::before {
        content: '';
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        border-radius: 16px;
        background: linear-gradient(45deg, #2563eb, #38bdf8, #60a5fa, #38bdf8, #2563eb);
        background-size: 400% 400%;
        opacity: 0;
        transition: opacity .3s;
        animation: borderRotate 2.5s linear infinite;
        z-index: 0;
    }
    .hstat::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        border-radius: 15px;
        background: #fff;
        z-index: 1;
    }
    .hstat > * { position: relative; z-index: 2; }
    @keyframes borderRotate {
        0% { background-position: 0% 50%; }
        100% { background-position: 200% 50%; }
    }
    .hstat:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(37,99,235,.15);
    }
    .hstat:hover::before { opacity: 1; }
    .hstat-icon {
        width: 48px;
        height: 48px;
        margin: 0 auto 12px;
        background: linear-gradient(135deg, #2563eb, #38bdf8);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(37,99,235,.2);
    }
    .hstat-icon svg {
        width: 24px;
        height: 24px;
        color: #fff;
    }
    .hstat-num {
        font-size: 2rem;
        font-weight: 900;
        background: linear-gradient(135deg, #2563eb, #38bdf8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        line-height: 1.2;
        margin-bottom: 6px;
    }
    .hstat-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #475569;
        margin-top: 0;
    }
    .hstat-desc {
        font-size: 0.72rem;
        color: #94a3b8;
        margin-top: 4px;
    }

    /* Section tiêu đề giống Về chúng tôi */
    .section-tag {
        display: inline-block; font-size: 0.72rem; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase;
        color: #2563eb; background: #eff6ff;
        padding: 4px 12px; border-radius: 999px; margin-bottom: 14px;
    }
    .section-title { font-size: 1.9rem; font-weight: 800; color: #0f172a; margin-bottom: 14px; }
    .section-sub { color: #6b7280; font-size: 0.95rem; line-height: 1.7; }

    /* Feature cards — tone xanh trắng, hiệu ứng */
    .features-section {
        background: linear-gradient(180deg, #eff6ff 0%, #dbeafe 50%, #f0f9ff 100%);
        padding: 72px 0;
        position: relative;
        overflow: hidden;
    }
    .features-section::before {
        content: '';
        position: absolute;
        top: -120px; right: -80px;
        width: 320px; height: 320px;
        background: rgba(59,130,246,.08);
        border-radius: 50%;
    }
    .features-section::after {
        content: '';
        position: absolute;
        bottom: -100px; left: -60px;
        width: 260px; height: 260px;
        background: rgba(147,197,253,.12);
        border-radius: 50%;
    }
    .features-section .container { position: relative; z-index: 1; }
    .home-feature-card {
        background: #fff;
        border-radius: 16px;
        padding: 28px 24px;
        border: 1px solid rgba(59,130,246,.12);
        height: 100%;
        box-shadow: 0 4px 20px rgba(37,99,235,.06);
        transition: transform .3s ease, box-shadow .3s ease, border-color .3s;
        position: relative;
        overflow: hidden;
    }
    .home-feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #2563eb, #38bdf8);
        opacity: 0.6;
        transition: opacity .3s;
    }
    .home-feature-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 40px rgba(37,99,235,.15);
        border-color: rgba(59,130,246,.25);
    }
    .home-feature-card:hover::before { opacity: 1; }
    .features-section .section-title { color: #1e40af; }
    .features-section .section-sub { color: #475569; }
    .home-feature-card h3 {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e40af;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .home-feature-card h3 .fe-icon {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        background: linear-gradient(135deg, #2563eb, #38bdf8);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .home-feature-card h3 .fe-icon svg {
        width: 18px;
        height: 18px;
        color: #fff;
    }
    .home-feature-card p { font-size: 0.88rem; color: #475569; line-height: 1.7; margin: 0; }

    /* Khóa học nổi bật — card đẹp mắt */
    .courses-section {
        padding: 72px 0;
        background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
    }
    .home-course-card {
        background: #fff;
        border-radius: 16px;
        padding: 0;
        height: 100%;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        transition: transform .25s ease, box-shadow .25s ease, border-color .25s;
    }
    .home-course-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(37,99,235,.12);
        border-color: #93c5fd;
    }
    .home-course-card-top {
        background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%);
        height: 8px;
    }
    .home-course-card-body {
        padding: 22px 20px;
    }
    .home-course-card .title {
        font-size: 1.05rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 8px;
        line-height: 1.4;
    }
    .home-course-card .meta {
        font-size: 0.82rem;
        color: #64748b;
        margin-bottom: 16px;
    }
    .home-course-card .btn {
        font-size: 0.85rem;
        padding: 8px 18px;
        border-radius: 8px;
        font-weight: 600;
        transition: all .2s;
    }
    .home-course-card:hover .btn {
        background: #1d4ed8;
    }
    .courses-section .section-title { color: #0f172a; }

    /* Hero visual bên phải */
    /* Hero carousel — hình ảnh kéo qua được */
    .home-hero-visual {
        background: rgba(255,255,255,.08);
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 20px;
        overflow: hidden;
    }
    .hero-carousel .carousel-inner { border-radius: 20px; }
    .hero-carousel .carousel-item { min-height: 280px; }
    .hero-carousel .carousel-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .hero-carousel .carousel-control-prev,
    .hero-carousel .carousel-control-next {
        width: 40px;
        height: 40px;
        top: 50%;
        transform: translateY(-50%);
        border-radius: 50%;
        background: rgba(0,0,0,.35);
        opacity: 1;
    }
    .hero-carousel .carousel-control-prev { left: 8px; }
    .hero-carousel .carousel-control-next { right: 8px; }
    .hero-carousel .carousel-indicators { margin-bottom: 8px; }
    .hero-carousel .carousel-indicators [data-bs-target] {
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }

    /* CTA giống Về chúng tôi */
    .cta-home {
        padding: 80px 0;
        background: linear-gradient(135deg, #1e40af 0%, #0ea5e9 100%);
        text-align: center; color: #fff;
        position: relative; overflow: hidden;
    }
    .cta-home::before {
        content: '';
        position: absolute;
        top: -60px; right: -60px;
        width: 280px; height: 280px;
        background: rgba(255,255,255,.06);
        border-radius: 50%;
    }
    .cta-home > .container { position: relative; z-index: 1; }
    .cta-home h2 { font-size: 2rem; font-weight: 800; margin-bottom: 12px; }
    .cta-home p { color: rgba(255,255,255,.78); font-size: 1rem; margin-bottom: 32px; }
    .cta-btn-white {
        background: #fff; color: #1e40af;
        border: none; padding: 14px 30px;
        border-radius: 8px; font-weight: 700;
        font-size: 0.95rem; text-decoration: none;
        display: inline-block; transition: all .15s;
    }
    .cta-btn-white:hover { background: #eff6ff; color: #1e40af; }
    .cta-btn-outline {
        background: transparent; color: #fff;
        border: 2px solid rgba(255,255,255,.45);
        padding: 12px 30px; border-radius: 8px;
        font-weight: 600; font-size: 0.95rem;
        text-decoration: none; display: inline-block; transition: all .15s;
    }
    .cta-btn-outline:hover { border-color: #fff; background: rgba(255,255,255,.1); }

    /* Đối tác — marquee, dừng + sáng khi hover */
    .partners-section {
        padding: 64px 0;
        background: #fafbfc;
        border-bottom: 1px solid #e5e7eb;
        overflow: hidden;
    }
    .partners-title {
        text-align: center;
        font-size: 0.95rem;
        font-weight: 500;
        color: #64748b;
        margin-bottom: 32px;
    }
    .partners-marquee-wrap {
        position: relative;
        overflow: hidden;
    }
    .partners-marquee {
        display: flex;
        width: max-content;
        animation: partnersScroll 40s linear infinite;
    }
    .partners-marquee-wrap:hover .partners-marquee { animation-play-state: paused; }
    @keyframes partnersScroll {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .partner-item {
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 140px;
        height: 64px;
        margin: 0 20px;
        padding: 12px 18px;
        background: #fafbfc;
        transition: filter .25s;
        cursor: default;
    }
    .partner-item img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
        filter: grayscale(0.5) brightness(0.92);
        transition: filter .3s ease;
    }
    .partner-item:hover img {
        filter: grayscale(0) brightness(1.08);
    }
    @media (min-width: 768px) {
        .partner-item { width: 160px; height: 72px; margin: 0 24px; }
    }

    /* Video section — gọn, cân đối */
    .video-section {
        padding: 48px 0 56px;
        background: #fff;
    }
    .video-section .section-tag { margin-bottom: 10px; }
    .video-section .section-title { font-size: 1.5rem; margin-bottom: 8px; }
    .video-section .section-sub { font-size: 0.9rem; margin-bottom: 0; }
    .video-wrap {
        position: relative;
        width: 100%;
        max-width: 720px;
        margin: 0 auto;
        padding-bottom: 56.25%;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 24px rgba(0,0,0,.08);
    }
    .video-wrap iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

</style>

@php
    $heroCourseTitle = $heroQuestion?->quiz?->course?->title ?? 'Khóa học mới nhất';
    $heroQuestionText = $heroQuestion?->content ?? 'Bắt đầu làm quiz để hệ thống hiển thị câu hỏi thực tế của bạn.';
@endphp

{{-- Hero — cùng style với Về chúng tôi / Liên hệ --}}
<section class="home-hero">
    <div class="container home-hero-inner">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="home-tag">Nền tảng học tập #1 Việt Nam</div>
                <h1>Học tập thông minh hơn với<br><span>EduFlash</span></h1>
                <p>Tối ưu hoá khả năng ghi nhớ dài hạn với phương pháp lặp lại ngắt quãng (Spaced Repetition) kết hợp AI thông minh.</p>
                <div class="home-hero-btns">
                    <a href="{{ route('register') }}" class="btn-hero-primary">Bắt đầu miễn phí</a>
                    <a href="{{ route('courses.index') }}" class="btn-hero-ghost">Xem khóa học</a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="home-hero-visual">
                    <div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="4500">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true"></button>
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
                        </div>
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="{{ asset('images/logos/partners/3-1735290195.jpg') }}" class="d-block w-100" alt="EduFlash">
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('images/logos/partners/278498123.jpeg') }}" class="d-block w-100" alt="EduFlash">
                            </div>
                            <div class="carousel-item">
                                <img src="{{ asset('images/logos/partners/lms-la-gi-17352880315861002847300-0-0-416-740-crop-17352880372491119566492.webp') }}" class="d-block w-100" alt="EduFlash">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Trước</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Sau</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Stats bar — số liệu gây ấn tượng --}}
<div class="home-stats">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="hstat">
                    <div class="hstat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                    </div>
                    <div class="hstat-num">{{ $totalUsers > 0 ? number_format($totalUsers) : '500+' }}</div>
                    <div class="hstat-label">Học viên đang dùng</div>
                    <div class="hstat-desc">Tăng trưởng mỗi ngày</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="hstat">
                    <div class="hstat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                    </div>
                    <div class="hstat-num">{{ $totalCards > 0 ? number_format($totalCards) : '1K+' }}</div>
                    <div class="hstat-label">Thẻ flashcards</div>
                    <div class="hstat-desc">Kiến thức đa dạng</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="hstat">
                    <div class="hstat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/></svg>
                    </div>
                    <div class="hstat-num">{{ $satisfactionRate > 0 ? $satisfactionRate : '95' }}%</div>
                    <div class="hstat-label">Tỷ lệ hài lòng</div>
                    <div class="hstat-desc">Phản hồi tích cực</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="hstat">
                    <div class="hstat-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="hstat-num">{{ $averageAccuracy > 0 ? $averageAccuracy : '88' }}%</div>
                    <div class="hstat-label">Độ chính xác trung bình</div>
                    <div class="hstat-desc">Kết quả học tập</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Đối tác — marquee tự động trải dài full-width --}}
<section class="partners-section">
    <div class="container text-center mb-0">
        <p class="partners-title">Được tin tưởng bởi các doanh nghiệp hàng đầu Việt Nam</p>
    </div>
    <div class="partners-marquee-wrap">
        <div class="partners-marquee">
            @php
                $partnerImages = [
                    ['src' => 'partner-education.png', 'alt' => 'Giáo dục'],
                    ['src' => 'partner-book.png', 'alt' => 'Học tập'],
                ];
            @endphp
            @php $allPartners = array_merge($partnerImages, $partnerImages, $partnerImages); @endphp
            @foreach (array_merge($allPartners, $allPartners) as $p)
                <div class="partner-item">
                    <img src="{{ asset('images/logos/partners/' . $p['src']) }}" alt="{{ $p['alt'] }}" loading="lazy">
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Tính năng — giống Giá trị cốt lõi --}}
<section class="features-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-tag">Tiêu chuẩn vượt trội</div>
            <h2 class="section-title">EduFlash cung cấp những công cụ hiện đại nhất</h2>
            <p class="section-sub" style="max-width:540px;margin:0 auto;">Tối ưu tiến trình học tập của bạn bằng công nghệ AI và dữ liệu cá nhân hoá.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="home-feature-card">
                    <h3>
                        <span class="fe-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                        </span>
                        AI Flashcards
                    </h3>
                    <p>Tự động tạo bộ thẻ từ bài học và tối ưu lịch ôn tập theo tốc độ của bạn.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="home-feature-card">
                    <h3>
                        <span class="fe-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
                        </span>
                        Cộng đồng học tập
                    </h3>
                    <p>Học nhóm, chia sẻ bộ thẻ và trao đổi kiến thức cùng người học khác.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="home-feature-card">
                    <h3>
                        <span class="fe-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                        </span>
                        Thống kê chi tiết
                    </h3>
                    <p>Theo dõi tiến bộ, điểm yếu và nhận gợi ý chính xác để học hiệu quả hơn.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Video giới thiệu --}}
<section class="video-section">
    <div class="container">
        <div class="text-center mb-4">
            <div class="section-tag">Giới thiệu</div>
            <h2 class="section-title">Xem video EduFlash</h2>
            <p class="section-sub" style="max-width:440px;margin:0 auto;">Tìm hiểu cách EduFlash giúp bạn học nhanh hơn và ghi nhớ lâu hơn.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-12" style="max-width:720px;margin:0 auto;">
                <div class="video-wrap">
                    <iframe
                        src="https://www.youtube.com/embed/2UBKuQ7JSPU?start=105"
                        title="EduFlash - Giới thiệu"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

@if ($featuredCourses->isNotEmpty())
{{-- Khóa học nổi bật — giống section mission-card --}}
<section class="courses-section">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <div class="section-tag">Khóa học</div>
                <h2 class="section-title mb-0">Khóa học nổi bật</h2>
            </div>
            <a href="{{ route('courses.index') }}" class="btn btn-outline-primary btn-sm">Xem tất cả</a>
        </div>
        <div class="row g-4">
            @foreach ($featuredCourses as $course)
            <div class="col-md-4">
                <a href="{{ route('courses.show', $course) }}" class="text-decoration-none">
                    <div class="home-course-card">
                        <div class="home-course-card-top"></div>
                        <div class="home-course-card-body">
                            <div class="title">{{ $course->title }}</div>
                            <div class="meta">{{ $course->lessons_count }} bài học · {{ $course->quizzes_count }} quiz</div>
                            <span class="btn btn-primary btn-sm">Vào học</span>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA — cùng style với Về chúng tôi --}}
<section class="cta-home">
    <div class="container">
        <h2>Sẵn sàng nâng tầm kiến thức của bạn?</h2>
        <p>Gia nhập cộng đồng học viên thông minh. Bắt đầu ngay hôm nay.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('register') }}" class="cta-btn-white">Đăng ký ngay</a>
            <a href="{{ route('courses.index') }}" class="cta-btn-outline">Tìm hiểu thêm</a>
        </div>
    </div>
</section>

@endsection
