# 📊 POS (Point of Sales) System Documentation

## Overview

Sistem POS lengkap untuk **Sasana Bela Diri** dengan fitur-fitur modern dan keamanan tingkat enterprise.

---

## ✨ Fitur Utama

### 1. Tambah Produk ke Keranjang ✅

- Klik produk untuk menambahkan ke keranjang
- Input jumlah (quantity) via prompt dialog
- Validasi jumlah (minimum 1, maximum 1000)
- Otomatis gabung jika produk yang sama ditambahkan
- Real-time update cart display

**Teknologi**: AJAX POST request, server-side validation

### 2. Cart Management ✅

- Tampilan item dalam keranjang dengan produk name, quantity, dan harga
- Tombol hapus item dengan konfirmasi
- Real-time total calculation
- Update otomatis saat item ditambah/dihapus
- Validasi kepemilikan transaksi (security)

**Proteksi**:

- Cek kepemilikan transaksi
- Cek status transaksi (hanya pending dapat diubah)
- Audit logging setiap perubahan

### 3. Quantity Management ✅

- Input quantity via prompt saat menambah produk
- Update quantity via item removal & re-add
- Validasi backend: min 1, max 1000
- Automatic grouping untuk produk sama

### 4. Subtotal & Total Pembayaran ✅

- **Subtotal**: Sum dari semua (price × quantity)
- **Tax**: 0% (siap di-extend)
- **Total**: Subtotal + Tax
- Real-time update tampilan

**Anti-Manipulasi**:

- Harga diambil dari database saat transaksi
- Tidak bisa diubah dari frontend
- Backend recalculate ulang sebelum completion
- Validasi harga dengan `Product::getValidPrice()`

### 5. Print Receipt ✅

- Struk profesional dengan format POS
- Tampil semua detail transaksi
- Informasi: no transaksi, tanggal, kasir, item, total
- Print-ready dengan CSS khusus
- Tombol "Print Struk" untuk print fisik

**Format Receipt**:

```
SASANA BELA DIRI
POS Transaction Receipt
================
No. Transaksi: TRX20240115000001
Kasir: Budi Santoso
Tanggal: 15/01/2024 10:30:45
================
| Produk | Qty | Harga | Subtotal |
| ... | ... | ... | ... |
================
Subtotal: Rp X.XXX.XXX
Pajak: Rp 0
TOTAL: Rp X.XXX.XXX
================
Metode: Tunai
Status: Selesai
================
```

### 6. Transaction History ✅

- Pagination: 15 item per halaman
- Kolom: No Transaksi, Tanggal, Jumlah Item, Total, Metode, Status
- Detail transaksi via modal popup
- Tombol aksi: Lihat Struk, Lihat Detail
- Sorting by created_at DESC (terbaru dulu)
- Status badge: Selesai (green), Pending (yellow), Dibatalkan (red)

**Modal Detail**:

- Tampil semua item dalam transaksi
- Detail kasir & metode pembayaran
- Tabel item lengkap dengan harga satuan
- Total akhir transaksi

---

## 🏗️ Architecture & Implementation

### Database Schema

#### `transactions` Table

```sql
CREATE TABLE transactions (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    transaction_number VARCHAR(255) UNIQUE,
    cashier_id BIGINT FOREIGN KEY,
    subtotal DECIMAL(12, 2),
    total DECIMAL(12, 2),
    payment_method ENUM('cash', 'card', 'transfer'),
    payment_status ENUM('pending', 'completed', 'cancelled'),
    notes TEXT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    INDEX (transaction_number),
    INDEX (cashier_id),
    INDEX (created_at)
);
```

#### `transaction_details` Table

```sql
CREATE TABLE transaction_details (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    transaction_id BIGINT FOREIGN KEY CASCADE,
    product_id BIGINT FOREIGN KEY,
    quantity INT,
    price DECIMAL(10, 2),          -- Harga saat pembelian
    subtotal DECIMAL(12, 2),       -- quantity × price
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    INDEX (transaction_id),
    INDEX (product_id)
);
```

### Models

#### Transaction Model

