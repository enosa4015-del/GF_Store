@extends('admin.layouts.admin')
@section('title', 'إضافة منتج')
@section('page-title', 'إضافة منتج جديد')
@section('content')
<div class="admin-card p-4 rounded-4 shadow-sm bg-white">
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <div class="col-md-6">
                <label class="form-label">اسم المنتج</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">التصنيف</label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">اختر التصنيف</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">وصف المنتج</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4" required>{{ old('description') }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">السعر</label>
                <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">سعر التخفيض</label>
                <input type="number" step="0.01" name="sale_price" class="form-control" value="{{ old('sale_price') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">المخزون</label>
                <input type="number" name="stock_quantity" class="form-control" value="{{ old('stock_quantity', 0) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">الصورة الرئيسية</label>
                <input type="file" name="main_image" class="form-control @error('main_image') is-invalid @enderror" accept="image/*" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">صور إضافية</label>
                <input type="file" name="additional_images[]" class="form-control" accept="image/*" multiple>
            </div>
            <div class="col-12">
                <div class="form-check form-check-inline">
                    <input type="checkbox" name="is_best_seller" class="form-check-input" id="isBestSeller" value="1">
                    <label class="form-check-label" for="isBestSeller">الأكثر مبيعاً</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="checkbox" name="has_special_offer" class="form-check-input" id="hasSpecialOffer" value="1">
                    <label class="form-check-label" for="hasSpecialOffer">عرض خاص</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="checkbox" name="is_active" class="form-check-input" id="isActive" value="1" checked>
                    <label class="form-check-label" for="isActive">نشط</label>
                </div>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="bi bi-check-lg"></i> إضافة المنتج</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill">إلغاء</a>
        </div>
    </form>
</div>
@endsection