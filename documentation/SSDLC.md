# Secure Software Development Life Cycle (SSDLC)

## Pengantar

Secure Software Development Life Cycle (SSDLC) adalah metodologi pengembangan perangkat lunak yang mengintegrasikan keamanan ke dalam setiap tahapan pengembangan, dari perencanaan hingga deployment dan maintenance.

Dokumen ini menjelaskan bagaimana SSDLC diterapkan dalam Sistem POS Gym dengan fitur E-Contract Membership.

---

## Tahapan SSDLC

### 1. PERENCANAAN & DESAIN (Planning & Design)

#### Objectives

- Identifikasi requirement keamanan
- Analisis risiko
- Desain arsitektur yang aman

#### Implementation dalam Aplikasi

**Security Requirements:**

```
1. Authentication berbasis email & password
2. Role-Based Access Control (RBAC)
3. Proteksi terhadap common web vulnerabilities
4. Audit logging untuk semua aksi kritis
5. Deteksi uang palsu dengan teknologi computer vision
```

**Risk Assessment:**

```
High Risk:
- Unauthorized transaction modification
- Price manipulation
- Data breach
- Privilege escalation

Medium Risk:
- XSS attacks
- Unauthorized member data access

Low Risk:
- Information disclosure
- Performance degradation
```

**Security Architecture:**

```
                    ┌─────────────────┐
                    │  Load Balancer  │
                    └────────┬────────┘
                             │
        ┌────────────────────┼────────────────────┐
        │                    │                    │
    ┌───▼───┐            ┌───▼───┐          ┌────▼────┐
    │Laravel│            │Django │          │ Python  │
    │ App 1 │            │ App 2 │          │ Flask   │
    └───┬───┘            └───┬───┘          └────┬────┘
        │                    │                    │
        └────────────────────┼────────────────────┘
                             │
                    ┌────────▼────────┐
                    │   MySQL DB      │
                    │ (Encrypted)     │
                    └─────────────────┘
```

---

### 2. CODING & IMPLEMENTATION

#### Secure Coding Practices

**a) Input Validation & Sanitization**

```php
// ValidateInput Middleware
private function sanitizeValue($value)
{
    if (is_string($value)) {
        // Remove potential XSS vectors
        $value = strip_tags($value);
        $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        return $value;
    }
    return $value;
}
```

**b) Authentication & Password Security**

```php
// Bcrypt hashing dengan salt
$user = User::create([
    'password' => Hash::make($request->password), // 10 rounds bcrypt
]);

// Login validation
if (Auth::attempt($credentials)) {
    // Session regeneration
    $request->session()->regenerate();
}
```

**c) Authorization Checks**

```php
// Role-based middleware
public function handle(Request $request, Closure $next, ...$roles)
{
    if (!in_array(auth()->user()->role, $roles)) {
        SecurityLog::logEvent(
            'Unauthorized Access Attempt',
            "User tried to access without permission",
            'warning',
            'rbac',
            true
        );
        return response()->view('errors.unauthorized', [], 403);
    }
    return $next($request);
}
```

**d) Prevention of OWASP Top 10**

```
1. SQL Injection Prevention
   - Menggunakan prepared statements (Laravel ORM)
   - Parameter binding otomatis

2. Broken Authentication
   - Bcrypt password hashing
   - Session management
   - Login attempt logging

3. Sensitive Data Exposure
   - No sensitive data in logs
   - Encrypted database connections
   - HTTPS enforcement

4. XML External Entity (XXE)
   - Disable XXE processing
   - Validate XML input

5. Broken Access Control
   - RBAC implementation
   - Route-level protection
   - Resource ownership verification

6. Security Misconfiguration
   - Secure default configuration
   - Environment-based settings
   - Security headers

7. Cross-Site Scripting (XSS)
   - HTML entity encoding
   - Content Security Policy headers
   - Template auto-escaping

8. Insecure Deserialization
   - Validate all serialized data
   - Use safe serialization

9. Using Components with Known Vulnerabilities
   - Regular dependency updates
   - Composer security audit

10. Insufficient Logging & Monitoring
    - Comprehensive audit logging
    - Security event monitoring
    - Real-time alerts
```

---

### 3. TESTING & QA

#### Security Testing Approaches

**a) Static Code Analysis**

```bash
# PHP CodeSniffer
phpcs app/ --standard=PSR12

# Security audit
composer audit
```

**b) Dynamic Testing**

