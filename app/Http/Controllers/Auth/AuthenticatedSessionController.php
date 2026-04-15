<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    /**
     * Show the login form.
     * GET /login
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle login form submission.
     * POST /login
     */
    public function store(Request $request)
    {
        // 1. Validate inputs
        $request->validate([
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        // 2. Attempt login
        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if (!Auth::attempt($credentials, $remember)) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'), // "These credentials do not match our records."
            ]);
        }

        // 3. Regenerate session to prevent fixation attacks
        $request->session()->regenerate();

        // 4. Redirect to intended page or dashboard
        return redirect()->intended(route('home'))
                         ->with('success', 'Welcome back, ' . Auth::user()->name . '!');
    }

    /**
     * Handle logout.
     * POST /logout
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        // Invalidate session and regenerate CSRF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
                         ->with('status', 'You have been logged out successfully.');
    }
}