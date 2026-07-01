<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\SecurityLog;

class DetectAttackPatterns
{
    /**
     * Patterns that might indicate attacks
     */
    protected array $attackPatterns = [
        // SQL Injection patterns
        '/(\bunion\b|\bselect\b|\binsert\b|\bupdate\b|\bdelete\b|\bdrop\b|\bexec\b|\bscript\b)/i',
        // Common SQL injection keywords
        '/(\bor\b.*=.*|\band\b.*=.*)/i',
        // XSS patterns
        '/<script[^>]*>.*?<\/script>/i',
        '/javascript:/i',
        '/on\w+\s*=/i', // onclick, onload, etc.
        // Command injection
        '/[;&|`$(){}[\]<>]/i',
    ];

    /**
     * Handle request and detect attack patterns
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only check for dangerous HTTP methods with data
        if (in_array(strtolower($request->getMethod()), ['post', 'put', 'patch'])) {
            $this->checkForAttacks($request);
        }

        return $next($request);
    }

    /**
     * Check request for attack patterns
     */
    private function checkForAttacks(Request $request): void
    {
        $allInput = $request->all();
        $suspiciousData = $this->detectSuspiciousPatterns($allInput);

        if (count($suspiciousData) > 0) {
            SecurityLog::logEvent(
                'Potential Attack Detected',
                "Suspicious patterns detected in " . implode(', ', array_keys($suspiciousData)) . " for path {$request->path()}",
                'critical',
                'attack_detection',
                true
            );
        }
    }

    /**
     * Recursively check data for suspicious patterns
     */
    private function detectSuspiciousPatterns($data, $parentKey = ''): array
    {
        $suspicious = [];

        foreach ($data as $key => $value) {
            $fullKey = $parentKey ? "{$parentKey}.{$key}" : $key;

            if (is_array($value)) {
                $suspicious = array_merge($suspicious, $this->detectSuspiciousPatterns($value, $fullKey));
            } elseif (is_string($value)) {
                foreach ($this->attackPatterns as $pattern) {
                    if (preg_match($pattern, $value)) {
                        $suspicious[$fullKey] = true;
                        break;
                    }
                }
            }
        }

        return $suspicious;
    }
}
