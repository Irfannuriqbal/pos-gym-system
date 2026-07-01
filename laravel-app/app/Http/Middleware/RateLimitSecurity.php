<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\RateLimiter;
use App\Models\SecurityLog;

class RateLimitSecurity
{
    /**
     * Handle rate limiting for security
     */
    public function handle(Request $request, Closure $next, string $limit = '60,1'): Response
    {
        // Parse limit (e.g., "60,1" = 60 requests per 1 minute)
        [$requests, $minutes] = explode(',', $limit);

        $key = $this->resolveRequestSignature($request);

        if (RateLimiter::tooManyAttempts($key, $requests, $minutes)) {
            // Log rate limit violation
            SecurityLog::logEvent(
                'Rate Limit Exceeded',
                "User exceeded rate limit for {$request->path()}. IP: {$request->ip()}",
                'warning',
                'rate_limiting',
                true
            );

            return response()->json([
                'error' => 'Too many requests. Please try again later.'
            ], 429);
        }

        RateLimiter::hit($key, $minutes * 60);

        return $next($request);
    }

    /**
     * Resolve request signature for rate limiting
     */
    protected function resolveRequestSignature(Request $request): string
    {
        if (auth()->check()) {
            return 'user_' . auth()->id() . '_' . $request->method() . '_' . $request->path();
        }

        return $request->ip() . '_' . $request->method() . '_' . $request->path();
    }
}
