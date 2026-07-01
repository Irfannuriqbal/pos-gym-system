<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\SecurityLog;

class SessionSecurity
{
    /**
     * Handle session security checks
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check for session hijacking attempts
        if (auth()->check()) {
            $user = auth()->user();

            // Verify session fingerprint (User-Agent + IP consistency)
            $this->verifySessionFingerprint($request, $user);

            // Check for concurrent session violations
            $this->checkConcurrentSessions($user);

            // Verify CSRF token is present in session
            $this->verifyCSRFToken($request);
        }

        return $next($request);
    }

    /**
     * Verify session fingerprint (IP + User-Agent)
     */
    private function verifySessionFingerprint(Request $request, $user): void
    {
        $currentIP = $request->ip();
        $currentUserAgent = $request->header('User-Agent');

        $sessionIP = session('_session_ip');
        $sessionUserAgent = session('_session_user_agent');

        // First time: store fingerprint
        if (empty($sessionIP)) {
            session([
                '_session_ip' => $currentIP,
                '_session_user_agent' => md5($currentUserAgent),
            ]);
            return;
        }

        // Verify fingerprint matches
        if ($sessionIP !== $currentIP || session('_session_user_agent') !== md5($currentUserAgent)) {
            // Log potential session hijacking
            SecurityLog::logEvent(
                'Session Fingerprint Mismatch',
                "Session fingerprint mismatch for user {$user->email}. Previous IP: {$sessionIP}, Current IP: {$currentIP}",
                'critical',
                'session_security',
                true
            );

            // Option: Logout user and force re-authentication
            // auth()->logout();
            // session()->flush();
        }
    }

    /**
     * Check for suspicious concurrent sessions
     */
    private function checkConcurrentSessions($user): void
    {
        $sessionID = session()->getId();
        $lastSessionID = cache("user_{$user->id}_session");

        if (!empty($lastSessionID) && $lastSessionID !== $sessionID) {
            // Concurrent session detected (could be legitimate multi-device login)
            SecurityLog::logEvent(
                'Concurrent Session Detected',
                "User {$user->email} has multiple active sessions",
                'warning',
                'session_security'
            );
        }

        // Store current session ID
        cache(["user_{$user->id}_session" => $sessionID], 1440); // 24 hours
    }

    /**
     * Verify CSRF token in session
     */
    private function verifyCSRFToken(Request $request): void
    {
        if ($request->isMethod('post') || $request->isMethod('put') || $request->isMethod('delete')) {
            if (!$request->has('_token')) {
                SecurityLog::logEvent(
                    'Missing CSRF Token',
                    "Request to {$request->path()} missing CSRF token",
                    'warning',
                    'csrf',
                    true
                );
            }
        }
    }
}
