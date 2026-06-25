@extends('admin.layouts.admin')
@section('title', 'تغيير كلمة المرور')
@section('page-title', 'تغيير كلمة المرور')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white">
            <form method="POST" action="{{ route('admin.change-password') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">كلمة المرور الحالية</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">كلمة المرور الجديدة</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">تأكيد كلمة المرور</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">حفظ</button>
            </form>
        </div>
    </div>
</div>
@endsection
