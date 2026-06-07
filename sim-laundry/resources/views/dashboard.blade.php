<x-app-layout>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard SIM-LAUNDRY') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div data-aos="fade-down" class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 border-l-4 border-blue-600">
                <div class="p-6 text-gray-900 font-bold text-lg">
                    Halo, {{ Auth::user()->name }}! Selamat datang di sistem pemonitoran laundry.
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                
                <div data-aos="zoom-in" data-aos-delay="100" class="bg-white rounded-lg shadow-md p-6 border-b-4 border-blue-500 transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl cursor-pointer">
                    <div class="text-sm font-bold text-gray-500 uppercase tracking-wide">Cucian Diproses</div>
                    <div class="text-3xl font-extrabold text-blue-600 mt-2">
                        <span id="counter-proses">0</span> <span class="text-sm font-medium text-gray-400">Nota</span>
                    </div>
                </div>
                
                <div data-aos="zoom-in" data-aos-delay="200" class="bg-white rounded-lg shadow-md p-6 border-b-4 border-green-500 transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl cursor-pointer">
                    <div class="text-sm font-bold text-gray-500 uppercase tracking-wide">Total Pelanggan</div>
                    <div class="text-3xl font-extrabold text-green-600 mt-2">
                        <span id="counter-pelanggan">0</span> <span class="text-sm font-medium text-gray-400">Orang</span>
                    </div>
                </div>

                @if(Auth::user()->role === 'admin')
                    <div data-aos="zoom-in" data-aos-delay="300" class="bg-white rounded-lg shadow-md p-6 border-b-4 border-yellow-500 transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl cursor-pointer">
                        <div class="text-sm font-bold text-gray-500 uppercase tracking-wide">Pendapatan Hari Ini</div>
                        <div class="text-2xl font-extrabold text-yellow-600 mt-2" id="counter-hari">Rp 0</div>
                    </div>
                    <div data-aos="zoom-in" data-aos-delay="400" class="bg-white rounded-lg shadow-md p-6 border-b-4 border-purple-500 transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl cursor-pointer">
                        <div class="text-sm font-bold text-gray-500 uppercase tracking-wide">Pendapatan Bulan Ini</div>
                        <div class="text-2xl font-extrabold text-purple-600 mt-2" id="counter-bulan">Rp 0</div>
                    </div>
                @endif
            </div>

            @if(Auth::user()->role === 'admin')
            <div data-aos="fade-up" data-aos-delay="600" class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-700 mb-4">Grafik Pendapatan 7 Hari Terakhir (Lunas)</h3>
                    <div class="relative h-80 w-full">
                        <canvas id="grafikPendapatan"></canvas>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // 1. Inisialisasi AOS (Animasi Masuk)
            AOS.init({ duration: 800, once: true, offset: 50 });

            // 2. Animasi Angka Berjalan (Counter-Up)
            function animateValue(id, start, end, duration, isCurrency = false) {
                if (start === end) return;
                let obj = document.getElementById(id);
                if (!obj) return; // Mencegah error jika elemen disembunyikan (Kasir)
                
                let startTimestamp = null;
                const step = (timestamp) => {
                    if (!startTimestamp) startTimestamp = timestamp;
                    const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                    const easeProgress = 1 - Math.pow(1 - progress, 4);
                    const current = Math.floor(easeProgress * (end - start) + start);
                    
                    if (isCurrency) {
                        obj.innerHTML = 'Rp ' + current.toLocaleString('id-ID');
                    } else {
                        obj.innerHTML = current;
                    }
                    
                    if (progress < 1) {
                        window.requestAnimationFrame(step);
                    } else {
                        obj.innerHTML = isCurrency ? 'Rp ' + end.toLocaleString('id-ID') : end;
                    }
                };
                window.requestAnimationFrame(step);
            }

            // Jalankan animasi angka
            setTimeout(() => {
                if(document.getElementById("counter-proses")) animateValue("counter-proses", 0, {{ $cucian_proses }}, 1500);
                if(document.getElementById("counter-pelanggan")) animateValue("counter-pelanggan", 0, {{ $total_pelanggan }}, 1500);
                if(document.getElementById("counter-hari")) animateValue("counter-hari", 0, {{ $pendapatan_hari_ini ?? 0 }}, 2000, true);
                if(document.getElementById("counter-bulan")) animateValue("counter-bulan", 0, {{ $pendapatan_bulan_ini ?? 0 }}, 2500, true);
            }, 300);

            // 3. GRAFIK CHART.JS (Hanya jalan jika kanvasnya ada / Admin login)
            const canvasElement = document.getElementById('grafikPendapatan');
            if (canvasElement) {
                const ctx = canvasElement.getContext('2d');
                const labelTanggal = {!! json_encode($grafik_tanggal ?? []) !!};
                const dataPendapatan = {!! json_encode($grafik_pendapatan ?? []) !!};

                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labelTanggal,
                        datasets: [{
                            label: 'Pendapatan (Rp)',
                            data: dataPendapatan,
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37, 99, 235, 0.1)',
                            borderWidth: 3,
                            pointBackgroundColor: '#2563eb',
                            pointBorderColor: '#fff',
                            pointHoverBackgroundColor: '#fff',
                            pointHoverBorderColor: '#2563eb',
                            pointHoverRadius: 8,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        animation: { duration: 2000, easing: 'easeOutQuart' },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function(value) { return 'Rp ' + value.toLocaleString('id-ID'); }
                                }
                            }
                        },
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) { return 'Rp ' + context.parsed.y.toLocaleString('id-ID'); }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>