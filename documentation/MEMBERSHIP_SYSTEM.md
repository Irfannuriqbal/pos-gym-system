# 📋 MEMBERSHIP GYM SYSTEM - Dokumentasi Lengkap

## Overview

Sistem manajemen membership gym yang **lengkap** dengan registrasi member, upload tanda tangan digital, generate PDF contract profesional, dan waiver liability. Semua data disimpan ke database dengan keamanan tinggi menggunakan Laravel DomPDF.

---

## ✨ Fitur Utama

### 1. Registrasi Member ✅

- Form lengkap dengan validasi backend
- Upload tanda tangan (JPG/PNG, max 2MB)
- Preview tanda tangan real-time
- Paket membership: Basic, Standard, Premium
- Durasi: 1-36 bulan
- Simpan ke database dengan status 'active'

**Form Fields**:

- Nama Lengkap (required)
- NIK 16 digit (required, unique)
- Nomor Telepon (required)
- Email (optional)
- Paket Membership (required)
- Durasi Bulan (required)
- Upload Tanda Tangan (required, image, 2MB max)

### 2. Upload Tanda Tangan ✅

- Input file dengan preview real-time
- Validasi format: JPG, PNG
- Ukuran maksimal: 2MB
- Disimpan ke storage/signatures
- Path disimpan di database
- Ditampilkan di PDF contract

**Storage Path**: `storage/app/signatures/signature_TIMESTAMP.jpg`

### 3. Generate PDF Contract ✅

- PDF profesional dengan layout invoice-style
- Konten: Informasi member, paket, syarat ketentuan
- **Waiver Liability**: 6 poin utama tentang pengecualian tanggung jawab
- Tanda tangan member embedded dari file upload
- Tanda tangan kasir (placeholder untuk digital signature)
- Format: A4 landscape, print-ready
- Nomor kontrak unik: CONT + YYYYMMDD + 6-digit counter

**PDF Sections**:

1. Header: Nama gym, kontrak title, nomor kontrak
2. Pihak-pihak: Data gym dan member
3. Rincian Keanggotaan: Paket, durasi, periode
4. Syarat & Ketentuan: 8 poin utama
5. Waiver Liability: Pengecualian tanggung jawab (6 poin)
6. Signature Section: Member & Kasir signature

### 4. Waiver Liability ✅

**6 Poin Utama**:

1. **Pengakuan Risiko**: Member mengakui risiko fisik latihan
2. **Pernyataan Kesehatan**: Member dalam kondisi sehat
3. **Pengecualian Tanggung Jawab**: Gym bebas tanggung jawab (kecuali gross negligence)
4. **Penggunaan Peralatan**: Member bertanggung jawab atas penggunaan peralatan
5. **Instruktur & Personal Trainer**: Panduan umum bukan nasihat medis
6. **Kepatuhan Protokol**: Member setuju mematuhi protokol keselamatan

### 5. Read-Only PDF Viewer ✅

- Preview di browser dengan iframe
- Tidak bisa dimodifikasi
- Download button untuk save
- Print button untuk print fisik
- Auto-generate signature dari file upload
- Responsive design untuk berbagai ukuran layar

**Fitur PDF**:

- Embedded signature image (auto-load dari storage)
- Professional styling dengan borders & sections
- Print-friendly CSS media query
- Page break support untuk dokumen panjang
- Automatic PDF generation on-demand

### 6. Simpan Database ✅

**Tabel: members**

```sql
id, name, nik, phone, email, membership_package,
duration_months, start_date, end_date,
signature_path, status, created_at, updated_at
```

**Tabel: contracts**

```sql
id, member_id (FK), contract_number (UNIQUE),
file_path, contract_type, status, created_by (FK),
created_at, updated_at
```

**Relationships**:

- Member → Contract (one-to-one)
- Contract → Member (belongs-to)
- Contract → User/Creator (belongs-to)

**Security Logs**:

- Member Created event
- Contract Downloaded event
- Contract Finalized event

---

## 🏗️ Architecture & Implementation

### Database Migrations

#### members table (2024_01_05)

