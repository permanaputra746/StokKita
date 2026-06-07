<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pelanggan; // Panggil Pelanggan
use App\Models\Layanan;   // Panggil Layanan
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index()
    {
        // Mengambil semua transaksi beserta nama pelanggan dan layanannya (Eager Loading)
        // Diurutkan dari yang paling baru (latest)
        $transaksis = Transaksi::with(['pelanggan', 'layanan', 'user'])->latest()->get();
        return view('transaksi.index', compact('transaksis'));
    }

   public function create()
    {
        // Kita tidak perlu lagi memanggil $pelanggans di sini
        $layanans = Layanan::all();
        $no_nota = 'TRX-' . date('Ymd') . '-' . str_pad(Transaksi::count() + 1, 4, '0', STR_PAD_LEFT);

        return view('transaksi.create', compact('layanans', 'no_nota'));
    }

    // ... (biarkan store, edit, dll kosong dulu)
    public function store(Request $request)
    {
        // 1. Validasi data yang masuk (Sekarang memvalidasi inputan pelanggan juga)
        $request->validate([
            'no_nota' => 'required|unique:transaksis',
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'layanan_id' => 'required',
            'berat' => 'required|numeric|min:0.1',
            'jenis_pengambilan' => 'required',
            'status_pembayaran' => 'required',
            'total_bayar' => 'required|numeric',
        ]);

        // 2. KEAJAIBANNYA DI SINI: Cari Pelanggan berdasarkan No HP, kalau tidak ketemu otomatis buat baru!
        $pelanggan = Pelanggan::firstOrCreate(
            ['no_hp' => $request->no_hp], // Cari berdasarkan No HP ini
            [
                'nama_pelanggan' => $request->nama_pelanggan, // Jika tidak ada, isi nama ini
                'alamat' => $request->alamat // dan isi alamat ini
            ]
        );

        // 3. Proses Simpan Transaksi menggunakan ID Pelanggan yang baru saja dicari/dibuat
        Transaksi::create([
            'no_nota' => $request->no_nota,
            'pelanggan_id' => $pelanggan->id, // Menggunakan ID dari keajaiban di atas
            'layanan_id' => $request->layanan_id,
            'user_id' => Auth::id(),
            'berat' => $request->berat,
            'biaya_ongkir' => $request->biaya_ongkir ?? 0,
            'total_bayar' => $request->total_bayar,
            'status_pembayaran' => $request->status_pembayaran,
            'status_pesanan' => 'proses', 
            'jenis_pengambilan' => $request->jenis_pengambilan,
            'alamat_pengiriman' => $request->alamat_pengiriman,
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dibuat!');
    }
    public function show(string $id)
    {
        // Ambil data transaksi beserta relasinya
        $transaksi = Transaksi::with(['pelanggan', 'layanan', 'user'])->findOrFail($id);
        
        return view('transaksi.show', compact('transaksi'));
    }
    public function update(Request $request, string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        
        // Update status pesanan dan pembayaran
        $transaksi->update([
            'status_pesanan' => $request->status_pesanan,
            'status_pembayaran' => $request->status_pembayaran,
        ]);

        return redirect()->route('transaksi.show', $id)->with('success', 'Status Transaksi berhasil diperbarui!');
    }

   public function cetak(string $id)
    {
        $transaksi = Transaksi::with(['pelanggan', 'layanan', 'user'])->findOrFail($id);
        
        // Kembalikan ke tampilan HTML/CSS biasa
        return view('transaksi.cetak', compact('transaksi'));
    }
}   