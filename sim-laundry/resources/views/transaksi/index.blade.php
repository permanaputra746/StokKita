<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Transaksi Laundry') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-t-4 border-blue-600">
                <div class="p-6 text-gray-900">
                    
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-700">Daftar Cucian Masuk</h3>
                        <a href="{{ route('transaksi.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow transition duration-150">
                            + Transaksi Baru
                        </a>
                    </div>

                    <div class="overflow-x-auto bg-white rounded-lg shadow relative text-sm">
                        <table class="border-collapse table-auto w-full whitespace-no-wrap bg-white table-striped relative">
                            <thead>
                                <tr class="text-left bg-gray-100 text-gray-600 uppercase font-bold tracking-wider">
                                    <th class="py-4 px-6 border-b border-gray-200">No Nota</th>
                                    <th class="py-4 px-6 border-b border-gray-200">Tanggal</th>
                                    <th class="py-4 px-6 border-b border-gray-200">Pelanggan</th>
                                    <th class="py-4 px-6 border-b border-gray-200">Status</th>
                                    <th class="py-4 px-6 border-b border-gray-200">Total Bayar</th>
                                    <th class="py-4 px-6 border-b border-gray-200 text-center">Aksi</th> ```
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transaksis ?? [] as $t)
                                    <tr class="hover:bg-gray-50 border-b border-gray-200">
                                        <td class="py-4 px-6 font-bold text-blue-600">{{ $t->no_nota }}</td>
                                        <td class="py-4 px-6">{{ $t->created_at->format('d-m-Y H:i') }}</td>
                                        <td class="py-4 px-6">{{ $t->pelanggan->nama_pelanggan ?? '-' }}</td>
                                        <td class="py-4 px-6">
                                            <span class="px-2 py-1 rounded text-xs font-bold bg-yellow-100 text-yellow-700 uppercase">{{ $t->status_pesanan }}</span>
                                            <span class="px-2 py-1 rounded text-xs font-bold {{ $t->status_pembayaran == 'lunas' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} uppercase">{{ $t->status_pembayaran }}</span>
                                        </td>
                                        <td class="py-4 px-6 font-bold">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                                        <td class="py-4 px-6 text-center">
                                        <a href="{{ route('transaksi.show', $t->id) }}" class="bg-blue-100 hover:bg-blue-200 text-blue-700 py-1 px-3 rounded text-xs font-bold transition inline-block">Lihat Detail</a>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 px-6 text-center text-gray-500 font-medium">
                                            Belum ada transaksi hari ini.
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
</x-app-layout>