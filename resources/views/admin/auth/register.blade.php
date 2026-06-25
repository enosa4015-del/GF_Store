<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل أدمن جديد - Sweet Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; }
        .admin-login-card { background: white; border-radius: 20px; overflow: hidden; }
        .login-header { background: linear-gradient(135deg, #667eea, #764ba2); padding: 30px; text-align: center; color: white; }
        .login-body { padding: 40px; }
        .form-control { border-radius: 10px; padding: 12px 15px; }
        .btn-login { border-radius: 10px; padding: 12px; background: linear-gradient(135deg, #667eea, #764ba2); border: none; color: white; font-weight: 600; }
        .btn-login:hover { background: linear-gradient(135deg, #5a6fd6, #6a3f92); color: white; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-5">
                <div class="admin-login-card shadow-lg">
                    <div class="login-header">
                        <i class="bi bi-shield-plus display-4"></i>
                        <h4 class="mt-2">تسجيل أدمن جديد</h4>
                        <small>إنشاء حساب للوحة التحكم</small>
                    </div>
                    <div class="login-body">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form method="POST" action="{{ route('admin.register') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">الاسم</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">البريد الإلكتروني</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">كلمة المرور</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">تأكيد كلمة المرور</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-login w-100">إنشاء الحساب</button>
                        </form>
                        <div class="text-center mt-3">
                            <a href="{{ route('admin.login') }}" class="text-decoration-none small"><i class="bi bi-box-arrow-in-right"></i> لديك حساب بالفعل؟ سجل دخول</a>
                        </div>
                        <div class="text-center mt-2">
                            <a href="{{ route('home') }}" class="text-decoration-none small"><i class="bi bi-arrow-right"></i> العودة للمتجر</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
