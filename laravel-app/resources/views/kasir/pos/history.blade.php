@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">
        <i class="fas fa-history"></i> Riwayat Transaksi
    </h1>

    <div class="card bg-dark border-secondary">
        <div class="card-header border-secondary">
            <div class="row align-items-center">
                <div class="col">
                    <h5 class="mb-0">Daftar Transaksi</h5>
                </div>
                <div class="col-auto">
                    <a href="{{ route('kasir-pos-index') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Transaksi Baru
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-dark table-hover">
                    <thead>
                        <tr>
                            <th>No. Transaksi</th>
                            <th>Tanggal & Jam</th>
                            <th>Jumlah Item</th>
                            <th>Total</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                            <tr>
                                <td>
                                    <strong>{{ $transaction->transaction_number }}</strong>
                                </td>
                                <td>
                                    <small>{{ $transaction->created_at->format('d/m/Y H:i') }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $transaction->details->count() }} item</span>
                                </td>
                                <td>
                                    <strong class="text-success">Rp {{ number_format($transaction->total, 0, ',', '.') }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ ucfirst($transaction->payment_method) }}</span>
                                </td>
                                <td>
                                    @if($transaction->payment_status === 'completed')
                                        <span class="badge bg-success">Selesai</span>
                                    @elseif($transaction->payment_status === 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @else
                                        <span class="badge bg-danger">Dibatalkan</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('kasir-pos-print-receipt', $transaction->id) }}" 
                                           class="btn btn-outline-primary" target="_blank" title="Lihat Struk">
                                            <i class="fas fa-receipt"></i>
                                        </a>
                                        <button class="btn btn-outline-info" onclick="showTransactionDetails({{ $transaction->id }})" title="Detail">
                                            <i class="fas fa-info-circle"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fas fa-inbox"></i> Belum ada transaksi
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Transaksi -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-dark border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title" id="modalTitle">Detail Transaksi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <div class="spinner-border" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script>
async function showTransactionDetails(transactionId) {
    const modal = new bootstrap.Modal(document.getElementById('detailModal'));
    
    try {
        const response = await fetch(`/api/transactions/${transactionId}`);
        
        if (!response.ok) {
            throw new Error('Failed to fetch transaction');
        }

        const transaction = await response.json();

        let itemsHtml = transaction.details.map(detail => `
            <tr>
                <td>${detail.product.name}</td>
                <td class="text-end">${detail.quantity}</td>
                <td class="text-end">Rp ${new Intl.NumberFormat('id-ID').format(detail.price)}</td>
                <td class="text-end"><strong>Rp ${new Intl.NumberFormat('id-ID').format(detail.subtotal)}</strong></td>
            </tr>
        `).join('');

        const createdDate = new Date(transaction.created_at).toLocaleDateString('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });

        const modalBody = `
            <div class="row mb-3">
                <div class="col-6">
                    <strong>No. Transaksi:</strong><br>
                    <span class="badge bg-info">${transaction.transaction_number}</span>
                </div>
                <div class="col-6 text-end">
                    <strong>Tanggal:</strong><br>
                    <small>${createdDate}</small>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <strong>Kasir:</strong> ${transaction.cashier.name}
                </div>
                <div class="col-6 text-end">
                    <strong>Metode:</strong> ${transaction.payment_method.charAt(0).toUpperCase() + transaction.payment_method.slice(1)}
                </div>
            </div>

            <hr>

            <table class="table table-dark table-sm">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th class="text-end">Qty</th>
                        <th class="text-end">Harga</th>
                        <th class="text-end">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    ${itemsHtml}
                </tbody>
            </table>

            <div class="border-top border-secondary pt-3">
                <div class="row mb-2">
                    <div class="col-6">Subtotal</div>
                    <div class="col-6 text-end">Rp ${new Intl.NumberFormat('id-ID').format(transaction.subtotal)}</div>
                </div>
                <div class="row">
                    <div class="col-6"><strong>TOTAL</strong></div>
                    <div class="col-6 text-end"><strong class="text-success">Rp ${new Intl.NumberFormat('id-ID').format(transaction.total)}</strong></div>
                </div>
            </div>
        `;

        document.getElementById('modalTitle').textContent = `Detail Transaksi - ${transaction.transaction_number}`;
        document.getElementById('modalBody').innerHTML = modalBody;
        modal.show();
    } catch (error) {
        console.error('Error:', error);
        document.getElementById('modalBody').innerHTML = '<div class="alert alert-danger">Gagal memuat detail transaksi</div>';
    }
}
</script>
@endsection
