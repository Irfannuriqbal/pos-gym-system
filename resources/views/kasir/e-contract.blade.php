@extends('layouts.app')

@section('title', 'E-Contract - POS Gym Management')

@section('content')
<div class="dashboard-container">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-30">
        <div>
            <h1 class="dashboard-title">
                <i class="fas fa-file-contract me-3"></i>Kontrak Digital
            </h1>
            <p class="dashboard-date mt-2">
                <i class="fas fa-calendar-alt"></i> 
                <span id="currentDate"></span>
            </p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Contract List -->
        <div class="col-lg-8">
            <div class="chart-card">
                <div class="chart-header">
                    <h5><i class="fas fa-list me-2"></i>Daftar Kontrak</h5>
                    <div class="chart-filter">
                        <input type="text" class="form-control" placeholder="Cari member..." style="width: 200px;">
                        <select class="form-control ms-2" style="width: 150px;">
                            <option value="">Semua Status</option>
                            <option value="approved">Disetujui</option>
                            <option value="pending">Menunggu</option>
                            <option value="rejected">Ditolak</option>
                        </select>
                    </div>
                </div>
                <div class="chart-body">
                    <div class="contract-list">
                        @php
                            $contracts = [
                                ['id' => 1, 'member' => 'Ahmad Rizki', 'type' => 'Membership Bulanan', 'date' => '2024-05-15', 'status' => 'approved', 'signature' => true],
                                ['id' => 2, 'member' => 'Siti Nurhaliza', 'type' => 'Membership Tahunan', 'date' => '2024-04-20', 'status' => 'approved', 'signature' => true],
                                ['id' => 3, 'member' => 'Budi Santoso', 'type' => 'Membership Bulanan', 'date' => '2024-05-10', 'status' => 'pending', 'signature' => true],
                                ['id' => 4, 'member' => 'Indra Wijaya', 'type' => 'Personal Training', 'date' => '2024-05-18', 'status' => 'approved', 'signature' => true],
                                ['id' => 5, 'member' => 'Eka Putri', 'type' => 'Membership Tahunan', 'date' => '2024-05-20', 'status' => 'pending', 'signature' => false],
                            ];
                        @endphp
                        @foreach($contracts as $contract)
                        <div class="contract-item">
                            <div class="contract-info">
                                <div class="contract-header">
                                    <strong>{{ $contract['member'] }}</strong>
                                    <span class="ms-2">
                                        @if($contract['status'] === 'approved')
                                            <span class="badge bg-success">Disetujui</span>
                                        @elseif($contract['status'] === 'pending')
                                            <span class="badge bg-warning">Menunggu</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </span>
                                </div>
                                <small class="contract-type">{{ $contract['type'] }}</small>
                                <div class="contract-meta">
                                    <span><i class="fas fa-calendar"></i> {{ date('d/m/Y', strtotime($contract['date'])) }}</span>
                                    <span class="ms-3">
                                        @if($contract['signature'])
                                            <i class="fas fa-pen-fancy text-success"></i> Ditandatangani
                                        @else
                                            <i class="fas fa-times text-danger"></i> Belum ditandatangani
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <div class="contract-actions">
                                <button class="btn btn-sm btn-primary" onclick="viewContract({{ $contract['id'] }})">
                                    <i class="fas fa-eye me-1"></i>Lihat
                                </button>
                                <button class="btn btn-sm btn-info" onclick="downloadContract({{ $contract['id'] }})">
                                    <i class="fas fa-download me-1"></i>Download
                                </button>
                                @if($contract['status'] === 'pending')
                                <button class="btn btn-sm btn-success" onclick="approveContract({{ $contract['id'] }})">
                                    <i class="fas fa-check me-1"></i>Setujui
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="rejectContract({{ $contract['id'] }})">
                                    <i class="fas fa-times me-1"></i>Tolak
                                </button>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Contract Statistics -->
        <div class="col-lg-4">
            <!-- Stats -->
            <div class="chart-card mb-4">
                <div class="chart-header">
                    <h5><i class="fas fa-chart-bar me-2"></i>Statistik</h5>
                </div>
                <div class="chart-body">
                    <div class="stats-item">
                        <div class="stats-label">Total Kontrak</div>
                        <div class="stats-value text-primary">248</div>
                    </div>
                    <div class="stats-item">
                        <div class="stats-label">Disetujui</div>
                        <div class="stats-value text-success">235</div>
                    </div>
                    <div class="stats-item">
                        <div class="stats-label">Menunggu</div>
                        <div class="stats-value text-warning">8</div>
                    </div>
                    <div class="stats-item">
                        <div class="stats-label">Ditolak</div>
                        <div class="stats-value text-danger">5</div>
                    </div>
                </div>
            </div>

            <!-- Status Chart -->
            <div class="chart-card">
                <div class="chart-header">
                    <h5><i class="fas fa-pie-chart me-2"></i>Distribusi Status</h5>
                </div>
                <div class="chart-body">
                    <canvas id="contractChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Contract Viewer Modal -->
