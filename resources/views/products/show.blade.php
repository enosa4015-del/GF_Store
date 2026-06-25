@extends('layouts.app')
@section('title', $product->name)
@section('content')

<section class="section-padding">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}">المنتجات</a></li>
                <li class="breadcrumb-item active">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="row g-5">
            <div class="col-lg-6">
                <div class="product-gallery">
                    <div class="main-image rounded-4 overflow-hidden mb-3 shadow-sm">
                        <img src="{{ $product->main_image ? asset('storage/' . $product->main_image) : asset('storage/products/cake1.jpg') }}" 
                             alt="{{ $product->name }}" class="w-100" style="height: 400px; object-fit: cover;" id="mainProductImage">
                    </div>
                    @if($product->images->count() > 0)
                    <div class="row g-2">
                        @foreach($product->images as $image)
                        <div class="col-3">
                            <img src="{{ asset('storage/' . $image->image_path) }}" class="w-100 rounded-3 cursor-pointer thumbnail-img" 
                                 style="height: 80px; object-fit: cover; cursor: pointer;"
                                 onclick="document.getElementById('mainProductImage').src = this.src">
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>
            
            <div class="col-lg-6">
                <span class="badge bg-primary mb-2 rounded-pill">{{ $product->category->name }}</span>
                <h1 class="fw-bold mb-2">{{ $product->name }}</h1>
                
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="star-rating">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star{{ $i <= round($avgRating) ? '-fill' : '' }} text-warning"></i>
                        @endfor
                    </div>
                    <small class="text-muted">({{ $reviewsCount }} تقييم)</small>
                </div>

                <div class="mb-4">
                    @if($product->sale_price)
                        <span class="fw-bold text-primary fs-2">{{ number_format($product->sale_price, 2) }} ج.م</span>
                        <span class="text-muted text-decoration-line-through fs-5 me-2">{{ number_format($product->price, 2) }} ج.م</span>
                        <span class="badge bg-danger rounded-pill">خصم {{ number_format((($product->price - $product->sale_price) / $product->price) * 100, 0) }}%</span>
                    @else
                        <span class="fw-bold text-primary fs-2">{{ number_format($product->price, 2) }} ج.م</span>
                    @endif
                </div>

                <p class="text-muted mb-4">{{ $product->description }}</p>

                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="quantity-control d-flex align-items-center border rounded-pill overflow-hidden">
                        <button class="btn btn-sm px-3" onclick="changeQty(-1)">-</button>
                        <input type="number" id="quantity" value="1" min="1" max="99" class="form-control border-0 text-center" style="width: 60px;">
                        <button class="btn btn-sm px-3" onclick="changeQty(1)">+</button>
                    </div>
                    <button class="btn btn-primary btn-lg rounded-pill flex-grow-1 add-to-cart" data-product-id="{{ $product->id }}">
                        <i class="bi bi-cart-plus"></i> أضف إلى السلة
                    </button>
                </div>

                <div class="product-meta p-3 rounded-3 bg-light">
                    <div class="d-flex justify-content-between">
                        <span><i class="bi bi-box-seam"></i> المخزون: 
                            @if($product->stock_quantity > 0)
                                <span class="text-success">متوفر ({{ $product->stock_quantity }})</span>
                            @else
                                <span class="text-danger">غير متوفر</span>
                            @endif
                        </span>
                        <span><i class="bi bi-truck"></i> توصيل سريع</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Related Products --}}
        @if($relatedProducts->count() > 0)
        <section class="mt-5">
            <h3 class="fw-bold mb-4">منتجات مشابهة</h3>
            <div class="row g-4">
                @foreach($relatedProducts as $related)
                <div class="col-lg-3 col-md-4 col-6">
                    <x-product-card :product="$related" />
                </div>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Reviews Section --}}
        <section class="mt-5">
            <h3 class="fw-bold mb-4">تقييمات العملاء</h3>
            
            @auth
                @if($canReview)
                <div class="review-form-card p-4 rounded-4 shadow-sm bg-light mb-4">
                    <h5 class="mb-3">أضف تقييمك</h5>
                    <form action="{{ route('user.reviews.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="order_id" id="reviewOrderId">
                        <div class="mb-3">
                            <label class="form-label">تقييمك</label>
                            <div class="star-input">
                                @for($i = 5; $i >= 1; $i--)
                                    <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" class="d-none">
                                    <label for="star{{ $i }}" class="star-label fs-3" onclick="document.getElementById('ratingValue').value = {{ $i }}">
                                        <i class="bi bi-star"></i>
                                    </label>
                                @endfor
                                <input type="hidden" name="rating" id="ratingValue" value="5">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">تعليقك</label>
                            <textarea name="comment" class="form-control" rows="3" placeholder="اكتب تعليقك..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary rounded-pill">إرسال التقييم</button>
                    </form>
                </div>
                @endif
            @else
                <div class="alert alert-info">
                    <a href="{{ route('login') }}" class="text-decoration-none">سجل دخولك</a> لتتمكن من إضافة تقييم
                </div>
            @endauth

            <div class="row g-4">
                @forelse($product->reviews as $review)
                <div class="col-md-6">
                    <div class="review-card p-4 rounded-4 shadow-sm bg-white">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-person-circle fs-3 me-2"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $review->user->name }}</h6>
                                <small class="text-muted">{{ $review->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        <div class="star-rating mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }} text-warning small"></i>
                            @endfor
                        </div>
                        @if($review->comment)
                            <p class="text-muted mb-0">{{ $review->comment }}</p>
                        @endif
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-4">
                    <p class="text-muted">لا توجد تقييمات بعد</p>
                </div>
                @endforelse
            </div>
        </section>
    </div>
</section>

@endsection

@push('scripts')
<script>
function changeQty(delta) {
    let qty = document.getElementById('quantity');
    let val = parseInt(qty.value) + delta;
    if (val >= 1 && val <= 99) qty.value = val;
}

document.querySelectorAll('.star-label').forEach(label => {
    label.addEventListener('mouseenter', function() {
        let val = this.getAttribute('for').replace('star', '');
        document.querySelectorAll('.star-label i').forEach((icon, index) => {
            if (index < val) icon.className = 'bi bi-star-fill text-warning';
            else icon.className = 'bi bi-star';
        });
    });
    label.addEventListener('mouseleave', function() {
        let val = document.getElementById('ratingValue').value;
        document.querySelectorAll('.star-label i').forEach((icon, index) => {
            if (index < val) icon.className = 'bi bi-star-fill text-warning';
            else icon.className = 'bi bi-star';
        });
    });
});
</script>
@endpush
