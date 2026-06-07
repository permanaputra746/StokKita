<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan; // Wajib dipanggil
use Illuminate\Http\Request;

class PelangganController extends Controller
{
  public function index(\Illuminate\Http\Request $request)
    {
        $search = $request->input('search');

        // Kita buat pondasi query-nya dulu
        $query = Pelanggan::query();

        // Jika ada ketikan di kolom pencarian, jalankan filter ini
        if ($search) {
            $query->where('nama_pelanggan', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%");
        }

        // withQueryString() ini SANGAT PENTING agar pencarian tidak hilang saat pindah halaman!
        $pelanggans = $query->latest()->paginate(10)->withQueryString();

        return view('pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        Pelanggan::create($request->all());

        return redirect()->route('pelanggan.index')->with('success', 'Data Pelanggan berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update($request->all());

        return redirect()->route('pelanggan.index')->with('success', 'Data Pelanggan berhasil diperbarui!');
    }

   public function destroy(string $id)
    {
        try {
            $pelanggan = Pelanggan::findOrFail($id);
            $pelanggan->delete();
            
            return redirect()->route('pelanggan.index')->with('success', 'Data Pelanggan berhasil dihapus!');
            
        } catch (\Illuminate\Database\QueryException $e) {
            // Jika error karena datanya masih dipakai di tabel transaksi (Foreign Key)
            if ($e->getCode() == "23000") {
                return redirect()->route('pelanggan.index')->with('error', 'GAGAL MENGHAPUS! Pelanggan ini sudah memiliki riwayat transaksi.');
            }
            
            // Jika ada error database lainnya
            return redirect()->route('pelanggan.index')->with('error', 'Terjadi kesalahan sistem saat menghapus data.');
        }
    }
}