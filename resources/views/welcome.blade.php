<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kerobokan Data – Kaling & PKK</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Gradient background agar lembut */
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
    </style>
</head>
<body class="antialiased">
<div class="relative flex items-top justify-center min-h-screen sm:items-center py-4 sm:pt-0">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
        <div class="flex flex-col items-center pt-6 sm:pt-0">

            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-white text-4xl sm:text-6xl font-extrabold drop-shadow-lg">
                    Kerobokan Data Web
                </h1>
                <p class="text-white/90 mt-2 text-lg">
                    Silakan pilih portal Anda untuk melanjutkan
                </p>
            </div>
            <!-- 2 Cards -->
            <div class="grid md:grid-cols-2 gap-8 w-full px-4">

                <!-- Kaling Card -->
                <a href="{{ route('login') }}?role=kaling"
                   class="group bg-white/90 backdrop-blur rounded-2xl shadow-xl p-8
                          hover:scale-105 transition-transform duration-300">
                    <div class="flex items-center justify-center h-16 w-16 rounded-full bg-indigo-100 text-indigo-600 mx-auto">
                        <!-- ikon office -->
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h2 class="mt-6 text-center text-2xl font-bold text-gray-800">Login Kaling</h2>
                    <p class="mt-2 text-center text-gray-600">
                        Input data kependudukan (jumlah penduduk, KK, disabilitas, dll.)
                    </p>
                    <div class="mt-6 flex justify-center">
                        <span class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg
                                     group-hover:bg-indigo-700 transition">
                            Masuk sebagai Kaling
                            <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </span>
                    </div>
                </a>

                <!-- PKK Card -->
                <a href="{{ route('login') }}?role=pkk"
                   class="group bg-white/90 backdrop-blur rounded-2xl shadow-xl p-8
                          hover:scale-105 transition-transform duration-300">
                    <div class="flex items-center justify-center h-16 w-16 rounded-full bg-pink-100 text-pink-600 mx-auto">
                        <!-- ikon mother & child -->
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <h2 class="mt-6 text-center text-2xl font-bold text-gray-800">Login PKK</h2>
                    <p class="mt-2 text-center text-gray-600">
                        Kelola data PKK (ibu hamil, balita, lansia, UMKM, dll.)
                    </p>
                    <div class="mt-6 flex justify-center">
                        <span class="inline-flex items-center px-4 py-2 bg-pink-600 text-white rounded-lg
                                     group-hover:bg-pink-700 transition">
                            Masuk sebagai PKK
                            <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </span>
                    </div>
                </a>

            </div>

            <!-- Footer -->
            <div class="mt-12 text-white/70 text-sm">
                Belum punya akun?
                <a class="underline hover:text-white" href="{{ route('register') }}">Daftar sekarang</a>
            </div>

        </div>
    </div>
</div>
</body>
</html>