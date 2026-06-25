@extends('admin.layouts.admin')
@section('title', 'لوحة الإحصائيات')
@section('page-title', 'لوحة الإحصائيات')
@section('content')
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="admin-stat-card p-4 rounded-4 shadow-sm bg-white h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted">إجمالي المبيعات</small>
                    <h3 class="fw-bold mt-2 text-primary">{{ number_format($statistics['total_sales'] ?? 0, 2) }} ج.م</h3>
                </div>
                <div class="stat-icon bg-primary-subtle rounded-3 p-3"><i class="bi bi-currency-dollar fs-3 text-primary"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="admin-stat-card p-4 rounded-4 shadow-sm bg-white h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted">الطلبات الكلية</small>
                    <h3 class="fw-bold mt-2 text-info">{{ $statistics['total_orders'] ?? 0 }}</h3>
                </div>
                <div class="stat-icon bg-info-subtle rounded-3 p-3"><i class="bi bi-receipt fs-3 text-info"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="admin-stat-card p-4 rounded-4 shadow-sm bg-white h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted">الطلبات المكتملة</small>
                    <h3 class="fw-bold mt-2 text-success">{{ $statistics['completed_orders'] ?? 0 }}</h3>
                </div>
                <div class="stat-icon bg-success-subtle rounded-3 p-3"><i class="bi bi-check-circle fs-3 text-success"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="admin-stat-card p-4 rounded-4 shadow-sm bg-white h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted">الطلبات المعلقة</small>
                    <h3 class="fw-bold mt-2 text-warning">{{ $statistics['pending_orders'] ?? 0 }}</h3>
                </div>
                <div class="stat-icon bg-warning-subtle rounded-3 p-3"><i class="bi bi-clock-history fs-3 text-warning"></i></div>
            </div>
        </div>
    </div>
</div>
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="admin-stat-card p-4 rounded-4 shadow-sm bg-white h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted">المستخدمين</small>
                    <h3 class="fw-bold mt-2">{{ $totalUsers }}</h3>
                </div>
                <div class="stat-icon bg-secondary-subtle rounded-3 p-3"><i class="bi bi-people fs-3 text-secondary"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="admin-stat-card p-4 rounded-4 shadow-sm bg-white h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted">المنتجات</small>
                    <h3 class="fw-bold mt-2">{{ $totalProducts }}</h3>
                </div>
                <div class="stat-icon bg-primary-subtle rounded-3 p-3"><i class="bi bi-box fs-3 text-primary"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="admin-stat-card p-4 rounded-4 shadow-sm bg-white h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted">التصنيفات</small>
                    <h3 class="fw-bold mt-2">{{ $totalCategories }}</h3>
                </div>
                <div class="stat-icon bg-info-subtle rounded-3 p-3"><i class="bi bi-tags fs-3 text-info"></i></div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="admin-stat-card p-4 rounded-4 shadow-sm bg-white h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <small class="text-muted">الملغية</small>
                    <h3 class="fw-bold mt-2 text-danger">{{ $statistics['cancelled_orders'] ?? 0 }}</h3>
                </div>
                <div class="stat-icon bg-danger-subtle rounded-3 p-3"><i class="bi bi-x-circle fs-3 text-danger"></i></div>
            </div>
        </div>
    </div>
</div>
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white">
            <h5 class="fw-bold mb-4"><i class="bi bi-graph-up"></i> الأرباح الشهرية</h5>
            <canvas id="monthlyEarningsChart" height="300"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white">
            <h5 class="fw-bold mb-4"><i class="bi bi-pie-chart"></i> حالة الطلبات</h5>
            <canvas id="orderStatusChart" height="300"></canvas>
        </div>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-6">
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white">
            <h5 class="fw-bold mb-4"><i class="bi bi-star"></i> الأكثر مبيعاً</h5>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead><tr><th>المنتج</th><th>المبيعات</th></tr></thead>
                    <tbody>
                        @forelse($bestSellers as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $product->main_image ? asset('storage/' . $product->main_image) : asset('storage/products/cake1.jpg') }}" class="rounded-3" width="40" height="40" style="object-fit: cover;">
                                    <small>{{ $product->name }}</small>
                                </div>
                            </td>
                            <td><span class="badge bg-primary">{{ $product->total_sold }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="text-center text-muted">لا توجد بيانات</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white">
            <h5 class="fw-bold mb-4"><i class="bi bi-clock-history"></i> أحدث الطلبات</h5>
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead><tr><th>الطلب</th><th>العميل</th><th>الإجمالي</th><th>الحالة</th></tr></thead>
                    <tbody>
                        @forelse($latestOrders as $order)
                        <tr>
                            <td><small>{{ $order->order_number }}</small></td>
                            <td><small>{{ $order->user->name }}</small></td>
                            <td><small>{{ number_format($order->total, 2) }} ج.م</small></td>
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
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted">لا توجد طلبات</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary rounded-pill mt-2">عرض الكل</a>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
const monthNames = ['يناير','فبراير','مارس','أبريل','مايو','يونيو','يوليو','أغسطس','سبتمبر','أكتوبر','نوفمبر','ديسمبر'];
const earningsData = @json($monthlyEarnings);
const earningsMonths = Object.keys(earningsData).map(m => monthNames[parseInt(m)-1]);
const earningsValues = Object.values(earningsData);
new Chart(document.getElementById('monthlyEarningsChart'), {
    type: 'line',
    data: {
        labels: earningsMonths.length ? earningsMonths : ['لا توجد بيانات'],
        datasets: [{
            label: 'الأرباح الشهرية', data: earningsValues.length ? earningsValues : [0],
            borderColor: '#667eea', backgroundColor: 'rgba(102,126,234,0.1)',
            fill: true, tension: 0.4, borderWidth: 3, pointBackgroundColor: '#667eea',
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } }, x: { grid: { display: false } } }
    }
});
new Chart(document.getElementById('orderStatusChart'), {
    type: 'doughnut',
    data: {
        labels: ['مكتملة','معلقة','ملغية'],
        datasets: [{
            data: [{{ $statistics['completed_orders'] ?? 0 }}, {{ $statistics['pending_orders'] ?? 0 }}, {{ $statistics['cancelled_orders'] ?? 0 }}],
            backgroundColor: ['#28a745','#ffc107','#dc3545'], borderWidth: 0,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } }, cutout: '70%',
    }
});
</script>
@endpush