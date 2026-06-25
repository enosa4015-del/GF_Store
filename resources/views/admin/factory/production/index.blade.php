@extends('admin.layouts.admin')
@section('title', 'إدارة التصنيع')
@section('page-title', 'إدارة التصنيع')
@section('content')

{{-- Status Tabs --}}
<div class="row g-2 mb-4">
    <div class="col">
        <div class="admin-stat-card p-3 rounded-4 shadow-sm bg-white text-center {{ !request('status') ? 'border-primary border-2' : '' }}">
            <a href="{{ route('admin.factory.production.index') }}" class="text-decoration-none">
                <h5 class="fw-bold mb-1 text-dark">{{ $statusCounts['all'] }}</h5>
                <small class="text-muted">الكل</small>
            </a>
        </div>
    </div>
    <div class="col">
        <div class="admin-stat-card p-3 rounded-4 shadow-sm bg-white text-center {{ request('status') == 'pending' ? 'border-warning border-2' : '' }}">
            <a href="{{ route('admin.factory.production.index', ['status' => 'pending']) }}" class="text-decoration-none">
                <h5 class="fw-bold mb-1 text-warning">{{ $statusCounts['pending'] }}</h5>
                <small class="text-muted">بانتظار</small>
            </a>
        </div>
    </div>
    <div class="col">
        <div class="admin-stat-card p-3 rounded-4 shadow-sm bg-white text-center {{ request('status') == 'in_production' ? 'border-primary border-2' : '' }}">
            <a href="{{ route('admin.factory.production.index', ['status' => 'in_production']) }}" class="text-decoration-none">
                <h5 class="fw-bold mb-1 text-primary">{{ $statusCounts['in_production'] }}</h5>
                <small class="text-muted">تحت التصنيع</small>
            </a>
        </div>
    </div>
    <div class="col">
        <div class="admin-stat-card p-3 rounded-4 shadow-sm bg-white text-center {{ request('status') == 'ready' ? 'border-success border-2' : '' }}">
            <a href="{{ route('admin.factory.production.index', ['status' => 'ready']) }}" class="text-decoration-none">
                <h5 class="fw-bold mb-1 text-success">{{ $statusCounts['ready'] }}</h5>
                <small class="text-muted">جاهزة</small>
            </a>
        </div>
    </div>
    <div class="col">
        <div class="admin-stat-card p-3 rounded-4 shadow-sm bg-white text-center {{ request('status') == 'completed' ? 'border-secondary border-2' : '' }}">
            <a href="{{ route('admin.factory.production.index', ['status' => 'completed']) }}" class="text-decoration-none">
                <h5 class="fw-bold mb-1 text-secondary">{{ $statusCounts['completed'] }}</h5>
                <small class="text-muted">مكتملة</small>
            </a>
        </div>
    </div>
    <div class="col">
        <div class="admin-stat-card p-3 rounded-4 shadow-sm bg-white text-center">
            <a href="{{ route('admin.factory.production.index', ['status' => 'late']) }}" class="text-decoration-none">
                <h5 class="fw-bold mb-1 text-danger">{{ $statusCounts['late'] }}</h5>
                <small class="text-muted">متأخرة</small>
            </a>
        </div>
    </div>
</div>

{{-- Filters --}}
<div class="admin-card p-4 rounded-4 shadow-sm bg-white mb-4">
    <form method="GET" class="row g-3">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="بحث باسم المنتج أو رقم الطلب" value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">كل الحالات</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>بانتظار</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>معتمد</option>
                <option value="in_production" {{ request('status') == 'in_production' ? 'selected' : '' }}>تحت التصنيع</option>
                <option value="ready" {{ request('status') == 'ready' ? 'selected' : '' }}>جاهز</option>
                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>تم الشحن</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>مكتمل</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>ملغي</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> بحث</button>
        </div>
        <div class="col-md-2">
            <a href="{{ route('admin.factory.production.index') }}" class="btn btn-outline-secondary w-100">إعادة ضبط</a>
        </div>
    </form>
</div>

