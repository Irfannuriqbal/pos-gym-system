@extends('layouts.app')

@section('title', 'Fake Money Detection - POS Gym Management')

@section('content')
<div class="dashboard-container">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-30">
        <div>
            <h1 class="dashboard-title">
                <i class="fas fa-money-bill-wave me-3"></i>Deteksi Uang Palsu
            </h1>
            <p class="dashboard-date mt-2">
                <i class="fas fa-calendar-alt"></i> 
                <span id="currentDate"></span>
            </p>
        </div>
        <button class="btn btn-primary" onclick="startScan()">
            <i class="fas fa-video me-2"></i>Start Scan
        </button>
    </div>

    <!-- Statistics -->
    <div class="row g-4 mb-30">
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-success">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <div class="stat-label">Uang Asli</div>
                    <div class="stat-value">342</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> 89.6%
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
                    <div class="stat-label">Terindikasi Palsu</div>
                    <div class="stat-value">14</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-down"></i> 3.8%
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-info">
                <div class="stat-icon">
                    <i class="fas fa-camera"></i>
                </div>
                <div>
                    <div class="stat-label">Scan Aktif</div>
                    <div class="stat-value">1</div>
                    <div class="stat-change neutral">
                        <i class="fas fa-circle"></i> Webcam Ready
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stat-card stat-card-warning">
                <div class="stat-icon">
                    <i class="fas fa-percentage"></i>
                </div>
                <div>
                    <div class="stat-label">Akurasi Sistem</div>
                    <div class="stat-value">94.2%</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> Model ORB + Template
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Scanner -->
        <div class="col-lg-8">
            <div class="chart-card">
                <div class="chart-header">
                    <h5><i class="fas fa-video me-2"></i>Webcam Scanner</h5>
                    <div class="scanner-controls">
                        <button class="btn btn-sm btn-success" onclick="startCamera()">
                            <i class="fas fa-play me-1"></i>Start
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="stopCamera()">
                            <i class="fas fa-stop me-1"></i>Stop
                        </button>
                    </div>
                </div>
                <div class="chart-body">
                    <div class="scanner-frame">
                        <div class="video-placeholder" id="videoPlaceholder">
                            <i class="fas fa-camera"></i>
                            <h5>Kamera siap digunakan</h5>
                            <p>Tekan tombol Start untuk memulai deteksi uang</p>
                        </div>
                        <div class="scan-overlay" id="scanOverlay" style="display: none;">
                            <div class="scan-line"></div>
                        </div>
                    </div>
                    <div class="scanner-actions mt-4 text-center">
                        <button class="btn btn-primary btn-lg" onclick="captureMoney()">
                            <i class="fas fa-camera me-2"></i>Scan Uang
                        </button>
                        <button class="btn btn-outline-secondary btn-lg ms-2" onclick="uploadImage()">
                            <i class="fas fa-upload me-2"></i>Upload Gambar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Result Panel -->
        <div class="col-lg-4">
            <div class="chart-card mb-4">
                <div class="chart-header">
                    <h5><i class="fas fa-search me-2"></i>Hasil Deteksi</h5>
                </div>
                <div class="chart-body text-center">
                    <div class="result-badge success" id="resultBadge">Kemungkinan Asli</div>
                    <div class="result-score" id="resultScore">94%</div>
                    <p class="text-muted">Confidence Score</p>
                    <div class="progress mb-3" style="height: 12px;">
                        <div class="progress-bar bg-success" id="resultProgress" style="width: 94%;"></div>
                    </div>
                    <div class="detection-detail">
                        <div class="detail-item">
                            <span>Metode:</span>
                            <strong>ORB + Template Matching</strong>
                        </div>
                        <div class="detail-item">
                            <span>Denominasi:</span>
                            <strong>Rp 100.000</strong>
                        </div>
                        <div class="detail-item">
                            <span>Status:</span>
                            <strong class="text-success">Aman</strong>
                        </div>
                    </div>
                </div>
            </div>

            <div class="chart-card">
                <div class="chart-header">
                    <h5><i class="fas fa-chart-pie me-2"></i>Riwayat Deteksi</h5>
                </div>
                <div class="chart-body">
                    <canvas id="detectionChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Scans -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="chart-card">
                <div class="chart-header">
                    <h5><i class="fas fa-history me-2"></i>Riwayat Scan Terbaru</h5>
                </div>
                <div class="chart-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Denominasi</th>
                                    <th>Hasil</th>
                                    <th>Confidence</th>
                                    <th>Metode</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>14:30</td>
                                    <td>Rp 100.000</td>
                                    <td><span class="badge bg-success">Kemungkinan Asli</span></td>
                                    <td>94%</td>
                                    <td>ORB</td>
                                </tr>
                                <tr>
                                    <td>14:25</td>
                                    <td>Rp 50.000</td>
                                    <td><span class="badge bg-danger">Terindikasi Palsu</span></td>
                                    <td>82%</td>
                                    <td>Template Match</td>
                                </tr>
                                <tr>
                                    <td>14:20</td>
                                    <td>Rp 20.000</td>
                                    <td><span class="badge bg-success">Kemungkinan Asli</span></td>
                                    <td>91%</td>
                                    <td>ORB</td>
                                </tr>
                                <tr>
                                    <td>14:15</td>
                                    <td>Rp 100.000</td>
                                    <td><span class="badge bg-warning">Perlu Verifikasi</span></td>
                                    <td>68%</td>
                                    <td>Hybrid</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .scanner-frame {
        position: relative;
        min-height: 420px;
        background: linear-gradient(135deg, #0d1117 0%, #1b2430 100%);
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .video-placeholder {
        height: 420px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: rgba(255, 255, 255, 0.85);
        text-align: center;
        padding: 24px;
    }

    .video-placeholder i {
        font-size: 64px;
        margin-bottom: 16px;
        color: var(--info);
    }

    .video-placeholder h5 {
        color: #fff;
        font-weight: 600;
    }

    .scan-overlay {
        position: absolute;
        inset: 0;
        overflow: hidden;
        pointer-events: none;
    }

    .scan-line {
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        height: 3px;
        background: linear-gradient(90deg, transparent, rgba(13, 202, 240, 0.9), transparent);
        animation: scanMove 2s linear infinite;
        box-shadow: 0 0 20px rgba(13, 202, 240, 0.8);
    }

    @keyframes scanMove {
        0% { top: 0; }
        100% { top: 100%; }
    }

    .scanner-controls {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .result-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 18px;
        border-radius: 999px;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .result-badge.success {
        background: rgba(25, 135, 84, 0.15);
        color: var(--success);
    }

    .result-badge.danger {
        background: rgba(220, 53, 69, 0.15);
        color: var(--danger);
    }

    .result-score {
        font-size: 48px;
        font-weight: 700;
        line-height: 1;
        color: var(--primary);
    }

    .detection-detail {
        text-align: left;
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 20px;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 12px;
        border-radius: 10px;
        background: var(--card-bg);
    }

    body.dark-mode .detail-item {
        background: #333;
    }

    .detail-item span {
        color: var(--secondary);
        font-size: 13px;
    }

    .detail-item strong {
        font-size: 13px;
        text-align: right;
    }

    @media (max-width: 768px) {
        .scanner-frame,
        .video-placeholder {
            min-height: 300px;
            height: 300px;
        }

        .scanner-controls {
            justify-content: center;
        }

        .result-score {
            font-size: 36px;
        }

        .scanner-actions .btn {
            width: 100%;
            margin: 0 0 10px 0 !important;
        }
    }
</style>

<script>
    let cameraActive = false;

    document.addEventListener('DOMContentLoaded', function() {
        updateDateTime();
        renderDetectionChart();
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

    function renderDetectionChart() {
        const ctx = document.getElementById('detectionChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Asli', 'Palsu'],
                datasets: [{
                    data: [342, 14],
                    backgroundColor: [
                        'rgba(25, 135, 84, 0.8)',
                        'rgba(220, 53, 69, 0.8)'
                    ],
                    borderColor: [
                        'rgba(25, 135, 84, 1)',
                        'rgba(220, 53, 69, 1)'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    function startCamera() {
        cameraActive = true;
        document.getElementById('videoPlaceholder').innerHTML = `
            <i class="fas fa-video"></i>
            <h5>Kamera aktif</h5>
            <p>Scanner sedang berjalan</p>
        `;
        document.getElementById('scanOverlay').style.display = 'block';
        showSuccess('Kamera Aktif', 'Webcam scanner telah dinyalakan');
    }

    function stopCamera() {
        cameraActive = false;
        document.getElementById('videoPlaceholder').innerHTML = `
            <i class="fas fa-camera"></i>
            <h5>Kamera siap digunakan</h5>
            <p>Tekan tombol Start untuk memulai deteksi uang</p>
        `;
        document.getElementById('scanOverlay').style.display = 'none';
        showInfo('Kamera Dihentikan', 'Webcam scanner telah dimatikan');
    }

    function startScan() {
        startCamera();
    }

    function captureMoney() {
        showLoading('Menganalisis uang...');
        setTimeout(() => {
            hideLoading();
            document.getElementById('resultBadge').className = 'result-badge success';
            document.getElementById('resultBadge').textContent = 'Kemungkinan Asli';
            document.getElementById('resultScore').textContent = '94%';
            document.getElementById('resultProgress').style.width = '94%';
            document.getElementById('resultProgress').className = 'progress-bar bg-success';
            showSuccess('Hasil Deteksi', 'Uang terdeteksi kemungkinan asli');
        }, 2000);
    }

    function uploadImage() {
        showInfo('Upload Gambar', 'Fitur upload gambar untuk deteksi akan segera hadir');
    }
</script>
@endsection
