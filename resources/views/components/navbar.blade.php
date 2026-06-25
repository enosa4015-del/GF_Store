<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
            <img src="{{ asset('storage/products/logo.jpg') }}" alt="Sweet Store" height="40" style="border-radius: 8px;">
            GF Store
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house-fill"></i> الرئيسية
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                        <i class="bi bi-grid-fill"></i> المنتجات
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#about">
                        <i class="bi bi-info-circle-fill"></i> عن المتجر
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#contact">
                        <i class="bi bi-telephone-fill"></i> اتصل بنا
                    </a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-sm btn-outline-secondary rounded-pill" onclick="toggleTheme()" title="تغيير المظهر">
                    <i class="bi bi-moon-fill" id="themeIcon"></i>
                </button>

                @if(!Auth::guard('admin')->check())
                <a href="{{ route('cart.index') }}" class="btn btn-outline-primary position-relative rounded-pill">
                    <i class="bi bi-cart-fill"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-badge" id="cartCount">
                        @auth {{ auth()->user()->cart?->count ?? 0 }} @else 0 @endauth
                    </span>
                </a>
                @endif

                @if(Auth::guard('admin')->check())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-dark rounded-pill">
                        <i class="bi bi-shield-lock"></i> {{ Auth::guard('admin')->user()->name }}
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger rounded-pill">
                            <i class="bi bi-box-arrow-right"></i> خروج
                        </button>
                    </form>
                @elseif(auth()->check())
                    <div class="dropdown">
                        <button class="btn btn-primary rounded-pill dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-fill"></i> {{ auth()->user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                            <li><a class="dropdown-item" href="{{ route('user.dashboard') }}"><i class="bi bi-speedometer2"></i> لوحة التحكم</a></li>
                            <li><a class="dropdown-item" href="{{ route('user.orders') }}"><i class="bi bi-box-seam"></i> طلباتي</a></li>
                            <li><a class="dropdown-item" href="{{ route('user.profile') }}"><i class="bi bi-gear"></i> الإعدادات</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> تسجيل خروج</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill">
                        <i class="bi bi-box-arrow-in-right"></i> دخول
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-primary rounded-pill">
                        <i class="bi bi-person-plus"></i> تسجيل
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-outline-dark rounded-pill dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="bi bi-shield-lock"></i> الأدمن
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                            <li><a class="dropdown-item" href="{{ route('admin.login') }}"><i class="bi bi-box-arrow-in-right"></i> دخول الأدمن</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.register') }}"><i class="bi bi-person-plus"></i> تسجيل أدمن</a></li>
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
</nav>
