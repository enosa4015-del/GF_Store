@extends('layouts.app')
@section('title', 'تفاصيل الطلب')
@section('content')

<section class="section-padding bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 mb-4">@include('user.partials.sidebar')</div>
            <div class="col-lg-9">
                <div class="dashboard-section p-4 rounded-4 shadow-sm bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0"><i class="bi bi-receipt"></i> طلب #{{ $order->order_number }}</h5>
                        @switch($order->status)
                            @case('pending') <span class="badge bg-warning fs-6">قيد الانتظار</span> @break
                            @case('confirmed') <span class="badge bg-info fs-6">مؤكد</span> @break
                            @case('preparing') <span class="badge bg-primary fs-6">قيد التحضير</span> @break
                            @case('shipped') <span class="badge bg-secondary fs-6">تم الشحن</span> @break
                            @case('delivered') <span class="badge bg-success fs-6">تم التوصيل</span> @break
                            @case('cancelled') <span class="badge bg-danger fs-6">ملغي</span> @break
                        @endswitch
                    </div>
                    
                    <div class="row g-4 mb-4">
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-light">
                                <small class="text-muted d-block">تاريخ الطلب</small>
                                <strong>{{ $order->created_at->format('Y-m-d h:i A') }}</strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-light">
                                <small class="text-muted d-block">طريقة الدفع</small>
                                <strong>{{ $order->payment?->payment_method ? __('messages.' . $order->payment->payment_method) : 'الدفع عند الاستلام' }}</strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 bg-light">
                                <small class="text-muted d-block">حالة الدفع</small>
                                <strong>{{ $order->payment?->status ?? 'قيد الانتظار' }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive mb-4">
                        <table class="table align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>المنتج</th>
                                    <th>السعر</th>
                                    <th>الكمية</th>
                                    <th>الإجمالي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="{{ $item->product?->main_image ? asset('storage/' . $item->product->main_image) : asset('storage/products/cake1.jpg') }}" 
                                                 style="width: 50px; height: 50px; object-fit: cover;" class="rounded-3">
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
                                <tr>
                                    <td colspan="3" class="text-start fw-bold">المجموع الفرعي</td>
                                    <td><strong>{{ number_format($order->subtotal, 2) }} ج.م</strong></td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-start fw-bold">الشحن</td>
                                    <td><strong>{{ $order->shipping_cost > 0 ? number_format($order->shipping_cost, 2) . ' ج.م' : 'مجاني' }}</strong></td>
                                </tr>
                                @if($order->discount > 0)
                                <tr>
                                    <td colspan="3" class="text-start fw-bold">الخصم</td>
                                    <td><strong class="text-danger">-{{ number_format($order->discount, 2) }} ج.م</strong></td>
                                </tr>
                                @endif
                                <tr class="table-primary">
                                    <td colspan="3" class="text-start fw-bold fs-5">الإجمالي</td>
                                    <td><strong class="fs-5">{{ number_format($order->total, 2) }} ج.م</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    {{-- Order Tracking Timeline --}}
                    <div class="p-4 rounded-3 bg-light mb-4">
                        <h6 class="fw-bold mb-3"><i class="bi bi-map"></i> حالة الطلب</h6>
                        <div class="order-timeline">
                            @php
                                $steps = [
                                    'pending' => ['label' => 'تم استلام الطلب', 'icon' => 'bi-check-circle', 'color' => 'primary'],
                                    'approved' => ['label' => 'تم التأكيد', 'icon' => 'bi-check2-circle', 'color' => 'info'],
                                    'in_production' => ['label' => 'تحت التصنيع', 'icon' => 'bi-gear', 'color' => 'warning'],
                                    'ready' => ['label' => 'تم التغليف', 'icon' => 'bi-box-seam', 'color' => 'success'],
                                    'shipped' => ['label' => 'خرج للتوصيل', 'icon' => 'bi-truck', 'color' => 'secondary'],
                                    'delivered' => ['label' => 'تم التسليم', 'icon' => 'bi-check-all', 'color' => 'success'],
                                ];
                                $current = $order->status;
                                $currentIndex = array_search($current, array_keys($steps));
                            @endphp

                            @if($order->order_type === 'custom')
                            <div class="d-flex justify-content-between position-relative">
                                @foreach($steps as $key => $step)
                                    @php
                                        $stepIndex = array_search($key, array_keys($steps));
                                        $isCompleted = $stepIndex <= $currentIndex && !in_array($current, ['cancelled']);
                                        $isCurrent = $key === $current;
                                    @endphp
                                    <div class="text-center timeline-step {{ $isCompleted ? 'completed' : '' }} {{ $isCurrent ? 'current' : '' }}">
                                        <div class="timeline-icon rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2
                                            {{ $isCompleted ? 'bg-' . $step['color'] . ' text-white' : 'bg-light border text-muted' }}
                                            {{ $isCurrent ? 'shadow-lg border-' . $step['color'] : '' }}"
                                            style="width: 45px; height: 45px;">
                                            <i class="bi {{ $step['icon'] }} fs-5"></i>
                                        </div>
                                        <small class="d-block fw-bold {{ $isCompleted ? 'text-' . $step['color'] : 'text-muted' }}"
                                             style="font-size: 11px; max-width: 70px; margin: 0 auto;">
                                            {{ $step['label'] }}
                                        </small>
                                    </div>
                                    @if(!$loop->last)
                                    <div class="timeline-line flex-grow-1 align-self-center mx-1"
                                         style="height: 2px; {{ $stepIndex < $currentIndex ? 'background: var(--bs-' . $step['color'] . ');' : 'background: #dee2e6;' }}">
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                            @if($current === 'cancelled')
                            <div class="text-center mt-3">
                                <span class="badge bg-danger fs-6"><i class="bi bi-x-circle"></i> تم إلغاء الطلب</span>
                            </div>
                            @endif
                            @else
                            <div class="d-flex justify-content-between position-relative">
                                @php
                                    $simpleSteps = [
                                        'pending' => ['label' => 'تم استلام الطلب', 'icon' => 'bi-check-circle', 'color' => 'primary'],
                                        'confirmed' => ['label' => 'تم التأكيد', 'icon' => 'bi-check2-circle', 'color' => 'info'],
                                        'preparing' => ['label' => 'جاري التحضير', 'icon' => 'bi-gear', 'color' => 'warning'],
                                        'shipped' => ['label' => 'خرج للتوصيل', 'icon' => 'bi-truck', 'color' => 'secondary'],
                                        'delivered' => ['label' => 'تم التسليم', 'icon' => 'bi-check-all', 'color' => 'success'],
                                    ];
                                    $current = $order->status;
                                    $currentIndex = array_search($current, array_keys($simpleSteps));
                                @endphp
                                @foreach($simpleSteps as $key => $step)
                                    @php
                                        $stepIndex = array_search($key, array_keys($simpleSteps));
                                        $isCompleted = $stepIndex <= $currentIndex && !in_array($current, ['cancelled']);
                                        $isCurrent = $key === $current;
                                    @endphp
                                    <div class="text-center timeline-step {{ $isCompleted ? 'completed' : '' }} {{ $isCurrent ? 'current' : '' }}">
                                        <div class="timeline-icon rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2
                                            {{ $isCompleted ? 'bg-' . $step['color'] . ' text-white' : 'bg-light border text-muted' }}
                                            {{ $isCurrent ? 'shadow-lg border-' . $step['color'] : '' }}"
                                            style="width: 45px; height: 45px;">
                                            <i class="bi {{ $step['icon'] }} fs-5"></i>
                                        </div>
                                        <small class="d-block fw-bold {{ $isCompleted ? 'text-' . $step['color'] : 'text-muted' }}"
                                             style="font-size: 11px; max-width: 70px; margin: 0 auto;">
                                            {{ $step['label'] }}
                                        </small>
                                    </div>
                                    @if(!$loop->last)
                                    <div class="timeline-line flex-grow-1 align-self-center mx-1"
                                         style="height: 2px; {{ $stepIndex < $currentIndex ? 'background: var(--bs-' . $step['color'] . ');' : 'background: #dee2e6;' }}">
                                    </div>
                                    @endif
                                @endforeach
                            </div>
                            @if($current === 'cancelled')
                            <div class="text-center mt-3">
                                <span class="badge bg-danger fs-6"><i class="bi bi-x-circle"></i> تم إلغاء الطلب</span>
                            </div>
                            @endif
                            @endif
                        </div>
                    </div>

                    @if($order->notes)
                    <div class="p-3 rounded-3 bg-light mb-4">
                        <small class="text-muted d-block">ملاحظات الطلب</small>
                        <p class="mb-0">{{ $order->notes }}</p>
                    </div>
                    @endif

                    @if($order->address)
                    <div class="p-3 rounded-3 bg-light">
                        <small class="text-muted d-block">عنوان التوصيل</small>
                        <p class="mb-0">{{ $order->address->city }}, {{ $order->address->district }}, {{ $order->address->street }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@push('styles')
<style>
.order-timeline .timeline-step { flex: 1; }
.order-timeline .timeline-icon { transition: all 0.3s ease; }
.order-timeline .timeline-step.current .timeline-icon { transform: scale(1.1); animation: pulse 1.5s infinite; }
.order-timeline .timeline-step.completed .timeline-icon { box-shadow: 0 0 10px rgba(var(--bs-primary-rgb), 0.3); }
@keyframes pulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(var(--bs-primary-rgb), 0.4); }
    50% { box-shadow: 0 0 0 8px rgba(var(--bs-primary-rgb), 0); }
}
</style>
@endpush
@endsection
