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

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // User roles (Super Admin, Admin, property Owner, Flat Owner, Tenant) - redirect to different dashboards based on role like super admin dashboard, admin dashboard, property owner dashboard, flat owner dashboard, tenant dashboard
        $user = Auth::user();
        if ($user->role === 'super_admin') {
            return redirect()->intended(route('super_admin.dashboard', absolute: false));
        } elseif ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        } elseif ($user->role === 'property_owner') {
            return redirect()->intended(route('property_owner.dashboard', absolute: false));
        } elseif ($user->role === 'flat_owner') {
            return redirect()->intended(route('flat_owner.dashboard', absolute: false));
        } elseif ($user->role === 'tenant') {
            return redirect()->intended(route('tenant.dashboard', absolute: false));
        }
        
        return redirect()->intended(
            route(auth()->user()->role . '.dashboard')
        );
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}