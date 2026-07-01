# 🔓 Penetration Testing Simulation Guide

## POS-GYM Security Testing - IDOR, Privilege Escalation, Price Manipulation

---

## 📋 Overview

Panduan lengkap untuk melakukan penetration testing pada sistem POS-GYM dengan focus pada 3 vulnerability utama:

| Vulnerability                               | Risk Level  | Impact                   | Detection              |
| ------------------------------------------- | ----------- | ------------------------ | ---------------------- |
| **IDOR** (Insecure Direct Object Reference) | 🔴 High     | Akses data pengguna lain | Audit log              |
| **Privilege Escalation**                    | 🔴 High     | Kasir akses admin        | Redirect + Audit log   |
| **Price Manipulation**                      | 🔴 Critical | Harga produk diubah      | Validation + Audit log |

---

## 🎯 SKENARIO 1: IDOR (Insecure Direct Object Reference)

### Deskripsi

Attacker mencoba mengakses transaksi/data milik user lain dengan memanipulasi URL/ID.

### Attack Vector

#### Attack 1.1: Akses Transaksi User Lain

```bash
# Normal request (Kasir A akses transaksi miliknya)
GET /kasir/pos/transaction/1

# Attack - Kasir A coba akses transaksi Kasir B
GET /kasir/pos/transaction/5

# Response yang vulnerable:
# {"success": true, "transaction": {...data_kasir_b...}}
```

#### Attack 1.2: Download PDF Milik User Lain

```bash
# Normal request (Member A lihat kontrak miliknya)
GET /kasir/membership/download-contract/1

# Attack - Member B coba download kontrak Member A
GET /kasir/membership/download-contract/1

# Response yang vulnerable:
# PDF dari member lain terdownload
```

#### Attack 1.3: Edit/View Membership User Lain

```bash
# Normal request
GET /kasir/membership/show/1

# Attack
GET /kasir/membership/show/2  # Lihat data member lain
PUT /kasir/membership/update/2  # Edit data member lain
```

### System Response (PROTECTED)

✅ **Server harus:**

1. Verify bahwa user_id milik authenticated user
2. Return 403 Forbidden jika akses illegal
3. Log ke security_logs dengan severity="danger"
4. Redirect ke access denied page

```php
// Contoh implementasi PROTECTED:
public function showTransaction($id)
{
    $transaction = Transaction::findOrFail($id);

    // Security Check: Verify ownership
    if ($transaction->cashier_id !== auth()->id() && !auth()->user()->isAdmin()) {
        SecurityLog::logEvent(
            'IDOR_ATTEMPT',
            "Unauthorized access to transaction {$id}",
            auth()->user()->id,
            severity: 'danger',
            detected_attack: true
        );

        return abort(403, 'Unauthorized');
    }

    return view('transaction.show', ['transaction' => $transaction]);
}
```

### Testing the IDOR Protection

**Test Case 1.1: Cross-User Transaction Access**

```bash
# Scenario: Kasir 1 (ID=2) coba akses transaksi Kasir 2 (ID=3)
curl -b "PHPSESSID=kasir1_session" http://localhost:8000/kasir/pos/transaction/5

# Expected Response:
# ❌ 403 Forbidden
# ❌ Access Denied page
# ✅ Audit log entry: "IDOR_ATTEMPT detected"
```

**Test Case 1.2: Contract Download**

```bash
# Scenario: Attacker coba download contract member lain
curl -b "PHPSESSID=attacker" http://localhost:8000/kasir/membership/download-contract/1

# Expected Response:
# ❌ 403 Forbidden atau
# ✅ Redirect to /access-denied
# ✅ Audit log: "IDOR_ATTEMPT - Contract Access"
```

---

## 🎯 SKENARIO 2: Privilege Escalation

### Deskripsi

Kasir (role: kasir) mencoba mengakses fitur admin atau mengubah role-nya sendiri.

### Attack Vector

#### Attack 2.1: Direct Admin URL Access

```bash
# Kasir mencoba akses admin dashboard
GET /admin/users
GET /admin/security/audit-log
GET /admin/fake-money/statistics

# Expected:
# ❌ 403 Forbidden
# ❌ Redirect to /access-denied
```

#### Attack 2.2: API Privilege Escalation

```bash
# Kasir mencoba akses admin endpoint
POST /api/admin/products
{
    "name": "Product",
    "price": 100000
}

# Expected:
# ❌ 403 Unauthorized
# ✅ Logged to audit as privilege escalation attempt
```

#### Attack 2.3: Role Manipulation via Request

