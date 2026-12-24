@extends('layouts.admin')

@section('page_title', 'Overview')

@section('content')
<div class="space-y-6 pb-6 w-full">

    {{-- Top Greeting & Quick Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-[#E2E8E3]">
        <div>
            <h1 class="text-xl font-bold text-[#151F1B] tracking-tight">
                Ringkasan <span class="font-bold text-[#1B4D3E]">Evaluasi &amp; CBT</span>
            </h1>
            <p class="text-xs text-[#52605A] mt-0.5">Pantau aktivitas peserta, bank soal, dan sesi ujian secara real-time.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.questions.index') }}" class="px-3.5 py-2 bg-white hover:bg-[#FAFBF9] border border-[#D4DDD7] text-[#1A2420] rounded-lg text-xs font-semibold transition-colors inline-flex items-center gap-1.5">
                <i class="ti ti-help-hexagon text-sm text-[#1B4D3E]"></i>
                Bank Soal
            </a>
            <a href="{{ route('admin.exam-sessions.index') }}" class="px-3.5 py-2 bg-[#1B4D3E] hover:bg-[#143B2F] text-[#F8F9F6] rounded-lg text-xs font-semibold transition-colors inline-flex items-center gap-1.5">
                <i class="ti ti-clock-play text-sm text-[#DFCEBA]"></i>
                Kelola Sesi
            </a>
        </div>
    </div>

    {{-- Top 4 KPI Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- KPI 1: Siswa Terdaftar --}}
        <div class="bg-white rounded-xl p-5 border border-[#DCE3DD] flex flex-col justify-between space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-[#52605A]">Siswa Terdaftar</span>
                <div class="w-8 h-8 rounded-lg bg-[#EDF2EE] text-[#1B4D3E] flex items-center justify-center border border-[#D7E2DA]">
                    <i class="ti ti-users text-base"></i>
                </div>
            </div>
            <div>
                <div class="font-mono-code text-2xl font-bold text-[#151F1B]">{{ number_format($stats['total_students']) }}</div>
                <p class="text-[11px] text-[#64736B] mt-1">
                    <span class="font-semibold text-[#1B4D3E]">{{ $stats['sma_percent'] }}%</span> berasal dari SMA/MA
                </p>
            </div>
        </div>

        {{-- KPI 2: Sesi Ujian Aktif --}}
        <div class="bg-white rounded-xl p-5 border border-[#DCE3DD] flex flex-col justify-between space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-[#52605A]">Sesi Ujian Aktif</span>
                <div class="w-8 h-8 rounded-lg bg-[#EDF2EE] text-[#1B4D3E] flex items-center justify-center border border-[#D7E2DA]">
                    <i class="ti ti-clock-play text-base"></i>
                </div>
            </div>
            <div>
                <div class="font-mono-code text-2xl font-bold text-[#151F1B]">{{ $stats['active_sessions'] }}</div>
                <p class="text-[11px] text-[#64736B] mt-1">
                    <span class="font-semibold text-[#B5945B]">{{ $stats['active_attempts'] }}</span> peserta sedang mengerjakan
                </p>
            </div>
        </div>

        {{-- KPI 3: Bank Soal & Paket --}}
        <div class="bg-white rounded-xl p-5 border border-[#DCE3DD] flex flex-col justify-between space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-[#52605A]">Bank Soal</span>
                <div class="w-8 h-8 rounded-lg bg-[#EDF2EE] text-[#1B4D3E] flex items-center justify-center border border-[#D7E2DA]">
                    <i class="ti ti-book-2 text-base"></i>
                </div>
            </div>
            <div>
                <div class="font-mono-code text-2xl font-bold text-[#151F1B]">{{ number_format($stats['total_questions']) }}</div>
                <p class="text-[11px] text-[#64736B] mt-1">
                    {{ $stats['total_packages'] }} Paket &middot; {{ $stats['total_subjects'] }} Subtest
                </p>
            </div>
        </div>

        {{-- KPI 4: Tingkat Penyelesaian --}}
        <div class="bg-white rounded-xl p-5 border border-[#DCE3DD] flex flex-col justify-between space-y-3">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-[#52605A]">Penyelesaian Ujian</span>
                <div class="w-8 h-8 rounded-lg bg-[#EDF2EE] text-[#1B4D3E] flex items-center justify-center border border-[#D7E2DA]">
                    <i class="ti ti-circle-check text-base"></i>
                </div>
            </div>
            <div>
                <div class="font-mono-code text-2xl font-bold text-[#1B4D3E]">{{ $stats['completion_rate'] }}%</div>
                <p class="text-[11px] text-[#64736B] mt-1">
                    {{ $stats['finished_attempts'] }} selesai dari {{ $stats['total_attempts'] }} attempt
                </p>
            </div>
        </div>
    </div>

    {{-- Main Two-Column Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        {{-- LEFT COLUMN (lg:col-span-7) --}}
        <div class="lg:col-span-7 space-y-6">

            {{-- Card 1: Aktivitas Ujian Mingguan --}}
            <div class="bg-white rounded-xl p-6 border border-[#DCE3DD] space-y-5">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-[#1A2420]">Aktivitas Pengerjaan Mingguan</h3>
                        <p class="text-xs text-[#64736B] mt-0.5">Distribusi pengerjaan ujian dalam 7 hari terakhir</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-md bg-[#EDF2EE] border border-[#D7E2DA] text-[11px] font-semibold text-[#1B4D3E]">
                        7 Hari Terakhir
                    </span>
                </div>

                {{-- Clean Bar Chart --}}
                <div class="bg-[#FAFBF9] rounded-xl p-4 border border-[#EDF1EE]">
                    <div class="flex items-end justify-between gap-3 h-36 pt-4 px-2">
                        @foreach($weeklyChart as $item)
                            @php
                                $heightPercent = $maxWeeklyCount > 0 ? max(12, round(($item['count'] / $maxWeeklyCount) * 100)) : ($item['is_today'] ? 28 : 12);
                            @endphp
                            <div class="flex flex-col items-center gap-2 flex-1 h-full justify-end">
                                <span class="font-mono-code text-[10px] font-semibold {{ $item['is_today'] ? 'text-[#1B4D3E]' : 'text-[#7A8A82]' }}">
                                    {{ $item['count'] }}
                                </span>
                                <div class="w-full max-w-[28px] {{ $item['is_today'] ? 'bg-[#1B4D3E]' : 'bg-[#CBD8D0]' }} rounded-t-md transition-all" style="height: {{ $heightPercent }}%;"></div>
                                <span class="text-[11px] font-semibold {{ $item['is_today'] ? 'text-[#1B4D3E]' : 'text-[#64736B]' }}">
                                    {{ $item['day'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Bottom Stats Row --}}
                <div class="grid grid-cols-2 gap-4 pt-1 border-t border-[#EDF1EE]">
                    <div class="pt-3">
                        <span class="text-[11px] font-medium text-[#64736B]">Total Jawaban Tersimpan</span>
                        <p class="font-mono-code text-base font-bold text-[#1A2420] mt-0.5">{{ number_format($stats['total_answers']) }}</p>
                    </div>
                    <div class="pt-3 border-l border-[#EDF1EE] pl-4">
                        <span class="text-[11px] font-medium text-[#64736B]">Jawaban 15 Hari Terakhir</span>
                        <p class="font-mono-code text-base font-bold text-[#1B4D3E] mt-0.5">{{ number_format($stats['recent_answers_count']) }}</p>
                    </div>
                </div>
            </div>

            {{-- Card 2: Performa & Integritas Ujian --}}
            <div class="bg-white rounded-xl p-6 border border-[#DCE3DD] space-y-5">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-[#1A2420]">Metrik Evaluasi &amp; Integritas</h3>
                        <p class="text-xs text-[#64736B] mt-0.5">Ringkasan status pengerjaan dan pengawasan ujian</p>
                    </div>
                    <a href="{{ route('admin.exam-sessions.index') }}" class="text-xs font-semibold text-[#1B4D3E] hover:text-[#143B2F] hover:underline">
                        Lihat Sesi &rarr;
                    </a>
                </div>

                {{-- Segmented Progress Bar --}}
                @php
                    $activePercent = $stats['total_attempts'] > 0 ? round(($stats['active_attempts'] / $stats['total_attempts']) * 100) : 0;
                    $finishedPercent = $stats['total_attempts'] > 0 ? round(($stats['finished_attempts'] / $stats['total_attempts']) * 100) : 0;
                    $otherPercent = max(0, 100 - ($activePercent + $finishedPercent));
                @endphp
                <div class="space-y-2.5">
                    <div class="h-2.5 w-full rounded-full bg-[#EDF1EE] flex overflow-hidden gap-0.5">
                        <div class="bg-[#1B4D3E] h-full" style="width: {{ max($finishedPercent, 8) }}%;"></div>
                        <div class="bg-[#B5945B] h-full" style="width: {{ max($activePercent, 8) }}%;"></div>
                        <div class="bg-[#CBD8D0] h-full" style="width: {{ max($otherPercent, 8) }}%;"></div>
                    </div>
                    <div class="flex flex-wrap items-center gap-5 text-[11px] font-medium text-[#52605A]">
                        <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#1B4D3E]"></span> Selesai ({{ $stats['finished_attempts'] }})
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#B5945B]"></span> Berjalan ({{ $stats['active_attempts'] }})
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-[#CBD8D0]"></span> Sesi Aktif ({{ $stats['active_sessions'] }})
                        </span>
                    </div>
                </div>

                {{-- Clean Metric Table --}}
                <div class="divide-y divide-[#EDF1EE] border-t border-[#EDF1EE] text-xs">
                    <div class="py-3 flex items-center justify-between">
                        <span class="text-[#52605A] flex items-center gap-2">
                            <i class="ti ti-award text-[#1B4D3E] text-sm"></i>
                            Kelulusan Passing (Skor &ge; 50)
                        </span>
                        <span class="font-mono-code font-bold text-[#1B4D3E]">{{ $stats['passing_rate'] }}%</span>
                    </div>
                    <div class="py-3 flex items-center justify-between">
                        <span class="text-[#52605A] flex items-center gap-2">
                            <i class="ti ti-clock text-[#B5945B] text-sm"></i>
                            Rata-rata Durasi Pengerjaan
                        </span>
                        <span class="font-mono-code font-bold text-[#1A2420]">{{ $stats['avg_duration_minutes'] }} Menit</span>
                    </div>
                    <div class="py-3 flex items-center justify-between">
                        <span class="text-[#52605A] flex items-center gap-2">
                            <i class="ti ti-shield-alert text-sm {{ $stats['total_violations'] > 0 ? 'text-rose-600' : 'text-[#1B4D3E]' }}"></i>
                            Pelanggaran Terdeteksi (Tab Switch)
                        </span>
                        <span class="font-mono-code font-bold {{ $stats['total_violations'] > 0 ? 'text-rose-600' : 'text-[#1B4D3E]' }}">
                            {{ $stats['total_violations'] }} {{ $stats['total_violations'] > 0 ? '(Perlu Cek)' : '(Aman)' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT COLUMN (lg:col-span-5) --}}
        <div class="lg:col-span-5 space-y-6">

            {{-- Card 3: Distribusi Sekolah Siswa --}}
            <div class="bg-white rounded-xl p-6 border border-[#DCE3DD] space-y-5">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-[#1A2420]">Distribusi Asal Sekolah</h3>
                        <p class="text-xs text-[#64736B] mt-0.5">Komposisi peserta berdasarkan jenjang</p>
                    </div>
                    <span class="font-mono-code text-xs font-semibold text-[#1B4D3E] bg-[#EDF2EE] px-2.5 py-1 rounded-md">
                        {{ $stats['total_students'] }} Siswa
                    </span>
                </div>

                @php
                    $smaDash = max(1, round($stats['sma_percent'] * 0.88));
                    $smkDash = max(1, round($stats['smk_percent'] * 0.88));
                    $umumDash = max(1, round($stats['umum_percent'] * 0.88));
                @endphp
                <div class="flex items-center gap-6">
                    <div class="relative w-24 h-24 shrink-0 flex items-center justify-center">
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                            <circle cx="18" cy="18" r="14" fill="none" stroke="#EDF1EE" stroke-width="4"></circle>
                            @if($stats['sma_percent'] > 0)
                                <circle cx="18" cy="18" r="14" fill="none" stroke="#1B4D3E" stroke-width="4" stroke-dasharray="{{ $smaDash }} {{ 88 - $smaDash }}" stroke-dashoffset="0"></circle>
                            @endif
                            @if($stats['smk_percent'] > 0)
                                <circle cx="18" cy="18" r="14" fill="none" stroke="#B5945B" stroke-width="4" stroke-dasharray="{{ $smkDash }} {{ 88 - $smkDash }}" stroke-dashoffset="-{{ $smaDash }}"></circle>
                            @endif
                            @if($stats['umum_percent'] > 0)
                                <circle cx="18" cy="18" r="14" fill="none" stroke="#7D9B8F" stroke-width="4" stroke-dasharray="{{ $umumDash }} {{ 88 - $umumDash }}" stroke-dashoffset="-{{ $smaDash + $smkDash }}"></circle>
                            @endif
                        </svg>
                    </div>

                    <div class="flex-1 space-y-2.5 text-xs">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#1B4D3E] shrink-0"></span>
                                <span class="text-[#52605A] font-medium">SMA / MA</span>
                            </div>
                            <span class="font-mono-code font-bold text-[#1A2420]">{{ $stats['sma_count'] }} <span class="text-[#7A8A82] font-normal">({{ $stats['sma_percent'] }}%)</span></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#B5945B] shrink-0"></span>
                                <span class="text-[#52605A] font-medium">SMK</span>
                            </div>
                            <span class="font-mono-code font-bold text-[#1A2420]">{{ $stats['smk_count'] }} <span class="text-[#7A8A82] font-normal">({{ $stats['smk_percent'] }}%)</span></span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#7D9B8F] shrink-0"></span>
                                <span class="text-[#52605A] font-medium">Umum</span>
                            </div>
                            <span class="font-mono-code font-bold text-[#1A2420]">{{ $stats['umum_count'] }} <span class="text-[#7A8A82] font-normal">({{ $stats['umum_percent'] }}%)</span></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Card 4: Aktivitas Siswa Terbaru --}}
            <div class="bg-white rounded-xl p-6 border border-[#DCE3DD] space-y-4">
                <div class="flex items-center justify-between border-b border-[#EDF1EE] pb-3">
                    <div>
                        <h3 class="text-sm font-bold text-[#1A2420]">Aktivitas Siswa Terbaru</h3>
                        <p class="text-xs text-[#64736B] mt-0.5">Log pengerjaan tryout terkini</p>
                    </div>
                </div>

                <div class="divide-y divide-[#EDF1EE]">
                    @forelse($latestActivities as $act)
                        @php
                            $initial = substr($act['user_name'] ?? 'S', 0, 1);
                        @endphp
                        <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-lg bg-[#EDF2EE] border border-[#D7E2DA] text-[#1B4D3E] font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ $initial }}
                                </div>
                                <div class="min-w-0">
                                    <h5 class="text-xs font-bold text-[#1A2420] truncate">{{ $act['user_name'] }}</h5>
                                    <div class="flex items-center gap-1.5 text-[11px] text-[#64736B] mt-0.5">
                                        <span class="capitalize">{{ $act['action'] }}</span>
                                        <span>&middot;</span>
                                        <span>{{ $act['time_ago'] }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="text-xs font-semibold text-[#1B4D3E] block truncate max-w-[120px]">{{ $act['package_title'] }}</span>
                                <span class="font-mono-code text-[10px] text-[#7A8A82]">#{{ $act['id'] }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-6 text-xs text-[#64736B]">
                            Belum ada log aktivitas siswa.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
