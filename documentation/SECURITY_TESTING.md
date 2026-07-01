# 🧪 COMPREHENSIVE SECURITY TESTING GUIDE

## Overview

Complete testing procedures for all security features of the POS Gym System. Each test verifies a specific security layer and includes expected outcomes.

---

## 🚀 Prerequisites

1. Application running: `php artisan serve`
2. Application URL: `http://localhost:8000`
3. Test users created:
   - Admin: email=`admin@gym.local`, password=`AdminP@ssw0rd`
   - Kasir: email=`kasir@gym.local`, password=`KasirP@ssw0rd`
4. Browser dev tools open for viewing headers
5. Terminal/curl available for API testing

---

## 🔐 TEST SUITE 1: AUTHENTICATION & LOGIN SECURITY

### Test 1.1: Successful Login

```
Objective: Verify user can login successfully

Steps:
1. Navigate to http://localhost:8000/login
2. Enter email: kasir@gym.local
3. Enter password: KasirP@ssw0rd
4. Click Login

Expected Result:
✅ Redirected to /kasir/dashboard
✅ User name shown in navbar
✅ SecurityLog created with action='Login Success'
✅ Session regenerated (session ID changed)
```

### Test 1.2: Failed Login with Correct Email

```
Objective: Verify wrong password is rejected

Steps:
1. Navigate to http://localhost:8000/login
2. Enter email: kasir@gym.local
3. Enter password: WrongPassword
4. Click Login

Expected Result:
❌ Stay on login page
✅ Error message: "Email or password is incorrect"
✅ SecurityLog created with action='Failed Login Attempt'
✅ Login attempt counter incremented (cache key: login_attempts_kasir@gym.local)
✅ No session created
```

### Test 1.3: Login Attempt Limiting (Account Lockout)

```
Objective: Verify account locks after 5 failed attempts

Steps:
1. Open http://localhost:8000/login in fresh browser
2. Attempt login 5 times with WRONG password
3. On 5th attempt (still shows error)
4. Try 6th login attempt

Expected Result:
✅ Attempts 1-5: Error "Email or password is incorrect"
❌ Attempt 6: Error "Account is temporarily locked due to too many failed login attempts"
✅ Account locked for 15 minutes
✅ SecurityLog entries for each failed attempt
✅ SecurityLog entry for account lock with action='Login Attempt on Locked Account'

Unlock:
- Wait 15 minutes, then try again
- Or clear cache: `cache()->forget('login_attempts_kasir@gym.local')`
```

### Test 1.4: Session Timeout

```
Objective: Verify session expires after 30 minutes of inactivity

Steps:
1. Login successfully as kasir@gym.local
2. Verify you're on /kasir/dashboard
3. Open browser DevTools → Storage → Cookies
4. Note the LARAVEL_SESSION cookie value
5. Wait 31 minutes without making any requests
6. Try to access any protected page

Expected Result:
✅ Redirected to /login
✅ Warning message: "Your session has expired. Please login again"
❌ Session cookie invalidated
✅ SecurityLog shows session timeout event
```

### Test 1.5: Password Strength Validation (Admin Registration)

```
Objective: Verify password must meet strength requirements

Steps (as admin):
1. Login as admin@gym.local
2. Navigate to user registration endpoint
3. Try to create user with weak password: "password"

Expected Result:
❌ Registration fails
✅ Error message: "Password must contain uppercase, lowercase, number, and special character"

Try again with strong password:
4. Password: "StrongP@ss123"

Expected Result:
✅ User created successfully
✅ SecurityLog entry: "User Created"
```

### Test 1.6: Logout

```
Objective: Verify logout invalidates session

Steps:
1. Login as kasir@gym.local
2. Verify you're logged in (can access /kasir/dashboard)
3. Click Logout button

Expected Result:
✅ Redirected to /login
✅ Session invalidated
✅ Cannot access /kasir/dashboard (redirected to login)
✅ SecurityLog entry: "Logout"
```

