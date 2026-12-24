<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @php
        $siteTitle = \App\Models\Setting::getValue('site_title', 'Lulus SNBT');
        $siteLogo = \App\Models\Setting::getValue('site_logo');
        $contactWa = \App\Models\Setting::getValue('contact_whatsapp', '6281234567890');
        $adminEmail = \App\Models\Setting::getValue('admin_email', 'admin@cbt.test');
        $titleParts = explode(' ', $siteTitle, 2);
    @endphp

    <title>{{ $siteTitle }} — Platform Ujian Online Terpercaya</title>
    <meta name="description" content="Persiapkan diri Anda menghadapi SNBT dan ujian masuk perguruan tinggi dengan simulasi CBT terukur, analisis nilai, pembahasan lengkap, dan sertifikat hasil.">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Lora:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8F9F6;
            color: #1A2420;
        }
        .font-serif-display {
            font-family: 'Lora', Georgia, serif;
        }
        .font-mono-code {
            font-family: 'JetBrains Mono', monospace;
        }
        .bg-subtle-paper {
            background-color: #F8F9F6;
            background-image: radial-gradient(rgba(27, 77, 62, 0.055) 1px, transparent 1px);
            background-size: 28px 28px;
        }
        .bg-islamic-hero {
            background-color: #1B4D3E;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 64 64'%3E%3Cg fill='none' stroke='%23DFCEBA' stroke-opacity='0.075' stroke-width='0.8'%3E%3Cpath d='M32 4l8 8h12v12l8 8-8 8v12H40l-8 8-8-8H12V40l-8-8 8-8V12h12z'/%3E%3Ccircle cx='32' cy='32' r='9'/%3E%3Cpath d='M0 0l12 12M64 0L52 12M0 64l12-12M64 64L52 52'/%3E%3C/g%3E%3C/svg%3E");
        }
        .bg-islamic-footer {
            background-color: #133429;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 64 64'%3E%3Cg fill='none' stroke='%23DFCEBA' stroke-opacity='0.05' stroke-width='0.8'%3E%3Cpath d='M32 4l8 8h12v12l8 8-8 8v12H40l-8 8-8-8H12V40l-8-8 8-8V12h12z'/%3E%3Ccircle cx='32' cy='32' r='9'/%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-subtle-paper antialiased selection:bg-[#1B4D3E] selection:text-[#F8F9F6] min-h-screen flex flex-col justify-between">

    {{-- Header / Navbar --}}
    <header class="sticky top-0 z-50 bg-[#F8F9F6]/90 backdrop-blur-md border-b border-[#E2E8E3]">
        <div class="max-w-6xl mx-auto px-6 h-20 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3.5 group">
                @if($siteLogo)
                    <img src="{{ asset('storage/' . $siteLogo) }}" alt="Logo {{ $siteTitle }}" class="w-10 h-10 rounded-lg object-contain bg-white p-1 border border-[#E2E8E3]">
                @else
                    <div class="w-10 h-10 rounded-lg bg-[#1B4D3E] flex items-center justify-center text-[#F8F9F6] font-serif-display font-semibold text-xl border border-[#143B2F]">
                        {{ substr($siteTitle, 0, 1) }}
                    </div>
                @endif
                <div class="flex flex-col">
                    <span class="text-base font-bold text-[#1A2420] tracking-tight leading-none">
                        {{ $titleParts[0] }}@if(isset($titleParts[1])) <span class="text-[#1B4D3E]">{{ $titleParts[1] }}</span>@endif
                    </span>
                    <span class="text-[11px] font-medium text-[#64736B] tracking-wide mt-1">Computer Based Test</span>
                </div>
            </a>

            <nav class="flex items-center gap-6">
                <a href="#keunggulan" class="hidden md:inline-block text-sm font-medium text-[#52605A] hover:text-[#1B4D3E] transition-colors">
                    Keunggulan
                </a>
                <a href="#alur-ujian" class="hidden md:inline-block text-sm font-medium text-[#52605A] hover:text-[#1B4D3E] transition-colors">
                    Alur Simulasi
                </a>

                <div class="h-4 w-px bg-[#DDE4DF] hidden md:block"></div>

                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="px-5 py-2.5 bg-[#1B4D3E] hover:bg-[#143B2F] text-[#F8F9F6] rounded-lg text-sm font-semibold transition-colors inline-flex items-center gap-2">
                            Dashboard
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-sm font-semibold text-[#1A2420] hover:text-[#1B4D3E] transition-colors">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="px-5 py-2.5 bg-[#1B4D3E] hover:bg-[#143B2F] text-[#F8F9F6] rounded-lg text-sm font-semibold transition-colors">
                                Daftar Akun
                            </a>
                        @endif
                    @endauth
                @endif
            </nav>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-grow">
        {{-- Hero Section --}}
        <section class="bg-islamic-hero text-[#F8F9F6] border-b border-[#143B2F] relative overflow-hidden">
            {{-- Subtle top & bottom gold hairline --}}
            <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#C9B07E]/35 to-transparent"></div>
            <div class="max-w-6xl mx-auto px-6 pt-16 pb-24 lg:pt-20 lg:pb-28 grid grid-cols-1 lg:grid-cols-12 gap-14 items-center relative">
                <div class="lg:col-span-7 space-y-7 text-center lg:text-left">
                    <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 bg-[#143B2F]/90 border border-[#C9B07E]/30 rounded-md">
                        {{-- Rub el Hizb (8-point Islamic star) --}}
                        <svg class="w-3.5 h-3.5 text-[#C9B07E] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                            <rect x="5" y="5" width="14" height="14" />
                            <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" />
                        </svg>
                        <span class="text-xs font-semibold text-[#DCE8E2] tracking-wide">Simulasi CBT &amp; Evaluasi Akademik</span>
                    </div>

                    <h1 class="text-4xl md:text-5xl lg:text-[52px] font-bold text-[#F8F9F6] tracking-tight leading-[1.15]">
                        Persiapan Terukur Menuju
                        <span class="font-bold text-[#DFCEBA] block mt-1">
                            Perguruan Tinggi Impian
                        </span>
                    </h1>

                    <p class="text-[#C8DBD2] text-base md:text-[17px] leading-relaxed max-w-xl mx-auto lg:mx-0">
                        Latih ketenangan dan ketepatan menjawab soal melalui sistem Computer Based Test (CBT) yang terstruktur. Dilengkapi manajemen waktu per subtest, pemantauan integritas ujian, analisis akurasi, serta sertifikat hasil.
                    </p>

                    <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3.5 pt-2">
                        @auth
                            <a href="{{ url('/dashboard') }}"
                               class="w-full sm:w-auto px-7 py-3.5 bg-[#F8F9F6] hover:bg-[#EAECE6] text-[#1B4D3E] rounded-lg text-sm font-semibold transition-colors text-center">
                                Mulai Simulasi Ujian
                            </a>
                        @else
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                   class="w-full sm:w-auto px-7 py-3.5 bg-[#F8F9F6] hover:bg-[#EAECE6] text-[#1B4D3E] rounded-lg text-sm font-semibold transition-colors text-center">
                                    Daftar Sekarang
                                </a>
                            @endif
                            <a href="{{ route('login') }}"
                               class="w-full sm:w-auto px-7 py-3.5 bg-transparent border border-[#35735F] text-[#F8F9F6] hover:bg-[#143B2F] rounded-lg text-sm font-semibold transition-colors text-center">
                                Masuk Portal Peserta
                            </a>
                        @endauth
                    </div>

                    <div class="pt-4 border-t border-[#26604E] flex flex-wrap items-center justify-center lg:justify-start gap-x-8 gap-y-3 text-xs text-[#B9D0C5]">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#C9B07E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Standar Waktu Subtest SNBT</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#C9B07E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Pembahasan &amp; Radar Nilai</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-[#C9B07E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span>Sertifikat Hasil Instan</span>
                        </div>
                    </div>
                </div>

                {{-- Architectural Exam Sheet Preview with Subtle Mihrab Frame --}}
                <div class="lg:col-span-5 relative">
                    {{-- Subtle geometric corner frame --}}
                    <div class="hidden sm:block absolute -inset-2.5 border border-[#C9B07E]/25 rounded-2xl pointer-events-none"></div>
                    <div class="bg-white rounded-xl border border-[#143B2F] shadow-[0_20px_50px_-15px_rgba(9,28,22,0.45)] overflow-hidden text-[#1A2420] relative">
                        {{-- Top Bar --}}
                        <div class="px-5 py-3.5 bg-[#13362B] text-[#F8F9F6] flex items-center justify-between border-b border-[#C9B07E]/30">
                            <div class="flex items-center gap-2.5">
                                <svg class="w-3.5 h-3.5 text-[#C9B07E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                                    <rect x="5" y="5" width="14" height="14" />
                                    <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" />
                                </svg>
                                <span class="text-xs font-semibold tracking-wide">Lembar Simulasi CBT</span>
                            </div>
                            <span class="font-mono-code text-xs bg-white/10 px-2.5 py-1 rounded text-[#E8EFEA]">
                                00:18:45
                            </span>
                        </div>

                        {{-- Body --}}
                        <div class="p-6 space-y-5">
                            <div class="flex items-center justify-between border-b border-[#EDF1EE] pb-3.5">
                                <div>
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-[#64736B]">Subtest Aktif</span>
                                    <p class="text-sm font-bold text-[#1A2420] mt-0.5">Penalaran Kuantitatif</p>
                                </div>
                                <span class="text-xs font-medium text-[#1B4D3E] bg-[#EDF2EE] px-2.5 py-1 rounded">
                                    Soal No. 04
                                </span>
                            </div>

                            {{-- Simulated Question Lines --}}
                            <div class="space-y-2.5">
                                <div class="h-2.5 w-full bg-[#EFF3F0] rounded"></div>
                                <div class="h-2.5 w-11/12 bg-[#EFF3F0] rounded"></div>
                                <div class="h-2.5 w-3/4 bg-[#EFF3F0] rounded"></div>
                            </div>

                            {{-- Simulated Answer Options --}}
                            <div class="space-y-2 pt-1">
                                <div class="flex items-center gap-3 p-2.5 rounded-lg border border-[#E6ECE7] bg-[#FAFBF9]">
                                    <span class="w-6 h-6 rounded text-xs font-semibold flex items-center justify-center bg-white border border-[#D7E0D9] text-[#52605A]">A</span>
                                    <div class="h-2 w-1/2 bg-[#E6ECE7] rounded"></div>
                                </div>
                                <div class="flex items-center gap-3 p-2.5 rounded-lg border border-[#1B4D3E] bg-[#EDF2EE]/70">
                                    <span class="w-6 h-6 rounded text-xs font-semibold flex items-center justify-center bg-[#1B4D3E] text-white">B</span>
                                    <div class="h-2 w-2/3 bg-[#C3D4C9] rounded"></div>
                                </div>
                                <div class="flex items-center gap-3 p-2.5 rounded-lg border border-[#E6ECE7] bg-[#FAFBF9]">
                                    <span class="w-6 h-6 rounded text-xs font-semibold flex items-center justify-center bg-white border border-[#D7E0D9] text-[#52605A]">C</span>
                                    <div class="h-2 w-2/5 bg-[#E6ECE7] rounded"></div>
                                </div>
                            </div>

                            {{-- Mini Question Navigation Grid --}}
                            <div class="pt-3 border-t border-[#EDF1EE] flex items-center justify-between">
                                <span class="text-[11px] font-medium text-[#64736B]">Navigasi Soal</span>
                                <div class="flex items-center gap-1.5 font-mono-code text-[11px]">
                                    <span class="w-6 h-6 rounded flex items-center justify-center bg-[#1B4D3E] text-white">1</span>
                                    <span class="w-6 h-6 rounded flex items-center justify-center bg-[#1B4D3E] text-white">2</span>
                                    <span class="w-6 h-6 rounded flex items-center justify-center bg-[#1B4D3E] text-white">3</span>
                                    <span class="w-6 h-6 rounded flex items-center justify-center border-2 border-[#1B4D3E] text-[#1B4D3E] font-semibold">4</span>
                                    <span class="w-6 h-6 rounded flex items-center justify-center bg-[#F1F4F1] text-[#64736B]">5</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Features Section --}}
        <section id="keunggulan" class="bg-white border-y border-[#E2E8E3] py-20">
            <div class="max-w-6xl mx-auto px-6 space-y-14">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 border-b border-[#EDF1EE] pb-8">
                    <div class="space-y-2 max-w-xl">
                        <div class="inline-flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-[#B5945B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <rect x="5" y="5" width="14" height="14" />
                                <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" />
                            </svg>
                            <span class="text-xs font-semibold uppercase tracking-widest text-[#1B4D3E]">Keunggulan Platform</span>
                        </div>
                        <h2 class="text-3xl font-bold text-[#151F1B] tracking-tight">
                            Dirancang untuk <span class="font-bold text-[#1B4D3E]">Kedisiplinan &amp; Evaluasi</span>
                        </h2>
                    </div>
                    <p class="text-[#52605A] text-sm max-w-md leading-relaxed">
                        Setiap komponen ujian disusun agar peserta terbiasa dengan ritme, tekanan waktu, dan standar evaluasi seleksi nasional.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    {{-- Feature 1 --}}
                    <div class="p-7 bg-[#FAFBF9] rounded-xl border border-[#E2E8E3] hover:border-[#1B4D3E]/40 transition-colors space-y-5">
                        <div class="flex items-center justify-between">
                            <div class="w-10 h-10 bg-[#EDF2EE] text-[#1B4D3E] rounded-lg flex items-center justify-center border border-[#D7E2DA]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <span class="font-mono-code text-xs font-semibold text-[#B5945B]">01</span>
                        </div>
                        <div class="space-y-2">
                            <h3 class="text-base font-bold text-[#1A2420]">Manajemen Subtest Ketat</h3>
                            <p class="text-[#52605A] text-sm leading-relaxed">
                                Durasi pengerjaan dibatasi secara mandiri untuk tiap subtest, melatih ketepatan strategi dan manajemen waktu seperti ujian SNBT sesungguhnya.
                            </p>
                        </div>
                    </div>

                    {{-- Feature 2 --}}
                    <div class="p-7 bg-[#FAFBF9] rounded-xl border border-[#E2E8E3] hover:border-[#1B4D3E]/40 transition-colors space-y-5">
                        <div class="flex items-center justify-between">
                            <div class="w-10 h-10 bg-[#EDF2EE] text-[#1B4D3E] rounded-lg flex items-center justify-center border border-[#D7E2DA]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <span class="font-mono-code text-xs font-semibold text-[#B5945B]">02</span>
                        </div>
                        <div class="space-y-2">
                            <h3 class="text-base font-bold text-[#1A2420]">Analisis Hasil &amp; Pembahasan</h3>
                            <p class="text-[#52605A] text-sm leading-relaxed">
                                Tinjau skor akurasi melalui grafik radar kompetensi, evaluasi jawaban benar/salah per butir soal, dan pelajari pembahasan lengkapnya.
                            </p>
                        </div>
                    </div>

                    {{-- Feature 3 --}}
                    <div class="p-7 bg-[#FAFBF9] rounded-xl border border-[#E2E8E3] hover:border-[#1B4D3E]/40 transition-colors space-y-5">
                        <div class="flex items-center justify-between">
                            <div class="w-10 h-10 bg-[#EDF2EE] text-[#1B4D3E] rounded-lg flex items-center justify-center border border-[#D7E2DA]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                            <span class="font-mono-code text-xs font-semibold text-[#B5945B]">03</span>
                        </div>
                        <div class="space-y-2">
                            <h3 class="text-base font-bold text-[#1A2420]">Sistem Anti-Curang Terpadu</h3>
                            <p class="text-[#52605A] text-sm leading-relaxed">
                                Mendeteksi perpindahan tab browser dan hilangnya fokus layar secara otomatis demi menjaga kejujuran dan integritas hasil tryout.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Ornamental Divider --}}
        <div class="max-w-6xl mx-auto px-6 pt-14 flex items-center gap-4">
            <div class="h-px flex-grow bg-gradient-to-r from-transparent via-[#D4DDD7] to-[#D4DDD7]"></div>
            <svg class="w-4 h-4 text-[#B5945B] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <rect x="5" y="5" width="14" height="14" />
                <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" />
                <circle cx="12" cy="12" r="2.2" />
            </svg>
            <div class="h-px flex-grow bg-gradient-to-l from-transparent via-[#D4DDD7] to-[#D4DDD7]"></div>
        </div>

        {{-- Alur Simulasi Section --}}
        <section id="alur-ujian" class="pt-10 pb-20">
            <div class="max-w-6xl mx-auto px-6">
                <div class="bg-[#EDF2EE] border border-[#D7E2DA] rounded-2xl p-8 md:p-12">
                    <div class="max-w-xl mb-10 space-y-2">
                        <span class="text-xs font-semibold uppercase tracking-widest text-[#1B4D3E]">Langkah Mudah</span>
                        <h2 class="text-2xl md:text-3xl font-bold text-[#151F1B] tracking-tight">Alur Mengikuti Simulasi</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        <div class="bg-white/80 rounded-xl p-5 border border-[#DCE5DE] space-y-2">
                            <span class="font-mono-code text-xs font-semibold text-[#1B4D3E]">Langkah 01</span>
                            <h3 class="text-sm font-bold text-[#1A2420]">Registrasi Akun</h3>
                            <p class="text-xs text-[#52605A] leading-relaxed">Buat akun peserta dan lengkapi target program studi pilihan Anda.</p>
                        </div>
                        <div class="bg-white/80 rounded-xl p-5 border border-[#DCE5DE] space-y-2">
                            <span class="font-mono-code text-xs font-semibold text-[#1B4D3E]">Langkah 02</span>
                            <h3 class="text-sm font-bold text-[#1A2420]">Pilih Sesi Ujian</h3>
                            <p class="text-xs text-[#52605A] leading-relaxed">Masuk ke dashboard dan pilih paket simulasi aktif yang tersedia.</p>
                        </div>
                        <div class="bg-white/80 rounded-xl p-5 border border-[#DCE5DE] space-y-2">
                            <span class="font-mono-code text-xs font-semibold text-[#1B4D3E]">Langkah 03</span>
                            <h3 class="text-sm font-bold text-[#1A2420]">Kerjakan Subtest</h3>
                            <p class="text-xs text-[#52605A] leading-relaxed">Selesaikan seluruh subtest secara berurutan sesuai batas waktu.</p>
                        </div>
                        <div class="bg-white/80 rounded-xl p-5 border border-[#DCE5DE] space-y-2">
                            <span class="font-mono-code text-xs font-semibold text-[#1B4D3E]">Langkah 04</span>
                            <h3 class="text-sm font-bold text-[#1A2420]">Evaluasi &amp; Sertifikat</h3>
                            <p class="text-xs text-[#52605A] leading-relaxed">Lihat skor, pelajari pembahasan, dan unduh sertifikat hasil.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="bg-islamic-footer text-[#E9EFEA] border-t border-[#1E4A3B] py-14 relative">
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#C9B07E]/30 to-transparent"></div>
        <div class="max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-12 gap-10">
            <div class="md:col-span-6 space-y-4">
                <a href="/" class="flex items-center gap-3">
                    @if($siteLogo)
                        <img src="{{ asset('storage/' . $siteLogo) }}" alt="Logo {{ $siteTitle }}" class="w-9 h-9 rounded-lg object-contain bg-white/10 p-1">
                    @else
                        <div class="w-9 h-9 rounded-lg bg-[#1F5644] border border-[#2D6E59] flex items-center justify-center text-[#F8F9F6] font-serif-display font-semibold text-lg">
                            {{ substr($siteTitle, 0, 1) }}
                        </div>
                    @endif
                    <span class="text-base font-bold text-white tracking-tight">
                        {{ $siteTitle }}
                    </span>
                </a>
                <p class="text-[#A9C0B5] text-xs max-w-sm leading-relaxed">
                    Platform evaluasi dan simulasi Computer Based Test untuk mempersiapkan kesiapan akademis menuju Perguruan Tinggi Negeri impian.
                </p>
            </div>

            <div class="md:col-span-3 space-y-3">
                <h4 class="text-xs font-semibold text-[#C9B07E] uppercase tracking-widest">Navigasi</h4>
                <ul class="space-y-2.5 text-xs text-[#B9CCC3]">
                    <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Masuk Portal</a></li>
                    @if (Route::has('register'))
                        <li><a href="{{ route('register') }}" class="hover:text-white transition-colors">Pendaftaran Akun</a></li>
                    @endif
                    <li><a href="#keunggulan" class="hover:text-white transition-colors">Keunggulan</a></li>
                </ul>
            </div>

            <div class="md:col-span-3 space-y-3">
                <h4 class="text-xs font-semibold text-[#C9B07E] uppercase tracking-widest">Hubungi Kami</h4>
                <ul class="space-y-2.5 text-xs text-[#B9CCC3]">
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-[#C9B07E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <span class="truncate">{{ $adminEmail }}</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <svg class="w-4 h-4 text-[#C9B07E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                        </svg>
                        <span>+{{ $contactWa }}</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="max-w-6xl mx-auto px-6 pt-8 mt-10 border-t border-[#1E4A3B] flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#88A397]">
            <p>&copy; {{ date('Y') }} {{ $siteTitle }}. Seluruh hak cipta dilindungi.</p>
            <p>Didesain untuk ketenangan &amp; fokus belajar.</p>
        </div>
    </footer>

</body>
</html>
