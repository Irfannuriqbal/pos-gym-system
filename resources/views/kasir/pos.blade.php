@extends('layouts.app')

@section('title', 'Transaksi POS - POS Gym Management')

@section('content')
<div class="dashboard-container">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-30">
        <div>
            <h1 class="dashboard-title">
                <i class="fas fa-shopping-cart me-3"></i>Transaksi POS
            </h1>
            <p class="dashboard-date mt-2">
                <i class="fas fa-calendar-alt"></i> 
                <span id="currentDate"></span>
            </p>
        </div>
        <button class="btn btn-primary" onclick="newTransaction()">
            <i class="fas fa-plus me-2"></i>Transaksi Baru
        </button>
    </div>

    <div class="row g-4">
        <!-- Product Selection -->
        <div class="col-lg-8">
            <div class="chart-card">
                <div class="chart-header">
                    <h5><i class="fas fa-box me-2"></i>Pilih Produk</h5>
                    <div class="chart-filter">
                        <input type="text" class="form-control" placeholder="Cari produk..." id="searchProduct" style="width: 250px;">
                    </div>
                </div>
                <div class="chart-body">
                    <div class="row g-3" id="productGrid">
                        @php
                            $products = [
                                ['id' => 1, 'name' => 'Membership Bulanan', 'price' => 150000, 'category' => 'Membership'],
                                ['id' => 2, 'name' => 'Membership Tahunan', 'price' => 1500000, 'category' => 'Membership'],
                                ['id' => 3, 'name' => 'Personal Trainer', 'price' => 500000, 'category' => 'Layanan'],
                                ['id' => 4, 'name' => 'Minuman Energi', 'price' => 25000, 'category' => 'Minuman'],
                                ['id' => 5, 'name' => 'Protein Shake', 'price' => 50000, 'category' => 'Minuman'],
                                ['id' => 6, 'name' => 'Towel', 'price' => 75000, 'category' => 'Merchandise'],
                                ['id' => 7, 'name' => 'Water Bottle', 'price' => 100000, 'category' => 'Merchandise'],
                                ['id' => 8, 'name' => 'Gym Bag', 'price' => 250000, 'category' => 'Merchandise'],
                            ];
                        @endphp
                        
                        @foreach($products as $product)
                        <div class="col-md-6 col-lg-4">
                            <div class="product-card" onclick="addToCart({{ $product['id'] }}, '{{ $product['name'] }}', {{ $product['price'] }})">
                                <div class="product-icon">
                                    <i class="fas fa-{{ $product['category'] == 'Membership' ? 'id-card' : ($product['category'] == 'Layanan' ? 'user-tie' : ($product['category'] == 'Minuman' ? 'glass-martini' : 'shopping-bag')) }}"></i>
                                </div>
                                <div class="product-info">
                                    <h6>{{ $product['name'] }}</h6>
                                    <small>{{ $product['category'] }}</small>
                                    <p class="product-price">Rp {{ number_format($product['price'], 0, ',', '.') }}</p>
                                </div>
                                <button class="btn-add">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Cart & Checkout -->
        <div class="col-lg-4">
            <!-- Transaction Info -->
            <div class="chart-card mb-4">
                <div class="chart-header">
                    <h5><i class="fas fa-info-circle me-2"></i>Info Transaksi</h5>
                </div>
                <div class="chart-body">
                    <div class="info-item">
                        <span>No. Transaksi:</span>
                        <strong>#TRX-{{ substr(md5(time()), 0, 8) }}</strong>
                    </div>
                    <div class="info-item">
                        <span>Tanggal:</span>
                        <strong id="transDate"></strong>
                    </div>
                    <div class="info-item">
                        <span>Jam:</span>
                        <strong id="transTime"></strong>
                    </div>
                    <div class="info-item">
                        <span>Kasir:</span>
                        <strong>{{ auth()->user()->name }}</strong>
                    </div>
                </div>
            </div>

            <!-- Cart Items -->
            <div class="chart-card mb-4">
                <div class="chart-header">
                    <h5><i class="fas fa-shopping-bag me-2"></i>Keranjang</h5>
                    <span class="badge bg-primary" id="cartCount">0</span>
                </div>
                <div class="chart-body">
                    <div id="cartItems" class="cart-items">
                        <p class="text-center text-muted">Keranjang kosong</p>
                    </div>
                </div>
            </div>

            <!-- Calculation -->
            <div class="chart-card mb-4">
                <div class="chart-body">
                    <div class="calculation-row">
                        <span>Subtotal:</span>
                        <strong id="subtotal">Rp 0</strong>
                    </div>
                    <div class="calculation-row">
                        <span>Diskon (%):</span>
                        <div>
                            <input type="number" id="discountPercent" value="0" min="0" max="100" class="form-control form-control-sm" style="width: 80px;" onchange="calculateTotal()">
                        </div>
                    </div>
                    <div class="calculation-row">
                        <span>Diskon (Rp):</span>
                        <strong id="discountAmount">Rp 0</strong>
                    </div>
                    <div class="calculation-row">
                        <span>PPN (10%):</span>
                        <strong id="tax">Rp 0</strong>
                    </div>
                    <hr>
                    <div class="calculation-row total">
                        <span>TOTAL:</span>
                        <strong id="totalAmount">Rp 0</strong>
                    </div>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="chart-card mb-4">
                <div class="chart-header">
                    <h5><i class="fas fa-credit-card me-2"></i>Metode Pembayaran</h5>
                </div>
                <div class="chart-body">
                    <div class="payment-methods">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="cash" checked>
                            <span><i class="fas fa-money-bill"></i> Tunai</span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="card">
                            <span><i class="fas fa-credit-card"></i> Kartu</span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="transfer">
                            <span><i class="fas fa-bank"></i> Transfer</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="d-grid gap-2">
                <button class="btn btn-success btn-lg" onclick="completeTransaction()" id="completeBtn" disabled>
                    <i class="fas fa-check me-2"></i>Selesaikan Transaksi
                </button>
                <button class="btn btn-secondary btn-lg" onclick="cancelTransaction()">
                    <i class="fas fa-times me-2"></i>Batal
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .product-card {
        background: #fff;
        border: 2px solid #e9ecef;
        border-radius: 12px;
        padding: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    body.dark-mode .product-card {
        background: #2a2a2a;
        border-color: #333;
    }

    .product-card:hover {
        border-color: var(--primary);
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2);
        transform: translateY(-3px);
    }

    .product-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, rgba(13, 110, 253, 0.2) 0%, rgba(13, 110, 253, 0.1) 100%);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: var(--primary);
    }

    .product-info h6 {
        margin: 0;
        font-weight: 600;
        color: var(--dark);
        font-size: 14px;
    }

    body.dark-mode .product-info h6 {
        color: #fff;
    }

    .product-info small {
        color: var(--secondary);
        font-size: 12px;
    }

    .product-price {
        margin: 8px 0 0 0;
        font-size: 16px;
        font-weight: 700;
        color: var(--primary);
    }

    .btn-add {
        position: absolute;
        top: 10px;
        right: 10px;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: var(--primary);
        border: none;
        color: #fff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .btn-add:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 8px rgba(13, 110, 253, 0.3);
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #e9ecef;
        font-size: 13px;
    }

    body.dark-mode .info-item {
        border-bottom-color: #333;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-item span {
        color: var(--secondary);
    }

    .cart-items {
        max-height: 300px;
        overflow-y: auto;
    }

    .cart-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px;
        background: var(--card-bg);
        border-radius: 8px;
        margin-bottom: 10px;
        gap: 10px;
    }

    body.dark-mode .cart-item {
        background: #333;
    }

    .cart-item-info {
        flex: 1;
        min-width: 0;
    }

    .cart-item-name {
        font-size: 13px;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 4px;
    }

    body.dark-mode .cart-item-name {
        color: #fff;
    }

    .cart-item-price {
        font-size: 12px;
        color: var(--secondary);
    }

    .cart-item-qty {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .cart-item-qty button {
        width: 24px;
        height: 24px;
        padding: 0;
        font-size: 12px;
        border-radius: 4px;
    }

    .calculation-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        font-size: 14px;
        border-bottom: 1px solid #e9ecef;
    }

    body.dark-mode .calculation-row {
        border-bottom-color: #333;
    }

    .calculation-row.total {
        border: none;
        font-size: 18px;
        font-weight: 700;
        color: var(--primary);
        padding: 15px 0;
    }

    .payment-methods {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .payment-option {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px;
        background: var(--card-bg);
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    body.dark-mode .payment-option {
        background: #333;
    }

    .payment-option:hover {
        background: #e7f1ff;
    }

    body.dark-mode .payment-option:hover {
        background: #1a3a5c;
    }

    .payment-option input[type="radio"] {
        cursor: pointer;
    }

    .payment-option span {
        font-size: 14px;
        font-weight: 500;
        color: var(--dark);
    }

    body.dark-mode .payment-option span {
        color: #fff;
    }

    .payment-option i {
        font-size: 16px;
        width: 20px;
        text-align: center;
    }
</style>

<script>
    let cartData = [];
    let subtotalAmount = 0;

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        updateDateTime();
        setInterval(updateDateTime, 1000);
    });

    // Update Date & Time
    function updateDateTime() {
        const now = new Date();
        const dateFormatter = new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        const timeFormatter = new Intl.DateTimeFormat('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        
        document.getElementById('currentDate').textContent = dateFormatter.format(now);
        document.getElementById('transDate').textContent = dateFormatter.format(now);
        document.getElementById('transTime').textContent = timeFormatter.format(now);
    }

    // Add to Cart
    function addToCart(id, name, price) {
        const existingItem = cartData.find(item => item.id === id);
        
        if (existingItem) {
            existingItem.quantity++;
        } else {
            cartData.push({
                id: id,
                name: name,
                price: price,
                quantity: 1
            });
        }
        
        renderCart();
        calculateTotal();
        showSuccess('Berhasil', name + ' ditambahkan ke keranjang');
    }

    // Render Cart
    function renderCart() {
        const cartContainer = document.getElementById('cartItems');
        
        if (cartData.length === 0) {
            cartContainer.innerHTML = '<p class="text-center text-muted">Keranjang kosong</p>';
            document.getElementById('cartCount').textContent = '0';
            document.getElementById('completeBtn').disabled = true;
            return;
        }

        cartContainer.innerHTML = cartData.map((item, index) => `
            <div class="cart-item">
                <div class="cart-item-info">
                    <div class="cart-item-name">${item.name}</div>
                    <div class="cart-item-price">Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</div>
                </div>
                <div class="cart-item-qty">
                    <button class="btn btn-sm btn-outline-secondary" onclick="updateQuantity(${index}, -1)">-</button>
                    <span>${item.quantity}</span>
                    <button class="btn btn-sm btn-outline-secondary" onclick="updateQuantity(${index}, 1)">+</button>
                    <button class="btn btn-sm btn-outline-danger" onclick="removeFromCart(${index})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `).join('');

        document.getElementById('cartCount').textContent = cartData.length;
        document.getElementById('completeBtn').disabled = false;
    }

    // Update Quantity
    function updateQuantity(index, change) {
        cartData[index].quantity += change;
        if (cartData[index].quantity <= 0) {
            removeFromCart(index);
        } else {
            renderCart();
            calculateTotal();
        }
    }

    // Remove from Cart
    function removeFromCart(index) {
        cartData.splice(index, 1);
        renderCart();
        calculateTotal();
    }

    // Calculate Total
    function calculateTotal() {
        subtotalAmount = cartData.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const discountPercent = parseFloat(document.getElementById('discountPercent').value) || 0;
        const discountAmount = (subtotalAmount * discountPercent) / 100;
        const taxableAmount = subtotalAmount - discountAmount;
        const tax = taxableAmount * 0.1;
        const total = taxableAmount + tax;

        document.getElementById('subtotal').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotalAmount);
        document.getElementById('discountAmount').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(discountAmount);
        document.getElementById('tax').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(tax);
        document.getElementById('totalAmount').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    }

    // Complete Transaction
    function completeTransaction() {
        if (cartData.length === 0) {
            showError('Keranjang Kosong', 'Silahkan tambahkan produk terlebih dahulu');
            return;
        }

        const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
        const totalText = document.getElementById('totalAmount').textContent;

        showConfirm(
            'Konfirmasi Transaksi',
            'Total: ' + totalText + '\nMetode Pembayaran: ' + (paymentMethod === 'cash' ? 'Tunai' : paymentMethod === 'card' ? 'Kartu' : 'Transfer'),
            function() {
                showLoading('Memproses transaksi...');
                setTimeout(() => {
                    hideLoading();
                    showSuccess('Transaksi Berhasil', 'Transaksi telah dicatat. Silahkan cetak receipt.');
                    setTimeout(() => {
                        printReceipt();
                        cartData = [];
                        renderCart();
                        document.getElementById('discountPercent').value = '0';
                        calculateTotal();
                    }, 1500);
                }, 2000);
            }
        );
    }

    // Print Receipt
    function printReceipt() {
        let receiptHTML = '<div style="font-family: monospace; width: 80mm; margin: 0 auto; padding: 20px;">';
        receiptHTML += '<div style="text-align: center; border-bottom: 1px dashed #000; padding-bottom: 10px;">';
        receiptHTML += '<h3 style="margin: 0;">POS GYM MANAGEMENT</h3>';
        receiptHTML += '<small>Jl. Contoh No. 123</small><br>';
        receiptHTML += '<small>(021) 1234-5678</small>';
        receiptHTML += '</div>';
        receiptHTML += '<div style="border-bottom: 1px dashed #000; padding: 10px 0; margin: 10px 0;">';
        receiptHTML += '<small>No: #TRX-' + Math.random().toString(36).substr(2, 8).toUpperCase() + '</small><br>';
        receiptHTML += '<small>' + new Date().toLocaleString('id-ID') + '</small><br>';
        receiptHTML += '<small>Kasir: ' + document.querySelector('.user-info p').textContent + '</small>';
        receiptHTML += '</div>';
        receiptHTML += '<table style="width: 100%; font-size: 12px; border-collapse: collapse;">';
        receiptHTML += '<tr><td>Barang</td><td style="text-align: center;">Qty</td><td style="text-align: right;">Harga</td></tr>';
        receiptHTML += '<tr><td colspan="3" style="border-bottom: 1px dashed #000;"></td></tr>';
        
        cartData.forEach(item => {
            receiptHTML += '<tr>';
            receiptHTML += '<td>' + item.name + '</td>';
            receiptHTML += '<td style="text-align: center;">' + item.quantity + '</td>';
            receiptHTML += '<td style="text-align: right;">Rp ' + new Intl.NumberFormat('id-ID').format(item.price * item.quantity) + '</td>';
            receiptHTML += '</tr>';
        });
        
        receiptHTML += '<tr><td colspan="3" style="border-bottom: 1px dashed #000;"></td></tr>';
        receiptHTML += '<tr style="font-weight: bold;"><td colspan="2">TOTAL</td><td style="text-align: right;">' + document.getElementById('totalAmount').textContent + '</td></tr>';
        receiptHTML += '</table>';
        receiptHTML += '<div style="text-align: center; margin-top: 20px;">';
        receiptHTML += '<small>Terima kasih atas kunjungan Anda!</small><br>';
        receiptHTML += '<small>Kunjungi kembali!</small>';
        receiptHTML += '</div>';
        receiptHTML += '</div>';

        const printWindow = window.open('', '_blank');
        printWindow.document.write(receiptHTML);
        printWindow.print();
    }

    // New Transaction
    function newTransaction() {
        showConfirm('Transaksi Baru', 'Mulai transaksi baru?', function() {
            cartData = [];
            renderCart();
            document.getElementById('discountPercent').value = '0';
            calculateTotal();
            showSuccess('Transaksi Baru', 'Siap untuk transaksi baru');
        });
    }

    // Cancel Transaction
    function cancelTransaction() {
        showConfirm('Batalkan Transaksi', 'Apakah Anda yakin ingin membatalkan transaksi?', function() {
            cartData = [];
            renderCart();
            document.getElementById('discountPercent').value = '0';
            calculateTotal();
            showSuccess('Dibatalkan', 'Transaksi telah dibatalkan');
        });
    }
</script>
@endsection
