@extends('admin.layouts.admin')
@section('title', 'تعديل منتج')
@section('page-title', 'تعديل: ' . $product->name)
@section('content')
<div class="admin-card p-4 rounded-4 shadow-sm bg-white">
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-4">
            <div class="col-md-6">
                <label class="form-label">اسم المنتج</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">التصنيف</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">الوصف</label>
                <textarea name="description" class="form-control" rows="4" required>{{ old('description', $product->description) }}</textarea>
            </div>
            <div class="col-md-4">
                <label class="form-label">السعر</label>
                <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $product->price) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">سعر التخفيض</label>
                <input type="number" step="0.01" name="sale_price" class="form-control" value="{{ old('sale_price', $product->sale_price) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">المخزون</label>
                <input type="number" name="stock_quantity" class="form-control" value="{{ old('stock_quantity', $product->stock_quantity) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">الصورة الرئيسية</label>
                @if($product->main_image)
                <div class="mb-2"><img src="{{ asset('storage/' . $product->main_image) }}" width="100" class="rounded-3"></div>
                @endif
                <input type="file" name="main_image" class="form-control" accept="image/*">
            </div>
            <div class="col-md-6">
                <label class="form-label">صور إضافية</label>
                <input type="file" name="additional_images[]" class="form-control" accept="image/*" multiple>
                @if($product->images->count() > 0)
                <div class="d-flex gap-2 mt-2">
                    @foreach($product->images as $img)
                    <div class="position-relative">
                        <img src="{{ asset('storage/' . $img->image_path) }}" width="60" height="60" class="rounded-3" style="object-fit: cover;">
                        <a href="{{ route('admin.products.image.delete', $img->id) }}" class="position-absolute top-0 start-0 text-danger" onclick="return confirm('حذف؟')"><i class="bi bi-x-circle"></i></a>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
            <div class="col-12">
                <div class="form-check form-check-inline">
                    <input type="checkbox" name="is_best_seller" class="form-check-input" id="isBestSeller" value="1" {{ $product->is_best_seller ? 'checked' : '' }}>
                    <label class="form-check-label" for="isBestSeller">الأكثر مبيعاً</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="checkbox" name="has_special_offer" class="form-check-input" id="hasSpecialOffer" value="1" {{ $product->has_special_offer ? 'checked' : '' }}>
                    <label class="form-check-label" for="hasSpecialOffer">عرض خاص</label>
                </div>
                <div class="form-check form-check-inline">
                    <input type="checkbox" name="is_active" class="form-check-input" id="isActive" value="1" {{ $product->is_active ? 'checked' : '' }}>
                    <label class="form-check-label" for="isActive">نشط</label>
                </div>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="bi bi-check-lg"></i> حفظ التغييرات</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill">إلغاء</a>
        </div>
    </form>
</div>
@endsection