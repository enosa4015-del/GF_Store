@php
    $currentRoute = request()->route()->getName();
@endphp
<div class="user-sidebar p-4 rounded-4 shadow-sm bg-white sticky-top" style="top: 100px;">
    <div class="text-center mb-4">
        <div class="user-avatar mb-3">
            @if(auth()->user()->avatar)
                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" class="rounded-circle" width="100" height="100" style="object-fit: cover;">
            @else
                <i class="bi bi-person-circle display-1 text-primary"></i>
            @endif
        </div>
        <h6 class="fw-bold">{{ auth()->user()->name }}</h6>
        <small class="text-muted">{{ auth()->user()->email }}</small>
    </div>
    <hr>
    <nav class="user-nav">
        <a href="{{ route('user.dashboard') }}" class="nav-link d-flex align-items-center gap-2 p-2 rounded-3 mb-1 {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> لوحة التحكم
        </a>
        <a href="{{ route('user.orders') }}" class="nav-link d-flex align-items-center gap-2 p-2 rounded-3 mb-1 {{ request()->routeIs('user.orders*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> طلباتي
        </a>
        <a href="{{ route('user.reviews') }}" class="nav-link d-flex align-items-center gap-2 p-2 rounded-3 mb-1 {{ request()->routeIs('user.reviews*') ? 'active' : '' }}">
            <i class="bi bi-star"></i> تقييماتي
        </a>
        <a href="{{ route('user.addresses') }}" class="nav-link d-flex align-items-center gap-2 p-2 rounded-3 mb-1 {{ request()->routeIs('user.addresses*') ? 'active' : '' }}">
            <i class="bi bi-geo-alt"></i> عناويني
        </a>
        <a href="{{ route('user.profile') }}" class="nav-link d-flex align-items-center gap-2 p-2 rounded-3 mb-1 {{ request()->routeIs('user.profile*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i> الإعدادات
        </a>
    </nav>
</div>
