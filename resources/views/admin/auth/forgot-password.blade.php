@extends('admin.layouts.admin')
@section('title', 'استعادة كلمة المرور')
@section('page-title', 'استعادة كلمة المرور')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('debug_code'))
                <div class="alert alert-info">كود التحقق (للاختبار): <strong>{{ session('debug_code') }}</strong></div>
            @endif

            @if(session('email'))
                <form method="POST" action="{{ route('admin.password.update') }}">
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
                <form method="POST" action="{{ route('admin.password.email') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">إرسال كود التحقق</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
