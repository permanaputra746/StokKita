<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Layanan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-yellow-400">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('layanan.update', $layanan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="nama_layanan" class="block text-sm font-medium text-gray-700 mb-1">Nama Paket Layanan</label>
                            <input type="text" name="nama_layanan" id="nama_layanan" value="{{ $layanan->nama_layanan }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500" required>
                        </div>

                        <div class="mb-4">
                            <label for="harga" class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                            <input type="number" name="harga" id="harga" value="{{ $layanan->harga }}" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500" min="0" required>
                        </div>

                        <div class="mb-6">
                            <label for="satuan" class="block text-sm font-medium text-gray-700 mb-1">Satuan Hitungan</label>
                            <select name="satuan" id="satuan" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-yellow-500 focus:border-yellow-500" required>
                                <option value="kg" {{ $layanan->satuan == 'kg' ? 'selected' : '' }}>Kiloan (Kg)</option>
                                <option value="pcs" {{ $layanan->satuan == 'pcs' ? 'selected' : '' }}>Satuan (Pcs)</option>
                            </select>
                        </div>

                        <div class="flex items-center justify-end space-x-3 border-t pt-4 mt-6">
                            <a href="{{ route('layanan.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-2 px-4 rounded-lg transition">Batal</a>
                            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-lg shadow transition">Update Layanan</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>