```php
class Transaction extends Model
{
    public function cashier() { ... }
    public function details() { ... }

    public static function generateTransactionNumber(): string
    // Format: TRX + YYYYMMDD + 6-digit counter

    public function calculateTotal()
    // Recalculate dari database untuk anti-manipulasi
}
```

#### TransactionDetail Model

```php
class TransactionDetail extends Model
{
    public function transaction() { ... }
    public function product() { ... }
}
```

#### Product Model

```php
class Product extends Model
{
    public static function getValidPrice($productId): float
    // Validasi harga dari database (security)
}
```

### Controllers

#### POSController Methods

```php
public function index()
// Tampilkan POS interface dengan daftar produk

public function createTransaction()
// Create transaksi baru dengan status 'pending'

public function addItem(StoreTransactionItemRequest $request)
// Validasi & tambah item ke transaksi
// Validasi form request: transaction_id, product_id, quantity
// Anti-manipulasi: ambil harga dari database

public function removeItem(RemoveTransactionItemRequest $request)
// Hapus item dari transaksi
// Recalculate total otomatis

public function completeTransaction(CompleteTransactionRequest $request)
// Finalisasi transaksi
// Final validation & recalculation
// Update status jadi 'completed'
// Log ke security_logs

public function printReceipt($transactionId)
// Render struk untuk print/display

public function history()
// Tampilkan daftar transaksi dengan pagination

public function getTransaction($transactionId)
// API endpoint untuk detail transaksi (JSON)
```

### Form Requests (Validation)

#### `StoreTransactionItemRequest`

```php
// Validasi:
- transaction_id: required, exists, ownership check, status check
- product_id: required, exists
- quantity: required, integer, min:1, max:1000

// Custom messages dalam Indonesian
```

#### `CompleteTransactionRequest`

```php
// Validasi:
- transaction_id: required, exists, ownership check, has items check
- payment_method: required, in:cash,card,transfer
```

#### `RemoveTransactionItemRequest`

```php
// Validasi:
- detail_id: required, exists, ownership check, status check
```

### Routes

#### Web Routes (Kasir)

```php
Route::prefix('pos')->name('pos-')->group(function () {
    GET    / .......................... index (POS interface)
    POST   /create-transaction ........ createTransaction
    POST   /add-item .................. addItem
    POST   /remove-item ............... removeItem
    POST   /complete-transaction ...... completeTransaction
    GET    /receipt/{transaction} .... printReceipt
    GET    /history ................... history
    GET    /transaction/{transaction}  getTransaction (route)
});
```

#### API Routes

```php
GET /api/transactions/{transaction} .. getTransaction (API endpoint)
// Dipanggil dari history modal untuk fetch detail
```

### Views (Blade Templates)

#### `kasir/pos/index.blade.php`

- Daftar produk grid (left side)
- Cart display (right side)
- Tombol scan uang, selesaikan, batalkan
- Modal untuk scan money dengan webcam
- Lengkap JavaScript untuk handling cart

#### `kasir/pos/receipt.blade.php`

- Struk profesional
- Format table untuk items
- Subtotal, tax, total calculation
- Print styling CSS
- Tombol print & back

#### `kasir/pos/history.blade.php`

- Table dengan pagination
- Action buttons: lihat struk, lihat detail
- Modal untuk detail transaksi
- JavaScript untuk fetch detail via API

---

## 🔒 Security Features

### 1. Anti-Manipulasi Harga ✅

```php
// VULNERABLE (tidak boleh dilakukan):
price = $_POST['price']  // ❌ Bisa dimanipulasi

// SECURE (yang dilakukan):
price = Product::getValidPrice($product_id)  // ✅ Dari database
```

**Cara Kerja**:

1. Frontend tampilkan harga dari product card
2. Backend ambil harga dari database saat addItem
3. Backend recalculate ulang saat completeTransaction
4. Compare dengan harga product terbaru
5. Disimpan dengan harga terbaru

### 2. Authorization (RBAC) ✅

```php
// Hanya cashier yang bisa akses POS
Route::middleware(['role:kasir'])->group(...)

// Setiap request validasi:
- Transaksi milik user itu
- Status transaksi masih pending
- User adalah cashier atau admin
```

### 3. Input Validation ✅

