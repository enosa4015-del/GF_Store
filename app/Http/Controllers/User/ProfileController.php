<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user()->load(['orders' => function ($q) {
            $q->latest()->take(5);
        }]);
        return view('user.dashboard', compact('user'));
    }

    public function edit()
    {
        return view('user.profile');
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = auth()->user();
        $data = $request->only(['name', 'phone']);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($data);
        return back()->with('success', 'تم تحديث البيانات بنجاح');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'تم تغيير كلمة المرور بنجاح');
    }

    public function addresses()
    {
        $addresses = auth()->user()->addresses;
        return view('user.addresses', compact('addresses'));
    }

    public function storeAddress(Request $request)
    {
        $request->validate([
            'city' => 'required|string|max:255',
            'district' => 'nullable|string|max:255',
            'street' => 'required|string|max:255',
            'building' => 'nullable|string|max:255',
            'apartment' => 'nullable|string|max:255',
            'phone' => 'required|string|max:20',
            'notes' => 'nullable|string|max:500',
            'is_default' => 'boolean',
        ]);

        $data = $request->all();
        $data['user_id'] = auth()->id();

        if ($request->boolean('is_default')) {
            auth()->user()->addresses()->update(['is_default' => false]);
        }

        auth()->user()->addresses()->create($data);
        return back()->with('success', 'تم إضافة العنوان بنجاح');
    }
}
