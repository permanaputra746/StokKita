<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIM-LAUNDRY') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-blue-50 via-white to-blue-100">
            
            <div data-aos="fade-down" data-aos-duration="1000">
                <a href="/" class="flex flex-col items-center gap-2 decoration-transparent group">
                    <div class="bg-blue-600 p-4 rounded-2xl shadow-lg group-hover:bg-blue-700 group-hover:scale-110 transition-all duration-300 transform rotate-3 group-hover:rotate-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <span class="text-3xl font-extrabold text-gray-800 tracking-widest drop-shadow-sm mt-2">
                        AWAN<span class="text-blue-600">-LAUNDRY EXPRESS</span>
                    </span>
                    <span class="text-sm text-gray-500 font-medium tracking-wide">Sistem Informasi Manajemen & kasir Laundry</span>
                </a>
            </div>

            <div data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="200" class="w-full sm:max-w-md mt-8 px-8 py-8 bg-white shadow-2xl overflow-hidden sm:rounded-xl border border-gray-100 relative">
                <div class="absolute top-0 left-0 w-full h-2 bg-blue-600"></div>
                
                {{ $slot }}
            </div>
            
            <div data-aos="fade-up" data-aos-delay="500" class="mt-8 text-sm text-gray-400">
                &copy; {{ date('Y') }} AWAN LAUNDRY EXPRESS. All rights reserved.
            </div>
        </div>

        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script>
            AOS.init();
        </script>
    </body>
</html>