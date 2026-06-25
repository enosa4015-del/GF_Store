@extends('admin.layouts.admin')
@section('title', 'المنتجات')
@section('page-title', 'المنتجات')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary rounded-pill"><i class="bi bi-plus-circle"></i> إضافة منتج</a>
</div>
<div class="admin-card p-4 rounded-4 shadow-sm bg-white">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr><th>الصورة</th><th>الاسم</th><th>التصنيف</th><th>السعر</th><th>المخزون</th><th>الحالة</th><th>الإجراءات</th></tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td><img src="{{ $product->main_image ? asset('storage/' . $product->main_image) : asset('storage/products/cake1.jpg') }}" class="rounded-3" width="50" height="50" style="object-fit: cover;"></td>
                    <td><span class="fw-bold">{{ $product->name }}</span></td>
                    <td><span class="badge bg-info">{{ $product->category->name }}</span></td>
                    <td>
                        @if($product->sale_price)
                            <small class="text-muted text-decoration-line-through">{{ number_format($product->price, 2) }}</small><br>
                            <strong class="text-danger">{{ number_format($product->sale_price, 2) }} ج.م</strong>
                        @else
                            <strong>{{ number_format($product->price, 2) }} ج.م</strong>
                        @endif
                    </td>
                    <td><span class="badge bg-{{ $product->stock_quantity > 0 ? 'success' : 'danger' }}">{{ $product->stock_quantity }}</span></td>
                    <td>
                        @if($product->is_active) <span class="badge bg-success">نشط</span> @else <span class="badge bg-danger">غير نشط</span> @endif
                        @if($product->is_best_seller) <span class="badge bg-warning">الأكثر مبيعاً</span> @endif
                        @if($product->has_special_offer) <span class="badge bg-danger">عرض خاص</span> @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-primary rounded-pill"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد؟')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger rounded-pill"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $products->links() }}
</div>
@endsection