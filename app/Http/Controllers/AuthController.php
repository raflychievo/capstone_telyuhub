<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AuthController extends Controller
{
    // ------------------------------
    // REGISTER & LOGIN & LOGOUT
    // ------------------------------
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255|unique:users,name',
            'phone_number' => 'required|string|unique:users,phone_number',
            'email'        => 'required|email|unique:users,email',
            'password'     => [
                'required',
                'confirmed',
                'min:8',
                'regex:/[!@#$%^&*(),.?":{}|<>]/'
            ],
        ], [
            'password.regex' => 'Password must contain at least one special character.',
            'password.min'   => 'Password must be at least 8 characters.',
        ]);

        $user = User::create([
            'name'         => $validated['name'],
            'phone_number' => $validated['phone_number'],
            'email'        => $validated['email'],
            'password'     => Hash::make($validated['password']),
        ]);

        Auth::login($user);

        return $user->is_admin
            ? redirect()->route('admin.dashboard')
            : redirect()->route('users.main');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            return $user->is_admin
                ? redirect()->route('admin.dashboard')
                : redirect()->route('users.main');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    // ------------------------------
    // FORGOT PASSWORD
    // ------------------------------
    public function showForgotPasswordForm()
    {
        return view('auth.forgotPassword.index');
    }

    public function sendResetCode(Request $request)
    {
        $validated = $request->validate([
            'email'        => 'required|email',
            'phone_number' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])
            ->where('phone_number', $validated['phone_number'])
            ->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'No user found with this email and phone number'
            ]);
        }

        $code = random_int(100000, 999999);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token'      => (string) $code,
                'created_at' => Carbon::now(),
            ]
        );

        return redirect()
            ->route('auth.verify-reset-code')
            ->with('email', $user->email)
            ->with('status', 'Security code sent successfully.');
    }

    // ------------------------------
    // VERIFY RESET CODE
    // ------------------------------
    public function showVerifyResetCodeForm(Request $request)
    {
        return view('auth.forgotPassword.verify-reset-code', [
            'email' => $request->session()->get('email'),
        ]);
    }

    public function verifyResetCode(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'code'  => 'required|digits:6',
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $validated['email'])->first();

        if (!$record || $record->token !== $validated['code']) {
            return back()->withErrors(['code' => 'Invalid or expired code']);
        }

        return redirect()->route('auth.reset-password')->with([
            'email' => $validated['email'],
        ]);
    }

    // ------------------------------
    // RESET PASSWORD
    // ------------------------------
    public function showResetPasswordForm(Request $request)
    {
        return view('auth.forgotPassword.reset-password', [
            'email' => $request->session()->get('email'),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return redirect()->route('auth.forgot-password')->withErrors(['email' => 'User not found']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        DB::table('password_reset_tokens')->where('email', $validated['email'])->delete();

        return redirect()->route('login')->with('status', 'Password has been reset successfully!');
    }
}
