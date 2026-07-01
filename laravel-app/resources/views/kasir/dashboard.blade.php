@extends('layouts.app')

@section('title', 'Kasir Dashboard')

@section('content')
<h1 class="mb-4">
    <i class="fas fa-tachometer-alt"></i> Dashboard Kasir
</h1>

<div class="row">
    <div class="col-md-3 mb-3">
        <div class="card bg-dark border-success">
            <div class="card-body text-center">
                <h6 class="card-title text-muted">Omset Hari Ini</h6>
                <h3 class="text-success mb-0">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card bg-dark border-info">
            <div class="card-body text-center">
                <h6 class="card-title text-muted">Transaksi Hari Ini</h6>
                <h3 class="text-info mb-0">{{ $todayCount }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card bg-dark border-warning">
            <div class="card-body">
                <h6 class="card-title text-muted">Quick Actions</h6>
                <div class="btn-group w-100" role="group">
                    <a href="{{ route('kasir-pos-index') }}" class="btn btn-primary">
                        <i class="fas fa-cash-register"></i> POS
                    </a>
                    <a href="{{ route('kasir-membership-create') }}" class="btn btn-warning">
                        <i class="fas fa-user-plus"></i> Member
                    </a>
                    <a href="{{ route('kasir-fake-money-scanner') }}" class="btn btn-info">
                        <i class="fas fa-camera"></i> Scan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary">
                <h5 class="mb-0">Transaksi Terbaru</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-dark table-sm">
                        <thead>
                            <tr>
                                <th>No. Transaksi</th>
                                <th>Total</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->transaction_number }}</td>
                                    <td><strong>Rp {{ number_format($transaction->total, 0, ',', '.') }}</strong></td>
                                    <td><span class="badge bg-secondary">{{ ucfirst($transaction->payment_method) }}</span></td>
                                    <td><span class="badge bg-{{ $transaction->payment_status === 'completed' ? 'success' : 'warning' }}">{{ ucfirst($transaction->payment_status) }}</span></td>
                                    <td><small>{{ $transaction->created_at->diffForHumans() }}</small></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Belum ada transaksi hari ini</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary">
                <h5 class="mb-0">Produk Tersedia</h5>
            </div>
            <div class="card-body">
                @forelse($products->take(5) as $product)
                    <div class="mb-2 pb-2 border-bottom border-secondary">
                        <div class="d-flex justify-content-between">
                            <span>{{ $product->name }}</span>
                            <span class="text-success">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        </div>
                        <small class="text-muted">Stok: {{ $product->stock }}</small>
                    </div>
                @empty
                    <p class="text-muted text-center">Tidak ada produk</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection
