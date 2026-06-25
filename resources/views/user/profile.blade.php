@extends('layouts.app')
@section('title', 'الإعدادات')
@section('content')

<section class="section-padding bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 mb-4">@include('user.partials.sidebar')</div>
            <div class="col-lg-9">
                <div class="dashboard-section p-4 rounded-4 shadow-sm bg-white mb-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-person"></i> البيانات الشخصية</h5>
                    <form action="{{ route('user.profile') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">الاسم</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', auth()->user()->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">البريد الإلكتروني</label>
                                <input type="email" class="form-control" value="{{ auth()->user()->email }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">رقم الهاتف</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', auth()->user()->phone) }}">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">الصورة الشخصية</label>
                                <input type="file" name="avatar" class="form-control @error('avatar') is-invalid @enderror" accept="image/*">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary rounded-pill mt-4">
                            <i class="bi bi-check-lg"></i> حفظ التغييرات
                        </button>
                    </form>
                </div>

                <div class="dashboard-section p-4 rounded-4 shadow-sm bg-white">
                    <h5 class="fw-bold mb-4"><i class="bi bi-lock"></i> تغيير كلمة المرور</h5>
                    <form action="{{ route('user.profile.password') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">كلمة المرور الحالية</label>
                                <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">كلمة المرور الجديدة</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">تأكيد كلمة المرور</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary rounded-pill mt-4">
                            <i class="bi bi-check-lg"></i> تغيير كلمة المرور
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
