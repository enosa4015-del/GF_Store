@extends('layouts.app')
@section('title', 'تقييماتي')
@section('content')

<section class="section-padding bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 mb-4">@include('user.partials.sidebar')</div>
            <div class="col-lg-9">
                <div class="dashboard-section p-4 rounded-4 shadow-sm bg-white mb-4">
                    <h5 class="fw-bold mb-4"><i class="bi bi-star"></i> تقييماتي</h5>
                    
                    @if($reviews->count() > 0)
                        @foreach($reviews as $review)
                        <div class="review-item p-3 rounded-3 border mb-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold mb-1">{{ $review->product->name }}</h6>
                                    <div class="star-rating mb-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }} text-warning"></i>
                                        @endfor
                                    </div>
                                    @if($review->comment)
                                        <p class="text-muted mb-0 small">{{ $review->comment }}</p>
                                    @endif
                                </div>
                                <div class="text-start">
                                    <small class="text-muted d-block">{{ $review->created_at->format('Y-m-d') }}</small>
                                    @if($review->is_approved)
                                        <span class="badge bg-success">منشور</span>
                                    @else
                                        <span class="badge bg-warning">قيد المراجعة</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <p class="text-muted">لا توجد تقييمات بعد</p>
                        </div>
                    @endif
                </div>

                @if($orders->count() > 0)
                <div class="dashboard-section p-4 rounded-4 shadow-sm bg-white">
                    <h5 class="fw-bold mb-4"><i class="bi bi-pencil-square"></i> أضف تقييماً</h5>
                    @foreach($orders as $order)
                        @foreach($order->items as $item)
                            @php
                                $alreadyReviewed = $reviews->where('product_id', $item->product_id)->where('order_id', $order->id)->first();
                            @endphp
                            @if(!$alreadyReviewed)
                            <div class="review-form-item p-3 rounded-3 border mb-2">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $item->product?->main_image ? asset('storage/' . $item->product->main_image) : asset('storage/products/cake1.jpg') }}" 
                                         style="width: 60px; height: 60px; object-fit: cover;" class="rounded-3">
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold mb-1">{{ $item->product_name }}</h6>
                                        <small class="text-muted">من طلب #{{ $order->order_number }}</small>
                                    </div>
                                    <button class="btn btn-sm btn-primary rounded-pill" data-bs-toggle="collapse" data-bs-target="#reviewForm{{ $item->product_id }}{{ $order->id }}">
                                        تقييم
                                    </button>
                                </div>
                                <div class="collapse mt-3" id="reviewForm{{ $item->product_id }}{{ $order->id }}">
                                    <form action="{{ route('user.reviews.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                                        <div class="mb-2">
                                            <label class="form-label small">التقييم</label>
                                            <select name="rating" class="form-select form-select-sm" required>
                                                <option value="5">ممتاز</option>
                                                <option value="4">جيد جداً</option>
                                                <option value="3">جيد</option>
                                                <option value="2">مقبول</option>
                                                <option value="1">سيء</option>
                                            </select>
                                        </div>
                                        <div class="mb-2">
                                            <textarea name="comment" class="form-control form-control-sm" rows="2" placeholder="تعليقك..."></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-sm btn-primary rounded-pill">إرسال</button>
                                    </form>
                                </div>
                            </div>
                            @endif
                        @endforeach
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection
