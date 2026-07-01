# 🔧 MIDDLEWARE SETUP & CONFIGURATION GUIDE

## Overview

This guide explains how to register and configure security middleware in Laravel 11 application. The application uses a comprehensive middleware stack to enforce security layers.

---

## 📋 Middleware List

### Core Middleware (Laravel Built-in)

1. **web** - Session, CSRF, cookies
2. **auth** - Authentication check
3. **guest** - Verify user is not authenticated
4. **throttle** - Rate limiting
5. **cors** - Cross-Origin Resource Sharing

### Custom Security Middleware

1. **CheckRole** - RBAC enforcement
2. **SecurityHeaderMiddleware** - Security headers
3. **ValidateInput** - Input sanitization (XSS prevention)
4. **SessionSecurity** - Session fingerprinting & hijacking prevention
5. **RateLimitSecurity** - Custom rate limiting
6. **DetectAttackPatterns** - Attack pattern detection
7. **AuditLog** - Request logging
8. **CheckSessionTimeout** - Session timeout enforcement

---

## 🔐 Middleware Registration (Laravel 11)

### Location: `bootstrap/app.php`

```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\SecurityHeaderMiddleware;
use App\Http\Middleware\ValidateInput;
use App\Http\Middleware\SessionSecurity;
use App\Http\Middleware\RateLimitSecurity;
use App\Http\Middleware\DetectAttackPatterns;
use App\Http\Middleware\AuditLog;
use App\Http\Middleware\CheckSessionTimeout;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Register route middleware aliases
        $middleware->alias([
            'role' => CheckRole::class,
            'security.header' => SecurityHeaderMiddleware::class,
            'validate.input' => ValidateInput::class,
            'session.security' => SessionSecurity::class,
            'rate.limit' => RateLimitSecurity::class,
            'detect.attacks' => DetectAttackPatterns::class,
            'audit.log' => AuditLog::class,
            'check.session.timeout' => CheckSessionTimeout::class,
        ]);

        // Apply global middleware
        $middleware->use([
            // ... other global middleware
        ]);

        // Apply web middleware group
        $middleware->web(append: [
            // Add any additional middleware for all web routes
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Exception handling
    })
    ->create();
```

### Registration Steps:

1. Add `use` statements for all custom middleware classes
2. Register each middleware as an alias in `$middleware->alias([])`
3. Alias format: `'short-name' => FullyQualifiedClassName::class`

---

## 🛣️ Route Middleware Stacking

### Best Practice Order

```
1. guest/auth          - Check authentication status
2. check.session.timeout - Verify session not expired
3. security.header     - Add security headers
4. validate.input      - Sanitize input (XSS prevention)
5. role                - Check authorization (RBAC)
6. audit.log           - Log requests
7. detect.attacks      - Detect malicious patterns
8. throttle            - Rate limit requests
```

### Example: POS Add Item (Most Protected Route)

```php
Route::post('/pos/add-item', [POSController::class, 'addItem'])
    ->middleware([
        'auth',                      // 1. Check authentication
        'check.session.timeout',     // 2. Check session timeout
        'security.header',           // 3. Add security headers
        'validate.input',            // 4. Sanitize input
        'role:kasir',                // 5. Check authorization
        'audit.log',                 // 6. Log request
        'detect.attacks',            // 7. Detect attacks
        'throttle:120,1',            // 8. Rate limit
    ]);

// OR use grouped middleware (recommended)
Route::middleware([
    'auth',
    'check.session.timeout',
    'security.header',
    'validate.input',
    'role:kasir',
    'audit.log',
    'detect.attacks',
])->group(function () {
    Route::post('/pos/add-item', ...)->middleware('throttle:120,1');
});
```

---

## 📊 Rate Limiting Guidelines

### Default Rate Limits

| Endpoint             | Limit | Time     |
| -------------------- | ----- | -------- |
| Login                | 5     | 1 minute |
| Register             | 3     | 1 minute |
| Create Transaction   | 60    | 1 minute |
| Add Item             | 120   | 1 minute |
| Remove Item          | 120   | 1 minute |
| Complete Transaction | 60    | 1 minute |
| Store Member         | 10    | 1 minute |
| Finalize Contract    | 10    | 1 minute |
| Fake Money Detect    | 30    | 1 minute |
| General Requests     | 60    | 1 minute |

### Format: `throttle:requests,minutes`

```php
Route::post('/api/data', [Controller::class, 'store'])
    ->middleware('throttle:60,1');  // 60 requests per 1 minute

// Per-user limiting (if authenticated)
Route::post('/api/data', [Controller::class, 'store'])
    ->middleware('throttle:60,1');  // Auto uses user ID if auth

// Per-IP limiting (if guest)
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');   // Auto uses IP if not auth
```

---

## 🔑 Role-Based Access Control

### Define Routes by Role

```php
// Admin-only routes
Route::middleware(['role:admin'])->group(function () {
    Route::get('/admin/users', ...);
    Route::post('/admin/users', ...);
});

// Kasir-only routes
Route::middleware(['role:kasir'])->group(function () {
    Route::get('/kasir/pos', ...);
    Route::post('/kasir/pos/add-item', ...);
});

// Multiple roles
Route::middleware(['role:admin,kasir'])->group(function () {
    Route::get('/dashboard', ...);
});
```

### Check Role in Controller

```php
class MyController extends Controller
{
    public function __construct()
    {
        // Check role in constructor
        $this->middleware('role:admin');
    }

    public function index()
    {
        // Or check manually
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        // Or using policy
        $this->authorize('view-admin-panel');
    }
}
```

---

## 🚨 Attack Detection Patterns

### SQL Injection Patterns

```
UNION / SELECT / INSERT / UPDATE / DELETE / DROP / EXEC
OR 1=1 / AND 1=1 / OR '1'='1
```

