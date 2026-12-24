<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $siteTitle = \App\Models\Setting::getValue('site_title', 'CBT SNBT');
        $siteLogo = \App\Models\Setting::getValue('site_logo');
    @endphp

    <title>{{ $siteTitle }} — Admin Panel</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Lora:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- jQuery (Required for Summernote) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Summernote Lite (Truly Free) -->
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- Tabler Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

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
        .bg-islamic-sidebar {
            background-color: #1B4D3E;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 64 64'%3E%3Cg fill='none' stroke='%23DFCEBA' stroke-opacity='0.055' stroke-width='0.8'%3E%3Cpath d='M32 4l8 8h12v12l8 8-8 8v12H40l-8 8-8-8H12V40l-8-8 8-8V12h12z'/%3E%3Ccircle cx='32' cy='32' r='9'/%3E%3C/g%3E%3C/svg%3E");
        }
        .bg-subtle-paper {
            background-color: #F8F9F6;
            background-image: radial-gradient(rgba(27, 77, 62, 0.045) 1px, transparent 1px);
            background-size: 28px 28px;
        }
        /* Custom Scrollbar for sidebar */
        .sidebar-scrollbar::-webkit-scrollbar { width: 4px; }
        .sidebar-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scrollbar::-webkit-scrollbar-thumb { background: rgba(223, 206, 186, 0.22); border-radius: 4px; }
        .sidebar-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(223, 206, 186, 0.38); }
        /* Main scrollbar */
        .main-scrollbar::-webkit-scrollbar { width: 6px; }
        .main-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .main-scrollbar::-webkit-scrollbar-thumb { background: #CBD5CE; border-radius: 99px; }
        .main-scrollbar::-webkit-scrollbar-thumb:hover { background: #9BB0A3; }
    </style>
</head>
<body class="bg-subtle-paper text-[#1A2420] antialiased overflow-hidden font-sans selection:bg-[#1B4D3E] selection:text-[#F8F9F6]" x-data="{ sidebarOpen: true, mobileSidebarOpen: false }">
    <div class="h-screen flex overflow-hidden">
        <!-- Sidebar (Pesantren Green) -->
        <aside :class="{ 'translate-x-0': mobileSidebarOpen, '-translate-x-full': !mobileSidebarOpen, 'md:translate-x-0': true, 'w-64': sidebarOpen, 'md:w-64': sidebarOpen, 'w-[76px]': !sidebarOpen, 'md:w-[76px]': !sidebarOpen }"
               class="fixed inset-y-0 left-0 z-50 flex flex-col bg-islamic-sidebar border-r border-[#143B2F] text-[#DCE8E2] transition-all duration-300 transform md:relative md:translate-x-0 select-none shrink-0">

            <!-- Sidebar Header / Brand -->
            <div class="h-16 flex items-center justify-between px-4 border-b border-[#26604E]/80 shrink-0">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 overflow-hidden">
                    @if($siteLogo)
                        <img src="{{ asset('storage/' . $siteLogo) }}" alt="Logo {{ $siteTitle }}" class="w-9 h-9 rounded-lg object-contain shrink-0 bg-white/95 p-0.5 border border-[#C9B07E]/35">
                    @else
                        <div class="w-9 h-9 rounded-lg bg-[#143B2F] border border-[#C9B07E]/40 flex items-center justify-center text-[#F8F9F6] font-serif-display font-semibold text-lg shrink-0">
                            {{ substr($siteTitle, 0, 1) }}
                        </div>
                    @endif
                    <div x-show="sidebarOpen" x-transition class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <span class="text-sm font-bold text-white tracking-tight truncate">{{ $siteTitle }}</span>
                        </div>
                        <p class="text-[11px] text-[#A9C0B5] font-medium truncate">Panel Administrator</p>
                    </div>
                </a>

                <!-- Toggle Button (desktop) -->
                <button @click="sidebarOpen = !sidebarOpen" class="hidden md:flex items-center justify-center w-7 h-7 rounded-lg hover:bg-[#143B2F] text-[#B9D0C5] hover:text-white transition-colors shrink-0">
                    <i class="ti ti-menu-2 text-base"></i>
                </button>

                <!-- Close button (mobile) -->
                <button @click="mobileSidebarOpen = false" class="md:hidden flex items-center justify-center w-7 h-7 rounded-lg hover:bg-[#143B2F] text-[#B9D0C5] transition-colors">
                    <i class="ti ti-x text-base"></i>
                </button>
            </div>

            <!-- Sidebar Menu Navigation -->
            <div class="flex-1 overflow-y-auto sidebar-scrollbar px-3 py-3 space-y-3.5">
                <!-- MAIN MENU -->
                <div class="space-y-0.5">
                    <div class="text-[10px] font-semibold text-[#8FB0A1] uppercase tracking-widest px-3 pb-1" x-show="sidebarOpen">Utama</div>

                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors relative group {{ request()->routeIs('admin.dashboard') ? 'bg-[#13362B] text-white border border-[#C9B07E]/30' : 'text-[#C8DBD2] hover:bg-[#143B2F]/70 hover:text-white' }}">
                        @if(request()->routeIs('admin.dashboard'))
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-4 bg-[#C9B07E] rounded-r-full"></span>
                        @endif
                        <div class="w-5 h-5 flex items-center justify-center shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-[#DFCEBA]' : 'text-[#9BB8AA] group-hover:text-white' }}">
                            <i class="ti ti-layout-grid text-base"></i>
                        </div>
                        <span x-show="sidebarOpen" class="flex-1 truncate">Overview</span>
                    </a>

                    @role('admin|super_admin')
                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors relative group {{ request()->routeIs('admin.users.*') ? 'bg-[#13362B] text-white border border-[#C9B07E]/30' : 'text-[#C8DBD2] hover:bg-[#143B2F]/70 hover:text-white' }}">
                        @if(request()->routeIs('admin.users.*'))
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-4 bg-[#C9B07E] rounded-r-full"></span>
                        @endif
                        <div class="w-5 h-5 flex items-center justify-center shrink-0 {{ request()->routeIs('admin.users.*') ? 'text-[#DFCEBA]' : 'text-[#9BB8AA] group-hover:text-white' }}">
                            <i class="ti ti-users text-base"></i>
                        </div>
                        <span x-show="sidebarOpen" class="flex-1 truncate">Pengguna</span>
                    </a>

                    <a href="{{ route('admin.subjects.index') }}"
                       class="flex items-center gap-3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors relative group {{ request()->routeIs('admin.subjects.*') ? 'bg-[#13362B] text-white border border-[#C9B07E]/30' : 'text-[#C8DBD2] hover:bg-[#143B2F]/70 hover:text-white' }}">
                        @if(request()->routeIs('admin.subjects.*'))
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-4 bg-[#C9B07E] rounded-r-full"></span>
                        @endif
                        <div class="w-5 h-5 flex items-center justify-center shrink-0 {{ request()->routeIs('admin.subjects.*') ? 'text-[#DFCEBA]' : 'text-[#9BB8AA] group-hover:text-white' }}">
                            <i class="ti ti-book-2 text-base"></i>
                        </div>
                        <span x-show="sidebarOpen" class="flex-1 truncate">Materi Uji</span>
                    </a>

                    {{-- Hidden temporarily
                    <a href="{{ route('admin.campus-prodis.index') }}"
                       class="flex items-center gap-3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors relative group {{ request()->routeIs('admin.campus-prodis.*') ? 'bg-[#13362B] text-white border border-[#C9B07E]/30' : 'text-[#C8DBD2] hover:bg-[#143B2F]/70 hover:text-white' }}">
                        @if(request()->routeIs('admin.campus-prodis.*'))
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-4 bg-[#C9B07E] rounded-r-full"></span>
                        @endif
                        <div class="w-5 h-5 flex items-center justify-center shrink-0 {{ request()->routeIs('admin.campus-prodis.*') ? 'text-[#DFCEBA]' : 'text-[#9BB8AA] group-hover:text-white' }}">
                            <i class="ti ti-building text-base"></i>
                        </div>
                        <span x-show="sidebarOpen" class="flex-1 truncate">Kampus &amp; Prodi</span>
                    </a>
                    --}}
                    @endrole
                </div>

                <!-- CBT / UJIAN -->
                <div class="space-y-0.5">
                    <div class="text-[10px] font-semibold text-[#8FB0A1] uppercase tracking-widest px-3 pb-1" x-show="sidebarOpen">Ujian &amp; Tryout</div>

                    @role('admin|super_admin|guru')
                    <a href="{{ route('admin.questions.index') }}"
                       class="flex items-center gap-3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors relative group {{ request()->routeIs('admin.questions.*') ? 'bg-[#13362B] text-white border border-[#C9B07E]/30' : 'text-[#C8DBD2] hover:bg-[#143B2F]/70 hover:text-white' }}">
                        @if(request()->routeIs('admin.questions.*'))
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-4 bg-[#C9B07E] rounded-r-full"></span>
                        @endif
                        <div class="w-5 h-5 flex items-center justify-center shrink-0 {{ request()->routeIs('admin.questions.*') ? 'text-[#DFCEBA]' : 'text-[#9BB8AA] group-hover:text-white' }}">
                            <i class="ti ti-help-hexagon text-base"></i>
                        </div>
                        <span x-show="sidebarOpen" class="flex-1 truncate">Bank Soal</span>
                    </a>
                    @endrole

                    <a href="{{ route('admin.exam-packages.index') }}"
                       class="flex items-center gap-3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors relative group {{ request()->routeIs('admin.exam-packages.*') ? 'bg-[#13362B] text-white border border-[#C9B07E]/30' : 'text-[#C8DBD2] hover:bg-[#143B2F]/70 hover:text-white' }}">
                        @if(request()->routeIs('admin.exam-packages.*'))
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-4 bg-[#C9B07E] rounded-r-full"></span>
                        @endif
                        <div class="w-5 h-5 flex items-center justify-center shrink-0 {{ request()->routeIs('admin.exam-packages.*') ? 'text-[#DFCEBA]' : 'text-[#9BB8AA] group-hover:text-white' }}">
                            <i class="ti ti-file-certificate text-base"></i>
                        </div>
                        <span x-show="sidebarOpen" class="flex-1 truncate">Paket Tryout</span>
                    </a>

                    <a href="{{ route('admin.exam-sessions.index') }}"
                       class="flex items-center gap-3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors relative group {{ (request()->routeIs('admin.exam-sessions.*') && !request('status')) ? 'bg-[#13362B] text-white border border-[#C9B07E]/30' : 'text-[#C8DBD2] hover:bg-[#143B2F]/70 hover:text-white' }}">
                        @if(request()->routeIs('admin.exam-sessions.*') && !request('status'))
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-4 bg-[#C9B07E] rounded-r-full"></span>
                        @endif
                        <div class="w-5 h-5 flex items-center justify-center shrink-0 {{ (request()->routeIs('admin.exam-sessions.*') && !request('status')) ? 'text-[#DFCEBA]' : 'text-[#9BB8AA] group-hover:text-white' }}">
                            <i class="ti ti-clock-play text-base"></i>
                        </div>
                        <span x-show="sidebarOpen" class="flex-1 truncate">Sesi Ujian</span>
                    </a>
                </div>

                <!-- PREFERENCES / SETTINGS -->
                <div class="space-y-0.5 pt-2 border-t border-[#26604E]/60">
                    <div class="text-[10px] font-semibold text-[#8FB0A1] uppercase tracking-widest px-3 pb-1 pt-1" x-show="sidebarOpen">Pengaturan</div>

                    <a href="{{ route('admin.settings.index') }}"
                       class="flex items-center gap-3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors relative group {{ request()->routeIs('admin.settings.*') ? 'bg-[#13362B] text-white border border-[#C9B07E]/30' : 'text-[#C8DBD2] hover:bg-[#143B2F]/70 hover:text-white' }}">
                        @if(request()->routeIs('admin.settings.*'))
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-4 bg-[#C9B07E] rounded-r-full"></span>
                        @endif
                        <div class="w-5 h-5 flex items-center justify-center shrink-0 {{ request()->routeIs('admin.settings.*') ? 'text-[#DFCEBA]' : 'text-[#9BB8AA] group-hover:text-white' }}">
                            <i class="ti ti-settings text-base"></i>
                        </div>
                        <span x-show="sidebarOpen" class="flex-1 truncate">Settings</span>
                    </a>

                    <a href="https://wa.me/" target="_blank"
                       class="flex items-center gap-3 px-3 py-1.5 rounded-lg text-xs font-semibold text-[#C8DBD2] hover:bg-[#143B2F]/70 hover:text-white transition-colors">
                        <div class="w-5 h-5 flex items-center justify-center shrink-0 text-[#9BB8AA]">
                            <i class="ti ti-headset text-base"></i>
                        </div>
                        <span x-show="sidebarOpen" class="flex-1 truncate">Support</span>
                    </a>
                </div>
            </div>

            <!-- Sidebar Bottom User Profile Card -->
            <div class="p-3 border-t border-[#26604E]/80 shrink-0">
                <div class="flex items-center gap-2.5 p-2 rounded-lg bg-[#143B2F]/90 border border-[#26604E]">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=DFCEBA&color=1B4D3E&bold=true&size=80"
                         alt="Avatar"
                         class="w-8 h-8 rounded-lg object-cover shrink-0 border border-[#C9B07E]/40">
                    <div x-show="sidebarOpen" x-transition class="min-w-0 flex-1">
                        <div class="flex items-center gap-1">
                            <span class="text-xs font-semibold text-white truncate leading-tight">{{ auth()->user()->name }}</span>
                            <span class="w-3.5 h-3.5 bg-[#C9B07E] text-[#133429] rounded-full flex items-center justify-center shrink-0 text-[9px]">
                                <i class="ti ti-check text-[10px]"></i>
                            </span>
                        </div>
                        <span class="text-[11px] text-[#A9C0B5] truncate block">{{ auth()->user()->email }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" x-show="sidebarOpen" class="shrink-0">
                        @csrf
                        <button type="submit" title="Logout" class="p-1.5 text-[#B9D0C5] hover:text-rose-300 hover:bg-[#1B4D3E] rounded-lg transition-colors">
                            <i class="ti ti-logout text-base"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Backdrop (mobile) -->
        <div x-show="mobileSidebarOpen" @click="mobileSidebarOpen = false" class="fixed inset-0 z-40 bg-[#0F2920]/50 backdrop-blur-xs md:hidden" x-cloak></div>

        <!-- Page Content Wrapper -->
        <div class="flex-1 flex flex-col h-screen overflow-hidden min-w-0 bg-subtle-paper">
            <!-- Top Navbar -->
            <header class="h-16 bg-[#F8F9F6]/90 backdrop-blur-md border-b border-[#E2E8E3] flex items-center justify-between px-6 z-30 shrink-0 sticky top-0"
                    x-data="{ userMenuOpen: false, searchModalOpen: false, notifOpen: false }">

                <!-- Left: Mobile Toggle & Page Context -->
                <div class="flex items-center gap-3.5">
                    <button @click="mobileSidebarOpen = true" class="md:hidden flex items-center justify-center w-8 h-8 rounded-lg hover:bg-[#EDF2EE] text-[#1B4D3E] transition-colors">
                        <i class="ti ti-menu-2 text-lg"></i>
                    </button>

                    <div class="hidden sm:flex items-center gap-2 text-xs">
                        <svg class="w-3.5 h-3.5 text-[#B5945B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="5" y="5" width="14" height="14" />
                            <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" />
                        </svg>
                        <span class="font-bold text-[#1A2420]">{{ $siteTitle }}</span>
                        <span class="text-[#C7D3CA]">/</span>
                        <span class="text-[#52605A] font-medium">@yield('page_title', 'Dashboard')</span>
                    </div>
                </div>

                <!-- Right: Functional Controls & User Profile Dropdown -->
                <div class="flex items-center gap-2.5">
                    <!-- Global Search -->
                    <div class="relative hidden sm:block">
                        <form action="{{ route('admin.users.index') }}" method="GET" class="relative">
                            <i class="ti ti-search text-[#7A8A82] absolute left-3 top-1/2 -translate-y-1/2 text-sm pointer-events-none"></i>
                            <input type="text" name="search" placeholder="Cari siswa, ujian..."
                                   class="w-48 lg:w-64 pl-8 pr-3 py-1.5 bg-white border border-[#DCE3DD] rounded-lg text-xs text-[#1A2420] placeholder-[#94A39C] focus:outline-none focus:border-[#1B4D3E] focus:ring-2 focus:ring-[#1B4D3E]/15 transition-all">
                        </form>
                    </div>

                    <!-- Date Badge -->
                    <div class="hidden md:flex items-center gap-1.5 bg-white border border-[#DCE3DD] rounded-lg px-3 py-1.5 text-xs font-semibold text-[#415049] select-none">
                        <i class="ti ti-calendar text-sm text-[#1B4D3E]"></i>
                        <span>{{ now()->translatedFormat('d M Y') }}</span>
                    </div>

                    <!-- Notification Popover -->
                    <div class="relative">
                        <button @click="notifOpen = !notifOpen; userMenuOpen = false"
                                class="w-8 h-8 flex items-center justify-center rounded-lg text-[#52605A] hover:text-[#1B4D3E] hover:bg-[#EDF2EE] transition-colors relative">
                            <i class="ti ti-bell text-base"></i>
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-[#B5945B] rounded-full ring-2 ring-[#F8F9F6]"></span>
                        </button>

                        <!-- Notification Dropdown -->
                        <div x-show="notifOpen"
                             @click.outside="notifOpen = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-[#DCE3DD] p-3 z-50"
                             x-cloak>
                            <div class="flex items-center justify-between pb-2 mb-2 border-b border-[#EDF1EE]">
                                <span class="text-xs font-bold text-[#1A2420]">Notifikasi</span>
                                <span class="text-[10px] font-semibold text-[#1B4D3E] bg-[#EDF2EE] px-2 py-0.5 rounded">Realtime</span>
                            </div>
                            <div class="space-y-2">
                                <div class="p-2.5 rounded-lg bg-[#FAFBF9] border border-[#EDF1EE]">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-6 h-6 rounded-md bg-[#EDF2EE] text-[#1B4D3E] flex items-center justify-center text-xs shrink-0">
                                            <i class="ti ti-check"></i>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <p class="text-xs font-semibold text-[#1A2420] truncate">Sistem Berjalan Normal</p>
                                            <p class="text-[11px] text-[#64736B]">Database &amp; CBT Engine aktif</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="h-5 w-px bg-[#DCE3DD] mx-0.5"></div>

                    <!-- User Profile Dropdown Menu -->
                    <div class="relative">
                        <button @click="userMenuOpen = !userMenuOpen; notifOpen = false"
                                class="flex items-center gap-2 p-1 pl-1.5 pr-2.5 rounded-lg hover:bg-[#EDF2EE]/70 transition-colors text-left group">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=1B4D3E&color=F8F9F6&bold=true&size=80"
                                 alt="Avatar"
                                 class="w-7 h-7 rounded-lg object-cover border border-[#D7E2DA]">
                            <div class="hidden sm:block text-left">
                                <span class="text-xs font-semibold text-[#1A2420] block leading-tight group-hover:text-[#1B4D3E] transition-colors">{{ Str::limit(Auth::user()->name, 14) }}</span>
                                <span class="text-[10px] text-[#64736B] capitalize">{{ Auth::user()->roles->first()->name ?? 'Administrator' }}</span>
                            </div>
                            <i class="ti ti-chevron-down text-xs text-[#7A8A82] ml-0.5 group-hover:text-[#1B4D3E] transition-colors"></i>
                        </button>

                        <!-- User Dropdown Popover -->
                        <div x-show="userMenuOpen"
                             @click.outside="userMenuOpen = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-56 bg-white rounded-xl shadow-lg border border-[#DCE3DD] p-1.5 z-50"
                             x-cloak>
                            <div class="px-3 py-2 border-b border-[#EDF1EE] mb-1">
                                <p class="text-xs font-bold text-[#1A2420] truncate">{{ Auth::user()->name }}</p>
                                <p class="text-[11px] text-[#64736B] truncate">{{ Auth::user()->email }}</p>
                            </div>

                            <a href="{{ route('admin.settings.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold text-[#415049] hover:bg-[#EDF2EE] hover:text-[#1B4D3E] transition-colors">
                                <i class="ti ti-settings text-sm"></i>
                                <span>Pengaturan Sistem</span>
                            </a>

                            <div class="border-t border-[#EDF1EE] my-1"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold text-rose-600 hover:bg-rose-50 transition-colors">
                                    <i class="ti ti-logout text-sm"></i>
                                    <span>Keluar Aplikasi</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Slot -->
            <main class="flex-1 overflow-y-auto main-scrollbar px-6 pb-8 pt-5">
                @yield('content')
                {{ $slot ?? '' }}
            </main>
        </div>
    </div>

    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <!-- V2 Form Validation & Flatpickr Engine (UI_GUIDELINES.md) -->
    <script>
        window.clearErr = function (el) {
            $(el).removeClass('border-rose-500 ring-2 ring-rose-500/20');
            $(el).closest('.field-group').find('.field-error-msg').remove();
        };

        window.setErr = function (el, msg) {
            $(el).addClass('border-rose-500 ring-2 ring-rose-500/20');
            const $g = $(el).closest('.field-group');
            $g.find('.field-error-msg').remove();
            $g.append(`<p class="field-error-msg text-[11px] font-semibold text-rose-500 mt-1 mb-0">${msg}</p>`);
        };

        $(document).ready(function () {
            if (window.flatpickr) {
                flatpickr('.flatpickr-date', { dateFormat: 'Y-m-d', allowInput: true });
                flatpickr('.flatpickr-datetime', { enableTime: true, time_24hr: true, dateFormat: 'Y-m-d H:i', allowInput: true });
            }

            $(document).on('input change', 'form.v2-validate input, form.v2-validate select, form.v2-validate textarea', function () {
                window.clearErr(this);
            });

            $(document).on('submit', 'form.v2-validate', function (e) {
                const $form = $(this);
                let firstErr = null;

                $form.find('input, select, textarea').each(function () {
                    const $el = $(this);
                    if ($el.prop('disabled') || $el.attr('type') === 'hidden') return;
                    window.clearErr(this);

                    const val = ($el.val() ?? '').toString().trim();
                    const label = $el.closest('.field-group').find('label').first().text().replace('*', '').trim() || 'Field ini';

                    if ($el.prop('required') && val === '') {
                        window.setErr(this, `${label} wajib diisi.`);
                        if (!firstErr) firstErr = this;
                        return;
                    }

                    if ($el.attr('type') === 'email' && val !== '') {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(val)) {
                            window.setErr(this, 'Format email tidak valid.');
                            if (!firstErr) firstErr = this;
                            return;
                        }
                    }

                    const minLen = $el.attr('minlength');
                    if (minLen && val !== '' && val.length < parseInt(minLen, 10)) {
                        window.setErr(this, `${label} minimal ${minLen} karakter.`);
                        if (!firstErr) firstErr = this;
                    }
                });

                if (firstErr) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    firstErr.focus();
                    return false;
                }

                const $btn = $form.find('button[type="submit"]').first();
                if ($btn.length && !$btn.prop('disabled')) {
                    $btn.prop('disabled', true).addClass('opacity-75 cursor-not-allowed');
                    $btn.html('<i class="ti ti-loader-2 animate-spin text-sm"></i><span>Menyimpan...</span>');
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
