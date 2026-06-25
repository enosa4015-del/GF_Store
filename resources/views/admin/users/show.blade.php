@extends('admin.layouts.admin')
@section('title', $user->name)
@section('page-title', 'المستخدم: ' . $user->name)
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white text-center">
            <i class="bi bi-person-circle display-1 text-primary"></i>
            <h5 class="fw-bold mt-3">{{ $user->name }}</h5>
            <p class="text-muted mb-1">{{ $user->email }}</p>
            <p class="text-muted">{{ $user->phone ?? 'لا يوجد هاتف' }}</p>
            <span class="badge bg-{{ $user->is_active ? 'success' : 'danger' }} fs-6">{{ $user->is_active ? 'نشط' : 'محظور' }}</span>
            <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-{{ $user->is_active ? 'warning' : 'success' }} rounded-pill w-100">
                    <i class="bi bi-{{ $user->is_active ? 'lock' : 'unlock' }}"></i>
                    {{ $user->is_active ? 'حظر المستخدم' : 'إلغاء الحظر' }}
                </button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white mb-4">
            <h5 class="fw-bold mb-4">الطلبات ({{ $user->orders->count() }})</h5>
            @forelse($user->orders as $order)
            <div class="border rounded-3 p-3 mb-2">
                <div class="d-flex justify-content-between">
                    <span class="fw-bold">#{{ $order->order_number }}</span>
                    @switch($order->status)
                        @case('pending') <span class="badge bg-warning">قيد الانتظار</span> @break
                        @case('delivered') <span class="badge bg-success">تم التوصيل</span> @break
                        @case('cancelled') <span class="badge bg-danger">ملغي</span> @break
                        @default <span class="badge bg-info">{{ $order->status }}</span>
                    @endswitch
                </div>
                <small class="text-muted">{{ $order->created_at->format('Y-m-d') }} - {{ number_format($order->total, 2) }} ج.م</small>
            </div>
            @empty
            <p class="text-muted">لا توجد طلبات</p>
            @endforelse
        </div>
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white">
            <h5 class="fw-bold mb-4">التقييمات ({{ $user->reviews->count() }})</h5>
            @forelse($user->reviews as $review)
            <div class="border rounded-3 p-3 mb-2">
                <div class="d-flex justify-content-between">
                    <span class="fw-bold">{{ $review->product->name }}</span>
                    <div>@for($i=1;$i<=5;$i++) <i class="bi bi-star{{ $i<=$review->rating ? '-fill' : '' }} text-warning"></i> @endfor</div>
                </div>
                @if($review->comment)<small class="text-muted">{{ $review->comment }}</small>@endif
            </div>
            @empty
            <p class="text-muted">لا توجد تقييمات</p>
            @endforelse
        </div>
    </div>
</div>
@endsection