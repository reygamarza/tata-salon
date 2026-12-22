<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Nota {{ $kunjungan->pembayaran->no_nota }}</title>
    <style>
        body { font-family: monospace; width: 300px; margin: 20px auto; font-size: 12px; color: #111; }
        .center { text-align: center; }
        .line { border-top: 1px dashed #333; margin: 10px 0; }
        .row { display: flex; justify-content: space-between; margin: 4px 0; }
        @media print { .no-print { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <div class="center">
        <strong style="font-size: 16px;">TataSalon</strong><br>
        Sistem Manajemen & POS Salon
    </div>
    <div class="line"></div>
    <div class="row"><span>No. Nota</span><span>{{ $kunjungan->pembayaran->no_nota }}</span></div>
    <div class="row"><span>Tanggal</span><span>{{ $kunjungan->pembayaran->tanggal_bayar->format('d/m/Y H:i') }}</span></div>
    <div class="row"><span>Pelanggan</span><span>{{ $kunjungan->pelanggan->nama_pelanggan }}</span></div>
    <div class="row"><span>Kasir</span><span>{{ $kunjungan->pembayaran->kasir->nama_lengkap ?? '-' }}</span></div>
    <div class="line"></div>
    @foreach($kunjungan->detail as $item)
        <div class="row">
            <span>{{ $item->layanan->nama_layanan }} ({{ $item->kapster->nama_kapster }})</span>
            <span>{{ number_format($item->harga_satuan, 0, ',', '.') }}</span>
        </div>
    @endforeach
    <div class="line"></div>
    <div class="row" style="font-weight: bold;">
        <span>TOTAL</span>
        <span>Rp {{ number_format($kunjungan->pembayaran->total_bayar, 0, ',', '.') }}</span>
    </div>
    <div class="row"><span>Metode</span><span>{{ $kunjungan->pembayaran->metode_bayar }}</span></div>
    <div class="line"></div>
    <div class="center">Terima kasih atas kunjungan Anda!</div>
    <div class="center no-print" style="margin-top: 16px;">
        <button onclick="window.print()">Cetak Nota</button>
    </div>
</body>
</html>
