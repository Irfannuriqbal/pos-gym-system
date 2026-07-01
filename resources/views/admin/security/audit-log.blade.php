@extends('layouts.app')

@section('title', 'Security Log - POS Gym Management')

@section('content')
<div class="dashboard-container">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-30">
        <div>
            <h1 class="dashboard-title">
                <i class="fas fa-shield-alt me-3"></i>Security Log
            </h1>
            <p class="dashboard-date mt-2">
                <i class="fas fa-calendar-alt"></i> 
                <span id="currentDate"></span>
            </p>
        </div>
        <button class="btn btn-primary" onclick="exportLogs()">
            <i class="fas fa-download me-2"></i>Export
        </button>
    </div>

    <!-- Statistics -->
    <div class="row g-4 mb-30">
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-primary">
                <div class="stat-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <div>
                    <div class="stat-label">Total Event</div>
                    <div class="stat-value">1,248</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 145 hari ini
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-danger">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <div class="stat-label">Critical Alert</div>
                    <div class="stat-value">8</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-down"></i> 2 hari ini
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-warning">
                <div class="stat-icon">
                    <i class="fas fa-bug"></i>
                </div>
                <div>
                    <div class="stat-label">Attack Detected</div>
                    <div class="stat-value">23</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-down"></i> Bulan ini
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-info">
                <div class="stat-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div>
                    <div class="stat-label">System Status</div>
                    <div class="stat-value" style="color: var(--success);">Aman</div>
                    <div class="stat-change positive">
                        <i class="fas fa-check"></i> Normal
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Audit Log Table -->
        <div class="col-lg-9">
            <div class="chart-card">
                <div class="chart-header">
                    <h5><i class="fas fa-list me-2"></i>Audit Log</h5>
                    <div class="chart-filter">
                        <input type="text" class="form-control" placeholder="Cari user atau action..." style="width: 200px;">
                        <select class="form-control ms-2" style="width: 150px;">
                            <option value="">Semua Severity</option>
                            <option value="critical">Critical</option>
                            <option value="warning">Warning</option>
                            <option value="info">Info</option>
                        </select>
                    </div>
                </div>
                <div class="chart-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="font-size: 13px;">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>User</th>
                                    <th>Action</th>
                                    <th>Module</th>
                                    <th>Severity</th>
                                    <th>Status</th>
                                    <th>IP Address</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $logs = [
                                        ['time' => '2024-05-25 14:35:22', 'user' => 'admin@gym.com', 'action' => 'Login', 'module' => 'Auth', 'severity' => 'info', 'status' => 'Success', 'ip' => '192.168.1.105'],
                                        ['time' => '2024-05-25 14:32:15', 'user' => 'kasir@gym.com', 'action' => 'Create Transaction', 'module' => 'POS', 'severity' => 'info', 'status' => 'Success', 'ip' => '192.168.1.108'],
                                        ['time' => '2024-05-25 14:20:10', 'user' => 'admin@gym.com', 'action' => 'SQL Injection Detected', 'module' => 'Security', 'severity' => 'critical', 'status' => 'Blocked', 'ip' => '203.142.205.45'],
                                        ['time' => '2024-05-25 14:15:45', 'user' => 'kasir@gym.com', 'action' => 'Add Member', 'module' => 'Membership', 'severity' => 'info', 'status' => 'Success', 'ip' => '192.168.1.108'],
                                        ['time' => '2024-05-25 14:10:30', 'user' => 'admin@gym.com', 'action' => 'Rate Limit Exceeded', 'module' => 'Security', 'severity' => 'warning', 'status' => 'Rate Limited', 'ip' => '203.142.205.50'],
                                        ['time' => '2024-05-25 14:05:22', 'user' => 'Unknown', 'action' => 'XSS Attempt', 'module' => 'Security', 'severity' => 'critical', 'status' => 'Blocked', 'ip' => '203.142.205.55'],
                                        ['time' => '2024-05-25 13:58:15', 'user' => 'kasir@gym.com', 'action' => 'View Transaction', 'module' => 'POS', 'severity' => 'info', 'status' => 'Success', 'ip' => '192.168.1.108'],
                                        ['time' => '2024-05-25 13:50:10', 'user' => 'admin@gym.com', 'action' => 'Delete User', 'module' => 'Admin', 'severity' => 'warning', 'status' => 'Success', 'ip' => '192.168.1.105'],
                                    ];
                                @endphp
                                @foreach($logs as $log)
                                <tr>
                                    <td><small>{{ $log['time'] }}</small></td>
                                    <td>
                                        <strong style="font-size: 12px;">{{ $log['user'] }}</strong>
                                    </td>
                                    <td>{{ $log['action'] }}</td>
                                    <td><code style="background: #e7f1ff;">{{ $log['module'] }}</code></td>
                                    <td>
                                        @if($log['severity'] === 'critical')
                                            <span class="badge bg-danger">{{ strtoupper($log['severity']) }}</span>
                                        @elseif($log['severity'] === 'warning')
                                            <span class="badge bg-warning">{{ strtoupper($log['severity']) }}</span>
                                        @else
                                            <span class="badge bg-info">{{ strtoupper($log['severity']) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($log['status'] === 'Success')
                                            <span class="badge bg-success">{{ $log['status'] }}</span>
                                        @elseif($log['status'] === 'Blocked' || $log['status'] === 'Rate Limited')
                                            <span class="badge bg-danger">{{ $log['status'] }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $log['status'] }}</span>
                                        @endif
                                    </td>
                                    <td><code style="font-size: 11px;">{{ $log['ip'] }}</code></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewLogDetail()" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <nav aria-label="Page navigation" class="mt-4">
                        <ul class="pagination justify-content-center">
                            <li class="page-item disabled"><a class="page-link" href="#">Sebelumnya</a></li>
                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                            <li class="page-item"><a class="page-link" href="#">Selanjutnya</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-3">
            <!-- Threat Level -->
            <div class="chart-card mb-4">
                <div class="chart-header">
                    <h5><i class="fas fa-tachometer-alt me-2"></i>Threat Level</h5>
                </div>
                <div class="chart-body">
                    <div class="threat-meter">
                        <div class="threat-bar">
                            <div class="threat-progress" style="width: 25%; background: linear-gradient(90deg, #198754 0%, #ffc107 50%, #dc3545 100%); height: 40px; border-radius: 4px;"></div>
                        </div>
                        <p style="text-align: center; margin-top: 12px; font-weight: 600; color: var(--success);">LOW</p>
                        <small style="text-align: center; display: block; color: var(--secondary);">Sistem dalam kondisi aman</small>
                    </div>
                </div>
            </div>

            <!-- Recent Attacks -->
            <div class="chart-card mb-4">
                <div class="chart-header">
                    <h5><i class="fas fa-virus me-2"></i>Serangan Terdeteksi</h5>
                </div>
                <div class="chart-body">
                    <div class="attack-list">
                        <div class="attack-item">
                            <div class="attack-type">
                                <i class="fas fa-syringe"></i>
                                <strong>SQL Injection</strong>
                            </div>
                            <small>203.142.205.45</small>
                            <span class="badge bg-danger">Blocked</span>
                        </div>
                        <div class="attack-item">
                            <div class="attack-type">
                                <i class="fas fa-code"></i>
                                <strong>XSS Attack</strong>
                            </div>
                            <small>203.142.205.55</small>
                            <span class="badge bg-danger">Blocked</span>
                        </div>
                        <div class="attack-item">
                            <div class="attack-type">
                                <i class="fas fa-tachometer-alt"></i>
                                <strong>Rate Limiting</strong>
                            </div>
                            <small>203.142.205.50</small>
                            <span class="badge bg-warning">Limited</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Event Summary -->
            <div class="chart-card">
                <div class="chart-header">
                    <h5><i class="fas fa-chart-pie me-2"></i>Event Summary</h5>
                </div>
                <div class="chart-body">
                    <canvas id="eventChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .threat-meter {
        text-align: center;
    }

    .threat-bar {
        background: #e9ecef;
        border-radius: 4px;
        overflow: hidden;
    }

    body.dark-mode .threat-bar {
        background: #333;
    }

    .attack-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .attack-item {
        padding: 12px;
        background: #ffe5e5;
        border-left: 4px solid var(--danger);
        border-radius: 4px;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    body.dark-mode .attack-item {
        background: rgba(220, 53, 69, 0.1);
        border-left-color: var(--danger);
    }

    .attack-type {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
    }

    .attack-type i {
        color: var(--danger);
        font-size: 16px;
    }

    .attack-type strong {
        color: var(--danger);
    }

    .attack-item small {
        color: var(--secondary);
        font-size: 11px;
    }

    .attack-item .badge {
        width: fit-content;
        font-size: 10px;
    }

    code {
        background: #f0f0f0;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 11px;
        color: #666;
    }

    body.dark-mode code {
        background: #333;
        color: #aaa;
    }

    @media (max-width: 768px) {
        .chart-filter {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100% !important;
        }

        .table-responsive {
            font-size: 12px;
        }

        table th, table td {
            padding: 8px 4px;
        }

        .btn-sm {
            padding: 2px 6px;
            font-size: 11px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        updateDateTime();
        renderEventChart();
    });

    function updateDateTime() {
        const now = new Date();
        const dateFormatter = new Intl.DateTimeFormat('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        document.getElementById('currentDate').textContent = dateFormatter.format(now);
    }

    function renderEventChart() {
        const ctx = document.getElementById('eventChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Success', 'Warning', 'Critical'],
                datasets: [{
                    data: [1150, 75, 23],
                    backgroundColor: [
                        'rgba(25, 135, 84, 0.8)',
                        'rgba(255, 193, 7, 0.8)',
                        'rgba(220, 53, 69, 0.8)'
                    ],
                    borderColor: [
                        'rgba(25, 135, 84, 1)',
                        'rgba(255, 193, 7, 1)',
                        'rgba(220, 53, 69, 1)'
                    ]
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
    }

    function viewLogDetail() {
        showInfo('Detail Log', 'Fitur detail log akan segera hadir');
    }

    function exportLogs() {
        showLoading('Mengunduh log...');
        setTimeout(() => {
            hideLoading();
            showSuccess('Berhasil', 'Log telah diunduh dalam format CSV');
        }, 1500);
    }
</script>
@endsection
