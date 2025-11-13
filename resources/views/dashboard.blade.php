{{-- resources/views/dashboard.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard {{ ucfirst(auth()->user()->role) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Flash message --}}
                    @if(session('success'))
                        <div class="mb-4 px-4 py-2 rounded bg-green-100 text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Form Input --}}
                    <form method="POST" action="{{ route('data.store') }}">
                        @csrf
                        <h3 class="text-lg font-semibold mb-4">Input Data {{ ucfirst(auth()->user()->role) }}</h3>

                        {{-- KALING --}}
                        @if(auth()->user()->role === 'kaling')
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <x-number-input name="jumlah_penduduk" label="Jumlah Penduduk" />
                                <x-number-input name="jumlah_kk"      label="Jumlah KK" />
                                <x-number-input name="laki_laki"      label="Laki-laki" />
                                <x-number-input name="perempuan"      label="Perempuan" />
                                <x-number-input name="meninggal"      label="Meninggal" />
                                <x-number-input name="disabilitas"    label="Disabilitas" />
                            </div>
                        @endif

                        {{-- PKK --}}
                        @if(auth()->user()->role === 'pkk')
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <x-number-input name="ibu_hamil"           label="Ibu Hamil" />
                                <x-number-input name="lansia"              label="Lansia" />
                                <x-number-input name="balita"              label="Balita" />
                                <x-number-input name="remaja"              label="Remaja" />
                                <x-number-input name="pengelolaan_sampah"  label="Pengelolaan Sampah" />
                                <x-number-input name="umkm"                label="UMKM" />
                            </div>
                        @endif

                        {{-- Umum --}}
                        <div class="mt-6 flex items-center justify-end">
                            <x-primary-button>Simpan</x-primary-button>
                        </div>
                    </form>
                    {{-- /Form --}}

                    {{-- Tampilkan data terakhir --}}
                    @if($latest = auth()->user()->dataEntries()->latest()->first())
                        <div class="mt-8">
                            <h4 class="font-semibold mb-2">Data terakhir Anda:</h4>
                            <pre class="bg-gray-100 p-3 rounded text-sm">{{ json_encode($latest->data, JSON_PRETTY_PRINT) }}</pre>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>