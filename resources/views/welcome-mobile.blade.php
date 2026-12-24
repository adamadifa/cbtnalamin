<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">

    @php
        $siteTitle = \App\Models\Setting::getValue('site_title', 'Lulus SNBT');
        $siteLogo = \App\Models\Setting::getValue('site_logo');
        $contactWa = \App\Models\Setting::getValue('contact_whatsapp', '6281234567890');
        $adminEmail = \App\Models\Setting::getValue('admin_email', 'admin@cbt.test');
        $titleParts = explode(' ', $siteTitle, 2);
    @endphp

    <title>{{ $siteTitle }} — Platform Ujian Online</title>
    <meta name="description" content="Simulasi CBT terukur, analisis nilai, pembahasan lengkap, dan sertifikat hasil untuk persiapan SNBT Anda.">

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
            -webkit-tap-highlight-color: transparent;
        }
        .font-serif-display {
            font-family: 'Lora', Georgia, serif;
        }
        .font-mono-code {
            font-family: 'JetBrains Mono', monospace;
        }
        .bg-subtle-paper {
            background-color: #F8F9F6;
            background-image: radial-gradient(rgba(27, 77, 62, 0.05) 1px, transparent 1px);
            background-size: 24px 24px;
        }
        .bg-islamic-hero {
            background-color: #1B4D3E;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='56' viewBox='0 0 64 64'%3E%3Cg fill='none' stroke='%23DFCEBA' stroke-opacity='0.075' stroke-width='0.8'%3E%3Cpath d='M32 4l8 8h12v12l8 8-8 8v12H40l-8 8-8-8H12V40l-8-8 8-8V12h12z'/%3E%3Ccircle cx='32' cy='32' r='9'/%3E%3Cpath d='M0 0l12 12M64 0L52 12M0 64l12-12M64 64L52 52'/%3E%3C/g%3E%3C/svg%3E");
        }
        .bg-islamic-footer {
            background-color: #133429;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='56' viewBox='0 0 64 64'%3E%3Cg fill='none' stroke='%23DFCEBA' stroke-opacity='0.05' stroke-width='0.8'%3E%3Cpath d='M32 4l8 8h12v12l8 8-8 8v12H40l-8 8-8-8H12V40l-8-8 8-8V12h12z'/%3E%3Ccircle cx='32' cy='32' r='9'/%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-subtle-paper antialiased selection:bg-[#1B4D3E] selection:text-[#F8F9F6] min-h-screen flex flex-col justify-between">

    {{-- Mobile Header --}}
    <header class="sticky top-0 z-50 bg-[#F8F9F6]/95 backdrop-blur-md border-b border-[#E2E8E3] px-4 py-3 flex items-center justify-between">
        <a href="/" class="flex items-center gap-2.5">
            @if($siteLogo)
                <img src="{{ asset('storage/' . $siteLogo) }}" alt="Logo {{ $siteTitle }}" class="w-8 h-8 rounded-lg object-contain bg-white p-0.5 border border-[#E2E8E3]">
            @else
                <div class="w-8 h-8 rounded-lg bg-[#1B4D3E] flex items-center justify-center text-[#F8F9F6] font-serif-display font-semibold text-sm">
                    {{ substr($siteTitle, 0, 1) }}
                </div>
            @endif
            <span class="text-sm font-bold text-[#1A2420] tracking-tight">
                {{ $titleParts[0] }}@if(isset($titleParts[1])) <span class="text-[#1B4D3E]">{{ $titleParts[1] }}</span>@endif
            </span>
        </a>

        <div>
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="px-3.5 py-2 bg-[#1B4D3E] hover:bg-[#143B2F] text-[#F8F9F6] rounded-lg text-xs font-semibold transition-colors">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-3.5 py-2 bg-[#1B4D3E] hover:bg-[#143B2F] text-[#F8F9F6] rounded-lg text-xs font-semibold transition-colors">
                        Masuk
                    </a>
                @endauth
            @endif
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-grow space-y-8 pb-8">

        {{-- Hero Section --}}
        <section class="bg-islamic-hero text-[#F8F9F6] px-4 py-10 border-b border-[#143B2F] relative overflow-hidden">
            <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#C9B07E]/35 to-transparent"></div>
            <div class="text-center space-y-5 max-w-md mx-auto relative">
                <div class="inline-flex items-center gap-2 px-3 py-1 bg-[#143B2F]/90 border border-[#C9B07E]/30 rounded-md">
                    <svg class="w-3 h-3 text-[#C9B07E] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <rect x="5" y="5" width="14" height="14" />
                        <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" />
                    </svg>
                    <span class="text-[11px] font-semibold text-[#DCE8E2] tracking-wide">Simulasi CBT &amp; Evaluasi</span>
                </div>

                <h1 class="text-3xl font-bold text-[#F8F9F6] tracking-tight leading-snug">
                    Persiapan Terukur Menuju
                    <span class="font-bold text-[#DFCEBA] block mt-0.5">
                        Perguruan Tinggi Impian
                    </span>
                </h1>

                <p class="text-[#C8DBD2] text-xs leading-relaxed">
                    Latih ketenangan dan ketepatan menjawab soal melalui sistem Computer Based Test (CBT) yang terstruktur, lengkap dengan analisis radar nilai dan sertifikat hasil.
                </p>

                <div class="flex flex-col gap-2.5 pt-1 max-w-xs mx-auto">
                    @auth
                        <a href="{{ url('/dashboard') }}"
                           class="w-full py-3 bg-[#F8F9F6] text-[#1B4D3E] rounded-lg text-xs font-semibold active:scale-[0.99] transition-transform text-center">
                            Mulai Simulasi Ujian
                        </a>
                    @else
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                               class="w-full py-3 bg-[#F8F9F6] text-[#1B4D3E] rounded-lg text-xs font-semibold active:scale-[0.99] transition-transform text-center">
                                Daftar Sekarang
                            </a>
                        @endif
                        <a href="{{ route('login') }}"
                           class="w-full py-3 bg-transparent border border-[#35735F] text-[#F8F9F6] rounded-lg text-xs font-semibold active:scale-[0.99] transition-transform text-center">
                            Masuk Portal Peserta
                        </a>
                    @endauth
                </div>
            </div>
        </section>

        {{-- Mobile Architectural Exam Preview --}}
        <section class="mx-4 max-w-sm sm:mx-auto bg-white rounded-xl border border-[#DCE3DD] shadow-sm overflow-hidden">
            <div class="px-4 py-2.5 bg-[#13362B] text-[#F8F9F6] flex items-center justify-between border-b border-[#C9B07E]/30">
                <div class="flex items-center gap-2">
                    <svg class="w-3 h-3 text-[#C9B07E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <rect x="5" y="5" width="14" height="14" />
                        <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" />
                    </svg>
                    <span class="text-[11px] font-semibold">Lembar Simulasi CBT</span>
                </div>
                <span class="font-mono-code text-[11px] bg-white/10 px-2 py-0.5 rounded text-[#E8EFEA]">00:18:45</span>
            </div>

            <div class="p-4 space-y-3.5">
                <div class="flex items-center justify-between border-b border-[#EDF1EE] pb-2.5">
                    <div>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-[#64736B]">Subtest Aktif</span>
                        <p class="text-xs font-bold text-[#1A2420]">Penalaran Kuantitatif</p>
                    </div>
                    <span class="text-[10px] font-semibold text-[#1B4D3E] bg-[#EDF2EE] px-2 py-0.5 rounded">Soal 04</span>
                </div>

                <div class="space-y-1.5">
                    <div class="h-2 w-full bg-[#EFF3F0] rounded"></div>
                    <div class="h-2 w-4/5 bg-[#EFF3F0] rounded"></div>
                </div>

                <div class="space-y-1.5">
                    <div class="flex items-center gap-2.5 p-2 rounded-lg border border-[#E6ECE7] bg-[#FAFBF9]">
                        <span class="w-5 h-5 rounded text-[10px] font-semibold flex items-center justify-center bg-white border border-[#D7E0D9] text-[#52605A]">A</span>
                        <div class="h-1.5 w-1/2 bg-[#E6ECE7] rounded"></div>
                    </div>
                    <div class="flex items-center gap-2.5 p-2 rounded-lg border border-[#1B4D3E] bg-[#EDF2EE]/70">
                        <span class="w-5 h-5 rounded text-[10px] font-semibold flex items-center justify-center bg-[#1B4D3E] text-white">B</span>
                        <div class="h-1.5 w-2/3 bg-[#C3D4C9] rounded"></div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Ornamental Divider --}}
        <div class="mx-4 flex items-center gap-3">
            <div class="h-px flex-grow bg-gradient-to-r from-transparent via-[#D4DDD7] to-[#D4DDD7]"></div>
            <svg class="w-3.5 h-3.5 text-[#B5945B] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <rect x="5" y="5" width="14" height="14" />
                <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" />
            </svg>
            <div class="h-px flex-grow bg-gradient-to-l from-transparent via-[#D4DDD7] to-[#D4DDD7]"></div>
        </div>

        {{-- Features Mobile --}}
        <section class="mx-4 max-w-md sm:mx-auto bg-white border border-[#E2E8E3] rounded-xl p-5 space-y-5">
            <div class="space-y-1 border-b border-[#EDF1EE] pb-3.5">
                <div class="inline-flex items-center gap-1.5">
                    <svg class="w-3 h-3 text-[#B5945B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="5" y="5" width="14" height="14" />
                        <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" />
                    </svg>
                    <span class="text-[10px] font-semibold uppercase tracking-widest text-[#1B4D3E]">Keunggulan Platform</span>
                </div>
                <h2 class="text-lg font-bold text-[#151F1B] tracking-tight">Kedisiplinan &amp; Evaluasi</h2>
            </div>

            <div class="space-y-3">
                <div class="flex items-start gap-3 p-3.5 bg-[#FAFBF9] rounded-lg border border-[#E2E8E3]">
                    <div class="w-8 h-8 bg-[#EDF2EE] text-[#1B4D3E] rounded-lg flex items-center justify-center shrink-0 border border-[#D7E2DA]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-[#1A2420]">Manajemen Subtest Ketat</h3>
                        <p class="text-[#52605A] text-[11px] leading-relaxed mt-0.5">Batasan durasi per subtest disesuaikan dengan standar ujian nasional.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-3.5 bg-[#FAFBF9] rounded-lg border border-[#E2E8E3]">
                    <div class="w-8 h-8 bg-[#EDF2EE] text-[#1B4D3E] rounded-lg flex items-center justify-center shrink-0 border border-[#D7E2DA]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-[#1A2420]">Analisis &amp; Pembahasan</h3>
                        <p class="text-[#52605A] text-[11px] leading-relaxed mt-0.5">Grafik radar kompetensi serta evaluasi benar/salah tiap materi uji.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3 p-3.5 bg-[#FAFBF9] rounded-lg border border-[#E2E8E3]">
                    <div class="w-8 h-8 bg-[#EDF2EE] text-[#1B4D3E] rounded-lg flex items-center justify-center shrink-0 border border-[#D7E2DA]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-xs font-bold text-[#1A2420]">Pengawasan Terpadu</h3>
                        <p class="text-[#52605A] text-[11px] leading-relaxed mt-0.5">Deteksi perpindahan tab otomatis untuk menjaga integritas ujian.</p>
                    </div>
                </div>
            </div>
        </section>

    </main>

    {{-- Mobile Footer --}}
    <footer class="bg-islamic-footer text-[#E9EFEA] border-t border-[#1E4A3B] p-6 space-y-5 relative">
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#C9B07E]/30 to-transparent"></div>
        <div class="space-y-2.5">
            <a href="/" class="flex items-center gap-2.5">
                @if($siteLogo)
                    <img src="{{ asset('storage/' . $siteLogo) }}" alt="Logo {{ $siteTitle }}" class="w-7 h-7 rounded-lg object-contain bg-white/10 p-0.5">
                @else
                    <div class="w-7 h-7 rounded-lg bg-[#1F5644] border border-[#2D6E59] flex items-center justify-center text-[#F8F9F6] font-serif-display font-semibold text-xs">
                        {{ substr($siteTitle, 0, 1) }}
                    </div>
                @endif
                <span class="text-sm font-bold text-white tracking-tight">
                    {{ $siteTitle }}
                </span>
            </a>
            <p class="text-[#A9C0B5] text-[11px] leading-relaxed">
                Platform evaluasi dan simulasi CBT menuju Perguruan Tinggi Negeri impian.
            </p>
        </div>

        <div class="border-t border-[#1E4A3B] pt-4 space-y-2 text-[11px] text-[#B9CCC3]">
            <div class="flex items-center gap-2">
                <svg class="w-3.5 h-3.5 text-[#C9B07E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
                <span>{{ $adminEmail }}</span>
            </div>
            <div class="flex items-center gap-2">
                <svg class="w-3.5 h-3.5 text-[#C9B07E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                </svg>
                <span>+{{ $contactWa }}</span>
            </div>
        </div>

        <div class="border-t border-[#1E4A3B] pt-4 text-center text-[10px] text-[#88A397]">
            <p>&copy; {{ date('Y') }} {{ $siteTitle }}.</p>
        </div>
    </footer>

</body>
</html>
