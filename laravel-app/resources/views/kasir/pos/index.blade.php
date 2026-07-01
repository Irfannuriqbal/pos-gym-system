@extends('layouts.app')

@section('title', 'POS Transaksi')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">
        <i class="fas fa-cash-register"></i> POS Transaksi
    </h1>

    <div class="row">
        <!-- Products -->
        <div class="col-lg-8">
            <div class="card bg-dark border-secondary mb-4">
                <div class="card-header border-secondary">
                    <h5 class="mb-0">Produk</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach($products as $product)
                            <div class="col-md-6">
                                <div class="card bg-secondary cursor-pointer product-card" 
                                     data-product-id="{{ $product->id }}"
                                     data-product-name="{{ $product->name }}"
                                     data-product-price="{{ $product->price }}">
                                    <div class="card-body">
                                        <h6 class="card-title">{{ $product->name }}</h6>
                                        <p class="card-text text-muted">{{ $product->category }}</p>
                                        <strong class="text-success">Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                                        <br>
                                        <small class="text-info">Stok: {{ $product->stock }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Cart -->
        <div class="col-lg-4">
            <div class="card bg-dark border-secondary">
                <div class="card-header border-secondary bg-dark">
                    <h5 class="mb-0">Keranjang</h5>
                </div>
                <div class="card-body" id="cart-items">
                    <p class="text-muted text-center">Keranjang kosong</p>
                </div>
                <div class="card-footer border-secondary bg-dark">
                    <div class="mb-3">
                        <div class="row">
                            <div class="col-6">Subtotal:</div>
                            <div class="col-6 text-end"><strong id="subtotal">Rp 0</strong></div>
                        </div>
                        <div class="row">
                            <div class="col-6">Pajak:</div>
                            <div class="col-6 text-end"><strong id="tax">Rp 0</strong></div>
                        </div>
                    </div>
                    
                    <div class="alert alert-info mb-3">
                        <strong id="total">Total: Rp 0</strong>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select id="payment-method" class="form-select bg-dark border-secondary text-light">
                            <option value="cash">Uang Tunai</option>
                            <option value="card">Kartu</option>
                            <option value="transfer">Transfer</option>
                        </select>
                    </div>

                    <button class="btn btn-success w-100 mb-2" id="btn-scan-money">
                        <i class="fas fa-camera"></i> Scan Uang
                    </button>

                    <button class="btn btn-primary w-100" id="btn-complete-transaction">
                        <i class="fas fa-check"></i> Selesaikan Transaksi
                    </button>

                    <button class="btn btn-outline-danger w-100 mt-2" id="btn-cancel-transaction">
                        <i class="fas fa-times"></i> Batalkan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Scan Money -->
<div class="modal fade" id="scanMoneyModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title">Scan Uang</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="camera-container">
                    <video id="video" style="width: 100%; border-radius: 0.5rem;"></video>
                </div>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btn-capture">
                    <i class="fas fa-camera"></i> Ambil Foto
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script>
let currentTransaction = null;
let cartItems = [];

// Create new transaction
async function createTransaction() {
    try {
        const response = await fetch('{{ route('kasir-pos-create-transaction') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        });
        const data = await response.json();
        currentTransaction = data;
        updateCart();
    } catch (error) {
        console.error('Error:', error);
    }
}

// Fetch and update cart
async function updateCart() {
    if (!currentTransaction) return;

    try {
        const response = await fetch(`/kasir/pos/transaction/${currentTransaction.id}`, {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            }
        });
        
        if (!response.ok) return;
        
        const data = await response.json();
        currentTransaction = data;
        cartItems = data.details || [];

        renderCart();
    } catch (error) {
        console.error('Error updating cart:', error);
    }
}

function renderCart() {
    const cartContainer = document.getElementById('cart-items');
    
    if (cartItems.length === 0) {
        cartContainer.innerHTML = '<p class="text-muted text-center">Keranjang kosong</p>';
        updateTotals(0, 0);
        return;
    }

    let html = '<div class="list-group list-group-flush">';
    
    cartItems.forEach(item => {
        html += `
            <div class="list-group-item bg-secondary d-flex justify-content-between align-items-start">
                <div class="flex-grow-1">
                    <h6 class="mb-1">${item.product.name}</h6>
                    <small class="text-muted">${item.quantity}x Rp ${new Intl.NumberFormat('id-ID').format(item.price)}</small>
                </div>
                <div class="text-end">
                    <p class="mb-0 text-success"><strong>Rp ${new Intl.NumberFormat('id-ID').format(item.subtotal)}</strong></p>
                    <button class="btn btn-sm btn-danger" onclick="removeItemFromCart(${item.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
    });
    
    html += '</div>';
    cartContainer.innerHTML = html;
    updateTotals(currentTransaction.subtotal, currentTransaction.total);
}

function updateTotals(subtotal, total) {
    document.getElementById('subtotal').textContent = `Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}`;
    document.getElementById('tax').textContent = 'Rp 0';
    document.getElementById('total').textContent = `Total: Rp ${new Intl.NumberFormat('id-ID').format(total)}`;
}

async function removeItemFromCart(detailId) {
    if (!confirm('Hapus item dari keranjang?')) return;

    try {
        const response = await fetch('{{ route('kasir-pos-remove-item') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ detail_id: detailId })
        });

        if (response.ok) {
            Swal.fire('Sukses', 'Item dihapus dari keranjang', 'success');
            updateCart();
        } else {
            Swal.fire('Error', 'Gagal menghapus item', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

// Add product to cart
document.querySelectorAll('.product-card').forEach(card => {
    card.addEventListener('click', async function() {
        if (!currentTransaction) {
            await createTransaction();
        }

        const quantity = 1; // Default quantity 1

        try {
            const response = await fetch('{{ route('kasir-pos-add-item') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    transaction_id: currentTransaction.id,
                    product_id: this.dataset.productId,
                    quantity: quantity
                })
            });

            if (response.ok) {
                Swal.fire('Sukses', 'Produk ditambahkan ke keranjang', 'success');
                updateCart();
            } else {
                const error = await response.json();
                Swal.fire('Error', error.error || 'Gagal menambahkan produk', 'error');
            }
        } catch (error) {
            console.error('Error:', error);
            Swal.fire('Error', 'Terjadi kesalahan', 'error');
        }
    });
});

// Scan money button
document.getElementById('btn-scan-money').addEventListener('click', function() {
    if (!currentTransaction || cartItems.length === 0) {
        Swal.fire('Warning', 'Tambahkan produk terlebih dahulu', 'warning');
        return;
    }

    const paymentMethod = document.getElementById('payment-method').value;
    if (paymentMethod !== 'cash') {
        Swal.fire('Info', 'Scan uang hanya untuk pembayaran tunai', 'info');
        return;
    }

    const scanModal = new bootstrap.Modal(document.getElementById('scanMoneyModal'));
    scanModal.show();
    initCamera();
});

// Capture photo from camera
document.getElementById('btn-capture').addEventListener('click', function() {
    const video = document.getElementById('video');
    const canvas = document.createElement('canvas');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    const ctx = canvas.getContext('2d');
    ctx.drawImage(video, 0, 0);
    
    canvas.toBlob(blob => {
        scanMoney(blob);
    });
});

async function initCamera() {
    const video = document.getElementById('video');
    try {
        const stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
        video.srcObject = stream;
    } catch (error) {
        console.error('Camera error:', error);
        Swal.fire('Error', 'Tidak bisa mengakses kamera', 'error');
    }
}

async function scanMoney(imageBlob) {
    const formData = new FormData();
    formData.append('image', imageBlob);
    formData.append('transaction_id', currentTransaction.id);

    Swal.fire({
        title: 'Menganalisis...',
        text: 'Sedang memeriksa keaslian uang',
        icon: 'info',
        allowOutsideClick: false,
        didOpen: () => Swal.showLoading()
    });

    try {
        const response = await fetch('{{ route('kasir-fake-money-detect') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: formData
        });

        if (response.ok) {
            const result = await response.json();
            Swal.close();

            const modal = bootstrap.Modal.getInstance(document.getElementById('scanMoneyModal'));
            modal.hide();

            if (result.is_fake) {
                Swal.fire({
                    icon: 'error',
                    title: 'Uang Palsu!',
                    text: `Kepercayaan: ${result.confidence}%`,
                    confirmButtonText: 'OK'
                });
            } else {
                Swal.fire({
                    icon: 'success',
                    title: 'Uang Asli',
                    text: `Kepercayaan: ${result.confidence}%`,
                    confirmButtonText: 'Lanjutkan'
                });
            }
        }
    } catch (error) {
        console.error('Error:', error);
        Swal.fire('Error', 'Gagal memproses scan uang', 'error');
    }
}

// Complete transaction
document.getElementById('btn-complete-transaction').addEventListener('click', async function() {
    if (!currentTransaction || cartItems.length === 0) {
        Swal.fire('Warning', 'Keranjang kosong', 'warning');
        return;
    }

    try {
        const response = await fetch('{{ route('kasir-pos-complete-transaction') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                transaction_id: currentTransaction.id,
                payment_method: document.getElementById('payment-method').value
            })
        });

        if (response.ok) {
            const data = await response.json();
            Swal.fire('Sukses', 'Transaksi berhasil diproses', 'success').then(() => {
                window.open(data.receipt_url, '_blank');
                resetTransaction();
            });
        } else {
            const error = await response.json();
            Swal.fire('Error', error.error || 'Gagal menyelesaikan transaksi', 'error');
        }
    } catch (error) {
        console.error('Error:', error);
        Swal.fire('Error', 'Terjadi kesalahan', 'error');
    }
});

// Cancel transaction
const btnCancelTransaction = document.getElementById('btn-cancel-transaction');
if (btnCancelTransaction) {
    btnCancelTransaction.addEventListener('click', function() {
        if (confirm('Batalkan transaksi ini?')) {
            resetTransaction();
            Swal.fire('Info', 'Transaksi dibatalkan', 'info');
        }
    });
}

function resetTransaction() {
    currentTransaction = null;
    cartItems = [];
    document.getElementById('cart-items').innerHTML = '<p class="text-muted text-center">Keranjang kosong</p>';
    updateTotals(0, 0);
    document.getElementById('payment-method').value = 'cash';
    createTransaction();
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    createTransaction();
});
</script>
@endsection