{{-- Production Orders Table --}}
<div class="admin-card p-4 rounded-4 shadow-sm bg-white">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th><input type="checkbox" id="selectAll"></th>
                    <th>المنتج</th>
                    <th>الكمية</th>
                    <th>رقم الطلب</th>
                    <th>المدة المتوقعة</th>
                    <th>الحالة</th>
                    <th>متأخر</th>
                    <th>التاريخ</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productions as $prod)
                <tr class="{{ $prod->is_late ? 'table-danger' : '' }}">
                    <td><input type="checkbox" class="select-item" value="{{ $prod->id }}"></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $prod->product?->main_image ? asset('storage/' . $prod->product->main_image) : asset('storage/products/cake1.jpg') }}" style="width: 40px; height: 40px; object-fit: cover;" class="rounded-3">
                            <span class="fw-bold">{{ $prod->product->name ?? '—' }}</span>
                        </div>
                    </td>
                    <td>{{ $prod->quantity }}</td>
                    <td><a href="{{ route('admin.factory.orders.show', $prod->order_id) }}" class="text-decoration-none">{{ $prod->order->order_number ?? '—' }}</a></td>
                    <td>{{ $prod->estimated_minutes ? $prod->estimated_minutes . ' د' : '—' }}</td>
                    <td>
                        @switch($prod->status)
                            @case('pending') <span class="badge bg-warning">بانتظار</span> @break
                            @case('approved') <span class="badge bg-info">معتمد</span> @break
                            @case('in_production') <span class="badge bg-primary">تحت التصنيع</span> @break
                            @case('ready') <span class="badge bg-success">جاهز</span> @break
                            @case('completed') <span class="badge bg-secondary">مكتمل</span> @break
                            @case('cancelled') <span class="badge bg-danger">ملغي</span> @break
                        @endswitch
                    </td>
                    <td>
                        @if($prod->is_late && !in_array($prod->status, ['completed', 'cancelled']))
                            <span class="badge bg-danger"><i class="bi bi-exclamation-triangle"></i></span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td><small>{{ $prod->created_at->format('Y-m-d') }}</small></td>
                    <td>
                        <a href="{{ route('admin.factory.production.show', $prod->id) }}" class="btn btn-sm btn-primary rounded-pill">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-4">لا توجد أوامر تصنيع</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Bulk Actions --}}
    <div class="row mt-3 align-items-center" id="bulkActions" style="display: none;">
        <div class="col-md-4">
            <span class="fw-bold" id="selectedCount">0</span> محدد
        </div>
        <div class="col-md-6">
            <form method="POST" action="{{ route('admin.factory.production.bulk-status') }}" class="d-flex gap-2">
                @csrf
                <input type="hidden" name="ids" id="bulkIds">
                <select name="status" class="form-select" required>
                    <option value="">تحديث حالة إلى</option>
                    <option value="approved">معتمد</option>
                    <option value="in_production">تحت التصنيع</option>
                    <option value="ready">جاهز</option>
                    <option value="completed">مكتمل</option>
                </select>
                <button type="submit" class="btn btn-primary rounded-pill">تطبيق</button>
            </form>
        </div>
    </div>

    {{ $productions->links() }}
</div>

@push('scripts')
<script>
document.getElementById('selectAll')?.addEventListener('change', function() {
    document.querySelectorAll('.select-item').forEach(cb => cb.checked = this.checked);
    toggleBulkActions();
});

document.querySelectorAll('.select-item').forEach(cb => {
    cb.addEventListener('change', toggleBulkActions);
});

function toggleBulkActions() {
    const checked = document.querySelectorAll('.select-item:checked');
    const container = document.getElementById('bulkActions');
    const ids = [];
    checked.forEach(cb => ids.push(cb.value));
    if (ids.length > 0) {
        container.style.display = 'flex';
        document.getElementById('selectedCount').textContent = ids.length;
        document.getElementById('bulkIds').value = JSON.stringify(ids);
    } else {
        container.style.display = 'none';
    }
}
</script>
@endpush
@endsection
