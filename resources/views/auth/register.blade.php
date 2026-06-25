@extends('layouts.app')
@section('title', 'إنشاء حساب')
@section('content')
<div class="auth-section min-vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8">
                <div class="auth-card animate__animated animate__fadeInUp">
                    <div class="text-center mb-4">
                        <div class="auth-icon"><i class="bi bi-person-plus fs-1"></i></div>
                        <h3 class="fw-bold mt-3">إنشاء حساب جديد</h3>
                        <p class="text-muted">انضم إلينا واستمتع بأشهى الحلويات</p>
                    </div>
                    <form method="POST" action="{{ route('register') }}" class="auth-form">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">الاسم الكامل</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required placeholder="الاسم">
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">البريد الإلكتروني</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required placeholder="example@email.com">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">رقم الهاتف</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-phone-fill"></i></span>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+20 100 000 0000">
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
                        <div class="mb-4">
                            <label class="form-label">تأكيد كلمة المرور</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" name="password_confirmation" class="form-control" required placeholder="********">
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="form-check">
                                <input type="checkbox" name="terms" class="form-check-input" id="terms" required>
                                <label class="form-check-label" for="terms">أوافق على <a href="#" class="text-decoration-none">الشروط والأحكام</a></label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-lg rounded-pill auth-btn"><i class="bi bi-person-plus"></i> إنشاء الحساب</button>
                        <div class="text-center mt-4">
                            <span class="text-muted">لديك حساب بالفعل؟</span>
                            <a href="{{ route('login') }}" class="text-decoration-none fw-bold">تسجيل الدخول</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection