@extends('layouts.app')
@section('title', 'استعادة كلمة المرور')
@section('content')
<section class="section-padding bg-light min-vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <div class="text-center mb-4">
                        <i class="bi bi-shield-lock display-4 text-primary"></i>
                        <h4 class="fw-bold mt-3">استعادة كلمة المرور</h4>
                        <p class="text-muted">أدخل بريدك الإلكتروني لاستعادة كلمة المرور</p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('debug_code'))
                        <div class="alert alert-info">كود التحقق (للاختبار): <strong>{{ session('debug_code') }}</strong></div>
                    @endif

                    @if(session('email'))
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            <input type="hidden" name="email" value="{{ session('email') }}">
                            <div class="mb-3">
                                <label class="form-label fw-bold">كود التحقق</label>
                                <input type="text" name="verification_code" class="form-control text-center fs-3" placeholder="0000" maxlength="4" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">كلمة المرور الجديدة</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">تأكيد كلمة المرور</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">تغيير كلمة المرور</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('password.email') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">البريد الإلكتروني</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">إرسال كود التحقق</button>
                        </form>
                    @endif

                    <div class="text-center mt-3">
                        <a href="{{ route('login') }}" class="text-decoration-none">العودة لتسجيل الدخول</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