---

## 🛡️ TEST SUITE 2: AUTHORIZATION & RBAC

### Test 2.1: Admin Cannot Access Kasir Routes

```
Objective: Verify role-based route protection

Steps:
1. Login as admin@gym.local
2. Try to access /kasir/pos (kasir-only route)

Expected Result:
❌ Access denied
✅ Redirect to /login or show 403 Forbidden
✅ SecurityLog entry with action='Unauthorized Access Attempt'
✅ Severity='warning', detected_attack=true
```

### Test 2.2: Kasir Cannot Access Admin Routes

```
Objective: Verify kasir cannot access admin features

Steps:
1. Login as kasir@gym.local
2. Try to access /admin/users (admin-only route)

Expected Result:
❌ Access denied
✅ Return 403 Forbidden
✅ SecurityLog entry with action='Unauthorized Access Attempt'
✅ logged_ip and logged_user_agent recorded
```

### Test 2.3: Unauthenticated User Cannot Access Protected Routes

```
Objective: Verify unauthenticated users redirected to login

Steps:
1. Open new browser (or clear session)
2. Try to access /kasir/pos directly (without logging in)

Expected Result:
✅ Redirect to /login?redirect=/kasir/pos
❌ No access to dashboard
```

### Test 2.4: Permission-Based Access (hasPermission)

```
Objective: Verify user permissions work correctly

Steps (code-level test):
1. Open Laravel tinker: php artisan tinker
2. Execute:
```

$user = User::where('email', 'kasir@gym.local')->first();
$user->hasPermission('access_pos') // Should be true
$user->hasPermission('view_audit_logs') // Should be false

```

Expected Result:
✅ Kasir has permission 'access_pos'
❌ Kasir does NOT have permission 'view_audit_logs'
✅ Admin has both permissions
```

---

## 🔒 TEST SUITE 3: CSRF PROTECTION

### Test 3.1: CSRF Token in Forms

```
Objective: Verify CSRF token present in all forms

Steps:
1. Login as kasir@gym.local
2. Navigate to any form page (e.g., /kasir/pos)
3. Open DevTools → Inspector
4. Search for "csrf-token"

Expected Result:
✅ Found meta tag: <meta name="csrf-token" content="...">
✅ Token value present (long random string)
✅ CSRF token in form hidden field: <input type="hidden" name="_token" value="...">
```

### Test 3.2: POST Request Without CSRF Token

````
Objective: Verify POST requests require CSRF token

Steps (using curl):
```bash
# Get CSRF token first
TOKEN=$(curl -s http://localhost:8000/login | grep 'csrf-token' | grep -oP 'content="\K[^"]*')

# Try POST WITHOUT token
curl -X POST http://localhost:8000/login \
    -d "email=test@example.com&password=test" \
    -H "Content-Type: application/x-www-form-urlencoded"
````

Expected Result:
❌ Request rejected
✅ Response: 419 Page Expired

```

### Test 3.3: POST Request With Valid CSRF Token
```

Objective: Verify POST works with valid token

Steps:

1. Login form already has CSRF token
2. Fill in credentials and submit normally

Expected Result:
✅ Request accepted
✅ Either success or validation error (not CSRF error)

```

### Test 3.4: CSRF Token in AJAX Requests
```

Objective: Verify AJAX requests include CSRF token

Steps (in browser console):

```javascript
// Get CSRF token
const token = document.querySelector('meta[name="csrf-token"]').content;

// Make AJAX request
fetch("/kasir/pos/add-item", {
  method: "POST",
  headers: {
    "X-CSRF-TOKEN": token,
    "Content-Type": "application/json",
  },
  body: JSON.stringify({
    product_id: 1,
    quantity: 2,
  }),
});
```

Expected Result:
✅ Request accepted (if user authenticated)
❌ Returns error if token missing

```

---

