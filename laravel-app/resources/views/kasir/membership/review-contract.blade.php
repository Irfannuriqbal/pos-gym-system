@extends('layouts.app')

@section('title', 'Review Kontrak - ' . $member->name)

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="card bg-dark border-secondary mb-3">
                <div class="card-header bg-secondary border-secondary">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="mb-0">
                                <i class="bi bi-file-earmark-pdf"></i>
                                REVIEW KONTRAK KEANGGOTAAN
                            </h5>
                        </div>
                        <div class="col-auto">
                            <span class="badge bg-success">Siap Ditandatangani</span>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong>Nama Member:</strong> {{ $member->name }}
                            </p>
                            <p class="mb-2">
                                <strong>NIK:</strong> {{ $member->nik }}
                            </p>
                            <p class="mb-2">
                                <strong>Nomor Kontrak:</strong> {{ $contract->contract_number }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong>Paket:</strong> 
                                @if ($member->membership_package === 'basic')
                                    Basic - Rp 299.000/bulan
                                @elseif ($member->membership_package === 'standard')
                                    Standard - Rp 499.000/bulan
                                @else
                                    Premium - Rp 799.000/bulan
                                @endif
                            </p>
                            <p class="mb-2">
                                <strong>Durasi:</strong> {{ $member->duration_months }} bulan
                            </p>
                            <p class="mb-2">
                                <strong>Periode:</strong> {{ $member->start_date->format('d/m/Y') }} - {{ $member->end_date->format('d/m/Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PDF Preview and Controls -->
            <div class="row">
                <!-- PDF Preview (Left) -->
                <div class="col-lg-8 mb-3">
                    <div class="card bg-dark border-secondary">
                        <div class="card-header bg-secondary border-secondary d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">
                                <i class="bi bi-eye"></i>
                                PREVIEW KONTRAK
                            </h6>
                            <div>
                                <a href="{{ route('kasir-membership-download-contract', $member->id) }}" 
                                   target="_blank" class="btn btn-sm btn-info me-2">
                                    <i class="bi bi-download"></i>
                                    Download PDF
                                </a>
                                <button type="button" class="btn btn-sm btn-secondary" onclick="window.print()">
                                    <i class="bi bi-printer"></i>
                                    Print
                                </button>
                            </div>
                        </div>

                        <div class="card-body p-0">
                            <div id="pdfViewer" style="height: 800px; background: white; overflow: auto;">
                                <iframe id="pdfFrame"
                                        src="{{ route('kasir-membership-download-contract', $member->id) }}"
                                        width="100%"
                                        height="100%"
                                        frameborder="0"
                                        style="border: none;"></iframe>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Member Information & Actions (Right Sidebar) -->
                <div class="col-lg-4 mb-3">
                    <!-- Member Information Card -->
                    <div class="card bg-dark border-secondary mb-3">
                        <div class="card-header bg-info border-info">
                            <h6 class="mb-0">
                                <i class="bi bi-person"></i>
                                INFORMASI MEMBER
                            </h6>
                        </div>

                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label small">Nama Lengkap</label>
                                <div class="p-2 bg-dark border border-secondary rounded">
                                    {{ $member->name }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small">NIK</label>
                                <div class="p-2 bg-dark border border-secondary rounded">
                                    {{ $member->nik }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small">Nomor Telepon</label>
                                <div class="p-2 bg-dark border border-secondary rounded">
                                    {{ $member->phone }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small">Email</label>
                                <div class="p-2 bg-dark border border-secondary rounded">
                                    {{ $member->email ?? '-' }}
                                </div>
                            </div>

                            @if ($member->signature_path && file_exists(storage_path('app/' . $member->signature_path)))
                                <div class="mb-3">
                                    <label class="form-label small">Preview Tanda Tangan</label>
                                    <div class="p-2 bg-dark border border-secondary rounded" style="text-align: center;">
                                        <img src="{{ asset('storage/' . $member->signature_path) }}" 
                                             alt="Signature" style="max-width: 100%; max-height: 80px;">
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Status Card -->
                    <div class="card bg-dark border-secondary mb-3">
                        <div class="card-header bg-warning border-warning text-dark">
                            <h6 class="mb-0">
                                <i class="bi bi-info-circle"></i>
                                STATUS KONTRAK
                            </h6>
                        </div>

                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label small">Status Saat Ini</label>
                                <div class="p-2 bg-dark border border-warning rounded">
                                    <span class="badge bg-warning text-dark">{{ ucfirst($contract->status) }}</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small">Tipe Kontrak</label>
                                <div class="p-2 bg-dark border border-secondary rounded">
                                    {{ ucfirst($contract->contract_type) }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small">Nomor Kontrak</label>
                                <div class="p-2 bg-dark border border-secondary rounded text-monospace">
                                    {{ $contract->contract_number }}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small">Dibuat Pada</label>
                                <div class="p-2 bg-dark border border-secondary rounded">
                                    {{ $contract->created_at->format('d F Y H:i') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="card bg-dark border-secondary">
                        <div class="card-header bg-success border-success">
                            <h6 class="mb-0">
                                <i class="bi bi-check-circle"></i>
                                LANJUTKAN
                            </h6>
                        </div>

                        <div class="card-body">
                            <form action="{{ route('kasir-membership-finalize', $member->id) }}" method="POST" id="finalizeForm">
                                @csrf

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="agree1" required>
                                    <label class="form-check-label small" for="agree1">
                                        Saya telah membaca dan memahami semua syarat & ketentuan
                                    </label>
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="agree2" required>
                                    <label class="form-check-label small" for="agree2">
                                        Saya mengakui waiver liability dan melepaskan tanggung jawab gym
                                    </label>
                                </div>

                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" id="agree3" required>
                                    <label class="form-check-label small" for="agree3">
                                        Data dan tanda tangan yang ada akurat dan sah
                                    </label>
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success" id="finalizeBtn">
                                        <i class="bi bi-check-lg"></i>
                                        Finalisasi & Simpan Kontrak
                                    </button>
                                </div>
                            </form>

                            <hr class="border-secondary">

                            <div class="d-grid gap-2">
                                <a href="{{ route('kasir-membership-create') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left"></i>
                                    Kembali ke Registrasi
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Information Alert -->
                    <div class="alert alert-info mt-3 mb-0" role="alert">
                        <strong>Informasi:</strong>
                        <ul class="mb-0 mt-2" style="font-size: 12px;">
                            <li>Kontrak akan disimpan ke dalam sistem</li>
                            <li>Member akan menerima copy digital</li>
                            <li>Pembayaran dapat dilakukan di kasir</li>
                            <li>Keanggotaan aktif setelah pembayaran dikonfirmasi</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('extra-css')
<style>
    @media print {
        body, .container-fluid {
            background: white;
        }

        .card, .card-header, .card-body {
            border: none;
            background: white;
            color: black;
        }

        .row:nth-child(2) .col-lg-4 {
            display: none;
        }

        .row:nth-child(2) .col-lg-8 {
            width: 100%;
        }

        #pdfViewer {
            height: auto !important;
        }
    }

    .form-check-label {
        margin-left: 5px;
        line-height: 1.4;
    }

    .btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
</style>
@endsection

@section('extra-js')
<script>
// Form validation
document.getElementById('finalizeForm').addEventListener('submit', function (e) {
    if (!document.getElementById('agree1').checked ||
        !document.getElementById('agree2').checked ||
        !document.getElementById('agree3').checked) {
        e.preventDefault();
        alert('Silakan setujui semua pernyataan terlebih dahulu');
        return false;
    }

    // Disable button to prevent double submit
    document.getElementById('finalizeBtn').disabled = true;
    document.getElementById('finalizeBtn').innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';
});
</script>
@endsection

@endsection
