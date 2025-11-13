{{-- resources/views/auth/register.blade.php --}}
<x-guest-layout>
    {{-- HANYA ISI FORM --}}
    <form method="POST" action="{{ route('register') }}" class="w-full max-w-md mx-auto">
        @csrf

        <!-- Logo -->
        <div class="text-center mb-6">
            <svg class="h-12 w-12 text-indigo-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            <h2 class="mt-3 text-2xl font-bold text-gray-800">Buat Akun Baru</h2>
            <p class="text-sm text-gray-600">Silakan lengkapi data diri Anda</p>
        </div>

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Role -->
        <div class="mt-4">
            <x-input-label :value="__('Register sebagai')" />
            <div class="mt-2 flex gap-6">
                <label class="inline-flex items-center">
                    <input type="radio" name="role" value="kaling" class="text-indigo-600 focus:ring-indigo-500" {{ old('role')=='kaling' ? 'checked' : '' }} required>
                    <span class="ml-2 text-sm text-gray-700">Kaling</span>
                </label>
                <label class="inline-flex items-center">
                    <input type="radio" name="role" value="pkk" class="text-pink-600 focus:ring-pink-500" {{ old('role')=='pkk' ? 'checked' : '' }}>
                    <span class="ml-2 text-sm text-gray-700">PKK</span>
                </label>
            </div>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between mt-6">
            <a class="text-sm text-gray-600 hover:text-gray-900 underline" href="{{ route('login') }}">
                {{ __('Sudah punya akun?') }}
            </a>
            <x-primary-button class="ml-3">
                {{ __('Daftar') }}
            </x-primary-button>
        </div>

        <div class="text-center mt-4 text-sm text-gray-600">
            <a href="{{ url('/') }}" class="underline hover:text-gray-900">← Kembali ke portal</a>
        </div>
    </form>

    {{-- Glassmorphism tambahan jika ingin tetap ada --}}
    <style>
        /* Tambahan agar card tetap glass bila x-guest-layout tidak otomatis */
        .min-h-screen { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    </style>
</x-guest-layout>