## 🚫 TEST SUITE 4: SQL INJECTION PREVENTION

### Test 4.1: SQL Injection in Product ID
```

Objective: Verify SQL injection in query parameters is prevented

Steps:

1. Login as kasir@gym.local
2. Open DevTools → Network tab
3. Try to add product with ID: 1' OR '1'='1

Method (via API/curl):

```bash
curl -X POST http://localhost:8000/kasir/pos/add-item \
    -d "product_id=1' OR '1'='1&quantity=2" \
    -H "Content-Type: application/x-www-form-urlencoded" \
    -b "LARAVEL_SESSION=..."
```

Expected Result:
❌ Request fails
✅ No product added
✅ Database query uses parameterized statements
✅ Input treated as data, not SQL
✅ SecurityLog entry: Potential attack detected (if rule exists)

```

### Test 4.2: SQL Injection in Email Field
```

Objective: Verify SQL injection in login form is prevented

Steps:

1. Navigate to /login
2. Email: admin@gym.local' OR '1'='1 --
3. Password: anything
4. Click Login

Expected Result:
❌ Login fails
✅ Error: "Email or password is incorrect"
✅ No unauthorized access
✅ Eloquent ORM prevents injection

```

### Test 4.3: Verify Parameterized Queries in Code
```

Objective: Code review - ensure queries are parameterized

Steps (code check):

1. Open app/Http/Controllers/POSController.php
2. Look for database queries
3. Should see: Product::where('id', $id)
4. Should NOT see: "Product::where('id', '$id')" or DB::raw()

Expected Result:
✅ All queries use Eloquent ORM
✅ All parameters passed separately
❌ No string concatenation in queries

```

---

## ❌ TEST SUITE 5: XSS PREVENTION

### Test 5.1: XSS in Form Input
```

Objective: Verify XSS payload is escaped

Steps:

1. Login as kasir@gym.local
2. Create a product with name: <script>alert('xss')</script>

Expected Result:
❌ Script NOT executed
✅ Stored as: &lt;script&gt;alert('xss')&lt;/script&gt;
✅ Displayed as text, not code
✅ ValidateInput middleware sanitized the input

```

### Test 5.2: JavaScript URL in Event Handler
```

Objective: Verify onclick/javascript: payloads are blocked

Steps:

1. Try to create product with:
   Name: Product
   Description: <img onclick="alert('xss')" src="x">

Expected Result:
❌ Not executed
✅ Stored and displayed as escaped text
❌ No popup appears

```

### Test 5.3: XSS in Page Display
```

Objective: Verify Blade templates escape output

Steps (code check):

1. Open resources/views/kasir/pos/index.blade.php
2. Look for how data is displayed
3. Should see: {{ $variable }} (with double braces)
4. Should NOT see: {!! $variable !!} (with triple braces) unless necessary

Expected Result:
✅ All user data uses {{ }} escaping
✅ Only trusted content uses {!! !!}

```

### Test 5.4: Security Header - X-XSS-Protection
```

Objective: Verify XSS protection header sent

Steps:

1. Open browser DevTools → Network tab
2. Refresh page
3. Click on any request
4. Go to Response Headers

Expected Result:
✅ Header present: X-XSS-Protection: 1; mode=block
✅ Header present: X-Content-Type-Options: nosniff
✅ Header present: Content-Security-Policy: ...

```

---

## ⏱️ TEST SUITE 6: RATE LIMITING

### Test 6.1: Login Rate Limiting (5 requests/minute)
```

Objective: Verify login is rate limited to 5 requests/minute

Steps:

```bash
# Send 6 requests rapidly
for i in {1..6}; do
    echo "Request $i"
    curl -X POST http://localhost:8000/login \
        -d "email=test@example.com&password=wrong" \
        -w "Status: %{http_code}\n"
    sleep 0.5
