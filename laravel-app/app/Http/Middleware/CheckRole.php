<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Check if user has one of the required roles
        if (!in_array($user->role, $roles)) {
            \App\Models\SecurityLog::logEvent(
                'Unauthorized Access Attempt',
                "User {$user->email} tried to access {$request->path()} without permission",
                'warning',
                'rbac',
                true
            );

            return response()->view('errors.unauthorized', [], 403);
        }

        return $next($request);
    }
}
