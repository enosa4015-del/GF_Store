<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'استعادة كلمة المرور') - Sweet Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background: linear-gradient(135deg, #667eea, #764ba2); min-height: 100vh; display: flex; align-items: center; }
        .auth-card { border: none; border-radius: 20px; overflow: hidden; }
        .auth-header { background: linear-gradient(135deg, #667eea, #764ba2); padding: 30px; text-align: center; }
        .auth-btn { background: linear-gradient(135deg, #667eea, #764ba2); border: none; border-radius: 50px; padding: 12px; }
        .auth-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(102,126,234,0.4); }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="auth-card shadow-lg">
                    <div class="auth-header">
                        <a href="{{ route('home') }}" class="text-white text-decoration-none">
                            <h4 class="fw-bold mb-0"><i class="bi bi-shop"></i> Sweet Store</h4>
                        </a>
                        <p class="text-white-50 mb-0 mt-2">@yield('subtitle', 'استعادة كلمة المرور')</p>
                    </div>
                    <div class="p-4 bg-white">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if($errors->any())
                            <div class="alert alert-danger">{{ $errors->first() }}</div>
                        @endif
                        @yield('auth-content')
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
