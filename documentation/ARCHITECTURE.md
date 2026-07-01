# System Architecture

## Overview Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                         CLIENT LAYER                             │
│  ┌─────────────────┐  ┌──────────────┐  ┌──────────────────┐   │
│  │  Web Browser    │  │  Mobile App  │  │  Admin Dashboard │   │
│  └────────┬────────┘  └──────┬───────┘  └────────┬─────────┘   │
└───────────┼──────────────────┼──────────────────────┼────────────┘
            │                  │                      │
            └──────────────────┼──────────────────────┘
                               │
                   ┌───────────▼──────────┐
                   │   HTTPS/TLS Layer    │
                   └───────────┬──────────┘
                               │
┌──────────────────────────────┼─────────────────────────────────────┐
│                   APPLICATION LAYER                                │
│  ┌────────────────────────────▼──────────────────────────────┐   │
│  │              Laravel Web Application                       │   │
│  │  ┌─────────────┐  ┌──────────────┐  ┌───────────────┐    │   │
│  │  │   Routes    │  │ Controllers  │  │    Views      │    │   │
│  │  └─────────────┘  └──────────────┘  └───────────────┘    │   │
│  │  ┌─────────────┐  ┌──────────────┐  ┌───────────────┐    │   │
│  │  │ Middleware  │  │    Models    │  │   Services    │    │   │
│  │  └─────────────┘  └──────────────┘  └───────────────┘    │   │
│  └─────────────────────────────┬─────────────────────────────┘   │
│                                │                                   │
│  ┌────────────────────────────┼──────────────────────────────┐   │
│  │      Python Flask API (Port 5000)                          │   │
│  │  ┌────────────────────────────────────────────────────┐   │   │
│  │  │   Fake Money Detection Service                      │   │   │
│  │  │   - OpenCV Image Processing                        │   │   │
│  │  │   - Feature Extraction (ORB)                       │   │   │
│  │  │   - Template Matching                              │   │   │
│  │  │   - Result Classification                          │   │   │
│  │  └────────────────────────────────────────────────────┘   │   │
│  └──────────────────────────────────────────────────────────────┘   │
└──────────────────────────────┬────────────────────────────────────┘
                               │
                    ┌──────────▼───────────┐
                    │   SESSION & CACHE    │
                    │   (Redis / File)     │
                    └──────────┬───────────┘
                               │
