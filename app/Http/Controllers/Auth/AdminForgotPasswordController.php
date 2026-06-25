<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('admin.auth.forgot-password');
    }

    public function sendResetCode(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:admins,email']);

        $admin = Admin::where('email', $request->email)->first();
        $code = $admin->generateVerificationCode();

        try {
            $admin->notify(new ResetPasswordNotification($code));
        } catch (\Exception $e) {
            //
        }

        return back()->with([
            'success' => 'تم إرسال كود التحقق إلى بريدك الإلكتروني',
            'email' => $admin->email,
            'debug_code' => $code,
        ]);
    }

    public function showResetForm(Request $request)
    {
        return redirect()->route('admin.password.request')
            ->with('email', $request->email);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:admins,email',
            'verification_code' => 'required|string|size:4',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin->verifyCode($request->verification_code)) {
            return back()->withErrors(['verification_code' => 'كود التحقق غير صحيح'])->withInput();
        }

        $admin->update([
            'password' => Hash::make($request->password),
            'verification_code' => null,
        ]);

        return redirect()->route('admin.login')->with('success', 'تم تغيير كلمة المرور بنجاح');
    }

    public function showChangePasswordForm()
    {
        return view('admin.auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $admin = auth('admin')->user();

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'كلمة المرور الحالية غير صحيحة']);
        }

        $admin->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'تم تغيير كلمة المرور بنجاح');
    }
}
