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

        $user = Auth::user();

        // Check if user account is active
        if ($user->status !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            
            return redirect()->route('login')->withErrors([
                'email' => 'Your account is pending approval or has been suspended. Please contact the administrator.',
            ]);
        }

        // ✅ Record the last login timestamp
        $user->update(['last_login' => now()]);

        // Role-based redirect (check specific roles first)
        if ($user->hasRole('National Administrator')) {
            return redirect()->route('national.dashboard');
        } elseif ($user->hasRole('Provincial Administrator')) {
            return redirect()->route('provincial.dashboard');
        } elseif ($user->hasRole('District Administrator')) {
            return redirect()->route('provincial.dashboard'); // Fallback to provincial dashboard
        } elseif ($user->hasRole('District Medical Officer')) {
            return redirect()->route('district.dashboard');
        } elseif ($user->hasRole('Medical Doctor')) {
            return redirect()->route('doctor.dashboard');
        } elseif ($user->hasRole('Medical Practitioner')) {
            return redirect()->route('medical.dashboard');
        } elseif ($user->hasRole('Provincial Medical Director')) {
            return redirect()->route('provincial.dashboard');
        } elseif ($user->hasRole('Director of HR')) {
            return redirect()->route('ministry-hr.dashboard');
        } elseif ($user->hasRole('HR Officer')) {
            return redirect()->route('hr.dashboard');
        } elseif ($user->hasRole('Human Resources Officer')) {
            return redirect()->route('hr.dashboard');
        } elseif ($user->hasRole('Occupational Health Officer')) {
            return redirect()->route('oh.dashboard');
        } elseif ($user->hasRole('Supervisor')) {
            return redirect()->route('supervisor.dashboard');
        } elseif ($user->hasRole('Employee')) {
            return redirect()->route('dashboard', absolute: false);
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $response = redirect('/');
        
        // Prevent browser from caching this response
        $response->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate');
        $response->header('Pragma', 'no-cache');
        $response->header('Expires', 'Fri, 01 Jan 1990 00:00:00 GMT');

        return $response;
    }
}