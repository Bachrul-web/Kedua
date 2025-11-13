<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kerobokan Data – Login Portal</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        div, div {
            background: linear-gradient(135deg, white, #f8fafc);
            width: 100%;
            max-width: 800px;
            padding: 1rem;
        }
    </style>
</head>
<body>
<div>
    <!-- Judul -->
    <div class="text-center mb-10">
        <h1 class="text-black text-4xl md:text-5xl font-extrabold drop-shadow">
            Kerobokan Data  
        </h1>
        <p class="text-white/90 mt-2 text-lg">
            Silakan pilih portal Anda untuk melanjutkan
        </p>
    </div>

    <!-- 2 Cards -->
    <div class="grid md:grid-cols-2 gap-6">

        <!-- Card Kaling -->
        <a href="{{ route('login') }}?role=kaling"
           class="group bg-white/90 backdrop-blur rounded-2xl shadow-lg p-6
                  hover:scale-105 transition-transform duration-300 flex flex-col items-center">
            <!-- Ikon -->
            <div class="flex items-center justify-center h-20 w-20 rounded-full bg-indigo-100 text-indigo-600">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
            <h2 class="mt-4 text-2xl font-bold text-gray-800">Login Kaling</h2>
            <p class="mt-2 text-center text-gray-600">
                Input data kependudukan (jumlah penduduk, KK, disabilitas, dll.)
            </p>
            <span class="mt-4 inline-flex items-center px-5 py-2 bg-indigo-600 text-white rounded-lg
                         group-hover:bg-indigo-700 transition">
                Masuk sebagai Kaling →
            </span>
        </a>

        <!-- Card PKK -->
        <a href="{{ route('login') }}?role=pkk"
           class="group bg-white/90 backdrop-blur rounded-2xl shadow-lg p-6
                  hover:scale-105 transition-transform duration-300 flex flex-col items-center">
            <div class="flex items-center justify-center h-20 w-20 rounded-full bg-pink-100 text-pink-600">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <h2 class="mt-4 text-2xl font-bold text-gray-800">Login PKK</h2>
            <p class="mt-2 text-center text-gray-600">
                Kelola data PKK (ibu hamil, balita, lansia, UMKM, dll.)
            </p>
            <span class="mt-4 inline-flex items-center px-5 py-2 bg-pink-600 text-white rounded-lg
                         group-hover:bg-pink-700 transition">
                Masuk sebagai PKK →
            </span>
        </a>

    </div>

    <!-- Link Register -->
    <div class="text-center mt-8 text-white/80 text-sm">
        Belum punya akun?
        <a class="underline hover:text-white" href="{{ route('register') }}">Daftar sekarang</a>
    </div>
</div>
</body>
</html>