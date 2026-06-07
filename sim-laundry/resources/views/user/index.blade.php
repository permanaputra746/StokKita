<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Data Pengguna (Kasir & Admin)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Akses Ditolak!</strong>
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-purple-500">
                <div class="p-6 text-gray-900">
                    
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-700">Daftar Akun Sistem</h3>
                        <a href="{{ route('user.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded-lg shadow transition duration-150">
                            + Tambah Akun
                        </a>
                    </div>

                    <div class="overflow-x-auto bg-white rounded-lg shadow relative text-sm">
                        <table class="border-collapse table-auto w-full whitespace-no-wrap bg-white table-striped relative">
                            <thead>
                                <tr class="text-left bg-gray-100 text-gray-600 uppercase font-bold tracking-wider">
                                    <th class="py-4 px-6 border-b border-gray-200">No</th>
                                    <th class="py-4 px-6 border-b border-gray-200">Nama Pengguna</th>
                                    <th class="py-4 px-6 border-b border-gray-200">Email Login</th>
                                    <th class="py-4 px-6 border-b border-gray-200 text-center">Hak Akses (Role)</th>
                                    <th class="py-4 px-6 border-b border-gray-200 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users as $index => $u)
                                    <tr class="hover:bg-gray-50 border-b border-gray-200">
                                        <td class="py-4 px-6">{{ $index + 1 }}</td>
                                        <td class="py-4 px-6 font-semibold text-gray-700">
                                            {{ $u->name }} 
                                            @if(auth()->id() == $u->id) 
                                                <span class="text-xs bg-green-100 text-green-600 px-2 py-1 rounded-full ml-2">Kamu</span> 
                                            @endif
                                        </td>
                                        <td class="py-4 px-6">{{ $u->email }}</td>
                                        <td class="py-4 px-6 text-center">
                                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase {{ $u->role === 'admin' ? 'bg-purple-100 text-purple-600' : 'bg-blue-100 text-blue-600' }}">
                                                {{ $u->role }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-6 text-center flex justify-center space-x-2">
                                            <a href="{{ route('user.edit', $u->id) }}" class="bg-yellow-400 hover:bg-yellow-500 text-white py-1 px-3 rounded text-xs font-bold transition">Edit</a>
                                            
                                            @if(auth()->id() != $u->id)
                                                <form action="{{ route('user.destroy', $u->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="bg-red-500 hover:bg-red-600 text-white py-1 px-3 rounded text-xs font-bold transition btn-hapus">Hapus</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 px-6 text-center text-gray-500 font-medium">
                                            Belum ada data pengguna.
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
                        title: 'Hapus akun ini?',
                        text: "Kasir ini tidak akan bisa login lagi!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#ef4444', 
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Ya, cabut aksesnya!',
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