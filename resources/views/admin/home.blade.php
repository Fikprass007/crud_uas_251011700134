@extends('admin.template')

@section('title', 'Dashboard Admin - AdTracker')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan campaign iklan AdTracker')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase fw-semibold">Total Campaign</p>
                        <h2 class="fw-bold mb-0">{{ $campaignCount }}</h2>
                    </div>
                    <div class="icon-badge bg-orange-soft text-orange"><i class="bi bi-megaphone-fill"></i></div>
                </div>
                <a href="{{ route('admin.campaigns.index') }}" class="btn btn-sm btn-outline-orange mt-3">Kelola Campaign</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase fw-semibold">Total Users</p>
                        <h2 class="fw-bold mb-0">{{ $userCount }}</h2>
                    </div>
                    <div class="icon-badge bg-orange-soft text-orange"><i class="bi bi-people-fill"></i></div>
                </div>
                <a href="{{ route('admin.users') }}" class="btn btn-sm btn-outline-orange mt-3">Kelola Users</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small text-uppercase fw-semibold">Total Nilai Campaign</p>
                        <h2 class="fw-bold mb-0 fs-4">Rp {{ number_format($totalBudget, 0, ',', '.') }}</h2>
                    </div>
                    <div class="icon-badge bg-orange-soft text-orange"><i class="bi bi-cash-stack"></i></div>
                </div>
                <span class="text-muted small mt-3 d-inline-block">Akumulasi biaya semua campaign</span>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-semibold">Campaign Terbaru</h5>
        <a href="{{ route('admin.campaigns.create') }}" class="btn btn-orange btn-sm"><i class="bi bi-plus-lg me-1"></i>Tambah Campaign</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Produk</th>
                        <th>Platform</th>
                        <th>Durasi</th>
                        <th>Biaya</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestCampaigns as $campaign)
                        <tr>
                            <td><span class="badge bg-orange-soft text-orange">{{ $campaign->campaign_code }}</span></td>
                            <td class="fw-semibold">{{ $campaign->nama_produk }}</td>
                            <td>{{ $campaign->platform }}</td>
                            <td>{{ $campaign->durasi }}</td>
                            <td>Rp {{ number_format($campaign->biaya, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada campaign.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
