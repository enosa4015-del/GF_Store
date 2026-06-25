@extends('layouts.app')
@section('title', 'عناويني')
@section('content')

<section class="section-padding bg-light min-vh-100">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 mb-4">@include('user.partials.sidebar')</div>
            <div class="col-lg-9">
                <div class="dashboard-section p-4 rounded-4 shadow-sm bg-white mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0"><i class="bi bi-geo-alt"></i> عناويني</h5>
                        <button class="btn btn-primary rounded-pill btn-sm" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                            <i class="bi bi-plus-circle"></i> إضافة عنوان
                        </button>
                    </div>
                    
                    @forelse($addresses as $address)
                    <div class="address-card p-3 rounded-3 border mb-2 {{ $address->is_default ? 'border-primary bg-light' : '' }}">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="fw-bold mb-1">{{ $address->label ?: 'العنوان الرئيسي' }} 
                                    @if($address->is_default) <span class="badge bg-primary ms-2">الافتراضي</span> @endif
                                </h6>
                                <small class="text-muted d-block">{{ $address->city }}, {{ $address->district }}</small>
                                <small class="text-muted d-block">{{ $address->street }}{{ $address->building ? ', ' . $address->building : '' }}{{ $address->apartment ? ' - شقة ' . $address->apartment : '' }}</small>
                                <small class="text-muted">{{ $address->phone }}</small>
                                @if($address->notes) <p class="text-muted small mt-1 mb-0">{{ $address->notes }}</p> @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4">
                        <p class="text-muted">لا توجد عناوين</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Add Address Modal -->
<div class="modal fade" id="addAddressModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">إضافة عنوان جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('user.addresses') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">المدينة</label>
                        <input type="text" name="city" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">المنطقة</label>
                        <input type="text" name="district" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الشارع</label>
                        <input type="text" name="street" class="form-control" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label">المبنى</label>
                            <input type="text" name="building" class="form-control">
                        </div>
                        <div class="col-6">
                            <label class="form-label">الشقة</label>
                            <input type="text" name="apartment" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">رقم الهاتف</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ملاحظات</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="is_default" class="form-check-input" id="isDefault">
                        <label class="form-check-label" for="isDefault">تعيين كعنوان افتراضي</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">حفظ العنوان</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
