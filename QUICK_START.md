# 📖 QUICK START GUIDE

## Struktur Folder Project

```
pos-gym-system/
├── 📄 README.md ................................. Installation & Setup Guide (400+ lines)
├── 📄 PROJECT_SUMMARY.md ........................ Project Overview & Statistics
├── 📄 COMPLETION_REPORT.md ..................... Deliverables & Status Report
├── 📁 documentation/
│   ├── 📄 SSDLC.md ............................. Secure Development Lifecycle (6 phases)
│   ├── 📄 ARCHITECTURE.md ...................... System Architecture & Diagrams
│   └── 📄 SECURITY_GUIDELINES.md .............. Security Best Practices & Scenarios
│
├── 📁 laravel-app/ ............................. Main Laravel Application
│   ├── 📄 .env.example ......................... Environment Template
│   ├── 📄 composer.json ........................ PHP Dependencies
│   ├── 📁 app/
│   │   ├── 📁 Models/
│   │   │   ├── 📄 User.php .................... Authentication Model
│   │   │   ├── 📄 Product.php ................ Product Model
│   │   │   ├── 📄 Transaction.php ............ Transaction Model
│   │   │   ├── 📄 TransactionDetail.php ...... Detail Model
│   │   │   ├── 📄 Member.php ................ Member Model
│   │   │   ├── 📄 Contract.php .............. Contract Model
│   │   │   ├── 📄 SecurityLog.php ........... Audit Model
│   │   │   └── 📄 FakeMoneyLog.php ......... Detection Model
│   │   │
│   │   ├── 📁 Http/
│   │   │   ├── 📁 Controllers/
│   │   │   │   ├── 📄 AuthController.php ... Authentication
│   │   │   │   ├── 📄 DashboardController.php Dashboard
│   │   │   │   ├── 📄 POSController.php ... POS System
│   │   │   │   ├── 📄 MembershipController.php Membership
│   │   │   │   ├── 📄 SecurityController.php Security & Pentest
│   │   │   │   ├── 📄 FakeMoneyController.php Detection
│   │   │   │   └── 📄 ProductController.php Product Mgmt
│   │   │   │
│   │   │   └── 📁 Middleware/
│   │   │       ├── 📄 CheckRole.php ........ RBAC Middleware
│   │   │       ├── 📄 AuditLog.php ........ Logging Middleware
│   │   │       ├── 📄 ValidateInput.php .. Input Validation
│   │   │       └── 📄 SecurityHeaderMiddleware.php
│   │   │
│   │   ├── 📁 Services/
│   │   │   ├── 📄 TransactionService.php .. Business Logic
│   │   │   ├── 📄 ContractService.php .... Contract Logic
│   │   │   └── 📄 SecurityService.php .... Security Logic
│   │   │
│   │   └── 📁 Requests/ ..................... Form Requests (validation)
│   │
│   ├── 📁 database/
│   │   ├── 📁 migrations/
│   │   │   ├── 📄 create_users_table.php
│   │   │   ├── 📄 create_products_table.php
│   │   │   ├── 📄 create_transactions_table.php
│   │   │   ├── 📄 create_transaction_details_table.php
│   │   │   ├── 📄 create_members_table.php
│   │   │   ├── 📄 create_contracts_table.php
│   │   │   ├── 📄 create_security_logs_table.php
│   │   │   └── 📄 create_fake_money_logs_table.php
│   │   │
│   │   ├── 📁 seeders/
│   │   │   └── 📄 DatabaseSeeder.php ...... Test Data (Admin, Kasir, Products)
│   │   │
│   │   └── 📁 factories/ .................. Data Factories
│   │
│   ├── 📁 resources/views/
│   │   ├── 📁 layouts/
│   │   │   ├── 📄 app.blade.php ......... Master Layout
│   │   │   ├── 📄 navbar.blade.php .... Navigation Bar
│   │   │   └── 📄 sidebar.blade.php ... Sidebar Menu
│   │   │
│   │   ├── 📁 auth/
│   │   │   ├── 📄 login.blade.php
│   │   │   └── 📄 register.blade.php
│   │   │
│   │   ├── 📁 admin/
│   │   │   ├── 📄 dashboard.blade.php
│   │   │   ├── 📁 security/
│   │   │   │   ├── 📄 audit-log.blade.php
│   │   │   │   ├── 📄 monitoring.blade.php
│   │   │   │   └── 📄 pentest-simulation.blade.php
│   │   │   └── 📁 products/
│   │   │       ├── 📄 index.blade.php
│   │   │       ├── 📄 create.blade.php
│   │   │       ├── 📄 edit.blade.php
│   │   │       └── 📄 show.blade.php
│   │   │
│   │   ├── 📁 kasir/
│   │   │   ├── 📄 dashboard.blade.php
│   │   │   ├── 📁 pos/
│   │   │   │   ├── 📄 index.blade.php
│   │   │   │   ├── 📄 receipt.blade.php
│   │   │   │   └── 📄 history.blade.php
│   │   │   ├── 📁 membership/
│   │   │   │   ├── 📄 create.blade.php
│   │   │   │   ├── 📄 review-contract.blade.php
│   │   │   │   ├── 📄 list.blade.php
│   │   │   │   └── 📄 contract-template.blade.php
│   │   │   └── 📁 fake-money/
│   │   │       ├── 📄 scanner.blade.php
│   │   │       └── 📄 history.blade.php
│   │   │
│   │   ├── 📁 errors/
│   │   │   ├── 📄 unauthorized.blade.php
│   │   │   ├── 📄 forbidden.blade.php
│   │   │   └── 📄 404.blade.php
│   │   │
│   │   └── 📁 components/ ................ Reusable Components
│   │
│   ├── 📁 routes/
│   │   ├── 📄 web.php ................... Web Routes (20+ endpoints)
│   │   └── 📄 api.php .................. API Routes
│   │
│   ├── 📁 public/
│   │   ├── 📁 css/
│   │   │   └── 📄 style.css ........... Dark Theme Styles (500+ lines)
│   │   ├── 📁 js/
│   │   │   └── 📄 app.js ............ JavaScript Utilities
│   │   └── 📁 images/ ............... Static Images
│   │
│   ├── 📁 storage/
│   │   └── 📁 app/
│   │       ├── 📁 contracts/ ........ E-Contract PDFs
│   │       ├── 📁 fake-money-scans/ Scan Images
│   │       └── 📁 uploads/ ......... User Uploads
│   │
│   ├── 📁 config/
│   │   ├── 📄 app.php
│   │   ├── 📄 auth.php
│   │   ├── 📄 database.php
│   │   ├── 📄 cache.php
│   │   └── 📄 logging.php
│   │
│   ├── 📁 bootstrap/
│   │   ├── 📄 app.php .............. Bootstrap Application
│   │   └── 📄 cache/ .............. Cache Directory
│   │
│   ├── 📁 vendor/ ................ Dependencies (auto-generated)
│   ├── 📄 artisan ................ Laravel CLI
│   └── 📄 package.json ........... Node Dependencies
│
├── 📁 python-flask-api/ ...................... Fake Money Detection API
│   ├── 📄 app.py ........................... Flask Application (300+ lines)
│   ├── 📄 requirements.txt ................. Python Dependencies
│   ├── 📄 README.md ........................ Flask Setup Guide
│   ├── 📁 dataset/
│   │   ├── 📁 asli/ ....................... Genuine Money Samples
│   │   └── 📁 palsu/ ...................... Fake Money Samples
│   └── 📁 uploads/ ......................... Temporary Upload Directory
│
└── 📁 dataset/ ............................ Reference Money Images
    ├── 📁 asli/ ........................... Genuine Money (100+ images)
    └── 📁 palsu/ .......................... Fake Money (100+ images)
```

