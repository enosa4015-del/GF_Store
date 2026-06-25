<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetCode(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        $user = User::where('email', $request->email)->first();
        $code = $user->generateVerificationCode();

        try {
            $user->notify(new ResetPasswordNotification($code));
        } catch (\Exception $e) {
            // fallback: show code in session for testing
        }

        return back()->with([
            'success' => 'تم إرسال كود التحقق إلى بريدك الإلكتروني',
            'email' => $user->email,
            'debug_code' => $code,
        ]);
    }

    public function showResetForm(Request $request)
    {
        return view('auth.reset-password', ['email' => $request->email]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'verification_code' => 'required|string|size:4',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user->verifyCode($request->verification_code)) {
            return back()->withErrors(['verification_code' => 'كود التحقق غير صحيح'])->withInput();
        }

        $user->update([
            'password' => Hash::make($request->password),
            'verification_code' => null,
        ]);

        return redirect()->route('login')->with('success', 'تم تغيير كلمة المرور بنجاح. سجل دخولك الآن');
    }
}
