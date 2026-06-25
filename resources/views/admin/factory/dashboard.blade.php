@extends('admin.layouts.admin')
@section('title', 'لوحة المصنع')
@section('page-title', 'لوحة إدارة المصنع')
@section('content')

{{-- Stats Cards --}}
<div class="row g-4 mb-4">
    <div class="col-xl-2 col-md-4">
        <div class="admin-stat-card p-3 rounded-4 shadow-sm bg-white h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted">تحت التصنيع</small>
                    <h3 class="fw-bold mt-2 text-warning mb-0">{{ $data['in_production'] ?? 0 }}</h3>
                </div>
                <div class="stat-icon bg-warning-subtle rounded-3 p-3"><i class="bi bi-gear fs-4 text-warning"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4">
        <div class="admin-stat-card p-3 rounded-4 shadow-sm bg-white h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted">بانتظار التصنيع</small>
                    <h3 class="fw-bold mt-2 text-info mb-0">{{ $data['pending'] ?? 0 }}</h3>
                </div>
                <div class="stat-icon bg-info-subtle rounded-3 p-3"><i class="bi bi-clock fs-4 text-info"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4">
        <div class="admin-stat-card p-3 rounded-4 shadow-sm bg-white h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted">جاهزة</small>
                    <h3 class="fw-bold mt-2 text-success mb-0">{{ $data['ready'] ?? 0 }}</h3>
                </div>
                <div class="stat-icon bg-success-subtle rounded-3 p-3"><i class="bi bi-check-circle fs-4 text-success"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4">
        <div class="admin-stat-card p-3 rounded-4 shadow-sm bg-white h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted">تم اليوم</small>
                    <h3 class="fw-bold mt-2 text-primary mb-0">{{ $data['completed_today'] ?? 0 }}</h3>
                </div>
                <div class="stat-icon bg-primary-subtle rounded-3 p-3"><i class="bi bi-rocket-takeoff fs-4 text-primary"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4">
        <div class="admin-stat-card p-3 rounded-4 shadow-sm bg-white h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted">متوسط الوقت</small>
                    <h3 class="fw-bold mt-2 text-secondary mb-0">{{ round($data['avg_prep_time'] ?? 0) }} د</h3>
                </div>
                <div class="stat-icon bg-secondary-subtle rounded-3 p-3"><i class="bi bi-hourglass-split fs-4 text-secondary"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-md-4">
        <div class="admin-stat-card p-3 rounded-4 shadow-sm bg-white h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted">متأخرة</small>
                    <h3 class="fw-bold mt-2 text-danger mb-0 {{ ($data['late'] ?? 0) > 0 ? 'text-danger' : '' }}">{{ $data['late'] ?? 0 }}</h3>
                </div>
                <div class="stat-icon bg-danger-subtle rounded-3 p-3"><i class="bi bi-exclamation-triangle fs-4 text-danger"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Late Orders --}}
    <div class="col-lg-6">
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-exclamation-triangle text-danger"></i> الطلبات المتأخرة</h5>
                <a href="{{ route('admin.factory.production.index', ['status' => 'in_production']) }}" class="btn btn-sm btn-outline-primary rounded-pill">عرض الكل</a>
            </div>
            @forelse($lateOrders as $prod)
            <div class="d-flex justify-content-between align-items-center p-3 rounded-3 bg-light mb-2 border-start border-danger border-4">
                <div>
                    <a href="{{ route('admin.factory.production.show', $prod->id) }}" class="text-decoration-none fw-bold">{{ $prod->product->name ?? 'غير محدد' }}</a>
                    <small class="d-block text-muted">طلب #{{ $prod->order->order_number ?? '—' }}</small>
                </div>
                <span class="badge bg-danger rounded-pill">{{ $prod->quantity }} ×</span>
            </div>
            @empty
            <div class="text-center text-muted py-4"><i class="bi bi-check-circle text-success fs-1"></i><p class="mt-2">لا توجد طلبات متأخرة</p></div>
            @endforelse
        </div>
    </div>

    {{-- Most Produced --}}
    <div class="col-lg-6">
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-bar-chart"></i> أكثر المنتجات تصنيعاً</h5>
            </div>
            @forelse(($data['most_produced'] ?? []) as $item)
            <div class="d-flex justify-content-between align-items-center p-3 rounded-3 bg-light mb-2">
                <div>
                    <span class="fw-bold">{{ $item->product->name ?? 'غير محدد' }}</span>
                    <small class="d-block text-muted">طلبات: {{ $item->total_orders }}</small>
                </div>
                <span class="badge bg-primary rounded-pill">{{ $item->total_qty }} قطعة</span>
            </div>
            @empty
            <div class="text-center text-muted py-4">لا توجد بيانات كافية</div>
            @endforelse
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Recent Production Orders --}}
    <div class="col-lg-6">
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-list-task"></i> آخر عمليات التصنيع</h5>
                <a href="{{ route('admin.factory.production.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">عرض الكل</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead><tr><th>المنتج</th><th>الكمية</th><th>الحالة</th><th>التاريخ</th></tr></thead>
                    <tbody>
                        @foreach($recentProduction as $prod)
                        <tr>
                            <td><a href="{{ route('admin.factory.production.show', $prod->id) }}" class="text-decoration-none">{{ $prod->product->name ?? '—' }}</a></td>
                            <td>{{ $prod->quantity }}</td>
                            <td>
                                @switch($prod->status)
                                    @case('pending') <span class="badge bg-warning">بانتظار</span> @break
                                    @case('approved') <span class="badge bg-info">معتمد</span> @break
                                    @case('in_production') <span class="badge bg-primary">تحت التصنيع</span> @break
                                    @case('ready') <span class="badge bg-success">جاهز</span> @break
                                    @case('completed') <span class="badge bg-secondary">مكتمل</span> @break
                                    @case('cancelled') <span class="badge bg-danger">ملغي</span> @break
                                @endswitch
                            </td>
                            <td><small>{{ $prod->created_at->format('Y-m-d') }}</small></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Recent Custom Orders --}}
    <div class="col-lg-6">
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-receipt"></i> آخر طلبات التصنيع</h5>
                <a href="{{ route('admin.factory.orders.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">عرض الكل</a>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead><tr><th>رقم الطلب</th><th>العميل</th><th>الحالة</th><th>التاريخ</th></tr></thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                        <tr>
                            <td><a href="{{ route('admin.factory.orders.show', $order->id) }}" class="text-decoration-none fw-bold">{{ $order->order_number }}</a></td>
                            <td>{{ $order->user->name }}</td>
                            <td>
                                @switch($order->status)
                                    @case('pending') <span class="badge bg-warning">قيد الانتظار</span> @break
                                    @case('approved') <span class="badge bg-info">معتمد</span> @break
                                    @case('in_production') <span class="badge bg-primary">تحت التصنيع</span> @break
                                    @case('ready') <span class="badge bg-success">جاهز</span> @break
                                    @case('shipped') <span class="badge bg-secondary">تم الشحن</span> @break
                                    @case('completed') <span class="badge bg-dark">مكتمل</span> @break
                                    @case('cancelled') <span class="badge bg-danger">ملغي</span> @break
                                @endswitch
                            </td>
                            <td><small>{{ $order->created_at->format('Y-m-d') }}</small></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Notifications Widget --}}
@if($unreadNotifications->count() > 0)
<div class="mt-4">
    <div class="admin-card p-4 rounded-4 shadow-sm bg-white">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0"><i class="bi bi-bell text-warning"></i> آخر الإشعارات</h5>
            <a href="{{ route('admin.factory.notifications') }}" class="btn btn-sm btn-outline-primary rounded-pill">عرض الكل</a>
        </div>
        @foreach($unreadNotifications as $notif)
        <div class="d-flex align-items-center p-3 rounded-3 bg-light mb-2">
            <div class="me-3">
                <span class="badge bg-warning rounded-circle p-2"><i class="bi bi-bell text-white"></i></span>
            </div>
            <div class="flex-grow-1">
                <p class="mb-0">{{ $notif->message }}</p>
                <small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
            </div>
            @if($notif->action_url)
            <a href="{{ $notif->action_url }}" class="btn btn-sm btn-outline-primary rounded-pill">عرض</a>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endif
@endsection
