@extends('layouts.auth')

@section('title', 'Đăng ký')

@section('content')
    <h1 class="h3 mb-2">Bắt đầu hành trình của bạn</h1>
    <p class="text-muted small mb-4">
        Mất chưa đầy 1 phút để tạo tài khoản và bắt đầu học.
    </p>

    <form method="POST" action="{{ url('/register') }}">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label small text-muted">Họ và tên</label>
            <input
                type="text"
                name="name"
                id="name"
                class="form-control rounded-pill px-3 @error('name') is-invalid @enderror"
                value="{{ old('name') }}"
                required
                autofocus
            >
            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label small text-muted">Email</label>
            <input
                type="email"
                name="email"
                id="email"
                class="form-control rounded-pill px-3 @error('email') is-invalid @enderror"
                value="{{ old('email') }}"
                required
            >
            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label small text-muted">Mật khẩu</label>
            <input
                type="password"
                name="password"
                id="password"
                class="form-control rounded-pill px-3 @error('password') is-invalid @enderror"
                required
            >
            @error('password')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
            <div class="form-text small">Tối thiểu 8 ký tự.</div>
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label small text-muted">Nhập lại mật khẩu</label>
            <input
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                class="form-control rounded-pill px-3"
                required
            >
        </div>

        <button type="submit" class="btn btn-success w-100 rounded-pill py-2 mb-3">
            Đăng ký tài khoản
        </button>

        <div class="text-center text-muted small">
            Đã có tài khoản?
            <a href="{{ route('login') }}">Đăng nhập</a>
        </div>
    </form>
@endsection

