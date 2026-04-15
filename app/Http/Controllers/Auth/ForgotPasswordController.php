<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    /**
     * Show forgot password form.
     * GET /forgot-password
     */
    public function create()
    {
        return view('auth.forgot-password');
    }

    /**
     * Send password reset link.
     * POST /forgot-password
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string', 'email', 'exists:users,email'],
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Reset link sent! Please check your email.');
        }

        return back()->withErrors(['email' => __($status)]);
    }
}