```php
Schema::create('members', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('nik', 16)->unique(); // Nomor Identitas Kependudukan
    $table->string('phone', 20);
    $table->string('email')->nullable();
    $table->enum('membership_package', ['basic', 'standard', 'premium']);
    $table->integer('duration_months');
    $table->date('start_date');
    $table->date('end_date');
    $table->string('signature_path')->nullable(); // Path to uploaded signature
    $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
    $table->timestamps();
    $table->index('nik');
    $table->index('status');
});
```

#### contracts table (2024_01_06)

```php
Schema::create('contracts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('member_id')->constrained('members')->onDelete('cascade');
    $table->string('contract_number')->unique();
    $table->string('file_path');
    $table->enum('contract_type', ['membership', 'waiver'])->default('membership');
    $table->enum('status', ['draft', 'signed', 'active', 'expired'])->default('draft');
    $table->foreignId('created_by')->constrained('users');
    $table->timestamps();
    $table->index('member_id');
    $table->index('contract_number');
});
```

### Models

#### Member Model

```php
class Member extends Model
{
    protected $fillable = [
        'name', 'nik', 'phone', 'email', 'membership_package',
        'duration_months', 'start_date', 'end_date', 'signature_path', 'status'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function contract() // one-to-one
    public static function packages() // return paket list
    public function isActive(): bool // check membership aktif
}
```

#### Contract Model

```php
class Contract extends Model
{
    protected $fillable = [
        'member_id', 'contract_number', 'file_path',
        'contract_type', 'status', 'created_by'
    ];

    public function member() // belongs-to Member
    public function creator() // belongs-to User
    public static function generateContractNumber(): string
    // Format: CONT + YYYYMMDD + 6-digit counter
}
```

### Controllers

#### MembershipController Methods

**1. create()**

```php
// Tampilkan form registrasi
Route: GET /kasir/membership/register
View: kasir.membership.create
```

**2. store(Request $request)**

```php
// Validasi & simpan member baru
// Handle signature upload
// Generate contract PDF otomatis
// Redirect ke review-contract
Route: POST /kasir/membership/store
```

**3. reviewContract($memberId)**

```php
// Tampilkan preview contract dalam iframe
// Member information sidebar
// Tombol finalize
Route: GET /kasir/membership/{member}/review-contract
View: kasir.membership.review-contract
```

**4. downloadContract($memberId)**

```php
// Generate PDF on-demand dengan signature embedded
// Return stream untuk browser view
// Support print dan download
Route: GET /kasir/membership/{member}/download-contract
Return: PDF stream
```

**5. finalize($memberId)**

```php
// Finalisasi kontrak (ubah status dari draft ke signed)
// Log event ke security_logs
// Redirect ke show page
Route: POST /kasir/membership/{member}/finalize
```

**6. index()**

```php
// List semua members dengan pagination (15/page)
// Tampilkan status, paket, kontrak info
Route: GET /kasir/membership/list
View: kasir.membership.list
```

**7. show($memberId)**

```php
// Detail member + contract info
// Preview signature
// Download contract link
Route: GET /kasir/membership/{member}
View: kasir.membership.show
```

### Blade Templates

#### 1. create.blade.php (250+ lines)

**Purpose**: Member registration form  
**Features**:

- Form dengan 3 sections: Personal Info, Membership, Signature
- Real-time signature preview
- Validation error messages
- Terms & conditions checkbox
- Submit prevention untuk double-submit

**Form Sections**:

1. **Data Pribadi**: name, nik, phone, email
2. **Paket Membership**: membership_package, duration_months
3. **Tanda Tangan**: file upload dengan preview

#### 2. contract-template.blade.php (300+ lines)

**Purpose**: PDF template dengan HTML (DomPDF compatible)  
**Sections**:

1. Header dengan gym name & kontrak title
2. Pihak-pihak (Gym & Member)
3. Rincian Keanggotaan
4. Syarat & Ketentuan (8 poin)
5. **Waiver Liability** (6 poin, highlighted yellow)
6. Signature boxes dengan embedded image
7. Footer dengan kontrak number

**PDF Styling**:

