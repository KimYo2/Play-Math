<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Show the registration form
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle user registration
     */
    public function store(\App\Http\Requests\RegisterRequest $request)
    {
        // Validation is handled by RegisterRequest
        $validated = $request->validated();

        // Create user with password hashing
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'kelas' => $validated['kelas'],
            'role' => 'student',
        ]);

        // Login automatically after registration
        Auth::login($user);

        // Log successful registration
        \Log::info('New user registered', [
            'user_id' => $user->id,
            'email' => $user->email,
            'kelas' => $user->kelas,
        ]);

        return redirect()->route('lessons.index')->with('success', 'Registrasi berhasil! Selamat datang di Play Math 🎉');
    }

    /**
     * Show the login form
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle user login
     */
    public function login(\App\Http\Requests\LoginRequest $request)
    {
        // Validation and rate limiting handled by LoginRequest
        $request->authenticate();

        // Regenerate session ID for security
        $request->session()->regenerate();

        // Log successful login
        \Log::info('User logged in', [
            'user_id' => auth()->id(),
            'email' => auth()->user()->email,
            'ip' => $request->ip(),
        ]);

        $redirectRoute = auth()->user()->role === 'admin' ? 'dashboard' : 'lessons.index';

        return redirect()->intended(route($redirectRoute))
            ->with('success', 'Login berhasil! Selamat datang kembali 👋');
    }

    /**
     * Handle user logout
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidate the session
        $request->session()->invalidate();

        // Regenerate CSRF token
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Logout berhasil');
    }

    /**
     * Get authenticated user
     */
    public function user()
    {
        return Auth::user();
    }
}