```bash
# Kasir mencoba ubah role-nya ke admin
POST /api/users/update-profile
{
    "name": "Kasir A",
    "role": "admin"  # Direktmanipulasi
}

# Expected:
# ❌ Role tidak berubah (backend ignore)
# ✅ Logged as attempted privilege escalation
```

#### Attack 2.4: Session Hijacking / Elevation

```bash
# Kasir coba edit middleware response atau session
# Manipulasi cookie untuk claim admin access

# Expected:
# ✅ Session validation gagal
# ✅ IP + User-Agent fingerprint mismatch detected
# ✅ Session terminated
```

### System Response (PROTECTED)

✅ **Server harus:**

1. Check role sebelum akses endpoint
2. Validate role dari database (tidak trust client)
3. Log privilege escalation attempts dengan severity="critical"
4. Redirect ke access denied
5. Optionally: Trigger alert/ban untuk suspicious activity

```php
// Middleware Protection
class CheckRole
{
    public function handle($request, Closure $next, $role)
    {
        if (!auth()->user() || auth()->user()->role !== $role) {
            // Privilege escalation attempt
            SecurityLog::logEvent(
                'PRIVILEGE_ESCALATION',
                "User {$role} attempted access to {$request->path()}",
                auth()->id(),
                severity: 'critical',
                detected_attack: true
            );

            return response()->view('errors.403', [], 403);
        }

        return $next($request);
    }
}
```

### Testing the Privilege Escalation Protection

**Test Case 2.1: Kasir Access Admin Dashboard**

```bash
# Login sebagai kasir
curl -c cookies.txt -d "email=kasir@test.com&password=..." http://localhost:8000/login

# Try access admin
curl -b cookies.txt http://localhost:8000/admin/security/audit-log

# Expected Response:
# ❌ 403 Forbidden
# ✅ Redirect to /access-denied
# ✅ Audit log: "PRIVILEGE_ESCALATION - Admin Access Attempt"
```

**Test Case 2.2: Role Parameter Manipulation**

```bash
# Intercept request, add role parameter
POST /api/users/update-profile
{
    "name": "Kasir A",
    "email": "kasir@test.com",
    "role": "admin"  # Injected
}

# Expected Response:
# ✅ Role field ignored
# ✅ Still kasir in database
# ✅ Audit log: "ATTEMPTED_ROLE_ESCALATION"
```

---

## 🎯 SKENARIO 3: Price Manipulation

### Deskripsi

Attacker mencoba mengubah harga produk selama transaksi atau memanipulasi total harga.

### Attack Vector

#### Attack 3.1: Harga Diubah di Frontend

```bash
# Kasir menambah item via API dengan harga palsu
POST /kasir/pos/add-item
{
    "product_id": 5,
    "quantity": 2,
    "price": 5000  # DIRUBAH dari harga sebenarnya Rp50.000
}

# Backend vulnerable:
# Menggunakan harga dari request, bukan dari database
# Total: Rp10.000 (seharusnya Rp100.000)
```

#### Attack 3.2: Direct Database Manipulation

```sql
-- Attacker coba ubah harga produk di database
UPDATE products
SET price = 1000
WHERE id = 1;

-- Atau update cart item:
UPDATE cart_items
SET price = 5000, total_price = 10000
WHERE id = 1;
```

#### Attack 3.3: Discount Manipulation

```bash
# Apply discount ilegal
POST /kasir/pos/apply-discount
{
    "discount_percentage": 99  # Kasir cuma bisa 10%
}

# Expected:
# ❌ Rejected (max discount 10%)
# ✅ Logged as fraud attempt
```

#### Attack 3.4: Manual Total Edit

```bash
# Attacker intercept request, ubah total
POST /kasir/pos/complete-transaction
{
    "items": [...],
    "subtotal": 100000,
    "tax": 10000,
    "total": 5000  # DIRUBAH dari 110000
}
```

### System Response (PROTECTED)

✅ **Server harus:**

1. SELALU fetch harga dari database, tidak trust client
2. Recalculate subtotal + tax di backend
3. Validate bahwa submitted total = calculated total
4. Jika tidak match: reject transaction
5. Log attempt sebagai price manipulation/fraud