- A4 landscape
- Professional borders & sections
- Print-ready CSS
- Page break support
- Waiver section dengan highlight color

#### 3. review-contract.blade.php (280+ lines)

**Purpose**: Contract preview & finalization  
**Layout**: 2-column

- Left (60%): PDF preview dengan iframe
- Right (40%): Member info + checkboxes

**Right Sidebar**:

- Member Information card
- Contract Status card
- Action buttons (Finalize)
- Info alert

**Checkboxes** (semua harus checked):

1. Saya telah membaca syarat & ketentuan
2. Saya mengakui waiver liability
3. Data dan tanda tangan akurat

#### 4. list.blade.php (180+ lines)

**Purpose**: Member list dengan pagination  
**Table Columns**:

- # (nomor urut)
- Nama Member (+ phone)
- NIK
- Paket (badge)
- Periode (start - end)
- Status (active/inactive)
- Kontrak # (last 6 digit)
- Aksi (view, download PDF)

**Features**:

- Pagination: 15 per halaman
- Status badges dengan warna berbeda
- Action buttons: view detail, download PDF
- Empty state dengan button registrasi baru

#### 5. show.blade.php (200+ lines)

**Purpose**: Detail member + contract  
**Sections**:

- Member Information (left 60%)
- Contract Information (right 40%)
  - Nomor kontrak
  - Tipe & status
  - Tombol download/view PDF
  - Info alert

---

## 📊 Database Flow

```
User (Kasir) -> Registration Form
         ↓
  Upload Signature (stored in storage/app/signatures/)
         ↓
  Member created (with signature_path)
         ↓
  Contract auto-generated (status: draft)
         ↓
  PDF created (signature embedded)
         ↓
  Review Page (preview PDF)
         ↓
  Finalize (status: signed)
         ↓
  Completed! Ready for payment
```

---

## 🔒 Security Features

### 1. File Upload Security

```php
// Validation
- 'signature' => 'required|image|mimes:jpeg,png|max:2048'
- Check image MIME type
- Scan file untuk malware (optional: add antivirus)
```

### 2. Database Security

```php
// NIK unique constraint (prevent duplicate)
$table->string('nik', 16)->unique();

// Foreign key constraints
$table->foreignId('member_id')->constrained('members')->onDelete('cascade');
```

### 3. Authorization

```php
// Only cashier dapat access membership routes
Route::middleware(['role:kasir'])->prefix('kasir')->group(...)
```

### 4. Audit Logging

```php
// Log setiap action
SecurityLog::logEvent(
    'Member Created',
    "New member {$member->name} registered with signature upload",
    'info',
    'membership'
);
```

### 5. PDF Read-Only

```php
// PDF tidak bisa dimodifikasi di browser
- Served sebagai stream (not downloadable by default)
- User hanya bisa print atau download
- No form fields atau editable content
```

---

## 🎨 User Interface

### Registration Form

```
┌─────────────────────────────────────────┐
│ REGISTRASI MEMBER BARU                  │
├─────────────────────────────────────────┤
│                                         │
│ DATA PRIBADI                            │
│ Nama: [________________]                │
│ NIK:  [________________]                │
│ Telp: [________________]                │
│ Email:[________________]                │
│                                         │
│ PAKET MEMBERSHIP                        │
│ Paket: [Basic/Standard/Premium]         │
│ Durasi:[__ bulan]                       │
│                                         │
│ TANDA TANGAN                            │
│ Upload: [Choose File]                   │
│ Preview: [Signature Image]              │
│                                         │
│ ☑ Setuju dengan S&K                    │
│                                         │
│ [Kembali] [Reset] [Daftar]             │
└─────────────────────────────────────────┘
```

### Contract Preview

