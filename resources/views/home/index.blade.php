@extends('layouts.app')
@section('title', 'الصفحة الرئيسية')
@section('content')

{{-- Hero Slider --}}
<section class="hero-section position-relative overflow-hidden">
    <div class="swiper heroSwiper">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <div class="hero-slide" style="background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 100%);">
                    <div class="container h-100">
                        <div class="row align-items-center h-100">
                            <div class="col-lg-6">
                                <div class="hero-content animate__animated animate__fadeInRight">
                                    <span class="badge bg-white text-dark px-3 py-2 mb-3 rounded-pill">🍰 أشهى الحلويات</span>
                                    <h1 class="display-4 fw-bold mb-3">ألذ الحلويات الشرقية والغربية</h1>
                                    <p class="lead mb-4">نقدم لك أفضل أنواع الحلويات الطازجة يومياً بأعلى جودة وأطيب طعم</p>
                                    <a href="{{ route('products.index') }}" class="btn btn-dark btn-lg rounded-pill px-5 shadow">
                                        تسوق الآن <i class="bi bi-arrow-left"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center">
                                <img src="{{ asset('storage/products/torte2.jpg') }}" alt="حلويات" class="img-fluid floating-animation" style="max-height: 500px;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="hero-slide" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
                    <div class="container h-100">
                        <div class="row align-items-center h-100">
                            <div class="col-lg-6">
                                <div class="hero-content animate__animated animate__fadeInRight">
                                    <span class="badge bg-warning text-dark px-3 py-2 mb-3 rounded-pill">🔥 عروض خاصة</span>
                                    <h1 class="display-4 fw-bold mb-3">خصومات تصل إلى 40%</h1>
                                    <p class="lead mb-4">عروض حصرية على تشكيلتنا المميزة من الحلويات الطازجة</p>
                                    <a href="{{ route('products.index') }}" class="btn btn-warning btn-lg rounded-pill px-5 shadow">
                                        استفد من العرض <i class="bi bi-arrow-left"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center">
                                <img src="{{ asset('storage/products/torte1.jpg') }}" alt="عروض" class="img-fluid floating-animation" style="max-height: 500px;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</section>

{{-- Categories Section --}}
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">تصنيفات الحلويات</h2>
            <p class="text-muted">اختر من بين أفضل التصنيفات</p>
        </div>
        <div class="row g-4">
            @foreach($categories as $category)
            <div class="col-lg-3 col-md-4 col-6">
                <a href="{{ route('products.index', ['category_id' => $category->id]) }}" class="text-decoration-none">
                    <div class="category-card text-center p-4 rounded-4 shadow-sm h-100">
                        <div class="category-icon mb-3">
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <h5 class="fw-bold">{{ $category->name }}</h5>
                        <small class="text-muted">{{ $category->products_count }} منتج</small>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Best Sellers --}}
<section class="section-padding bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="section-title mb-0">الأكثر مبيعاً</h2>
                <p class="text-muted">أشهر المنتجات التي نالت إعجاب عملائنا</p>
            </div>
            <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="btn btn-outline-primary rounded-pill">عرض الكل <i class="bi bi-arrow-left"></i></a>
        </div>
        <div class="row g-4">
            @foreach($bestSellers as $product)
            <div class="col-lg-3 col-md-4 col-6">
                <x-product-card :product="$product" />
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Special Offers --}}
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-danger px-3 py-2 mb-3 rounded-pill">🔥 عروض خاصة</span>
            <h2 class="section-title">خصومات لا تفوت</h2>
        </div>
        <div class="row g-4">
            @foreach($specialOffers as $product)
            <div class="col-lg-3 col-md-4 col-6">
                <x-product-card :product="$product" />
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- About Section --}}
<section class="section-padding bg-light" id="about">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="{{ asset('storage/products/cake1.jpg') }}" alt="عن المتجر" class="img-fluid rounded-4 shadow">
            </div>
            <div class="col-lg-6">
                <span class="badge bg-primary px-3 py-2 mb-3 rounded-pill">من نحن</span>
                <h2 class="section-title">Sweet Store <br>أشهر متجر حلويات في مصر</h2>
                <p class="text-muted mb-4">نقدم أفضل أنواع الحلويات الشرقية والغربية منذ عام 2010. نستخدم أجود المكونات الطبيعية ونلتزم بأعلى معايير الجودة والنظافة.</p>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="about-feature p-3 rounded-3 bg-white shadow-sm">
                            <i class="bi bi-award-fill text-primary fs-3"></i>
                            <h6 class="mt-2">أعلى جودة</h6>
                            <small class="text-muted">نستخدم أفضل المكونات</small>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="about-feature p-3 rounded-3 bg-white shadow-sm">
                            <i class="bi bi-truck text-primary fs-3"></i>
                            <h6 class="mt-2">توصيل سريع</h6>
                            <small class="text-muted">توصيل في نفس اليوم</small>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="about-feature p-3 rounded-3 bg-white shadow-sm">
                            <i class="bi bi-shield-check text-primary fs-3"></i>
                            <h6 class="mt-2">ضمان الجودة</h6>
                            <small class="text-muted">منتجات طازجة 100%</small>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="about-feature p-3 rounded-3 bg-white shadow-sm">
                            <i class="bi bi-emoji-smile text-primary fs-3"></i>
                            <h6 class="mt-2">عملاء سعداء</h6>
                            <small class="text-muted">أكثر من 10,000 عميل</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Reviews Section --}}
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">ماذا يقول عملاؤنا؟</h2>
            <p class="text-muted">آراء عملائنا تهمنا</p>
        </div>
        <div class="swiper reviewSwiper">
            <div class="swiper-wrapper">
                @forelse($reviews as $review)
                <div class="swiper-slide">
                    <div class="review-card p-4 rounded-4 shadow-sm">
                        <div class="d-flex align-items-center mb-3">
                            <div class="review-avatar me-3">
                                <i class="bi bi-person-circle fs-2"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $review->user->name }}</h6>
                                <div class="star-rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }} text-warning small"></i>
                                    @endfor
                                </div>
                            </div>
                        </div>
                        <p class="text-muted mb-0">"{{ $review->comment }}"</p>
                    </div>
                </div>
                @empty
                <div class="swiper-slide">
                    <div class="review-card p-4 rounded-4 shadow-sm text-center">
                        <p class="text-muted mb-0">لا توجد تقييمات بعد</p>
                    </div>
                </div>
                @endforelse
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

{{-- Newsletter --}}
<section class="newsletter-section section-padding" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container text-center">
        <h2 class="text-white fw-bold mb-3">اشترك في النشرة البريدية</h2>
        <p class="text-white-50 mb-4">احصل على آخر العروض والتخفيضات أولاً بأول</p>
        <form class="row justify-content-center">
            <div class="col-md-6">
                <div class="input-group">
                    <input type="email" class="form-control form-control-lg rounded-pill-start" placeholder="أدخل بريدك الإلكتروني">
                    <button class="btn btn-warning btn-lg px-4 rounded-pill-end" type="submit">اشتراك</button>
                </div>
            </div>
        </form>
    </div>
</section>

@endsection

@push('styles')
<style>
.hero-section { height: 100vh; min-height: 600px; }
.hero-slide { height: 100vh; min-height: 600px; display: flex; align-items: center; }
.floating-animation { animation: float 3s ease-in-out infinite; }
@keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
.category-card { transition: all 0.3s ease; cursor: pointer; border: 2px solid transparent; background: white; }
.category-card:hover { transform: translateY(-10px); border-color: #667eea; box-shadow: 0 20px 40px rgba(102,126,234,0.15) !important; }
.category-icon i { font-size: 2.5rem; color: #667eea; }
.about-feature { transition: all 0.3s ease; }
.about-feature:hover { transform: translateY(-5px); }
.review-card { background: white; min-height: 180px; }
.newsletter-section .form-control { padding: 15px 20px; border: none; }
.rounded-pill-start { border-radius: 0 50px 50px 0 !important; }
.rounded-pill-end { border-radius: 50px 0 0 50px !important; }
</style>
@endpush

@push('scripts')
<script>
new Swiper('.heroSwiper', {
    loop: true, autoplay: { delay: 5000 }, pagination: { el: '.swiper-pagination', clickable: true },
    navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
    effect: 'fade', fadeEffect: { crossFade: true }
});
new Swiper('.reviewSwiper', {
    loop: true, autoplay: { delay: 4000 },
    pagination: { el: '.swiper-pagination', clickable: true },
    breakpoints: { 0: { slidesPerView: 1 }, 768: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } },
    spaceBetween: 20
});
</script>
@endpush