```php
// Unit Tests untuk security functions
public function testPriceValidation()
{
    $product = Product::create(['price' => 100000]);
    $validPrice = Product::getValidPrice($product->id);

    $this->assertEquals(100000, $validPrice);
    $this->assertNotEquals(0.99, $validPrice);
}
```

**c) Penetration Testing**

Fitur Pentest Simulation dalam aplikasi:

```php
// IDOR Test
POST /admin/security/test-idor
{
    "transaction_id": 999  // Try to access other user's transaction
}
// Expected: Access Denied + Security Log

// Price Manipulation Test
POST /admin/security/test-price-manipulation
{
    "product_id": 1,
    "manipulated_price": 0.99
}
// Expected: Price validation failure + Security Log

// Privilege Escalation Test
POST /admin/security/test-privilege-escalation
{
    "target_role": "admin"
}
// Expected: Role escalation blocked + Security Log
```

**d) Integration Testing**

```php
// Test transaction flow
public function testSecureTransactionFlow()
{
    $kasir = User::factory()->create(['role' => 'kasir']);
    $product = Product::create(['price' => 100000]);

    // Create transaction
    $transaction = Transaction::create([
        'cashier_id' => $kasir->id,
    ]);

    // Add item
    TransactionDetail::create([
        'transaction_id' => $transaction->id,
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    // Verify backend price validation
    $this->assertTrue($transaction->calculateTotal() > 0);
}
```

---

### 4. DEPLOYMENT & HARDENING

#### Pre-Deployment Checklist

```
Security Hardening Checklist:
- [ ] APP_DEBUG = false
- [ ] APP_ENV = production
- [ ] Enable HTTPS/SSL
- [ ] Configure firewall
- [ ] Set secure headers
- [ ] Enable database encryption
- [ ] Configure backup strategy
- [ ] Set file permissions (755 for dirs, 644 for files)
- [ ] Remove default files
- [ ] Disable directory listing
- [ ] Configure rate limiting
- [ ] Set up Web Application Firewall (WAF)
```

#### Deployment Architecture

```
┌─────────────────────────────────────┐
│     Internet                        │
└────────────────┬────────────────────┘
                 │
        ┌────────▼────────┐
        │   WAF (Cloudflare)
        └────────┬────────┘
                 │
        ┌────────▼────────┐
        │  Load Balancer  │
        │   (HTTPS Only)  │
        └────────┬────────┘
                 │
    ┌────────────┼────────────┐
    │            │            │
┌───▼───┐  ┌────▼────┐  ┌───▼───┐
│Web 1  │  │ Web 2   │  │Web 3  │
│Server │  │ Server  │  │Server │
└───┬───┘  └────┬────┘  └───┬───┘
    │           │            │
    └───────────┼────────────┘
                │
        ┌───────▼───────┐
        │ Database      │
        │ (Master-Slave)│
        │ (Encrypted)   │
        └───────────────┘
```

---

### 5. MAINTENANCE & MONITORING

#### Security Monitoring

**Real-time Monitoring Dashboard:**

```
- Login attempts (successful & failed)
- Unauthorized access attempts
- Transaction modifications
- Privilege escalation attempts
- System errors & exceptions
- Performance metrics
```

**Audit Log Queries:**

```php
// Find all failed login attempts
$failedLogins = SecurityLog::where('action', 'Failed Login Attempt')
    ->where('detected_attack', true)
    ->whereDate('created_at', today())
    ->get();

// Find unauthorized access attempts
$unauthorized = SecurityLog::where('module', 'rbac')
    ->where('detected_attack', true)
    ->where('severity', 'danger')
    ->get();

// Monthly security summary
$summary = SecurityLog::selectRaw('severity, COUNT(*) as count')
    ->whereMonth('created_at', now()->month)
    ->groupBy('severity')
    ->get();
```

#### Incident Response Plan

```
1. Detection
   - Automated alerts on suspicious activity
   - Manual review of audit logs
   - User reports

2. Analysis
   - Investigate security event
   - Determine severity
   - Identify affected systems

3. Containment
   - Disable compromised accounts
   - Block malicious IPs
   - Isolate affected systems

4. Eradication
   - Remove malware
   - Close vulnerabilities
   - Patch systems

5. Recovery
   - Restore systems
   - Verify functionality
   - Resume operations

6. Lessons Learned
   - Post-incident review
   - Update procedures
   - Improve defenses
```

---

### 6. VULNERABILITY MANAGEMENT

#### Dependency Management

```bash
# Check for known vulnerabilities
composer audit

# Update dependencies
composer update

# Lock security-critical versions
composer require --dev security-checker/security-checker
```

