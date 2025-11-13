{{-- resources/views/welcome-split.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kerobokan Data &mdash; Portal</title>
    {{-- CDN Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50">

<!-- ===== NAVBAR (solid indigo) ===== -->
<nav class="bg-indigo-600 text-white sticky top-0 z-50 shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <a href="{{ url('/') }}" class="text-2xl font-bold"> Kerobokan Data </a>
        <div class="flex items-center gap-3">
            <a href="{{ route('login') }}"
               class="px-4 py-2 rounded-lg border border-white/50 text-white hover:bg-white/10 transition">
               Masuk
            </a>
            <a href="{{ route('register') }}"
               class="px-4 py-2 rounded-lg bg-white text-indigo-600 font-semibold hover:bg-gray-100 transition">
               Daftar
            </a>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="bg-gradient-to-br from-indigo-50 to-pink-50">
    <div class="max-w-7xl mx-auto px-6 py-20 grid md:grid-cols-2 gap-12 items-center">
        <div>
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-800 leading-tight">
                Kumpulkan & Kelola Data
                <span class="text-indigo-600">Dengan Mudah</span>
            </h1>
            <p class="mt-4 text-slate-600 text-lg">
                Portal ini menghubungkan Kaling dan PKK untuk mengumpulkan data kependudukan, kesehatan, serta UMKM secara real-time.
            </p>
            <div class="mt-8 flex gap-3">
                <a href="#portal" class="inline-flex items-center px-5 py-2.5 rounded-lg font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition">Pilih Portal</a>
                <a href="{{ route('register') }}" class="inline-flex items-center px-5 py-2.5 rounded-lg font-semibold ring-1 ring-indigo-600 text-indigo-600 hover:bg-indigo-50 transition">Daftar Baru</a>
            </div>
        </div>
    </div>
</section>

<!-- PORTAL CARD -->
<section id="portal" class="py-20">
    <div class="max-w-5xl mx-auto px-6">
        <h2 class="text-3xl font-bold text-center text-slate-800 mb-10">Pilih Portal Anda</h2>
        <div class="grid md:grid-cols-2 gap-8">
            <!-- Card Kaling -->
            <a href="{{ route('login') }}?role=kaling" class="group bg-white rounded-2xl shadow hover:shadow-xl transition p-8 flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center mb-4">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <h3 class="text-2xl font-bold text-black">Login Kaling</h3>
                <p class="mt-2 text-black">Input data kependudukan, jumlah KK, disabilitas, dll.</p>
                <span class="mt-6 inline-flex items-center px-5 py-2.5 rounded-lg font-semibold bg-indigo-600 text-white hover:bg-indigo-700 transition">Masuk sebagai Kaling →</span>
            </a>

            <!-- Card PKK -->
            <a href="{{ route('login') }}?role=pkk" class="group bg-white rounded-2xl shadow hover:shadow-xl transition p-8 flex flex-col items-center text-center">
                <div class="w-20 h-20 rounded-full bg-pink-100 text-pink-600 flex items-center justify-center mb-4">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <h3 class="text-2xl font-bold text-black">Login PKK</h3>
                <p class="mt-2 text-black">Kelola data ibu hamil, balita, lansia, UMKM, dll.</p>
                <span class="mt-6 inline-flex items-center px-5 py-2.5 rounded-lg font-semibold bg-pink-600 text-white hover:bg-pink-700 transition">Masuk sebagai PKK →</span>
            </a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-slate-800 text-slate-200 py-10">
    <div class="max-w-7xl mx-auto px-6 text-center text-sm">
        © {{ date('Y') }} Kerobokan Data. Dibuat dengan Laravel & Tailwind CSS.
    </div>
</footer>

</body>
</html>