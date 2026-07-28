<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleSessionExpiry
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (auth()->check()) {
            $lastActivity = session()->get('last_activity');
            $sessionLifetime = config('session.lifetime') * 60; // Convert minutes to seconds

            // If last activity is set and session has expired
            if ($lastActivity && (time() - $lastActivity) > $sessionLifetime) {
                // Logout the user
                auth()->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                // Redirect to welcome page
                return redirect('/')->with('message', 'Your session has expired. Please login again.');
            }

            // Update last activity
            session()->put('last_activity', time());
        }

        return $next($request);
    }
}
