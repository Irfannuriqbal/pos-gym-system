@extends('layouts.app')

@section('title', 'Scan Uang Palsu')

@section('content')
<h1 class="mb-4">
    <i class="fas fa-camera"></i> Scan Uang Palsu
</h1>

<div class="row">
    <div class="col-lg-8">
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary">
                <h5 class="mb-0">Pemindai Uang</h5>
            </div>
            <div class="card-body text-center">
                <div id="camera-container" class="mb-3">
                    <video id="video" style="width: 100%; max-width: 500px; border-radius: 0.5rem; border: 2px solid #17a2b8;"></video>
                </div>
                
                <button class="btn btn-primary btn-lg" id="btn-capture">
                    <i class="fas fa-camera"></i> Ambil Foto
                </button>
                
                <button class="btn btn-secondary btn-lg" id="btn-upload">
                    <i class="fas fa-upload"></i> Upload Gambar
                </button>
                
                <input type="file" id="file-input" accept="image/*" style="display: none;">
            </div>
        </div>

        <div id="result-container" style="display: none; margin-top: 2rem;">
            <div class="card bg-dark border-secondary" id="result-card">
                <div class="card-body">
                    <h5 class="mb-3">Hasil Pemindaian</h5>
                    <div id="result-content"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card bg-dark border-secondary">
            <div class="card-header border-secondary">
                <h5 class="mb-0">Informasi</h5>
            </div>
            <div class="card-body">
                <h6>Cara Menggunakan:</h6>
                <ol class="small">
                    <li>Posisikan kamera menghadap uang</li>
                    <li>Pastikan pencahayaan cukup</li>
                    <li>Klik "Ambil Foto" untuk memindai</li>
                    <li>Tunggu hasil analisis</li>
                </ol>

                <hr>

                <h6>Hasil Pemindaian:</h6>
                <ul class="small">
                    <li><span class="badge bg-success">Asli</span> - Uang terlihat genuine</li>
                    <li><span class="badge bg-danger">Palsu</span> - Uang terindikasi palsu</li>
                    <li><span class="badge bg-warning">Tidak Pasti</span> - Perlu verifikasi manual</li>
                </ul>

                <hr>

                <h6>⚠️ Penting:</h6>
                <p class="small text-warning">
                    Jika uang terindikasi palsu, JANGAN lanjutkan transaksi. 
                    Lapor ke admin segera.
                </p>
            </div>
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script>
let videoStream = null;

function initCamera() {
    const video = document.getElementById('video');

    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
        Swal.fire('Warning', 'Browser Anda tidak mendukung akses kamera. Silakan gunakan Upload Gambar.', 'warning');
        return;
    }

    navigator.mediaDevices.getUserMedia({
        video: { facingMode: 'environment' }
    }).then(stream => {
        videoStream = stream;
        video.srcObject = stream;
        video.setAttribute('playsinline', '');
        video.muted = true;
        video.autoplay = true;
        video.play().catch(() => {
            console.warn('Video play prevented.');
        });
    }).catch(err => {
        console.error('Error accessing camera:', err);
        Swal.fire('Error', 'Tidak bisa mengakses kamera. Pastikan izin kamera diberikan.', 'error');
    });
}

function capturePhoto() {
    const video = document.getElementById('video');
    if (!video || !video.videoWidth || !video.videoHeight) {
        Swal.fire('Error', 'Kamera belum siap. Coba lagi setelah kamera aktif.', 'error');
        return;
    }

    const canvas = document.createElement('canvas');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    const ctx = canvas.getContext('2d');
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

    canvas.toBlob(blob => {
        if (!blob) {
            Swal.fire('Error', 'Gagal membuat gambar dari kamera.', 'error');
            return;
        }
        uploadImage(blob, 'camera-scan.png');
    }, 'image/png');
}

function initFileUpload() {
    const fileInput = document.getElementById('file-input');
    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            uploadImage(this.files[0], this.files[0].name);
        }
    });
}

function uploadImage(file, filename) {
    const formData = new FormData();
    formData.append('image', file, filename || 'scan.png');

    const tokenMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = tokenMeta ? tokenMeta.content : null;
    if (!csrfToken) {
        Swal.fire('Error', 'Token CSRF tidak ditemukan.', 'error');
        return;
    }

    Swal.fire({
        title: 'Menganalisis...',
        text: 'Sedang memeriksa uang',
        icon: 'info',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    fetch('{{ route('kasir-fake-money-detect') }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        Swal.close();
        if (data.success) {
            displayResult(data);
        } else {
            Swal.fire('Error', data.error || 'Gagal menganalisis gambar', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'Terjadi kesalahan saat upload atau pemrosesan.', 'error');
    });
}

function displayResult(data) {
    const resultContainer = document.getElementById('result-container');
    const resultContent = document.getElementById('result-content');

    const statusClass = data.is_fake ? 'danger' : 'success';
    const confidenceBarClass = data.is_fake ? 'bg-danger' : 'bg-success';

    resultContent.innerHTML = `
        <div class="alert alert-${statusClass}" role="alert">
            <h5>${data.result}</h5>
            <p class="mb-0">${data.message}</p>
        </div>
        <div class="mb-3">
            <strong>Tingkat Kepercayaan:</strong>
            <div class="progress mt-2">
                <div class="progress-bar ${confidenceBarClass}" role="progressbar" style="width: ${data.confidence}%" aria-valuenow="${data.confidence}" aria-valuemin="0" aria-valuemax="100">
                    ${data.confidence}%
                </div>
            </div>
        </div>
        ${data.details ? `
        <div class="mb-3">
            <strong>Detail Skor:</strong>
            <ul class="list-unstyled small">
                <li>Asli: ${data.details.genuine_score?.toFixed(2) || 'N/A'}</li>
                <li>Palsu: ${data.details.fake_score?.toFixed(2) || 'N/A'}</li>
                <li>Template Asli: ${data.details.genuine_templates_count || 0}</li>
                <li>Template Palsu: ${data.details.fake_templates_count || 0}</li>
            </ul>
        </div>
        ` : ''}
    `;

    resultContainer.style.display = 'block';
    resultContainer.scrollIntoView({ behavior: 'smooth' });
}

function setupScannerPage() {
    document.getElementById('btn-capture').addEventListener('click', capturePhoto);
    document.getElementById('btn-upload').addEventListener('click', () => document.getElementById('file-input').click());
    initFileUpload();
    initCamera();
}

document.addEventListener('DOMContentLoaded', setupScannerPage);
</script>
@endsection
