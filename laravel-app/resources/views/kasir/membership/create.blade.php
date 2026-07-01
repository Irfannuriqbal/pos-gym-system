@extends('layouts.app')

@section('title', 'Registrasi Member Baru')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card bg-dark border-secondary">
                <div class="card-header bg-secondary border-secondary">
                    <h5 class="mb-0">
                        <i class="bi bi-person-plus"></i>
                        REGISTRASI MEMBER BARU
                    </h5>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('kasir-membership-store') }}" method="POST" enctype="multipart/form-data" id="membershipForm">
                        @csrf

                        <!-- Personal Information Section -->
                        <div class="section-header mb-3">
                            <h6 class="text-info">
                                <i class="bi bi-info-circle"></i>
                                DATA PRIBADI
                            </h6>
                            <hr class="border-secondary">
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control bg-dark border-secondary text-light @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="nik" class="form-label">NIK (16 digit) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control bg-dark border-secondary text-light @error('nik') is-invalid @enderror" 
                                       id="nik" name="nik" value="{{ old('nik') }}" placeholder="16 digit NIK" required 
                                       pattern="[0-9]{16}" maxlength="16">
                                @error('nik')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">NIK dari kartu identitas</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control bg-dark border-secondary text-light @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone') }}" placeholder="08xx-xxxx-xxxx" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control bg-dark border-secondary text-light @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" placeholder="email@example.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Membership Package Section -->
                        <div class="section-header mb-3 mt-4">
                            <h6 class="text-info">
                                <i class="bi bi-box-seam"></i>
                                PAKET MEMBERSHIP
                            </h6>
                            <hr class="border-secondary">
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="membership_package" class="form-label">Pilih Paket <span class="text-danger">*</span></label>
                                <select class="form-select bg-dark border-secondary text-light @error('membership_package') is-invalid @enderror" 
                                        id="membership_package" name="membership_package" required>
                                    <option value="">-- Pilih Paket --</option>
                                    @foreach ($packages as $key => $label)
                                        <option value="{{ $key }}" @if(old('membership_package') === $key) selected @endif>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('membership_package')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="duration_months" class="form-label">Durasi (bulan) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control bg-dark border-secondary text-light @error('duration_months') is-invalid @enderror" 
                                       id="duration_months" name="duration_months" value="{{ old('duration_months', 1) }}" 
                                       min="1" max="36" required>
                                @error('duration_months')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Maksimal 36 bulan (3 tahun)</small>
                            </div>
                        </div>

                        <!-- Signature Section -->
                        <div class="section-header mb-3 mt-4">
                            <h6 class="text-info">
                                <i class="bi bi-pen"></i>
                                TANDA TANGAN
                            </h6>
                            <hr class="border-secondary">
                        </div>

                        <div class="mb-3">
                            <label for="signature" class="form-label">Upload Tanda Tangan (JPG/PNG, max 2MB) <span class="text-danger">*</span></label>
                            <div class="card bg-dark border-secondary p-3">
                                <div class="input-group">
                                    <input type="file" class="form-control bg-dark border-secondary text-light @error('signature') is-invalid @enderror" 
                                           id="signature" name="signature" accept="image/jpeg,image/png" required>
                                    <label class="input-group-text bg-secondary border-secondary text-dark">
                                        <i class="bi bi-upload"></i>
                                    </label>
                                </div>
                                @error('signature')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Format: JPG atau PNG, ukuran maksimal 2MB</small>
                            </div>

                            <div id="signaturePreview" class="mt-3" style="display: none;">
                                <label class="form-label">Preview Tanda Tangan:</label>
                                <div class="card bg-dark border-secondary p-3">
                                    <img id="previewImage" src="" alt="Preview" style="max-width: 300px; max-height: 150px;">
                                </div>
                            </div>
                        </div>

                        <!-- Terms & Conditions -->
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <strong>Perhatian:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Pastikan data diri sudah benar sesuai dengan dokumen identitas</li>
                                <li>Tanda tangan digital akan disimpan dalam kontrak</li>
                                <li>Pembayaran harus dilakukan setelah registrasi selesai</li>
                                <li>Silakan baca Waiver Liability yang akan ditampilkan setelah registrasi</li>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="terms" required>
                            <label class="form-check-label" for="terms">
                                Saya setuju dengan syarat dan ketentuan yang berlaku
                            </label>
                        </div>

                        <!-- Buttons -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('kasir-membership-list') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i>
                                Kembali
                            </a>
                            <button type="reset" class="btn btn-outline-warning">
                                <i class="bi bi-arrow-clockwise"></i>
                                Reset
                            </button>
                            <button type="submit" class="btn btn-success" id="submitBtn">
                                <i class="bi bi-check-circle"></i>
                                Daftar Member
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@section('extra-css')
<style>
    .section-header h6 {
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #6c757d !important;
        background-color: #2d3436 !important;
        color: #fff !important;
        box-shadow: 0 0 0 0.2rem rgba(108, 117, 125, 0.25);
    }

    #signaturePreview {
        border-radius: 0.375rem;
    }

    #previewImage {
        border-radius: 0.375rem;
        border: 2px solid #495057;
    }
</style>
@endsection

@section('extra-js')
<script>
// Preview signature image
document.getElementById('signature').addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (event) {
            document.getElementById('previewImage').src = event.target.result;
            document.getElementById('signaturePreview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

// Form validation
document.getElementById('membershipForm').addEventListener('submit', function (e) {
    if (!document.getElementById('terms').checked) {
        e.preventDefault();
        alert('Silakan setujui syarat dan ketentuan terlebih dahulu');
        return false;
    }

    // Disable submit button to prevent double submit
    document.getElementById('submitBtn').disabled = true;
    document.getElementById('submitBtn').innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';
});
</script>
@endsection

@endsection
