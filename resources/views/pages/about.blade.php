@extends('layouts.landing')

@section('title', 'Về chúng tôi')

@section('content')
<style>
    body { background: #fff; }

    /* Hero xanh gradient đậm */
    .about-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #2563eb 100%);
        padding: 80px 0 88px;
        position: relative;
        overflow: hidden;
    }
    .about-hero::before {
        content: '';
        position: absolute;
        top: -80px; right: -100px;
        width: 420px; height: 420px;
        background: rgba(56,189,248,.1);
        border-radius: 50%;
    }
    .about-hero::after {
        content: '';
        position: absolute;
        bottom: -60px; left: 10%;
        width: 240px; height: 240px;
        background: rgba(255,255,255,.04);
        border-radius: 50%;
    }
    .about-hero-inner { position: relative; z-index: 1; }
    .about-tag {
        display: inline-block;
        background: rgba(56,189,248,.2);
        border: 1px solid rgba(56,189,248,.35);
        color: #7dd3fc;
        font-size: 0.72rem; font-weight: 700;
        letter-spacing: .09em; text-transform: uppercase;
        padding: 5px 14px; border-radius: 999px; margin-bottom: 20px;
    }
    .about-hero h1 {
        font-size: clamp(2rem, 4vw, 3.2rem);
        font-weight: 800; color: #fff;
        line-height: 1.15; margin-bottom: 18px;
    }
    .about-hero h1 span { color: #38bdf8; }
    .about-hero p { color: rgba(255,255,255,.72); font-size: 1rem; max-width: 480px; line-height: 1.7; }
    .about-hero-btns { margin-top: 28px; display: flex; gap: 12px; flex-wrap: wrap; }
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

    /* Stats dưới hero */
    .about-stats {
        background: #f8fafc;
        border-bottom: 1px solid #e5e7eb;
        padding: 24px 0;
    }
    .astat { text-align: center; }
    .astat-num { font-size: 1.6rem; font-weight: 800; color: #2563eb; line-height: 1; }
    .astat-label { font-size: 0.78rem; color: #6b7280; margin-top: 4px; }

    /* Sứ mệnh */
    .mission-section { padding: 72px 0; }
    .section-tag {
        display: inline-block; font-size: 0.72rem; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase;
        color: #2563eb; background: #eff6ff;
        padding: 4px 12px; border-radius: 999px; margin-bottom: 14px;
    }
    .section-title { font-size: 1.9rem; font-weight: 800; color: #0f172a; margin-bottom: 14px; }
    .section-sub { color: #6b7280; font-size: 0.95rem; line-height: 1.7; }
    .mission-card {
        background: #fff; border: 1px solid #e5e7eb;
        border-radius: 16px; padding: 28px;
        border-left: 4px solid #2563eb;
        height: 100%;
    }
    .mission-card h3 { font-size: 1.05rem; font-weight: 700; color: #0f172a; margin-bottom: 10px; }
    .mission-card p { font-size: 0.88rem; color: #6b7280; line-height: 1.7; margin: 0; }

    /* Giá trị cốt lõi — card nổi bật */
    .values-section {
        background: linear-gradient(180deg, #eff6ff 0%, #f0f9ff 100%);
        padding: 72px 0;
    }
    .value-card {
        background: #fff; border-radius: 16px;
        padding: 32px 24px;
        border-top: 3px solid #2563eb;
        height: 100%;
        box-shadow: 0 2px 16px rgba(37,99,235,.07);
        transition: transform .2s, box-shadow .2s;
    }
    .value-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 32px rgba(37,99,235,.14);
    }
    .value-num {
        font-size: 2.2rem; font-weight: 900;
        color: #bfdbfe; line-height: 1; margin-bottom: 14px;
    }
    .value-title { font-size: 1rem; font-weight: 700; color: #0f172a; margin-bottom: 8px; }
    .value-desc { font-size: 0.85rem; color: #6b7280; line-height: 1.7; }

    /* Tác giả */
    .team-section { padding: 72px 0; background: #fff; }
    .team-profile-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 20px;
        overflow: hidden;
        max-width: 680px;
        margin: 0 auto;
        display: flex;
        align-items: stretch;
    }
    .team-profile-left {
        background: linear-gradient(160deg, #1e3a8a 0%, #2563eb 100%);
        padding: 40px 32px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 220px;
    }
    .team-avatar-circle {
        width: 88px; height: 88px; border-radius: 50%;
        background: rgba(255,255,255,.2);
        border: 3px solid rgba(255,255,255,.4);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; font-weight: 800; color: #fff;
        margin-bottom: 16px; letter-spacing: .04em;
    }
    .team-profile-name { color: #fff; font-weight: 700; font-size: 1rem; text-align: center; }
    .team-profile-role {
        color: rgba(255,255,255,.7); font-size: 0.78rem;
        text-align: center; margin-top: 4px;
    }
    .team-profile-right { padding: 36px 32px; flex: 1; }
    .team-profile-right h3 { font-size: 1.1rem; font-weight: 700; color: #0f172a; margin-bottom: 12px; }
    .team-profile-right p { font-size: 0.88rem; color: #6b7280; line-height: 1.75; margin-bottom: 20px; }
    .team-tech-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 20px; }
    .tech-tag {
        background: #eff6ff; color: #1d4ed8;
        font-size: 0.75rem; font-weight: 600;
        padding: 4px 10px; border-radius: 6px;
        border: 1px solid #dbeafe;
    }
    .team-contact-row { display: flex; gap: 8px; flex-wrap: wrap; }
    .team-contact-btn {
        font-size: 0.8rem; font-weight: 600;
        padding: 7px 14px; border-radius: 7px;
        text-decoration: none; transition: all .15s;
    }
    .btn-fb {
        background: #1d4ed8; color: #fff;
        border: 1px solid #1d4ed8;
    }
    .btn-fb:hover { background: #1e40af; color: #fff; }
    .btn-mess {
        background: #fff; color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }
    .btn-mess:hover { background: #eff6ff; color: #1d4ed8; }
    .btn-mail {
        background: #fff; color: #374151;
        border: 1px solid #d1d5db;
    }
    .btn-mail:hover { background: #f9fafb; color: #374151; }

    /* CTA */
    .cta-about {
        padding: 80px 0;
        background: linear-gradient(135deg, #1e40af 0%, #0ea5e9 100%);
        text-align: center; color: #fff;
        position: relative; overflow: hidden;
    }
    .cta-about::before {
        content: '';
        position: absolute;
        top: -60px; right: -60px;
        width: 280px; height: 280px;
        background: rgba(255,255,255,.06);
        border-radius: 50%;
    }
    .cta-about > .container { position: relative; z-index: 1; }
    .cta-about h2 { font-size: 2rem; font-weight: 800; margin-bottom: 12px; }
    .cta-about p { color: rgba(255,255,255,.78); font-size: 1rem; margin-bottom: 32px; }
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
</style>

{{-- Hero --}}
<section class="about-hero">
    <div class="container about-hero-inner">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="about-tag">Về chúng tôi</div>
                <h1>Trao quyền học tập qua<br><span>công nghệ AI</span> thông minh.</h1>
                <p>EduFlash hướng đến sứ mệnh làm cho việc học trở nên nhanh hơn, thông minh hơn và dễ tiếp cận hơn với tất cả mọi người. Nền tảng của thói quen học tập trong thời đại số.</p>
                <div class="about-hero-btns">
                    <a href="{{ route('register') }}" class="btn-hero-primary">Bắt đầu miễn phí</a>
                    <a href="{{ route('contact') }}" class="btn-hero-ghost">Liên hệ chúng tôi</a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:20px;padding:32px;text-align:center;">
                    <div style="font-size:0.75rem;text-transform:uppercase;letter-spacing:.08em;color:rgba(255,255,255,.5);margin-bottom:14px;">Kết quả học tập</div>
                    <div style="font-size:3rem;font-weight:900;color:#38bdf8;line-height:1;">94%</div>
                    <div style="color:rgba(255,255,255,.65);font-size:0.88rem;margin-top:8px;">Học viên cải thiện điểm số<br>sau 4 tuần sử dụng</div>
                    <div style="margin-top:24px;height:1px;background:rgba(255,255,255,.12);"></div>
                    <div style="margin-top:20px;display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                        <div>
                            <div style="font-size:1.4rem;font-weight:800;color:#fff;">Laravel</div>
                            <div style="font-size:0.75rem;color:rgba(255,255,255,.5);">Framework chính</div>
                        </div>
                        <div>
                            <div style="font-size:1.4rem;font-weight:800;color:#fff;">MySQL</div>
                            <div style="font-size:0.75rem;color:rgba(255,255,255,.5);">Database</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Stats --}}
<div class="about-stats">
    <div class="container">
        <div class="row g-3 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="astat">
                    <div class="astat-num">6+</div>
                    <div class="astat-label">Khóa học có sẵn</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="astat">
                    <div class="astat-num">30+</div>
                    <div class="astat-label">Câu hỏi quiz</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="astat">
                    <div class="astat-num">MVC</div>
                    <div class="astat-label">Kiến trúc chuẩn</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="astat">
                    <div class="astat-num">100%</div>
                    <div class="astat-label">Dữ liệu thực tế</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Sứ mệnh & Tầm nhìn --}}
<section class="mission-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-4">
                <div class="section-tag">Mục tiêu</div>
                <h2 class="section-title">Tại sao chúng tôi xây dựng EduFlash?</h2>
                <p class="section-sub">Chúng tôi tin vào sức mạnh của công nghệ để thu hẹp khoảng cách giáo dục và giải phóng tiềm năng học tập của mỗi người.</p>
            </div>
            <div class="col-lg-8">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="mission-card h-100">
                            <h3>Sứ mệnh</h3>
                            <p>Tăng tốc quá trình học bằng cách tận dụng AI để tạo ra trải nghiệm học tập cá nhân hoá, hiệu quả và thích ứng với tốc độ của từng người.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mission-card h-100">
                            <h3>Tầm nhìn</h3>
                            <p>Hướng tới một nền giáo dục công bằng, nơi mỗi học viên đều có thể tiếp cận công cụ học tập đẳng cấp bất kể hoàn cảnh kinh tế hay vị trí địa lý.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Giá trị cốt lõi --}}
<section class="values-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-tag">Nguyên tắc</div>
            <h2 class="section-title">Giá trị cốt lõi</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="value-card">
                    <div class="value-num">01</div>
                    <div class="value-title">Đổi mới sáng tạo</div>
                    <div class="value-desc">Không ngừng vượt qua giới hạn của AI để tạo ra những công cụ thực sự giúp ích cho việc học tập hàng ngày.</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="value-card">
                    <div class="value-num">02</div>
                    <div class="value-title">Cộng đồng</div>
                    <div class="value-desc">Học cùng nhau sẽ tốt hơn. Chúng tôi xây dựng không gian để kiến thức được chia sẻ và sự phát triển được nhân lên.</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="value-card">
                    <div class="value-num">03</div>
                    <div class="value-title">Khả năng tiếp cận</div>
                    <div class="value-desc">Giáo dục chất lượng không nên là đặc quyền của một vài người. Chúng tôi phấn đấu mang lại bình đẳng trong học tập.</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Tác giả --}}
<section class="team-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-tag">Tác giả</div>
            <h2 class="section-title">Người xây dựng dự án</h2>
            <p class="section-sub" style="max-width:520px;margin:0 auto;">Dự án được phát triển độc lập bởi sinh viên trong khuôn khổ môn học thực hành.</p>
        </div>
        <div class="team-profile-card">
            <div class="team-profile-left">
                <div class="team-avatar-circle">DNT</div>
                <div class="team-profile-name">Đặng Nhựt Trường</div>
                <div class="team-profile-role">Sinh viên CNTT</div>
            </div>
            <div class="team-profile-right">
                <h3>Phát triển toàn bộ hệ thống EduFlash</h3>
                <p>Xây dựng hệ thống LMS mini từ đầu với Laravel, MySQL và Blade Template. Bao gồm thiết kế cơ sở dữ liệu, triển khai kiến trúc MVC, xây dựng giao diện người dùng hiện đại và các tính năng học tập tương tác: quiz đếm ngược, thống kê thật, profile đa chức năng.</p>
                <div class="team-tech-tags">
                    <span class="tech-tag">Laravel 11</span>
                    <span class="tech-tag">MySQL</span>
                    <span class="tech-tag">Blade</span>
                    <span class="tech-tag">PHP</span>
                    <span class="tech-tag">Bootstrap 5</span>
                    <span class="tech-tag">MVC</span>
                </div>
                <div class="team-contact-row">
                    <a href="https://www.facebook.com/truongdeeptryyyy/" target="_blank" rel="noopener" class="team-contact-btn btn-fb">Facebook</a>
                    <a href="https://www.facebook.com/messages/e2ee/t/1347541866611639/" target="_blank" rel="noopener" class="team-contact-btn btn-mess">Messenger</a>
                    <a href="mailto:ngophongnguyn2004@gmail.com" class="team-contact-btn btn-mail">ngophongnguyn2004@gmail.com</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="cta-about">
    <div class="container">
        <h2>Sẵn sàng thay đổi cách bạn học?</h2>
        <p>Tham gia cùng cộng đồng học viên đang sử dụng EduFlash để học nhanh hơn và ghi nhớ lâu hơn.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('register') }}" class="cta-btn-white">Bắt đầu miễn phí</a>
            <a href="{{ route('contact') }}" class="cta-btn-outline">Liên hệ với chúng tôi</a>
        </div>
    </div>
</section>

@endsection
