@extends('layouts.app')
@section('title', 'سلة التسوق')
@section('content')

<section class="page-header py-5" style="background: linear-gradient(135deg, #ffecd2, #fcb69f);">
    <div class="container text-center">
        <h1 class="fw-bold animate__animated animate__fadeInDown">سلة التسوق</h1>
        <p class="text-muted animate__animated animate__fadeInUp">راجع منتجاتك وأكمل طلبك</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        @if($cart->items->isEmpty())
            <div class="text-center py-5 animate__animated animate__fadeIn">
                <div class="empty-cart-icon mb-4">
                    <i class="bi bi-cart-x display-1 text-muted"></i>
                </div>
                <h4 class="fw-bold">السلة فارغة</h4>
                <p class="text-muted mb-4">لم تقم بإضافة أي منتجات بعد. تصفح منتجاتنا المميزة!</p>
                <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm">
                    <i class="bi bi-grid-fill"></i> تصفح المنتجات
                </a>
            </div>
        @else
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0"><i class="bi bi-basket"></i> منتجاتك (<span id="cartCountHeader">{{ $cart->count }}</span>)</h5>
                        <button class="btn btn-outline-danger btn-sm rounded-pill" onclick="clearCart()">
                            <i class="bi bi-trash"></i> تفريغ السلة
                        </button>
                    </div>

                    <div class="cart-items">
                        @foreach($cart->items as $index => $item)
                        <div class="cart-item card border-0 shadow-sm rounded-4 mb-3 cart-item-{{ $item->id }} animate__animated animate__fadeInUp" style="animation-delay: {{ $index * 0.1 }}s">
                            <div class="card-body p-3">
                                <div class="row align-items-center g-3">
                                    <div class="col-md-2 col-4">
                                        <div class="cart-item-image position-relative">
                                            <img src="{{ $item->product->main_image ? asset('storage/' . $item->product->main_image) : asset('storage/products/cake1.jpg') }}" 
                                                 alt="{{ $item->product->name }}" 
                                                 class="rounded-3 w-100" 
                                                 style="height: 100px; object-fit: cover;">
                                            @if($item->product->has_special_offer && $item->product->sale_price)
                                                <span class="badge bg-danger position-absolute top-0 end-0 m-1 rounded-circle" style="font-size: 10px;">%</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-8">
                                        <a href="{{ route('products.show', $item->product->slug) }}" class="text-decoration-none">
                                            <h6 class="fw-bold text-dark mb-1 product-title">{{ $item->product->name }}</h6>
                                        </a>
                                        <small class="text-muted d-block mb-1">
                                            <i class="bi bi-tag"></i> {{ $item->product->category->name ?? 'عام' }}
                                        </small>
                                        <div class="price-box">
                                            @if($item->product->sale_price)
                                                <span class="text-primary fw-bold">{{ number_format($item->product->sale_price, 2) }} ج.م</span>
                                                <small class="text-muted text-decoration-line-through me-1">{{ number_format($item->product->price, 2) }} ج.م</small>
                                            @else
                                                <span class="text-primary fw-bold">{{ number_format($item->product->price, 2) }} ج.م</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <div class="d-flex align-items-center justify-content-center">
                                            <div class="quantity-control d-flex align-items-center border rounded-pill bg-light">
                                                <button class="btn btn-sm px-3 border-0" onclick="updateCartQty({{ $item->id }}, {{ $item->quantity - 1 }})" {{ $item->quantity <= 1 ? 'disabled' : '' }}>
                                                    <i class="bi bi-dash"></i>
                                                </button>
                                                <span class="px-3 fw-bold" id="qty-{{ $item->id }}">{{ $item->quantity }}</span>
                                                <button class="btn btn-sm px-3 border-0" onclick="updateCartQty({{ $item->id }}, {{ $item->quantity + 1 }})">
                                                    <i class="bi bi-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-4">
                                        <div class="text-center">
                                            <span class="fw-bold text-primary fs-5" id="subtotal-{{ $item->id }}">
                                                {{ number_format($item->quantity * $item->unit_price, 2) }}
                                            </span>
                                            <small class="d-block text-muted">ج.م</small>
                                        </div>
                                    </div>
                                    <div class="col-md-1 col-2">
                                        <button class="btn btn-sm text-danger rounded-circle" onclick="removeFromCart({{ $item->id }})" title="حذف">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-primary rounded-pill">
                            <i class="bi bi-arrow-right"></i> متابعة التسوق
                        </a>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="cart-summary rounded-4 shadow-sm bg-white sticky-top" style="top: 100px;">
                        <div class="p-4 border-bottom">
                            <h5 class="fw-bold mb-0"><i class="bi bi-receipt"></i> ملخص الطلب</h5>
                        </div>

                        <div class="p-4">
                            <div class="coupon-section mb-4">
                                <label class="form-label small fw-bold"><i class="bi bi-ticket-perforated"></i> كود خصم</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="أدخل كود الخصم" id="couponCode">
                                    <button class="btn btn-primary" type="button" onclick="applyCoupon()">تطبيق</button>
                                </div>
                            </div>

                            <div class="summary-details">
                                <div class="d-flex justify-content-between mb-2 py-2">
                                    <span class="text-muted">المجموع الفرعي</span>
                                    <span class="fw-bold" id="cartSubtotal">{{ number_format($cart->total, 2) }} ج.م</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2 py-2">
                                    <span class="text-muted">خصم</span>
                                    <span class="fw-bold text-success" id="discountAmount">0.00 ج.م</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2 py-2">
                                    <span class="text-muted">الشحن</span>
                                    <span class="fw-bold text-success">مجاني</span>
                                </div>
                                <div class="d-flex justify-content-between mb-2 py-2">
                                    <span class="text-muted">عدد المنتجات</span>
                                    <span class="fw-bold" id="totalCount">{{ $cart->count }}</span>
                                </div>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="fw-bold fs-5">الإجمالي</span>
                                <span class="fw-bold fs-5 text-primary" id="finalTotal">{{ number_format($cart->total, 2) }} ج.م</span>
                            </div>

                            <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100 btn-lg rounded-pill mb-2 checkout-btn">
                                <i class="bi bi-shield-check"></i> إتمام الطلب
                            </a>

                            <div class="payment-badges text-center mt-3">
                                <small class="text-muted d-block mb-2">طرق الدفع المتاحة</small>
                                <div class="d-flex justify-content-center gap-2 flex-wrap">
                                    <span class="badge bg-light text-dark border rounded-pill px-3 py-2"><i class="bi bi-cash"></i> كاش</span>
                                    <span class="badge bg-light text-dark border rounded-pill px-3 py-2"><i class="bi bi-credit-card"></i> فيزا</span>
                                    <span class="badge bg-light text-dark border rounded-pill px-3 py-2"><i class="bi bi-phone"></i> انستاباي</span>
                                    <span class="badge bg-light text-dark border rounded-pill px-3 py-2"><i class="bi bi-phone"></i> فودافون كاش</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Recommended Products --}}
            @php
                $recommended = \App\Models\Product::where('is_active', true)->inRandomOrder()->take(4)->get();
            @endphp
            @if($recommended->count() > 0)
            <section class="mt-5 pt-4 border-top">
                <div class="text-center mb-4">
                    <h4 class="fw-bold">قد يعجبك أيضاً</h4>
                    <p class="text-muted">منتجات مقترحة لك</p>
                </div>
                <div class="row g-4">
                    @foreach($recommended as $product)
                    <div class="col-lg-3 col-md-4 col-6">
                        <x-product-card :product="$product" />
                    </div>
                    @endforeach
                </div>
            </section>
            @endif
        @endif
    </div>
