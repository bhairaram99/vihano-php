<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // Rate limiting: 5 attempts per 1 minute
        $ip = $request->ip();
        $throttleKey = 'admin-login:' . strtolower($credentials['email']) . '|' . $ip;

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            AuditLog::record('login_blocked', "Login blocked due to rate limiting for email {$credentials['email']}");
            throw ValidationException::withMessages([
                'email' => "Too many login attempts. Please try again in {$seconds} seconds.",
            ]);
        }

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            if (!$user->is_active) {
                Auth::logout();
                AuditLog::record('login_inactive', "Inactive user attempted login: {$user->email}", $user);
                return back()->withErrors(['email' => 'Your administrator account has been disabled. Please contact the super administrator.']);
            }

            // Regenerate session to prevent session fixation attacks
            $request->session()->regenerate();
            RateLimiter::clear($throttleKey);

            $user->update(['last_login_at' => now()]);
            AuditLog::record('login_success', "Administrator {$user->name} ({$user->role}) logged in successfully.", $user);

            return redirect()->intended(route('admin.dashboard'));
        }

        RateLimiter::hit($throttleKey, 60);
        AuditLog::record('login_failed', "Failed login attempt for email {$credentials['email']}");

        return back()->withInput($request->only('email', 'remember'))->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            AuditLog::record('logout', "Administrator {$user->name} logged out.", $user);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'You have been logged out safely.');
    }
}
