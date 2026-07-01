@extends('layouts.app')

@section('title', 'Membership - POS Gym Management')

@section('content')
<div class="dashboard-container">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-30">
        <div>
            <h1 class="dashboard-title">
                <i class="fas fa-users me-3"></i>Manajemen Membership
            </h1>
            <p class="dashboard-date mt-2">
                <i class="fas fa-calendar-alt"></i> 
                <span id="currentDate"></span>
            </p>
        </div>
        <button class="btn btn-primary" onclick="openAddMemberModal()">
            <i class="fas fa-plus me-2"></i>Member Baru
        </button>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-30">
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-primary">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <div class="stat-label">Total Member</div>
                    <div class="stat-value">248</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 12 member baru
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-success">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <div class="stat-label">Member Aktif</div>
                    <div class="stat-value">195</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 78.6%
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-warning">
                <div class="stat-icon">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div>
                    <div class="stat-label">Akan Expired</div>
                    <div class="stat-value">18</div>
                    <div class="stat-change neutral">
                        <i class="fas fa-arrow-right"></i> Dalam 7 hari
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-info">
                <div class="stat-icon">
                    <i class="fas fa-file-contract"></i>
                </div>
                <div>
                    <div class="stat-label">Kontrak Digital</div>
                    <div class="stat-value">248</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 100%
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Membership List -->
        <div class="col-lg-9">
            <div class="chart-card">
                <div class="chart-header">
                    <h5><i class="fas fa-list me-2"></i>Daftar Member</h5>
                    <div class="chart-filter">
                        <input type="text" class="form-control" placeholder="Cari member..." id="searchMember" style="width: 200px;">
                        <select class="form-control ms-2" id="filterStatus" style="width: 150px;">
                            <option value="">Semua Status</option>
                            <option value="active">Aktif</option>
                            <option value="inactive">Tidak Aktif</option>
                            <option value="pending">Pending</option>
                        </select>
                    </div>
                </div>
                <div class="chart-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nama Member</th>
                                    <th>No. Membership</th>
                                    <th>Tipe</th>
                                    <th>Terdaftar</th>
                                    <th>Expire</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $members = [
                                        ['id' => 1, 'name' => 'Ahmad Rizki', 'number' => 'MBR-001', 'type' => 'Bulanan', 'registered' => '2024-01-15', 'expired' => '2024-06-15', 'status' => 'active'],
                                        ['id' => 2, 'name' => 'Siti Nurhaliza', 'number' => 'MBR-002', 'type' => 'Tahunan', 'registered' => '2023-12-01', 'expired' => '2025-12-01', 'status' => 'active'],
                                        ['id' => 3, 'name' => 'Budi Santoso', 'number' => 'MBR-003', 'type' => 'Bulanan', 'registered' => '2024-04-10', 'expired' => '2024-05-30', 'status' => 'inactive'],
                                        ['id' => 4, 'name' => 'Indra Wijaya', 'number' => 'MBR-004', 'type' => 'Bulanan', 'registered' => '2024-05-05', 'expired' => '2024-06-05', 'status' => 'active'],
                                        ['id' => 5, 'name' => 'Eka Putri', 'number' => 'MBR-005', 'type' => 'Tahunan', 'registered' => '2024-05-20', 'expired' => '2025-05-20', 'status' => 'pending'],
                                    ];
                                @endphp
                                @foreach($members as $member)
                                <tr>
                                    <td>
                                        <div class="member-info">
                                            <div class="member-avatar">
                                                {{ substr($member['name'], 0, 1) }}
                                            </div>
                                            <div>
                                                <strong>{{ $member['name'] }}</strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td><code>{{ $member['number'] }}</code></td>
                                    <td>
                                        <span class="badge bg-light text-dark">{{ $member['type'] }}</span>
                                    </td>
                                    <td><small>{{ date('d/m/Y', strtotime($member['registered'])) }}</small></td>
                                    <td><small>{{ date('d/m/Y', strtotime($member['expired'])) }}</small></td>
                                    <td>
                                        @if($member['status'] === 'active')
                                            <span class="badge bg-success">Aktif</span>
                                        @elseif($member['status'] === 'inactive')
                                            <span class="badge bg-danger">Tidak Aktif</span>
                                        @else
                                            <span class="badge bg-warning">Pending</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button class="btn btn-sm btn-outline-primary" onclick="viewMember({{ $member['id'] }})">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-info" onclick="editMember({{ $member['id'] }})">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" onclick="deleteMember({{ $member['id'] }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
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
            <!-- Quick Stats -->
            <div class="chart-card mb-4">
                <div class="chart-header">
                    <h5><i class="fas fa-chart-pie me-2"></i>Statistik</h5>
                </div>
                <div class="chart-body">
                    <canvas id="memberChart"></canvas>
                </div>
            </div>

            <!-- Expiring Soon -->
            <div class="chart-card">
                <div class="chart-header">
                    <h5><i class="fas fa-exclamation-triangle me-2"></i>Akan Expired</h5>
                </div>
                <div class="chart-body">
                    <div class="expiring-list">
                        <div class="expiring-item">
                            <strong>Budi Santoso</strong>
                            <small>Dalam 3 hari</small>
                        </div>
                        <div class="expiring-item">
                            <strong>Hendra Kusuma</strong>
                            <small>Dalam 5 hari</small>
                        </div>
                        <div class="expiring-item">
                            <strong>Fitria Rahmadani</strong>
                            <small>Dalam 7 hari</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Member Modal -->
