@extends('admin.layouts.admin')
@section('title', 'تفاصيل طلب التصنيع')
@section('page-title', 'طلب تصنيع #' . $order->order_number)
@section('content')

<div class="row g-4">
    {{-- Main Content --}}
    <div class="col-lg-8">
        {{-- Order Info --}}
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0"><i class="bi bi-receipt"></i> معلومات الطلب</h5>
                <div>
                    @switch($order->status)
                        @case('pending') <span class="badge bg-warning fs-6">قيد الانتظار</span> @break
                        @case('approved') <span class="badge bg-info fs-6">معتمد</span> @break
                        @case('in_production') <span class="badge bg-primary fs-6">تحت التصنيع</span> @break
                        @case('ready') <span class="badge bg-success fs-6">جاهز</span> @break
                        @case('shipped') <span class="badge bg-secondary fs-6">تم الشحن</span> @break
                        @case('completed') <span class="badge bg-dark fs-6">مكتمل</span> @break
                        @case('cancelled') <span class="badge bg-danger fs-6">ملغي</span> @break
                    @endswitch
                </div>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-light">
                        <small class="text-muted d-block">تاريخ الطلب</small>
                        <strong>{{ $order->created_at->format('Y-m-d h:i A') }}</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-light">
                        <small class="text-muted d-block">المدة المتوقعة</small>
                        <strong>{{ $order->estimated_prep_time ? $order->estimated_prep_time . ' دقيقة' : '—' }}</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-light">
                        <small class="text-muted d-block">المسؤول</small>
                        <strong>{{ $order->assignedAdmin->name ?? 'غير محدد' }}</strong>
                    </div>
                </div>
            </div>

            {{-- Order Items Table --}}
            <div class="table-responsive mb-4">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr><th>المنتج</th><th>السعر</th><th>الكمية</th><th>الإجمالي</th><th>حالة التصنيع</th></tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        @php $prodOrder = $order->productionOrders->where('product_id', $item->product_id)->first(); @endphp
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
                            <td>
                                @if($prodOrder)
                                <a href="{{ route('admin.factory.production.show', $prodOrder->id) }}" class="text-decoration-none">
                                    @switch($prodOrder->status)
                                        @case('pending') <span class="badge bg-warning">بانتظار</span> @break
                                        @case('approved') <span class="badge bg-info">معتمد</span> @break
                                        @case('in_production') <span class="badge bg-primary">تحت التصنيع</span> @break
                                        @case('ready') <span class="badge bg-success">جاهز</span> @break
                                        @case('completed') <span class="badge bg-secondary">مكتمل</span> @break
                                        @case('cancelled') <span class="badge bg-danger">ملغي</span> @break
                                    @endswitch
                                </a>
                                @else
                                <span class="badge bg-secondary">لم يبدأ</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" class="text-start fw-bold">المجموع الفرعي</td><td>{{ number_format($order->subtotal, 2) }} ج.م</td><td></td></tr>
                        <tr><td colspan="3" class="text-start fw-bold">الشحن</td><td>{{ $order->shipping_cost > 0 ? number_format($order->shipping_cost, 2) . ' ج.م' : 'مجاني' }}</td><td></td></tr>
                        @if($order->discount > 0)<tr><td colspan="3" class="text-start fw-bold">الخصم</td><td class="text-danger">-{{ number_format($order->discount, 2) }} ج.م</td><td></td></tr>@endif
                        <tr class="table-primary"><td colspan="3" class="text-start fw-bold fs-5">الإجمالي</td><td class="fw-bold fs-5">{{ number_format($order->total, 2) }} ج.م</td><td></td></tr>
                    </tfoot>
                </table>
            </div>

            @if($order->notes)
            <div class="p-3 rounded-3 bg-light">
                <small class="text-muted d-block">ملاحظات الطلب</small>
                <p class="mb-0">{{ $order->notes }}</p>
            </div>
            @endif
        </div>

        {{-- Production Orders Detail --}}
        @if($order->productionOrders->count() > 0)
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white mb-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-gear"></i> أوامر التصنيع</h5>
            @foreach($order->productionOrders as $prod)
            <div class="p-3 rounded-3 border mb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <a href="{{ route('admin.factory.production.show', $prod->id) }}" class="fw-bold text-decoration-none">{{ $prod->product->name ?? '—' }}</a>
                        <small class="d-block text-muted">الكمية: {{ $prod->quantity }} | المدة: {{ $prod->estimated_minutes ? $prod->estimated_minutes . ' دقيقة' : '—' }}</small>
                    </div>
                    <div>
                        @switch($prod->status)
                            @case('pending') <span class="badge bg-warning">بانتظار</span> @break
                            @case('approved') <span class="badge bg-info">معتمد</span> @break
                            @case('in_production') <span class="badge bg-primary">تحت التصنيع</span> @break
                            @case('ready') <span class="badge bg-success">جاهز</span> @break
                            @case('completed') <span class="badge bg-secondary">مكتمل</span> @break
                            @case('cancelled') <span class="badge bg-danger">ملغي</span> @break
                        @endswitch
                    </div>
                </div>
                @if($prod->production_notes)
                <small class="d-block mt-2 text-muted"><i class="bi bi-chat"></i> {{ $prod->production_notes }}</small>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        {{-- Status History --}}
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white">
            <h5 class="fw-bold mb-4"><i class="bi bi-clock-history"></i> سجل حركة الطلب</h5>
            <div class="timeline">
                @forelse($order->statusHistories->sortByDesc('created_at') as $history)
                <div class="d-flex gap-3 mb-3">
                    <div class="timeline-dot mt-1">
                        <span class="badge bg-primary rounded-circle p-2"><i class="bi bi-arrow-right text-white"></i></span>
                    </div>
                    <div>
                        <strong>{{ $history->to_status }}</strong>
                        <small class="d-block text-muted">{{ $history->created_at->format('Y-m-d h:i A') }}</small>
                        @if($history->notes)<p class="mb-0 small">{{ $history->notes }}</p>@endif
                        <small class="text-muted">بواسطة: {{ $history->changedBy->name ?? 'النظام' }}</small>
                    </div>
                </div>
                @empty
                <p class="text-muted">لا يوجد سجل حركة</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="col-lg-4">
        {{-- Update Status --}}
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white mb-4">
            <h5 class="fw-bold mb-4">تحديث الحالة</h5>
            <form action="{{ route('admin.factory.orders.status', $order->id) }}" method="POST">
                @csrf
                <select name="status" class="form-select mb-3">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>قيد الانتظار</option>
                    <option value="approved" {{ $order->status == 'approved' ? 'selected' : '' }}>معتمد</option>
                    <option value="in_production" {{ $order->status == 'in_production' ? 'selected' : '' }}>تحت التصنيع</option>
                    <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>جاهز</option>
                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>تم الشحن</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>مكتمل</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>ملغي</option>
                </select>
                <textarea name="notes" class="form-control mb-3" rows="2" placeholder="ملاحظات (اختياري)"></textarea>
                <button type="submit" class="btn btn-primary w-100 rounded-pill">تحديث الحالة</button>
            </form>
        </div>

        {{-- Assign Admin --}}
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white mb-4">
            <h5 class="fw-bold mb-4">تعيين المسؤول</h5>
            <form action="{{ route('admin.factory.orders.assign', $order->id) }}" method="POST">
                @csrf
                <select name="assigned_to" class="form-select mb-3">
                    <option value="">— غير محدد —</option>
                    @foreach($admins as $admin)
                    <option value="{{ $admin->id }}" {{ $order->assigned_to == $admin->id ? 'selected' : '' }}>{{ $admin->name }} ({{ $admin->role }})</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-outline-primary w-100 rounded-pill">تعيين</button>
            </form>
        </div>

        {{-- Customer Info --}}
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white mb-4">
            <h5 class="fw-bold mb-4">معلومات العميل</h5>
            <p class="mb-1"><strong>الاسم:</strong> {{ $order->user->name }}</p>
            <p class="mb-1"><strong>البريد:</strong> {{ $order->user->email }}</p>
            <p class="mb-1"><strong>الهاتف:</strong> {{ $order->user->phone ?? '—' }}</p>
        </div>

        {{-- Address --}}
        @if($order->address)
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white mb-4">
            <h5 class="fw-bold mb-4">عنوان التوصيل</h5>
            <p class="mb-1">{{ $order->address->city }}, {{ $order->address->district }}</p>
            <p class="mb-1">{{ $order->address->street }}</p>
            <p class="mb-0">{{ $order->address->phone }}</p>
        </div>
        @endif

        {{-- Payment Info --}}
        @if($order->payment)
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white">
            <h5 class="fw-bold mb-4">معلومات الدفع</h5>
            <p class="mb-1"><strong>الطريقة:</strong> {{ $order->payment->payment_method }}</p>
            <p class="mb-1"><strong>الحالة:</strong> {{ $order->payment->status }}</p>
            <p class="mb-0"><strong>المبلغ:</strong> {{ number_format($order->payment->amount, 2) }} ج.م</p>
        </div>
        @endif
    </div>
</div>

@push('styles')
<style>
.timeline-dot .badge { width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; }
</style>
@endpush
@endsection
