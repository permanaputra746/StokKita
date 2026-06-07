<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota - {{ $transaksi->no_nota }}</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; color: #000; font-size: 14px; margin: 0; padding: 20px; background-color: #f9fafb; }
        
        /* Area Tombol */
        .btn-area { text-align: center; margin-bottom: 20px; }
        .btn { padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; font-family: sans-serif; font-weight: bold; text-decoration: none; display: inline-block; margin: 0 5px; }
        .btn-back { background-color: #6b7280; color: white; }
        .btn-print { background-color: #2563eb; color: white; }

        /* Kertas Nota */
        .struk { width: 300px; margin: 0 auto; background-color: white; border: 1px solid #ddd; padding: 15px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .line { border-bottom: 1px dashed #000; margin: 10px 0; }
        .flex { display: flex; justify-content: space-between; }
        .mb-5 { margin-bottom: 5px; }
        .mt-10 { margin-top: 10px; }
        
        /* CSS SAKTI: Sembunyikan tombol saat diprint */
        @media print {
            body { padding: 0; background-color: white; }
            .no-print { display: none !important; }
            .struk { border: none; box-shadow: none; width: 100%; max-width: 80mm; margin: 0; padding: 0;}
        }
    </style>
</head>
<body>

    <div class="btn-area no-print">
        <a href="{{ route('transaksi.show', $transaksi->id) }}" class="btn btn-back">⬅ Kembali ke Detail</a>
        <button onclick="window.print()" class="btn btn-print">🖨️ Cetak Nota Sekarang</button>
    </div>

    <div class="struk">
        <div class="center mb-5">
            <h2 style="margin:0;">AWAN-LAUNDRY EXPRESS</h2>
            <p style="margin:0; font-size:12px;">Jl. Raya Lohbener, Desa.Lohbener, Kec.Lohbener, Kab.Indramayu 123</p>
            <p style="margin:0; font-size:12px;">Telp: 0812-3456-7890</p>
        </div>
        
        <div class="line"></div>
        
        <div class="mb-5">
            <div>No Nota : {{ $transaksi->no_nota }}</div>
            <div>Tanggal : {{ $transaksi->created_at->format('d-m-Y H:i') }}</div>
            <div>Kasir   : {{ $transaksi->user->name }}</div>
        </div>
        
        <div class="line"></div>
        
        <div class="mb-5">
            <div class="bold">Pelanggan:</div>
            <div>{{ $transaksi->pelanggan->nama_pelanggan }} ({{ $transaksi->pelanggan->no_hp }})</div>
            
            @if($transaksi->jenis_pengambilan == 'antar')
            <div class="mt-10 bold">Tujuan Pengiriman:</div>
            <div>{{ $transaksi->alamat_pengiriman }}</div>
            @endif
        </div>

        <div class="line"></div>
        
        <div class="mb-5 flex">
            <span>{{ $transaksi->layanan->nama_layanan }} ({{ $transaksi->berat }} {{ strtoupper($transaksi->layanan->satuan) }})</span>
            <span>Rp {{ number_format($transaksi->layanan->harga * $transaksi->berat, 0, ',', '.') }}</span>
        </div>
        
        @if($transaksi->jenis_pengambilan == 'antar')
        <div class="mb-5 flex">
            <span>Ongkos Kirim</span>
            <span>Rp {{ number_format($transaksi->biaya_ongkir, 0, ',', '.') }}</span>
        </div>
        @endif
        
        <div class="line"></div>
        
        <div class="flex bold mt-10" style="font-size: 16px;">
            <span>TOTAL</span>
            <span>Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
        </div>
        <div class="flex mt-10">
            <span>Status Bayar:</span>
            <span class="bold" style="text-transform: uppercase;">{{ str_replace('_', ' ', $transaksi->status_pembayaran) }}</span>
        </div>

        <div class="line"></div>
        
        <div class="center mt-10" style="font-size:12px;">
            <p>Terima kasih!<br>Cucian bersih, hati pun senang.</p>
        </div>
    </div>

</body>
</html>