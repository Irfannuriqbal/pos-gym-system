@extends('layouts.app')

@section('title', 'Detail Member - ' . $member->name)

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12 mb-3">
            <a href="{{ route('kasir-membership-list') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Daftar
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Member Information -->
        <div class="col-lg-8 mb-3">
            <div class="card bg-dark border-secondary">
                <div class="card-header bg-info border-info">
                    <h5 class="mb-0">
                        <i class="bi bi-person-circle"></i>
                        {{ $member->name }}
                    </h5>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted text-uppercase mb-3">Informasi Pribadi</h6>

                            <p class="mb-2">
                                <strong>Nama Lengkap:</strong><br>
                                {{ $member->name }}
                            </p>

                            <p class="mb-2">
                                <strong>NIK:</strong><br>
                                <span class="text-monospace">{{ $member->nik }}</span>
                            </p>

                            <p class="mb-2">
                                <strong>Nomor Telepon:</strong><br>
                                {{ $member->phone }}
                            </p>

                            <p class="mb-2">
                                <strong>Email:</strong><br>
                                {{ $member->email ?? '-' }}
                            </p>
                        </div>

                        <div class="col-md-6">
                            <h6 class="text-muted text-uppercase mb-3">Informasi Keanggotaan</h6>

                            <p class="mb-2">
                                <strong>Paket:</strong><br>
                                @if ($member->membership_package === 'basic')
                                    <span class="badge bg-info">Basic - Rp 299.000/bulan</span>
                                @elseif ($member->membership_package === 'standard')
                                    <span class="badge bg-primary">Standard - Rp 499.000/bulan</span>
                                @else
                                    <span class="badge bg-warning text-dark">Premium - Rp 799.000/bulan</span>
                                @endif
                            </p>

                            <p class="mb-2">
                                <strong>Durasi:</strong><br>
                                {{ $member->duration_months }} bulan
                            </p>

                            <p class="mb-2">
                                <strong>Periode Aktif:</strong><br>
                                {{ $member->start_date->format('d F Y') }} hingga {{ $member->end_date->format('d F Y') }}
                            </p>

                            <p class="mb-0">
                                <strong>Status:</strong><br>
                                @if ($member->isActive())
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle"></i>
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="bi bi-x-circle"></i>
                                        Tidak Aktif
                                    </span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Signature -->
                    @if ($member->signature_path && file_exists(storage_path('app/' . $member->signature_path)))
                        <hr class="border-secondary">

                        <div class="mt-4">
                            <h6 class="text-muted text-uppercase mb-3">Tanda Tangan</h6>
                            <div class="p-3 bg-secondary rounded">
                                <img src="{{ asset('storage/' . $member->signature_path) }}" 
                                     alt="Signature" style="max-width: 300px; max-height: 150px;">
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Contract Information -->
        <div class="col-lg-4 mb-3">
            @if ($member->contract)
                <div class="card bg-dark border-secondary">
                    <div class="card-header bg-success border-success">
                        <h6 class="mb-0">
                            <i class="bi bi-file-earmark"></i>
                            KONTRAK KEANGGOTAAN
                        </h6>
                    </div>

                    <div class="card-body">
                        <p class="mb-2">
                            <strong>Nomor Kontrak:</strong><br>
                            <span class="text-monospace badge bg-secondary">{{ $member->contract->contract_number }}</span>
                        </p>

                        <p class="mb-2">
                            <strong>Tipe Kontrak:</strong><br>
                            {{ ucfirst($member->contract->contract_type) }}
                        </p>

                        <p class="mb-2">
                            <strong>Status:</strong><br>
                            @switch($member->contract->status)
                                @case('draft')
                                    <span class="badge bg-secondary">Draft</span>
                                    @break
                                @case('signed')
                                    <span class="badge bg-warning text-dark">Ditandatangani</span>
                                    @break
                                @case('active')
                                    <span class="badge bg-success">Aktif</span>
                                    @break
                                @case('expired')
                                    <span class="badge bg-danger">Kadaluarsa</span>
                                    @break
                            @endswitch
                        </p>

                        <p class="mb-3">
                            <strong>Dibuat Pada:</strong><br>
                            {{ $member->contract->created_at->format('d F Y H:i') }}
                        </p>

                        <hr class="border-secondary">

                        <div class="d-grid gap-2">
                            <a href="{{ route('kasir-membership-download-contract', $member->id) }}" 
                               class="btn btn-success" target="_blank">
                                <i class="bi bi-file-pdf"></i>
                                Lihat/Download PDF
                            </a>
                        </div>
                    </div>
                </div>
            @else
                <div class="card bg-dark border-warning">
                    <div class="card-header bg-warning border-warning text-dark">
                        <h6 class="mb-0">
                            <i class="bi bi-exclamation-triangle"></i>
                            BELUM ADA KONTRAK
                        </h6>
                    </div>

                    <div class="card-body">
                        <p class="text-muted mb-3">
                            Member belum memiliki kontrak yang terasosiasi.
                        </p>

                        <div class="d-grid gap-2">
                            <button class="btn btn-warning" disabled>
                                <i class="bi bi-lock"></i>
                                Buat Kontrak Baru
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Action Card -->
            <div class="card bg-dark border-secondary mt-3">
                <div class="card-header bg-secondary border-secondary">
                    <h6 class="mb-0">
                        <i class="bi bi-gear"></i>
                        AKSI
                    </h6>
                </div>

                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('kasir-membership-list') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-list-ul"></i>
                            Kembali ke Daftar
                        </a>
                        <a href="{{ route('kasir-membership-create') }}" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-person-plus"></i>
                            Registrasi Member Baru
                        </a>
                    </div>
                </div>
            </div>

            <!-- Info Alert -->
            <div class="alert alert-info mt-3 mb-0" role="alert">
                <strong>Informasi:</strong>
                <ul class="mb-0 mt-2" style="font-size: 12px;">
                    <li>Kontrak adalah dokumen legal resmi</li>
                    <li>Simpan dengan baik untuk referensi</li>
                    <li>Hubungi admin untuk perubahan data</li>
                </ul>
            </div>
        </div>
    </div>
</div>

@section('extra-css')
<style>
    .text-monospace {
        font-family: 'Courier New', monospace;
        letter-spacing: 1px;
    }
</style>
@endsection

@endsection
