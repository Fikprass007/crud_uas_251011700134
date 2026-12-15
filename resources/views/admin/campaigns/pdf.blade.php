<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Campaign AdTracker</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; }
        h2 { color: #ea580c; margin-bottom: 4px; }
        .meta { color: #666; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; vertical-align: top; }
        th { background: #fff7ed; color: #9a3412; text-align: left; }
        .text-right { text-align: right; }
        .badge { color: #ea580c; font-weight: bold; }
    </style>
</head>
<body>
    <h2>ADTRACKER - Laporan Data Campaign</h2>
    <div class="meta">Dicetak pada: {{ now()->format('d M Y H:i') }} | Total: {{ $campaigns->count() }} campaign</div>
    <table>
        <thead>
            <tr>
                <th style="width:30px;">No</th>
                <th>Kode</th>
                <th>Nama Produk</th>
                <th>Platform</th>
                <th>Durasi</th>
                <th class="text-right">Biaya (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($campaigns as $i => $campaign)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td class="badge">{{ $campaign->campaign_code }}</td>
                    <td>{{ $campaign->nama_produk }}</td>
                    <td>{{ $campaign->platform }}</td>
                    <td>{{ $campaign->durasi }}</td>
                    <td class="text-right">{{ number_format($campaign->biaya, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
