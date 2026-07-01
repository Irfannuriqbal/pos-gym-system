# 🔒 COMPREHENSIVE SECURITY SYSTEM DOCUMENTATION

## Overview

Enterprise-grade security implementation for POS Gym System with RBAC, middleware protection, audit logging, session security, CSRF protection, and anti-injection/XSS defenses.

---

## 🛡️ SECURITY LAYERS

### Layer 1: Authentication & Authorization (RBAC)

#### User Roles

```php
// Two roles available:
'admin'  => Full system access (user management, reports, security)
'kasir'  => Limited access (POS, membership, own data only)
```

#### Role-Based Permissions

```php
Admin Permissions:
- view_dashboard
- view_audit_logs
- manage_users
- manage_products
- view_reports
- access_security
- access_pos
- access_membership

Kasir Permissions:
- view_dashboard
- access_pos
- access_membership
- view_own_transactions
```

#### Implementation

```php
// Check role in controller
if (!auth()->user()->isAdmin()) {
    return response()->view('errors.unauthorized', [], 403);
}

// Check permission
if (!auth()->user()->hasPermission('manage_users')) {
    // Deny access
}
```

---

### Layer 2: Middleware Protection

#### 1. **CheckRole Middleware** (`role:admin,kasir`)

```php
// Location: app/Http/Middleware/CheckRole.php
// Purpose: Validate user role before accessing routes

Route::middleware(['role:admin'])->group(function () {
    // Only admin can access
});

Route::middleware(['role:kasir'])->group(function () {
    // Only kasir can access
});

// Features:
- Check authenticated user has required role
- Log unauthorized access attempts
- Return 403 Forbidden response
- Recorded in audit logs
```

#### 2. **SecurityHeaderMiddleware** (Security Headers)

```php
// Location: app/Http/Middleware/SecurityHeaderMiddleware.php
// Purpose: Add security headers to all responses

Headers Added:
- X-Frame-Options: DENY (prevent clickjacking)
- X-Content-Type-Options: nosniff (prevent MIME sniffing)
- X-XSS-Protection: 1; mode=block (enable XSS filter)
- Content-Security-Policy (CSP) (prevent inline script execution)
- Strict-Transport-Security (force HTTPS)
- Referrer-Policy: strict-origin-when-cross-origin
```

#### 3. **ValidateInput Middleware** (XSS Protection)

```php
// Location: app/Http/Middleware/ValidateInput.php
// Purpose: Sanitize all input to prevent XSS

Processing:
- Remove HTML tags with strip_tags()
- Escape special characters with htmlspecialchars()
- Process arrays recursively
- Applied to GET, POST, and other input methods

Example:
Input:  "<script>alert('xss')</script>"
Output: "&lt;script&gt;alert('xss')&lt;/script&gt;"
```

#### 4. **SessionSecurity Middleware** (NEW)

```php
// Location: app/Http/Middleware/SessionSecurity.php
// Purpose: Prevent session hijacking and fixation attacks

Features:
a) Session Fingerprinting
   - Store session IP address in session
   - Store User-Agent hash in session
   - Verify on each request
   - Log mismatches as potential hijacking

b) Concurrent Session Detection
   - Store current session ID in cache
   - Warn if multiple sessions detected
   - Allows multi-device login (detected but not blocked)

c) CSRF Token Verification
   - Check POST/PUT/DELETE has _token
   - Log missing tokens
   - Laravel's built-in CSRF middleware handles validation
```

#### 5. **RateLimitSecurity Middleware** (NEW)

```php
// Location: app/Http/Middleware/RateLimitSecurity.php
// Purpose: Prevent brute force & DoS attacks

Usage:
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1'); // 5 requests per 1 minute

Features:
- Rate limit by user ID (if authenticated)
- Rate limit by IP address (if guest)
- Per-route rate limiting
- Returns 429 Too Many Requests
- Logged to security_logs
```

#### 6. **DetectAttackPatterns Middleware** (NEW)

```php
// Location: app/Http/Middleware/DetectAttackPatterns.php
// Purpose: Detect and log common attack patterns

Patterns Detected:
1. SQL Injection
   - Keywords: UNION, SELECT, INSERT, UPDATE, DELETE, DROP, EXEC
   - Patterns: OR 1=1, AND 1=1

2. Cross-Site Scripting (XSS)
   - <script> tags
   - javascript: protocol
   - Event handlers: onclick, onload, onerror, etc.

3. Command Injection
   - Special characters: &, |, ;, `, $, (), {}, [], <>, etc.