<div class="modal fade" id="addMemberModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Member Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addMemberForm">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap*</label>
                                <input type="text" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Email*</label>
                                <input type="email" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">No. Telepon*</label>
                                <input type="tel" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin*</label>
                                <select class="form-control" required>
                                    <option value="">Pilih...</option>
                                    <option value="male">Laki-laki</option>
                                    <option value="female">Perempuan</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tipe Member*</label>
                                <select class="form-control" required>
                                    <option value="">Pilih...</option>
                                    <option value="monthly">Bulanan (Rp 150.000)</option>
                                    <option value="quarterly">3 Bulanan (Rp 400.000)</option>
                                    <option value="yearly">Tahunan (Rp 1.500.000)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanda Tangan Digital*</label>
                                <input type="file" class="form-control" accept="image/*" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea class="form-control" rows="2"></textarea>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" required>
                        <label class="form-check-label">
                            Saya setuju dengan syarat dan ketentuan
                        </label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="saveMember()">Simpan Member</button>
            </div>
        </div>
    </div>
</div>

<style>
    .member-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .member-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary) 0%, #0a58ca 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 600;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.05);
    }

    body.dark-mode .table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.1);
    }

    table {
        font-size: 14px;
    }

    table thead {
        background: #f8f9fa;
    }

    body.dark-mode table thead {
        background: #333;
    }

    code {
        background: #f8f9fa;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 12px;
        color: var(--primary);
    }

    body.dark-mode code {
        background: #333;
    }

    .btn-group {
        display: flex;
        gap: 5px;
    }

    .expiring-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .expiring-item {
        padding: 12px;
        background: #fff3cd;
        border-left: 4px solid var(--warning);
        border-radius: 4px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    body.dark-mode .expiring-item {
        background: rgba(255, 193, 7, 0.1);
        border-left-color: var(--warning);
    }

    .expiring-item strong {
        display: block;
        font-size: 13px;
        margin-bottom: 3px;
    }

    .expiring-item small {
        color: var(--secondary);
        font-size: 12px;
    }

    @media (max-width: 768px) {
        .chart-filter {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100% !important;
        }

        .chart-filter input,
        .chart-filter select {
            width: 100% !important;
            margin: 0 !important;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        updateDateTime();
        renderMemberChart();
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

    function renderMemberChart() {
        const ctx = document.getElementById('memberChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Aktif', 'Tidak Aktif', 'Pending'],
                datasets: [{
                    data: [195, 38, 15],
                    backgroundColor: [
                        'rgba(25, 135, 84, 0.8)',
                        'rgba(220, 53, 69, 0.8)',
                        'rgba(255, 193, 7, 0.8)'
                    ],
                    borderColor: [
                        'rgba(25, 135, 84, 1)',
                        'rgba(220, 53, 69, 1)',
                        'rgba(255, 193, 7, 1)'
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

    function openAddMemberModal() {
        new bootstrap.Modal(document.getElementById('addMemberModal')).show();
    }

    function saveMember() {
        const form = document.getElementById('addMemberForm');
        if (form.checkValidity() === false) {
            event.preventDefault();
            event.stopPropagation();
            form.classList.add('was-validated');
            return;
        }

        showLoading('Menyimpan member...');
        setTimeout(() => {
            hideLoading();
            bootstrap.Modal.getInstance(document.getElementById('addMemberModal')).hide();
            showSuccess('Berhasil', 'Member baru telah ditambahkan');
            document.getElementById('addMemberForm').reset();
        }, 2000);
    }

    function viewMember(id) {
        showInfo('Detail Member', 'Fitur melihat detail member akan segera hadir');
    }

    function editMember(id) {
        openAddMemberModal();
    }

    function deleteMember(id) {
        showConfirm('Hapus Member', 'Apakah Anda yakin ingin menghapus member ini?', function() {
            showLoading('Menghapus member...');
            setTimeout(() => {
                hideLoading();
                showSuccess('Berhasil', 'Member telah dihapus');
            }, 1500);
        });
    }
</script>
@endsection
