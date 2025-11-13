{{-- resources/views/dashboard.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard – Kerobokan Data</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50">

<!-- ===== NAVBAR (solid indigo) ===== -->
<nav class="bg-indigo-600 text-white sticky top-0 z-50 shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <span class="text-2xl font-bold">Kerobokan Data</span>
        <div class="flex items-center gap-3">
            <span class="hidden sm:inline">Halo, {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-4 py-2 rounded-lg border border-white/50 text-white hover:bg-white/10 transition">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</nav>

<!-- ===== HEADER ROLE ===== -->
<header class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-6 py-4">
        <h1 class="text-2xl font-bold text-slate-800">
            Dashboard <span class="capitalize">{{ auth()->user()->role }}</span>
        </h1>
    </div>
</header>

<!-- ===== FLASH MESSAGE ===== -->
@if(session('success'))
    <div class="max-w-7xl mx-auto px-6 mt-4">
        <div class="px-4 py-2 rounded bg-green-100 text-green-700">
            {{ session('success') }}
        </div>
    </div>
@endif

<!-- ===== CARD FORM (putih rounded-2xl) ===== -->
<section class="py-10">
    <div class="max-w-5xl mx-auto px-6">
        <div class="bg-white rounded-2xl shadow-xl p-8">

            <form method="POST" action="{{ route('data.store') }}">
                @csrf
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Input Data {{ ucfirst(auth()->user()->role) }}</h3>

                {{-- KALING --}}
                @if(auth()->user()->role === 'kaling')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-number-input name="jumlah_penduduk" label="Jumlah Penduduk" :value="old('jumlah_penduduk', $filled['jumlah_penduduk'] ?? '')" />
                        <x-number-input name="jumlah_kk"      label="Jumlah KK"      :value="old('jumlah_kk',      $filled['jumlah_kk']      ?? '')" />
                        <x-number-input name="laki_laki"      label="Laki-laki"      :value="old('laki_laki',      $filled['laki_laki']      ?? '')" />
                        <x-number-input name="perempuan"      label="Perempuan"      :value="old('perempuan',      $filled['perempuan']      ?? '')" />
                        <x-number-input name="meninggal"      label="Meninggal"      :value="old('meninggal',      $filled['meninggal']      ?? '')" />
                        <x-number-input name="disabilitas"    label="Disabilitas"    :value="old('disabilitas',    $filled['disabilitas']    ?? '')" />
                    </div>
                @endif

                {{-- PKK --}}
                @if(auth()->user()->role === 'pkk')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-number-input name="ibu_hamil"          label="Ibu Hamil"          :value="old('ibu_hamil',          $filled['ibu_hamil']          ?? '')" />
                        <x-number-input name="lansia"             label="Lansia"             :value="old('lansia',             $filled['lansia']             ?? '')" />
                        <x-number-input name="balita"             label="Balita"             :value="old('balita',             $filled['balita']             ?? '')" />
                        <x-number-input name="remaja"             label="Remaja"             :value="old('remaja',             $filled['remaja']             ?? '')" />
                        <x-number-input name="pengelolaan_sampah" label="Pengelolaan Sampah" :value="old('pengelolaan_sampah', $filled['pengelolaan_sampah'] ?? '')" />
                        <x-number-input name="umkm"               label="UMKM"               :value="old('umkm',               $filled['umkm']               ?? '')" />
                    </div>
                @endif

                {{-- Tombol Simpan warna sesuai role --}}
                <div class="mt-6 flex items-center justify-end">
                    @php
                        $btnColor = auth()->user()->role === 'pkk' ? 'bg-pink-600 hover:bg-pink-700' : 'bg-indigo-600 hover:bg-indigo-700';
                    @endphp
                    <button class="{{ $btnColor }} text-white rounded-lg px-4 py-2 transition">
                        Simpan
                    </button>
                </div>
            </form>
        </div>

        {{-- Data terakhir --}}
        @if($latest = auth()->user()->dataEntries()->latest()->first())
            <div class="mt-8 bg-white rounded-2xl shadow-xl p-6">
                <h4 class="font-semibold text-slate-800 mb-2">Data terakhir Anda:</h4>
                <pre class="bg-gray-100 p-3 rounded text-sm text-slate-700">{{ json_encode($latest->data, JSON_PRETTY_PRINT) }}</pre>
            </div>
        @endif
    </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="bg-slate-800 text-slate-200 py-10">
    <div class="max-w-7xl mx-auto px-6 text-center text-sm">
        © {{ date('Y') }} Kerobokan Data. Dibuat dengan Laravel & Tailwind CSS.
    </div>
</footer>

</body>
</html>