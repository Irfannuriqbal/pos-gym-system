@extends('layouts.app')

@section('title', 'Security Audit Log')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        @include('components.sidebar')

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">
                    <i class="fas fa-shield-alt text-primary me-2"></i>
                    Security Audit Log
                </h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="refreshLogs()">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportLogs()">
                            <i class="fas fa-download"></i> Export
                        </button>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="row mb-3">
                <div class="col-md-3">
                    <select class="form-select" id="severityFilter">
                        <option value="">All Severities</option>
                        <option value="info">Info</option>
                        <option value="warning">Warning</option>
                        <option value="error">Error</option>
                        <option value="critical">Critical</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="moduleFilter">
                        <option value="">All Modules</option>
                        <option value="auth">Authentication</option>
                        <option value="rbac">Access Control</option>
                        <option value="http_request">HTTP Requests</option>
                        <option value="general">General</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="date" class="form-control" id="dateFilter" placeholder="Filter by date">
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control" id="searchFilter" placeholder="Search logs...">
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-info-circle"></i> Info
                            </h5>
                            <h3 id="infoCount">0</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-exclamation-triangle"></i> Warnings
                            </h5>
                            <h3 id="warningCount">0</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-times-circle"></i> Errors
                            </h5>
                            <h3 id="errorCount">0</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-dark text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-shield-alt"></i> Attacks Detected
                            </h5>
                            <h3 id="attackCount">0</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Audit Log Table -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-list-ul me-2"></i>
                        Recent Security Events
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="auditLogTable">
                            <thead class="table-dark">
                                <tr>
                                    <th><i class="fas fa-clock"></i> Time</th>
                                    <th><i class="fas fa-user"></i> User</th>
                                    <th><i class="fas fa-bolt"></i> Action</th>
                                    <th><i class="fas fa-file-alt"></i> Description</th>
                                    <th><i class="fas fa-exclamation-circle"></i> Severity</th>
                                    <th><i class="fas fa-cubes"></i> Module</th>
                                    <th><i class="fas fa-globe"></i> IP</th>
                                    <th><i class="fas fa-shield-alt"></i> Attack</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs as $log)
                                <tr class="severity-{{ $log->severity }}">
                                    <td>{{ $log->created_at->format('M d, H:i:s') }}</td>
                                    <td>
                                        @if($log->user)
                                            <span class="badge bg-primary">{{ $log->user->name }}</span>
                                        @else
                                            <span class="badge bg-secondary">System</span>
                                        @endif
                                    </td>
                                    <td>
                                        <code class="text-muted">{{ $log->action }}</code>
                                    </td>
                                    <td>{{ Str::limit($log->description, 50) }}</td>
                                    <td>
                                        @switch($log->severity)
                                            @case('info')
                                                <span class="badge bg-info">
                                                    <i class="fas fa-info-circle"></i> Info
                                                </span>
                                                @break
                                            @case('warning')
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-exclamation-triangle"></i> Warning
                                                </span>
                                                @break
                                            @case('error')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-times-circle"></i> Error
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
                                        <span class="badge bg-light text-dark">{{ ucfirst($log->module) }}</span>
                                    </td>
                                    <td>
                                        <code>{{ $log->ip_address }}</code>
                                    </td>
                                    <td>
                                        @if($log->detected_attack)
                                            <span class="badge bg-danger">
                                                <i class="fas fa-exclamation-triangle"></i> Yes
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                <i class="fas fa-check"></i> No
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x mb-2"></i>
                                        <br>
                                        No security events found.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($logs->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $logs->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </main>
    </div>
</div>

<script>
// Update statistics
document.addEventListener('DOMContentLoaded', function() {
    updateStatistics();
});

function updateStatistics() {
    const rows = document.querySelectorAll('#auditLogTable tbody tr');
    let info = 0, warning = 0, error = 0, attack = 0;

    rows.forEach(row => {
        if (row.classList.contains('severity-info')) info++;
        if (row.classList.contains('severity-warning')) warning++;
        if (row.classList.contains('severity-error')) error++;
        if (row.querySelector('.badge-danger')) attack++;
    });

    document.getElementById('infoCount').textContent = info;
    document.getElementById('warningCount').textContent = warning;
    document.getElementById('errorCount').textContent = error;
    document.getElementById('attackCount').textContent = attack;
}

function refreshLogs() {
    location.reload();
}

function exportLogs() {
    // Simple CSV export
    const table = document.getElementById('auditLogTable');
    let csv = 'Time,User,Action,Description,Severity,Module,IP,Attack Detected\n';

    table.querySelectorAll('tbody tr').forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length > 1) { // Skip empty state row
            const rowData = Array.from(cells).map(cell => {
                return '"' + cell.textContent.trim().replace(/"/g, '""') + '"';
            });
            csv += rowData.join(',') + '\n';
        }
    });

    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'security-audit-log-' + new Date().toISOString().split('T')[0] + '.csv';
    a.click();
    window.URL.revokeObjectURL(url);
}

// Real-time filtering
document.getElementById('severityFilter').addEventListener('change', filterLogs);
document.getElementById('moduleFilter').addEventListener('change', filterLogs);
document.getElementById('dateFilter').addEventListener('change', filterLogs);
document.getElementById('searchFilter').addEventListener('input', filterLogs);

function filterLogs() {
    const severity = document.getElementById('severityFilter').value.toLowerCase();
    const module = document.getElementById('moduleFilter').value.toLowerCase();
    const date = document.getElementById('dateFilter').value;
    const search = document.getElementById('searchFilter').value.toLowerCase();

    const rows = document.querySelectorAll('#auditLogTable tbody tr');

    rows.forEach(row => {
        if (row.cells.length <= 1) return; // Skip empty state row

        const rowSeverity = row.className.match(/severity-(\w+)/)?.[1] || '';
        const rowModule = row.cells[5]?.textContent.toLowerCase() || '';
        const rowDate = row.cells[0]?.textContent || '';
        const rowText = row.textContent.toLowerCase();

        const matchesSeverity = !severity || rowSeverity === severity;
        const matchesModule = !module || rowModule.includes(module);
        const matchesDate = !date || rowDate.includes(date);
        const matchesSearch = !search || rowText.includes(search);

        row.style.display = (matchesSeverity && matchesModule && matchesDate && matchesSearch) ? '' : 'none';
    });
}
</script>

<style>
.severity-info { background-color: rgba(0, 123, 255, 0.1); }
.severity-warning { background-color: rgba(255, 193, 7, 0.1); }
.severity-error { background-color: rgba(220, 53, 69, 0.1); }
.severity-critical { background-color: rgba(52, 58, 64, 0.1); }

.table-responsive {
    max-height: 600px;
    overflow-y: auto;
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.badge {
    font-size: 0.75em;
}
</style>
@endsection