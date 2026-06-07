<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    // 1. Buka gerbang untuk semua kolom ini agar bisa disimpan
    protected $fillable = [
        'no_nota',
        //'tanggal_masuk',
        'pelanggan_id',
        'layanan_id',
        'user_id',
        'berat',
        'biaya_ongkir',
        'total_bayar',
        'status_pembayaran',
        'status_pesanan',
        'jenis_pengambilan',
        'alamat_pengiriman',
    ];

    // 2. Relasi ke tabel Pelanggan (Agar bisa memanggil nama pelanggan)
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    // 3. Relasi ke tabel Layanan
    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }

    // 4. Relasi ke tabel User (Untuk mencatat Kasir yang melayani)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}