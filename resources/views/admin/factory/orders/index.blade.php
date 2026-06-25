@extends('admin.layouts.admin')
@section('title', 'طلبات التصنيع')
@section('page-title', 'طلبات التصنيع')
@section('content')
<div class="admin-card p-4 rounded-4 shadow-sm bg-white">
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-3">
            <input type="text" name="search" class="form-control" placeholder="بحث برقم الطلب أو اسم العميل" value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select" onchange="this.form.submit()">
                <option value="">كل الحالات</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>معتمد</option>
                <option value="in_production" {{ request('status') == 'in_production' ? 'selected' : '' }}>تحت التصنيع</option>
                <option value="ready" {{ request('status') == 'ready' ? 'selected' : '' }}>جاهز</option>
                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>تم الشحن</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>مكتمل</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>ملغي</option>
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" placeholder="من تاريخ">
        </div>
        <div class="col-md-2">
            <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" placeholder="إلى تاريخ">
        </div>
        <div class="col-md-1">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i></button>
        </div>
        <div class="col-md-2">
            <a href="{{ route('admin.factory.orders.index') }}" class="btn btn-outline-secondary w-100">إعادة ضبط</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>رقم الطلب</th>
                    <th>العميل</th>
                    <th>المنتجات</th>
                    <th>الإجمالي</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td><span class="fw-bold">{{ $order->order_number }}</span></td>
                    <td>{{ $order->user->name }}</td>
                    <td>
                        @foreach($order->items as $item)
                        <small class="d-block">{{ $item->product_name }} × {{ $item->quantity }}</small>
                        @endforeach
                    </td>
                    <td><strong>{{ number_format($order->total, 2) }} ج.م</strong></td>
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
                    <td>
                        <a href="{{ route('admin.factory.orders.show', $order->id) }}" class="btn btn-sm btn-primary rounded-pill">
                            <i class="bi bi-eye"></i> التفاصيل
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">لا توجد طلبات تصنيع</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
</div>
@endsection
