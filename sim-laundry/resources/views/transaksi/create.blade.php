<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Input Transaksi Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-blue-600">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('transaksi.store') }}" method="POST">
                        @csrf 

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                            <div class="bg-gray-50 p-4 rounded-lg border">
                                <h4 class="font-bold text-gray-700 mb-4 border-b pb-2">Data Cucian</h4>
                                
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">No Nota</label>
                                    <input type="text" name="no_nota" value="{{ $no_nota }}" class="w-full bg-gray-200 border-gray-300 rounded-md" readonly>
                                </div>

                                <h4 class="font-bold text-gray-700 mb-4 border-b pb-2 mt-6">Data Pelanggan</h4>
                                
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">No. HP / WhatsApp</label>
                                    <input type="text" name="no_hp" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500" placeholder="Contoh: 081234..." required>
                                    <p class="text-xs text-gray-500 mt-1">*Jika No. HP sudah pernah laundry, sistem akan otomatis mengenalinya.</p>
                                </div>

                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                    <input type="text" name="nama_pelanggan" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500" required>
                                </div>

                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                                    <textarea name="alamat" rows="2" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500" required></textarea>
                                </div>

                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Layanan</label>
                                    <select name="layanan_id" id="layanan_id" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500" required onchange="hitungTotal()">
                                        <option value="" data-harga="0">-- Pilih Layanan --</option>
                                        @foreach($layanans as $l)
                                            <option value="{{ $l->id }}" data-harga="{{ $l->harga }}">{{ $l->nama_layanan }} - Rp {{ number_format($l->harga,0,',','.') }}/{{ $l->satuan }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Berat / Jumlah (Kg/Pcs)</label>
                                    <input type="number" name="berat" id="berat" step="0.1" min="0.1" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500" oninput="hitungTotal()" required>
                                </div>
                            </div>

                            <div class="bg-gray-50 p-4 rounded-lg border">
                                <h4 class="font-bold text-gray-700 mb-4 border-b pb-2">Pengiriman & Pembayaran</h4>

                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Metode Pengambilan</label>
                                    <select name="jenis_pengambilan" id="jenis_pengambilan" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500" required onchange="togglePengiriman()">
                                        <option value="ambil_sendiri">Pelanggan Ambil Sendiri</option>
                                        <option value="antar">Diantar oleh Kurir</option>
                                    </select>
                                </div>

                                <div id="form_pengiriman" class="hidden bg-yellow-50 p-3 rounded border border-yellow-200 mb-4">
                                    <div class="mb-3">
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Pengiriman</label>
                                        <textarea name="alamat_pengiriman" id="alamat_pengiriman" rows="2" class="w-full border-gray-300 rounded-md text-sm"></textarea>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Biaya Ongkir (Rp)</label>
                                        <input type="number" name="biaya_ongkir" id="biaya_ongkir" value="0" min="0" class="w-full border-gray-300 rounded-md text-sm" oninput="hitungTotal()">
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Pembayaran</label>
                                    <select name="status_pembayaran" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500" required>
                                        <option value="belum_lunas">Belum Lunas / Bayar Nanti</option>
                                        <option value="lunas">Lunas (Bayar Sekarang)</option>
                                    </select>
                                </div>

                                <div class="mt-6 p-4 bg-blue-100 rounded-lg border border-blue-300">
                                    <label class="block text-sm font-bold text-blue-800 mb-1">TOTAL BAYAR</label>
                                    <input type="text" id="total_bayar_display" value="Rp 0" class="w-full bg-transparent border-none text-3xl font-bold text-blue-700 p-0" readonly>
                                    <input type="hidden" name="total_bayar" id="total_bayar" value="0">
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end space-x-3 border-t pt-4 mt-6">
                            <a href="{{ route('transaksi.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded-lg transition">Batal</a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow transition">Simpan Transaksi</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        // Fungsi memunculkan form alamat & ongkir
        function togglePengiriman() {
            let jenis = document.getElementById('jenis_pengambilan').value;
            let formKirim = document.getElementById('form_pengiriman');
            
            if(jenis === 'antar') {
                formKirim.classList.remove('hidden');
            } else {
                formKirim.classList.add('hidden');
                document.getElementById('biaya_ongkir').value = 0; // Reset ongkir
                document.getElementById('alamat_pengiriman').value = ''; // Reset alamat
                hitungTotal(); // Hitung ulang
            }
        }

        // Fungsi menghitung total harga (Berat x Harga Layanan + Ongkir)
        function hitungTotal() {
            let selectLayanan = document.getElementById('layanan_id');
            // Ambil harga dari atribut data-harga
            let hargaLayanan = selectLayanan.options[selectLayanan.selectedIndex].getAttribute('data-harga') || 0;
            
            let berat = document.getElementById('berat').value || 0;
            let ongkir = document.getElementById('biaya_ongkir').value || 0;

            let total = (parseFloat(hargaLayanan) * parseFloat(berat)) + parseFloat(ongkir);
            
            // Format ke Rupiah untuk ditampilkan
            document.getElementById('total_bayar_display').value = 'Rp ' + total.toLocaleString('id-ID');
            // Simpan angka aslinya ke input hidden untuk dikirim ke database
            document.getElementById('total_bayar').value = total;
        }
    </script>
</x-app-layout>