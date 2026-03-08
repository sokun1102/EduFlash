@extends('layouts.landing')

@section('title', 'Liên hệ')

@section('content')
<style>
    body { background: #f8fafc; }

    /* Hero gradient xanh trắng */
    .contact-hero {
        background: linear-gradient(135deg, #1e40af 0%, #2563eb 50%, #38bdf8 100%);
        padding: 72px 0 80px;
        position: relative;
        overflow: hidden;
    }
    .contact-hero::before {
        content: '';
        position: absolute;
        top: -60px; right: -80px;
        width: 360px; height: 360px;
        background: rgba(255,255,255,.06);
        border-radius: 50%;
    }
    .contact-hero::after {
        content: '';
        position: absolute;
        bottom: -80px; left: -60px;
        width: 280px; height: 280px;
        background: rgba(255,255,255,.04);
        border-radius: 50%;
    }
    .contact-hero-inner { position: relative; z-index: 1; }
    .contact-hero-tag {
        display: inline-block;
        background: rgba(255,255,255,.2);
        color: #fff;
        font-size: 0.72rem; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase;
        padding: 4px 14px; border-radius: 999px; margin-bottom: 18px;
    }
    .contact-hero h1 {
        font-size: clamp(1.9rem, 3.5vw, 2.8rem);
        font-weight: 800; color: #fff; margin-bottom: 14px; line-height: 1.2;
    }
    .contact-hero p { color: rgba(255,255,255,.8); font-size: 1rem; max-width: 480px; }

    /* Quick stats bar dưới hero */
    .contact-stats-bar {
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        padding: 18px 0;
    }
    .contact-stat-item { text-align: center; }
    .contact-stat-num { font-size: 1.4rem; font-weight: 800; color: #2563eb; }
    .contact-stat-label { font-size: 0.78rem; color: #6b7280; margin-top: 2px; }

    /* Main section */
    .contact-body { padding: 56px 0 72px; }

    /* Info panel bên trái xanh gradient */
    .info-panel {
        background: linear-gradient(160deg, #1e3a8a 0%, #2563eb 100%);
        border-radius: 18px;
        padding: 36px 32px;
        color: #fff;
        height: 100%;
        position: relative;
        overflow: hidden;
    }
    .info-panel::after {
        content: '';
        position: absolute;
        bottom: -40px; right: -40px;
        width: 180px; height: 180px;
        background: rgba(255,255,255,.06);
        border-radius: 50%;
    }
    .info-panel-title { font-size: 1.3rem; font-weight: 700; margin-bottom: 8px; }
    .info-panel-sub { color: rgba(255,255,255,.7); font-size: 0.88rem; margin-bottom: 32px; line-height: 1.6; }
    .info-item { margin-bottom: 24px; }
    .info-item-label {
        font-size: 0.7rem; font-weight: 700; letter-spacing: .08em;
        text-transform: uppercase; color: rgba(255,255,255,.55); margin-bottom: 4px;
    }
    .info-item-value { font-size: 0.95rem; font-weight: 500; color: #fff; }
    .info-divider {
        height: 1px; background: rgba(255,255,255,.15);
        margin: 20px 0;
    }
    .info-link-btn {
        display: inline-block;
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.25);
        color: #fff;
        font-size: 0.83rem; font-weight: 600;
        padding: 8px 16px; border-radius: 8px;
        text-decoration: none;
        transition: background .15s;
    }
    .info-link-btn:hover { background: rgba(255,255,255,.25); color: #fff; }

    /* Form card */
    .form-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 36px 32px;
        height: 100%;
    }
    .form-card-title { font-size: 1.3rem; font-weight: 700; color: #0f172a; margin-bottom: 6px; }
    .form-card-sub { color: #6b7280; font-size: 0.88rem; margin-bottom: 28px; }
    .cf-label { font-size: 0.84rem; font-weight: 500; color: #374151; display: block; margin-bottom: 6px; }
    .cf-input {
        width: 100%; padding: 11px 14px;
        border: 1px solid #d1d5db; border-radius: 8px;
        font-size: 0.9rem; background: #fff;
        transition: border-color .15s, box-shadow .15s;
        box-sizing: border-box;
    }
    .cf-input:focus {
        outline: none; border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    }
    .cf-btn {
        width: 100%; padding: 13px;
        background: #2563eb; color: #fff;
        border: none; border-radius: 8px;
        font-size: 0.95rem; font-weight: 600;
        cursor: pointer; transition: background .15s;
        letter-spacing: .01em;
    }
    .cf-btn:hover { background: #1d4ed8; }

    /* Map */
    .map-wrap {
        border-radius: 18px; overflow: hidden;
        border: 1px solid #e5e7eb;
        margin-top: 56px;
        box-shadow: 0 4px 24px rgba(37,99,235,.08);
    }
</style>

{{-- Hero --}}
<div class="contact-hero">
    <div class="container contact-hero-inner">
        <div class="contact-hero-tag">Liên hệ</div>
        <h1>Hãy kết nối<br>với chúng tôi</h1>
        <p>Sẵn sàng lắng nghe và hỗ trợ bạn trong hành trình chinh phục tri thức. Phản hồi trong vòng 24 giờ.</p>
    </div>
</div>

{{-- Stats bar --}}
<div class="contact-stats-bar">
    <div class="container">
        <div class="row g-3 justify-content-center">
            <div class="col-6 col-md-3">
                <div class="contact-stat-item">
                    <div class="contact-stat-num">24h</div>
                    <div class="contact-stat-label">Thời gian phản hồi</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="contact-stat-item">
                    <div class="contact-stat-num">100%</div>
                    <div class="contact-stat-label">Cam kết hỗ trợ</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="contact-stat-item">
                    <div class="contact-stat-num">2+</div>
                    <div class="contact-stat-label">Kênh liên lạc</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Body --}}
<div class="contact-body">
    <div class="container">
        <div class="row g-4">

            {{-- Info panel --}}
            <div class="col-lg-5">
                <div class="info-panel">
                    <div class="info-panel-title">Thông tin liên hệ</div>
                    <div class="info-panel-sub">Liên hệ trực tiếp qua các kênh bên dưới. Chúng tôi luôn sẵn sàng hỗ trợ bạn.</div>

                    <div class="info-item">
                        <div class="info-item-label">Số điện thoại</div>
                        <div class="info-item-value">0326 822 268</div>
                    </div>

                    <div class="info-divider"></div>

                    <div class="info-item">
                        <div class="info-item-label">Email</div>
                        <div class="info-item-value">ngophongnguyn2004@gmail.com</div>
                    </div>

                    <div class="info-divider"></div>

                    <div class="info-item">
                        <div class="info-item-label">Địa chỉ</div>
                        <div class="info-item-value">Công viên phần mềm Quang Trung,<br>Quận 12, TP. Hồ Chí Minh</div>
                    </div>

                    <div class="info-divider"></div>

                    <div class="info-item mb-0">
                        <div class="info-item-label mb-2">Liên hệ trực tiếp</div>
                        <div class="d-flex gap-2 flex-wrap">
                            <a href="https://www.facebook.com/truongdeeptryyyy/" target="_blank" rel="noopener" class="info-link-btn">
                                Facebook
                            </a>
                            <a href="https://www.facebook.com/messages/e2ee/t/1347541866611639/" target="_blank" rel="noopener" class="info-link-btn">
                                Messenger
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form --}}
            <div class="col-lg-7">
                <div class="form-card">
                    <div class="form-card-title">Gửi tin nhắn</div>
                    <div class="form-card-sub">Điền thông tin bên dưới, chúng tôi sẽ phản hồi trong thời gian sớm nhất.</div>

                    <form>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="cf-label">Họ và tên</label>
                                <input type="text" class="cf-input" placeholder="Nguyễn Văn A">
                            </div>
                            <div class="col-6">
                                <label class="cf-label">Email</label>
                                <input type="email" class="cf-input" placeholder="email@gmail.com">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="cf-label">Chủ đề</label>
                            <select class="cf-input">
                                <option value="">Chọn chủ đề hỗ trợ...</option>
                                <option>Hỗ trợ kỹ thuật</option>
                                <option>Tư vấn khóa học</option>
                                <option>Góp ý cải thiện</option>
                                <option>Hợp tác & Kinh doanh</option>
                                <option>Khác</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="cf-label">Nội dung tin nhắn</label>
                            <textarea class="cf-input" rows="5" style="resize:vertical;" placeholder="Mô tả chi tiết vấn đề hoặc yêu cầu của bạn..."></textarea>
                        </div>
                        <button type="submit" class="cf-btn">Gửi tin nhắn</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Map --}}
        <div class="map-wrap">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3918.2339823669374!2d106.6297!3d10.8535!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3174d8a6b19d6763%3A0x143c54525de7a1b6!2zQ8O0bmcgdmnDqm4gcGjhuqduIG3hu4FtIFF1YW5nIFRydW5n!5e0!3m2!1svi!2svn!4v1699000000000"
                width="100%" height="320" style="border:0;display:block;"
                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
    </div>
</div>

@endsection
