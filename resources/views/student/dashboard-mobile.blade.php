@extends('layouts.student-mobile')

@section('content')
<div class="space-y-6">
    {{-- Session Flash Alerts --}}
    @if(session('error'))
        <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-700">
            {{ session('error') }}
        </div>
    @endif
    @if(session('success'))
        <div class="p-3.5 bg-[#EDF2EE] border border-[#C6D6CA] rounded-xl text-xs font-semibold text-[#1B4D3E]">
            {{ session('success') }}
        </div>
    @endif

    {{-- Mobile Greeting Card --}}
    <div class="bg-islamic-hero border border-[#143B2F] rounded-xl p-5 shadow-md text-[#F8F9F6] relative overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#C9B07E]/40 to-transparent"></div>
        <div class="relative z-10 space-y-4">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 bg-[#143B2F] border border-[#C9B07E]/30 rounded text-[10px] font-semibold text-[#DCE8E2]">
                        <svg class="w-3 h-3 text-[#C9B07E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                            <rect x="5" y="5" width="14" height="14" />
                            <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" />
                        </svg>
                        Portal Peserta
                    </div>
                    <h2 class="text-lg font-bold text-white mt-2 leading-tight">
                        Halo, <span class="font-bold text-[#DFCEBA]">{{ explode(' ', Auth::user()->name)[0] }}</span>
                    </h2>
                    <p class="text-xs text-[#C8DBD2] mt-0.5">Siap untuk memulai evaluasi tryout hari ini?</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-1">
                <div class="bg-[#143B2F]/90 border border-[#2A6854] rounded-lg p-3 text-center">
                    <span class="block text-[10px] font-semibold text-[#B9D0C5] uppercase tracking-wider">Ujian Aktif</span>
                    <span class="font-mono-code text-lg font-semibold text-white mt-0.5 block">{{ $sessions->count() }}</span>
                </div>
                <div class="bg-[#143B2F]/90 border border-[#2A6854] rounded-lg p-3 text-center">
                    <span class="block text-[10px] font-semibold text-[#B9D0C5] uppercase tracking-wider">Selesai</span>
                    <span class="font-mono-code text-lg font-semibold text-[#DFCEBA] mt-0.5 block">{{ $completedResults->count() }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Target Campuses Card (Mobile - hidden temporarily)
    <div class="bg-white border border-[#DCE3DD] rounded-xl p-4 space-y-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#B5945B]"></span>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#415049]">Kampus Tujuan</span>
            </div>
            <button onclick="openTargetsModal()" class="text-xs font-semibold text-[#1B4D3E] hover:text-[#143B2F] transition-colors">Ubah</button>
        </div>
        <div class="grid grid-cols-1 gap-2">
            @forelse($targets as $target)
                <div class="bg-[#FAFBF9] p-3 rounded-lg border border-[#E6ECE7] flex items-start gap-2.5">
                    <div class="w-5 h-5 bg-[#1B4D3E] text-[#F8F9F6] font-mono-code text-[10px] font-semibold rounded flex items-center justify-center shrink-0 mt-0.5">{{ $target->order }}</div>
                    <div class="min-w-0">
                        <div class="font-bold text-[#1A2420] text-xs truncate leading-tight">{{ $target->campusProdi->campus_name }}</div>
                        <div class="text-[11px] text-[#52605A] mt-0.5 leading-tight">{{ $target->campusProdi->prodi_name }} ({{ $target->campusProdi->jenjang }})</div>
                    </div>
                </div>
            @empty
                <div class="text-xs text-[#64736B] italic py-3 text-center bg-[#FAFBF9] rounded-lg border border-dashed border-[#D7E2DA]">Belum memilih kampus impian.</div>
            @endforelse
        </div>
    </div>
    --}}

    {{-- Active Exam Sessions List --}}
    <div class="space-y-3">
        <div class="flex items-center justify-between px-1">
            <div class="flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#B5945B]"></span>
                <h3 class="text-xs font-bold text-[#415049] uppercase tracking-wider">Sesi Ujian Aktif</h3>
            </div>
            <span class="font-mono-code text-[11px] text-[#64736B]">{{ $sessions->count() }} sesi</span>
        </div>

        @forelse($sessions as $session)
            <div class="bg-white border border-[#DCE3DD] rounded-xl p-4 space-y-3.5 transition-colors">
                <div class="flex items-center justify-between gap-2">
                    <span class="px-2 py-0.5 bg-[#EDF2EE] border border-[#D7E2DA] rounded text-[10px] font-semibold text-[#1B4D3E] uppercase tracking-wide">
                        {{ str_replace('_', ' ', $session->examPackage->type) }}
                    </span>
                    <span class="font-mono-code text-[10px] text-[#7A8A82]">#{{ $session->id }}</span>
                </div>

                <div class="space-y-0.5">
                    <h4 class="text-sm font-bold text-[#1A2420] leading-snug">
                        {{ $session->title }}
                    </h4>
                    <p class="text-xs text-[#64736B]">{{ $session->examPackage->title }}</p>
                </div>

                <div class="grid grid-cols-2 gap-2 text-[11px] text-[#52605A] border-t border-[#EDF1EE] pt-3">
                    <div class="flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-[#1B4D3E] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span class="truncate">Durasi: {{ $session->examPackage->subtests->sum('duration_minutes') }}m</span>
                    </div>
                    <div class="flex items-center gap-1.5 justify-end">
                        <svg class="w-3.5 h-3.5 text-[#B5945B] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span class="truncate">Batas: {{ $session->end_time->format('d/m H:i') }}</span>
                    </div>
                </div>

                <div class="pt-1">
                    @if($session->in_progress_result)
                        <a href="{{ route('student.exam.show', $session->in_progress_result) }}"
                           class="flex items-center justify-center gap-1.5 w-full py-2.5 bg-[#B5945B] hover:bg-[#9E7E48] text-white rounded-lg text-xs font-semibold tracking-wide transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            Lanjutkan Ujian
                        </a>
                    @else
                        <button type="button" onclick="openTokenModal({{ $session->id }}, '{{ addslashes($session->title) }}')"
                                class="flex items-center justify-center gap-1.5 w-full py-2.5 bg-[#1B4D3E] hover:bg-[#143B2F] text-[#F8F9F6] rounded-lg text-xs font-semibold tracking-wide transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Mulai Kerjakan
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="py-10 flex flex-col items-center justify-center text-center bg-white border border-dashed border-[#C7D3CA] rounded-xl px-6">
                <div class="w-9 h-9 bg-[#EDF2EE] text-[#1B4D3E] rounded-lg flex items-center justify-center mb-3 border border-[#D7E2DA]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                </div>
                <h4 class="text-xs font-bold text-[#1A2420] uppercase tracking-wider">Belum Ada Sesi Ujian</h4>
                <p class="text-[11px] text-[#64736B] mt-1 max-w-[220px]">Saat ini tidak ada sesi evaluasi tryout aktif untuk Anda.</p>
            </div>
        @endforelse
    </div>

    {{-- Exam History Section --}}
    <div id="riwayat-ujian" class="space-y-3 pt-2 scroll-mt-16">
        <div class="flex items-center justify-between px-1">
            <div class="flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#B5945B]"></span>
                <h3 class="text-xs font-bold text-[#415049] uppercase tracking-wider">Riwayat &amp; Hasil</h3>
            </div>
            <span class="font-mono-code text-[11px] text-[#64736B]">{{ $completedResults->count() }} selesai</span>
        </div>

        <div class="space-y-3">
            @forelse($completedResults as $result)
                <div class="bg-white border border-[#DCE3DD] rounded-xl p-4 space-y-3.5">
                    <div class="flex items-center justify-between gap-3">
                        <div class="space-y-0.5">
                            <h4 class="text-xs font-bold text-[#1A2420] leading-snug">
                                {{ $result->examSession->title }}
                            </h4>
                            <p class="text-[11px] text-[#64736B]">{{ $result->examSession->examPackage->title }}</p>
                        </div>
                        @if($result->examSession->examPackage->show_result)
                            <div class="bg-[#EDF2EE] border border-[#D7E2DA] rounded-lg px-3 py-1.5 text-center shrink-0">
                                <span class="block text-[9px] font-semibold text-[#52605A] uppercase tracking-wider">Skor</span>
                                <span class="font-mono-code text-xs font-bold text-[#1B4D3E] block mt-0.5">{{ $result->total_score }}</span>
                            </div>
                        @else
                            <div class="bg-[#FAFBF9] border border-[#E2E8E3] rounded-lg w-9 h-9 flex items-center justify-center text-[#7A8A82] shrink-0" title="Nilai dirahasiakan oleh pengawas">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                                </svg>
                            </div>
                        @endif
                    </div>

                    <div class="flex items-center justify-between text-[11px] text-[#52605A] border-t border-[#EDF1EE] pt-2.5">
                        <span class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-[#7A8A82]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Selesai: {{ $result->finished_at->format('d M Y, H:i') }} WIB
                        </span>
                    </div>

                    <div class="flex items-center gap-2 pt-0.5">
                        @if($result->examSession->examPackage->show_result)
                            <a href="{{ route('student.exam.results', $result) }}"
                               class="flex-1 flex items-center justify-center py-2.5 bg-white hover:bg-[#FAFBF9] border border-[#D4DDD7] text-[#1A2420] rounded-lg text-xs font-semibold transition-colors">
                                Lihat Hasil
                            </a>
                        @endif
                        @if($result->examSession->examPackage->show_explanation)
                            <a href="{{ route('student.exam.explanation', $result) }}"
                               class="flex-1 flex items-center justify-center py-2.5 bg-[#1B4D3E] hover:bg-[#143B2F] text-[#F8F9F6] rounded-lg text-xs font-semibold transition-colors">
                                Pembahasan
                            </a>
                        @endif
                        @if(!$result->examSession->examPackage->show_result && !$result->examSession->examPackage->show_explanation)
                            <div class="flex-1 py-2 text-center text-[11px] font-medium text-[#7A8A82] italic bg-[#FAFBF9] border border-[#E6ECE7] rounded-lg">
                                Hasil &amp; Pembahasan Dirahasiakan
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-8 text-center text-xs font-medium text-[#64736B] bg-white rounded-xl border border-[#DCE3DD] p-4">
                    Belum ada riwayat ujian yang diselesaikan.
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Token Entry Modal --}}
<div id="tokenModal" class="{{ $errors->has('token') ? '' : 'hidden' }} fixed inset-0 z-[100] flex items-end sm:items-center justify-center" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    {{-- Backdrop --}}
    <div class="fixed inset-0 bg-[#0F2920]/60 backdrop-blur-xs transition-opacity" onclick="closeTokenModal()"></div>

    {{-- Modal Body --}}
    <div class="relative bg-white rounded-t-2xl sm:rounded-xl text-left overflow-hidden shadow-2xl transform transition-all w-full max-w-sm border-t sm:border border-[#DCE3DD] z-10">
        <form action="{{ route('student.exam.start') }}" method="POST">
            @csrf
            <input type="hidden" name="exam_session_id" id="modal_session_id" value="{{ old('exam_session_id') }}">

            {{-- Header --}}
            <div class="p-4 bg-[#1B4D3E] text-[#F8F9F6] border-b border-[#C9B07E]/30 flex items-start gap-3">
                <div class="w-9 h-9 bg-[#143B2F] text-[#DFCEBA] rounded-lg flex items-center justify-center border border-[#C9B07E]/30 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xs font-bold text-white" id="modal_session_title">
                        {{ old('exam_session_id') ? \App\Models\ExamSession::find(old('exam_session_id'))->title ?? 'Mulai Pengerjaan Ujian' : 'Mulai Pengerjaan Ujian' }}
                    </h3>
                    <p class="text-[11px] text-[#C8DBD2] mt-0.5">Memerlukan kode akses (token) ujian.</p>
                </div>
            </div>

            {{-- Body Content --}}
            <div class="p-5 space-y-4">
                @if($errors->has('token'))
                    <div class="p-3 bg-rose-50 border border-rose-200 rounded-lg text-[11px] font-semibold text-rose-700">
                        {{ $errors->first('token') }}
                    </div>
                @endif
                <div class="space-y-1.5">
                    <label class="text-[11px] font-semibold text-[#415049]">Token Akses</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-3.5 text-[#7A8A82]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                            </svg>
                        </span>
                        <input type="text" name="token" required placeholder="TOKEN" maxlength="10"
                               class="w-full pl-10 pr-4 border-[#DCE3DD] rounded-lg text-center font-mono-code text-xs font-bold tracking-[0.25em] text-[#1B4D3E] focus:ring-2 focus:ring-[#1B4D3E]/15 focus:border-[#1B4D3E] py-2.5 transition-all bg-[#FAFBF9] uppercase">
                    </div>
                </div>

                {{-- Alert --}}
                <div class="p-3 bg-[#EDF2EE] rounded-lg border border-[#D7E2DA]">
                    <div class="flex gap-2">
                        <svg class="w-4 h-4 text-[#1B4D3E] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-[11px] font-medium text-[#1B4D3E] leading-normal">
                            Setelah token diverifikasi, waktu pengerjaan otomatis berjalan. Pastikan internet stabil.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="p-4 bg-[#FAFBF9] border-t border-[#E2E8E3] flex gap-2.5">
                <button type="button" onclick="closeTokenModal()"
                        class="flex-1 py-2.5 bg-white hover:bg-[#F3F6F3] border border-[#D4DDD7] text-[#1A2420] rounded-lg text-xs font-semibold transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="flex-1 py-2.5 bg-[#1B4D3E] hover:bg-[#143B2F] text-[#F8F9F6] rounded-lg text-xs font-semibold transition-colors">
                    Mulai
                </button>
            </div>
        </form>
    </div>
</div>

{{-- @include('student.partials.targets-modal') --}}

@push('scripts')
<script>
    function openTokenModal(sessionId, sessionTitle) {
        document.getElementById('modal_session_id').value = sessionId;
        document.getElementById('modal_session_title').innerText = sessionTitle;
        document.getElementById('tokenModal').classList.remove('hidden');
        document.getElementById('tokenModal').classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeTokenModal() {
        document.getElementById('tokenModal').classList.add('hidden');
        document.getElementById('tokenModal').classList.remove('flex');
        document.body.style.overflow = 'auto';
    }
</script>
@endpush
@endsection
