@extends('layouts.app')
@section('title', 'إتمام الطلب')
@section('content')

<section class="section-padding">
    <div class="container">
        <h2 class="fw-bold mb-4"><i class="bi bi-credit-card"></i> إتمام الطلب</h2>

        <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
            @csrf
            <div class="row">
                <div class="col-lg-8">
                    <div class="checkout-section p-4 rounded-4 shadow-sm bg-white mb-4">
                        <h5 class="fw-bold mb-4"><i class="bi bi-geo-alt"></i> عنوان التوصيل</h5>
                        
                        @if($addresses->count() > 0)
                            @foreach($addresses as $address)
                            <div class="address-option p-3 rounded-3 border mb-2 {{ $address->is_default ? 'border-primary' : '' }}">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="address_id" value="{{ $address->id }}" 
                                           id="address{{ $address->id }}" {{ $address->is_default ? 'checked' : '' }} required>
                                    <label class="form-check-label w-100" for="address{{ $address->id }}">
                                        <strong>{{ $address->label ?: 'العنوان الرئيسي' }}</strong><br>
                                        <small>{{ $address->city }}, {{ $address->district }}, {{ $address->street }} - {{ $address->phone }}</small>
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        @else
                            <p class="text-muted">ليس لديك عناوين. أضف عنواناً أولاً.</p>
                        @endif
                        
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill mt-2" data-bs-toggle="collapse" data-bs-target="#newAddress">
                            <i class="bi bi-plus-circle"></i> إضافة عنوان جديد
                        </button>
                        
                        <div class="collapse mt-3" id="newAddress">
                            <div class="row g-3">
                                <div class="col-md-6"><input type="text" name="new_city" class="form-control" placeholder="المدينة"></div>
                                <div class="col-md-6"><input type="text" name="new_district" class="form-control" placeholder="المنطقة"></div>
                                <div class="col-md-6"><input type="text" name="new_street" class="form-control" placeholder="الشارع"></div>
                                <div class="col-md-3"><input type="text" name="new_building" class="form-control" placeholder="المبنى"></div>
                                <div class="col-md-3"><input type="text" name="new_apartment" class="form-control" placeholder="الشقة"></div>
                                <div class="col-md-6"><input type="text" name="new_phone" class="form-control" placeholder="رقم الهاتف"></div>
                                <div class="col-md-12"><textarea name="new_notes" class="form-control" placeholder="ملاحظات"></textarea></div>
                            </div>
                        </div>
                    </div>

                    <div class="checkout-section p-4 rounded-4 shadow-sm bg-white mb-4">
                        <h5 class="fw-bold mb-4"><i class="bi bi-credit-card-2-front"></i> طريقة الدفع</h5>
                        <div class="row g-3" id="paymentMethods">
                            @foreach($paymentMethods as $key => $method)
                            <div class="col-md-4 col-6">
                                <div class="payment-option p-3 rounded-3 border text-center cursor-pointer" onclick="selectPayment(this, '{{ $key }}')">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" value="{{ $key }}" 
                                               id="payment{{ $key }}" {{ $loop->first ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="payment{{ $key }}">
                                            @switch($key)
                                                @case('cod') <i class="bi bi-cash display-6"></i> @break
                                                @case('visa') <i class="bi bi-credit-card display-6"></i> @break
                                                @case('wallet') <i class="bi bi-wallet2 display-6"></i> @break
                                                @case('instapay') <i class="bi bi-phone display-6"></i> @break
                                                @case('vodafone_cash') <i class="bi bi-phone display-6"></i> @break
                                                @case('fawry') <i class="bi bi-receipt display-6"></i> @break
                                            @endswitch
                                            <br><small>{{ $method }}</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="checkout-section p-4 rounded-4 shadow-sm bg-white">
                        <h5 class="fw-bold mb-4"><i class="bi bi-pencil-square"></i> ملاحظات الطلب</h5>
                        <textarea name="notes" class="form-control" rows="3" placeholder="أي ملاحظات إضافية..."></textarea>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="checkout-summary p-4 rounded-4 shadow-sm bg-white sticky-top" style="top: 100px;">
                        <h5 class="fw-bold mb-4">ملخص الطلب</h5>
                        @foreach($cart->items as $item)
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                            <span>{{ number_format($item->quantity * $item->unit_price, 2) }} ج.م</span>
                        </div>
                        @endforeach
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">المجموع الفرعي</span>
                            <span>{{ number_format($cart->total, 2) }} ج.م</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">الشحن</span>
                            <span class="text-success">مجاني</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="fw-bold fs-5">الإجمالي</span>
                            <span class="fw-bold fs-5 text-primary">{{ number_format($cart->total, 2) }} ج.م</span>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-lg rounded-pill" id="placeOrderBtn">
                            <i class="bi bi-check-circle"></i> تأكيد الطلب
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

@endsection

@push('styles')
<style>
.payment-option { cursor: pointer; transition: all 0.3s ease; }
.payment-option:hover { border-color: #667eea; background: #f8f9ff; }
.payment-option.selected { border-color: #667eea; background: #f0f0ff; }
.address-option { cursor: pointer; transition: all 0.3s ease; }
.address-option:hover { border-color: #667eea; }
</style>
@endpush

@push('scripts')
<script>
function selectPayment(el, value) {
    document.querySelectorAll('.payment-option').forEach(p => p.classList.remove('selected'));
    el.classList.add('selected');
    el.querySelector('input[type="radio"]').checked = true;
}

document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    document.getElementById('placeOrderBtn').disabled = true;
    document.getElementById('placeOrderBtn').innerHTML = '<span class="spinner-border spinner-border-sm"></span> جاري المعالجة...';
});
</script>
@endpush
