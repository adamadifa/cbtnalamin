<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $siteTitle = \App\Models\Setting::getValue('site_title', 'Lulus SNBT');
        $siteLogo = \App\Models\Setting::getValue('site_logo');
        $titleParts = explode(' ', $siteTitle, 2);
    @endphp

    <title>{{ $siteTitle }} — Pendaftaran Akun</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8F9F6;
            color: #1A2420;
        }
        .bg-subtle-paper {
            background-color: #F8F9F6;
            background-image: radial-gradient(rgba(27, 77, 62, 0.055) 1px, transparent 1px);
            background-size: 28px 28px;
        }
        .bg-islamic-hero {
            background-color: #1B4D3E;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 64 64'%3E%3Cg fill='none' stroke='%23DFCEBA' stroke-opacity='0.08' stroke-width='0.8'%3E%3Cpath d='M32 4l8 8h12v12l8 8-8 8v12H40l-8 8-8-8H12V40l-8-8 8-8V12h12z'/%3E%3Ccircle cx='32' cy='32' r='9'/%3E%3Cpath d='M0 0l12 12M64 0L52 12M0 64l12-12M64 64L52 52'/%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-subtle-paper antialiased selection:bg-[#1B4D3E] selection:text-[#F8F9F6] min-h-screen flex items-center justify-center p-4 md:p-8">

    <div class="w-full max-w-5xl bg-white rounded-2xl border border-[#DCE3DD] shadow-[0_20px_50px_-15px_rgba(27,77,62,0.12)] overflow-hidden grid grid-cols-1 md:grid-cols-12 min-h-[640px]">
        {{-- Left Side: Pesantren Green & Islamic Geometric Branding --}}
        <div class="md:col-span-5 bg-islamic-hero text-[#F8F9F6] p-8 md:p-11 flex flex-col justify-between relative border-b md:border-b-0 md:border-r border-[#143B2F]">
            <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#C9B07E]/40 to-transparent"></div>

            {{-- Logo --}}
            <a href="/" class="flex items-center gap-3 w-fit group">
                @if($siteLogo)
                    <img src="{{ asset('storage/' . $siteLogo) }}" alt="Logo {{ $siteTitle }}" class="w-10 h-10 rounded-lg object-contain bg-white/95 p-1 border border-[#C9B07E]/30">
                @else
                    <div class="w-10 h-10 rounded-lg bg-[#143B2F] border border-[#C9B07E]/40 flex items-center justify-center text-[#F8F9F6] font-bold text-xl">
                        {{ substr($siteTitle, 0, 1) }}
                    </div>
                @endif
                <div class="flex flex-col">
                    <span class="text-base font-bold text-white tracking-tight leading-none">
                        {{ $titleParts[0] }}@if(isset($titleParts[1])) <span class="text-[#DFCEBA]">{{ $titleParts[1] }}</span>@endif
                    </span>
                    <span class="text-[11px] font-medium text-[#B9D0C5] tracking-wide mt-1">Portal Peserta CBT</span>
                </div>
            </a>

            {{-- Headline & Benefits --}}
            <div class="my-8 md:my-auto space-y-5">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-[#143B2F]/90 border border-[#C9B07E]/30 rounded-md">
                    <svg class="w-3.5 h-3.5 text-[#C9B07E] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <rect x="5" y="5" width="14" height="14" />
                        <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" />
                    </svg>
                    <span class="text-[11px] font-semibold text-[#DCE8E2] tracking-wide">Pendaftaran Peserta Baru</span>
                </div>

                <h1 class="text-3xl lg:text-4xl font-bold tracking-tight leading-[1.2] text-[#F8F9F6]">
                    Mulai Perjalanan Menuju
                    <span class="font-bold text-[#DFCEBA] block mt-1">
                        Perguruan Tinggi Impian
                    </span>
                </h1>

                <p class="text-[#C8DBD2] text-sm leading-relaxed">
                    Daftarkan akun Anda untuk mengikuti simulasi UTBK-SNBT secara terstruktur dan terukur.
                </p>

                <ul class="space-y-2.5 pt-2 text-xs text-[#DCE8E2]">
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-[#C9B07E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Simulasi CBT berstandar waktu subtest SNBT</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-[#C9B07E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Analisis nilai, radar akurasi &amp; pembahasan</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-[#C9B07E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>Sertifikat hasil evaluasi secara instan</span>
                    </li>
                </ul>
            </div>

            {{-- Bottom Ornamental Footer --}}
            <div class="pt-5 border-t border-[#26604E] flex items-center justify-between text-xs text-[#A9C0B5]">
                <span>Ikhtiar terukur, hasil optimal.</span>
                <svg class="w-4 h-4 text-[#C9B07E]/80 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="5" y="5" width="14" height="14" />
                    <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" />
                </svg>
            </div>
        </div>

        {{-- Right Side: Register Form --}}
        <div class="md:col-span-7 p-8 md:p-12 lg:p-14 flex flex-col justify-center bg-white">
            <div class="max-w-md w-full mx-auto space-y-6">
                <div class="flex items-center justify-between">
                    <a href="/" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#64736B] hover:text-[#1B4D3E] transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Kembali ke Beranda
                    </a>
                    <span class="text-[11px] font-medium text-[#B5945B] tracking-wide">Registrasi Akun</span>
                </div>

                <div class="space-y-1.5">
                    <h2 class="text-2xl md:text-3xl font-bold text-[#151F1B] tracking-tight">Buat Akun Baru</h2>
                    <p class="text-sm text-[#52605A]">Lengkapi data diri Anda untuk mulai mengikuti simulasi.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <!-- Name -->
                    <div class="space-y-1.5">
                        <label for="name" class="block text-xs font-semibold text-[#415049] uppercase tracking-wider">Nama Lengkap</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#7A8A82] pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </span>
                            <input id="name"
                                   class="w-full pl-10 pr-4 py-3 bg-[#FAFBF9] border border-[#DCE3DD] focus:border-[#1B4D3E] focus:bg-white focus:ring-2 focus:ring-[#1B4D3E]/15 rounded-lg transition-all text-[#1A2420] placeholder-[#94A39C] text-sm focus:outline-none"
                                   type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required
                                   autofocus
                                   autocomplete="name"
                                   placeholder="Masukkan nama lengkap" />
                        </div>
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <!-- Asal Sekolah -->
                    <div class="space-y-1.5">
                        <label for="school" class="block text-xs font-semibold text-[#415049] uppercase tracking-wider">Asal Sekolah</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#7A8A82] pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                </svg>
                            </span>
                            <input id="school"
                                   class="w-full pl-10 pr-4 py-3 bg-[#FAFBF9] border border-[#DCE3DD] focus:border-[#1B4D3E] focus:bg-white focus:ring-2 focus:ring-[#1B4D3E]/15 rounded-lg transition-all text-[#1A2420] placeholder-[#94A39C] text-sm focus:outline-none"
                                   type="text"
                                   name="school"
                                   value="{{ old('school') }}"
                                   required
                                   placeholder="Contoh: SMAN 1 / MA Unggulan" />
                        </div>
                        <x-input-error :messages="$errors->get('school')" class="mt-1" />
                    </div>

                    <!-- Email Address -->
                    <div class="space-y-1.5">
                        <label for="email" class="block text-xs font-semibold text-[#415049] uppercase tracking-wider">Alamat Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#7A8A82] pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </span>
                            <input id="email"
                                   class="w-full pl-10 pr-4 py-3 bg-[#FAFBF9] border border-[#DCE3DD] focus:border-[#1B4D3E] focus:bg-white focus:ring-2 focus:ring-[#1B4D3E]/15 rounded-lg transition-all text-[#1A2420] placeholder-[#94A39C] text-sm focus:outline-none"
                                   type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   autocomplete="username"
                                   placeholder="nama@email.com" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <!-- Passwords Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5">
                        <!-- Password -->
                        <div class="space-y-1.5">
                            <label for="password" class="block text-xs font-semibold text-[#415049] uppercase tracking-wider">Kata Sandi</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#7A8A82] pointer-events-none">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                    </svg>
                                </span>
                                <input id="password"
                                       class="w-full pl-10 pr-10 py-3 bg-[#FAFBF9] border border-[#DCE3DD] focus:border-[#1B4D3E] focus:bg-white focus:ring-2 focus:ring-[#1B4D3E]/15 rounded-lg transition-all text-[#1A2420] placeholder-[#94A39C] text-sm focus:outline-none"
                                       type="password"
                                       name="password"
                                       required
                                       autocomplete="new-password"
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

                        <!-- Confirm Password -->
                        <div class="space-y-1.5">
                            <label for="password_confirmation" class="block text-xs font-semibold text-[#415049] uppercase tracking-wider">Konfirmasi Sandi</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-[#7A8A82] pointer-events-none">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                    </svg>
                                </span>
                                <input id="password_confirmation"
                                       class="w-full pl-10 pr-10 py-3 bg-[#FAFBF9] border border-[#DCE3DD] focus:border-[#1B4D3E] focus:bg-white focus:ring-2 focus:ring-[#1B4D3E]/15 rounded-lg transition-all text-[#1A2420] placeholder-[#94A39C] text-sm focus:outline-none"
                                       type="password"
                                       name="password_confirmation"
                                       required
                                       autocomplete="new-password"
                                       placeholder="••••••••" />
                                <button type="button" onclick="togglePasswordVisibility('password_confirmation', this)" class="absolute inset-y-0 right-0 flex items-center pr-3 text-[#7A8A82] hover:text-[#1B4D3E] transition-colors" aria-label="Tampilkan konfirmasi kata sandi">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-3.5 bg-[#1B4D3E] hover:bg-[#143B2F] text-[#F8F9F6] font-semibold rounded-lg transition-colors text-sm tracking-wide">
                            Daftar Sekarang
                        </button>
                    </div>

                    <div class="text-center pt-3 border-t border-[#EDF1EE]">
                        <p class="text-sm text-[#52605A]">
                            Sudah memiliki akun?
                            <a class="text-[#1B4D3E] hover:text-[#143B2F] font-semibold hover:underline" href="{{ route('login') }}">
                                Masuk di sini
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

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