- Backend validation menggunakan Form Requests
- Validasi type, range, existence
- Custom validation rules

### 4. Audit Logging ✅

```php
SecurityLog::logEvent(
    action: 'Item Added to Transaction',
    description: 'Product X x{qty} added',
    severity: 'info',
    module: 'pos_system'
);
```

**Events yang dicatat**:

- Item added
- Item removed
- Transaction completed
- Unauthorized access attempts

### 5. CSRF Protection ✅

```html
<meta name="csrf-token" content="{{ csrf_token() }}" />
```

```javascript
fetch(url, {
  headers: {
    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
  },
});
```

---

## 📱 User Interface

### POS Interface (index.blade.php)

```
┌─────────────────────────────────────────────────┐
│ POS TRANSAKSI                                   │
├─────────────────────────────────────────────────┤
│  PRODUK (left)              │    KERANJANG (right)
│                              │
│ ┌──────────┬──────────┐     │ ┌───────────────┐
│ │ Sarung   │ Handwrap │     │ │ Keranjang:    │
│ │ Rp 350K  │ Rp 50K   │     │ │               │
│ │ Stok: 10 │ Stok: 25 │     │ │ Item 1 x 2    │
│ └──────────┴──────────┘     │ │ Rp 350K x 2   │
│                              │ │ = Rp 700K    │
│ ┌──────────┬──────────┐     │ │               │
│ │ Minuman  │ Personal │     │ │ Subtotal: ... │
│ │ Rp 15K   │ Rp 100K  │     │ │ Pajak: Rp 0   │
│ │ Stok: 50 │ Stok: 5  │     │ │ Total: ...    │
│ └──────────┴──────────┘     │ │               │
│                              │ │ [Scan Uang]   │
│                              │ │ [Selesaikan]  │
│                              │ │ [Batalkan]    │
│                              │ └───────────────┘
└─────────────────────────────────────────────────┘
```

### Receipt (receipt.blade.php)

```
SASANA BELA DIRI
POS Transaction Receipt
═══════════════════════════
No. Transaksi: TRX20240115000001
Kasir: Budi Santoso
Tanggal: 15/01/2024 10:30:45
───────────────────────────
Produk | Qty | Harga | Subtotal
Sarung Tinju | 2 | 350K | 700K
Handwrap | 1 | 50K | 50K
───────────────────────────
Subtotal: Rp 750.000
Pajak (0%): Rp 0
TOTAL: Rp 750.000
───────────────────────────
Metode Pembayaran: TUNAI
Status: SELESAI
───────────────────────────
Terima kasih telah berbelanja
```

### History (history.blade.php)

```
┌───────────────────────────────────────────────────────────┐
│ RIWAYAT TRANSAKSI                     [+ Transaksi Baru]  │
├───────────────────────────────────────────────────────────┤
│ No. Transaksi │ Tanggal  │ Items │ Total    │ Metode │ ... │
├───────────────────────────────────────────────────────────┤
│ TRX20240115001│ 15/01 10:30 │ 3 items│ 750K │ Tunai  │ ... │
│ TRX20240115002│ 15/01 11:15 │ 2 items│ 450K │ Kartu  │ ... │
│ TRX20240115003│ 15/01 12:00 │ 5 items│ 1.2M │ Transfer│ .. │
└───────────────────────────────────────────────────────────┘

Modal Detail:
┌─────────────────────────────┐
│ Detail TRX20240115001       │
├─────────────────────────────┤
│ Kasir: Budi Santoso         │
│ Metode: Tunai              │
│                             │
│ Produk    │ Qty │ Harga │ Total
│ Sarung    │ 2 │ 350K │ 700K
│ Handwrap  │ 1 │ 50K  │ 50K
│                             │
│ Subtotal: Rp 750.000       │
│ TOTAL: Rp 750.000          │
└─────────────────────────────┘
```

---

## 💻 API Endpoints

### Create Transaction

```http
POST /kasir/pos/create-transaction
Content-Type: application/json
X-CSRF-TOKEN: {token}

Response:
{
    "id": 1,
    "transaction_number": "TRX20240115000001",
    "cashier_id": 2,
    "subtotal": 0,
    "total": 0,
    "payment_status": "pending",
    "created_at": "2024-01-15T10:30:00Z"
}
```

