@extends('layouts.app')
@section('title', 'تسجيل الدخول')
@section('content')
<div class="auth-section min-vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8">
                <div class="auth-card animate__animated animate__fadeInUp">
                    <div class="text-center mb-4">
                        <div class="auth-icon"><i class="bi bi-shop fs-1"></i></div>
                        <h3 class="fw-bold mt-3">مرحباً بعودتك!</h3>
                        <p class="text-muted">سجل دخولك للاستمتاع بأشهى الحلويات</p>
                    </div>
                    <form method="POST" action="{{ route('login') }}" class="auth-form">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">البريد الإلكتروني</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="example@email.com">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">كلمة المرور</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required placeholder="********">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword(this)"><i class="bi bi-eye"></i></button>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                                <label class="form-check-label" for="remember">تذكرني</label>
                            </div>
                            <a href="{{ route('password.request') }}" class="text-decoration-none small">نسيت كلمة المرور؟</a>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-lg rounded-pill auth-btn"><i class="bi bi-box-arrow-in-right"></i> تسجيل الدخول</button>
                        <div class="text-center mt-4">
                            <span class="text-muted">ليس لديك حساب؟</span>
                            <a href="{{ route('register') }}" class="text-decoration-none fw-bold">إنشاء حساب جديد</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection