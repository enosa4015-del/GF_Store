@extends('layouts.app')
@section('title', 'المنتجات')
@section('content')

<section class="page-header py-5" style="background: linear-gradient(135deg, #ffecd2, #fcb69f);">
    <div class="container text-center">
        <h1 class="fw-bold">جميع المنتجات</h1>
        <p class="text-muted">تصفح تشكيلتنا المميزة من الحلويات</p>
    </div>
</section>

<section class="section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 mb-4">
                <div class="filter-card p-4 rounded-4 shadow-sm bg-white sticky-top" style="top: 100px;">
                    <h5 class="fw-bold mb-4"><i class="bi bi-funnel"></i> تصفية</h5>
                    
                    <form action="{{ route('products.index') }}" method="GET" id="filterForm">
                        <div class="mb-4">
                            <label class="form-label fw-bold">بحث</label>
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="ابحث عن منتج..." value="{{ request('search') }}" id="searchInput">
                                <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">التصنيف</label>
                            <select name="category_id" class="form-select" onchange="this.form.submit()">
                                <option value="">كل التصنيفات</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">السعر</label>
                            <div class="d-flex gap-2">
                                <input type="number" name="min_price" class="form-control" placeholder="من" value="{{ request('min_price') }}">
                                <input type="number" name="max_price" class="form-control" placeholder="إلى" value="{{ request('max_price') }}">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">ترتيب</label>
                            <select name="sort" class="form-select" onchange="this.form.submit()">
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>الأحدث</option>
                                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>السعر: من الأقل</option>
                                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>السعر: من الأعلى</option>
                                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>الاسم</option>
                            </select>
                        </div>

                        @if(request()->anyFilled(['search', 'category_id', 'min_price', 'max_price', 'sort']))
                        <a href="{{ route('products.index') }}" class="btn btn-outline-danger w-100 rounded-pill">
                            <i class="bi bi-x-circle"></i> إعادة ضبط
                        </a>
                        @endif
                    </form>
                </div>
            </div>
            
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <span class="text-muted">إجمالي المنتجات: {{ $products->total() }}</span>
                </div>
                
                <div class="row g-4" id="productsGrid">
                    @forelse($products as $product)
                    <div class="col-xl-4 col-md-6">
                        <x-product-card :product="$product" />
                    </div>
                    @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-emoji-frown display-1 text-muted"></i>
                        <h4 class="mt-3">عذراً، لا توجد منتجات</h4>
                        <p class="text-muted">جرب تغيير معايير البحث</p>
                    </div>
                    @endforelse
                </div>

                <div class="mt-4">
                    {{ $products->links('components.pagination') }}
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
let searchTimeout;
document.getElementById('searchInput')?.addEventListener('input', function() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        document.getElementById('filterForm').submit();
    }, 600);
});
</script>
@endpush
