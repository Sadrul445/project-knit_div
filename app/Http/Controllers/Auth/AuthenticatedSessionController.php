<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }
    public function store(LoginRequest $request): RedirectResponse
    {
        // Validate + Authenticate user
        $request->authenticate();

        // Session regeneration required for security
        $request->session()->regenerate();

        // User now available
        $user = auth()->user();

        // Save selected brand to user OR session
        $user->brand_id = $request->brand_id;
        $user->save();

        // ********* REDIRECT BASED ON ROLE *********

        if ($user->hasRole('Admin')) {
            return redirect()->route('users.index');
        }

        if ($user->hasRole('HR')) {
            return redirect()->route('users.index');
        }

        if ($user->hasRole('R&D')) {
            return redirect()->route('styles.index');
        }

        if ($user->hasRole('Merchandiser')) {
            return redirect()->route('styles.index');
        }

        if ($user->hasRole('Buyer')) {
            return redirect()->route('buyer.styles');
        }

        if ($user->hasRole('Management')) {
            return redirect()->route('styles.index');
        }

        // No role assigned
        return redirect()->route('dashboard');
    }

    /**
     * Handle an incoming authentication request.
     */
    // public function store(LoginRequest $request): RedirectResponse
    // {
    //     $request->validate([
    //         'email' => 'required|email',
    //         'password' => 'required',
    //         'brand_id' => 'required'
    //     ]);

    //     // Authenticate using Breeze's built-in method
    //     $request->authenticate();

    //     // Regenerate session after auth — MUST come before auth()->user()
    //     $request->session()->regenerate();

    //     // Now user() becomes available safely
    //     $user = auth()->user();

    //     // Save brand selection into the user (if needed)
    //     $user->update([
    //         'brand_id' => $request->brand_id
    //     ]);

    //     // REDIRECT BY ROLE
    //     if ($user->hasRole('Admin')) {
    //         return redirect()->route('users.index');
    //     }

    //     if ($user->hasRole('Merchandiser')) {
    //         return redirect()->route('styles.index');
    //     }

    //     if ($user->hasRole('R&D')) {
    //         return redirect()->route('styles.index');
    //     }

    //     if ($user->hasRole('HR')) {
    //         return redirect()->route('brands.index');
    //     }

    //     if ($user->hasRole('Buyer')) {
    //         return redirect()->route('styles.index');
    //     }

    //     // New User (no roles)
    //     return redirect()->route('dashboard');
    // }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
