# Security Guidelines & Best Practices

## Penggunaan Aplikasi secara Aman

### 1. Administrator Guidelines

#### Akses Administrator

```
Email: admin@gym.local
Password: admin123

⚠️ PENTING: Ubah password default segera setelah first login!
```

#### Tanggung Jawab Administrator

1. **Monitoring Keamanan**
   - Review audit log secara berkala
   - Monitor untuk aktivitas mencurigakan
   - Check failed login attempts
   - Monitor privilege escalation attempts

2. **User Management**
   - Create dan manage kasir accounts
   - Deactivate unused accounts
   - Review user permissions
   - Monitor user activities

3. **System Updates**
   - Update dependencies regularly
   - Apply security patches
   - Backup database regularly
   - Monitor system health

4. **Access Control**
   - Restrict admin access to specific IPs
   - Use strong passwords (min 16 chars)
   - Enable 2FA if available
   - Log out after use

### 2. Kasir Guidelines

#### Akses Kasir

```
Email: kasir@gym.local
Password: kasir123

⚠️ PENTING: Ubah password default segera setelah first login!
```

#### POS Transaction Security

1. **Verify Product Prices**
   - Always check displayed price matches receipt
   - If discrepancy, report to admin
   - Never modify prices in frontend

2. **Transaction Verification**
   - Verify customer details before completion
   - Double-check total amount
   - Keep receipt for customer
   - Report suspicious transactions

3. **Fake Money Detection**
   - Scan cash payments whenever possible
   - Take note of scanner results
   - If fake detected, DO NOT complete transaction
   - Report to admin immediately
   - Keep records for investigation

4. **Membership Registration**
   - Verify customer identity (KTP)
   - Validate NIK format
   - Confirm package selection
   - Obtain signature on contract
   - Keep contract copy

#### Session Security

- Never share login credentials
- Always logout after session
- Don't login on public computers
- Use strong, unique passwords
- Report compromised accounts immediately

---

## Common Security Scenarios

### Scenario 1: Suspicious Login Activity

**Detection**: Multiple failed login attempts

**Response**:

1. Check audit log: Admin → Security & Audit → Audit Log
2. Search for failed login attempts
3. If account compromised:
   - Disable user account
   - Force password reset
   - Review user transactions
   - Check for unauthorized activities

**Prevention**:

- Educate users on strong passwords
- Implement account lockout after 5 attempts
- Monitor for brute force attacks

### Scenario 2: Price Manipulation Attempt

**Detection**: System prevents price modification on frontend

**How it works**:

1. Product prices stored securely in database
2. Frontend cannot modify prices
3. Backend validates all prices before transaction
4. If price mismatch detected, transaction rejected
5. Event logged to SecurityLog with "danger" severity

**Response**:

1. Review audit log for price manipulation attempts
2. Identify user attempting manipulation
3. Investigate if authorized or malicious
4. Take appropriate action

### Scenario 3: Unauthorized Access Attempt (IDOR)

**Detection**: User tries to access another user's transaction

**How it works**:

1. Each transaction linked to specific cashier
2. Backend checks transaction ownership
3. If unauthorized access attempt:
   - Request denied
   - Event logged with attack flag
   - User informed of security violation

**Response**:

1. Check Security Log for unauthorized access attempts
2. Verify if accident or intentional
3. Document incident
4. Take corrective action

### Scenario 4: Fake Money Detected

**Detection**: Fake Money Scanner identifies suspicious currency

**Response**:

1. **Immediate Action**:
   - DO NOT complete transaction
   - Politely inform customer
   - Keep money for investigation

2. **Documentation**:
   - Save scan image
   - Note customer details
   - Log transaction with notes
   - Report to admin

3. **Investigation**:
   - Check detection confidence score
   - Compare with previous detections
   - Verify physically if needed
   - Report to authorities if necessary

4. **Prevention**:
   - Always scan cash payments
   - Train staff on money characteristics
   - Maintain good dataset samples
   - Review detection statistics monthly

---

## Audit Log Interpretation

### Log Entry Structure

```
{
  "id": 1,
  "user_id": 1,
  "action": "Login",
  "description": "User admin@gym.local logged in",
  "ip_address": "192.168.1.100",
  "user_agent": "Mozilla/5.0 (Windows NT 10.0...)",
  "severity": "info",
  "module": "authentication",
  "detected_attack": false,
  "created_at": "2024-01-15 10:30:45"
}
```

### Severity Levels

- **Info**: Normal operations, informational
- **Warning**: Suspicious activity, needs monitoring
- **Danger**: Security concern, requires investigation
- **Critical**: Immediate action required, severe threat

### Common Events to Monitor

