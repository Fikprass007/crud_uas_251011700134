@extends('admin.template')

@section('title', 'Tambah Campaign - AdTracker')
@section('page-title', 'Tambah Campaign')
@section('page-subtitle', 'Buat penawaran campaign baru')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.campaigns.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="campaign_code" class="form-label fw-semibold">Kode Campaign</label>
                    <input type="text" class="form-control @error('campaign_code') is-invalid @enderror" id="campaign_code" name="campaign_code" value="{{ old('campaign_code') }}" placeholder="cth: CAMP-013" required>
                    @error('campaign_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="nama_produk" class="form-label fw-semibold">Nama Produk</label>
                    <input type="text" class="form-control @error('nama_produk') is-invalid @enderror" id="nama_produk" name="nama_produk" value="{{ old('nama_produk') }}" placeholder="Nama produk yang diiklankan" required>
                    @error('nama_produk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="platform" class="form-label fw-semibold">Platform</label>
                    <input type="text" class="form-control @error('platform') is-invalid @enderror" id="platform" name="platform" list="platform-list" value="{{ old('platform') }}" placeholder="cth: Instagram Ads" required>
                    <datalist id="platform-list">
                        @foreach($platforms as $p)<option value="{{ $p }}">@endforeach
                        <option value="Instagram Ads">
                        <option value="TikTok Ads">
                        <option value="YouTube Ads">
                        <option value="Facebook Ads">
                    </datalist>
                    @error('platform')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="durasi" class="form-label fw-semibold">Durasi</label>
                    <input type="text" class="form-control @error('durasi') is-invalid @enderror" id="durasi" name="durasi" value="{{ old('durasi') }}" placeholder="cth: 30 Hari" required>
                    @error('durasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="biaya" class="form-label fw-semibold">Biaya Campaign (Rp)</label>
                    <input type="number" min="0" step="1" class="form-control @error('biaya') is-invalid @enderror" id="biaya" name="biaya" value="{{ old('biaya') }}" placeholder="cth: 15000000" required>
                    @error('biaya')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label for="gambar" class="form-label fw-semibold">Gambar Produk</label>
                    <input type="file" class="form-control @error('gambar') is-invalid @enderror" id="gambar" name="gambar" accept="image/*" required>
                    <div class="form-text">Format: JPG/PNG/WEBP, maks 2MB.</div>
                    @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-orange px-4"><i class="bi bi-save me-1"></i>Simpan</button>
                    <a href="{{ route('admin.campaigns.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