### Add Item

```http
POST /kasir/pos/add-item
Content-Type: application/json
X-CSRF-TOKEN: {token}

Request:
{
    "transaction_id": 1,
    "product_id": 1,
    "quantity": 2
}

Response:
{
    "success": true,
    "transaction": { ... },
    "total": 700000
}
```

### Remove Item

```http
POST /kasir/pos/remove-item
Content-Type: application/json
X-CSRF-TOKEN: {token}

Request:
{
    "detail_id": 5
}

Response:
{
    "success": true,
    "total": 400000
}
```

### Complete Transaction

```http
POST /kasir/pos/complete-transaction
Content-Type: application/json
X-CSRF-TOKEN: {token}

Request:
{
    "transaction_id": 1,
    "payment_method": "cash"
}

Response:
{
    "success": true,
    "transaction": { ... },
    "receipt_url": "/kasir/pos/receipt/1"
}
```

### Get Transaction (API)

```http
GET /api/transactions/1
Authorization: Bearer {token}

Response:
{
    "id": 1,
    "transaction_number": "TRX20240115000001",
    "cashier_id": 2,
    "subtotal": 750000,
    "total": 750000,
    "payment_method": "cash",
    "payment_status": "completed",
    "details": [
        {
            "id": 1,
            "product_id": 1,
            "quantity": 2,
            "price": 350000,
            "subtotal": 700000,
            "product": { "id": 1, "name": "Sarung Tinju", ... }
        }
    ],
    "cashier": { "id": 2, "name": "Budi Santoso", ... }
}
```

---

## 🧪 Testing Guide

### Test Case 1: Add Product

1. Login sebagai kasir
2. Masuk ke /kasir/pos
3. Klik produk "Sarung Tinju"
4. Input quantity: 2
5. ✅ Produk muncul di keranjang
6. ✅ Subtotal & total ter-update

### Test Case 2: Remove Product

1. Dari keranjang, klik tombol hapus
2. Confirm dialog
3. ✅ Produk dihapus
4. ✅ Total ter-update

### Test Case 3: Complete Transaction

1. Pastikan ada item di keranjang
2. Pilih metode pembayaran
3. Klik "Selesaikan Transaksi"
4. ✅ Struk terbuka
5. ✅ Status berubah ke "completed"

### Test Case 4: View History

1. Klik "Riwayat Transaksi"
2. ✅ Daftar transaksi tampil dengan pagination
3. Klik "Lihat Detail" pada transaksi
4. ✅ Modal tampil dengan detail lengkap

### Test Case 5: Anti-Manipulasi

1. Buka DevTools → Network
2. Buat transaksi baru
3. Modifikasi harga di request (misal 350000 jadi 1000)
4. ✅ Backend reject atau gunakan harga dari DB
5. ✅ Log ditanam ke SecurityLog

---

## 📚 File Structure

```
laravel-app/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── POSController.php
│   │   └── Requests/
│   │       ├── StoreTransactionItemRequest.php
│   │       ├── CompleteTransactionRequest.php
│   │       └── RemoveTransactionItemRequest.php
│   └── Models/
│       ├── Transaction.php
│       ├── TransactionDetail.php
│       └── Product.php
│
├── database/
│   └── migrations/
│       ├── 2024_01_03_000000_create_transactions_table.php
│       └── 2024_01_04_000000_create_transaction_details_table.php
│
├── resources/views/kasir/pos/
│   ├── index.blade.php
│   ├── receipt.blade.php
│   └── history.blade.php
│
└── routes/
    ├── web.php
    └── api.php
```

---

## 🚀 Quick Start

### Installation

```bash
# 1. Migrate database
php artisan migrate

# 2. Seed demo data
php artisan db:seed

# 3. Serve
php artisan serve
```

### Usage

```
1. Login: kasir@gym.local / kasir123
2. Navigate to: /kasir/pos
3. Click product → enter quantity
4. Complete transaction with payment method
5. Print receipt
```

---

**Version**: 1.0  
**Last Updated**: 2024  
**Status**: ✅ Production Ready