---

## 🚀 QUICK START (5 MINUTES)

### 1. Install Laravel Dependencies

```bash
cd laravel-app
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Create Database

```bash
mysql -u root -p
CREATE DATABASE pos_gym_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
EXIT;
```

### 3. Migrate & Seed

```bash
cd laravel-app
php artisan migrate --seed
```

### 4. Install Flask API

```bash
cd ../python-flask-api
python -m venv venv
venv\Scripts\activate  # Windows
pip install -r requirements.txt
```

### 5. Run Application

**Terminal 1:**

```bash
cd laravel-app
php artisan serve
```

**Terminal 2:**

```bash
cd python-flask-api
python app.py
```

### 6. Login

- URL: http://localhost:8000
- Email: admin@gym.local
- Password: admin123

---

## 📚 DOCUMENTATION QUICK LINKS

| Document                                           | Purpose              | Size       |
| -------------------------------------------------- | -------------------- | ---------- |
| [README.md](../README.md)                          | Installation & Setup | 400+ lines |
| [PROJECT_SUMMARY.md](../PROJECT_SUMMARY.md)        | Project Overview     | 300+ lines |
| [COMPLETION_REPORT.md](../COMPLETION_REPORT.md)    | Deliverables Status  | 400+ lines |
| [SSDLC.md](./SSDLC.md)                             | Security Development | 500+ lines |
| [ARCHITECTURE.md](./ARCHITECTURE.md)               | System Design        | 400+ lines |
| [SECURITY_GUIDELINES.md](./SECURITY_GUIDELINES.md) | Usage Guidelines     | 300+ lines |

---

## 👤 TEST CREDENTIALS

```
ADMIN ACCOUNT
Email: admin@gym.local
Password: admin123
Role: Administrator

