@extends('admin.layouts.admin')
@section('title', 'إضافة أدمن جديد')
@section('page-title', 'إضافة أدمن جديد')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white">
            <form method="POST" action="{{ route('admin.admins.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">الاسم</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">كلمة المرور</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">تأكيد كلمة المرور</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">الدور</label>
                    <select name="role" class="form-select" required>
                        @foreach($roles as $val => $label)
                        <option value="{{ $val }}" {{ old('role') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">الفرع</label>
                    <select name="branch_id" class="form-select">
                        <option value="">— بدون فرع —</option>
                        @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ old('branch_id') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-check mb-4">
                    <input type="checkbox" name="is_active" class="form-check-input" id="isActive" value="1" checked>
                    <label class="form-check-label" for="isActive">نشط</label>
                </div>
                <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">إضافة الأدمن</button>
            </form>
        </div>
    </div>
</div>
@endsection
