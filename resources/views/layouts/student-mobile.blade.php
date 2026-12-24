<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $siteTitle = \App\Models\Setting::getValue('site_title', 'Lulus SNBT');
        $siteLogo = \App\Models\Setting::getValue('site_logo');
        $titleParts = explode(' ', $siteTitle, 2);
    @endphp

    <title>{{ $siteTitle }} — Dashboard Siswa</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Lora:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- AlpineJS for interactive dropdowns/toggles -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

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
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='56' viewBox='0 0 64 64'%3E%3Cg fill='none' stroke='%23DFCEBA' stroke-opacity='0.08' stroke-width='0.8'%3E%3Cpath d='M32 4l8 8h12v12l8 8-8 8v12H40l-8 8-8-8H12V40l-8-8 8-8V12h12z'/%3E%3Ccircle cx='32' cy='32' r='9'/%3E%3Cpath d='M0 0l12 12M64 0L52 12M0 64l12-12M64 64L52 52'/%3E%3C/g%3E%3C/svg%3E");
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-subtle-paper antialiased selection:bg-[#1B4D3E] selection:text-[#F8F9F6]">
    <div class="min-h-screen flex flex-col pb-20">
        <!-- Top Compact Header -->
        <header class="sticky top-0 z-40 bg-[#F8F9F6]/95 backdrop-blur-md border-b border-[#E2E8E3] h-14 flex items-center px-4 justify-between">
            <a href="/" class="flex items-center gap-2.5">
                @if($siteLogo)
                    <img src="{{ asset('storage/' . $siteLogo) }}" alt="Logo {{ $siteTitle }}" class="w-7 h-7 rounded-lg object-contain bg-white p-0.5 border border-[#E2E8E3]">
                @else
                    <div class="w-7 h-7 bg-[#1B4D3E] rounded-lg flex items-center justify-center text-[#F8F9F6] font-serif-display font-semibold text-sm">
                        {{ substr($siteTitle, 0, 1) }}
                    </div>
                @endif
                <span class="font-bold text-sm text-[#1A2420] tracking-tight">
                    {{ $titleParts[0] }}@if(isset($titleParts[1])) <span class="text-[#1B4D3E]">{{ $titleParts[1] }}</span>@endif
                </span>
            </a>

            <!-- Profile and Logout Options -->
            <div class="flex items-center gap-3" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center focus:outline-none transition-transform active:scale-95">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=1B4D3E&color=F8F9F6&bold=true" alt="Avatar" class="w-8 h-8 rounded-lg border border-[#D7E2DA]">
                </button>

                <div x-show="open"
                     @click.away="open = false"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     class="absolute right-4 top-12 w-48 bg-white rounded-xl shadow-lg border border-[#DCE3DD] py-1.5 z-50">
                    <div class="px-3.5 py-2 border-b border-[#EDF1EE] mb-1">
                        <p class="text-[10px] font-semibold text-[#B5945B] uppercase tracking-wider mb-0.5">Peserta</p>
                        <p class="text-xs font-semibold text-[#1A2420] truncate">{{ Auth::user()->name }}</p>
                    </div>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-3.5 py-2 text-xs font-semibold text-[#415049] hover:bg-[#FAFBF9] hover:text-[#1B4D3E] transition-colors">
                        <svg class="w-4 h-4 text-[#7A8A82]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        Edit Profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2.5 px-3.5 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors text-left">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 px-4 py-5 max-w-md mx-auto w-full">
            @yield('content')
        </main>

        <!-- Bottom Navigation Bar -->
        <nav class="fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-md border-t border-[#E2E8E3] pb-safe pb-3 pt-2.5 flex items-center justify-around px-6 shadow-[0_-4px_20px_rgba(27,77,62,0.06)]">
            <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 transition-colors {{ request()->routeIs('dashboard') && !str_contains(request()->fullUrl(), '#riwayat-ujian') ? 'text-[#1B4D3E] font-semibold' : 'text-[#7A8A82] hover:text-[#1B4D3E]' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span class="text-[10px]">Dashboard</span>
            </a>

            <a href="#riwayat-ujian" class="flex flex-col items-center gap-1 transition-colors text-[#7A8A82] hover:text-[#1B4D3E]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
                <span class="text-[10px]">Riwayat</span>
            </a>

            <a href="{{ route('profile.edit') }}" class="flex flex-col items-center gap-1 transition-colors {{ request()->routeIs('profile.edit') ? 'text-[#1B4D3E] font-semibold' : 'text-[#7A8A82] hover:text-[#1B4D3E]' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="text-[10px]">Profil</span>
            </a>
        </nav>
    </div>

    @stack('scripts')
</body>
</html>
