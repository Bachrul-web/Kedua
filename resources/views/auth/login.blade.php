{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login – Kerobokan Data</title>

    {{-- CDN Tailwind (warna langsung muncul tanpa build) --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50">

<!-- ===== NAVBAR (solid indigo, sama dengan portal) ===== -->
<nav class="bg-indigo-600 text-white sticky top-0 z-50 shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
        <a href="{{ url('/') }}" class="text-2xl font-bold"> Kerobokan Data </a>
        <div class="flex items-center gap-3">
            <a href="{{ route('register') }}"
               class="px-4 py-2 rounded-lg bg-white text-indigo-600 font-semibold hover:bg-gray-100 transition">
               Daftar
            </a>
        </div>
    </div>
</nav>

<!-- ===== CARD LOGIN (putih bersih, rounded-2xl) ===== -->
<section class="min-h-screen flex items-center justify-center py-10">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

        <!-- Logo & Judul -->
        <div class="text-center mb-6">
            <svg class="h-12 w-12 text-indigo-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
            <h2 class="mt-3 text-2xl font-bold text-black">Masuk ke Akun</h2>
            <p class="text-sm text-slate-600 mt-1">
                Sebagai <span class="font-semibold capitalize">{{ request('role','-') }}</span>
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <input type="hidden" name="role" value="{{ request('role') }}">

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email"
                              class="block mt-1 w-full"
                              type="email"
                              name="email"
                              :value="old('email')"
                              placeholder="admin@example.com"
                              required
                              autofocus
                              autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input id="password"
                              class="block mt-1 w-full"
                              type="password"
                              name="password"
                              placeholder="••••••••"
                              required
                              autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me"
                           type="checkbox"
                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                           name="remember">
                    <span class="ml-2 text-sm text-slate-600">{{ __('Remember me') }}</span>
                </label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between mt-6">
                @if (Route::has('password.request'))
                    <a class="text-sm text-slate-600 hover:text-slate-900 underline"
                       href="{{ route('password.request') }}">
                        {{ __('Lupa password?') }}
                    </a>
                @endif

                @php
                    $role = request('role');
                    $btnColor = $role === 'pkk' ? 'bg-pink-600 hover:bg-pink-700' : 'bg-indigo-600 hover:bg-indigo-700';
                @endphp
                <button class="{{ $btnColor }} text-white rounded-lg px-4 py-2 transition">
                    {{ __('Log in') }}
                </button>
            </div>

            <!-- Kembali ke portal -->
            <div class="text-center mt-6 text-sm text-slate-600">
                <a href="{{ url('/') }}" class="underline hover:text-slate-900">← Kembali ke portal</a>
            </div>
        </form>
    </div>
</section>

<!-- ===== FOOTER (sama dengan portal) ===== -->
<footer class="bg-slate-800 text-slate-200 py-10">
    <div class="max-w-7xl mx-auto px-6 text-center text-sm">
        © {{ date('Y') }} Kerobokan Data. Dibuat dengan Laravel & Tailwind CSS.
    </div>
</footer>

</body>
</html>