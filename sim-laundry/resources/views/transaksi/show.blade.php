<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail Transaksi: ') }} <span class="text-blue-600">{{ $transaksi->no_nota }}</span>
            </h2>
            <a href="{{ route('transaksi.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow text-sm font-bold">Kembali</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                    <strong class="font-bold">Berhasil!</strong>
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="md:col-span-2 space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-blue-500">
                        <div class="p-6 text-gray-900">
                            <h3 class="font-bold text-lg border-b pb-2 mb-4 text-gray-700">Informasi Pesanan</h3>
                            
                            <table class="w-full text-sm">
                                <tr>
                                    <td class="py-2 text-gray-500 w-1/3">Nama Pelanggan</td>
                                    <td class="py-2 font-bold text-gray-800">: {{ $transaksi->pelanggan->nama_pelanggan }} ({{ $transaksi->pelanggan->no_hp }})</td>
                                </tr>
                                <tr>
                                    <td class="py-2 text-gray-500">Layanan Dipilih</td>
                                    <td class="py-2 font-bold text-gray-800">: {{ $transaksi->layanan->nama_layanan }}</td>
                                </tr>
                                <tr>
                                    <td class="py-2 text-gray-500">Berat / Jumlah</td>
                                    <td class="py-2 font-bold text-gray-800">: {{ $transaksi->berat }} {{ strtoupper($transaksi->layanan->satuan) }}</td>
                                </tr>
                                <tr>
                                    <td class="py-2 text-gray-500">Tgl Masuk</td>
                                    <td class="py-2 font-bold text-gray-800">: {{ $transaksi->created_at->format('d M Y - H:i') }}</td>
                                </tr>
                                <tr>
                                    <td class="py-2 text-gray-500">Kasir Penerima</td>
                                    <td class="py-2 font-bold text-gray-800">: {{ $transaksi->user->name }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-purple-500">
                        <div class="p-6 text-gray-900">
                            <h3 class="font-bold text-lg border-b pb-2 mb-4 text-gray-700">Detail Pengiriman</h3>
                            
                            <table class="w-full text-sm">
                                <tr>
                                    <td class="py-2 text-gray-500 w-1/3">Metode</td>
                                    <td class="py-2 font-bold text-gray-800 uppercase">: 
                                        {{ str_replace('_', ' ', $transaksi->jenis_pengambilan) }}
                                    </td>
                                </tr>
                                @if($transaksi->jenis_pengambilan == 'antar')
                                <tr>
                                    <td class="py-2 text-gray-500 align-top">Alamat Tujuan</td>
                                    <td class="py-2 font-bold text-gray-800">: {{ $transaksi->alamat_pengiriman ?? 'Tidak ada alamat' }}</td>
                                </tr>
                                <tr>
                                    <td class="py-2 text-gray-500">Biaya Ongkir</td>
                                    <td class="py-2 font-bold text-purple-600">: Rp {{ number_format($transaksi->biaya_ongkir, 0, ',', '.') }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-yellow-500">
                        <div class="p-6 text-gray-900">
                            <h3 class="font-bold text-lg border-b pb-2 mb-4 text-gray-700">Update Status</h3>
                            
                            <form action="{{ route('transaksi.update', $transaksi->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Cucian</label>
                                    <select name="status_pesanan" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500 text-sm">
                                        <option value="proses" {{ $transaksi->status_pesanan == 'proses' ? 'selected' : '' }}>PROSES (Sedang Dicuci)</option>
                                        <option value="selesai" {{ $transaksi->status_pesanan == 'selesai' ? 'selected' : '' }}>SELESAI (Siap Diambil/Diantar)</option>
                                        <option value="diambil" {{ $transaksi->status_pesanan == 'diambil' ? 'selected' : '' }}>DIAMBIL (Sudah Diserahkan)</option>
                                        <option value="diantar" {{ (old('status_cucian') ?? $transaksi->status_cucian ?? '') == 'diantar' ? 'selected' : '' }}>Diantar </option>
                                    </select>
                                </div>

                                <div class="mb-6">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Pembayaran</label>
                                    <select name="status_pembayaran" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500 text-sm">
                                        <option value="belum_lunas" {{ $transaksi->status_pembayaran == 'belum_lunas' ? 'selected' : '' }}>BELUM LUNAS</option>
                                        <option value="lunas" {{ $transaksi->status_pembayaran == 'lunas' ? 'selected' : '' }}>LUNAS</option>
                                    </select>
                                </div>

                                <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded shadow transition">
                                    Simpan Perubahan
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="bg-blue-50 overflow-hidden shadow-sm sm:rounded-lg border border-blue-200">
                        <div class="p-6 text-center">
                            <p class="text-sm font-bold text-blue-800 mb-1">TOTAL TAGIHAN</p>
                            <h2 class="text-3xl font-extrabold text-blue-700 mb-4">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</h2>
                            
                            <a href="{{ route('transaksi.cetak', $transaksi->id) }}" target="_blank" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded shadow transition flex items-center justify-center space-x-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                  <path fill-rule="evenodd" d="M5 4v3H4a2 2 0 00-2 2v3a2 2 0 002 2h1v2a2 2 0 002 2h6a2 2 0 002-2v-2h1a2 2 0 002-2V9a2 2 0 00-2-2h-1V4a2 2 0 00-2-2H7a2 2 0 00-2 2zm8 0H7v3h6V4zm0 8H7v4h6v-4z" clip-rule="evenodd" />
                                </svg>
                                <span>Cetak Nota / Struk</span>
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>