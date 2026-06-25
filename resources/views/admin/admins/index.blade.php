@extends('admin.layouts.admin')
@section('title', 'إدارة الأدمن')
@section('page-title', 'إدارة الأدمن')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0"><i class="bi bi-shield"></i> جميع الأدمن</h5>
    <a href="{{ route('admin.admins.create') }}" class="btn btn-primary rounded-pill"><i class="bi bi-plus-lg"></i> إضافة أدمن</a>
</div>

<div class="admin-card p-4 rounded-4 shadow-sm bg-white">
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr><th>الاسم</th><th>البريد</th><th>الدور</th><th>الفرع</th><th>الحالة</th><th>تاريخ الإنشاء</th><th>الإجراءات</th></tr>
            </thead>
            <tbody>
                @forelse($admins as $admin)
                <tr>
                    <td class="fw-bold">{{ $admin->name }}</td>
                    <td>{{ $admin->email }}</td>
                    <td>
                        @switch($admin->role)
                            @case('super_admin') <span class="badge bg-danger">Super Admin</span> @break
                            @case('branch_manager') <span class="badge bg-info">مدير فرع</span> @break
                            @case('factory_manager') <span class="badge bg-warning">مدير مصنع</span> @break
                            @case('delivery_employee') <span class="badge bg-secondary">موظف توصيل</span> @break
                            @default <span class="badge bg-light text-dark">موظف</span>
                        @endswitch
                    </td>
                    <td>{{ $admin->branch->name ?? '—' }}</td>
                    <td>
                        @if($admin->is_active)
                            <span class="badge bg-success">نشط</span>
                        @else
                            <span class="badge bg-danger">موقوف</span>
                        @endif
                    </td>
                    <td><small>{{ $admin->created_at->format('Y-m-d') }}</small></td>
                    <td>
                        <a href="{{ route('admin.admins.edit', $admin->id) }}" class="btn btn-sm btn-primary rounded-pill"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.admins.toggle-status', $admin->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-{{ $admin->is_active ? 'warning' : 'success' }} rounded-pill">
                                <i class="bi bi-{{ $admin->is_active ? 'pause' : 'play' }}"></i>
                            </button>
                        </form>
                        @if($admin->id !== auth('admin')->id())
                        <form action="{{ route('admin.admins.destroy', $admin->id) }}" method="POST" class="d-inline" onsubmit="return confirm('حذف هذا الأدمن؟')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger rounded-pill"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">لا يوجد أدمن</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $admins->links() }}
</div>
@endsection
