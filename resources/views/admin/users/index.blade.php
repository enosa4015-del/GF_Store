@extends('admin.layouts.admin')
@section('title', 'المستخدمين')
@section('page-title', 'المستخدمين')
@section('content')
<div class="admin-card p-4 rounded-4 shadow-sm bg-white">
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-6">
            <input type="text" name="search" class="form-control" placeholder="بحث باسم المستخدم أو البريد" value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">بحث</button>
        </div>
        <div class="col-md-2">
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary w-100">إعادة ضبط</a>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr><th>#</th><th>الاسم</th><th>البريد</th><th>الهاتف</th><th>الطلبات</th><th>التسجيل</th><th>الحالة</th><th>الإجراءات</th></tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td><span class="fw-bold">{{ $user->name }}</span></td>
                    <td><small>{{ $user->email }}</small></td>
                    <td><small>{{ $user->phone ?? '—' }}</small></td>
                    <td><span class="badge bg-info">{{ $user->orders_count }}</span></td>
                    <td><small>{{ $user->created_at->format('Y-m-d') }}</small></td>
                    <td>
                        @if($user->is_active)
                            <span class="badge bg-success">نشط</span>
                        @else
                            <span class="badge bg-danger">محظور</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-sm btn-primary rounded-pill"><i class="bi bi-eye"></i></a>
                            <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-{{ $user->is_active ? 'warning' : 'success' }} rounded-pill">
                                    <i class="bi bi-{{ $user->is_active ? 'lock' : 'unlock' }}"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted">لا توجد نتائج</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
</div>
@endsection