Action:
- Log as "Potential Attack Detected"
- Severity: critical
- Mark as detected_attack = true
```

---

### Layer 3: CSRF Protection

#### Implementation (Built-in Laravel)

```php
// Add to all forms
<form method="POST" action="">
    @csrf
    <!-- Form fields -->
</form>

// Or in API requests
fetch(url, {
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
    }
})
```

#### How It Works

1. Generate unique token per session
2. Store in session
3. Include in POST/PUT/DELETE requests
4. Middleware verifies token matches session
5. Invalid/missing token = 419 Page Expired

#### Configuration (`config/session.php`)

```php
'secure' => env('SESSION_SECURE_COOKIES', false), // HTTPS only in prod
'same_site' => 'strict', // CSRF tokens in SameSite mode
'http_only' => true, // JavaScript cannot access cookies
```

---

### Layer 4: SQL Injection Prevention

#### Eloquent ORM (Parameterized Queries)

```php
// ❌ VULNERABLE - Don't do this:
$user = User::whereRaw("email = '" . $email . "'");

// ✅ SAFE - Use parameterized queries:
$user = User::where('email', $email)->first();

// ✅ SAFE - Use bindings:
$user = User::whereRaw('email = ?', [$email])->first();

// ✅ SAFE - Use model methods:
$user = User::findByEmail($email);
```

#### How It Works

- Eloquent uses PDO prepared statements
- User input treated as data, not SQL
- Parameters separated from SQL logic
- Database escapes special characters

#### Best Practices

```php
// Good
User::where('id', request('user_id'))->first();

// Good
DB::table('users')
    ->whereIn('role', ['admin', 'kasir'])
    ->get();

// Good - with explicit binding
DB::select('SELECT * FROM users WHERE email = ?', [$email]);
```

---

### Layer 5: XSS Prevention

#### 1. **Middleware Sanitization**

- ValidateInput middleware strips HTML tags
- htmlspecialchars() escapes special characters
- Applied to all input automatically

#### 2. **Blade Template Escaping**

```blade
{!! $data !!}                    {{-- Raw output (avoid!) --}}
{{ $data }}                      {{-- HTML escaped (safe) --}}
{{ Illuminate\Support\Str::slug($data) }}  {{-- Slug safe --}}
```

#### 3. **Content Security Policy**

```
Content-Security-Policy: default-src 'self';
                        script-src 'self' 'unsafe-inline' cdn.jsdelivr.net;
                        style-src 'self' 'unsafe-inline' cdn.jsdelivr.net;
                        img-src 'self' data: https:;
```

#### 4. **HTTP-Only Cookies**

```php
// Cookies cannot be accessed by JavaScript
// Prevents token theft via XSS
'http_only' => true
```

---

### Layer 6: Session Security

#### Session Timeout

```php
// Set on login (30 minutes of inactivity)
session(['session_timeout' => now()->addMinutes(30)]);

// Check middleware
if (session('session_timeout') < now()) {
    auth()->logout();
    // Session expired
}
```

#### Session Regeneration

```php
// On login - prevent session fixation
$request->session()->regenerate();

// On logout - invalidate session
$request->session()->invalidate();
$request->session()->regenerateToken();
```

#### Session Fingerprinting

```php
// Store and verify session characteristics
Session Storage:
- _session_ip: Current IP address
- _session_user_agent: MD5 hash of User-Agent

Verification:
- Compare on each request
- Log mismatches
- Potential session hijacking indicator
```

---

### Layer 7: Login Security

#### Password Attempt Limiting

```php
// Limits: 5 failed attempts = 15 minute lockout

$this->recordFailedLoginAttempt($email);
if ($this->isAccountLocked($email)) {
    // Return: "Account is temporarily locked"
}

// Cache key: "login_attempts_{email}"
// TTL: 900 seconds (15 minutes)
```

#### Enhanced Logging

```php
// Successful login
- IP address recorded
- User-Agent recorded
- Timestamp
- User email

// Failed login
- Multiple attempts tracked
- Account lockout after 5 attempts
- IP address recorded
- User-Agent recorded
```

#### Password Requirements

```php
Minimum 8 characters
At least one lowercase letter
At least one uppercase letter
At least one number
At least one special character (@$!%*?&)

Example: SecureP@ss123
```

---

### Layer 8: Audit Logging

#### SecurityLog Model

```php
// Location: app/Models/SecurityLog.php

