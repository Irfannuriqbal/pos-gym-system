@extends('layouts.app')

@section('title', 'Daftar Member')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <!-- Header with Action Button -->
            <div class="card bg-dark border-secondary mb-3">
                <div class="card-header bg-secondary border-secondary">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="mb-0">
                                <i class="bi bi-people"></i>
                                DAFTAR MEMBER
                            </h5>
                        </div>
                        <div class="col-auto">
                            <a href="{{ route('kasir-membership-create') }}" class="btn btn-success btn-sm">
                                <i class="bi bi-person-plus"></i>
                                Registrasi Member Baru
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-auto">
                            <h6 class="text-muted">Total Member: <strong class="text-success">{{ $members->total() }}</strong></h6>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Members Table -->
            <div class="card bg-dark border-secondary">
                <div class="card-body p-0">
                    @if ($members->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-dark table-striped table-hover mb-0">
                                <thead class="table-secondary">
                                    <tr>
                                        <th style="width: 50px;">#</th>
                                        <th>Nama Member</th>
                                        <th>NIK</th>
                                        <th>Paket</th>
                                        <th>Periode</th>
                                        <th>Status</th>
                                        <th>Kontrak</th>
                                        <th style="width: 120px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($members as $key => $member)
                                        <tr>
                                            <td class="text-muted">
                                                {{ $members->firstItem() + $key }}
                                            </td>
                                            <td>
                                                <strong>{{ $member->name }}</strong><br>
                                                <small class="text-muted">{{ $member->phone }}</small>
                                            </td>
                                            <td class="text-monospace small">
                                                {{ $member->nik }}
                                            </td>
                                            <td>
                                                @if ($member->membership_package === 'basic')
                                                    <span class="badge bg-info">Basic</span>
                                                @elseif ($member->membership_package === 'standard')
                                                    <span class="badge bg-primary">Standard</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">Premium</span>
                                                @endif
                                            </td>
                                            <td>
                                                <small>
                                                    {{ $member->start_date->format('d/m/y') }} -<br>
                                                    {{ $member->end_date->format('d/m/y') }}
                                                </small>
                                            </td>
                                            <td>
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
                                            </td>
                                            <td>
                                                @if ($member->contract)
                                                    <span class="badge bg-secondary">
                                                        {{ substr($member->contract->contract_number, -6) }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <a href="{{ route('kasir-membership-show', $member->id) }}" 
                                                       class="btn btn-outline-info" title="Lihat Detail">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    @if ($member->contract)
                                                        <a href="{{ route('kasir-membership-download-contract', $member->id) }}" 
                                                           class="btn btn-outline-warning" title="Download Kontrak" target="_blank">
                                                            <i class="bi bi-file-pdf"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="card-footer bg-dark border-secondary">
                            <nav aria-label="Page navigation">
                                <ul class="pagination pagination-dark mb-0">
                                    @if ($members->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">
                                                <i class="bi bi-chevron-left"></i>
                                            </span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $members->previousPageUrl() }}">
                                                <i class="bi bi-chevron-left"></i>
                                            </a>
                                        </li>
                                    @endif

                                    @foreach ($members->getUrlRange(1, $members->lastPage()) as $page => $url)
                                        @if ($page == $members->currentPage())
                                            <li class="page-item active">
                                                <span class="page-link">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endforeach

                                    @if ($members->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $members->nextPageUrl() }}">
                                                <i class="bi bi-chevron-right"></i>
                                            </a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">
                                                <i class="bi bi-chevron-right"></i>
                                            </span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    @else
                        <div class="card-body text-center py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem; color: #6c757d;"></i>
                            <p class="text-muted mt-3">Tidak ada data member</p>
                            <a href="{{ route('kasir-membership-create') }}" class="btn btn-success mt-2">
                                <i class="bi bi-person-plus"></i>
                                Registrasi Member Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@section('extra-css')
<style>
    .table-responsive {
        max-height: 600px;
        overflow-y: auto;
    }

    .badge {
        font-size: 11px;
        padding: 4px 8px;
    }

    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
</style>
@endsection

@endsection
