@extends('layouts.student')

@section('page_title', 'Dashboard Peserta')
@section('page_subtitle', 'Selamat datang di portal ujian. Silakan pilih sesi simulasi aktif Anda.')

@section('content')
<div class="space-y-8">
    {{-- Session Flash Alerts --}}
    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-xs font-semibold text-rose-700">
            {{ session('error') }}
        </div>
    @endif
    @if(session('success'))
        <div class="p-4 bg-[#EDF2EE] border border-[#C6D6CA] rounded-xl text-xs font-semibold text-[#1B4D3E]">
            {{ session('success') }}
        </div>
    @endif

    {{-- Top Greeting & Summary Bar --}}
    <div class="bg-islamic-hero border border-[#143B2F] rounded-xl p-6 md:p-7 shadow-[0_12px_32px_-12px_rgba(27,77,62,0.28)] flex flex-col md:flex-row md:items-center justify-between gap-6 text-[#F8F9F6] relative overflow-hidden">
        <div class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-[#C9B07E]/40 to-transparent"></div>

        <div class="flex items-start sm:items-center gap-4 relative">
            <div class="w-12 h-12 bg-[#143B2F] text-[#DFCEBA] rounded-xl flex items-center justify-center shrink-0 border border-[#C9B07E]/35">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <rect x="5" y="5" width="14" height="14" />
                    <rect x="5" y="5" width="14" height="14" transform="rotate(45 12 12)" />
                </svg>
            </div>
            <div>
                <h2 class="text-base md:text-lg font-bold text-white tracking-tight">
                    Siap Memulai Evaluasi, <span class="font-bold text-[#DFCEBA]">{{ explode(' ', Auth::user()->name)[0] }}?</span>
                </h2>
                <p class="text-xs text-[#C8DBD2] mt-1">Pilih salah satu sesi aktif di bawah untuk mulai mengerjakan simulasi tryout.</p>
            </div>
        </div>

        <div class="flex items-center gap-3 relative">
            <div class="px-5 py-2.5 bg-[#143B2F]/90 border border-[#2A6854] rounded-lg text-center min-w-[110px]">
                <span class="block text-[10px] font-semibold text-[#B9D0C5] uppercase tracking-wider">Ujian Aktif</span>
                <span class="font-mono-code text-lg font-semibold text-white mt-0.5 block">{{ $sessions->count() }}</span>
            </div>
            <div class="px-5 py-2.5 bg-[#143B2F]/90 border border-[#2A6854] rounded-lg text-center min-w-[110px]">
                <span class="block text-[10px] font-semibold text-[#B9D0C5] uppercase tracking-wider">Selesai</span>
                <span class="font-mono-code text-lg font-semibold text-[#DFCEBA] mt-0.5 block">{{ $completedResults->count() }}</span>
            </div>
        </div>
    </div>

    {{-- Main Sections Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Left: Active Exam Sessions List --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#B5945B]"></span>
                    <h3 class="text-xs font-bold text-[#415049] uppercase tracking-wider">Sesi Ujian Tersedia</h3>
                </div>
                <span class="font-mono-code text-[11px] text-[#64736B]">{{ $sessions->count() }} sesi</span>
            </div>

            @forelse($sessions as $session)
                <div class="bg-white border border-[#DCE3DD] rounded-xl overflow-hidden hover:border-[#1B4D3E]/50 transition-colors flex flex-col md:flex-row justify-between md:items-center p-5 gap-4 group">
                    <div class="space-y-2.5 flex-1">
                        <div class="flex items-center gap-2.5 flex-wrap">
                            <span class="px-2.5 py-0.5 bg-[#EDF2EE] border border-[#D7E2DA] rounded text-[10px] font-semibold text-[#1B4D3E] uppercase tracking-wide">
                                {{ str_replace('_', ' ', $session->examPackage->type) }}
                            </span>
                            <span class="font-mono-code text-[11px] text-[#7A8A82]">#{{ $session->id }}</span>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-[#1A2420] leading-snug group-hover:text-[#1B4D3E] transition-colors">
                                {{ $session->title }}
                            </h4>
                            <p class="text-xs text-[#64736B] mt-0.5">{{ $session->examPackage->title }}</p>
                        </div>
                        <div class="flex items-center gap-5 text-xs text-[#52605A] pt-1 flex-wrap">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-[#B5945B]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Batas: {{ $session->end_time->format('d M Y, H:i') }} WIB
                            </span>
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-[#1B4D3E]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Durasi: {{ $session->examPackage->subtests->sum('duration_minutes') }} Menit
                            </span>
                        </div>
                    </div>

                    <div class="shrink-0">
                        @if($session->in_progress_result)
                            <a href="{{ route('student.exam.show', $session->in_progress_result) }}"
                               class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 bg-[#B5945B] hover:bg-[#9E7E48] text-white rounded-lg text-xs font-semibold tracking-wide transition-colors w-full md:w-auto">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                Lanjutkan
                            </a>
                        @else
                            <button type="button" onclick="openTokenModal({{ $session->id }}, '{{ addslashes($session->title) }}')"
                                    class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 bg-[#1B4D3E] hover:bg-[#143B2F] text-[#F8F9F6] rounded-lg text-xs font-semibold tracking-wide transition-colors w-full md:w-auto">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                </svg>
                                Kerjakan
                            </button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-12 flex flex-col items-center justify-center text-center bg-white rounded-xl border border-dashed border-[#C7D3CA] px-6">
                    <div class="w-11 h-11 bg-[#EDF2EE] text-[#1B4D3E] rounded-xl flex items-center justify-center mb-3.5 border border-[#D7E2DA]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                    </div>
                    <h4 class="text-xs font-bold text-[#1A2420] uppercase tracking-wider">Belum Ada Sesi Ujian Aktif</h4>
                    <p class="text-xs text-[#64736B] mt-1 max-w-sm">Saat ini tidak ada sesi evaluasi tryout yang dijadwalkan untuk Anda.</p>
                </div>
            @endforelse
        </div>

        {{-- Right: Profile Information Card --}}
        <div class="space-y-4">
            <div class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-[#B5945B]"></span>
                <h3 class="text-xs font-bold text-[#415049] uppercase tracking-wider">Identitas Peserta</h3>
            </div>

            <div class="bg-white border border-[#DCE3DD] rounded-xl p-5 space-y-4">
                <div class="flex items-center gap-3.5">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=EDF2EE&color=1B4D3E&bold=true"
                         alt="User Avatar"
                         class="w-11 h-11 rounded-lg border border-[#D7E2DA]">
                    <div class="min-w-0">
                        <h4 class="text-sm font-bold text-[#1A2420] truncate leading-snug">{{ Auth::user()->name }}</h4>
                        <span class="text-xs text-[#64736B] block mt-0.5 truncate">{{ Auth::user()->email }}</span>
                    </div>
                </div>

                <div class="border-t border-[#EDF1EE] pt-4 space-y-2.5 text-xs">
                    <div class="flex justify-between items-center py-0.5">
                        <span class="text-[#64736B]">Asal Sekolah</span>
                        <span class="font-semibold text-[#1A2420]">{{ Auth::user()->school ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between items-center py-0.5">
                        <span class="text-[#64736B]">Status Akun</span>
                        <span class="px-2 py-0.5 rounded bg-[#EDF2EE] border border-[#D7E2DA] text-[10px] font-semibold text-[#1B4D3E] uppercase tracking-wide">Peserta Aktif</span>
                    </div>

                    {{-- Kampus Tujuan (hidden temporarily)
                    <div class="pt-4 border-t border-[#EDF1EE]">
                        <div class="flex justify-between items-center mb-2.5">
                            <span class="text-[11px] font-semibold text-[#415049] uppercase tracking-wider">Pilihan Kampus Tujuan</span>
                            <button onclick="openTargetsModal()" class="text-xs font-semibold text-[#1B4D3E] hover:text-[#143B2F] hover:underline transition-colors">Ubah</button>
                        </div>
                        <div class="space-y-2">
                            @forelse($targets as $target)
                                <div class="bg-[#FAFBF9] p-3 rounded-lg border border-[#E6ECE7] flex items-start gap-2.5">
                                    <div class="w-5 h-5 bg-[#1B4D3E] text-[#F8F9F6] font-mono-code text-[10px] font-semibold rounded flex items-center justify-center shrink-0 mt-0.5">{{ $target->order }}</div>
                                    <div class="min-w-0">
                                        <div class="font-bold text-[#1A2420] text-xs leading-tight truncate">{{ $target->campusProdi->campus_name }}</div>
                                        <div class="text-[11px] text-[#52605A] mt-0.5 leading-tight">{{ $target->campusProdi->prodi_name }} ({{ $target->campusProdi->jenjang }})</div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-xs text-[#64736B] italic py-3 text-center bg-[#FAFBF9] rounded-lg border border-dashed border-[#D7E2DA]">Belum memilih kampus impian.</div>
                            @endforelse
                        </div>
                    </div>
                    --}}
                </div>
            </div>
        </div>
    </div>

    {{-- Exam History Section --}}
    <div id="riwayat-ujian" class="space-y-4 pt-2 scroll-mt-24">
        <div class="flex items-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-[#B5945B]"></span>
            <h3 class="text-xs font-bold text-[#415049] uppercase tracking-wider">Riwayat Hasil &amp; Pembahasan Ujian</h3>
        </div>

        <div class="bg-white border border-[#DCE3DD] rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#FAFBF9] border-b border-[#E2E8E3]">
                            <th class="px-6 py-3.5 text-[11px] font-bold text-[#415049] uppercase tracking-wider">Sesi &amp; Detail Paket Ujian</th>
                            <th class="px-6 py-3.5 text-[11px] font-bold text-[#415049] uppercase tracking-wider">Selesai Pada</th>
                            <th class="px-6 py-3.5 text-[11px] font-bold text-[#415049] uppercase tracking-wider text-center">Skor Akhir</th>
                            <th class="px-6 py-3.5 text-[11px] font-bold text-[#415049] uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EDF1EE]">
                        @forelse($completedResults as $result)
                            <tr class="group hover:bg-[#FAFBF9] transition-colors">
                                <td class="px-6 py-4">
                                    <span class="text-xs font-bold text-[#1A2420] block group-hover:text-[#1B4D3E] transition-colors">{{ $result->examSession->title }}</span>
                                    <span class="text-[11px] text-[#64736B] mt-0.5 block">{{ $result->examSession->examPackage->title }}</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="text-xs text-[#52605A]">{{ $result->finished_at->format('d M Y, H:i') }} WIB</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if($result->examSession->examPackage->show_result)
                                        <div class="inline-flex flex-col items-center px-3 py-1 bg-[#EDF2EE] border border-[#D7E2DA] rounded-lg">
                                            <span class="font-mono-code text-xs font-bold text-[#1B4D3E]">{{ $result->total_score }}</span>
                                            <span class="text-[9px] font-semibold text-[#52605A] uppercase tracking-wider">Poin</span>
                                        </div>
                                    @else
                                        <div class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#FAFBF9] border border-[#E2E8E3] text-[#7A8A82] mx-auto" title="Nilai dirahasiakan oleh pengawas">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        @if($result->examSession->examPackage->show_result)
                                            <a href="{{ route('student.exam.results', $result) }}" class="px-3.5 py-1.5 bg-white hover:bg-[#FAFBF9] border border-[#D4DDD7] text-[#1A2420] rounded-lg text-xs font-semibold transition-colors">
                                                Lihat Hasil
                                            </a>
                                        @endif
                                        @if($result->examSession->examPackage->show_explanation)
                                            <a href="{{ route('student.exam.explanation', $result) }}" class="px-3.5 py-1.5 bg-[#1B4D3E] hover:bg-[#143B2F] text-[#F8F9F6] rounded-lg text-xs font-semibold transition-colors">
                                                Pembahasan
                                            </a>
                                        @endif
                                        @if(!$result->examSession->examPackage->show_result && !$result->examSession->examPackage->show_explanation)
                                            <span class="text-xs text-[#7A8A82] italic">Belum tersedia</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-xs font-medium text-[#64736B]">
                                    Belum ada riwayat ujian yang diselesaikan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Token Entry Modal --}}
<div id="tokenModal" class="{{ $errors->has('token') ? '' : 'hidden' }} fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-[#0F2920]/60 backdrop-blur-xs transition-opacity" onclick="closeTokenModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-middle bg-white rounded-xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-[#DCE3DD]">
            <form action="{{ route('student.exam.start') }}" method="POST">
                @csrf
                <input type="hidden" name="exam_session_id" id="modal_session_id" value="{{ old('exam_session_id') }}">

                {{-- Header --}}
                <div class="p-5 bg-[#1B4D3E] text-[#F8F9F6] border-b border-[#C9B07E]/30 flex items-start gap-3.5">
                    <div class="w-10 h-10 bg-[#143B2F] text-[#DFCEBA] rounded-lg flex items-center justify-center border border-[#C9B07E]/30 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white" id="modal_session_title">{{ old('exam_session_id') ? \App\Models\ExamSession::find(old('exam_session_id'))->title ?? 'Mulai Pengerjaan Ujian' : 'Mulai Pengerjaan Ujian' }}</h3>
                        <p class="text-xs text-[#C8DBD2] mt-0.5">Sesi ujian ini memerlukan verifikasi kode akses (token).</p>
                    </div>
                </div>

                {{-- Body --}}
                <div class="p-6 space-y-4">
                    @if($errors->has('token'))
                        <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-lg text-xs font-semibold text-rose-700">
                            {{ $errors->first('token') }}
                        </div>
                    @endif
                    <div class="space-y-1.5">
                        <label class="text-xs font-semibold text-[#415049]">Token Akses</label>
                        <div class="relative flex items-center">
                            <span class="absolute left-3.5 text-[#7A8A82]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                                </svg>
                            </span>
                            <input type="text" name="token" required placeholder="MASUKKAN TOKEN" maxlength="10"
                                   class="w-full pl-10 pr-4 border-[#DCE3DD] rounded-lg text-center font-mono-code text-sm font-bold tracking-[0.25em] text-[#1B4D3E] focus:ring-2 focus:ring-[#1B4D3E]/15 focus:border-[#1B4D3E] py-3 transition-all bg-[#FAFBF9] uppercase">
                        </div>
                    </div>

                    <div class="p-3.5 bg-[#EDF2EE] rounded-lg border border-[#D7E2DA]">
                        <div class="flex gap-2.5">
                            <svg class="w-4 h-4 text-[#1B4D3E] mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <p class="text-[11px] font-medium text-[#1B4D3E] leading-normal">
                                Setelah token diverifikasi, waktu pengerjaan akan segera berjalan secara otomatis. Pastikan koneksi internet Anda stabil.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="p-5 bg-[#FAFBF9] border-t border-[#E2E8E3] flex gap-3">
                    <button type="button" onclick="closeTokenModal()"
                            class="flex-1 py-2.5 bg-white hover:bg-[#F3F6F3] border border-[#D4DDD7] text-[#1A2420] rounded-lg text-xs font-semibold transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                            class="flex-1 py-2.5 bg-[#1B4D3E] hover:bg-[#143B2F] text-[#F8F9F6] rounded-lg text-xs font-semibold transition-colors">
                        Mulai Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- @include('student.partials.targets-modal') --}}

@push('scripts')
<script>
    function openTokenModal(sessionId, sessionTitle) {
        document.getElementById('modal_session_id').value = sessionId;
        document.getElementById('modal_session_title').innerText = sessionTitle;
        document.getElementById('tokenModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeTokenModal() {
        document.getElementById('tokenModal').classList.add('hidden');
        document.body.style.overflow = 'auto';
    }
</script>
@endpush
@endsection
