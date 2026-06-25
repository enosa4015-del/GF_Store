@extends('admin.layouts.admin')
@section('title', 'التقييمات')
@section('page-title', 'التقييمات')
@section('content')
@if($pendingReviews->count() > 0)
<div class="admin-card p-4 rounded-4 shadow-sm bg-white mb-4">
    <h5 class="fw-bold mb-4 text-warning"><i class="bi bi-clock-history"></i> تقييمات في انتظار المراجعة ({{ $pendingReviews->count() }})</h5>
    @foreach($pendingReviews as $review)
    <div class="border rounded-3 p-3 mb-2">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <strong>{{ $review->user->name }}</strong> <span class="badge bg-info">{{ $review->product->name }}</span>
                <div class="my-1">@for($i=1;$i<=5;$i++) <i class="bi bi-star{{ $i<=$review->rating ? '-fill' : '' }} text-warning"></i> @endfor</div>
                @if($review->comment)<p class="text-muted mb-0 small">{{ $review->comment }}</p>@endif
            </div>
            <div class="d-flex gap-1">
                <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST">@csrf <button class="btn btn-sm btn-success rounded-pill"><i class="bi bi-check-lg"></i> موافقة</button></form>
                <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('حذف؟')">@csrf @method('DELETE') <button class="btn btn-sm btn-danger rounded-pill"><i class="bi bi-trash"></i></button></form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
<div class="admin-card p-4 rounded-4 shadow-sm bg-white">
    <h5 class="fw-bold mb-4"><i class="bi bi-star"></i> التقييمات المنشورة</h5>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr><th>المستخدم</th><th>المنتج</th><th>التقييم</th><th>التعليق</th><th>التاريخ</th><th>الإجراءات</th></tr>
            </thead>
            <tbody>
                @forelse($approvedReviews as $review)
                <tr>
                    <td>{{ $review->user->name }}</td>
                    <td>{{ $review->product->name }}</td>
                    <td>@for($i=1;$i<=5;$i++) <i class="bi bi-star{{ $i<=$review->rating ? '-fill' : '' }} text-warning small"></i> @endfor</td>
                    <td><small>{{ Str::limit($review->comment, 50) }}</small></td>
                    <td><small>{{ $review->created_at->format('Y-m-d') }}</small></td>
                    <td>
                        <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('حذف؟')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger rounded-pill"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">لا توجد تقييمات</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $approvedReviews->links() }}
</div>
@endsection