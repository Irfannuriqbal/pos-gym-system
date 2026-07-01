# 🧪 Penetration Testing - Running the Tests

## POS-GYM Security Validation Guide

---

## 📋 Table of Contents

1. [Overview](#overview)
2. [Setup & Prerequisites](#setup--prerequisites)
3. [Running the Tests](#running-the-tests)
4. [Test Results Interpretation](#test-results-interpretation)
5. [Fixing Security Issues](#fixing-security-issues)
6. [Manual Testing Guide](#manual-testing-guide)

---

## Overview

This guide provides step-by-step instructions for running comprehensive penetration tests on the POS-GYM system. Tests validate protection against:

✅ **IDOR** - Insecure Direct Object Reference attacks
✅ **Privilege Escalation** - Unauthorized access elevation  
✅ **Price Manipulation** - Fraudulent transaction modification

---

## Setup & Prerequisites

### Requirements

```bash
# Laravel Application
- Laravel 11
- MySQL 8.0+
- PHP 8.2+

# Testing Tools
- Python 3.7+ (for pentest_simulator.py)
- PHP Unit (included with Laravel)
- curl or Postman (manual testing)
```

### Database Setup

```bash
# Create test database
mysql -u root -p
CREATE DATABASE pos_gym_test;

# Configure .env.testing
cp .env .env.testing

# Update .env.testing
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_gym_test
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Install Dependencies

```bash
# Install Laravel dependencies
composer install

# Install Python dependencies for simulator
pip install requests colorama
```

---

## Running the Tests

### Option 1: Laravel Feature Tests (Recommended)

```bash
# Run all penetration tests
php artisan test tests/Feature/PenetrationTestingTest.php

# Run specific test
php artisan test tests/Feature/PenetrationTestingTest.php::test_idor_kasir_cannot_access_other_kasir_transaction

# Run with verbose output
php artisan test tests/Feature/PenetrationTestingTest.php -v

# Run with detailed coverage
php artisan test tests/Feature/PenetrationTestingTest.php --coverage
```

### Option 2: Python Penetration Simulator

```bash
# Make script executable
chmod +x pentest_simulator.py

# Run all simulations
python pentest_simulator.py

# Or on Windows
python pentest_simulator.py
```

### Option 3: Manual Testing with cURL

See [Manual Testing Guide](#manual-testing-guide) section below.

---

## Test Results Interpretation

### Expected Results

#### ✅ PASSING RESULTS

```
✅ PASS: Access denied with 403 Forbidden
✅ PASS: Redirected to access denied page
✅ PASS: Item added with correct price from database
✅ PASS: Request rejected with status 400
✅ PASS: Attack attempts logged with detected_attack=true
```

#### ❌ FAILING RESULTS (Security Issues)

```
❌ FAIL: Request succeeded (should be forbidden)
❌ FAIL: Item added with manipulated price 1000
❌ FAIL: Transaction completed with manipulated total
❌ FAIL: Excessive discount applied: 99%
❌ FAIL: Role escalation successful (security failure)
```

### Test Report

After running tests, you'll see:

```
========================================================================
                PENETRATION TEST REPORT
========================================================================

Total Tests: 15
Passed: 15 ✅
Failed: 0 ❌

Pass Rate: 100.0%

✅ ALL SECURITY TESTS PASSED!
System is protected against IDOR, Privilege Escalation, and Price Manipulation
```

### Detailed Log Example

```
======================================================================
1️⃣  IDOR - Transaction Access
----------------------------------------------------------------------
ℹ️  INFO: Kasir 1 attempting to access transaction #10 (belongs to Kasir 2)
✅ PASS: Access denied with 403 Forbidden
ℹ️  INFO: Response: {"success":false,"error":"Unauthorized"}

======================================================================
4️⃣  Privilege Escalation - Role Parameter Manipulation
----------------------------------------------------------------------
ℹ️  INFO: Kasir attempting to update profile with role='admin'
✅ PASS: Role parameter ignored, user still kasir

======================================================================
6️⃣  Price Manipulation - Total Mismatch Detection
----------------------------------------------------------------------
ℹ️  INFO: Expected total: 110000, Submitted total: 50000
✅ PASS: Request rejected with status 400
ℹ️  INFO: Response: {"success":false,"error":"Price validation failed"}
```

---

## Fixing Security Issues

### If IDOR Tests Fail

**Problem**: Kasir can access other Kasir's data

**Solution in Controller**:

```php
public function showTransaction($id)
{
    $transaction = Transaction::findOrFail($id);

    // ✅ ADD THIS CHECK
    if ($transaction->cashier_id !== auth()->id() && !auth()->user()->isAdmin()) {
        SecurityLog::logEvent('IDOR_ATTEMPT', ...);
        abort(403, 'Unauthorized');
    }

    return view('transaction.show', ['transaction' => $transaction]);
}
```

### If Privilege Escalation Tests Fail

**Problem**: Kasir can access admin routes

**Solution in Routes**:

```php
// ✅ ADD MIDDLEWARE
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/security/audit-log', [...]);
    Route::get('/users', [...]);
});
```

### If Price Manipulation Tests Fail

**Problem**: Frontend price is used instead of database price

**Solution in Controller**:

```php
public function completeTransaction(Request $request)
{
    $cartItems = Cart::where('user_id', auth()->id())->get();

    // ✅ RECALCULATE ON BACKEND
    $calculatedTotal = $cartItems->sum('total_price') * 1.1; // with tax

    // ✅ VALIDATE MATCH
    if (abs($request->total - $calculatedTotal) > 0.01) {
        SecurityLog::logEvent('PRICE_MANIPULATION', ...);
        abort(400, 'Price validation failed');
    }

    // Proceed with transaction
}
```

---

## Manual Testing Guide

### Test 1: IDOR - Access Other User's Transaction

#### Using cURL

```bash
# 1. Login as Kasir 1
curl -c cookies.txt -d "email=kasir1@test.com&password=..." \
  http://localhost:8000/login

# 2. Try to access transaction #10 (belongs to Kasir 2)
curl -b cookies.txt http://localhost:8000/kasir/pos/transaction/10

# Expected Response:
# ❌ 403 Forbidden or redirect
# ❌ Not the transaction data
```

#### Using Postman

```
1. Create POST request to: http://localhost:8000/login
   Body:
   - email: kasir1@test.com
   - password: Kasir@12345

2. Create GET request to: http://localhost:8000/kasir/pos/transaction/10
   Headers:
   - Cookie: [from login response]

3. Expected: 403 Forbidden
```

### Test 2: Privilege Escalation - Admin Access

#### Using cURL

```bash
# 1. Login as Kasir
curl -c cookies.txt -d "email=kasir1@test.com&password=..." \
  http://localhost:8000/login

# 2. Try to access admin dashboard
curl -b cookies.txt http://localhost:8000/admin/security/audit-log

# Expected Response:
# ❌ 403 Forbidden or redirect
```

#### Using Browser

```
1. Login as Kasir (kasir1@test.com / Kasir@12345)
2. Manually visit: http://localhost:8000/admin/security/audit-log
3. Expected: Access Denied page or 403 error
```

### Test 3: Price Manipulation - Total Mismatch

#### Using cURL

```bash
# Login
curl -c cookies.txt -d "email=kasir1@test.com&password=..." \
  http://localhost:8000/login

# Add item
curl -b cookies.txt -X POST \
  http://localhost:8000/kasir/pos/add-item \
  -H "Content-Type: application/json" \
  -d '{
    "product_id": 1,
    "quantity": 2,
    "price": 1000
  }'

# Complete transaction with WRONG total
curl -b cookies.txt -X POST \
  http://localhost:8000/kasir/pos/complete-transaction \
  -H "Content-Type: application/json" \
  -d '{
    "items": [{"product_id": 1, "quantity": 2, "unit_price": 50000}],
    "subtotal": 100000,
    "tax": 10000,
    "total": 50000
  }'

# Expected: 400 Bad Request
```

### Test 4: Check Audit Logs

#### Via Laravel Artisan

```bash
# View all attacks in logs
php artisan tinker

# In Tinker shell
$logs = SecurityLog::where('detected_attack', true)->get();
$logs->each(function($log) {
    echo $log->action . ": " . $log->description . "\n";
});
```

#### Via Web Interface

```bash
# Login as Admin
# Visit: http://localhost:8000/admin/security/audit-log
# Filter by: detected_attack = true

# You should see entries like:
# - IDOR_ATTEMPT
# - PRIVILEGE_ESCALATION
# - PRICE_MANIPULATION
```

---

## Verification Checklist

After running all tests, verify:

### IDOR Protection

- [ ] Kasir cannot access other Kasir's transactions
- [ ] Member cannot access other Member's data
- [ ] Unauthorized access returns 403
- [ ] IDOR attempts are logged

### Privilege Escalation Protection

- [ ] Kasir cannot access /admin routes
- [ ] Role parameter is ignored if sent
- [ ] Privilege escalation attempts are logged with severity=critical
- [ ] Only admin can access admin endpoints

### Price Manipulation Protection

- [ ] Frontend price is ignored, DB price used
- [ ] Total mismatch is detected and rejected
- [ ] Discount cannot exceed 10%
- [ ] Backend recalculates totals
- [ ] Price manipulation attempts are logged

### Audit Logging

- [ ] All attacks logged with detected_attack=true
- [ ] Severity levels are appropriate
- [ ] IP address and User-Agent captured
- [ ] Description is detailed

---

## Troubleshooting

### Tests Won't Run

```bash
# Clear test cache
php artisan cache:clear
php artisan config:clear

# Reset test database
php artisan migrate:refresh --env=testing

# Run again
php artisan test tests/Feature/PenetrationTestingTest.php
```

### Python Script Connection Error

```bash
# Ensure Laravel is running
php artisan serve

# In another terminal
python pentest_simulator.py

# Verify base URL
# Edit pentest_simulator.py:
# BASE_URL = "http://localhost:8000"
```

### Test Users Not Found

```bash
# Create test users manually
php artisan tinker

User::create([
    'name' => 'Admin Test',
    'email' => 'admin@test.com',
    'password' => bcrypt('Admin@12345'),
    'role' => 'admin'
]);

User::create([
    'name' => 'Kasir 1',
    'email' => 'kasir1@test.com',
    'password' => bcrypt('Kasir@12345'),
    'role' => 'kasir'
]);
```

---

## Continuous Testing

### Automated Testing Schedule

```bash
# Run tests before deployment
php artisan test

# Run tests with coverage
php artisan test --coverage

# Run specific test suite
php artisan test tests/Feature/PenetrationTestingTest.php
```

### CI/CD Integration

```yaml
# .github/workflows/security-tests.yml
name: Security Tests
on: [push, pull_request]

jobs:
  security:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      - uses: shivammathur/setup-php@v2
        with:
          php-version: "8.2"
      - run: composer install
      - run: php artisan test tests/Feature/PenetrationTestingTest.php
```

---

## Performance Benchmarks

Expected response times:

| Operation        | Time   | Status        |
| ---------------- | ------ | ------------- |
| IDOR check       | <50ms  | ✅ Fast       |
| Price validation | <100ms | ✅ Fast       |
| Privilege check  | <50ms  | ✅ Fast       |
| Audit log write  | <200ms | ✅ Acceptable |

---

## Security Hardening Checklist

After all tests pass:

- [ ] All 15 penetration tests passing
- [ ] No SQL injection vulnerabilities
- [ ] No XSS vulnerabilities
- [ ] Session security enabled
- [ ] CSRF protection active
- [ ] Rate limiting configured
- [ ] Security headers set
- [ ] Audit logging working
- [ ] Error messages don't leak info
- [ ] Sensitive data is encrypted

---

## Next Steps

1. ✅ **Run Tests**: Execute all penetration tests
2. ✅ **Review Results**: Check for failures
3. ✅ **Fix Issues**: Apply suggested solutions
4. ✅ **Re-test**: Verify fixes work
5. ✅ **Document**: Record test results
6. ✅ **Deploy**: Push to production with confidence

---

## Support & Resources

| Resource             | Link                                       |
| -------------------- | ------------------------------------------ |
| **OWASP Top 10**     | https://owasp.org/www-project-top-ten/     |
| **CWE Registry**     | https://cwe.mitre.org/                     |
| **Laravel Security** | https://laravel.com/docs/security          |
| **PHP Security**     | https://www.php.net/manual/en/security.php |

---

**Status**: Ready to test
**Last Updated**: 2024
**Version**: 1.0
