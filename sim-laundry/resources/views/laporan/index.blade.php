<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight print:hidden">
            {{ __('Laporan Pendapatan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 print:hidden">
                <div class="p-6 text-gray-900 border-b border-gray-200">
                    <form action="{{ route('laporan.index') }}" method="GET" class="flex flex-col sm:flex-row items-end gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Awal</label>
                            <input type="date" name="tgl_awal" value="{{ $tgl_awal }}" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Akhir</label>
                            <input type="date" name="tgl_akhir" value="{{ $tgl_akhir }}" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                        </div>
                        <div>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-md shadow-md transition duration-300">
                                🔍 Filter Data
                            </button>
                            <button type="button" onclick="window.print()" class="ml-2 bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-md shadow-md transition duration-300">
                                🖨️ Cetak Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-8">
                    <div class="text-center mb-8 border-b-2 border-gray-800 pb-4">
                        <h2 class="text-3xl font-extrabold text-gray-800">SIM-LAUNDRY</h2>
                        <p class="text-gray-600">Laporan Pendapatan Transaksi (Lunas)</p>
                        <p class="text-sm text-gray-500 mt-1">
                            Periode: {{ \Carbon\Carbon::parse($tgl_awal)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($tgl_akhir)->translatedFormat('d F Y') }}
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-100 border-y-2 border-gray-300">
                                    <th class="py-3 px-4 font-bold text-gray-700">Tgl Transaksi</th>
                                    <th class="py-3 px-4 font-bold text-gray-700">No. Nota</th>
                                    <th class="py-3 px-4 font-bold text-gray-700">Pelanggan</th>
                                    <th class="py-3 px-4 font-bold text-gray-700 text-right">Total Bayar</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($transaksis as $trx)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3 px-4">{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="py-3 px-4 font-mono text-sm">#{{ $trx->id }}</td>
                                        <td class="py-3 px-4">{{ $trx->pelanggan->nama ?? 'Umum' }}</td>
                                        <td class="py-3 px-4 text-right font-medium">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-6 text-center text-gray-500 italic">Tidak ada transaksi lunas pada periode ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-blue-50 border-y-2 border-blue-200">
                                    <td colspan="3" class="py-4 px-4 text-right font-extrabold text-gray-800 uppercase">Total Pendapatan:</td>
                                    <td class="py-4 px-4 text-right font-extrabold text-blue-700 text-xl">
                                        Rp {{ number_format($total_pendapatan, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="mt-12 text-right hidden print:block">
                        <p class="text-gray-600 mb-16">Indramayu, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                        <p class="font-bold text-gray-800 border-b border-gray-400 inline-block pb-1">{{ Auth::user()->name }}</p>
                        <p class="text-sm text-gray-500">Administrator</p>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <style>
        @media print {
            body { background-color: white !important; }
            .print\:hidden { display: none !important; }
            .print\:block { display: block !important; }
            .shadow-sm, .shadow-md { box-shadow: none !important; border: 1px solid #ddd; }
        }
    </style>
</x-app-layout>