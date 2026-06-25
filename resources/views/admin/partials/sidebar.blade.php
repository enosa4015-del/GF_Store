<aside class="admin-sidebar bg-dark text-white" style="width: 260px; min-height: 100vh;">
    <div class="sidebar-header p-4 border-bottom border-secondary">
        <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-white">
            <i class="bi bi-shop fs-4"></i>
            <span class="fw-bold fs-5">Sweet Store</span>
        </a>
        <small class="text-white-50 d-block mt-1">لوحة التحكم</small>
    </div>
    <nav class="sidebar-nav p-3">
        <a href="{{ route('admin.dashboard') }}" class="nav-item d-flex align-items-center gap-3 p-3 rounded-3 text-white-50 text-decoration-none mb-1 {{ request()->routeIs('admin.dashboard') ? 'active bg-primary' : '' }}">
            <i class="bi bi-speedometer2"></i> <span>لوحة الإحصائيات</span>
        </a>
        <a href="{{ route('admin.products.index') }}" class="nav-item d-flex align-items-center gap-3 p-3 rounded-3 text-white-50 text-decoration-none mb-1 {{ request()->routeIs('admin.products.*') ? 'active bg-primary' : '' }}">
            <i class="bi bi-box"></i> <span>المنتجات</span>
        </a>
        <a href="{{ route('admin.categories.index') }}" class="nav-item d-flex align-items-center gap-3 p-3 rounded-3 text-white-50 text-decoration-none mb-1 {{ request()->routeIs('admin.categories.*') ? 'active bg-primary' : '' }}">
            <i class="bi bi-tags"></i> <span>التصنيفات</span>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="nav-item d-flex align-items-center gap-3 p-3 rounded-3 text-white-50 text-decoration-none mb-1 {{ request()->routeIs('admin.orders.*') ? 'active bg-primary' : '' }}">
            <i class="bi bi-receipt"></i> <span>الطلبات</span>
        </a>
        <a href="{{ route('admin.admins.index') }}" class="nav-item d-flex align-items-center gap-3 p-3 rounded-3 text-white-50 text-decoration-none mb-1 {{ request()->routeIs('admin.admins.*') ? 'active bg-primary' : '' }}">
            <i class="bi bi-shield"></i> <span>الأدمن</span>
        </a>
        <a href="{{ route('admin.users.index') }}" class="nav-item d-flex align-items-center gap-3 p-3 rounded-3 text-white-50 text-decoration-none mb-1 {{ request()->routeIs('admin.users.*') ? 'active bg-primary' : '' }}">
            <i class="bi bi-people"></i> <span>المستخدمين</span>
        </a>
        <a href="{{ route('admin.reviews.index') }}" class="nav-item d-flex align-items-center gap-3 p-3 rounded-3 text-white-50 text-decoration-none mb-1 {{ request()->routeIs('admin.reviews.*') ? 'active bg-primary' : '' }}">
            <i class="bi bi-star"></i> <span>التقييمات</span>
        </a>
        <hr class="text-white-50 my-3">
        {{-- Factory System --}}
        <div class="mb-1 px-2">
            <small class="text-white-50 fw-bold"><i class="bi bi-gear-wide"></i> نظام المصنع</small>
        </div>
        <a href="{{ route('admin.factory.dashboard') }}" class="nav-item d-flex align-items-center gap-3 p-3 rounded-3 text-white-50 text-decoration-none mb-1 {{ request()->routeIs('admin.factory.dashboard') ? 'active bg-primary' : '' }}">
            <i class="bi bi-speedometer2"></i> <span>لوحة المصنع</span>
        </a>
        <a href="{{ route('admin.factory.orders.index') }}" class="nav-item d-flex align-items-center gap-3 p-3 rounded-3 text-white-50 text-decoration-none mb-1 {{ request()->routeIs('admin.factory.orders.*') ? 'active bg-primary' : '' }}">
            <i class="bi bi-box-seam"></i> <span>طلبات التصنيع</span>
        </a>
        <a href="{{ route('admin.factory.production.index') }}" class="nav-item d-flex align-items-center gap-3 p-3 rounded-3 text-white-50 text-decoration-none mb-1 {{ request()->routeIs('admin.factory.production.*') ? 'active bg-primary' : '' }}">
            <i class="bi bi-gear"></i> <span>إدارة التصنيع</span>
        </a>
        <a href="{{ route('admin.factory.notifications') }}" class="nav-item d-flex align-items-center gap-3 p-3 rounded-3 text-white-50 text-decoration-none mb-1 {{ request()->routeIs('admin.factory.notifications*') ? 'active bg-primary' : '' }}">
            <i class="bi bi-bell"></i> <span>الإشعارات</span>
            @php $notifCount = auth('admin')->user()->unreadNotifications()->count(); @endphp
            @if($notifCount > 0)
            <span class="badge bg-danger ms-auto rounded-pill">{{ $notifCount }}</span>
            @endif
        </a>
        <hr class="text-white-50 my-3">
        <a href="{{ route('home') }}" class="nav-item d-flex align-items-center gap-3 p-3 rounded-3 text-white-50 text-decoration-none mb-1" target="_blank">
            <i class="bi bi-shop"></i> <span>عرض المتجر</span>
        </a>
        <form method="POST" action="{{ route('admin.logout') }}" class="mt-1">
            @csrf
            <button type="submit" class="nav-item d-flex align-items-center gap-3 p-3 rounded-3 text-danger w-100 border-0 bg-transparent text-end">
                <i class="bi bi-box-arrow-right"></i> <span>تسجيل خروج</span>
            </button>
        </form>
    </nav>
</aside>