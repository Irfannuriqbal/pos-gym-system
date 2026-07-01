@extends('layouts.app')

@section('title', 'Audit Activity - POS Gym Management')

@section('content')
<div class="dashboard-container">
    <div class="d-flex justify-content-between align-items-center mb-30">
        <div>
            <h1 class="dashboard-title">
                <i class="fas fa-clipboard-list me-3"></i>Audit Activity
            </h1>
            <p class="dashboard-date mt-2">
                <i class="fas fa-calendar-alt"></i>
                <span id="currentDate"></span>
            </p>
        </div>
        <button class="btn btn-primary" onclick="refreshAuditActivity()">
            <i class="fas fa-sync-alt me-2"></i>Refresh
        </button>
    </div>

    <div class="row g-4 mb-30">
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-primary">
                <div class="stat-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <div>
                    <div class="stat-label">Total Activity</div>
                    <div class="stat-value">1,872</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 21% minggu ini
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-success">
                <div class="stat-icon">
                    <i class="fas fa-user-check"></i>
                </div>
                <div>
                    <div class="stat-label">Logins Sukses</div>
                    <div class="stat-value">1,190</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 9% dari kemarin
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-warning">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div>
                    <div class="stat-label">Peringatan</div>
                    <div class="stat-value">82</div>
                    <div class="stat-change neutral">
                        <i class="fas fa-arrow-right"></i> Fokus review
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-danger">
                <div class="stat-icon">
                    <i class="fas fa-skull-crossbones"></i>
                </div>
                <div>
                    <div class="stat-label">Insiden Kritikal</div>
                    <div class="stat-value">14</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 4 dari minggu lalu
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-30">
        <div class="col-xl-8">
            <div class="chart-card">
                <div class="chart-header">
                    <h5><i class="fas fa-filter me-2"></i>Filter Aktivitas</h5>
                    <div class="chart-filter d-flex flex-wrap gap-2">
                        <input type="text" class="form-control form-control-sm" placeholder="Cari keyword..." style="width: 200px;">
                        <select class="form-select form-select-sm" style="width: 160px;">
                            <option>Semua User</option>
                            <option>Admin</option>
                            <option>Kasir</option>
                        </select>
                        <select class="form-select form-select-sm" style="width: 160px;">
                            <option>Semua Severity</option>
                            <option>Info</option>
                            <option>Warning</option>
                            <option>Critical</option>
                        </select>
                    </div>
                </div>
                <div class="chart-body">
                    <div class="activity-feed">
                        @php
                            $activities = [
                                ['time' => '14:50', 'user' => 'admin@gym.com', 'action' => 'Ubah aturan diskon', 'severity' => 'warning', 'detail' => 'Privileged update pada tabel promo.'],
                                ['time' => '14:42', 'user' => 'kasir@gym.com', 'action' => 'Transaksi dibuat', 'severity' => 'info', 'detail' => 'Transaksi #TRX-6A3F selesai.'],
                                ['time' => '14:33', 'user' => 'admin@gym.com', 'action' => 'Percobaan login gagal', 'severity' => 'warning', 'detail' => '5 kali password salah terdeteksi.'],
                                ['time' => '14:25', 'user' => 'security@gym.com', 'action' => 'Sesi dihentikan', 'severity' => 'critical', 'detail' => 'Session hijacking terblokir.'],
                                ['time' => '14:15', 'user' => 'kasir@gym.com', 'action' => 'Lihat laporan keamanan', 'severity' => 'info', 'detail' => 'Dashboard keamanan diakses.'],
                            ];
                        @endphp
                        @foreach($activities as $activity)
                        <div class="activity-row">
                            <div class="activity-time">{{ $activity['time'] }}</div>
                            <div class="activity-body">
                                <div class="activity-title">
                                    <strong>{{ $activity['action'] }}</strong>
                                    <span class="badge bg-{{ $activity['severity'] === 'critical' ? 'danger' : ($activity['severity'] === 'warning' ? 'warning text-dark' : 'info') }}">{{ ucfirst($activity['severity']) }}</span>
                                </div>
                                <div class="activity-meta">
                                    <span>{{ $activity['user'] }}</span>
                                    <small>{{ $activity['detail'] }}</small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="chart-card mb-4">
                <div class="chart-header">
                    <h5><i class="fas fa-chart-line me-2"></i>Tren Aktivitas</h5>
                </div>
                <div class="chart-body">
                    <canvas id="auditTrendChart"></canvas>
                </div>
            </div>
            <div class="chart-card">
                <div class="chart-header">
                    <h5><i class="fas fa-clipboard-check me-2"></i>Ringkasan</h5>
                </div>
                <div class="chart-body">
                    <div class="summary-list">
                        <div class="summary-item">
                            <span>Login Sukses</span>
                            <strong>1,190</strong>
                        </div>
                        <div class="summary-item">
                            <span>Pelanggaran Terkait</span>
                            <strong>39</strong>
                        </div>
                        <div class="summary-item">
                            <span>Inspect Ulang</span>
                            <strong>12</strong>
                        </div>
                        <div class="summary-item">
                            <span>Actions Pending</span>
                            <strong>5</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .activity-feed {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .activity-row {
        display: flex;
        gap: 16px;
        padding: 16px;
        border-radius: 12px;
        background: var(--card-bg);
        border: 1px solid #e9ecef;
    }

    body.dark-mode .activity-row {
        background: #333;
        border-color: #444;
    }

    .activity-time {
        min-width: 80px;
        color: var(--secondary);
        font-size: 13px;
        font-weight: 600;
    }

    .activity-body {
        flex: 1;
    }

    .activity-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
        flex-wrap: wrap;
    }

    .activity-title strong {
        font-size: 14px;
    }

    .activity-meta {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        color: var(--secondary);
        font-size: 13px;
    }

    .activity-meta small {
        color: var(--secondary);
    }

    .summary-list {
        display: grid;
        gap: 12px;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 16px;
        background: var(--card-bg);
        border-radius: 12px;
        border: 1px solid #e9ecef;
    }

    body.dark-mode .summary-item {
        background: #333;
        border-color: #444;
    }

    .summary-item span {
        color: var(--secondary);
        font-size: 13px;
    }

    .summary-item strong {
        font-size: 16px;
    }

    @media (max-width: 992px) {
        .chart-filter {
            width: 100%;
        }

        .chart-filter input,
        .chart-filter select {
            width: 100% !important;
        }
    }
</style>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('auditTrendChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'Activity Count',
                    data: [180, 210, 170, 220, 230, 195, 180],
                    backgroundColor: 'rgba(13, 110, 253, 0.8)',
                    borderRadius: 10,
                    maxBarThickness: 18
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });

    function refreshAuditActivity() {
        showLoading('Memperbarui aktivitas...');
        setTimeout(() => {
            hideLoading();
            showSuccess('Diperbarui', 'Audit activity dashboard telah disinkronkan.');
        }, 1200);
    }
</script>
@endpush
