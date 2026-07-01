@extends('layouts.app')

@section('title', 'Dashboard - POS Gym Management')

@section('content')
<div class="container-fluid dashboard-container">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="dashboard-title mb-0">
                        <i class="fas fa-chart-line me-3"></i>Dashboard
                    </h1>
                    <p class="text-muted small mt-2">Selamat datang kembali, {{ auth()->user()->name }}</p>
                </div>
                <div class="dashboard-date">
                    <i class="fas fa-calendar-alt me-2"></i>
                    <span id="currentDate"></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="row mb-4">
        <!-- Revenue Card -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card stat-card-primary">
                <div class="stat-icon">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Total Revenue</p>
                    <h3 class="stat-value">Rp {{ number_format($stats['total_revenue'] ?? 0, 0, ',', '.') }}</h3>
                    <span class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> +12.5% dari bulan lalu
                    </span>
                </div>
            </div>
        </div>

        <!-- Transactions Card -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card stat-card-success">
                <div class="stat-icon">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Transaksi Hari Ini</p>
                    <h3 class="stat-value">{{ $stats['today_transactions'] ?? 0 }}</h3>
                    <span class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> +5 dari kemarin
                    </span>
                </div>
            </div>
        </div>

        <!-- Members Card -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card stat-card-info">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Total Member</p>
                    <h3 class="stat-value">{{ $stats['total_members'] ?? 0 }}</h3>
                    <span class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> +3 member baru
                    </span>
                </div>
            </div>
        </div>

        <!-- Security Alert Card -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card stat-card-warning">
                <div class="stat-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="stat-content">
                    <p class="stat-label">Security Events</p>
                    <h3 class="stat-value">{{ $stats['security_events'] ?? 0 }}</h3>
                    <span class="stat-change neutral">
                        <i class="fas fa-circle"></i> Termonitor
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row mb-4">
        <!-- Revenue Chart -->
        <div class="col-lg-8 mb-3">
            <div class="chart-card">
                <div class="chart-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Penjualan 7 Hari Terakhir
                    </h5>
                    <div class="chart-filter">
                        <select class="form-select form-select-sm" id="revenueFilter">
                            <option value="7days">7 Hari Terakhir</option>
                            <option value="30days">30 Hari Terakhir</option>
                            <option value="year">Tahun Ini</option>
                        </select>
                    </div>
                </div>
                <div class="chart-body">
                    <canvas id="revenueChart" height="80"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="col-lg-4 mb-3">
            <div class="chart-card">
                <div class="chart-header">
                    <h5 class="mb-0">
                        <i class="fas fa-box me-2"></i>Produk Terlaris
                    </h5>
                </div>
                <div class="chart-body">
                    <div class="product-list">
                        @foreach($stats['top_products'] ?? [] as $product)
                        <div class="product-item">
                            <div class="product-info">
                                <p class="product-name">{{ $product->name }}</p>
                                <small class="text-muted">{{ $product->count }} terjual</small>
                            </div>
                            <div class="product-badge">
                                <span class="badge bg-primary">{{ $product->count }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row Charts -->
    <div class="row mb-4">
        <!-- Membership Distribution -->
        <div class="col-lg-4 mb-3">
            <div class="chart-card">
                <div class="chart-header">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie me-2"></i>Status Member
                    </h5>
                </div>
                <div class="chart-body">
                    <canvas id="membershipChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Fake Money Detection -->
        <div class="col-lg-4 mb-3">
            <div class="chart-card">
                <div class="chart-header">
                    <h5 class="mb-0">
                        <i class="fas fa-money-check me-2"></i>Deteksi Uang Palsu
                    </h5>
                </div>
                <div class="chart-body">
                    <canvas id="fakeMoneyChart" height="200"></canvas>
                </div>
                <div class="mt-3">
                    <div class="d-flex justify-content-between mb-2">
                        <small>Uang Asli</small>
                        <small class="text-success">{{ $stats['genuine_money'] ?? 0 }}</small>
                    </div>
                    <div class="d-flex justify-content-between">
                        <small>Uang Palsu</small>
                        <small class="text-danger">{{ $stats['fake_money'] ?? 0 }}</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Security Overview -->
        <div class="col-lg-4 mb-3">
            <div class="chart-card">
                <div class="chart-header">
                    <h5 class="mb-0">
                        <i class="fas fa-lock me-2"></i>Keamanan Sistem
                    </h5>
                </div>
                <div class="chart-body">
                    <div class="security-stats">
                        <div class="security-item">
                            <div class="security-icon success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="security-info">
                                <p class="mb-0">Sistem Normal</p>
                                <small class="text-muted">0 Alert</small>
                            </div>
                        </div>
                        <div class="security-item">
                            <div class="security-icon warning">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="security-info">
                                <p class="mb-0">CSRF Protection</p>
                                <small class="text-muted">Aktif</small>
                            </div>
                        </div>
                        <div class="security-item">
                            <div class="security-icon info">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div class="security-info">
                                <p class="mb-0">Session Security</p>
                                <small class="text-muted">Terenkripsi</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <div class="col-lg-8 mb-3">
            <div class="chart-card">
                <div class="chart-header">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>Aktivitas Terbaru
                    </h5>
                    <a href="/admin/security/audit-log" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="chart-body">
                    <div class="activity-timeline">
                        @foreach($stats['recent_activities'] ?? [] as $activity)
                        <div class="activity-item">
                            <div class="activity-icon {{ $activity->severity }}">
                                <i class="fas fa-{{ $activity->icon ?? 'circle' }}"></i>
                            </div>
                            <div class="activity-content">
                                <p class="activity-action mb-0">{{ $activity->action }}</p>
                                <small class="text-muted">{{ $activity->description }}</small>
                                <small class="text-muted d-block">{{ $activity->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-4 mb-3">
            <div class="chart-card">
                <div class="chart-header">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>Aksi Cepat
                    </h5>
                </div>
                <div class="chart-body">
                    <div class="quick-actions">
                        <a href="/kasir/pos" class="quick-action-btn">
                            <div class="quick-action-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <div class="quick-action-text">
                                <p class="mb-0">Buat Transaksi</p>
                                <small>Proses penjualan baru</small>
                            </div>
                        </a>

                        <a href="/kasir/membership/register" class="quick-action-btn">
                            <div class="quick-action-icon">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <div class="quick-action-text">
                                <p class="mb-0">Daftar Member</p>
                                <small>Tambah member baru</small>
                            </div>
                        </a>

                        <a href="/kasir/fake-money/scanner" class="quick-action-btn">
                            <div class="quick-action-icon">
                                <i class="fas fa-money-check"></i>
                            </div>
                            <div class="quick-action-text">
                                <p class="mb-0">Deteksi Uang</p>
                                <small>Scan uang masuk</small>
                            </div>
                        </a>

                        <a href="/admin/security/audit-log" class="quick-action-btn">
                            <div class="quick-action-icon">
                                <i class="fas fa-lock"></i>
                            </div>
                            <div class="quick-action-text">
                                <p class="mb-0">Security Log</p>
                                <small>Lihat aktivitas keamanan</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Update current date
    document.getElementById('currentDate').textContent = new Date().toLocaleDateString('id-ID', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });

    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const revenueChart = new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
            datasets: [{
                label: 'Penjualan',
                data: [12000, 19000, 15000, 25000, 22000, 30000, 28000],
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                tension: 0.4,
                fill: true,
                borderWidth: 2,
                pointRadius: 5,
                pointBackgroundColor: '#0d6efd',
                pointBorderColor: '#fff',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp' + (value/1000).toFixed(0) + 'K';
                        }
                    }
                }
            }
        }
    });

    // Membership Chart
    const membershipCtx = document.getElementById('membershipChart').getContext('2d');
    const membershipChart = new Chart(membershipCtx, {
        type: 'doughnut',
        data: {
            labels: ['Aktif', 'Inaktif', 'Pending'],
            datasets: [{
                data: [65, 20, 15],
                backgroundColor: ['#198754', '#fd7e14', '#6c757d'],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Fake Money Chart
    const fakeMoneyCtx = document.getElementById('fakeMoneyChart').getContext('2d');
    const fakeMoneyChart = new Chart(fakeMoneyCtx, {
        type: 'radar',
        data: {
            labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'],
            datasets: [{
                label: 'Uang Asli',
                data: [85, 88, 90, 87, 92],
                borderColor: '#198754',
                backgroundColor: 'rgba(25, 135, 84, 0.1)'
            }, {
                label: 'Uang Palsu',
                data: [5, 8, 7, 10, 6],
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220, 53, 69, 0.1)'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endpush
