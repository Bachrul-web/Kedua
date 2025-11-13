<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login – Kerobokan Data</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html,body{height:100%}
        body{
            background:linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display:flex;align-items:center;justify-content:center;
            margin:0;padding:0;
        }
        .glass{
            background:rgba(255,255,255,.80);
            backdrop-filter:blur(12px);
            -webkit-backdrop-filter:blur(12px);
            border-radius:1.25rem;        /* rounded-2xl */
            box-shadow:0 10px 25px rgba(0,0,0,.15);
            padding:2.5rem;               /* p-10 */
            width:100%;
            max-width:420px;
        }
    </style>
</head>
<body>
    <div class="glass">
        <!-- Logo / Judul -->
        <div class="text-center mb-6">
            <a href="/">
                <svg class="h-12 w-12 text-indigo-600 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </a>
            <h2 class="mt-3 text-2xl font-bold text-gray-800">Masuk ke Akun</h2>
            <p class="text-sm text-gray-600 mt-1">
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
                    <span class="ml-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
                </label>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between mt-6">
                @if (Route::has('password.request'))
                    <a class="text-sm text-gray-600 hover:text-gray-900 underline"
                       href="{{ route('password.request') }}">
                        {{ __('Lupa password?') }}
                    </a>
                @endif

                @php
                    $role = request('role');
                    $btnColor = $role === 'pkk' ? 'bg-pink-600 hover:bg-pink-700' : 'bg-indigo-600 hover:bg-indigo-700';
                @endphp
                <button class="{{ $btnColor }} text-black rounded-lg px-4 py-2 transition">
                    {{ __('Log in') }}
                </button>
            </div>

            <!-- Kembali ke portal -->
            <div class="text-center mt-6 text-sm text-gray-600">
                <a href="{{ url('/') }}" class="underline hover:text-gray-900">
                    ← Kembali ke portal
                </a>
            </div>
        </form>
    </div>
</body>
</html>