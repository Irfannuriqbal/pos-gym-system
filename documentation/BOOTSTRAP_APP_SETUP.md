# 🚀 STEP-BY-STEP: MIDDLEWARE REGISTRATION IN BOOTSTRAP/APP.PHP

## Prerequisites

- Laravel 11 application
- All middleware files created in `app/Http/Middleware/`
- Routes defined in `routes/web.php`

---

## Step 1: Locate bootstrap/app.php

```
pos-gym-system/laravel-app/bootstrap/app.php
```

---

## Step 2: Add Middleware Imports

At the top of `bootstrap/app.php`, add these `use` statements:

```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// 🔒 ADD THESE CUSTOM MIDDLEWARE IMPORTS:
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\SecurityHeaderMiddleware;
use App\Http\Middleware\ValidateInput;
use App\Http\Middleware\SessionSecurity;
use App\Http\Middleware\RateLimitSecurity;
use App\Http\Middleware\DetectAttackPatterns;
use App\Http\Middleware\AuditLog;
use App\Http\Middleware\CheckSessionTimeout;
```

---

## Step 3: Update withMiddleware Section

Find the `->withMiddleware()` section and replace it with:

```php
->withMiddleware(function (Middleware $middleware) {
    // 🔒 REGISTER ROUTE MIDDLEWARE ALIASES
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

    // 🔒 OPTIONAL: Add global middleware applied to all routes
    // $middleware->use([
    //     // Middle
    // ]);
})
```

---

## Step 4: Complete bootstrap/app.php File

Here's what the complete file should look like:

```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// 🔒 CUSTOM MIDDLEWARE IMPORTS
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
        // 🔒 REGISTER MIDDLEWARE ALIASES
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
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();
```

---

## Step 5: Verify Routes are Using Middleware

Check `routes/web.php` has proper middleware stacking. Example:

```php
// ✅ CORRECT - Authentication routes with rate limiting
Route::middleware(['guest'])->group(function () {
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post')
        ->middleware('throttle:5,1');
});

// ✅ CORRECT - Authenticated routes with security stack
Route::middleware([
    'auth',                          // 1. Authentication
    'check.session.timeout',         // 2. Session timeout
    'security.header',               // 3. Security headers
    'validate.input',                // 4. Input sanitization
    'audit.log',                     // 5. Audit logging
])->group(function () {

    // Admin routes
    Route::middleware(['role:admin', 'detect.attacks'])
        ->prefix('admin')
        ->group(function () {
            // Admin-only endpoints
        });

    // Kasir routes
    Route::middleware(['role:kasir', 'detect.attacks'])
        ->prefix('kasir')
        ->group(function () {
            // Kasir-only endpoints
        });
});
```

---

## Step 6: Test Middleware Registration

### Test 1: Check middleware loads without errors

```bash
cd pos-gym-system/laravel-app
php artisan config:cache
php artisan route:list
```

Expected output: List of all routes with middleware

### Test 2: Test authentication

```bash
curl http://localhost:8000/admin/dashboard
# Expected: Redirect to /login (not authenticated)
```

### Test 3: Test rate limiting

```bash
# Try login 6 times
for i in {1..6}; do
    curl -X POST http://localhost:8000/login \
        -d "email=test@example.com&password=wrong"
done
# Expected: 6th request returns 429 Too Many Requests
```

### Test 4: Test RBAC

```bash
# Login as kasir
curl -X POST http://localhost:8000/login \
    -d "email=kasir@gym.local&password=password" \
    -c cookies.txt

# Try to access admin route
curl http://localhost:8000/admin/users \
    -b cookies.txt
# Expected: 403 Forbidden
```

---

## Step 7: Enable Error Handling (Optional)

Update exception handling if needed:

```php
->withExceptions(function (Exceptions $exceptions) {
    // Handle 403 Forbidden (unauthorized role)
    $exceptions->render(function (Throwable $e, $request) {
        if ($e instanceof \Illuminate\Auth\Access\AuthorizationException) {
            return response()->view('errors.forbidden', [], 403);
        }

        // Handle 429 Too Many Requests (rate limit)
        if ($e instanceof \Illuminate\Http\Exceptions\ThrottleRequestsException) {
            return response()->view('errors.too-many-requests', [], 429);
        }
    });
})
```

---

## Step 8: Monitor Security Logs

Access admin dashboard to view security logs:

```
http://localhost:8000/admin/security/audit-log
```

View logs in database:

```bash
sqlite> SELECT * FROM security_logs ORDER BY created_at DESC LIMIT 10;
```

---

## Troubleshooting

### Error: Class not found

**Problem:** `Class 'App\Http\Middleware\MyMiddleware' not found`

**Solution:**

1. Check middleware file exists in `app/Http/Middleware/`
2. Check namespace matches: `namespace App\Http\Middleware;`
3. Check spelling in bootstrap/app.php imports

### Error: Middleware not being applied

**Problem:** Routes aren't applying middleware

**Solution:**

1. Check middleware is registered with correct alias in bootstrap/app.php
2. Check route has correct middleware name: `->middleware('role:admin')`
3. Run `php artisan config:cache`
4. Restart dev server

### Error: Rate limiting not working

**Problem:** Rate limit not blocking requests

**Solution:**

1. Check cache driver is configured: `config/cache.php`
2. Ensure using throttle middleware: `->middleware('throttle:5,1')`
3. Check cache is working: `php artisan cache:test`

### Error: CSRF token rejected

**Problem:** POST requests return 419 Page Expired

**Solution:**

1. Include CSRF token in forms: `@csrf`
2. Include CSRF header in AJAX: `X-CSRF-TOKEN`
3. Check session driver is configured

---

## Performance Tips

1. **Cache configuration:**

   ```bash
   php artisan config:cache
   php artisan route:cache
   ```

2. **Use database for rate limiting in production:**

   ```php
   // In .env
   CACHE_DRIVER=redis  // or database
   ```

3. **Optimize middleware order:**
   - Put cheapest checks first (auth check)
   - Put expensive checks later (attack pattern detection)

---

## Security Checklist After Setup

- [ ] Middleware registered in bootstrap/app.php
- [ ] All middleware aliases created
- [ ] Routes apply correct middleware stack
- [ ] Rate limiting configured per endpoint
- [ ] RBAC enforced via CheckRole middleware
- [ ] Security headers being added
- [ ] Input sanitization active
- [ ] Audit logging working
- [ ] Session timeout set
- [ ] No middleware conflicts
- [ ] Application loads without errors
- [ ] Routes accessible with correct permissions

---

## Next Steps

1. ✅ Register middleware in bootstrap/app.php (this guide)
2. ✅ Update routes with middleware stacking (already done in routes/web.php)
3. 🔲 Test all security features end-to-end
4. 🔲 Review audit logs for any issues
5. 🔲 Deploy to production with proper .env configuration

---

**Version**: 1.0  
**Status**: ✅ Ready to Implement  
**Last Updated**: 2024