### XSS Patterns

```
<script> / javascript: / onclick= / onload= / onerror=
<iframe> / <embed> / <object>
```

### Command Injection

```
; | & ` $ ( ) { } [ ] < >
```

### Response on Detection

- Logged to `security_logs` table
- Severity marked as `critical`
- User blocked from action
- IP address recorded
- User-Agent recorded

---

## 📝 Custom Middleware Template

### Creating New Security Middleware

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MyCustomMiddleware
{
    /**
     * Handle the request
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Before request
        if ($this->shouldBlock($request)) {
            return response('Access Denied', 403);
        }

        $response = $next($request);

        // After request
        // Modify response or log

        return $response;
    }

    private function shouldBlock(Request $request): bool
    {
        // Your logic
        return false;
    }
}
```

### Register in bootstrap/app.php

```php
$middleware->alias([
    'my.middleware' => MyCustomMiddleware::class,
]);
```

### Use in Routes

```php
Route::post('/action', [Controller::class, 'action'])
    ->middleware('my.middleware');
```

---

## 🧪 Testing Middleware

### Test Rate Limiting

```bash
# Send 6 requests (limit is 5)
for i in {1..6}; do
    curl -X POST http://localhost:8000/login \
        -d "email=test@example.com&password=wrong" \
        -H "Content-Type: application/x-www-form-urlencoded"
done

# Result: 6th request returns 429 Too Many Requests
```

### Test Session Timeout

```bash
# Login
curl -X POST http://localhost:8000/login \
    -d "email=admin@example.com&password=password" \
    -H "Content-Type: application/x-www-form-urlencoded" \
    -c cookies.txt

# Access protected route immediately (success)
curl http://localhost:8000/admin/dashboard \
    -b cookies.txt

# Wait 31 minutes, then try again (fails)
sleep 1860
curl http://localhost:8000/admin/dashboard \
    -b cookies.txt
# Result: Redirected to /login with "session expired" message
```

### Test RBAC

```bash
# Login as kasir
curl -X POST http://localhost:8000/login \
    -d "email=kasir@example.com&password=password" \
    -H "Content-Type: application/x-www-form-urlencoded" \
    -c cookies.txt

# Try to access admin route (should fail)
curl http://localhost:8000/admin/users \
    -b cookies.txt
# Result: 403 Forbidden
```

### Test XSS Protection

```php
// Input with XSS
$input = [
    'product_name' => '<script>alert("xss")</script>',
];

// ValidateInput middleware sanitizes to:
$sanitized = [
    'product_name' => '&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;',
];
```

### Test SQL Injection Protection

```php
// Input with SQL injection attempt
$productId = "1'; DROP TABLE products; --";

// Eloquent uses prepared statements
$product = Product::where('id', $productId)->first();

// Safe: parameter is parameterized, not concatenated
// Database receives: "1'; DROP TABLE products; --" as string value
```

---

## 📊 Monitoring & Logs

### View Security Logs

```php
// Query audit logs
$logs = \App\Models\SecurityLog::where('severity', 'critical')
    ->orderBy('created_at', 'desc')
    ->paginate(20);

// View by module
$posLogs = \App\Models\SecurityLog::where('module', 'pos')
    ->get();

// Find attacks
$attacks = \App\Models\SecurityLog::where('detected_attack', true)
    ->get();
```

### Dashboard Route

```
Admin > Security > Audit Log
```

---

## ⚡ Performance Optimization

### Disable Middleware in Development

```php
// In .env
APP_ENV=production

// Only apply rate limiting in production
if (app()->environment('production')) {
    Route::middleware('throttle:60,1')->group(...);
}
```

### Cache Middleware

```php
// For expensive checks, cache results
$hasPermission = cache()->remember(
    "user_permission_{$user->id}_$permission",
    60, // 60 seconds
    fn() => $user->hasPermission($permission)
);
```

---

## 🔄 Middleware Execution Flow

```
Request
  ↓
[1] Before Middleware (top to bottom)
  ├─ auth (check authenticated)
  ├─ check.session.timeout (verify session not expired)
  ├─ security.header (add headers)
  ├─ validate.input (sanitize input)
  ├─ role (check authorization)
  ├─ audit.log (prepare logging)
  ├─ detect.attacks (scan for malicious patterns)
  └─ throttle (check rate limit)
  ↓
Route Handler (Controller method)
  ↓
[2] After Middleware (bottom to top)
  ├─ throttle (update rate limit counter)
  ├─ detect.attacks (log any detected attacks)
  ├─ audit.log (log successful request)
  ├─ role (log authorization result)
  ├─ validate.input (finalize sanitization)
  ├─ security.header (add response headers)
  ├─ check.session.timeout (update session timeout)
  └─ auth (update session)
  ↓
Response
```

---

## ✅ Checklist

- [x] All middleware classes created
- [x] Middleware imported in bootstrap/app.php
- [x] Middleware aliases registered
- [x] Routes updated with middleware groups
- [x] Rate limiting configured per endpoint
- [x] RBAC enforced via middleware
- [x] Security headers applied
- [x] Input sanitization active
- [x] Attack pattern detection enabled
- [x] Audit logging functional
- [x] Session timeout implemented
- [x] Session fingerprinting active

---

## 📚 Additional Resources

- [Laravel Middleware Documentation](https://laravel.com/docs/11.x/middleware)
- [Rate Limiting](https://laravel.com/docs/11.x/routing#rate-limiting)
- [Authentication](https://laravel.com/docs/11.x/authentication)
- [CORS Configuration](https://laravel.com/docs/11.x/cors)

---

**Version**: 1.0  
**Status**: ✅ Ready for Production  
**Last Updated**: 2024
