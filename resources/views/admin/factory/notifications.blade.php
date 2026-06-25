@extends('admin.layouts.admin')
@section('title', 'الإشعارات')
@section('page-title', 'الإشعارات')
@section('content')
<div class="admin-card p-4 rounded-4 shadow-sm bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0"><i class="bi bi-bell"></i> جميع الإشعارات</h5>
        <form action="{{ route('admin.factory.notifications.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-primary rounded-pill btn-sm">تحديد الكل كمقروء</button>
        </form>
    </div>

    @forelse($notifications as $notif)
    <div class="d-flex align-items-center p-3 rounded-3 mb-2 {{ $notif->is_read ? 'bg-light' : 'bg-primary-subtle border-start border-primary border-4' }}">
        <div class="me-3">
            <span class="badge {{ $notif->is_read ? 'bg-secondary' : 'bg-warning' }} rounded-circle p-2">
                <i class="bi {{ $notif->is_read ? 'bi-bell-slash' : 'bi-bell' }} text-white"></i>
            </span>
        </div>
        <div class="flex-grow-1">
            <p class="mb-0 fw-bold">{{ $notif->message }}</p>
            <small class="text-muted">{{ $notif->created_at->format('Y-m-d h:i A') }}</small>
        </div>
        <div class="d-flex gap-2">
            @if($notif->action_url)
            <a href="{{ $notif->action_url }}" class="btn btn-sm btn-primary rounded-pill">عرض</a>
            @endif
            @if(!$notif->is_read)
            <form action="{{ route('admin.factory.notifications.read', $notif->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill">قرئت</button>
            </form>
            @endif
        </div>
    </div>
    @empty
    <div class="text-center py-5">
        <i class="bi bi-bell-slash display-1 text-muted"></i>
        <h5 class="mt-3 text-muted">لا توجد إشعارات</h5>
    </div>
    @endforelse
</div>
@endsection