Fields Captured:
- user_id: Who performed the action
- action: What action was performed
- description: Details about the action
- ip_address: IP address of requester
- user_agent: Browser/device information
- severity: info, warning, danger, critical
- module: Which module (pos, membership, auth, etc.)
- detected_attack: Boolean flag for suspicious activity
- created_at: Timestamp
```

#### Usage

```php
SecurityLog::logEvent(
    action: 'Member Created',
    description: "Member {$member->name} registered",
    severity: 'info',
    module: 'membership'
);

// With attack detected
SecurityLog::logEvent(
    action: 'SQL Injection Attempt',
    description: "SQL keywords detected in input",
    severity: 'critical',
    module: 'attack_detection',
    detectedAttack: true
);
```

#### Events Logged

1. **Authentication**
   - Login success
   - Login failed (with IP)
   - Account locked
   - Logout

2. **Authorization**
   - Unauthorized access attempts
   - Role/permission denied

3. **User Management**
   - User created/updated/deleted
   - Password changed
   - Role changed

4. **Transactions (POS)**
   - Transaction created
   - Item added/removed
   - Transaction completed
   - Receipt printed

5. **Membership**
   - Member registered
   - Signature uploaded
   - Contract generated
   - Contract finalized
   - Contract downloaded

6. **Security Events**
   - Attack patterns detected
   - Session hijacking suspected
   - Rate limit exceeded
   - CSRF token missing
   - XSS attempt blocked

---

## 🔐 Sensitive Data Protection

### Password Hashing

```php
// Laravel's Bcrypt (one-way hashing)
$user->password = Hash::make($password);

// Verification
Hash::check($password, $user->password);

// Properties:
- One-way encryption
- Different output each time (salt-based)
- Resistant to rainbow tables
- Computationally expensive (slows brute force)
```

### Sensitive Fields Hidden

```php
protected $hidden = [
    'password',
    'remember_token',
];

// API response will NOT include these fields
```

### File Storage Security

```php
// Signatures stored in private storage directory
storage_path('app/signatures/');

// Access via Storage facade or asset() helper
// Not directly accessible via web
```

---

## 🔒 Route Protection

### Example Secure Routes

```php
// Admin only routes
Route::middleware(['auth', 'role:admin', 'security.header', 'audit.log'])
    ->prefix('admin')
    ->group(function () {
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store'])
            ->middleware('detect.attacks');
    });

// Kasir routes
Route::middleware(['auth', 'role:kasir', 'security.header', 'audit.log'])
    ->prefix('kasir')
    ->group(function () {
        Route::get('/pos', [POSController::class, 'index']);
        Route::post('/pos/add-item', [POSController::class, 'addItem'])
            ->middleware('throttle:60,1', 'detect.attacks');
    });

// Public routes (no auth required)
Route::middleware(['security.header'])
    ->group(function () {
        Route::post('/login', [AuthController::class, 'login'])
            ->middleware('throttle:5,1');
    });
```

---

## 📊 Audit Log Viewing (Admin)

### Access Audit Logs

```
URL: /admin/security/audit-log
Method: GET
Authorization: admin only
```

### Log Information Shown

```
Timestamp | User | Action | IP Address | Severity | Details
2024-01-15 10:30:45 | kasir@gym.local | Login | 192.168.1.100 | info | User logged in
2024-01-15 10:32:10 | kasir@gym.local | Item Added | 192.168.1.100 | info | Product X x2 added
2024-01-15 10:50:23 | admin@gym.local | User Created | 192.168.1.101 | info | New user created
2024-01-15 11:05:10 | unknown | Failed Login | 192.168.1.102 | warning | 5 failed attempts
```

---

## 🧪 Security Testing

### Test Scenarios

#### 1. SQL Injection Test

```
Attempt: email' OR '1'='1
Result: Blocked by Eloquent ORM
Log: [security_logs] SQL pattern detected
```

#### 2. XSS Test

```
Attempt: <script>alert('xss')</script>
Result: Escaped to &lt;script&gt;...&lt;/script&gt;
Log: [security_logs] XSS pattern detected
```

#### 3. Brute Force Test

```
Attempt: 6 failed login attempts
Result: Account locked after 5 attempts
Duration: 15 minutes
Log: [security_logs] Login Attempt on Locked Account
```

#### 4. Session Hijacking Test

```
Attempt: Change IP/User-Agent after login
Result: Mismatch detected
Log: [security_logs] Session Fingerprint Mismatch
```

#### 5. CSRF Test

```
Attempt: POST without _token
Result: 419 Page Expired
Log: [security_logs] Missing CSRF Token
```

#### 6. Unauthorized Access Test

```
Attempt: kasir@gym.local accesses /admin/users
Result: 403 Forbidden
Log: [security_logs] Unauthorized Access Attempt
```

---

## 🚀 Best Practices Implemented

✅ **Always** use parameterized queries (Eloquent ORM)
✅ **Always** validate input on backend
✅ **Always** sanitize output for display
✅ **Always** use HTTPS in production
✅ **Always** hash passwords with Bcrypt
✅ **Always** regenerate session ID on login
✅ **Always** log security events
✅ **Always** use strong password requirements
✅ **Always** implement rate limiting
✅ **Always** use CSRF tokens for state-changing requests

❌ **Never** trust user input
❌ **Never** store passwords in plain text
❌ **Never** show error details to users
❌ **Never** disable CSRF protection
❌ **Never** use inline JavaScript
❌ **Never** log sensitive data (passwords, tokens)
❌ **Never** allow direct file uploads
❌ **Never** trust client-side validation alone

---

## 📝 Configuration Files

### .env (Environment)

```env
APP_ENV=production
APP_DEBUG=false

