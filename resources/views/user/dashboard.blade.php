@extends('layouts.app')
@section('title', 'لوحة التحكم')
@section('content')

<section class="section-padding bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 mb-4">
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
                        <a href="{{ route('user.dashboard') }}" class="nav-link active d-flex align-items-center gap-2 p-2 rounded-3 mb-1">
                            <i class="bi bi-speedometer2"></i> لوحة التحكم
                        </a>
                        <a href="{{ route('user.orders') }}" class="nav-link d-flex align-items-center gap-2 p-2 rounded-3 mb-1">
                            <i class="bi bi-box-seam"></i> طلباتي
                        </a>
                        <a href="{{ route('user.reviews') }}" class="nav-link d-flex align-items-center gap-2 p-2 rounded-3 mb-1">
                            <i class="bi bi-star"></i> تقييماتي
                        </a>
                        <a href="{{ route('user.addresses') }}" class="nav-link d-flex align-items-center gap-2 p-2 rounded-3 mb-1">
                            <i class="bi bi-geo-alt"></i> عناويني
                        </a>
                        <a href="{{ route('user.profile') }}" class="nav-link d-flex align-items-center gap-2 p-2 rounded-3 mb-1">
                            <i class="bi bi-gear"></i> الإعدادات
                        </a>
                    </nav>
                </div>
            </div>
            
            <div class="col-lg-9">
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="stat-card p-4 rounded-4 shadow-sm bg-white text-center">
                            <i class="bi bi-box-seam fs-1 text-primary"></i>
                            <h3 class="fw-bold mt-2">{{ auth()->user()->orders->count() }}</h3>
                            <small class="text-muted">إجمالي الطلبات</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card p-4 rounded-4 shadow-sm bg-white text-center">
                            <i class="bi bi-check-circle fs-1 text-success"></i>
                            <h3 class="fw-bold mt-2">{{ auth()->user()->orders->where('status', 'delivered')->count() }}</h3>
                            <small class="text-muted">الطلبات المكتملة</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card p-4 rounded-4 shadow-sm bg-white text-center">
                            <i class="bi bi-star fs-1 text-warning"></i>
                            <h3 class="fw-bold mt-2">{{ auth()->user()->reviews->count() }}</h3>
                            <small class="text-muted">التقييمات</small>
                        </div>
                    </div>
                </div>

                <div class="dashboard-section p-4 rounded-4 shadow-sm bg-white">
                    <h5 class="fw-bold mb-4"><i class="bi bi-clock-history"></i> أحدث الطلبات</h5>
                    @if(auth()->user()->orders->count() > 0)
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>رقم الطلب</th>
                                        <th>التاريخ</th>
                                        <th>الإجمالي</th>
                                        <th>الحالة</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(auth()->user()->orders->take(5) as $order)
                                    <tr>
                                        <td><span class="fw-bold">{{ $order->order_number }}</span></td>
                                        <td><small>{{ $order->created_at->format('Y-m-d') }}</small></td>
                                        <td>{{ number_format($order->total, 2) }} ج.م</td>
                                        <td>
                                            @switch($order->status)
                                                @case('pending') <span class="badge bg-warning">قيد الانتظار</span> @break
                                                @case('confirmed') <span class="badge bg-info">مؤكد</span> @break
                                                @case('preparing') <span class="badge bg-primary">قيد التحضير</span> @break
                                                @case('shipped') <span class="badge bg-secondary">تم الشحن</span> @break
                                                @case('delivered') <span class="badge bg-success">تم التوصيل</span> @break
                                                @case('cancelled') <span class="badge bg-danger">ملغي</span> @break
                                            @endswitch
                                        </td>
                                        <td><a href="{{ route('user.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">التفاصيل</a></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <a href="{{ route('user.orders') }}" class="btn btn-outline-primary rounded-pill mt-3">عرض كل الطلبات</a>
                    @else
                        <div class="text-center py-4">
                            <p class="text-muted">لا توجد طلبات بعد</p>
                            <a href="{{ route('products.index') }}" class="btn btn-primary rounded-pill">تسوق الآن</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
