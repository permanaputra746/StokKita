<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIM-LAUNDRY | Bersih, Wangi, Sepenuh Hati</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-50 selection:bg-blue-500 selection:text-white overflow-x-hidden">

    <nav class="fixed w-full z-50 bg-white/80 backdrop-blur-md border-b border-gray-100 shadow-sm transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center gap-3">
                    <div class="bg-blue-600 p-2 rounded-lg shadow-md">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <span class="text-2xl font-extrabold text-gray-800 tracking-wider">
                        SIM<span class="text-blue-600">-LAUNDRY</span>
                    </span>
                </div>
                <div class="flex items-center space-x-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="font-bold text-gray-600 hover:text-blue-600 transition-colors">Masuk Dashboard 🚀</a>
                        @else
                            <a href="{{ route('login') }}" class="font-bold text-gray-600 hover:text-blue-600 transition-colors">Log in Pegawai</a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <div class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[400px] bg-blue-400/20 blur-[100px] rounded-full -z-10"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative text-center">
            <h1 data-aos="fade-down" class="text-5xl md:text-6xl font-extrabold text-gray-900 tracking-tight mb-6">
                Cucian Numpuk? <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600">
                    Biar Kami Yang Urus!
                </span>
            </h1>
            <p data-aos="fade-up" data-aos-delay="100" class="mt-4 text-xl text-gray-600 max-w-2xl mx-auto mb-10">
                Layanan laundry premium dengan garansi bersih, wangi, dan rapi. Lacak status cucianmu langsung dari HP tanpa perlu repot nanya ke kasir!
            </p>

            <div data-aos="zoom-in" data-aos-delay="200" class="max-w-xl mx-auto bg-white p-6 rounded-2xl shadow-xl border border-gray-100 relative z-10">
                <h3 class="text-lg font-bold text-gray-800 mb-4 text-left">🔍 Lacak Status Cucianmu</h3>
                
                <form action="{{ route('home') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <input type="text" name="nota" value="{{ $nota }}" placeholder="Masukkan No. Nota" required 
                           class="flex-1 px-4 py-3 rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500 bg-gray-50 font-mono text-lg shadow-sm">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg transition-transform hover:scale-105 active:scale-95 flex items-center justify-center gap-2">
                        Lacak Sekarang
                    </button>
                </form>

                @if($pesan)
                    <div class="mt-4 p-4 bg-red-50 text-red-600 rounded-xl font-medium border border-red-200 animate-pulse text-left">
                        ❌ {{ $pesan }}
                    </div>
                @endif

                @if($transaksi)
                    <div class="mt-6 text-left border-t border-gray-100 pt-4" data-aos="fade-in">
                        <div class="flex justify-between items-center mb-4">
                            <div>
                                <p class="text-sm text-gray-500">Pelanggan</p>
                                <p class="font-bold text-gray-800 text-lg">{{ $transaksi->pelanggan->nama ?? 'Umum' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-500">Pembayaran</p>
                                @if(strtolower($transaksi->status_pembayaran) == 'lunas')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-green-100 text-green-700">✅ LUNAS</span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-red-100 text-red-700">⏳ BELUM LUNAS</span>
                                @endif
                            </div>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                            <p class="text-sm text-gray-500 mb-2">Status Cucian Saat Ini:</p>
                            <div class="flex items-center gap-4">
                                @if(strtolower($transaksi->status_pesanan) == 'proses')
                                    <div class="text-4xl animate-spin">🫧</div>
                                    <div>
                                        <h4 class="font-bold text-blue-600">Sedang Diproses</h4>
                                        <p class="text-sm text-gray-600">Pakaianmu sedang asyik mandi busa dan disetrika uap!</p>
                                    </div>
                                @elseif(strtolower($transaksi->status_pesanan) == 'selesai')
                                    <div class="text-4xl animate-bounce">✨</div>
                                    <div>
                                        <h4 class="font-bold text-green-600">Selesai & Siap Diambil</h4>
                                        <p class="text-sm text-gray-600">Hore! Pakaianmu sudah wangi dan rapi. Silakan diambil ya!</p>
                                    </div>
                                @elseif(strtolower($transaksi->status_pesanan) == 'diambil')
                                    <div class="text-4xl">🤝</div>
                                    <div>
                                        <h4 class="font-bold text-gray-800">Sudah Diambil</h4>
                                        <p class="text-sm text-gray-600">Cucian sudah diserahkan di kasir. Terima kasih banyak!</p>
                                    </div>
                                @elseif(strtolower($transaksi->status_pesanan) == 'diantar')
                                    <div class="text-4xl animate-pulse">🚚</div>
                                    <div>
                                        <h4 class="font-bold text-purple-600">Sedang Diantar</h4>
                                        <p class="text-sm text-gray-600">Pesananmu sedang dalam perjalanan menuju lokasimu oleh kurir kami!</p>
                                    </div>
                                @else
                                    <div class="font-bold text-lg uppercase text-blue-600">{{ $transaksi->status_pesanan }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl font-extrabold text-gray-900">Kenapa Memilih SIM-LAUNDRY?</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div data-aos="fade-up" data-aos-delay="100" class="bg-blue-50 p-8 rounded-2xl text-center hover:-translate-y-2 transition-transform duration-300">
                    <div class="text-5xl mb-4">⏱️</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Tepat Waktu</h3>
                    <p class="text-gray-600">Proses cuci dan setrika yang cepat sesuai estimasi.</p>
                </div>
                <div data-aos="fade-up" data-aos-delay="200" class="bg-purple-50 p-8 rounded-2xl text-center hover:-translate-y-2 transition-transform duration-300">
                    <div class="text-5xl mb-4">🚚</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Layanan Antar</h3>
                    <p class="text-gray-600">Mager keluar rumah? Kurir kami siap mengantar cucianmu sampai depan pintu.</p>
                </div>
                <div data-aos="fade-up" data-aos-delay="300" class="bg-green-50 p-8 rounded-2xl text-center hover:-translate-y-2 transition-transform duration-300">
                    <div class="text-5xl mb-4">📱</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Pantau Digital</h3>
                    <p class="text-gray-600">Pantau status cucianmu langsung dari layar HP tanpa repot.</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-gray-900 py-12 border-t border-gray-800 text-center">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-extrabold text-white tracking-wider mb-4">
                SIM<span class="text-blue-500">-LAUNDRY</span>
            </h2>
            <p class="text-sm text-gray-500">&copy; {{ date('Y') }} SIM-LAUNDRY. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
        @if($transaksi || $pesan)
            setTimeout(() => { window.scrollTo({ top: 300, behavior: 'smooth' }); }, 500);
        @endif
    </script>
</body>
</html>