┌──────────────────────────────┼────────────────────────────────────┐
│                      DATA LAYER                                    │
│  ┌────────────────────────────▼────────────────────────────────┐ │
│  │              MySQL Database                                 │ │
│  │  ┌──────────────────────────────────────────────────────┐  │ │
│  │  │ Tables:                                              │  │ │
│  │  │ - users (encrypted passwords)                        │  │ │
│  │  │ - products                                           │  │ │
│  │  │ - transactions (with audit trail)                    │  │ │
│  │  │ - transaction_details                                │  │ │
│  │  │ - members                                            │  │ │
│  │  │ - contracts (PDF files stored)                       │  │ │
│  │  │ - security_logs (all events logged)                  │  │ │
│  │  │ - fake_money_logs                                    │  │ │
│  │  └──────────────────────────────────────────────────────┘  │ │
│  └────────────────────────────────────────────────────────────┘ │
│  ┌────────────────────────────────────────────────────────────┐ │
│  │              File Storage (Laravel Storage)                │ │
│  │  ┌──────────────────────────────────────────────────────┐  │ │
│  │  │ - Contract PDF files (/storage/app/contracts)       │  │ │
│  │  │ - Money scan images (/storage/app/fake-money-scans) │  │ │
│  │  │ - User uploads (/storage/app/uploads)               │  │ │
│  │  └──────────────────────────────────────────────────────┘  │ │
│  └────────────────────────────────────────────────────────────┘ │
│  ┌────────────────────────────────────────────────────────────┐ │
│  │              Python Dataset                                │ │
│  │  ┌──────────────────────────────────────────────────────┐  │ │
│  │  │ - /dataset/asli/ (genuine money samples)            │  │ │
│  │  │ - /dataset/palsu/ (fake money samples)              │  │ │
│  │  └──────────────────────────────────────────────────────┘  │ │
│  └────────────────────────────────────────────────────────────┘ │
└────────────────────────────────────────────────────────────────────┘
```

---

## Component Description

### 1. Frontend Layer

**Technologies**: Bootstrap 5, Chart.js, SweetAlert2, JavaScript

**Components**:

- Login Page
- Admin Dashboard
- Kasir Dashboard
- POS Interface
- Membership Registration
- Security Monitoring
- Audit Logs
- Fake Money Scanner UI

**Key Features**:

- Responsive design
- Real-time updates
- Form validation
- Error handling
- Loading states

### 2. Application Layer

#### Laravel Backend

**Architecture**: MVC (Model-View-Controller)

**Key Directories**:

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php           (Authentication)
│   │   ├── DashboardController.php      (Dashboard)
│   │   ├── POSController.php            (Point of Sale)
│   │   ├── MembershipController.php     (Membership)
│   │   ├── SecurityController.php       (Security & Pentest)
│   │   ├── FakeMoneyController.php      (Money Detection)
│   │   └── ProductController.php        (Product Management)
│   ├── Middleware/
│   │   ├── CheckRole.php                (RBAC)
│   │   ├── AuditLog.php                 (Audit Logging)
│   │   ├── SecurityHeaderMiddleware.php (Security Headers)
│   │   └── ValidateInput.php            (Input Sanitization)
│   └── Requests/                        (Form Validation)
├── Models/
│   ├── User.php                         (Authentication User)
│   ├── Product.php                      (Product Catalog)
│   ├── Transaction.php                  (POS Transactions)
│   ├── TransactionDetail.php            (Transaction Items)
│   ├── Member.php                       (Gym Members)
│   ├── Contract.php                     (E-Contracts)
│   ├── SecurityLog.php                  (Security Events)
│   └── FakeMoneyLog.php                 (Detection Results)
└── Services/
    ├── TransactionService.php           (Business Logic)
    ├── ContractService.php              (PDF Generation)
    └── SecurityService.php              (Security Functions)

database/
├── migrations/                          (Schema)
├── seeders/                             (Dummy Data)
└── factories/                           (Test Data Generation)

resources/
├── views/
│   ├── auth/
│   │   ├── login.blade.php              (Login Form)
│   │   └── register.blade.php           (Registration)
│   ├── admin/
│   │   ├── dashboard.blade.php          (Admin Dashboard)
│   │   ├── security/                    (Security Management)
│   │   └── products/                    (Product Management)
│   ├── kasir/
│   │   ├── dashboard.blade.php          (Cashier Dashboard)
│   │   ├── pos/                         (POS Interface)
│   │   ├── membership/                  (Membership Management)
│   │   └── fake-money/                  (Money Scanner)
│   └── layouts/
│       ├── app.blade.php                (Master Layout)
│       ├── navbar.blade.php             (Navigation Bar)
│       └── sidebar.blade.php            (Sidebar Menu)

routes/
├── web.php                              (Web Routes)
└── api.php                              (API Routes)

config/
├── auth.php                             (Authentication)
├── database.php                         (Database)
├── app.php                              (Application)
└── logging.php                          (Logging)
```

**Request Flow**:

```
User Request
    ↓
Route Matching (routes/web.php)
    ↓
Middleware Pipeline
    - CSRF Token Verification
    - Authentication Check
    - Role Authorization
    - Input Sanitization
    - Security Headers
    ↓
Controller Action
    - Input Validation
    - Business Logic
    - Database Operations
    - Event Logging
    ↓
View Rendering
    - Data Formatting
    - Template Processing
    ↓
HTTP Response
    - Status Code
    - Headers
    - Body
```

#### Python Flask API

**Purpose**: Fake Money Detection Service

**Endpoints**:

- `POST /api/detect-fake-money` - Detect money authenticity
- `GET /api/status` - Service status
- `GET /health` - Health check

**Algorithm**:

```
Input Image
    ↓
Load and Convert to Grayscale
    ↓
Extract Features (ORB)
    ↓
Match Against Genuine Templates
    - Feature Matching
    - Template Matching
    ↓
Match Against Fake Templates
    - Feature Matching
    - Template Matching
    ↓
Calculate Scores
    ↓
Classify Result
    - Result: genuine/fake/uncertain
    - Confidence: 0.0 - 1.0
    ↓
Return JSON Response
```

---

## Data Flow Diagrams

### Transaction Processing Flow

