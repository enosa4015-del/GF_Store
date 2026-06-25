@extends('admin.layouts.admin')
@section('title', 'تفاصيل أمر التصنيع')
@section('page-title', 'أمر تصنيع #' . $production->id)
@section('content')

<div class="row g-4">
    {{-- Main Content --}}
    <div class="col-lg-8">
        {{-- Production Info --}}
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0"><i class="bi bi-gear"></i> معلومات التصنيع</h5>
                <div>
                    @switch($production->status)
                        @case('pending') <span class="badge bg-warning fs-6">بانتظار</span> @break
                        @case('approved') <span class="badge bg-info fs-6">معتمد</span> @break
                        @case('in_production') <span class="badge bg-primary fs-6">تحت التصنيع</span> @break
                        @case('ready') <span class="badge bg-success fs-6">جاهز</span> @break
                        @case('completed') <span class="badge bg-secondary fs-6">مكتمل</span> @break
                        @case('cancelled') <span class="badge bg-danger fs-6">ملغي</span> @break
                    @endswitch
                    @if($production->is_late)
                    <span class="badge bg-danger fs-6 me-1"><i class="bi bi-exclamation-triangle"></i> متأخر</span>
                    @endif
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-light">
                        <small class="text-muted d-block">المنتج</small>
                        <strong>{{ $production->product->name ?? '—' }}</strong>
                        @if($production->product?->main_image)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $production->product->main_image) }}" style="height: 60px;" class="rounded-2">
                        </div>
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-light">
                        <small class="text-muted d-block">الكمية المطلوبة</small>
                        <strong class="fs-5">{{ $production->quantity }}</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-light">
                        <small class="text-muted d-block">المدة المتوقعة</small>
                        <strong>{{ $production->estimated_minutes ? $production->estimated_minutes . ' دقيقة' : 'غير محدد' }}</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-light">
                        <small class="text-muted d-block">تاريخ البدء</small>
                        <strong>{{ $production->started_at ? $production->started_at->format('Y-m-d h:i A') : '—' }}</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-light">
                        <small class="text-muted d-block">تاريخ الانتهاء</small>
                        <strong>{{ $production->completed_at ? $production->completed_at->format('Y-m-d h:i A') : '—' }}</strong>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 rounded-3 bg-light">
                        <small class="text-muted d-block">الطلب الأصلي</small>
                        <a href="{{ route('admin.factory.orders.show', $production->order_id) }}" class="fw-bold text-decoration-none">
                            {{ $production->order->order_number ?? '—' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Notes --}}
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white mb-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-chat"></i> الملاحظات</h5>
            <form action="{{ route('admin.factory.production.notes', $production->id) }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">ملاحظات التصنيع (داخلية)</label>
                        <textarea name="production_notes" class="form-control" rows="3">{{ $production->production_notes }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">ملاحظات للإدارة</label>
                        <textarea name="admin_notes" class="form-control" rows="3">{{ $production->admin_notes }}</textarea>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">المدة المتوقعة (دقائق)</label>
                        <input type="number" name="estimated_minutes" class="form-control" value="{{ $production->estimated_minutes }}" min="1">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary rounded-pill"><i class="bi bi-save"></i> حفظ التعديلات</button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Attachments --}}
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white mb-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-images"></i> صور ما بعد التصنيع</h5>
            @if($production->attachments && count($production->attachments) > 0)
            <div class="row g-3 mb-4">
                @foreach($production->attachments as $index => $attachment)
                <div class="col-md-4">
                    <div class="position-relative">
                        <img src="{{ asset('storage/' . $attachment) }}" class="w-100 rounded-3" style="height: 150px; object-fit: cover;">
                        <form action="{{ route('admin.factory.production.attachments.delete', [$production->id, $index]) }}" method="POST" class="position-absolute top-0 end-0 m-1">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger rounded-circle" onclick="return confirm('حذف الصورة؟')"><i class="bi bi-x"></i></button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
            <form action="{{ route('admin.factory.production.attachments', $production->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-8">
                        <input type="file" name="attachments[]" class="form-control" multiple accept="image/*">
                        <small class="text-muted">الصيغ المسموحة: jpeg, png, jpg, gif, webp (حد أقصى 5MB لكل صورة)</small>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary rounded-pill w-100"><i class="bi bi-upload"></i> رفع الصور</button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Status Logs --}}
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white">
            <h5 class="fw-bold mb-4"><i class="bi bi-clock-history"></i> سجل تغيير الحالة</h5>
            @forelse($production->statusLogs->sortByDesc('created_at') as $log)
            <div class="d-flex gap-3 mb-3 p-3 rounded-3 bg-light">
                <div>
                    <span class="badge bg-primary rounded-circle p-2"><i class="bi bi-arrow-right text-white"></i></span>
                </div>
                <div>
                    <strong>{{ $log->from_status ?? '—' }}</strong> <i class="bi bi-arrow-left"></i> <strong>{{ $log->to_status }}</strong>
                    <small class="d-block text-muted">{{ $log->created_at->format('Y-m-d h:i A') }}</small>
                    @if($log->notes)<p class="mb-0 small">{{ $log->notes }}</p>@endif
                    <small class="text-muted">بواسطة: {{ $log->changedBy->name ?? 'النظام' }}</small>
                </div>
            </div>
            @empty
            <p class="text-muted">لا يوجد سجل تغييرات</p>
            @endforelse
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="col-lg-4">
        {{-- Update Status --}}
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white mb-4">
            <h5 class="fw-bold mb-4">تحديث حالة التصنيع</h5>
            <form action="{{ route('admin.factory.production.status', $production->id) }}" method="POST">
                @csrf
                <select name="status" class="form-select mb-3">
                    <option value="pending" {{ $production->status == 'pending' ? 'selected' : '' }}>بانتظار</option>
                    <option value="approved" {{ $production->status == 'approved' ? 'selected' : '' }}>معتمد</option>
                    <option value="in_production" {{ $production->status == 'in_production' ? 'selected' : '' }}>تحت التصنيع</option>
                    <option value="ready" {{ $production->status == 'ready' ? 'selected' : '' }}>جاهز</option>
                    <option value="completed" {{ $production->status == 'completed' ? 'selected' : '' }}>مكتمل</option>
                    <option value="cancelled" {{ $production->status == 'cancelled' ? 'selected' : '' }}>ملغي</option>
                </select>
                <textarea name="notes" class="form-control mb-3" rows="2" placeholder="ملاحظات على التغيير (اختياري)"></textarea>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill"><i class="bi bi-check-lg"></i> تحديث الحالة</button>
                    @if(!in_array($production->status, ['completed', 'cancelled']))
                    <button type="button" class="btn btn-outline-danger rounded-pill" onclick="confirmCancel({{ $production->id }})">
                        <i class="bi bi-x-circle"></i> إلغاء التصنيع
                    </button>
                    @endif
                </div>
            </form>
        </div>

        {{-- Order Info --}}
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white mb-4">
            <h5 class="fw-bold mb-4">معلومات الطلب</h5>
            <p class="mb-1"><strong>رقم الطلب:</strong> {{ $production->order->order_number ?? '—' }}</p>
            <p class="mb-1"><strong>العميل:</strong> {{ $production->order->user->name ?? '—' }}</p>
            <p class="mb-1"><strong>تاريخ الطلب:</strong> {{ $production->order->created_at ? $production->order->created_at->format('Y-m-d') : '—' }}</p>
            <p class="mb-0"><strong>حالة الطلب:</strong> {{ $production->order->status }}</p>
        </div>

        {{-- Quick Stats --}}
        <div class="admin-card p-4 rounded-4 shadow-sm bg-white">
            <h5 class="fw-bold mb-4">إحصائيات سريعة</h5>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">مضى على التصنيع</span>
                <strong>{{ $production->started_at ? $production->started_at->diffForHumans(now(), true) : '—' }}</strong>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">الوقت المستغرق</span>
                <strong>
                    @if($production->started_at && $production->completed_at)
                        {{ $production->started_at->diffInMinutes($production->completed_at) }} دقيقة
                    @elseif($production->started_at)
                        {{ $production->started_at->diffInMinutes(now()) }} دقيقة
                    @else
                        —
                    @endif
                </strong>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted">بواسطة</span>
                <strong>{{ $production->creator->name ?? '—' }}</strong>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function confirmCancel(id) {
    Swal.fire({
        title: 'إلغاء التصنيع؟',
        text: 'هل أنت متأكد من إلغاء أمر التصنيع هذا؟',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'نعم، إلغاء',
        cancelButtonText: 'رجوع',
        confirmButtonColor: '#dc3545',
    }).then(result => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route("admin.factory.production.status", $production->id) }}';
            form.innerHTML = `
                @csrf
                <input type="hidden" name="status" value="cancelled">
                <input type="hidden" name="notes" value="إلغاء يدوي">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
@endpush
@endsection
