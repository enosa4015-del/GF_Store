@extends('admin.layouts.admin')
@section('title', 'الطلبات')
@section('page-title', 'الطلبات')
@section('content')
<div class="admin-card p-4 rounded-4 shadow-sm bg-white">
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="بحث برقم الطلب أو اسم العميل" value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">كل الحالات</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>مؤكد</option>
                <option value="preparing" {{ request('status') == 'preparing' ? 'selected' : '' }}>قيد التحضير</option>
                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>تم الشحن</option>
                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>تم التوصيل</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>ملغي</option>
            </select>
        </div>
        <div class="col-md-2">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary w-100">إعادة ضبط</a>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr><th>رقم الطلب</th><th>العميل</th><th>التاريخ</th><th>الإجمالي</th><th>النوع</th><th>الحالة</th><th>الإجراءات</th></tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td><span class="fw-bold">{{ $order->order_number }}</span></td>
                    <td>{{ $order->user->name }}</td>
                    <td><small>{{ $order->created_at->format('Y-m-d') }}</small></td>
                    <td><strong>{{ number_format($order->total, 2) }} ج.م</strong></td>
                    <td>
                        @if($order->order_type === 'custom')
                            <span class="badge bg-warning"><i class="bi bi-gear"></i> تصنيع</span>
                        @else
                            <span class="badge bg-success"><i class="bi bi-box"></i> جاهز</span>
                        @endif
                    </td>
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
                    <td>
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-primary rounded-pill">التفاصيل</a>
                        @if($order->order_type === 'custom')
                        <a href="{{ route('admin.factory.orders.show', $order->id) }}" class="btn btn-sm btn-warning rounded-pill">المصنع</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">لا توجد طلبات</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div>
@endsection