```php
// Backend Protection
public function addItem(Request $request)
{
    $product = Product::findOrFail($request->product_id);
    $quantity = $request->quantity;

    // SECURITY: Use database price, NOT client price
    $unitPrice = $product->price;
    $itemTotal = $unitPrice * $quantity;

    // Store dalam cart
    Cart::create([
        'user_id' => auth()->id(),
        'product_id' => $product->id,
        'quantity' => $quantity,
        'unit_price' => $unitPrice,  // From database
        'total_price' => $itemTotal
    ]);

    return response()->json(['success' => true]);
}

public function completeTransaction(Request $request)
{
    $cartItems = Cart::where('user_id', auth()->id())->get();

    // Recalculate pada backend
    $calculatedSubtotal = $cartItems->sum('total_price');
    $calculatedTax = $calculatedSubtotal * 0.1;
    $calculatedTotal = $calculatedSubtotal + $calculatedTax;

    // Validate dengan request
    if ($request->total != $calculatedTotal) {
        // PRICE MISMATCH DETECTED
        SecurityLog::logEvent(
            'PRICE_MANIPULATION',
            "Total mismatch: Submitted={$request->total}, Calculated={$calculatedTotal}",
            auth()->id(),
            severity: 'critical',
            detected_attack: true
        );

        return response()->json([
            'success' => false,
            'error' => 'Price validation failed'
        ], 400);
    }

    // Proceed with transaction
    return $this->saveTransaction($cartItems, $calculatedTotal);
}
```

### Testing the Price Manipulation Protection

**Test Case 3.1: Harga di-set di Frontend**

```bash
# POST add-item dengan harga palsu
curl -X POST http://localhost:8000/kasir/pos/add-item \
  -H "Content-Type: application/json" \
  -d '{
    "product_id": 1,
    "quantity": 1,
    "price": 1000
  }'

# Expected Response:
# ✅ Backend fetch price dari database
# ✅ Item added dengan harga correct
# ❌ Harga 1000 di-ignore
```

**Test Case 3.2: Total Mismatch Detection**

```bash
# Calculate normal: 100.000 + 10.000 tax = 110.000
# But submit dengan total: 50.000

POST http://localhost:8000/kasir/pos/complete-transaction
{
    "items": [...actual items...],
    "subtotal": 100000,
    "tax": 10000,
    "total": 50000  // MANIPULATED
}

# Expected Response:
# ❌ 400 Bad Request
# ✅ Error message: "Price validation failed"
# ✅ Transaction NOT saved
# ✅ Audit log: "PRICE_MANIPULATION - Total mismatch"
# ✅ Severity: "critical"
```

**Test Case 3.3: Discount Over-limit**

```bash
# Try apply 99% discount (max allowed: 10%)
POST http://localhost:8000/kasir/pos/apply-discount
{
    "discount_percentage": 99
}

# Expected Response:
# ❌ 400 Bad Request
# ✅ Error: "Discount exceeds maximum (10%)"
# ✅ Audit log: "DISCOUNT_FRAUD_ATTEMPT"
```

---

## 🛡️ Security Logging & Monitoring

### Audit Log Entries for Each Attack

#### Format: SecurityLog

```sql
INSERT INTO security_logs (
    user_id,
    action,
    module,
    description,
    ip_address,
    user_agent,
    severity,
    detected_attack,
    created_at
)
```

#### Example 1: IDOR Attempt

```json
{
  "user_id": 2,
  "action": "IDOR_ATTEMPT",
  "module": "transactions",
  "description": "Unauthorized access to transaction #5 (belongs to user 3)",
  "ip_address": "192.168.1.100",
  "user_agent": "Mozilla/5.0...",
  "severity": "danger",
  "detected_attack": true,
  "created_at": "2024-01-15 10:30:45"
}
```

#### Example 2: Privilege Escalation

```json
{
  "user_id": 2,
  "action": "PRIVILEGE_ESCALATION",
  "module": "auth",
  "description": "Kasir user attempted to access /admin/users (requires admin role)",
  "ip_address": "192.168.1.100",
  "user_agent": "Mozilla/5.0...",
  "severity": "critical",
  "detected_attack": true,
  "created_at": "2024-01-15 10:31:00"
}
```

#### Example 3: Price Manipulation

```json
{
  "user_id": 2,
  "action": "PRICE_MANIPULATION",
  "module": "pos",
  "description": "Transaction total mismatch: Submitted=50000, Calculated=110000",
  "ip_address": "192.168.1.100",
  "user_agent": "Mozilla/5.0...",
  "severity": "critical",
  "detected_attack": true,
  "created_at": "2024-01-15 10:31:15"
}
```

### Viewing Attack Logs

```bash
# Admin view semua security logs
GET /admin/security/audit-log?filter=detected_attack

# Filter by attack type
GET /admin/security/audit-log?action=IDOR_ATTEMPT
GET /admin/security/audit-log?action=PRIVILEGE_ESCALATION
GET /admin/security/audit-log?action=PRICE_MANIPULATION

# View high-severity attacks
GET /admin/security/audit-log?severity=critical
```

