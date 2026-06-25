<header class="admin-topbar bg-white shadow-sm p-3 px-4">
    <div class="d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <h6 class="mb-0 fw-bold">@yield('page-title', 'لوحة التحكم')</h6>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">{{ now()->format('Y-m-d') }}</span>
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-primary dropdown-toggle rounded-pill" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i> {{ Auth::guard('admin')->user()->name }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                        <li><a class="dropdown-item" href="{{ route('admin.change-password') }}"><i class="bi bi-key"></i> تغيير كلمة المرور</a></li>
                        <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-shop"></i> المتجر</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> تسجيل خروج</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>