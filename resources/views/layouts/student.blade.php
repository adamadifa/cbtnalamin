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

    <title>{{ $siteTitle }} — Dashboard Siswa</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Lora:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts -->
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
            background-image: radial-gradient(rgba(27, 77, 62, 0.05) 1px, transparent 1px);
            background-size: 28px 28px;
        }
        .bg-islamic-hero {
            background-color: #1B4D3E;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 64 64'%3E%3Cg fill='none' stroke='%23DFCEBA' stroke-opacity='0.075' stroke-width='0.8'%3E%3Cpath d='M32 4l8 8h12v12l8 8-8 8v12H40l-8 8-8-8H12V40l-8-8 8-8V12h12z'/%3E%3Ccircle cx='32' cy='32' r='9'/%3E%3Cpath d='M0 0l12 12M64 0L52 12M0 64l12-12M64 64L52 52'/%3E%3C/g%3E%3C/svg%3E");
        }
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #CBD5CE; border-radius: 99px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #9BB0A3; }
    </style>
    <!-- SortableJS for Matching -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
</head>
<body class="bg-subtle-paper antialiased selection:bg-[#1B4D3E] selection:text-[#F8F9F6] overflow-x-hidden">
    <div class="min-h-screen flex flex-col">
        <!-- Navigation Header -->
        <header class="h-16 bg-[#F8F9F6]/90 backdrop-blur-md border-b border-[#E2E8E3] sticky top-0 z-40">
            <div class="max-w-7xl mx-auto h-full px-6 flex items-center justify-between">
                <!-- Logo -->
                <a href="/" class="flex items-center gap-3">
                    @if($siteLogo)
                        <img src="{{ asset('storage/' . $siteLogo) }}" alt="Logo {{ $siteTitle }}" class="w-9 h-9 rounded-lg object-contain bg-white p-0.5 border border-[#E2E8E3]">
                    @else
                        <div class="w-9 h-9 bg-[#1B4D3E] border border-[#143B2F] rounded-lg flex items-center justify-center text-[#F8F9F6] font-serif-display font-semibold text-lg">
                            {{ substr($siteTitle, 0, 1) }}
                        </div>
                    @endif
                    <span class="font-bold text-base text-[#1A2420] tracking-tight">
                        {{ $titleParts[0] }}@if(isset($titleParts[1])) <span class="text-[#1B4D3E]">{{ $titleParts[1] }}</span>@endif
                    </span>
                </a>

                <!-- Navigation Links (Desktop) -->
                <nav class="hidden md:flex items-center gap-1.5 mx-8 flex-1">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg text-xs font-semibold transition-colors {{ request()->routeIs('dashboard') ? 'bg-[#EDF2EE] text-[#1B4D3E] border border-[#D7E2DA]' : 'text-[#52605A] hover:text-[#1B4D3E] hover:bg-[#EDF2EE]/50' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('dashboard') }}#riwayat-ujian" class="px-4 py-2 rounded-lg text-xs font-semibold text-[#52605A] hover:text-[#1B4D3E] hover:bg-[#EDF2EE]/50 transition-colors">
                        Riwayat Ujian
                    </a>
                </nav>

                <!-- User Profile -->
                <div class="flex items-center gap-4">
                    <div class="w-px h-6 bg-[#DCE3DD] hidden sm:block"></div>
                    <div class="flex items-center gap-3">
                        <div class="text-right hidden sm:block">
                            <p class="text-xs font-semibold text-[#1A2420]">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] text-[#64736B] font-medium">Peserta CBT</p>
                        </div>
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.away="open = false" class="flex items-center focus:outline-none transition-transform active:scale-95">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=1B4D3E&color=F8F9F6&bold=true" alt="Avatar" class="w-9 h-9 rounded-lg border border-[#D7E2DA] shadow-xs">
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 class="absolute right-0 mt-2.5 w-52 bg-white rounded-xl shadow-lg border border-[#DCE3DD] py-1.5 z-50">
                                <div class="px-4 py-2.5 border-b border-[#EDF1EE] mb-1">
                                    <p class="text-[10px] font-semibold text-[#B5945B] uppercase tracking-wider leading-none mb-1">Akun Peserta</p>
                                    <p class="text-xs font-semibold text-[#1A2420] truncate">{{ Auth::user()->email }}</p>
                                </div>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-[#415049] hover:bg-[#FAFBF9] hover:text-[#1B4D3E] transition-colors">
                                    <svg class="w-4 h-4 text-[#7A8A82]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Edit Profil
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                        Keluar Sistem
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="flex-1 max-w-7xl mx-auto w-full px-6 py-8">
            <div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-2 border-b border-[#E2E8E3] pb-5">
                <div>
                    <div class="inline-flex items-center gap-1.5 mb-1">
                        <svg class="w-3 h-3 text-[#B5945B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="5" y="5" width="14" height="14" />
                            <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" />
                        </svg>
                        <span class="text-[10px] font-semibold uppercase tracking-widest text-[#1B4D3E]">Ruang Evaluasi</span>
                    </div>
                    <h1 class="text-2xl font-bold text-[#151F1B] tracking-tight">@yield('page_title', 'Dashboard Siswa')</h1>
                    <p class="text-xs text-[#52605A] mt-0.5">@yield('page_subtitle', 'Selamat datang di panel pengerjaan tryout.')</p>
                </div>
            </div>

            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-[#E2E8E3] py-6">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4">
                <p class="text-xs text-[#64736B]">&copy; {{ date('Y') }} {{ $siteTitle }}. Platform Evaluasi &amp; Simulasi CBT.</p>
                <div class="flex items-center gap-5">
                    <a href="/" class="text-xs font-medium text-[#64736B] hover:text-[#1B4D3E] transition-colors">Beranda</a>
                    <a href="{{ route('profile.edit') }}" class="text-xs font-medium text-[#64736B] hover:text-[#1B4D3E] transition-colors">Profil</a>
                </div>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