```
┌──────────────────────────────────────────────────────┐
│ REVIEW KONTRAK                    [Download] [Print] │
├──────────────────────────────────────────────────────┤
│                                                      │
│ ┌─────────────────────────┐  ┌──────────────────┐  │
│ │ PDF Preview             │  │ Member Info      │  │
│ │ (IFRAME)                │  │ - Nama           │  │
│ │                         │  │ - NIK            │  │
│ │ [Contract PDF displayed]│  │ - Phone          │  │
│ │                         │  │ - Signature prev │  │
│ │                         │  │                  │  │
│ │                         │  │ ☑ Baca S&K      │  │
│ │                         │  │ ☑ Waiver         │  │
│ │                         │  │ ☑ Data akurat   │  │
│ │                         │  │                  │  │
│ │                         │  │ [Finalize]       │  │
│ └─────────────────────────┘  └──────────────────┘  │
└──────────────────────────────────────────────────────┘
```

### Member List

```
┌─────────────────────────────────────────────────────────┐
│ DAFTAR MEMBER              [+ Registrasi Member Baru]   │
├─────────────────────────────────────────────────────────┤
│                                                         │
│ # │ Nama          │ NIK        │ Paket  │ Status      │
│───┼───────────────┼────────────┼────────┼─────────────│
│ 1 │ Budi Santoso  │ 3xx...xxx  │ Basic  │ ✓ Aktif   │
│ 2 │ Siti Nurhal.. │ 3xx...xxx  │ Prem.. │ ✓ Aktif   │
│ 3 │ Rudi Hartono  │ 3xx...xxx  │ Std..  │ ✗ Tidak   │
│                                                         │
│ < 1 2 3 > Total: 45 members                           │
└─────────────────────────────────────────────────────────┘
```

---

## 📁 File Structure

```
laravel-app/
├── app/
│   ├── Http/Controllers/
│   │   └── MembershipController.php (UPDATED)
│   │
│   └── Models/
│       ├── Member.php (EXISTING)
│       └── Contract.php (EXISTING)
│
├── database/
│   └── migrations/
│       ├── 2024_01_05_000000_create_members_table.php (EXISTING)
│       └── 2024_01_06_000000_create_contracts_table.php (EXISTING)
│
├── resources/views/kasir/membership/ (NEW DIRECTORY)
│   ├── create.blade.php (NEW) ............. Registration form
│   ├── contract-template.blade.php (NEW) . PDF template
│   ├── review-contract.blade.php (NEW) ... Contract preview
│   ├── list.blade.php (NEW) .............. Member list
│   └── show.blade.php (NEW) .............. Member detail
│
├── routes/
│   └── web.php (UPDATED - add finalize route)
│
└── storage/
    └── app/
        ├── signatures/ .................. Uploaded signatures
        └── contracts/ .................. Generated PDFs
```

---

## 🚀 How to Use

### Workflow 1: Register Member

```
1. Login sebagai kasir
2. Navigate to: /kasir/membership/register
3. Isi form dengan data member
4. Upload tanda tangan (JPG/PNG, max 2MB)
5. Review signature preview
6. Check "Setuju dengan S&K"
7. Klik "Daftar Member"
   → System auto-generate PDF contract
   → Redirect ke review-contract page
```

### Workflow 2: Review Contract

```
1. Preview PDF contract di iframe
2. Review member information di sidebar
3. Check semua 3 checkboxes (read S&K, waiver, data akurat)
4. Klik "Finalize & Simpan Kontrak"
   → Contract status diubah dari 'draft' ke 'signed'
   → Redirect ke member detail page
   → Show success message
```

### Workflow 3: View Member Details

```
1. Navigate to: /kasir/membership/list
2. Lihat daftar semua members
3. Klik tombol "Eye" untuk detail
4. View member information + signature + contract info
5. Klik tombol PDF untuk view/download contract
   → Open contract di browser tab baru
   → Bisa print atau download
```

### Workflow 4: Download Contract

```
1. Dari member detail page
2. Klik tombol "Download PDF" atau "Lihat Kontrak"
3. PDF terbuka di browser (read-only)
4. Signature otomatis embedded dari storage
5. Bisa:
   - Print: Klik Print button atau Ctrl+P
   - Download: Browser menu → Save As
```

---

## 📦 Dependencies

### Composer Packages

```json
{
  "barryvdh/laravel-dompdf": "^2.0"
}
```

### Installation

