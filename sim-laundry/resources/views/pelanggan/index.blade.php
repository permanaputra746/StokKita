<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Data Pelanggan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-green-500">
                <div class="p-6 text-gray-900">
                    
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-700">Daftar Pelanggan Laundry</h3>
                        <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
                <h3 class="text-xl font-bold text-gray-800">Daftar Pelanggan</h3>
                
                <form action="{{ route('pelanggan.index') }}" method="GET" class="w-full sm:w-auto flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari Nama atau No HP..." 
                           class="w-full sm:w-64 border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-lg shadow-sm">
                    
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300 flex items-center gap-2">
                        <span class="hidden sm:inline">Cari</span>
                    </button>

                    @if(request('search'))
                        <a href="{{ route('pelanggan.index') }}" class="bg-white-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-300 flex items-center">
                            ✖
                        </a>
                    @endif
                </form>
            </div>
                    </div>

                    <div class="overflow-x-auto bg-white rounded-lg shadow overflow-y-auto relative text-sm">
                        <table class="border-collapse table-auto w-full whitespace-no-wrap bg-white table-striped relative">
                            <thead>
                                <tr class="text-left bg-gray-100 text-gray-600 uppercase font-bold tracking-wider">
                                    <th class="py-4 px-6 border-b border-gray-200">No</th>
                                    <th class="py-4 px-6 border-b border-gray-200">Nama Pelanggan</th>
                                    <th class="py-4 px-6 border-b border-gray-200">No. HP</th>
                                    <th class="py-4 px-6 border-b border-gray-200">Alamat Lengkap</th>
                                    <th class="py-4 px-6 border-b border-gray-200 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pelanggans as $index => $pelanggan)
                                    <tr class="hover:bg-gray-50 border-b border-gray-200">
                                        <td class="py-4 px-6">{{ $index + 1 }}</td>
                                        <td class="py-4 px-6 font-semibold text-gray-700">{{ $pelanggan->nama_pelanggan }}</td>
                                        <td class="py-4 px-6">{{ $pelanggan->no_hp }}</td>
                                        <td class="py-4 px-6">{{ $pelanggan->alamat }}</td>
                                        <td class="py-4 px-6 text-center flex justify-center space-x-2">
                                            <a href="{{ route('pelanggan.edit', $pelanggan->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white py-1 px-3 rounded text-xs font-bold transition">Edit</a>
                                            
                                            <form action="{{ route('pelanggan.destroy', $pelanggan->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded text-xs font-bold transition btn-hapus">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 px-6 text-center text-gray-500 font-medium">
                                            Belum ada data pelanggan. Silakan tambah data baru.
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
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 2000
                });
            @endif

            const tombolHapus = document.querySelectorAll('.btn-hapus');
            tombolHapus.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    let form = this.closest('form');
                    Swal.fire({
                        title: 'Hapus data pelanggan?',
                        text: "Data yang dihapus tidak bisa dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444', 
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Ya, hapus!',
                        cancelButtonText: 'Batal',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) form.submit();
                    })
                });
            });
        });
    </script>
</x-app-layout>