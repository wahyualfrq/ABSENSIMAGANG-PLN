<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class AuthService
{
    /**
     * Attempt login with email and password.
     */
    public function login(array $credentials, bool $remember = false): bool
    {
        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password'], 'is_active' => true], $remember)) {
            request()->session()->regenerate();
            return true;
        }

        return false;
    }

    /**
     * Logout current user session.
     */
    public function logout(): void
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }
}
