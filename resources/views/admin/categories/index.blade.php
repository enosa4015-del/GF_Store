@extends('admin.layouts.admin')
@section('title', 'التصنيفات')
@section('page-title', 'التصنيفات')
@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white">
            <h5 class="fw-bold mb-4"><i class="bi bi-plus-circle"></i> إضافة تصنيف</h5>
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">اسم التصنيف</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">الوصف</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">الصورة</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="is_active" class="form-check-input" id="catActive" value="1" checked>
                    <label class="form-check-label" for="catActive">نشط</label>
                </div>
                <button type="submit" class="btn btn-primary rounded-pill w-100">إضافة</button>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white">
            <h5 class="fw-bold mb-4"><i class="bi bi-tags"></i> التصنيفات</h5>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr><th>#</th><th>الاسم</th><th>المنتجات</th><th>الحالة</th><th>الإجراءات</th></tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $cat)
                        <tr>
                            <td>{{ $cat->id }}</td>
                            <td><span class="fw-bold">{{ $cat->name }}</span></td>
                            <td><span class="badge bg-info">{{ $cat->products_count }}</span></td>
                            <td>@if($cat->is_active) <span class="badge bg-success">نشط</span> @else <span class="badge bg-danger">غير نشط</span> @endif</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#editCat{{ $cat->id }}"><i class="bi bi-pencil"></i></button>
                                    <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد؟')">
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
            {{ $categories->links() }}
        </div>
    </div>
</div>

@foreach($categories as $cat)
<div class="modal fade" id="editCat{{ $cat->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">تعديل: {{ $cat->name }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <form action="{{ route('admin.categories.update', $cat->id) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">اسم التصنيف</label>
                        <input type="text" name="name" class="form-control" value="{{ $cat->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الوصف</label>
                        <textarea name="description" class="form-control" rows="2">{{ $cat->description }}</textarea>
                    </div>
                    @if($cat->image)
                    <div class="mb-2"><img src="{{ asset('storage/' . $cat->image) }}" width="80" class="rounded-3"></div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label">تغيير الصورة</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="is_active" class="form-check-input" id="editCatActive{{ $cat->id }}" value="1" {{ $cat->is_active ? 'checked' : '' }}>
                        <label class="form-check-label" for="editCatActive{{ $cat->id }}">نشط</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection