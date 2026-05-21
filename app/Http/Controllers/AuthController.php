<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\RegisterRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * AuthController
 * Unit III — Controller Routing, Controller Middleware
 * Unit IV  — Session Management (login/logout session)
 * Unit V   — Form Validation via RegisterRequest
 */
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * POST /auth/login
     * Unit IV — Accessing & Storing Session Data
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Unit IV — Storing Session Data
            session(['last_login' => now()->toDateTimeString()]);

            return redirect()->intended(route('home'))
                ->with('success', 'Welcome back, ' . Auth::user()->name . '!');
        }

        return back()
            ->withErrors(['email' => 'These credentials do not match our records.'])
            ->withInput($request->only('email'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * POST /auth/register
     * Unit V   — RegisterRequest validation
     * Unit VI  — Eloquent create()
     */
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name'          => $request->name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'region'        => $request->region,
            'password'      => Hash::make($request->password),
            'alerts_email'  => $request->boolean('alerts_email'),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('success', 'Account created! Welcome to DisasterReady.in, ' . $user->name . '.');
    }

    /**
     * POST /auth/logout
     * Unit IV — Deleting Session Data
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Unit IV — Deleting Session Data
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'You have been logged out safely.');
    }
}