---

## 📊 Attack Detection Responses

### Response 403 Forbidden (IDOR / Privilege Escalation)

```json
HTTP/1.1 403 Forbidden
Content-Type: application/json

{
    "success": false,
    "error": "Unauthorized",
    "message": "You don't have permission to access this resource",
    "code": 403
}
```

### Response 400 Bad Request (Price Manipulation)

```json
HTTP/1.1 400 Bad Request
Content-Type: application/json

{
    "success": false,
    "error": "Validation Error",
    "message": "Price validation failed",
    "details": "Total mismatch: Expected 110000, Got 50000",
    "code": 400
}
```

### HTML Response: Access Denied

```html
HTTP/1.1 403 Forbidden Content-Type: text/html

<!DOCTYPE html>
<html>
  <head>
    <title>Access Denied</title>
  </head>
  <body>
    <div class="error-container">
      <h1>❌ Access Denied</h1>
      <p>You don't have permission to access this resource.</p>
      <p>
        This incident has been logged and will be reviewed by administrators.
      </p>
      <a href="/dashboard">Return to Dashboard</a>
    </div>
  </body>
</html>
```

---

## ✅ Testing Checklist

### IDOR Testing

- [ ] Kasir 1 cannot access Kasir 2's transactions
- [ ] Member A cannot download Member B's contracts
- [ ] Member cannot edit other member profiles
- [ ] Admin requests are properly verified
- [ ] Failed attempts logged with severity=danger
- [ ] Response is 403 Forbidden

### Privilege Escalation Testing

- [ ] Kasir cannot access /admin routes
- [ ] Kasir cannot call admin endpoints
- [ ] Role cannot be escalated via request parameter
- [ ] Session fingerprinting prevents token theft
- [ ] Failed attempts logged with severity=critical
- [ ] Suspicious IP/User-Agent detected and blocked

### Price Manipulation Testing

- [ ] Frontend price is ignored, DB price used
- [ ] Total mismatch is detected and rejected
- [ ] Discount over limit is rejected
- [ ] Tax calculation is verified on backend
- [ ] Cart recalculation is accurate
- [ ] Failed attempts logged with severity=critical
- [ ] Transaction is NOT saved if validation fails

---

## 🔍 Monitoring & Alerting

### Real-time Alert Triggers

```
🚨 CRITICAL ALERTS:
1. Price manipulation attempt → Notify admin immediately
2. Privilege escalation attempt → Block user + Notify
3. Multiple IDOR attempts (>5/hour) → Rate limit + Lock account
4. Session hijacking detected → Terminate session + Force re-login
5. SQL Injection pattern detected → Block request + Alert
```

### Daily Security Report

```
Security Report - 2024-01-15
============================
Total Requests: 1,245
Suspicious Requests: 12
Security Events:
  - PRICE_MANIPULATION: 2
  - PRIVILEGE_ESCALATION: 3
  - IDOR_ATTEMPT: 4
  - SQL_INJECTION_DETECTED: 2
  - XSS_DETECTED: 1

Top Threats:
1. User #5 (kasir) - 3 privilege escalation attempts
2. User #8 (member) - 2 IDOR attempts
3. IP 192.168.1.50 - 4 SQL injection patterns

Recommended Actions:
- Disable User #5 account
- Verify User #8 identity
- Block IP 192.168.1.50
```

---

## 🎓 Key Security Principles

### 1. Backend Validation (Always!)

```
✅ DO:
- Always fetch data from database
- Always recalculate totals
- Always verify user ownership
- Always check role on server

❌ DON'T:
- Trust client-submitted values
- Use client role/permission data
- Accept frontend calculations
- Skip authorization checks
```

### 2. Fail Secure

```
✅ DO:
- Default deny (fail secure)
- Redirect to access denied
- Log suspicious activity
- Rate limit after N attempts

❌ DON'T:
- Default allow
- Silent failures
- Ignore security logs
- Allow unlimited retries
```

### 3. Defense in Depth

```
Layer 1: Input Validation
Layer 2: Authorization (role check)
Layer 3: Business Logic (recalculation)
Layer 4: Logging (audit trail)
Layer 5: Alerting (real-time monitoring)
```

---

## 📚 References

- OWASP Top 10: https://owasp.org/www-project-top-ten/
- IDOR: https://owasp.org/www-community/attacks/Insecure_Direct_Object_References
- Privilege Escalation: https://owasp.org/www-community/attacks/Privilege_escalation
- Price Manipulation: Business Logic Vulnerability

---

**Last Updated**: 2024
**Version**: 1.0
**Status**: Ready for Testing
