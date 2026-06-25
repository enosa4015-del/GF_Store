@props(['product'])
@php
$productImages = ['cake1.jpg', 'cake2.jpg', 'cake3.jpg', 'cake4.jpg', 'torte1.jpg', 'torte2.jpg', 'torte3.jpg', 'torte4.jpg', 'torte5.jpg'];
$fallbackImage = $productImages[$product->id % count($productImages)];
@endphp
<div class="product-card rounded-4 overflow-hidden shadow-sm bg-white h-100">
    <div class="product-image position-relative overflow-hidden">
        <a href="{{ route('products.show', $product->slug) }}">
            <img src="{{ $product->main_image ? asset('storage/' . $product->main_image) : asset('storage/products/' . $fallbackImage) }}" 
                 alt="{{ $product->name }}" class="w-100" style="height: 250px; object-fit: cover;">
        </a>
        @if($product->has_special_offer && $product->sale_price)
            <span class="badge bg-danger position-absolute top-0 end-0 m-3 rounded-pill">
                خصم {{ number_format((($product->price - $product->sale_price) / $product->price) * 100, 0) }}%
            </span>
        @endif
        @if($product->is_best_seller)
            <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-3 rounded-pill">
                <i class="bi bi-star-fill"></i> الأكثر مبيعاً
            </span>
        @endif
        <div class="product-overlay d-flex align-items-center justify-content-center gap-2">
            <button class="btn btn-light rounded-circle add-to-cart" data-product-id="{{ $product->id }}" title="أضف للسلة">
                <i class="bi bi-cart-plus"></i>
            </button>
            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-light rounded-circle" title="عرض التفاصيل">
                <i class="bi bi-eye"></i>
            </a>
        </div>
    </div>
    <div class="product-body p-3">
        <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
            <h6 class="fw-bold text-dark mb-1 product-title">{{ $product->name }}</h6>
        </a>
        <small class="text-muted d-block mb-2">{{ $product->category->name ?? '' }}</small>
        <div class="d-flex justify-content-between align-items-center">
            <div>
                @if($product->sale_price)
                    <span class="fw-bold text-primary fs-5">{{ number_format($product->sale_price, 2) }} ج.م</span>
                    <small class="text-muted text-decoration-line-through d-block">{{ number_format($product->price, 2) }} ج.م</small>
                @else
                    <span class="fw-bold text-primary fs-5">{{ number_format($product->price, 2) }} ج.م</span>
                @endif
            </div>
            <form action="{{ route('cart.add') }}" method="POST" class="quick-add-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn btn-primary btn-sm rounded-pill add-to-cart-btn">
                    <i class="bi bi-cart-plus"></i>
                </button>
            </form>
        </div>
    </div>
</div>