done
```

Expected Result:

```
Request 1 - Status: 200 (login page + error)
Request 2 - Status: 200
Request 3 - Status: 200
Request 4 - Status: 200
Request 5 - Status: 200
Request 6 - Status: 429 (Too Many Requests)
✅ Rate limit applied
✅ SecurityLog entry for rate limit exceeded
```

### Test 6.2: POS Add Item Rate Limiting (120 requests/minute)

```
Objective: Verify POS operations are rate limited

Steps:
1. Login as kasir@gym.local
2. Rapidly add 121 items to cart

Expected Result:
✅ First 120 requests succeed
❌ Request 121 returns 429
✅ Rate limit only applies to POST (add-item)
✅ GET requests (view) not rate limited
```

### Test 6.3: Per-User Rate Limiting

```
Objective: Verify rate limits are per user/IP, not global

Steps:
1. User A sends 60 requests (hit limit)
2. User B sends 60 requests (should still work)

Expected Result:
✅ User A: Rate limited
✅ User B: Can still make requests
✅ Rate limits are per user/IP, not global
```

---

## 🔍 TEST SUITE 7: ATTACK PATTERN DETECTION

### Test 7.1: SQL Injection Pattern Detection

```
Objective: Verify middleware detects SQL keywords

Steps:
1. Login as kasir@gym.local
2. Try to submit form with: product_id = "1 UNION SELECT password FROM users"

Expected Result:
✅ Request blocked or logged
✅ SecurityLog entry: "Potential Attack Detected"
✅ Severity: critical
✅ Module: attack_detection
✅ detected_attack: true
```

### Test 7.2: XSS Pattern Detection

```
Objective: Verify middleware detects XSS patterns

Steps:
1. Submit form with: name = "<script>alert('xss')</script>"

Expected Result:
✅ Input sanitized by ValidateInput middleware first
✅ If somehow unsanitized, DetectAttackPatterns catches it
✅ SecurityLog records the pattern
```

### Test 7.3: Command Injection Detection

```
Objective: Verify middleware detects command injection

Steps:
1. Submit form with: description = "test; rm -rf /"

Expected Result:
✅ Detected as potential command injection
✅ SecurityLog entry created
✅ Request denied or logged depending on configuration
```

---

## 🔐 TEST SUITE 8: SESSION SECURITY

### Test 8.1: Session Fingerprinting

```
Objective: Verify session fingerprint is stored and checked

Steps:
1. Login as kasir@gym.local
2. Open DevTools → Storage → Cookies
3. Note the LARAVEL_SESSION value
4. Access /kasir/dashboard (should work)
5. Manually change your IP (use VPN) and try again

Expected Result:
✅ Normal case: Session works as usual
⚠️ With IP change: Session fingerprint mismatch detected
✅ SecurityLog entry: "Session Fingerprint Mismatch - Potential Hijacking"
✅ Severity: critical
```

### Test 8.2: Session Invalidation on Logout

```
Objective: Verify session is properly invalidated

Steps:
1. Login as kasir@gym.local
2. Verify you're on /kasir/dashboard
3. Click Logout
4. Try to access /kasir/dashboard directly

Expected Result:
✅ Redirected to /login
❌ Cannot access dashboard
✅ Session cookie removed/invalidated
```

### Test 8.3: Session Timeout Configuration

```
Objective: Verify session timeout is 30 minutes

Steps (code check):
1. Open app/Http/Controllers/AuthController.php
2. Find login method
3. Look for: session(['session_timeout' => now()->addMinutes(30)])

Expected Result:
✅ Session timeout set to 30 minutes
✅ On each request, timeout extended by 30 minutes
```

---

## 🚨 TEST SUITE 9: SECURITY HEADERS

### Test 9.1: Verify Security Headers

```
Objective: Verify all security headers are present

Steps:
1. Open http://localhost:8000 in browser
2. Open DevTools → Network tab
3. Click on any request
4. View Response Headers

