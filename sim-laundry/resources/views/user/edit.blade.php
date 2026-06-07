<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Pengguna') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-yellow-400">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('user.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" name="name" id="name" value="{{ $user->name }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500" required>
                        </div>

                        <div class="mb-4">
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Alamat Email (Untuk Login)</label>
                            <input type="email" name="email" id="email" value="{{ $user->email }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500" required>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password Baru (Opsional)</label>
                            <input type="password" name="password" id="password" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500" minlength="8">
                            <p class="text-xs text-red-500 mt-1">Kosongkan jika tidak ingin mengubah password.</p>
                        </div>

                        <div class="mb-6">
                            <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Hak Akses (Role)</label>
                            <select name="role" id="role" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500" required>
                                <option value="kasir" {{ $user->role == 'kasir' ? 'selected' : '' }}>Kasir (Hanya melayani transaksi)</option>
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin (Akses penuh ke semua fitur)</option>
                            </select>
                        </div>

                        <div class="flex items-center justify-end space-x-3 border-t pt-4 mt-6">
                            <a href="{{ route('user.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded-lg transition">Batal</a>
                            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-lg shadow transition">Update Akun</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>