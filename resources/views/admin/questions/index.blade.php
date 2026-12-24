@extends('layouts.admin')

@section('page_title', 'Bank Soal')

@section('content')

@if(!request('subject_id'))
    <!-- ========================================== -->
    <!-- DEFAULT STATE: SUBJECTS OVERVIEW           -->
    <!-- ========================================== -->
    <div class="w-full space-y-3.5">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <i class="ti ti-help-hexagon text-[#1B4D3E]"></i>
                    <span>Bank Soal</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">Pilih kategori materi uji di bawah ini untuk mengelola butir soal.</p>
            </div>
            <nav class="flex items-center text-xs text-slate-400 font-medium">
                <span>Dashboard</span>
                <span class="mx-2 text-slate-300">/</span>
                <span class="text-slate-700 font-semibold">Bank Soal</span>
            </nav>
        </div>

        <!-- Statistic Cards Strip -->
        <div class="relative overflow-hidden rounded-xl text-white shadow-xs"
             style="background: linear-gradient(135deg, #1B4D3E, #133429);">
            <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">
                <div class="p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Materi Uji</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-code tabular-nums block leading-tight">{{ $subjects->count() }}</span>
                        <span class="text-[10px] text-white/60 block">Kategori subtest terdaftar</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.15] group-hover:text-white/[0.25] transition">
                        <i class="ti ti-book-2 text-3xl"></i>
                    </div>
                </div>

                <div class="p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Butir Soal</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-code tabular-nums block leading-tight">{{ number_format($subjects->sum('questions_count')) }}</span>
                        <span class="text-[10px] text-white/60 block">Seluruh materi uji</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.15] group-hover:text-white/[0.25] transition">
                        <i class="ti ti-database text-3xl"></i>
                    </div>
                </div>

                <div class="p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Komponen Ujian</span>
                        <span class="text-lg sm:text-xl font-black text-[#DFCEBA] font-mono-code tabular-nums block leading-tight">TPS &amp; Literasi</span>
                        <span class="text-[10px] text-white/60 block">Standar UTBK-SNBT</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.15] group-hover:text-white/[0.25] transition">
                        <i class="ti ti-certificate text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Subject Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
            @foreach($subjects as $subj)
                @php
                    $cardColor = $subj->color ?? '#1B4D3E';
                @endphp
                <a href="{{ route('admin.questions.index', ['subject_id' => $subj->id]) }}"
                   class="bg-white border border-slate-200/80 rounded-xl p-3.5 shadow-2xs hover:shadow-xs hover:border-[#1B4D3E]/50 transition-all duration-200 group flex flex-col justify-between">
                    <div>
                        <div class="pb-2 mb-2.5 border-b border-slate-100 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider text-white font-mono-code"
                                      style="background-color: {{ $cardColor }};">
                                    {{ $subj->code ?? $subj->component }}
                                </span>
                                <span class="text-[11px] font-semibold text-slate-400">{{ $subj->component }}</span>
                            </div>
                            <i class="ti ti-chevron-right text-sm text-slate-400 group-hover:text-[#1B4D3E] group-hover:translate-x-0.5 transition-all"></i>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg flex items-center justify-center font-bold text-sm text-white shrink-0"
                                 style="background-color: {{ $cardColor }};">
                                {{ substr($subj->name, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-xs sm:text-sm font-bold text-slate-800 group-hover:text-[#1B4D3E] transition-colors truncate">
                                    {{ $subj->name }}
                                </h3>
                                <p class="text-[11px] text-slate-400 truncate mt-0.5">
                                    {{ $subj->description ? Str::limit($subj->description, 40) : 'Klik untuk kelola soal' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-[11px] font-medium text-slate-500">Jumlah Soal</span>
                        <span class="font-mono-code text-xs font-bold text-[#1B4D3E] bg-[#EDF2EE] border border-[#D7E2DA] px-2 py-0.5 rounded-md">
                            {{ $subj->questions_count }} Soal
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

@else
    <!-- ========================================== -->
    <!-- DETAIL STATE: QUESTIONS OF SUBJECT         -->
    <!-- ========================================== -->
    @php
        $selectedSubj = $subjects->firstWhere('id', request('subject_id'));
        $subjColor = $selectedSubj->color ?? '#1B4D3E';
    @endphp

    <div class="w-full space-y-3.5" x-data="{
        viewMode: 'list',
        showImportWordModal: false,
        selectedQuestions: [],
        allQuestionIds: {{ json_encode($questions->pluck('id')->toArray()) }},
        get allSelected() {
            return this.allQuestionIds.length > 0 && this.allQuestionIds.every(id => this.selectedQuestions.includes(id));
        },
        toggleSelectAll() {
            if (this.allSelected) {
                this.selectedQuestions = [];
            } else {
                this.selectedQuestions = [...this.allQuestionIds];
            }
        }
    }">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <a href="{{ route('admin.questions.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#1B4D3E] hover:text-[#143B2F] hover:underline mb-1">
                    <i class="ti ti-arrow-left text-sm"></i>
                    Kembali ke Materi Uji
                </a>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                    <span class="w-6 h-6 rounded-md text-white text-xs font-bold inline-flex items-center justify-center shrink-0" style="background-color: {{ $subjColor }}">
                        {{ substr($selectedSubj->name ?? 'M', 0, 1) }}
                    </span>
                    <span>Bank Soal: {{ $selectedSubj->name ?? '' }}</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">Kelola daftar butir soal, kunci jawaban, dan pembahasan untuk materi ini.</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                        x-show="selectedQuestions.length > 0"
                        @click="confirmBulkDeleteQuestions(selectedQuestions)"
                        x-transition
                        class="inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-lg text-xs shadow-xs transition active:scale-95 cursor-pointer"
                        x-cloak>
                    <i class="ti ti-trash text-sm"></i>
                    <span>Hapus (<span x-text="selectedQuestions.length"></span>)</span>
                </button>

                <button type="button" @click="showImportWordModal = true"
                        class="inline-flex items-center gap-1.5 h-[34px] px-3.5 bg-white border border-slate-200/80 hover:bg-slate-50 text-slate-700 font-bold rounded-lg text-xs shadow-2xs transition active:scale-95 cursor-pointer">
                    <i class="ti ti-file-text text-sm text-[#1B4D3E]"></i>
                    <span>Import Word</span>
                </button>

                <a href="{{ route('admin.questions.create', ['subject_id' => request('subject_id')]) }}"
                   class="inline-flex items-center gap-1.5 h-[34px] px-4 text-white font-bold rounded-lg text-xs shadow-xs transition active:scale-95 hover:opacity-90"
                   style="background: linear-gradient(135deg, #1B4D3E, #133429);">
                    <i class="ti ti-plus text-sm"></i>
                    <span>Tambah Soal</span>
                </a>
            </div>
        </div>

        <!-- Statistic Cards Strip -->
        <div class="relative overflow-hidden rounded-xl text-white shadow-xs"
             style="background: linear-gradient(135deg, #1B4D3E, #133429);">
            <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-white/15 relative z-10">
                <div class="p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Total Soal</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-code tabular-nums block leading-tight">{{ number_format($questions->total()) }}</span>
                        <span class="text-[10px] text-white/60 block">Materi {{ $selectedSubj->name ?? '' }}</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.15] group-hover:text-white/[0.25] transition">
                        <i class="ti ti-list-details text-3xl"></i>
                    </div>
                </div>

                <div class="p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Komponen</span>
                        <span class="text-lg sm:text-xl font-black text-[#DFCEBA] font-mono-code tabular-nums block leading-tight">{{ $selectedSubj->component ?? '-' }}</span>
                        <span class="text-[10px] text-white/60 block">Kategori subtest</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.15] group-hover:text-white/[0.25] transition">
                        <i class="ti ti-category text-3xl"></i>
                    </div>
                </div>

                <div class="p-3.5 flex items-center justify-between group">
                    <div class="space-y-0.5">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-white/75 block">Ditampilkan</span>
                        <span class="text-lg sm:text-xl font-black text-white font-mono-code tabular-nums block leading-tight">{{ $questions->count() }}</span>
                        <span class="text-[10px] text-white/60 block">Halaman {{ $questions->currentPage() }} dari {{ $questions->lastPage() }}</span>
                    </div>
                    <div class="shrink-0 pl-2 text-white/[0.15] group-hover:text-white/[0.25] transition">
                        <i class="ti ti-file-check text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Toolbar & View Switcher -->
        <div class="rounded-xl bg-white border border-slate-200/80 p-3 shadow-2xs space-y-2.5">
            <form action="{{ route('admin.questions.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2 items-center">
                <input type="hidden" name="subject_id" value="{{ request('subject_id') }}">

                <div class="lg:col-span-6 relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i class="ti ti-search text-sm"></i>
                    </div>
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                           class="w-full h-[34px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition"
                           placeholder="Cari konten pertanyaan atau stimulus...">
                </div>

                <div class="lg:col-span-4 relative">
                    <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                        <i class="ti ti-category text-sm"></i>
                    </div>
                    <select name="type" onchange="this.form.submit()"
                            class="w-full h-[34px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition cursor-pointer">
                        <option value="">Semua Tipe Soal</option>
                        <option value="pilihan_ganda" @selected(request('type') == 'pilihan_ganda')>Pilihan Ganda</option>
                        <option value="pilihan_ganda_kompleks" @selected(request('type') == 'pilihan_ganda_kompleks')>PG Kompleks</option>
                        <option value="benar_salah" @selected(request('type') == 'benar_salah')>Benar / Salah</option>
                        <option value="menjodohkan" @selected(request('type') == 'menjodohkan')>Menjodohkan</option>
                        <option value="isian_singkat" @selected(request('type') == 'isian_singkat')>Isian Singkat</option>
                        <option value="essai" @selected(request('type') == 'essai')>Essai</option>
                    </select>
                </div>

                <div class="lg:col-span-2 flex items-center gap-1.5">
                    <button type="submit" class="flex-1 h-[34px] px-4 bg-[#1B4D3E] hover:bg-[#143B2F] text-white font-bold text-xs rounded-lg shadow-xs transition cursor-pointer inline-flex items-center justify-center gap-1.5">
                        <i class="ti ti-filter text-sm"></i>
                        <span>Cari</span>
                    </button>

                    @if(request('search') || request('type'))
                        <a href="{{ route('admin.questions.index', ['subject_id' => request('subject_id')]) }}"
                           class="h-[34px] w-[34px] shrink-0 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 inline-flex items-center justify-center transition"
                           title="Reset Filter">
                            <i class="ti ti-rotate-clockwise text-sm"></i>
                        </a>
                    @endif
                </div>
            </form>

            <!-- Info, Select All & View Switcher -->
            <div class="pt-2.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-2 text-xs">
                <div class="flex items-center gap-3">
                    <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" @change="toggleSelectAll()" :checked="allSelected"
                               class="w-4 h-4 rounded border-slate-300 text-[#1B4D3E] focus:ring-[#1B4D3E]/20 cursor-pointer">
                        <span class="text-xs font-bold text-slate-700">Pilih Semua</span>
                    </label>
                    <span class="text-slate-300">|</span>
                    <span class="text-[11px] font-semibold text-slate-500">
                        Menampilkan <strong class="font-mono-code text-slate-800">{{ $questions->count() }}</strong> dari <strong class="font-mono-code text-slate-800">{{ $questions->total() }}</strong> soal
                    </span>
                </div>

                <!-- Switcher Kartu / Tabel -->
                <div class="flex items-center bg-slate-100 p-0.5 rounded-lg border border-slate-200/80">
                    <button type="button" @click="viewMode = 'list'"
                            :class="viewMode === 'list' ? 'bg-white text-[#1B4D3E] font-bold shadow-2xs' : 'text-slate-500 hover:text-slate-700 font-medium'"
                            class="flex items-center gap-1.5 px-3 py-1 rounded-md text-[11px] transition cursor-pointer">
                        <i class="ti ti-layout-grid text-xs"></i>
                        <span>Kartu</span>
                    </button>
                    <button type="button" @click="viewMode = 'table'"
                            :class="viewMode === 'table' ? 'bg-white text-[#1B4D3E] font-bold shadow-2xs' : 'text-slate-500 hover:text-slate-700 font-medium'"
                            class="flex items-center gap-1.5 px-3 py-1 rounded-md text-[11px] transition cursor-pointer">
                        <i class="ti ti-table text-xs"></i>
                        <span>Tabel</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- VIEW 1: GRID CARDS VIEW -->
        <div x-show="viewMode === 'list'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
            @forelse($questions as $question)
                @php
                    $itemIndex = ($questions->currentPage() - 1) * $questions->perPage() + $loop->iteration;
                    $diffColors = [
                        'mudah' => 'text-emerald-700 bg-emerald-50 border-emerald-200',
                        'sedang' => 'text-amber-700 bg-amber-50 border-amber-200',
                        'sulit' => 'text-rose-700 bg-rose-50 border-rose-200',
                    ];
                @endphp
                <div class="bg-white border border-slate-200/80 rounded-xl p-3.5 shadow-2xs hover:shadow-xs hover:border-[#1B4D3E]/40 transition-all duration-200 group flex flex-col justify-between"
                     :class="selectedQuestions.includes({{ $question->id }}) ? 'border-[#1B4D3E] bg-[#EDF2EE]/40 ring-1 ring-[#1B4D3E]/20' : ''">
                    <div>
                        <!-- Card Header -->
                        <div class="pb-2 mb-2.5 border-b border-slate-100 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" value="{{ $question->id }}" x-model.number="selectedQuestions"
                                       class="w-3.5 h-3.5 rounded border-slate-300 text-[#1B4D3E] focus:ring-[#1B4D3E]/20 cursor-pointer">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider text-white font-mono-code"
                                      style="background-color: {{ $subjColor }};">
                                    {{ str_replace('_', ' ', $question->type) }}
                                </span>
                                <span class="text-[11px] font-bold text-slate-400 font-mono-code">#{{ $itemIndex }}</span>
                            </div>

                            <div class="flex items-center gap-1">
                                <a href="{{ route('admin.questions.show', $question) }}"
                                   class="w-6 h-6 rounded-md bg-[#EDF2EE] hover:bg-[#DCE7DF] text-[#1B4D3E] inline-flex items-center justify-center transition"
                                   title="Lihat Detail">
                                    <i class="ti ti-eye text-xs"></i>
                                </a>
                                <a href="{{ route('admin.questions.edit', $question) }}"
                                   class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 inline-flex items-center justify-center transition"
                                   title="Edit Soal">
                                    <i class="ti ti-edit text-xs"></i>
                                </a>
                                <form id="delete-form-{{ $question->id }}" action="{{ route('admin.questions.destroy', $question) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" @click="confirmDelete({{ $question->id }})"
                                            class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center transition cursor-pointer"
                                            title="Hapus Soal">
                                        <i class="ti ti-trash text-xs"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <a href="{{ route('admin.questions.show', $question) }}" class="block text-xs font-semibold text-slate-800 hover:text-[#1B4D3E] transition-colors line-clamp-3 leading-relaxed min-h-[3.2rem]">
                            {!! strip_tags($question->content) ?: '<span class="italic text-slate-400">(Soal berupa gambar / media)</span>' !!}
                        </a>
                    </div>

                    <!-- Card Footer -->
                    <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2 text-[11px]">
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <span class="font-mono-code font-bold text-[#1B4D3E] bg-[#EDF2EE] px-2 py-0.5 rounded">
                                +{{ $question->points }} Poin
                            </span>
                            @if($question->difficulty)
                                <span class="font-bold px-2 py-0.5 rounded border capitalize {{ $diffColors[$question->difficulty] ?? 'text-slate-600 bg-slate-100 border-slate-200' }}">
                                    {{ $question->difficulty }}
                                </span>
                            @endif
                        </div>

                        @if($question->passageGroup)
                            <span class="text-[10px] text-[#1B4D3E] font-semibold truncate max-w-[110px]" title="{{ $question->passageGroup->title }}">
                                <i class="ti ti-files text-xs"></i> {{ Str::limit($question->passageGroup->title, 14) }}
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full py-12 text-center bg-white rounded-xl border border-slate-200/80 shadow-2xs">
                    <div class="w-11 h-11 rounded-xl bg-[#EDF2EE] text-[#1B4D3E] flex items-center justify-center mx-auto mb-3 border border-[#D7E2DA]">
                        <i class="ti ti-notes-off text-xl"></i>
                    </div>
                    <h4 class="text-sm font-bold text-slate-800">Belum ada soal ditemukan</h4>
                    <p class="text-xs text-slate-400 mt-1">Silakan tambahkan butir soal atau lakukan import file Word.</p>
                </div>
            @endforelse
        </div>

        <!-- VIEW 2: TABLE VIEW -->
        <div x-show="viewMode === 'table'" class="rounded-xl bg-white border border-slate-200/80 shadow-2xs overflow-hidden" x-cloak>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="text-white" style="background-color: #1B4D3E;">
                            <th colspan="6" class="px-3.5 py-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2 text-xs font-bold">
                                        <i class="ti ti-list-details text-sm text-[#DFCEBA]"></i>
                                        <span>Daftar Soal — {{ $selectedSubj->name ?? '' }}</span>
                                    </div>
                                    <span class="text-[11px] font-semibold text-white/80 font-mono-code">Total: {{ $questions->total() }} Data</span>
                                </div>
                            </th>
                        </tr>
                        <tr class="text-[11px] font-bold uppercase tracking-wider text-white/90" style="background-color: #143B2F;">
                            <th class="py-2 px-3 w-10 text-center">
                                <input type="checkbox" @change="toggleSelectAll()" :checked="allSelected" class="w-3.5 h-3.5 rounded border-white/40 text-[#1B4D3E] bg-white/20 cursor-pointer">
                            </th>
                            <th class="py-2 px-3 w-12 text-center">No</th>
                            <th class="py-2 px-3">Konten Pertanyaan</th>
                            <th class="py-2 px-3 w-36">Tipe</th>
                            <th class="py-2 px-3 w-28 text-center">Kesulitan / Poin</th>
                            <th class="py-2 px-3 w-28 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @forelse($questions as $question)
                            @php
                                $itemIndex = ($questions->currentPage() - 1) * $questions->perPage() + $loop->iteration;
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-2 px-3 text-center">
                                    <input type="checkbox" value="{{ $question->id }}" x-model.number="selectedQuestions"
                                           class="w-3.5 h-3.5 rounded border-slate-300 text-[#1B4D3E] cursor-pointer">
                                </td>
                                <td class="py-2 px-3 text-center font-mono-code text-slate-500 font-semibold">{{ $itemIndex }}</td>
                                <td class="py-2 px-3 max-w-md">
                                    <a href="{{ route('admin.questions.show', $question) }}" class="font-semibold text-slate-800 hover:text-[#1B4D3E] line-clamp-2">
                                        {!! strip_tags($question->content) ?: '<span class="italic text-slate-400">(Media / Gambar)</span>' !!}
                                    </a>
                                </td>
                                <td class="py-2 px-3 whitespace-nowrap">
                                    <span class="px-2 py-0.5 rounded bg-[#EDF2EE] text-[#1B4D3E] border border-[#D7E2DA] text-[10px] font-bold uppercase">
                                        {{ str_replace('_', ' ', $question->type) }}
                                    </span>
                                </td>
                                <td class="py-2 px-3 text-center whitespace-nowrap">
                                    <span class="font-mono-code font-bold text-[#1B4D3E]">+{{ $question->points }}</span>
                                    @if($question->difficulty)
                                        <span class="text-[10px] text-slate-500 capitalize block">{{ $question->difficulty }}</span>
                                    @endif
                                </td>
                                <td class="py-2 px-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('admin.questions.show', $question) }}" class="w-6 h-6 rounded-md bg-[#EDF2EE] hover:bg-[#DCE7DF] text-[#1B4D3E] inline-flex items-center justify-center transition" title="Detail">
                                            <i class="ti ti-eye text-xs"></i>
                                        </a>
                                        <a href="{{ route('admin.questions.edit', $question) }}" class="w-6 h-6 rounded-md bg-amber-50 hover:bg-amber-100 text-amber-600 inline-flex items-center justify-center transition" title="Edit">
                                            <i class="ti ti-edit text-xs"></i>
                                        </a>
                                        <button type="button" @click="confirmDelete({{ $question->id }})" class="w-6 h-6 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-600 inline-flex items-center justify-center transition cursor-pointer" title="Hapus">
                                            <i class="ti ti-trash text-xs"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-10 text-center text-xs text-slate-400">Belum ada soal ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($questions->hasPages())
            <div class="bg-white px-4 py-3 rounded-xl border border-slate-200/80 shadow-2xs">
                {{ $questions->links() }}
            </div>
        @endif

        <!-- Import Word Modal -->
        <div x-show="showImportWordModal" x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-[#0F2920]/55 backdrop-blur-xs" x-cloak>
            <div @click.away="showImportWordModal = false" class="bg-white rounded-xl w-full max-w-md shadow-2xl overflow-hidden border border-slate-200/80 transform transition-all">
                <div class="px-5 py-3.5 bg-white border-b border-slate-200/80 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-[#1B4D3E] text-white flex items-center justify-center shrink-0">
                            <i class="ti ti-file-upload text-base"></i>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Import Soal Word</h3>
                            <p class="text-[11px] text-slate-500">Unggah file .docx ke {{ $selectedSubj->name ?? '' }}</p>
                        </div>
                    </div>
                    <button type="button" @click="showImportWordModal = false" class="text-slate-400 hover:text-slate-600 transition">
                        <i class="ti ti-x text-lg"></i>
                    </button>
                </div>

                <div class="p-5 bg-white">
                    <div class="rounded-lg border border-[#D7E2DA] bg-[#EDF2EE] px-3 py-2.5 text-xs text-[#1B4D3E] flex items-start gap-2.5 mb-4">
                        <i class="ti ti-info-circle text-base shrink-0 mt-0.5"></i>
                        <div>
                            <p class="font-semibold leading-relaxed">Pilih file Microsoft Word (.docx) sesuai template untuk import massal.</p>
                            <a href="{{ route('admin.questions.download-template') }}" class="mt-1.5 inline-flex items-center gap-1 text-[11px] font-bold text-[#1B4D3E] hover:underline">
                                <i class="ti ti-download text-sm"></i>
                                Unduh Template Word (.docx)
                            </a>
                        </div>
                    </div>

                    <form action="{{ route('admin.questions.import-word') }}" method="POST" enctype="multipart/form-data" class="space-y-3 v2-validate" novalidate>
                        @csrf
                        <input type="hidden" name="subject_id" value="{{ request('subject_id') }}">

                        <div class="field-group">
                            <label for="word_file_input" class="block text-[11px] font-bold text-slate-700 mb-1">Berkas Word (.docx) <span class="text-rose-500">*</span></label>
                            <div class="relative group">
                                <input type="file" name="word_file" id="word_file_input" required accept=".docx" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" onchange="document.getElementById('wordFileNameDetail').textContent = this.files[0]?.name || 'Klik atau seret berkas .docx ke sini';">
                                <div class="p-5 border-2 border-dashed border-slate-200 group-hover:border-[#1B4D3E] group-hover:bg-[#EDF2EE]/40 rounded-lg transition-all text-center">
                                    <div class="w-9 h-9 bg-[#EDF2EE] rounded-lg flex items-center justify-center mx-auto mb-2 text-[#1B4D3E]">
                                        <i class="ti ti-upload text-lg"></i>
                                    </div>
                                    <p id="wordFileNameDetail" class="text-xs font-bold text-slate-700">Klik atau seret berkas .docx ke sini</p>
                                    <p class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider mt-0.5">Format: .docx</p>
                                </div>
                            </div>
                        </div>

                        <div class="pt-3 flex items-center justify-end gap-2 border-t border-slate-100">
                            <button type="button" @click="showImportWordModal = false" class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs font-bold transition cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" class="h-[34px] px-4 text-xs font-bold text-white bg-[#1B4D3E] hover:bg-[#143B2F] rounded-lg shadow-xs inline-flex items-center justify-center gap-1.5 transition cursor-pointer">
                                <i class="ti ti-cloud-upload text-sm"></i>
                                <span>Mulai Import</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Hidden Bulk Delete Form -->
        <form id="bulk-delete-form" action="{{ route('admin.questions.bulk-delete') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
@endif

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmBulkDeleteQuestions(questionIds) {
        if (!questionIds || questionIds.length === 0) return;

        Swal.fire({
            title: 'Hapus ' + questionIds.length + ' Soal Terpilih?',
            text: "Semua soal yang Anda pilih akan dihapus secara permanen dari sistem!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1B4D3E',
            cancelButtonColor: '#ef4444',
            confirmButtonText: 'Ya, hapus terpilih!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl border border-[#DCE3DD]',
                confirmButton: 'rounded-lg px-5 py-2.5 font-bold text-xs uppercase tracking-wider',
                cancelButton: 'rounded-lg px-5 py-2.5 font-bold text-xs uppercase tracking-wider'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.getElementById('bulk-delete-form');
                form.innerHTML = '@csrf';
                questionIds.forEach(id => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'question_ids[]';
                    input.value = id;
                    form.appendChild(input);
                });
                form.submit();
            }
        });
    }

    function confirmDelete(questionId) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Soal ini akan dihapus secara permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1B4D3E',
            cancelButtonColor: '#ef4444',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl border border-[#DCE3DD]',
                confirmButton: 'rounded-lg px-5 py-2.5 font-bold text-xs uppercase tracking-wider',
                cancelButton: 'rounded-lg px-5 py-2.5 font-bold text-xs uppercase tracking-wider'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + questionId).submit();
            }
        });
    }

    @if(session('success'))
        Swal.fire({
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            icon: 'success',
            confirmButtonColor: '#1B4D3E',
            confirmButtonText: 'OK',
            customClass: {
                popup: 'rounded-2xl border border-[#DCE3DD]',
                confirmButton: 'rounded-lg px-5 py-2.5 font-bold text-xs'
            }
        });
    @endif

    @if(session('error'))
        Swal.fire({
            title: 'Gagal!',
            text: "{{ session('error') }}",
            icon: 'error',
            confirmButtonColor: '#1B4D3E',
            confirmButtonText: 'OK',
            customClass: {
                popup: 'rounded-2xl border border-[#DCE3DD]',
                confirmButton: 'rounded-lg px-5 py-2.5 font-bold text-xs'
            }
        });
    @endif
</script>
@endpush
@endsection
