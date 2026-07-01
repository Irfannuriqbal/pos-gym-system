@extends('layouts.app')

@section('title', 'Fake Money Detection History')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        @include('components.sidebar')

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">
                    <i class="fas fa-money-bill-wave text-danger me-2"></i>
                    Fake Money Detection History
                </h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="refreshHistory()">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="exportHistory()">
                            <i class="fas fa-download"></i> Export
                        </button>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="row mb-3">
                <div class="col-md-3">
                    <select class="form-select" id="statusFilter">
                        <option value="">All Statuses</option>
                        <option value="detected">Detected</option>
                        <option value="cleared">Cleared</option>
                        <option value="pending">Pending</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="date" class="form-control" id="dateFilter" placeholder="Filter by date">
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control" id="searchFilter" placeholder="Search transactions...">
                </div>
                <div class="col-md-3">
                    <button type="button" class="btn btn-primary" onclick="applyFilters()">
                        <i class="fas fa-filter"></i> Apply Filters
                    </button>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-exclamation-triangle"></i> Total Detections
                            </h5>
                            <h3 class="mb-0">{{ $logs->where('status', 'detected')->count() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-check-circle"></i> Cleared
                            </h5>
                            <h3 class="mb-0">{{ $logs->where('status', 'cleared')->count() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-clock"></i> Pending
                            </h5>
                            <h3 class="mb-0">{{ $logs->where('status', 'pending')->count() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-chart-line"></i> This Month
                            </h5>
                            <h3 class="mb-0">{{ $logs->where('created_at', '>=', now()->startOfMonth())->count() }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- History Table -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Detection History</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Transaction ID</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Confidence</th>
                                    <th>Details</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs as $log)
                                <tr>
                                    <td>{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                                    <td>
                                        @if($log->transaction)
                                            <a href="#" class="text-decoration-none" onclick="viewTransaction({{ $log->transaction->id }})">
                                                {{ $log->transaction->transaction_id ?? 'N/A' }}
                                            </a>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>
                                        @if($log->transaction)
                                            Rp {{ number_format($log->transaction->amount ?? 0, 0, ',', '.') }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge
                                            @if($log->status == 'detected') bg-danger
                                            @elseif($log->status == 'cleared') bg-success
                                            @elseif($log->status == 'pending') bg-warning
                                            @else bg-secondary
                                            @endif">
                                            {{ ucfirst($log->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($log->confidence_score)
                                            <div class="progress" style="width: 80px;">
                                                <div class="progress-bar
                                                    @if($log->confidence_score >= 80) bg-danger
                                                    @elseif($log->confidence_score >= 60) bg-warning
                                                    @else bg-success
                                                    @endif"
                                                    style="width: {{ $log->confidence_score }}%">
                                                    {{ $log->confidence_score }}%
                                                </div>
                                            </div>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ Str::limit($log->detection_details ?? 'No details', 50) }}
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="viewDetails({{ $log->id }})">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @if($log->status == 'pending')
                                            <button type="button" class="btn btn-sm btn-outline-success" onclick="clearDetection({{ $log->id }})">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No fake money detection records found.</p>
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

<!-- Details Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detection Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailsContent">
                <!-- Details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<script>
function refreshHistory() {
    window.location.reload();
}

function exportHistory() {
    window.location.href = '{{ route("admin-fake-money-export") }}';
}

function applyFilters() {
    const status = document.getElementById('statusFilter').value;
    const date = document.getElementById('dateFilter').value;
    const search = document.getElementById('searchFilter').value;

    let url = '{{ route("admin-fake-money-history") }}?';

    if (status) url += `status=${status}&`;
    if (date) url += `date=${date}&`;
    if (search) url += `search=${search}&`;

    window.location.href = url.slice(0, -1); // Remove trailing &
}

function viewTransaction(transactionId) {
    // Implement transaction view
    alert('Transaction view not implemented yet. Transaction ID: ' + transactionId);
}

function viewDetails(logId) {
    // Load details via AJAX
    fetch(`{{ url('/admin/fake-money/details') }}/${logId}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('detailsContent').innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <h6>Detection Information</h6>
                        <p><strong>Status:</strong> ${data.status}</p>
                        <p><strong>Confidence:</strong> ${data.confidence_score}%</p>
                        <p><strong>Detected At:</strong> ${data.created_at}</p>
                    </div>
                    <div class="col-md-6">
                        <h6>Transaction Details</h6>
                        <p><strong>Transaction ID:</strong> ${data.transaction?.transaction_id || 'N/A'}</p>
                        <p><strong>Amount:</strong> Rp ${data.transaction?.amount || 'N/A'}</p>
                        <p><strong>Details:</strong> ${data.detection_details || 'No details'}</p>
                    </div>
                </div>
                <div class="mt-3">
                    <h6>Raw Detection Data</h6>
                    <pre class="bg-light p-2 rounded"><code>${JSON.stringify(data.raw_data || {}, null, 2)}</code></pre>
                </div>
            `;
            new bootstrap.Modal(document.getElementById('detailsModal')).show();
        })
        .catch(error => {
            alert('Error loading details: ' + error.message);
        });
}

function clearDetection(logId) {
    if (confirm('Are you sure you want to clear this detection?')) {
        fetch(`{{ url('/admin/fake-money/clear') }}/${logId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            } else {
                alert('Error clearing detection: ' + data.message);
            }
        })
        .catch(error => {
            alert('Error: ' + error.message);
        });
    }
}

// Auto-refresh every 30 seconds
setInterval(refreshHistory, 30000);
</script>

@endsection