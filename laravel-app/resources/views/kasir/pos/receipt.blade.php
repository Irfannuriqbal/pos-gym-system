@extends('layouts.app')

@section('title', 'Struk Transaksi #' . $transaction->transaction_number)

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary bg-dark text-center">
                <h3 class="mb-0">SASANA BELA DIRI</h3>
                <p class="text-muted mb-0">POS Transaction Receipt</p>
            </div>
            <div class="card-body" id="receipt-content">
                <div class="text-center mb-4">
                    <hr>
                    <p class="mb-1"><strong>No. Transaksi:</strong> {{ $transaction->transaction_number }}</p>
                    <p class="mb-1"><strong>Kasir:</strong> {{ $transaction->cashier->name }}</p>
                    <p class="mb-1"><strong>Tanggal:</strong> {{ $transaction->created_at->format('d/m/Y H:i:s') }}</p>
                    <hr>
                </div>

                <div class="table-responsive mb-4">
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
                            @forelse($transaction->details as $detail)
                                <tr>
                                    <td>{{ $detail->product->name }}</td>
                                    <td class="text-end">{{ $detail->quantity }}</td>
                                    <td class="text-end">Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                                    <td class="text-end"><strong>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</strong></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Tidak ada item</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-top border-bottom border-secondary py-3 mb-4">
                    <div class="row mb-2">
                        <div class="col-6">Subtotal</div>
                        <div class="col-6 text-end">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-6">Pajak (0%)</div>
                        <div class="col-6 text-end">Rp 0</div>
                    </div>
                    <div class="row text-success">
                        <div class="col-6"><strong>TOTAL</strong></div>
                        <div class="col-6 text-end"><strong>Rp {{ number_format($transaction->total, 0, ',', '.') }}</strong></div>
                    </div>
                </div>

                <div class="mb-4">
                    <p class="mb-1"><strong>Metode Pembayaran:</strong> 
                        <span class="badge bg-info">{{ ucfirst($transaction->payment_method) }}</span>
                    </p>
                    <p class="mb-1"><strong>Status:</strong> 
                        <span class="badge bg-{{ $transaction->payment_status === 'completed' ? 'success' : 'warning' }}">
                            {{ ucfirst($transaction->payment_status) }}
                        </span>
                    </p>
                </div>

                <div class="text-center border-top border-secondary pt-3">
                    <p class="text-muted mb-0 small">Terima kasih telah berbelanja</p>
                    <p class="text-muted small">Semoga puas dengan layanan kami</p>
                </div>
            </div>

            <div class="card-footer border-secondary bg-dark">
                <button class="btn btn-primary w-100" onclick="window.print()">
                    <i class="fas fa-print"></i> Print Struk
                </button>
                <a href="{{ route('kasir-pos-index') }}" class="btn btn-secondary w-100 mt-2">
                    <i class="fas fa-arrow-left"></i> Kembali ke POS
                </a>
            </div>
        </div>
    </div>
</div>

<style media="print">
    body {
        background-color: white;
    }
    .card {
        border: 1px solid black !important;
    }
    .btn {
        display: none;
    }
    #receipt-content {
        color: black;
    }
</style>
@endsection