```
Action                          Severity    Module              Meaning
────────────────────────────────────────────────────────────────────────
Login                          info        authentication      User logged in
Failed Login Attempt           warning     authentication      Wrong credentials
Logout                         info        authentication      User logged out
Unauthorized Access Attempt    danger      rbac                Access denied
Price Manipulation Detected    danger      pos_system          Invalid price
Fake Money Detected            danger      fake_money_det.     Suspicious currency
Transaction Completed          info        pos_system          Transaction done
User Created                   info        user_management     New user added
```

---

## Pentest Simulation Guide

### How to Use Pentest Features

**Access**: Admin → Security & Audit → Pentest Simulation

#### Test 1: IDOR (Insecure Direct Object Reference)

```bash
# Concept: Try to access transaction not owned by you

POST /admin/security/test-idor
Content-Type: application/json

{
    "transaction_id": 999  # Try different transaction IDs
}

# Expected Response (if protected):
{
    "vulnerable": false,
    "message": "IDOR Protection Active: Access Denied",
    "attack_detected": true
}

# What it means:
- System correctly denied access to unowned transaction
- Attack attempt was logged
- This is GOOD - the system is protecting you
```

#### Test 2: Price Manipulation

```bash
# Concept: Try to modify product price on client side

POST /admin/security/test-price-manipulation
Content-Type: application/json

{
    "product_id": 1,
    "manipulated_price": 0.99  # Try to set product to 0.99
}

# Expected Response (if protected):
{
    "vulnerable": false,
    "message": "Price Manipulation Protection Active: Price Validation Failed",
    "attack_detected": true,
    "expected_price": 350000,
    "received_price": 0.99
}

# What it means:
- Backend verified price against database
- Invalid price was rejected
- Attack was logged
- Actual price (350000) returned for reference
```

#### Test 3: Privilege Escalation

```bash
# Concept: Try to elevate your role from kasir to admin

POST /admin/security/test-privilege-escalation
Content-Type: application/json

{
    "target_role": "admin"  # Try to become admin
}

# Expected Response (if protected):
{
    "vulnerable": false,
    "message": "Privilege Escalation Protection Active: Unauthorized Role Change Blocked",
    "attack_detected": true,
    "current_role": "kasir",
    "attempted_role": "admin"
}

# What it means:
- System prevented role change
- Only admins can have admin role
- Attempt was logged as critical
- Your role remains unchanged
```

---

## Password Security Policy

### Password Requirements

- **Minimum Length**: 8 characters
- **Recommended**: 16+ characters for admin accounts
- **Complexity**: Mix of uppercase, lowercase, numbers, symbols
- **Uniqueness**: Never reuse old passwords

### Examples

❌ **Bad Passwords**:

- `123456`
- `password`
- `kasir123`
- `admin`
- Birth date: `19900115`

✓ **Good Passwords**:

- `Gym@Security2024!KeyPass`
- `POS$2024#Member!Secure`
- `Tr@nsaction$Secure#2024`
- `Safe&Secure$Passwords2024`

### Password Management

1. Store passwords securely (never in plain text)
2. Use password manager
3. Change default passwords immediately
4. Never share passwords
5. Report compromised passwords immediately

---

## Data Privacy & Compliance

### Sensitive Data Protection

#### What's Considered Sensitive

- User passwords
- Customer NIK/ID
- Transaction details
- Contract content
- IP addresses
- Payment information

#### Protection Measures

- Passwords hashed with bcrypt
- Database connections encrypted
- Files stored securely
- Access logged
- Compliance with data protection laws

#### NIK (Nomor Identitas Kependudukan) Handling

- Validate format (16 digits)
- Store securely in database
- Access only for authorized users
- Include in audit logs
- Never display unnecessarily

---

## Incident Response Checklist

### When Security Incident Occurs:

```
□ 1. STOP - Do not continue operations
□ 2. ISOLATE - Disable affected accounts/systems
□ 3. DOCUMENT - Record all details and timeline
□ 4. NOTIFY - Alert administrator immediately
□ 5. INVESTIGATE - Check audit logs for root cause
□ 6. REMEDIATE - Fix vulnerability
□ 7. VERIFY - Confirm issue is resolved
□ 8. REVIEW - Learn from incident
□ 9. PREVENT - Implement preventive measures
□ 10. REPORT - Document for compliance
```

---

## Regular Maintenance Tasks

### Weekly

- [ ] Review audit logs for suspicious activity
- [ ] Check transaction reports
- [ ] Verify system functionality

### Monthly

- [ ] Review security statistics
- [ ] Analyze fake money detection accuracy
- [ ] Update product inventory
- [ ] Backup database

### Quarterly

- [ ] Security audit
- [ ] Dependency updates
- [ ] Access review
- [ ] Disaster recovery test

### Annually

- [ ] Penetration testing
- [ ] Security training
- [ ] Compliance review
- [ ] Architecture assessment

---

## Contact & Support

**Security Incident**: admin@gym.local  
**Technical Support**: support@gym.local  
**Emergency**: [Phone Number]

---

**Document Version**: 1.0  
**Last Updated**: 2024  
**Classification**: Internal Use
