@extends('layouts.admin')

@section('page_title', 'Perbarui Sesi Ujian')

@section('content')
<div class="w-full space-y-4" x-data="sessionForm()">
    <form action="{{ route('admin.exam-sessions.update', $examSession) }}" method="POST" @submit="submitForm($event)" class="space-y-4 v2-validate" novalidate>
        @csrf @method('PUT')

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.exam-sessions.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-[#1B4D3E] transition-colors group">
                <i class="ti ti-arrow-left text-base transition-transform group-hover:-translate-x-1"></i>
                Kembali ke Daftar Sesi
            </a>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.exam-sessions.index') }}" class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs font-bold inline-flex items-center transition">
                    Batal
                </a>
                <button type="submit" class="h-[34px] px-4 text-xs font-bold text-white bg-[#1B4D3E] hover:bg-[#143B2F] rounded-lg shadow-xs inline-flex items-center justify-center gap-1.5 transition cursor-pointer">
                    <i class="ti ti-device-floppy text-sm"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </div>

        @if($errors->any())
            <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl">
                <p class="text-xs font-bold text-rose-700 mb-1">Terjadi kesalahan input:</p>
                <ul class="list-disc list-inside text-[11px] text-rose-600 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-5 items-start">
            {{-- Left Column: Content (3/4) --}}
            <div class="lg:col-span-3 space-y-4">
                {{-- Main Configuration --}}
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-100 flex items-center gap-3 bg-slate-50/40">
                        <div class="w-8 h-8 bg-[#1B4D3E] text-white rounded-lg flex items-center justify-center shrink-0">
                            <i class="ti ti-edit text-base"></i>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Perbarui Sesi Ujian</h3>
                            <p class="text-[11px] text-slate-500">Sesuaikan waktu dan identitas sesi ujian</p>
                        </div>
                    </div>

                    <div class="p-5 space-y-3">
                        <!-- Title -->
                        <div class="field-group">
                            <label for="title" class="block text-[11px] font-bold text-slate-700 mb-1">Nama Sesi Ujian <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i class="ti ti-file-text text-sm"></i>
                                </div>
                                <input type="text" name="title" id="title" x-model="title" required
                                       class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition @error('title') border-rose-500 ring-2 ring-rose-500/20 @enderror" />
                            </div>
                            @error('title')
                                <p class="field-error-msg text-[11px] font-semibold text-rose-500 mt-1 mb-0">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Date Time grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <!-- Start Time -->
                            <div class="field-group">
                                <label for="start_time" class="block text-[11px] font-bold text-slate-700 mb-1">Waktu Mulai <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                        <i class="ti ti-calendar-time text-sm"></i>
                                    </div>
                                    <input type="text" id="start_time" name="start_time" x-model="startTime" required placeholder="Pilih Tanggal & Waktu"
                                           class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition cursor-pointer @error('start_time') border-rose-500 ring-2 ring-rose-500/20 @enderror" />
                                </div>
                                @error('start_time')
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-500 mt-1 mb-0">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- End Time -->
                            <div class="field-group">
                                <label for="end_time" class="block text-[11px] font-bold text-slate-700 mb-1">Waktu Selesai <span class="text-rose-500">*</span></label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                        <i class="ti ti-calendar-event text-sm"></i>
                                    </div>
                                    <input type="text" id="end_time" name="end_time" x-model="endTime" required placeholder="Pilih Tanggal & Waktu"
                                           class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition cursor-pointer @error('end_time') border-rose-500 ring-2 ring-rose-500/20 @enderror" />
                                </div>
                                @error('end_time')
                                    <p class="field-error-msg text-[11px] font-semibold text-rose-500 mt-1 mb-0">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Access Token --}}
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-100 flex items-center gap-3 bg-slate-50/40">
                        <div class="w-8 h-8 bg-[#1B4D3E] text-white rounded-lg flex items-center justify-center shrink-0">
                            <i class="ti ti-key text-base"></i>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Keamanan &amp; Token</h3>
                            <p class="text-[11px] text-slate-500">Kode akses pengerjaan sesi tryout</p>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="field-group max-w-md">
                            <label for="token" class="block text-[11px] font-bold text-slate-700 mb-1">Token Akses <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i class="ti ti-lock text-sm"></i>
                                </div>
                                <input type="text" name="token" id="token" x-model="token" required placeholder="AUTO-GENERATE" maxlength="10"
                                       class="w-full h-[36px] pl-8 pr-3 text-xs font-bold font-mono-code uppercase tracking-widest rounded-lg border border-slate-200 bg-white text-[#1B4D3E] focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column --}}
            <div class="lg:col-span-1 space-y-4">
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden sticky top-5">
                    <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50/40">
                        <h3 class="text-[11px] font-bold text-slate-800 uppercase tracking-wider">Konfigurasi</h3>
                    </div>
                    <div class="p-4 space-y-4">
                        {{-- Package Selection --}}
                        <div class="field-group">
                            <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Pilih Paket Ujian <span class="text-rose-500">*</span></label>
                            <div id="package-list" class="space-y-2 max-h-[260px] overflow-y-auto pr-1 custom-scrollbar">
                                @foreach($packages as $pkg)
                                    <label class="relative flex items-center p-2.5 rounded-lg border border-slate-200 cursor-pointer transition-all hover:bg-slate-50"
                                           :class="selectedPackage == {{ $pkg->id }} ? 'bg-[#EDF2EE] border-[#1B4D3E] ring-1 ring-[#1B4D3E]/20' : 'bg-white'">
                                        <input type="radio" name="exam_package_id" value="{{ $pkg->id }}" x-model="selectedPackage" class="hidden">
                                        <div class="flex-shrink-0 w-7 h-7 rounded-lg bg-[#1B4D3E] flex items-center justify-center text-white mr-2.5" x-show="selectedPackage == {{ $pkg->id }}">
                                            <i class="ti ti-check text-xs"></i>
                                        </div>
                                        <div class="flex-shrink-0 w-7 h-7 rounded-lg bg-slate-50 flex items-center justify-center text-slate-400 mr-2.5 border border-slate-200" x-show="selectedPackage != {{ $pkg->id }}">
                                            <i class="ti ti-stack-2 text-xs"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-[11px] font-bold text-slate-800 truncate" title="{{ $pkg->title }}">{{ $pkg->title }}</p>
                                            <div class="flex items-center gap-1.5 mt-0.5">
                                                <span class="text-[9px] font-bold px-1.5 py-0.5 rounded uppercase bg-slate-100 text-slate-600">{{ $pkg->type }}</span>
                                                <span class="text-[10px] font-medium text-slate-400">{{ $pkg->total_questions }} Soal</span>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- Participants --}}
                        <div class="field-group">
                            <label for="max_participants" class="block text-[11px] font-bold text-slate-700 mb-1">Limit Peserta</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i class="ti ti-users text-sm"></i>
                                </div>
                                <input type="number" name="max_participants" id="max_participants" value="{{ old('max_participants', $examSession->max_participants) }}" placeholder="Tak Terbatas"
                                       class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold font-mono-code rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition" />
                            </div>
                        </div>

                        {{-- Status Selection --}}
                        <div class="field-group">
                            <label for="status" class="block text-[11px] font-bold text-slate-700 mb-1">Status Sesi</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i class="ti ti-flag text-sm"></i>
                                </div>
                                <select name="status" id="status" x-model="status"
                                        class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition cursor-pointer">
                                    <option value="scheduled">Terjadwal</option>
                                    <option value="active">Aktif (Berjalan)</option>
                                    <option value="completed">Selesai</option>
                                    <option value="cancelled">Dibatalkan</option>
                                </select>
                            </div>
                        </div>

                        {{-- Final Actions --}}
                        <div class="pt-3 border-t border-slate-100">
                            <label class="flex items-center gap-2.5 p-2.5 rounded-lg border border-slate-200 bg-slate-50/40 cursor-pointer hover:bg-slate-50 transition-colors">
                                <input type="checkbox" name="is_active" value="1" {{ $examSession->is_active ? 'checked' : '' }} class="w-4 h-4 text-[#1B4D3E] border-slate-300 rounded focus:ring-[#1B4D3E]">
                                <span class="text-xs font-semibold text-slate-700">Aktifkan Sesi</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function sessionForm() {
        return {
            title: `{{ addslashes(old('title', $examSession->title)) }}`,
            startTime: `{{ old('start_time', $examSession->start_time->format('Y-m-d H:i')) }}`,
            endTime: `{{ old('end_time', $examSession->end_time->format('Y-m-d H:i')) }}`,
            token: `{{ old('token', $examSession->token) }}`,
            selectedPackage: `{{ old('exam_package_id', $examSession->exam_package_id) }}`,
            status: `{{ old('status', $examSession->status) }}`,

            init() {
                this.$nextTick(() => {
                    const self = this;

                    flatpickr("#start_time", {
                        enableTime: true,
                        time_24hr: true,
                        dateFormat: "Y-m-d H:i",
                        defaultDate: self.startTime,
                        onChange: function(selectedDates, dateStr) {
                            self.startTime = dateStr;
                            window.clearErr('#start_time');
                        }
                    });

                    flatpickr("#end_time", {
                        enableTime: true,
                        time_24hr: true,
                        dateFormat: "Y-m-d H:i",
                        defaultDate: self.endTime,
                        onChange: function(selectedDates, dateStr) {
                            self.endTime = dateStr;
                            window.clearErr('#end_time');
                        }
                    });
                });
            },

            submitForm(e) {
                if (this.endTime && this.startTime && this.endTime <= this.startTime) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    window.setErr('#end_time', 'Waktu selesai harus setelah waktu mulai.');
                    document.getElementById('end_time').focus();
                    return false;
                }
                if (!this.selectedPackage) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    window.setErr('#package-list', 'Wajib pilih paket ujian.');
                    return false;
                }
            }
        }
    }
</script>
@endpush
