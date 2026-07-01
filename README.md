# POS GYM SYSTEM - Installation & Setup Guide

Sistem Transaksi Point of Sales dan Membership E-Contract dengan Fitur Keamanan SSDLC

## Table of Contents

1. [Prerequisites](#prerequisites)
2. [Installation](#installation)
3. [Configuration](#configuration)
4. [Running the Application](#running-the-application)
5. [Features](#features)
6. [Security Features](#security-features)
7. [Testing](#testing)

---

## Prerequisites

### System Requirements

- **PHP**: 8.2 or higher
- **MySQL**: 8.0 or higher
- **Python**: 3.8 or higher
- **Node.js**: 16 or higher (for frontend build tools)
- **Composer**: Latest version
- **Git**: For version control

### Required Services

- Apache/Nginx web server
- MySQL database server
- Python with pip

---

## Installation

### Step 1: Clone or Extract Project

```bash
cd "C:\Users\irfan\OneDrive\Documents\Irfan Nur Iqbal\KULIAH\Semester 6\TRANSAKSI ELEKTRONIK\Tugas\pos-gym-system"
```

### Step 2: Install Laravel Dependencies

```bash
cd laravel-app

# Install PHP dependencies
composer install

# Copy environment file
copy .env.example .env

# Generate application key
php artisan key:generate

# Create symlink for storage
php artisan storage:link
```

### Step 3: Database Setup

```bash
# Create database
mysql -u root -p
CREATE DATABASE pos_gym_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;

# Run migrations
php artisan migrate

# Seed dummy data
php artisan db:seed
```

### Step 4: Install Python Flask API Dependencies

```bash
cd ../python-flask-api

# Create virtual environment
python -m venv venv

# Activate virtual environment
# Windows:
venv\Scripts\activate
# Linux/Mac:
source venv/bin/activate

# Install dependencies
pip install -r requirements.txt
```

### Step 5: Setup Dataset for Fake Money Detection

```bash
# Dataset folders are already created at:
# pos-gym-system/dataset/asli/      (genuine money samples)
# pos-gym-system/dataset/palsu/     (fake money samples)

# Add sample images (JPG format) to these folders
# The system will work better with more samples
```

---

## Configuration

### Laravel (.env file)

```env
APP_NAME="POS Gym System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_gym_system
DB_USERNAME=root
DB_PASSWORD=

# Flask API Configuration
FLASK_API_URL=http://localhost:5000
FLASK_API_FAKE_MONEY_DETECTION=/api/detect-fake-money

# Security Configuration
ENABLE_SECURITY_LOG=true
ENABLE_AUDIT_LOG=true
ENABLE_CSRF_PROTECTION=true
```

### Database Configuration

Update your database credentials in `.env` file if needed.

---

## Running the Application

### Terminal 1: Start Laravel Development Server

```bash
cd laravel-app
php artisan serve
# Server will run at http://localhost:8000
```

### Terminal 2: Start Flask API

```bash
cd python-flask-api

# Activate virtual environment (if not already activated)
# Windows:
venv\Scripts\activate

# Run Flask server
python app.py
# API will run at http://localhost:5000
```

### Terminal 3: Optional - Run Queue Worker (if using async tasks)

```bash
cd laravel-app
php artisan queue:work
```

---

## Features

### 1. Authentication & Authorization

- **Login System**: Email-based authentication
- **Role-Based Access Control (RBAC)**:
  - Admin: Full system access
  - Kasir: Limited to POS, Membership, and Scanner

```
Login Credentials:
- Admin: admin@gym.local / admin123
- Kasir: kasir@gym.local / kasir123
```

### 2. Admin Dashboard

- Total revenue statistics
- Transaction history
- Member statistics
- Security monitoring
- Audit logs
- Fake money detection statistics

### 3. Kasir Dashboard

- Quick access to POS
- Today's revenue
- Recent transactions
- Membership registration

### 4. POS System

- Product catalog with categories:
  - Sarung Tinju
  - Hand Wrap
  - Minuman
  - Personal Trainer
- Shopping cart functionality
- Automatic subtotal calculation
- Multiple payment methods (Cash, Card, Transfer)
- Receipt printing
- Transaction history

### 5. Membership System

- Member registration
- NIK validation
- Package selection:
  - Basic: Rp 299.000/bulan
  - Standard: Rp 499.000/bulan
  - Premium: Rp 799.000/bulan
- Auto-generated E-Contract PDF
- Waiver of Liability document
- Contract signing workflow

### 6. Fake Money Detection

- Webcam-based scanning
- OpenCV-based analysis
- Real-time detection
- Confidence scoring
- Detection history logging

### 7. Security Features

- CSRF Protection
- XSS Filtering
- SQL Injection Prevention
- Input Validation & Sanitization
- Security Headers:
  - X-Frame-Options: DENY
  - X-Content-Type-Options: nosniff
  - X-XSS-Protection: 1; mode=block
  - Strict-Transport-Security
- Rate Limiting
- Session Security
- Audit Logging

---

## Security Features (SSDLC Implementation)

### 1. Authentication & Session Management

- Bcrypt password hashing
- Session regeneration after login
- Secure session storage
- Session expiration

### 2. Authorization (RBAC)

- Role-based middleware
- Route protection
- Action-level authorization checks
- Audit logging for unauthorized attempts

### 3. Input Validation & Sanitization

- Server-side validation on all inputs
- HTML entity encoding
- XSS prevention through strip_tags and htmlspecialchars
- Request validation middleware

### 4. Data Protection

- Price validation on backend (prevent price manipulation)
- IDOR protection in controllers
- Transaction ownership verification
- Secure API communication

### 5. Audit Logging

- All security events logged
- Failed login attempts tracked
- Unauthorized access attempts logged
- Sensitive action logging
- Searchable audit log interface

### 6. Security Monitoring

- Real-time attack detection
- Attack statistics dashboard
- Severity-based categorization
- Detailed event logging

---

## Pentest Simulation

The system includes security pentest simulation modules to demonstrate vulnerabilities and protections:

### 1. IDOR (Insecure Direct Object Reference) Test

**Location**: Admin → Security & Audit → Pentest Simulation

**Test**: Try to access another user's transaction

**Expected Result**: Access denied with security log entry

```
POST /admin/security/test-idor
{
    "transaction_id": 999
}
```

### 2. Price Manipulation Test

**Test**: Try to submit manipulated product price

**Expected Result**: Prices validated against database, invalid prices rejected

```
POST /admin/security/test-price-manipulation
{
    "product_id": 1,
    "manipulated_price": 0.99
}
```

### 3. Privilege Escalation Test

**Test**: Try to escalate user role

**Expected Result**: Privilege escalation blocked, attempt logged

```
POST /admin/security/test-privilege-escalation
{
    "target_role": "admin"
}
```

---

## Directory Structure

```
pos-gym-system/
├── laravel-app/
│   ├── app/
│   │   ├── Models/
│   │   │   ├── User.php
│   │   │   ├── Product.php
│   │   │   ├── Transaction.php
│   │   │   ├── TransactionDetail.php
│   │   │   ├── Member.php
│   │   │   ├── Contract.php
│   │   │   ├── SecurityLog.php
│   │   │   └── FakeMoneyLog.php
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── AuthController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── POSController.php
│   │   │   │   ├── MembershipController.php
│   │   │   │   ├── SecurityController.php
│   │   │   │   ├── FakeMoneyController.php
│   │   │   │   └── ProductController.php
│   │   │   └── Middleware/
│   │   │       ├── CheckRole.php
│   │   │       ├── AuditLog.php
│   │   │       ├── SecurityHeaderMiddleware.php
│   │   │       └── ValidateInput.php
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   ├── resources/views/
│   │   ├── auth/
│   │   ├── admin/
│   │   ├── kasir/
│   │   └── layouts/
│   ├── routes/
│   │   ├── web.php
│   │   └── api.php
│   ├── public/
│   │   ├── css/
│   │   └── js/
│   └── storage/
│       └── app/contracts/
│
├── python-flask-api/
│   ├── app.py
│   ├── requirements.txt
│   └── dataset/
│       ├── asli/           (genuine money samples)
│       └── palsu/          (fake money samples)
│
├── documentation/
│   ├── SSDLC.md
│   ├── ARCHITECTURE.md
│   └── SECURITY.md
│
└── README.md
```

---

## Database Schema

### Users Table

```
id, name, email, password, role, is_active, email_verified_at, created_at, updated_at
```

### Products Table

```
id, name, description, category, price, stock, sku, created_at, updated_at
```

### Transactions Table

```
id, transaction_number, cashier_id, subtotal, total, payment_method,
payment_status, notes, created_at, updated_at
```

### Members Table

```
id, name, nik, phone, email, membership_package, duration_months,
start_date, end_date, signature_path, status, created_at, updated_at
```

### Contracts Table

```
id, member_id, contract_number, file_path, contract_type, status,
created_by, created_at, updated_at
```

### SecurityLogs Table

```
id, user_id, action, description, ip_address, user_agent, severity,
module, detected_attack, created_at, updated_at
```

---

## Troubleshooting

### Issue: Cannot connect to database

**Solution**: Verify MySQL is running and credentials in .env are correct

```bash
mysql -u root -p
SHOW DATABASES;
```

### Issue: Flask API not responding

**Solution**: Check if Flask server is running on port 5000

```bash
# Verify port
netstat -an | findstr :5000
```

### Issue: Permission denied when creating files

**Solution**: Set proper permissions on storage directory

```bash
# On Linux/Mac:
chmod -R 775 storage bootstrap/cache

# On Windows (via Git Bash):
attrib -R /S storage bootstrap/cache
```

---

## Performance Tips

1. **Enable Query Caching**: Configure MySQL query caching
2. **Use Indexes**: Database migrations already include indexes
3. **Enable Opcache**: Configure PHP Opcache for production
4. **Compress Assets**: Minify CSS and JavaScript
5. **CDN**: Use CDN for static assets in production

---

## Security Checklist

- [ ] Change default passwords
- [ ] Update environment variables (.env)
- [ ] Enable HTTPS in production
- [ ] Set `APP_DEBUG=false` in production
- [ ] Configure firewall rules
- [ ] Enable database backups
- [ ] Set up SSL certificate
- [ ] Configure CORS properly
- [ ] Enable rate limiting
- [ ] Review security logs regularly

---

## Support & Documentation

For detailed security documentation, see:

- `documentation/SSDLC.md` - SSDLC Implementation Details
- `documentation/ARCHITECTURE.md` - System Architecture
- `documentation/SECURITY.md` - Security Guidelines

---

## License

This project is for educational purposes.

---

**Last Updated**: 2024

For questions or issues, contact the development team.
