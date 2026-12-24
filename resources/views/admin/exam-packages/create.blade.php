@extends('layouts.admin')

@section('page_title', 'Buat Paket Tryout Baru')

@section('content')
<div class="w-full space-y-4" x-data="packageForm()">
    <form action="{{ route('admin.exam-packages.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 v2-validate" novalidate>
        @csrf

        @if(session('error'))
            <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl flex items-center gap-3">
                <i class="ti ti-alert-circle text-lg text-rose-600 shrink-0"></i>
                <p class="text-xs font-semibold text-rose-700">{{ session('error') }}</p>
            </div>
        @endif

        @if($errors->any())
            <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl">
                <p class="text-xs font-bold text-rose-700 mb-1">Terdapat kesalahan pengisian form:</p>
                <ul class="list-disc list-inside text-[11px] text-rose-600 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div>
                <a href="{{ route('admin.exam-packages.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-[#1B4D3E] transition-colors mb-1 group">
                    <i class="ti ti-arrow-left text-sm transition-transform group-hover:-translate-x-1"></i>
                    Kembali ke Daftar Paket
                </a>
                <h1 class="text-xl font-bold text-slate-900 tracking-tight">Buat Paket Tryout Baru</h1>
                <p class="text-xs text-slate-500 mt-0.5">Konfigurasikan judul, tipe akses, dan rincian subtest tryout Anda.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.exam-packages.index') }}" class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs font-bold inline-flex items-center transition">
                    Batal
                </a>
                <button type="submit" class="h-[34px] px-4 text-xs font-bold text-white bg-[#1B4D3E] hover:bg-[#143B2F] rounded-lg shadow-xs inline-flex items-center justify-center gap-1.5 transition cursor-pointer">
                    <i class="ti ti-device-floppy text-sm"></i>
                    <span>Simpan Paket</span>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-5 items-start">
            {{-- Left Column: Main Configuration --}}
            <div class="lg:col-span-3 space-y-4">
                {{-- Basic Details --}}
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-100 flex items-center gap-3 bg-slate-50/40">
                        <div class="w-8 h-8 bg-[#1B4D3E] text-white rounded-lg flex items-center justify-center shrink-0">
                            <i class="ti ti-books text-base"></i>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Informasi Dasar Paket</h3>
                            <p class="text-[11px] text-slate-500">Tentukan judul dan deskripsi lengkap dari paket ujian</p>
                        </div>
                    </div>
                    <div class="p-5 space-y-3">
                        <!-- Title -->
                        <div class="field-group">
                            <label for="title" class="block text-[11px] font-bold text-slate-700 mb-1">Judul Paket <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                    <i class="ti ti-file-text text-sm"></i>
                                </div>
                                <input type="text" name="title" id="title" x-model="title" required placeholder="Contoh: Tryout Akbar Nasional Vol. 1"
                                       class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition @error('title') border-rose-500 ring-2 ring-rose-500/20 @enderror" />
                            </div>
                            @error('title')
                                <p class="field-error-msg text-[11px] font-semibold text-rose-500 mt-1 mb-0">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="field-group">
                            <label for="description" class="block text-[11px] font-bold text-slate-700 mb-1">Deskripsi <span class="text-rose-500">*</span></label>
                            <div class="relative">
                                <div class="absolute top-2.5 left-0 pl-2.5 flex items-start pointer-events-none text-slate-400 z-10">
                                    <i class="ti ti-notes text-sm"></i>
                                </div>
                                <textarea name="description" id="description" x-model="description" rows="3" required placeholder="Jelaskan detail paket ujian ini..."
                                          class="w-full pl-8 pr-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition resize-none @error('description') border-rose-500 ring-2 ring-rose-500/20 @enderror"></textarea>
                            </div>
                            @error('description')
                                <p class="field-error-msg text-[11px] font-semibold text-rose-500 mt-1 mb-0">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Subtest Builder --}}
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between bg-slate-50/40">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-[#EDF2EE] text-[#1B4D3E] border border-[#D7E2DA] rounded-lg flex items-center justify-center shrink-0">
                                <i class="ti ti-layers-subtract text-base"></i>
                            </div>
                            <div>
                                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Konfigurasi Subtest <span class="text-rose-500">*</span></h3>
                                <p class="text-[11px] text-slate-500">Susun materi uji beserta durasi dan alokasi soal</p>
                            </div>
                        </div>
                        <button type="button" @click="addSubtest()" class="h-[32px] px-3 bg-[#EDF2EE] text-[#1B4D3E] hover:bg-[#DCE7DF] border border-[#D7E2DA] rounded-lg text-xs font-bold inline-flex items-center gap-1.5 transition">
                            <i class="ti ti-plus text-sm"></i>
                            Tambah Subtest
                        </button>
                    </div>

                    {{-- Summary Statistics Bar --}}
                    <div class="bg-slate-50/60 border-b border-slate-100 px-5 py-2.5 flex flex-wrap gap-5 items-center">
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] text-slate-500 uppercase font-bold tracking-wider">Total Subtest:</span>
                            <span class="font-mono-code text-xs font-bold text-[#1B4D3E] bg-white px-2 py-0.5 rounded border border-slate-200" x-text="subtests.length"></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] text-slate-500 uppercase font-bold tracking-wider">Total Durasi:</span>
                            <span class="font-mono-code text-xs font-bold text-[#1B4D3E] bg-white px-2 py-0.5 rounded border border-slate-200"><span x-text="calculateTotalDuration()"></span> Menit</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] text-slate-500 uppercase font-bold tracking-wider">Total Soal:</span>
                            <span class="font-mono-code text-xs font-bold text-[#1B4D3E] bg-white px-2 py-0.5 rounded border border-slate-200" x-text="calculateTotalQuestions()"></span>
                        </div>
                    </div>

                    <div class="p-5 space-y-3">
                        <template x-for="(subtest, index) in subtests" :key="subtest.id">
                            <div class="p-3.5 rounded-xl border border-slate-200/80 bg-slate-50/30 flex flex-col md:flex-row md:items-end gap-3 hover:border-[#1B4D3E]/40 transition-colors">
                                <div class="flex-shrink-0 w-7 h-[36px] bg-white border border-slate-200 rounded-lg flex items-center justify-center font-mono-code text-xs font-bold text-slate-600" x-text="index + 1"></div>

                                <div class="flex-grow grid grid-cols-1 md:grid-cols-4 gap-3">
                                    <!-- Subject -->
                                    <div class="field-group md:col-span-2">
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Materi Uji <span class="text-rose-500">*</span></label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                                <i class="ti ti-book-2 text-sm"></i>
                                            </div>
                                            <select :name="`subtests[${index}][subject_id]`" x-model="subtest.subject_id" required
                                                    class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition">
                                                <option value="">Pilih Materi Uji...</option>
                                                @foreach($subjects as $subject)
                                                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Duration -->
                                    <div class="field-group">
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Durasi (Menit) <span class="text-rose-500">*</span></label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                                <i class="ti ti-clock text-sm"></i>
                                            </div>
                                            <input type="number" :name="`subtests[${index}][duration_minutes]`" x-model="subtest.duration_minutes" required min="1"
                                                   class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold font-mono-code rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition" />
                                        </div>
                                    </div>

                                    <!-- Questions count -->
                                    <div class="field-group">
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">Jumlah Soal <span class="text-rose-500">*</span></label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                                <i class="ti ti-list-numbers text-sm"></i>
                                            </div>
                                            <input type="number" :name="`subtests[${index}][total_questions]`" x-model="subtest.total_questions" required min="1"
                                                   class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold font-mono-code rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition" />
                                            <input type="hidden" :name="`subtests[${index}][order]`" :value="index">
                                        </div>
                                    </div>
                                </div>

                                <button type="button" @click="removeSubtest(index)" x-show="subtests.length > 1"
                                        class="flex-shrink-0 w-[36px] h-[36px] text-slate-400 hover:text-rose-600 hover:bg-rose-50 border border-slate-200 bg-white rounded-lg flex items-center justify-center transition">
                                    <i class="ti ti-trash text-base"></i>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Right Column: Settings Sidebar --}}
            <div class="lg:col-span-1 space-y-4">
                <div class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden sticky top-6">
                    <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50/40">
                        <h3 class="text-[11px] font-bold text-slate-800 uppercase tracking-wider">Atribut Paket</h3>
                    </div>
                    <div class="p-4 space-y-4">
                        <div class="space-y-1.5">
                            <label class="block text-[11px] font-bold text-slate-700">Status Publikasi</label>
                            <label class="flex items-center justify-between p-2.5 rounded-lg border border-slate-200 bg-slate-50/40 cursor-pointer hover:bg-slate-50 transition">
                                <span class="text-xs font-semibold text-slate-700">Aktifkan Paket</span>
                                <div class="relative inline-flex items-center">
                                    <input type="checkbox" name="is_active" value="1" checked class="sr-only peer">
                                    <div class="w-9 h-5 bg-slate-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#1B4D3E]"></div>
                                </div>
                            </label>
                        </div>

                        <div class="space-y-2.5">
                            <label class="block text-[11px] font-bold text-slate-700">Jenis Akses</label>
                            <div class="grid grid-cols-2 gap-2">
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="type" value="free" x-model="packageType" class="peer sr-only">
                                    <div class="p-2.5 border border-slate-200 rounded-lg text-center peer-checked:border-[#1B4D3E] peer-checked:bg-[#EDF2EE] transition flex flex-col items-center gap-1">
                                        <i class="ti ti-gift text-base text-slate-400 peer-checked:text-[#1B4D3E]"></i>
                                        <span class="text-[11px] font-bold text-slate-700">Gratis</span>
                                    </div>
                                </label>
                                <label class="relative cursor-pointer">
                                    <input type="radio" name="type" value="premium" x-model="packageType" class="peer sr-only">
                                    <div class="p-2.5 border border-slate-200 rounded-lg text-center peer-checked:border-[#1B4D3E] peer-checked:bg-[#EDF2EE] transition flex flex-col items-center gap-1">
                                        <i class="ti ti-crown text-base text-slate-400 peer-checked:text-[#1B4D3E]"></i>
                                        <span class="text-[11px] font-bold text-slate-700">Premium</span>
                                    </div>
                                </label>
                            </div>

                            <div x-show="packageType === 'premium'" x-transition class="field-group">
                                <label for="price" class="block text-[11px] font-bold text-slate-700 mb-1">Harga (IDR)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                        <i class="ti ti-coin text-sm"></i>
                                    </div>
                                    <input type="number" name="price" id="price" value="{{ old('price') }}" placeholder="50000"
                                           class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold font-mono-code rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition" />
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2 pt-3 border-t border-slate-100">
                            <label class="block text-[11px] font-bold text-slate-700">Fitur Hasil &amp; Pembahasan</label>

                            <label class="flex items-center justify-between p-2.5 rounded-lg border border-slate-200 bg-slate-50/40 cursor-pointer hover:bg-slate-50 transition">
                                <span class="text-xs font-semibold text-slate-700">Tampilkan Hasil</span>
                                <div class="relative inline-flex items-center">
                                    <input type="checkbox" name="show_result" value="1" checked class="sr-only peer">
                                    <div class="w-9 h-5 bg-slate-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#1B4D3E]"></div>
                                </div>
                            </label>

                            <label class="flex items-center justify-between p-2.5 rounded-lg border border-slate-200 bg-slate-50/40 cursor-pointer hover:bg-slate-50 transition">
                                <span class="text-xs font-semibold text-slate-700">Tampilkan Pembahasan</span>
                                <div class="relative inline-flex items-center">
                                    <input type="checkbox" name="show_explanation" value="1" checked class="sr-only peer">
                                    <div class="w-9 h-5 bg-slate-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-[#1B4D3E]"></div>
                                </div>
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
    function packageForm() {
        return {
            title: `{{ addslashes(old('title', '')) }}`,
            description: `{{ addslashes(old('description', '')) }}`,
            packageType: '{{ old("type", "free") }}',
            subtests: [
                { id: Date.now(), subject_id: '', duration_minutes: 30, total_questions: 15 }
            ],

            addSubtest() {
                this.subtests.push({
                    id: Date.now() + Math.random(),
                    subject_id: '',
                    duration_minutes: 30,
                    total_questions: 15
                });
            },

            removeSubtest(index) {
                if (this.subtests.length > 1) {
                    this.subtests.splice(index, 1);
                }
            },

            calculateTotalDuration() {
                return this.subtests.reduce((total, sub) => total + (parseInt(sub.duration_minutes) || 0), 0);
            },

            calculateTotalQuestions() {
                return this.subtests.reduce((total, sub) => total + (parseInt(sub.total_questions) || 0), 0);
            }
        }
    }
</script>
@endpush
