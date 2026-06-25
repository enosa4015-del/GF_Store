@extends('admin.layouts.admin')
@section('title', 'تفاصيل الطلب')
@section('page-title', 'طلب #' . $order->order_number . ' ' . ($order->order_type === 'custom' ? '<span class="badge bg-warning fs-6"><i class="bi bi-gear"></i> تصنيع</span>' : '<span class="badge bg-success fs-6"><i class="bi bi-box"></i> جاهز</span>'))
@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white mb-4">
            <h5 class="fw-bold mb-4">منتجات الطلب</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr><th>المنتج</th><th>السعر</th><th>الكمية</th><th>الإجمالي</th></tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $item->product?->main_image ? asset('storage/' . $item->product->main_image) : asset('storage/products/cake1.jpg') }}" style="width: 50px; height: 50px; object-fit: cover;" class="rounded-3">
                                    <span>{{ $item->product_name }}</span>
                                </div>
                            </td>
                            <td>{{ number_format($item->unit_price, 2) }} ج.م</td>
                            <td>{{ $item->quantity }}</td>
                            <td><strong>{{ number_format($item->subtotal, 2) }} ج.م</strong></td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" class="text-start fw-bold">المجموع الفرعي</td><td>{{ number_format($order->subtotal, 2) }} ج.م</td></tr>
                        <tr><td colspan="3" class="text-start fw-bold">الشحن</td><td>{{ $order->shipping_cost > 0 ? number_format($order->shipping_cost, 2) . ' ج.م' : 'مجاني' }}</td></tr>
                        @if($order->discount > 0)<tr><td colspan="3" class="text-start fw-bold">الخصم</td><td class="text-danger">-{{ number_format($order->discount, 2) }} ج.م</td></tr>@endif
                        <tr class="table-primary"><td colspan="3" class="text-start fw-bold fs-5">الإجمالي</td><td class="fw-bold fs-5">{{ number_format($order->total, 2) }} ج.م</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        {{-- Convert to Factory Order --}}
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white mb-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-gear"></i> تحويل للتصنيع</h5>
            <p class="small text-muted">تحويل هذا الطلب إلى طلب تصنيع (مخصص) لإدارة الإنتاج في المصنع.</p>
            <form action="{{ route('admin.factory.orders.convert', $order->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">المدة المتوقعة (دقائق)</label>
                    <input type="number" name="estimated_prep_time" class="form-control" placeholder="مثال: 60" min="1">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">ملاحظات</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="ملاحظات التصنيع"></textarea>
                </div>
                <button type="submit" class="btn btn-warning w-100 rounded-pill" onclick="return confirm('تحويل الطلب إلى التصنيع؟')">
                    <i class="bi bi-arrow-right"></i> تحويل للتصنيع
                </button>
            </form>
        </div>

        <div class="admin-card p-4 rounded-4 shadow-sm bg-white mb-4">
            <h5 class="fw-bold mb-4">تحديث الحالة</h5>
            <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                @csrf
                <select name="status" class="form-select mb-3">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                    <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>مؤكد</option>
                    <option value="preparing" {{ $order->status == 'preparing' ? 'selected' : '' }}>قيد التحضير</option>
                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>تم الشحن</option>
                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>تم التوصيل</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>ملغي</option>
                </select>
                <button type="submit" class="btn btn-primary w-100 rounded-pill">تحديث</button>
            </form>
        </div>
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white mb-4">
            <h5 class="fw-bold mb-4">معلومات العميل</h5>
            <p class="mb-1"><strong>الاسم:</strong> {{ $order->user->name }}</p>
            <p class="mb-1"><strong>البريد:</strong> {{ $order->user->email }}</p>
            <p class="mb-0"><strong>الهاتف:</strong> {{ $order->user->phone ?? '—' }}</p>
        </div>
        @if($order->address)
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white">
            <h5 class="fw-bold mb-4">عنوان التوصيل</h5>
            <p class="mb-1">{{ $order->address->city }}, {{ $order->address->district }}</p>
            <p class="mb-1">{{ $order->address->street }}</p>
            <p class="mb-0">{{ $order->address->phone }}</p>
        </div>
        @endif
    </div>
</div>
@endsection