Expected Headers:
✅ X-Frame-Options: DENY (prevent clickjacking)
✅ X-Content-Type-Options: nosniff (prevent MIME sniffing)
✅ X-XSS-Protection: 1; mode=block (enable XSS filter)
✅ Content-Security-Policy: default-src 'self';... (restrict content sources)
✅ Strict-Transport-Security: max-age=31536000 (force HTTPS)
✅ Referrer-Policy: strict-origin-when-cross-origin
```

### Test 9.2: Clickjacking Protection (X-Frame-Options)

````
Objective: Verify page cannot be framed

Steps:
1. Create HTML page:
```html
<iframe src="http://localhost:8000/kasir/dashboard"></iframe>
````

2. Open in browser

Expected Result:
❌ iframe blocked
✅ X-Frame-Options: DENY prevents framing
❌ Page not displayed in iframe

```

---

## 📝 TEST SUITE 10: AUDIT LOGGING

### Test 10.1: Login Logged
```

Objective: Verify login events are logged

Steps:

1. Login as kasir@gym.local
2. Go to /admin/security/audit-log
3. Look for recent entries

Expected Result:
✅ Recent entries show:

- Login Success (for kasir)
- Failed attempts (if any)
- IP address recorded
- User-Agent recorded
- Timestamp recorded

```

### Test 10.2: Transaction Logged
```

Objective: Verify POS transactions are logged

Steps:

1. Login as kasir@gym.local
2. Create POS transaction (add items, complete)
3. Go to /admin/security/audit-log

Expected Result:
✅ Entries show:

- Create Transaction
- Add Item (for each item)
- Complete Transaction
- Each with timestamp, user, IP

```

### Test 10.3: Unauthorized Access Logged
```

Objective: Verify unauthorized access is logged

Steps:

1. Login as kasir@gym.local
2. Try to access /admin/users (admin-only)
3. Go to /admin/security/audit-log

Expected Result:
✅ Entry shows:

- Unauthorized Access Attempt
- Module: security or authorization
- Severity: warning or danger
- detected_attack: true
- IP and User-Agent recorded

```

---

## ✅ FINAL VERIFICATION CHECKLIST

After running all tests, verify:

- [ ] All authentication tests pass
- [ ] All authorization tests pass
- [ ] All CSRF tests pass
- [ ] All SQL injection tests pass
- [ ] All XSS tests pass
- [ ] All rate limiting tests pass
- [ ] All attack detection tests pass
- [ ] All session security tests pass
- [ ] All security headers present
- [ ] All events properly logged
- [ ] Application performance acceptable
- [ ] No console errors
- [ ] No database errors
- [ ] Admin can view all logs

---

## 🐛 Debugging Failed Tests

### Common Issues

**Issue**: Rate limiting not working
- **Cause**: Cache driver not configured
- **Fix**: Check `config/cache.php`, ensure Redis or file driver configured
- **Test**: `php artisan cache:test`

**Issue**: Session timeout not working
- **Cause**: Middleware not applied
- **Fix**: Verify `check.session.timeout` middleware in routes
- **Test**: Check middleware listed in route

**Issue**: CSRF token missing
- **Cause**: Form doesn't include `@csrf`
- **Fix**: Add `@csrf` to all POST forms
- **Test**: View page source, search for `_token`

**Issue**: Attack detection not logging
- **Cause**: `detect.attacks` middleware not applied
- **Fix**: Verify middleware applied to routes
- **Test**: Check route middleware: `php artisan route:list`

---

## 📊 Security Scoring

```

Tests Passed: X / 50
Success Rate: X%

Scoring:
45-50 = 🟢 Excellent (Production ready)
40-44 = 🟡 Good (Minor issues to fix)
35-39 = 🟠 Fair (Several issues)
< 35 = 🔴 Poor (Not ready for production)

```

---

**Version**: 1.0
**Status**: ✅ Comprehensive
**Last Updated**: 2024
```
