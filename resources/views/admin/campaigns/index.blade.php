@extends('admin.template')

@section('title', 'Data Campaign - AdTracker')
@section('page-title', 'Data Campaign')
@section('page-subtitle', 'Kelola penawaran campaign iklan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0 fw-semibold">Daftar Campaign</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.campaigns.create') }}" class="btn btn-orange"><i class="bi bi-plus-lg me-1"></i>Tambah Campaign</a>
            <a href="{{ route('admin.campaigns.pdf') }}" class="btn btn-outline-danger" target="_blank"><i class="bi bi-file-earmark-pdf me-1"></i>Cetak PDF</a>
        </div>
    </div>
    <div class="card-body">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle" id="tabel_campaign">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Kode</th>
                        <th>Nama Produk</th>
                        <th>Platform</th>
                        <th>Durasi</th>
                        <th>Biaya</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($campaigns as $campaign)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if($campaign->gambar)
                                    <img src="{{ asset('images/' . $campaign->gambar) }}" alt="{{ $campaign->nama_produk }}" class="rounded" style="width:72px;height:54px;object-fit:cover;">
                                @else
                                    <span class="text-muted small">No Image</span>
                                @endif
                            </td>
                            <td><span class="badge bg-orange-soft text-orange">{{ $campaign->campaign_code }}</span></td>
                            <td class="fw-semibold">{{ $campaign->nama_produk }}</td>
                            <td>{{ $campaign->platform }}</td>
                            <td>{{ $campaign->durasi }}</td>
                            <td>Rp {{ number_format($campaign->biaya, 0, ',', '.') }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.campaigns.edit', $campaign) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.campaigns.destroy', $campaign) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus campaign ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data campaign.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(function() {
    $('#tabel_campaign').DataTable({
        language: { url: 'https://cdn.datatables.net/plug-ins/2.3.2/i18n/id.json' },
        columnDefs: [{ orderable: false, targets: [1, 7] }]
    });
});
</script>
@endsection
