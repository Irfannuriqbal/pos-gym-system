@extends('layouts.app')

@section('title', 'Security Monitoring')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        @include('components.sidebar')

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">
                    <i class="fas fa-chart-line text-primary me-2"></i>
                    Security Monitoring Dashboard
                </h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="refreshData()">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportReport()">
                            <i class="fas fa-file-pdf"></i> Export Report
                        </button>
                    </div>
                </div>
            </div>

            <!-- Security Statistics -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-exclamation-triangle"></i> Recent Attacks
                            </h5>
                            <h3>{{ $recentAttacks->count() }}</h3>
                            <small>Last 24 hours</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-shield-alt"></i> Blocked Attempts
                            </h5>
                            <h3>{{ $recentAttacks->where('severity', 'danger')->count() }}</h3>
                            <small>High severity</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-eye"></i> Suspicious Activity
                            </h5>
                            <h3>{{ $recentAttacks->where('severity', 'warning')->count() }}</h3>
                            <small>Medium severity</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-check-circle"></i> System Health
                            </h5>
                            <h3>98%</h3>
                            <small>Operational</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Attack Statistics Chart -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-chart-pie me-2"></i>
                                Attacks by Module
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="attackModuleChart" width="400" height="300"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-chart-bar me-2"></i>
                                Events by Severity
                            </h5>
                        </div>
                        <div class="card-body">
                            <canvas id="severityChart" width="400" height="300"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Attacks Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>
                        Recent Security Events
                    </h5>
                    <span class="badge bg-danger">{{ $recentAttacks->count() }} events</span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th><i class="fas fa-clock"></i> Time</th>
                                    <th><i class="fas fa-user"></i> User</th>
                                    <th><i class="fas fa-bolt"></i> Action</th>
                                    <th><i class="fas fa-file-alt"></i> Description</th>
                                    <th><i class="fas fa-exclamation-circle"></i> Severity</th>
                                    <th><i class="fas fa-cubes"></i> Module</th>
                                    <th><i class="fas fa-globe"></i> IP</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentAttacks as $attack)
                                <tr class="table-danger">
                                    <td>{{ $attack->created_at->format('M d, H:i:s') }}</td>
                                    <td>
                                        @if($attack->user)
                                            <span class="badge bg-primary">{{ $attack->user->name }}</span>
                                        @else
                                            <span class="badge bg-secondary">System</span>
                                        @endif
                                    </td>
                                    <td>
                                        <code class="text-danger">{{ $attack->action }}</code>
                                    </td>
                                    <td>{{ Str::limit($attack->description, 60) }}</td>
                                    <td>
                                        @switch($attack->severity)
                                            @case('warning')
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-exclamation-triangle"></i> Warning
                                                </span>
                                                @break
                                            @case('danger')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-times-circle"></i> Danger
                                                </span>
                                                @break
                                            @case('critical')
                                                <span class="badge bg-dark">
                                                    <i class="fas fa-exclamation-circle"></i> Critical
                                                </span>
                                                @break
                                        @endswitch
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">{{ ucfirst($attack->module) }}</span>
                                    </td>
                                    <td>
                                        <code>{{ $attack->ip_address }}</code>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="fas fa-shield-alt fa-2x mb-2 text-success"></i>
                                        <br>
                                        No security events detected. System is secure.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Security Recommendations -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-lightbulb me-2"></i>
                                Security Recommendations
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Immediate Actions:</h6>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            Regular security audits completed
                                        </li>
                                        <li class="list-group-item">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            Input validation active
                                        </li>
                                        <li class="list-group-item">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            SQL injection protection enabled
                                        </li>
                                        <li class="list-group-item">
                                            <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                                            Consider implementing rate limiting
                                        </li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <h6>Long-term Security:</h6>
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item">
                                            <i class="fas fa-clock text-info me-2"></i>
                                            Implement multi-factor authentication
                                        </li>
                                        <li class="list-group-item">
                                            <i class="fas fa-clock text-info me-2"></i>
                                            Regular penetration testing
                                        </li>
                                        <li class="list-group-item">
                                            <i class="fas fa-clock text-info me-2"></i>
                                            Security awareness training
                                        </li>
                                        <li class="list-group-item">
                                            <i class="fas fa-clock text-info me-2"></i>
                                            Automated security scanning
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Prepare data for charts
const attackStatsData = @json($attackStats);
const severityStatsData = @json($severityStats);

// Attack Module Chart
const attackModuleCtx = document.getElementById('attackModuleChart').getContext('2d');
new Chart(attackModuleCtx, {
    type: 'pie',
    data: {
        labels: attackStatsData.map(item => item.module),
        datasets: [{
            data: attackStatsData.map(item => item.count),
            backgroundColor: [
                '#dc3545',
                '#ffc107',
                '#28a745',
                '#17a2b8',
                '#6c757d'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
            }
        }
    }
});

// Severity Chart
const severityCtx = document.getElementById('severityChart').getContext('2d');
new Chart(severityCtx, {
    type: 'bar',
    data: {
        labels: severityStatsData.map(item => item.severity),
        datasets: [{
            label: 'Events',
            data: severityStatsData.map(item => item.count),
            backgroundColor: [
                '#17a2b8', // info
                '#ffc107', // warning
                '#dc3545', // error
                '#6c757d'  // critical
            ]
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

function refreshData() {
    location.reload();
}

function exportReport() {
    // Simple report export
    const reportData = {
        generated_at: new Date().toISOString(),
        total_attacks: '{{ $recentAttacks->count() }}',
        attack_stats: attackStatsData,
        severity_stats: severityStatsData
    };

    const blob = new Blob([JSON.stringify(reportData, null, 2)], { type: 'application/json' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'security-report-' + new Date().toISOString().split('T')[0] + '.json';
    a.click();
    window.URL.revokeObjectURL(url);
}
</script>

<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.table-danger {
    background-color: rgba(220, 53, 69, 0.1);
}

.badge {
    font-size: 0.75em;
}

.list-group-item {
    border: none;
    padding: 0.5rem 0;
}
</style>
@endsection