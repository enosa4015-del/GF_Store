<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminManagementController extends Controller
{
    public function index()
    {
        $admins = Admin::with('branch')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.admins.index', compact('admins'));
    }

    public function create()
    {
        $branches = Branch::where('is_active', true)->get();
        $roles = [
            'super_admin' => 'Super Admin',
            'branch_manager' => 'مدير فرع',
            'factory_manager' => 'مدير مصنع',
            'delivery_employee' => 'موظف توصيل',
            'employee' => 'موظف',
        ];
        return view('admin.admins.create', compact('branches', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:super_admin,branch_manager,factory_manager,delivery_employee,employee',
            'branch_id' => 'nullable|exists:branches,id',
            'is_active' => 'boolean',
        ]);

        Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'branch_id' => $request->branch_id,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.admins.index')->with('success', 'تم إضافة الأدمن بنجاح');
    }

    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        $branches = Branch::where('is_active', true)->get();
        $roles = [
            'super_admin' => 'Super Admin',
            'branch_manager' => 'مدير فرع',
            'factory_manager' => 'مدير مصنع',
            'delivery_employee' => 'موظف توصيل',
            'employee' => 'موظف',
        ];
        return view('admin.admins.edit', compact('admin', 'branches', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $id,
            'role' => 'required|in:super_admin,branch_manager,factory_manager,delivery_employee,employee',
            'branch_id' => 'nullable|exists:branches,id',
            'is_active' => 'boolean',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'branch_id' => $request->branch_id,
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $admin->update($data);

        return redirect()->route('admin.admins.index')->with('success', 'تم تحديث بيانات الأدمن');
    }

    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);

        if ($admin->isSuperAdmin() && Admin::where('role', 'super_admin')->count() <= 1) {
            return back()->with('error', 'لا يمكن حذف آخر Super Admin');
        }

        if ($admin->id === auth('admin')->id()) {
            return back()->with('error', 'لا يمكنك حذف نفسك');
        }

        $admin->delete();
        return redirect()->route('admin.admins.index')->with('success', 'تم حذف الأدمن');
    }

    public function toggleStatus($id)
    {
        $admin = Admin::findOrFail($id);

        if ($admin->id === auth('admin')->id()) {
            return back()->with('error', 'لا يمكنك تعطيل حسابك');
        }

        $admin->update(['is_active' => !$admin->is_active]);
        return back()->with('success', 'تم تغيير حالة الأدمن');
    }
}
