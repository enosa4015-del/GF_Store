@extends('layouts.app')
@section('title', 'طلباتي')
@section('content')

<section class="section-padding bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 mb-4">@include('user.partials.sidebar')</div>
            <div class="col-lg-9">
                <div class="dashboard-section p-4 rounded-4 shadow-sm bg-white">
                    <h5 class="fw-bold mb-4"><i class="bi bi-box-seam"></i> طلباتي</h5>
                    
                    @forelse($orders as $order)
                    <div class="order-card p-4 rounded-3 border mb-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <h6 class="fw-bold mb-1">طلب #{{ $order->order_number }}</h6>
                                <small class="text-muted">{{ $order->created_at->format('Y-m-d h:i A') }}</small>
                            </div>
                            <div class="text-center">
                                @switch($order->status)
                                    @case('pending') <span class="badge bg-warning fs-6">قيد الانتظار</span> @break
                                    @case('confirmed') <span class="badge bg-info fs-6">مؤكد</span> @break
                                    @case('preparing') <span class="badge bg-primary fs-6">قيد التحضير</span> @break
                                    @case('shipped') <span class="badge bg-secondary fs-6">تم الشحن</span> @break
                                    @case('delivered') <span class="badge bg-success fs-6">تم التوصيل</span> @break
                                    @case('cancelled') <span class="badge bg-danger fs-6">ملغي</span> @break
                                @endswitch
                            </div>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                @foreach($order->items as $item)
                                <small class="d-block">{{ $item->product_name }} × {{ $item->quantity }}</small>
                                @endforeach
                            </div>
                            <div class="text-start">
                                <strong class="text-primary fs-5">{{ number_format($order->total, 2) }} ج.م</strong>
                            </div>
                        </div>
                        <div class="mt-3 d-flex gap-2">
                            <a href="{{ route('user.orders.show', $order->id) }}" class="btn btn-sm btn-primary rounded-pill">
                                <i class="bi bi-eye"></i> التفاصيل
                            </a>
                            @if(in_array($order->status, ['pending', 'confirmed']))
                            <form action="{{ route('user.orders.cancel', $order->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill" 
                                        onclick="return confirm('هل أنت متأكد من إلغاء الطلب؟')">
                                    <i class="bi bi-x-circle"></i> إلغاء
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5">
                        <i class="bi bi-box-seam display-1 text-muted"></i>
                        <h4 class="mt-3">لا توجد طلبات</h4>
                        <a href="{{ route('products.index') }}" class="btn btn-primary rounded-pill mt-3">تسوق الآن</a>
                    </div>
                    @endforelse

                    <div class="mt-4">{{ $orders->links('components.pagination') }}</div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
