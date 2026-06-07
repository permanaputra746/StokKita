<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Data Layanan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-blue-500">
                <div class="p-6 text-gray-900">
                    
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-700">Daftar Paket Laundry</h3>
                        <a href="{{ route('layanan.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow transition duration-150">
                            + Tambah Layanan
                        </a>
                    </div>

                    <div class="overflow-x-auto bg-white rounded-lg shadow overflow-y-auto relative text-sm">
                        <table class="border-collapse table-auto w-full whitespace-no-wrap bg-white table-striped relative">
                            <thead>
                                <tr class="text-left bg-gray-100 text-gray-600 uppercase font-bold tracking-wider">
                                    <th class="py-4 px-6 border-b border-gray-200">No</th>
                                    <th class="py-4 px-6 border-b border-gray-200">Nama Layanan</th>
                                    <th class="py-4 px-6 border-b border-gray-200">Harga</th>
                                    <th class="py-4 px-6 border-b border-gray-200">Satuan</th>
                                    <th class="py-4 px-6 border-b border-gray-200 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($layanans as $index => $layanan)
                                    <tr class="hover:bg-gray-50 border-b border-gray-200">
                                        <td class="py-4 px-6">{{ $index + 1 }}</td>
                                        <td class="py-4 px-6 font-semibold text-gray-700">{{ $layanan->nama_layanan }}</td>
                                        <td class="py-4 px-6 text-green-600 font-bold">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</td>
                                        <td class="py-4 px-6 uppercase">{{ $layanan->satuan }}</td>
                                        <td class="py-4 px-6 text-center flex justify-center space-x-2">
                                            <a href="{{ route('layanan.edit', $layanan->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white py-1 px-3 rounded text-xs font-bold transition">Edit</a>
                                            
                                            <form action="{{ route('layanan.destroy', $layanan->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded text-xs font-bold transition btn-hapus">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 px-6 text-center text-gray-500 font-medium">
                                            Belum ada data layanan laundry. Silakan tambah data baru.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            
            // 1. Alert Notifikasi Sukses (Untuk Tambah, Edit, Hapus)
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 2000
                });
            @endif

            // 2. Alert Konfirmasi Hapus Modern
            const tombolHapus = document.querySelectorAll('.btn-hapus');
            tombolHapus.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    let form = this.closest('form');

                    Swal.fire({
                        title: 'Apakah kamu yakin?',
                        text: "Data layanan ini akan dihapus secara permanen!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444', // Warna merah Tailwind
                        cancelButtonColor: '#6b7280', // Warna abu-abu Tailwind
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit(); // Lanjutkan penghapusan jika klik Ya
                        }
                    })
                });
            });
            
        });
    </script>
</x-app-layout>