CACHE_DRIVER=redis (or file)
SESSION_DRIVER=file
SESSION_SECURE_COOKIES=true

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
```

### Session Configuration (config/session.php)

```php
'driver' => env('SESSION_DRIVER', 'file'),
'lifetime' => 1440, // 24 hours
'expire_on_close' => false,
'secure' => env('SESSION_SECURE_COOKIES', false),
'http_only' => true,
'same_site' => 'strict',
```

---

## 🔄 Security Workflow

```
User Request
    ↓
[1] Check Authentication
    ├─ If not logged in → Redirect to login
    └─ If logged in → Continue
    ↓
[2] Check Session Fingerprint
    ├─ If mismatch → Log & warn
    └─ Continue
    ↓
[3] Rate Limiting
    ├─ If exceeded → Return 429
    └─ Continue
    ↓
[4] Check Authorization (Role)
    ├─ If unauthorized → 403 Forbidden + Log
    └─ If authorized → Continue
    ↓
[5] Sanitize Input (XSS Prevention)
    ├─ Strip tags
    ├─ Escape HTML
    └─ Continue
    ↓
[6] Detect Attack Patterns
    ├─ If SQL injection detected → Log & warn
    ├─ If XSS detected → Already escaped
    └─ Continue
    ↓
[7] Process Request
    ├─ Use Eloquent (SQL injection prevention)
    ├─ Validate data
    └─ Execute business logic
    ↓
[8] Add Security Headers
    ├─ X-Frame-Options
    ├─ X-Content-Type-Options
    ├─ CSP
    └─ etc.
    ↓
[9] Log Action
    ├─ User ID
    ├─ Action
    ├─ IP Address
    └─ Timestamp
    ↓
Response to User
```

---

## 📚 Key Files

| File                                               | Purpose                         |
| -------------------------------------------------- | ------------------------------- |
| `app/Http/Middleware/CheckRole.php`                | RBAC enforcement                |
| `app/Http/Middleware/SecurityHeaderMiddleware.php` | Security headers                |
| `app/Http/Middleware/ValidateInput.php`            | XSS prevention                  |
| `app/Http/Middleware/SessionSecurity.php`          | Session hijacking prevention    |
| `app/Http/Middleware/RateLimitSecurity.php`        | Rate limiting                   |
| `app/Http/Middleware/DetectAttackPatterns.php`     | Attack detection                |
| `app/Http/Middleware/AuditLog.php`                 | Request logging                 |
| `app/Http/Controllers/AuthController.php`          | Authentication & login security |
| `app/Models/User.php`                              | User model with permissions     |
| `app/Models/SecurityLog.php`                       | Audit logging                   |
| `routes/web.php`                                   | Secure route definitions        |

---

## ✅ Security Checklist

- [x] RBAC (Role-Based Access Control)
- [x] Middleware role checking
- [x] Comprehensive audit logging
- [x] Login session security (fingerprinting)
- [x] Session timeout
- [x] Password attempt limiting
- [x] Account lockout (5 attempts, 15 min)
- [x] CSRF protection (Laravel built-in)
- [x] Anti-SQL Injection (Eloquent ORM)
- [x] Anti-XSS (middleware + Blade escaping)
- [x] Rate limiting
- [x] Attack pattern detection
- [x] Security headers
- [x] Strong password requirements
- [x] Bcrypt password hashing
- [x] Session regeneration on login
- [x] Session invalidation on logout

---

**Version**: 1.0  
**Status**: ✅ Production Ready  
**Last Updated**: 2024