```bash
composer require barryvdh/laravel-dompdf
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

---

## 🔗 Routes Summary

```
GET    /kasir/membership/register .............. Show registration form
POST   /kasir/membership/store ................. Store new member
GET    /kasir/membership/{member}/review-contract ... Review contract
GET    /kasir/membership/{member}/download-contract . View/download PDF
POST   /kasir/membership/{member}/finalize .... Finalize contract
GET    /kasir/membership/list ................. Member list (paginated)
GET    /kasir/membership/{member} ............. Member detail
```

---

## 📊 Contract PDF Sections

### Header

```
SASANA BELA DIRI
Kualitas Latihan, Dedikasi Tanpa Batas

KONTRAK KEANGGOTAAN
No. Kontrak: CONT202401150000001
```

### Parties

- Pihak Pertama (Gym): SASANA BELA DIRI
- Pihak Kedua (Member): [Name], NIK, Phone, Email

### Membership Details

- Paket: [Package]
- Durasi: [Months] bulan
- Tanggal Mulai: [Start Date]
- Tanggal Berakhir: [End Date]
- Status: Active

### Terms & Conditions (8 points)

1. Mematuhi peraturan gym
2. Biaya dibayar penuh
3. Barang pribadi tanggung jawab member
4. Akses hanya selama membership aktif
5. Tidak boleh diperjualbelikan
6. Gym bisa menonaktifkan jika ada pelanggaran
7. Perpanjangan sebelum tanggal berakhir
8. Tidak ada pengembalian uang untuk pembatalan awal

### Waiver Liability (6 points)

1. Pengakuan Risiko ⚠️
2. Pernyataan Kesehatan
3. Pengecualian Tanggung Jawab
4. Penggunaan Peralatan
5. Instruktur & Personal Trainer
6. Kepatuhan Protokol Keselamatan

### Signatures

- Member: [Signature Image] + [Name] + [Date]
- Kasir: [Placeholder] + [Kasir Name] + [Date]

---

## ✅ Testing Checklist

- ✅ Form validation (required fields, format)
- ✅ Signature upload (file type, size limit)
- ✅ Signature preview in form
- ✅ Contract auto-generation
- ✅ PDF preview in iframe
- ✅ Signature embedded in PDF
- ✅ Finalize action
- ✅ Member list pagination
- ✅ Member detail view
- ✅ Download PDF functionality
- ✅ Print PDF (browser print)
- ✅ Security logging
- ✅ Database integrity (FK constraints)

---

## 🎯 Key Features Summary

| Fitur                 | Status | File                                                                 |
| --------------------- | ------ | -------------------------------------------------------------------- |
| Registrasi Member     | ✅     | create.blade.php, MembershipController::store                        |
| Upload Tanda Tangan   | ✅     | create.blade.php + storage                                           |
| Generate PDF Contract | ✅     | contract-template.blade.php + MembershipController::downloadContract |
| Waiver Liability      | ✅     | contract-template.blade.php (6 sections)                             |
| PDF Read-Only Viewer  | ✅     | review-contract.blade.php (iframe)                                   |
| Database Storage      | ✅     | members + contracts tables                                           |
| Member List           | ✅     | list.blade.php                                                       |
| Member Detail View    | ✅     | show.blade.php                                                       |
| Finalization          | ✅     | MembershipController::finalize                                       |
| Signature Embedding   | ✅     | contract-template.blade.php (img src)                                |
| Security Logging      | ✅     | SecurityLog::logEvent()                                              |

---

## 🔐 Data Security

### Signature Storage

- Disimpan di `storage/app/signatures/`
- Named: `signature_TIMESTAMP.ext`
- Path disimpan di database (`signature_path`)
- Access via asset() helper untuk display

### Contract PDF

- Generated on-demand dari data terbaru
- Stored in `storage/app/contracts/` (optional)
- Can be regenerated anytime
- No modification possible (DomPDF output)

### Database

- NIK unique constraint
- Foreign key cascades
- Audit logging untuk setiap action
- Status tracking (draft → signed → active)

---

**Version**: 1.0  
**Status**: ✅ Production Ready  
**Last Updated**: 2024
