<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Show login form
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login with security checks
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $email = $credentials['email'];

        // Check if account is locked due to too many failed attempts
        if ($this->isAccountLocked($email)) {
            \App\Models\SecurityLog::logEvent(
                'Login Attempt on Locked Account',
                "Login attempt for locked account {$email}",
                'warning',
                'authentication',
                true
            );

            return back()->withErrors([
                'email' => 'Account is temporarily locked due to too many failed login attempts. Try again in 15 minutes.',
            ]);
        }

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Check if user is active
            if (!$user->isActive()) {
                Auth::logout();
                \App\Models\SecurityLog::logEvent(
                    'Login Attempt - Inactive Account',
                    "Login attempt for inactive account {$email}",
                    'warning',
                    'authentication',
                    true
                );
                return back()->withErrors(['email' => 'User account is not active.']);
            }

            // Clear login attempts on successful login
            $this->clearLoginAttempts($email);

            // Set session timeout (30 minutes of inactivity)
            session(['session_timeout' => now()->addMinutes(30)]);

            // Log successful login with IP and User-Agent
            \App\Models\SecurityLog::logEvent(
                'Login Success',
                "User {$user->email} logged in from IP {$request->ip()}",
                'info',
                'authentication'
            );

            // Regenerate session ID to prevent session fixation
            $request->session()->regenerate();

            return redirect()->intended(route(strtolower($user->role) . '-dashboard'));
        }

        // Record failed login attempt
        $this->recordFailedLoginAttempt($email);

        // Log failed login attempt
        \App\Models\SecurityLog::logEvent(
            'Failed Login Attempt',
            "Failed login attempt for {$email} from IP {$request->ip()}",
            'warning',
            'authentication',
            true
        );

        return back()->withErrors([
            'email' => 'Email or password is incorrect.',
        ])->onlyInput('email');
    }

    /**
     * Record failed login attempt (rate limiting)
     */
    private function recordFailedLoginAttempt(string $email): void
    {
        $key = "login_attempts_{$email}";
        $attempts = cache()->get($key, 0);
        cache()->put($key, $attempts + 1, 900); // 15 minutes
    }

    /**
     * Check if account is locked
     */
    private function isAccountLocked(string $email): bool
    {
        $key = "login_attempts_{$email}";
        $attempts = cache()->get($key, 0);
        return $attempts >= 5; // Lock after 5 failed attempts
    }

    /**
     * Clear login attempts
     */
    private function clearLoginAttempts(string $email): void
    {
        $key = "login_attempts_{$email}";
        cache()->forget($key);
    }

    /**
     * Show register form
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle registration (admin authorization required)
     */
    public function register(Request $request)
    {
        // Check if user is admin
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            \App\Models\SecurityLog::logEvent(
                'Unauthorized Registration Attempt',
                "Unauthorized user tried to register new user",
                'critical',
                'user_management',
                true
            );
            return redirect()->route('login')->withErrors('Unauthorized.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]+$/',
            'role' => 'required|in:admin,kasir',
        ], [
            'password.regex' => 'Password must contain uppercase, lowercase, number, and special character.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Log user creation
        \App\Models\SecurityLog::logEvent(
            'User Created',
            "New user {$user->email} created with role {$user->role} by " . auth()->user()->email,
            'info',
            'user_management'
        );

        return redirect()->route('login')->with('success', 'User created successfully.');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        // Log logout
        \App\Models\SecurityLog::logEvent(
            'Logout',
            "User " . Auth::user()->email . " logged out",
            'info',
            'authentication'
        );

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