```
Kasir Start POS
    ↓
Create Transaction
    ├─ Generate transaction_number
    ├─ Set cashier_id = auth()->user()->id
    ├─ Initialize total = 0
    └─ Save to database
    ↓
Select Product & Quantity
    ├─ Validate quantity
    ├─ Fetch valid price from DB
    └─ Add to cart
    ↓
Repeat Product Selection
    ↓
Calculate Total
    ├─ For each item:
    │   - Get valid price from DB (prevent manipulation)
    │   - Calculate: price × quantity
    │   - Add to subtotal
    ├─ Subtotal = sum of all items
    └─ Total = Subtotal (+ tax if applicable)
    ↓
Select Payment Method
    ├─ Cash
    ├─ Card
    └─ Transfer
    ↓
Scan Money (if payment method = Cash)
    ├─ Capture image via webcam
    ├─ Send to Flask API
    ├─ Receive detection result
    ├─ If fake detected:
    │   - Log to FakeMoneyLog
    │   - Flag transaction for review
    │   - Show warning
    └─ If genuine:
    │   - Continue transaction
    │   - Log to FakeMoneyLog
    ↓
Complete Transaction
    ├─ Final validation
    ├─ Set payment_status = 'completed'
    ├─ Log to SecurityLog
    ├─ Save to database
    ├─ Generate receipt
    └─ Print/Display receipt
    ↓
Transaction Complete
```

### Membership Registration & E-Contract Flow

```
Register Member
    ├─ Input member data
    │   - Name
    │   - NIK (validated format)
    │   - Phone
    │   - Email
    │   - Package selection
    │   - Duration
    └─ Validate all inputs
    ↓
Generate Contract
    ├─ Create Member record
    ├─ Create Contract record
    ├─ Generate contract_number
    ├─ Load contract template
    ├─ Generate PDF via DomPDF
    ├─ Save PDF to storage
    ├─ Store path in database
    └─ Return to kasir
    ↓
Review & Sign Contract
    ├─ Display contract PDF
    ├─ Show terms & conditions
    ├─ Waiver of liability
    ├─ Upload digital signature
    └─ Confirm acceptance
    ↓
Complete Registration
    ├─ Set member status = 'active'
    ├─ Set start_date = today()
    ├─ Calculate end_date = start_date + duration
    ├─ Log to SecurityLog
    ├─ Generate confirmation
    └─ Provide contract link
```

### Security Monitoring Flow

```
Security Event Occurs
    ├─ Failed login attempt
    ├─ Unauthorized access attempt
    ├─ Price manipulation attempt
    ├─ Privilege escalation attempt
    └─ Fake money detected
    ↓
Log Event to SecurityLog
    ├─ action
    ├─ description
    ├─ user_id
    ├─ ip_address
    ├─ user_agent
    ├─ severity
    ├─ module
    ├─ detected_attack = true
    └─ created_at
    ↓
Check Severity
    ├─ info: Normal operations
    ├─ warning: Suspicious activity
    ├─ danger: Security concern
    └─ critical: Immediate action needed
    ↓
Trigger Alert (if needed)
    ├─ Email admin
    ├─ Dashboard notification
    ├─ System log
    └─ Database record
    ↓
Admin Review
    ├─ View audit log
    ├─ Analyze pattern
    ├─ Take action
    │   - Block user
    │   - Reset password
    │   - Investigate
    └─ Document response
```

---

## Security Layers

### 1. Network Security

- HTTPS/TLS encryption
- WAF (Web Application Firewall)
- DDoS protection
- IP whitelisting

### 2. Application Security

- Input validation & sanitization
- CSRF protection
- CORS configuration
- Rate limiting
- Session management

### 3. Database Security

- Prepared statements
- User permissions
- Encryption at rest
- Backups
- Access logging

### 4. Authentication & Authorization

- Bcrypt password hashing
- Session management
- RBAC middleware
- Route protection
- API authentication

### 5. Data Protection

- Sensitive data not logged
- Encrypted credentials
- Audit trail
- Compliance logging

---

## Performance Considerations

### Database Optimization

```sql
-- Indexes on frequently queried columns
INDEX on users(email)
INDEX on transactions(cashier_id, created_at)
INDEX on members(nik)
INDEX on security_logs(created_at, severity)
```

### Caching Strategy

```php
Cache::remember('products', 3600, function () {
    return Product::all();
});
```

### Query Optimization

```php
// Use eager loading to prevent N+1 queries
Transaction::with('details.product', 'cashier')->get();
```

---

## Scalability Architecture

For high-volume transaction processing:

```
Load Balancer (nginx)
        ↓
┌───────┴────────┐
│                │
App Server 1    App Server 2    App Server 3
├─ PHP-FPM      ├─ PHP-FPM      ├─ PHP-FPM
└─ Redis Cache  └─ Redis Cache  └─ Redis Cache
        │
        ├─ Master DB (Write)
        └─ Slave DB (Read Replica)
```

---

**Architecture Version**: 1.0  
**Last Updated**: 2024  
**Maintenance**: Regular review recommended