KASIR ACCOUNT
Email: kasir@gym.local
Password: kasir123
Role: Cashier
```

---

## 🔑 KEY FILES TO MODIFY

### Configuration

- `laravel-app/.env` - Database & API settings

### Business Logic

- `laravel-app/app/Http/Controllers/` - Controller business logic
- `python-flask-api/app.py` - Money detection algorithm

### Views (Frontend)

- `laravel-app/resources/views/` - HTML templates

### Styling

- `laravel-app/public/css/style.css` - Dark theme styles

### Database

- `laravel-app/database/migrations/` - Schema definitions

---

## 🧪 TESTING ENDPOINTS

### Admin Routes

```
GET  /admin/dashboard
GET  /admin/security/audit-log
GET  /admin/security/monitoring
GET  /admin/security/pentest-simulation
POST /admin/security/test-idor
POST /admin/security/test-price-manipulation
POST /admin/security/test-privilege-escalation
GET  /admin/products
```

### Kasir Routes

```
GET  /kasir/dashboard
GET  /kasir/pos
POST /kasir/pos/create-transaction
POST /kasir/pos/add-item
POST /kasir/pos/complete-transaction
GET  /kasir/membership
POST /kasir/membership/store
GET  /kasir/fake-money/scanner
POST /kasir/fake-money/detect
```

### Authentication

```
GET  /login
POST /login
POST /logout
GET  /register
POST /register
```

---

## 📊 DATABASE TABLES

### Core Tables

- `users` - User accounts
- `products` - Product catalog
- `transactions` - POS transactions
- `transaction_details` - Transaction items

### Member Management

- `members` - Member records
- `contracts` - E-contracts

### Security & Monitoring

- `security_logs` - Audit trail
- `fake_money_logs` - Detection logs

---

## 🔐 SECURITY FEATURES ACTIVATED

✅ CSRF Protection - All forms protected  
✅ XSS Prevention - Input sanitized  
✅ SQL Injection Prevention - Prepared statements  
✅ RBAC - Role-based access control  
✅ Audit Logging - All events logged  
✅ Password Hashing - Bcrypt algorithm  
✅ Session Management - Secure sessions  
✅ IDOR Protection - Resource ownership verified  
✅ Price Validation - Server-side verification  
✅ Pentest Simulation - Built-in security tests

---

## ⚙️ SYSTEM REQUIREMENTS

**Minimum:**

- PHP 8.2+
- MySQL 8.0+
- Python 3.8+
- 500 MB disk space
- 2 GB RAM

**Recommended:**

- PHP 8.3+
- MySQL 8.1+
- Python 3.11+
- 2 GB disk space
- 4 GB RAM

---

## 🎯 NEXT STEPS

1. ✅ Read [README.md](../README.md) - Installation guide
2. ✅ Run installation commands - Set up environment
3. ✅ Login with test credentials - Access system
4. ✅ Review [SECURITY_GUIDELINES.md](./SECURITY_GUIDELINES.md) - Best practices
5. ✅ Explore features - Test all modules
6. ✅ Read [SSDLC.md](./SSDLC.md) - Understand security
7. ✅ Read [ARCHITECTURE.md](./ARCHITECTURE.md) - System design

---

## 💡 TIPS & TRICKS

### Development

- Use `php artisan tinker` for testing queries
- Check logs: `storage/logs/laravel.log`
- Reset database: `php artisan migrate:refresh --seed`

### Debugging

- Enable `APP_DEBUG=true` in .env for development
- Check browser console for JavaScript errors
- Review audit logs for security issues

### Performance

- Use Redis cache for better performance
- Run `php artisan optimize` for production
- Enable query caching for frequently accessed data

---

## 📞 COMMON ISSUES

**Issue**: Database connection error
**Solution**: Check .env credentials and MySQL is running

**Issue**: 404 error when accessing routes
**Solution**: Run `php artisan cache:clear` and restart Laravel

**Issue**: Flask API not responding
**Solution**: Check Python environment and requirements installed

**Issue**: CSS not loading
**Solution**: Run `npm run build` or add `:8000` in CSS paths

---

## 📞 SUPPORT

- Check documentation in `/documentation/` folder
- Review inline code comments
- Check README.md troubleshooting section
- Review database seeder for examples

---

**Version**: 1.0  
**Status**: Complete & Ready for Use  
**Last Updated**: 2024

---

Happy coding! 🚀
