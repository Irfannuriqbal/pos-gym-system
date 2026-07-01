<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSessionTimeout
{
    /**
     * Handle session timeout
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $timeout = session('session_timeout');

            // Check if session has expired
            if ($timeout && now()->isAfter($timeout)) {
                auth()->logout();
                session()->flush();

                return redirect()->route('login')
                    ->with('warning', 'Your session has expired. Please login again.');
            }

            // Extend session timeout
            session(['session_timeout' => now()->addMinutes(30)]);
        }

        return $next($request);
    }
}
