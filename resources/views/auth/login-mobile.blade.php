<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $siteTitle = \App\Models\Setting::getValue('site_title', 'Lulus SNBT');
        $siteLogo = \App\Models\Setting::getValue('site_logo');
    @endphp

    <title>{{ $siteTitle }} — Masuk Portal</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8F9F6;
            color: #1A2420;
            -webkit-tap-highlight-color: transparent;
        }
        .font-serif-display {
            font-family: 'Lora', Georgia, serif;
        }
        .bg-subtle-paper {
            background-color: #F8F9F6;
            background-image: radial-gradient(rgba(27, 77, 62, 0.05) 1px, transparent 1px);
            background-size: 24px 24px;
        }
        .bg-islamic-hero {
            background-color: #1B4D3E;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='56' viewBox='0 0 64 64'%3E%3Cg fill='none' stroke='%23DFCEBA' stroke-opacity='0.08' stroke-width='0.8'%3E%3Cpath d='M32 4l8 8h12v12l8 8-8 8v12H40l-8 8-8-8H12V40l-8-8 8-8V12h12z'/%3E%3Ccircle cx='32' cy='32' r='9'/%3E%3Cpath d='M0 0l12 12M64 0L52 12M0 64l12-12M64 64L52 52'/%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-subtle-paper antialiased selection:bg-[#1B4D3E] selection:text-[#F8F9F6] min-h-screen flex flex-col justify-between">

    {{-- Top Pesantren Green Banner --}}
    <header class="bg-islamic-hero text-[#F8F9F6] px-4 pt-4 pb-8 border-b border-[#143B2F] relative">
        <div class="flex items-center justify-between mb-6">
            <a href="/" class="w-9 h-9 rounded-lg bg-[#143B2F]/90 border border-[#C9B07E]/30 flex items-center justify-center text-[#F8F9F6] active:scale-95 transition-transform" aria-label="Kembali">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
            <div class="inline-flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5 text-[#C9B07E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <rect x="5" y="5" width="14" height="14" />
                    <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" />
                </svg>
                <span class="text-xs font-semibold tracking-wide text-[#DCE8E2]">Portal Peserta</span>
            </div>
            <div class="w-9"></div>
        </div>

        <div class="text-center space-y-3 max-w-sm mx-auto">
            <div class="inline-flex justify-center">
                @if($siteLogo)
                    <img src="{{ asset('storage/' . $siteLogo) }}" alt="Logo {{ $siteTitle }}" class="w-14 h-14 rounded-xl object-contain bg-white/95 p-1 border border-[#C9B07E]/40">
                @else
                    <div class="w-14 h-14 rounded-xl bg-[#143B2F] border border-[#C9B07E]/40 flex items-center justify-center text-[#F8F9F6] font-serif-display font-semibold text-2xl">
                        {{ substr($siteTitle, 0, 1) }}
                    </div>
                @endif
            </div>
            <div class="space-y-1">
                <h1 class="text-xl font-bold text-[#F8F9F6] tracking-tight">
                    Selamat Datang di <span class="font-bold text-[#DFCEBA]">{{ $siteTitle }}</span>
                </h1>
                <p class="text-[#C8DBD2] text-xs">Masuk untuk memulai simulasi &amp; melihat evaluasi nilai.</p>
            </div>
        </div>
    </header>

    {{-- Main Container --}}
    <main class="flex-grow px-4 py-7 flex flex-col justify-center max-w-md mx-auto w-full">
        <div class="bg-white rounded-xl border border-[#DCE3DD] shadow-sm p-6 space-y-5">
            {{-- Session Status --}}
            <x-auth-session-status class="mb-2" :status="session('status')" />

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <!-- Email Address -->
                <div class="space-y-1.5">
                    <label for="email" class="block text-[11px] font-semibold text-[#415049] uppercase tracking-wider">Alamat Email</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#7A8A82] pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </span>
                        <input id="email"
                               class="w-full pl-10 pr-4 py-3 bg-[#FAFBF9] border border-[#DCE3DD] focus:border-[#1B4D3E] focus:bg-white focus:ring-2 focus:ring-[#1B4D3E]/15 rounded-lg transition-all text-[#1A2420] placeholder-[#94A39C] text-xs focus:outline-none"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="username"
                               placeholder="nama@email.com" />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <!-- Password -->
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-[11px] font-semibold text-[#415049] uppercase tracking-wider">Kata Sandi</label>
                        @if (Route::has('password.request'))
                            <a class="text-[11px] font-semibold text-[#1B4D3E] hover:text-[#143B2F]" href="{{ route('password.request') }}">
                                Lupa kata sandi?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#7A8A82] pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </span>
                        <input id="password"
                               class="w-full pl-10 pr-10 py-3 bg-[#FAFBF9] border border-[#DCE3DD] focus:border-[#1B4D3E] focus:bg-white focus:ring-2 focus:ring-[#1B4D3E]/15 rounded-lg transition-all text-[#1A2420] placeholder-[#94A39C] text-xs focus:outline-none"
                               type="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="••••••••" />
                        <button type="button" onclick="togglePasswordVisibility('password', this)" class="absolute inset-y-0 right-0 flex items-center pr-3 text-[#7A8A82] hover:text-[#1B4D3E] transition-colors" aria-label="Tampilkan kata sandi">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <!-- Remember Me -->
                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-[#C5D1C8] text-[#1B4D3E] shadow-sm focus:ring-[#1B4D3E] w-4 h-4" name="remember">
                    <label for="remember_me" class="ms-2 text-xs text-[#52605A] font-medium select-none">Ingat saya di perangkat ini</label>
                </div>

                <div class="pt-1">
                    <button type="submit" class="w-full py-3.5 bg-[#1B4D3E] hover:bg-[#143B2F] text-[#F8F9F6] font-semibold rounded-lg transition-colors active:scale-[0.99] text-xs tracking-wide">
                        Masuk Sekarang
                    </button>
                </div>

                @if (Route::has('register'))
                    <div class="text-center pt-3 border-t border-[#EDF1EE]">
                        <p class="text-xs text-[#52605A]">
                            Belum memiliki akun?
                            <a class="text-[#1B4D3E] hover:text-[#143B2F] font-semibold hover:underline" href="{{ route('register') }}">
                                Daftar Sekarang
                            </a>
                        </p>
                    </div>
                @endif
            </form>
        </div>
    </main>

    {{-- Simple Copyright Footer --}}
    <footer class="py-5 text-center text-[11px] text-[#64736B]">
        &copy; {{ date('Y') }} {{ $siteTitle }}.
    </footer>

    <script>
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.classList.toggle('text-[#1B4D3E]', isPassword);
        }
    </script>
</body>
</html>