<div class="modal fade" id="contractViewerModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-file-pdf me-2"></i>
                    <span id="contractTitle">Kontrak Member</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- PDF Viewer -->
                    <div class="col-lg-8">
                        <div class="pdf-viewer">
                            <iframe id="pdfViewer" src="" style="width: 100%; height: 600px; border: 1px solid #ddd; border-radius: 8px;"></iframe>
                        </div>
                    </div>

                    <!-- Contract Info -->
                    <div class="col-lg-4">
                        <div class="contract-details">
                            <div class="detail-section">
                                <h6>Informasi Member</h6>
                                <div class="detail-row">
                                    <span>Nama:</span>
                                    <strong id="detailName">-</strong>
                                </div>
                                <div class="detail-row">
                                    <span>Email:</span>
                                    <strong id="detailEmail">-</strong>
                                </div>
                                <div class="detail-row">
                                    <span>Telepon:</span>
                                    <strong id="detailPhone">-</strong>
                                </div>
                            </div>

                            <hr>

                            <div class="detail-section">
                                <h6>Informasi Kontrak</h6>
                                <div class="detail-row">
                                    <span>Tipe:</span>
                                    <strong id="detailType">-</strong>
                                </div>
                                <div class="detail-row">
                                    <span>Tanggal Mulai:</span>
                                    <strong id="detailStart">-</strong>
                                </div>
                                <div class="detail-row">
                                    <span>Tanggal Berakhir:</span>
                                    <strong id="detailEnd">-</strong>
                                </div>
                                <div class="detail-row">
                                    <span>Status:</span>
                                    <strong id="detailStatus">-</strong>
                                </div>
                            </div>

                            <hr>

                            <div class="detail-section">
                                <h6>Tanda Tangan</h6>
                                <div id="signatureArea" class="signature-area">
                                    <img id="signatureImg" src="" alt="Tanda Tangan" style="max-width: 100%; max-height: 150px; border: 1px solid #ddd; border-radius: 4px;">
                                </div>
                                <small class="text-muted">Tanda tangan digital member</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="printContract()">
                    <i class="fas fa-print me-2"></i>Cetak
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .contract-item {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 15px;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        margin-bottom: 15px;
        transition: all 0.3s ease;
    }

    body.dark-mode .contract-item {
        border-color: #333;
    }

    .contract-item:hover {
        border-color: var(--primary);
        background: #f9f9f9;
    }

    body.dark-mode .contract-item:hover {
        background: #2a2a2a;
    }

    .contract-info {
        flex: 1;
    }

    .contract-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
    }

    .contract-header strong {
        font-size: 15px;
    }

    .contract-type {
        display: block;
        color: var(--secondary);
        margin-bottom: 8px;
    }

    .contract-meta {
        display: flex;
        gap: 15px;
        font-size: 13px;
        color: var(--secondary);
    }

    .contract-meta i {
        margin-right: 4px;
    }

    .contract-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .stats-item {
        padding: 15px;
        background: var(--card-bg);
        border-radius: 8px;
        margin-bottom: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    body.dark-mode .stats-item {
        background: #333;
    }

    .stats-label {
        font-size: 13px;
        color: var(--secondary);
    }

    .stats-value {
        font-size: 20px;
        font-weight: 700;
    }

    .contract-details {
        background: var(--card-bg);
        padding: 15px;
        border-radius: 8px;
    }

    body.dark-mode .contract-details {
        background: #2a2a2a;
    }

    .detail-section h6 {
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--dark);
        margin-bottom: 12px;
    }

    body.dark-mode .detail-section h6 {
        color: #fff;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        font-size: 13px;
    }

    .detail-row span {
        color: var(--secondary);
    }

    .signature-area {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: #f9f9f9;
        border: 2px dashed #e9ecef;
        border-radius: 8px;
        margin-bottom: 12px;
        min-height: 150px;
    }

    body.dark-mode .signature-area {
        background: #333;
        border-color: #555;
    }

    @media (max-width: 768px) {
        .contract-item {
            flex-direction: column;
        }

        .contract-actions {
            margin-top: 12px;
            width: 100%;
        }

        .contract-actions button {
            flex: 1;
            font-size: 12px;
        }

        .modal-lg {
            max-width: 95vw;
        }

        .row > [class*='col-'] {
            margin-bottom: 20px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        updateDateTime();
        renderContractChart();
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

    function renderContractChart() {
        const ctx = document.getElementById('contractChart').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Disetujui', 'Menunggu', 'Ditolak'],
                datasets: [{
                    data: [235, 8, 5],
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

    function viewContract(id) {
        // Mock data
        const contractData = {
            memberName: 'Ahmad Rizki',
            memberEmail: 'ahmad.rizki@email.com',
            memberPhone: '08123456789',
            type: 'Membership Bulanan',
            startDate: '2024-05-15',
            endDate: '2024-06-15',
            status: 'Disetujui',
            pdfUrl: 'https://via.placeholder.com/600x800?text=Kontrak+Member'
        };

        document.getElementById('contractTitle').textContent = 'Kontrak - ' + contractData.memberName;
        document.getElementById('detailName').textContent = contractData.memberName;
        document.getElementById('detailEmail').textContent = contractData.memberEmail;
        document.getElementById('detailPhone').textContent = contractData.memberPhone;
        document.getElementById('detailType').textContent = contractData.type;
        document.getElementById('detailStart').textContent = new Date(contractData.startDate).toLocaleDateString('id-ID');
        document.getElementById('detailEnd').textContent = new Date(contractData.endDate).toLocaleDateString('id-ID');
        document.getElementById('detailStatus').innerHTML = '<span class="badge bg-success">' + contractData.status + '</span>';
        
        // Mock signature image
        document.getElementById('signatureImg').src = 'https://via.placeholder.com/200x100?text=Tanda+Tangan';

        new bootstrap.Modal(document.getElementById('contractViewerModal')).show();
    }

    function downloadContract(id) {
        showLoading('Mengunduh kontrak...');
        setTimeout(() => {
            hideLoading();
            showSuccess('Berhasil', 'Kontrak telah diunduh');
        }, 1500);
    }

    function printContract() {
        window.print();
    }

    function approveContract(id) {
        showConfirm('Setujui Kontrak', 'Apakah Anda yakin ingin menyetujui kontrak ini?', function() {
            showLoading('Menyetujui kontrak...');
            setTimeout(() => {
                hideLoading();
                bootstrap.Modal.getInstance(document.getElementById('contractViewerModal')).hide();
                showSuccess('Berhasil', 'Kontrak telah disetujui');
            }, 1500);
        });
    }

    function rejectContract(id) {
        showConfirm('Tolak Kontrak', 'Apakah Anda yakin ingin menolak kontrak ini?', function() {
            showLoading('Menolak kontrak...');
            setTimeout(() => {
                hideLoading();
                showSuccess('Berhasil', 'Kontrak telah ditolak');
            }, 1500);
        });
    }
</script>
@endsection
