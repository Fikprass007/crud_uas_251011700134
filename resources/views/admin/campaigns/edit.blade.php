@extends('admin.template')

@section('title', 'Edit Campaign - AdTracker')
@section('page-title', 'Edit Campaign')
@section('page-subtitle', 'Perbarui data campaign')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.campaigns.update', $campaign) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="campaign_code" class="form-label fw-semibold">Kode Campaign</label>
                    <input type="text" class="form-control @error('campaign_code') is-invalid @enderror" id="campaign_code" name="campaign_code" value="{{ old('campaign_code', $campaign->campaign_code) }}" required>
                    @error('campaign_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="nama_produk" class="form-label fw-semibold">Nama Produk</label>
                    <input type="text" class="form-control @error('nama_produk') is-invalid @enderror" id="nama_produk" name="nama_produk" value="{{ old('nama_produk', $campaign->nama_produk) }}" required>
                    @error('nama_produk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="platform" class="form-label fw-semibold">Platform</label>
                    <input type="text" class="form-control @error('platform') is-invalid @enderror" id="platform" name="platform" list="platform-list" value="{{ old('platform', $campaign->platform) }}" required>
                    <datalist id="platform-list">
                        @foreach($platforms as $p)<option value="{{ $p }}">@endforeach
                    </datalist>
                    @error('platform')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="durasi" class="form-label fw-semibold">Durasi</label>
                    <input type="text" class="form-control @error('durasi') is-invalid @enderror" id="durasi" name="durasi" value="{{ old('durasi', $campaign->durasi) }}" required>
                    @error('durasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="biaya" class="form-label fw-semibold">Biaya Campaign (Rp)</label>
                    <input type="number" min="0" step="1" class="form-control @error('biaya') is-invalid @enderror" id="biaya" name="biaya" value="{{ old('biaya', (int) $campaign->biaya) }}" required>
                    @error('biaya')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="gambar" class="form-label fw-semibold">Gambar Produk</label>
                    @if($campaign->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('images/' . $campaign->gambar) }}" alt="{{ $campaign->nama_produk }}" class="rounded border" style="width:120px;height:90px;object-fit:cover;">
                        </div>
                    @endif
                    <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar" accept="image/*">
                    <div class="form-text">Kosongkan jika tidak ingin mengganti gambar.</div>
                    @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-orange px-4"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
                    <a href="{{ route('admin.campaigns.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
