@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<h1 class="mb-4">
    <i class="fas fa-chart-line"></i> Dashboard Admin
</h1>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card bg-dark border-success text-success">
            <div class="card-body">
                <h6 class="card-title text-muted">Total Omset</h6>
                <h3 class="mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-dark border-info text-info">
            <div class="card-body">
                <h6 class="card-title text-muted">Total Transaksi</h6>
                <h3 class="mb-0">{{ $totalTransactions }}</h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-dark border-warning text-warning">
            <div class="card-body">
                <h6 class="card-title text-muted">Total Member</h6>
                <h3 class="mb-0">{{ $totalMembers }}</h3>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card bg-dark border-secondary text-light">
            <div class="card-body">
                <h6 class="card-title text-muted">Bulan Ini</h6>
                <h3 class="mb-0">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Daily Transactions Chart -->
    <div class="col-lg-6 mb-4">
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar"></i> Transaksi 30 Hari Terakhir
                </h5>
            </div>
            <div class="card-body">
                <canvas id="dailyChart"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Fake Money Stats -->
    <div class="col-lg-6 mb-4">
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary">
                <h5 class="mb-0">
                    <i class="fas fa-money-bill-wave"></i> Statistik Deteksi Uang Palsu
                </h5>
            </div>
            <div class="card-body">
                <canvas id="fakeMoneyChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Security Events -->
<div class="row">
    <div class="col-lg-6 mb-4">
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary bg-dark">
                <h5 class="mb-0">
                    <i class="fas fa-lock"></i> Aktivitas Keamanan Terbaru
                    <a href="{{ route('admin-security-monitoring') }}" class="btn btn-sm btn-outline-primary float-end">
                        Lihat Semua
                    </a>
                </h5>
            </div>
            <div class="card-body">
                @forelse($recentSecurityEvents as $event)
                    <div class="mb-3 pb-2 border-bottom border-secondary">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>{{ $event->action }}</strong><br>
                                <small class="text-muted">{{ $event->description }}</small>
                            </div>
                            <span class="badge bg-{{ $event->detected_attack ? 'danger' : ($event->severity === 'critical' ? 'danger' : 'warning') }}">
                                {{ ucfirst($event->severity) }}
                            </span>
                        </div>
                        <small class="text-muted">{{ $event->created_at->diffForHumans() }}</small>
                    </div>
                @empty
                    <p class="text-muted text-center">Tidak ada aktivitas keamanan</p>
                @endforelse
            </div>
        </div>
    </div>
    
    <!-- Recent Transactions -->
    <div class="col-lg-6 mb-4">
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary">
                <h5 class="mb-0">
                    <i class="fas fa-receipt"></i> Transaksi Terbaru
                </h5>
            </div>
            <div class="card-body">
                @forelse($recentTransactions as $transaction)
                    <div class="mb-2 pb-2 border-bottom border-secondary">
                        <div class="d-flex justify-content-between">
                            <span>{{ $transaction->transaction_number }}</span>
                            <strong>Rp {{ number_format($transaction->total, 0, ',', '.') }}</strong>
                        </div>
                        <small class="text-muted">
                            Kasir: {{ $transaction->cashier->name }} | {{ $transaction->created_at->diffForHumans() }}
                        </small>
                    </div>
                @empty
                    <p class="text-muted text-center">Belum ada transaksi</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script>
// Daily Transactions Chart
const dailyData = @json($dailyTransactions->pluck('date', 'total')->toArray());
const ctx = document.getElementById('dailyChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($dailyTransactions->pluck('date')),
        datasets: [{
            label: 'Total Transaksi',
            data: @json($dailyTransactions->pluck('total')),
            borderColor: '#17a2b8',
            backgroundColor: 'rgba(23, 162, 184, 0.1)',
            tension: 0.1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { labels: { color: '#fff' } }
        },
        scales: {
            y: { ticks: { color: '#fff' }, grid: { color: 'rgba(255,255,255,0.1)' } },
            x: { ticks: { color: '#fff' }, grid: { color: 'rgba(255,255,255,0.1)' } }
        }
    }
});

// Fake Money Chart
const ctx2 = document.getElementById('fakeMoneyChart').getContext('2d');
new Chart(ctx2, {
    type: 'doughnut',
    data: {
        labels: @json($fakeMoneyStats->pluck('result')),
        datasets: [{
            data: @json($fakeMoneyStats->pluck('count')),
            backgroundColor: ['#28a745', '#dc3545', '#ffc107']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { labels: { color: '#fff' } }
        }
    }
});
</script>
@endsection