</section>

@endsection

@push('styles')
<style>
.cart-item { transition: all 0.3s ease; }
.cart-item:hover { transform: translateX(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important; }
.quantity-control .btn { transition: all 0.2s ease; }
.quantity-control .btn:hover:not(:disabled) { background: var(--primary-color); color: white; }
.quantity-control .btn:disabled { opacity: 0.3; cursor: not-allowed; }
.cart-summary { border: 1px solid #eee; }
.checkout-btn { background: linear-gradient(135deg, #667eea, #764ba2); border: none; transition: all 0.3s ease; }
.checkout-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(102,126,234,0.3); }
.empty-cart-icon i { animation: floatIcon 2s ease-in-out infinite; }
@keyframes floatIcon { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
.cart-item-image img { transition: transform 0.3s ease; }
.cart-item-image:hover img { transform: scale(1.05); }
.price-box .text-decoration-line-through { font-size: 0.8rem; }
</style>
@endpush

@push('scripts')
<script>
function updateCartQty(itemId, qty) {
    if (qty < 1) return;
    fetch('/cart/update/' + itemId, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ quantity: qty })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            document.getElementById('qty-' + itemId).textContent = qty;
            document.getElementById('subtotal-' + itemId).textContent = data.item_subtotal;
            document.getElementById('cartCountHeader').textContent = data.cart_count;
            document.getElementById('cartSubtotal').textContent = data.cart_total + ' ج.م';
            document.getElementById('finalTotal').textContent = data.cart_total + ' ج.م';
            document.getElementById('totalCount').textContent = data.cart_count;
            const badge = document.getElementById('cartCount');
            if (badge) badge.textContent = data.cart_count;
        }
    });
}

function removeFromCart(itemId) {
    Swal.fire({
        title: 'حذف المنتج؟',
        text: 'هل أنت متأكد من حذف هذا المنتج من السلة؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'نعم، احذف',
        cancelButtonText: 'إلغاء',
        confirmButtonColor: '#dc3545',
    }).then(result => {
        if (result.isConfirmed) {
            fetch('/cart/remove/' + itemId, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    const el = document.querySelector('.cart-item-' + itemId);
                    el.classList.add('animate__animated', 'animate__fadeOutLeft');
                    setTimeout(() => {
                        el.remove();
                        document.getElementById('cartCountHeader').textContent = data.cart_count;
                        document.getElementById('cartSubtotal').textContent = data.cart_total + ' ج.م';
                        document.getElementById('finalTotal').textContent = data.cart_total + ' ج.م';
                        document.getElementById('totalCount').textContent = data.cart_count;
                        const badge = document.getElementById('cartCount');
                        if (badge) badge.textContent = data.cart_count;
                        if (data.cart_count == 0) location.reload();
                    }, 400);
                    Swal.fire({ icon: 'success', title: 'تم الحذف', timer: 1000, showConfirmButton: false });
                }
            });
        }
    });
}

function clearCart() {
    if ({{ $cart->count }} === 0) return;
    Swal.fire({
        title: 'تفريغ السلة؟',
        text: 'هل أنت متأكد من حذف جميع المنتجات؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'نعم، تفريغ',
        cancelButtonText: 'إلغاء',
        confirmButtonColor: '#dc3545',
    }).then(result => {
        if (result.isConfirmed) {
            @foreach($cart->items as $item)
            fetch('{{ route('cart.remove', $item->id) }}', {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });
            @endforeach
            setTimeout(() => location.reload(), 500);
        }
    });
}

function applyCoupon() {
    const code = document.getElementById('couponCode').value;
    if (!code.trim()) {
        Swal.fire({ icon: 'warning', title: 'أدخل كود الخصم', timer: 1500, showConfirmButton: false });
        return;
    }
    fetch('{{ route('cart.coupon') }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ code: code })
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            document.getElementById('discountAmount').textContent = d.discount + ' ج.م';
            document.querySelector('.summary-total strong:last-child').textContent = d.new_total + ' ج.م';
            Swal.fire({ icon: 'success', title: d.message, timer: 1500, showConfirmButton: false });
        } else {
            Swal.fire({ icon: 'error', title: d.message, timer: 2000, showConfirmButton: false });
        }
    })
    .catch(() => {
        Swal.fire({ icon: 'error', title: 'حدث خطأ', timer: 2000, showConfirmButton: false });
    });
}
</script>
@endpush