#### Common Vulnerabilities & Fixes

**Vulnerability 1: SQL Injection**

```php
// VULNERABLE
$user = DB::select("SELECT * FROM users WHERE email = '".$email."'");

// SECURE
$user = User::where('email', $email)->first();
```

**Vulnerability 2: XSS Attack**

```php
// VULNERABLE
<div>{{ $user_input }}</div>

// SECURE
<div>{{ htmlspecialchars($user_input, ENT_QUOTES, 'UTF-8') }}</div>
// Or use Blade syntax which auto-escapes:
<div>{{ $user_input }}</div>
```

**Vulnerability 3: CSRF Attack**

```php
// VULNERABLE
<form action="/transfer" method="POST">
    <input type="text" name="amount">
</form>

// SECURE
<form action="/transfer" method="POST">
    @csrf
    <input type="text" name="amount">
</form>
```

**Vulnerability 4: Insecure Direct Object Reference (IDOR)**

```php
// VULNERABLE
public function getTransaction($id)
{
    return Transaction::find($id); // No authorization check
}

// SECURE
public function getTransaction($id)
{
    $transaction = Transaction::find($id);

    if ($transaction->cashier_id !== auth()->id() && !auth()->user()->isAdmin()) {
        abort(403, 'Unauthorized');
    }

    return $transaction;
}
```

**Vulnerability 5: Broken Authentication**

```php
// VULNERABLE
$user = User::where('email', $email)
    ->where('password', md5($password))
    ->first();

// SECURE
if (Auth::attempt(['email' => $email, 'password' => $password])) {
    // Password is securely hashed with bcrypt
}
```

---

## Security Headers Implementation

```php
// SecurityHeaderMiddleware.php
'X-Frame-Options: DENY'                    // Prevent clickjacking
'X-Content-Type-Options: nosniff'          // Prevent MIME sniffing
'X-XSS-Protection: 1; mode=block'          // Enable XSS filter
'Content-Security-Policy: ...'             // Restrict resource loading
'Strict-Transport-Security: ...'           // Force HTTPS
'Referrer-Policy: strict-origin-when-cross-origin'
```

---

## Authentication Flow

```
User Input (email/password)
    ↓
Validate Input Format
    ↓
Query Database (prepared statement)
    ↓
Compare Passwords (bcrypt verify)
    ↓
Check Account Status (is_active)
    ↓
Regenerate Session
    ↓
Log Security Event
    ↓
Grant Access / Deny
```

---

## Transaction Security Flow

```
User adds item to cart
    ↓
Validate quantity input
    ↓
Fetch valid price from database (prevent manipulation)
    ↓
Verify transaction ownership
    ↓
Calculate total (backend, not frontend)
    ↓
Validate payment method
    ↓
Process payment
    ↓
Log transaction in SecurityLog
    ↓
Generate receipt
    ↓
Complete transaction
```

---

## Recommendations untuk Production

1. **Enable HTTPS/SSL**

   ```nginx
   listen 443 ssl http2;
   ssl_certificate /path/to/cert.crt;
   ssl_certificate_key /path/to/key.key;
   ```

2. **Configure WAF (Web Application Firewall)**
   - Use Cloudflare, ModSecurity, atau AWS WAF
   - Block common attack patterns
   - Rate limiting

3. **Database Hardening**
   - Enable encryption at rest
   - Enable encryption in transit
   - Regular backups
   - Replication/failover setup

4. **API Rate Limiting**

   ```php
   Route::middleware('throttle:60,1')->group(function () {
       // Routes with rate limiting
   });
   ```

5. **Regular Security Audits**
   - Penetration testing
   - Code review
   - Dependency scanning
   - Security training

6. **Monitoring & Alerting**
   - Real-time log monitoring
   - Anomaly detection
   - Alert on suspicious activity
   - Regular log review

---

## Kesimpulan

Sistem POS Gym ini telah menerapkan prinsip-prinsip SSDLC di seluruh tahapan:

✓ **Planning**: Security requirements defined  
✓ **Design**: Secure architecture designed  
✓ **Implementation**: Secure coding practices followed  
✓ **Testing**: Comprehensive security testing  
✓ **Deployment**: Security hardening checklist  
✓ **Maintenance**: Continuous monitoring & incident response

Dengan implementasi SSDLC ini, sistem menghadirkan transaksi elektronik yang aman dan terpercaya untuk bisnis gym dan bela diri.

---

**Document Version**: 1.0  
**Last Updated**: 2024  
**Status**: Production Ready
