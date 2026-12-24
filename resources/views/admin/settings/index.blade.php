@extends('layouts.admin')

@section('page_title', 'Pengaturan Sistem')
@section('page_subtitle', 'Kelola identitas dan konfigurasi global platform CBT.')

@section('content')
<div x-data="{ activeTab: '{{ array_keys($settings->toArray())[0] ?? 'general' }}' }" class="w-full max-w-4xl space-y-4">

    {{-- Tabs Navigation --}}
    <div class="border-b border-slate-200">
        <nav class="-mb-px flex space-x-6" aria-label="Tabs">
            @foreach($settings as $group => $items)
            <button type="button" @click="activeTab = '{{ $group }}'"
                    :class="activeTab === '{{ $group }}' ? 'border-[#1B4D3E] text-[#1B4D3E]' : 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-300'"
                    class="whitespace-nowrap pb-3 px-1 border-b-2 font-bold text-xs uppercase tracking-wider transition-all bg-transparent">
                {{ str_replace('_', ' ', $group) }}
            </button>
            @endforeach
        </nav>
    </div>

    {{-- Form --}}
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4 v2-validate" novalidate>
        @csrf

        @foreach($settings as $group => $items)
        <div x-show="activeTab === '{{ $group }}'"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-white rounded-xl border border-slate-200/80 shadow-2xs overflow-hidden">

            {{-- Group Header --}}
            <div class="px-5 py-3.5 border-b border-slate-100 bg-slate-50/50 flex items-center gap-2.5">
                <div class="w-7 h-7 rounded-lg bg-[#1B4D3E] text-white flex items-center justify-center shrink-0">
                    <i class="ti ti-settings text-sm"></i>
                </div>
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">
                    Pengaturan {{ str_replace('_', ' ', $group) }}
                </h3>
            </div>

            {{-- Fields List --}}
            <div class="p-5 space-y-3">
                @foreach($items as $item)
                <div class="field-group">
                    <label class="block text-[11px] font-bold text-slate-700 mb-1 flex items-center justify-between">
                        <span class="capitalize">{{ str_replace('_', ' ', $item->key) }}</span>
                        <code class="text-[10px] font-mono-code font-semibold text-slate-400 bg-slate-50 border border-slate-200 px-2 py-0.5 rounded">{{ $item->key }}</code>
                    </label>

                    @if($item->type === 'image')
                        <div class="flex items-center gap-4 p-3.5 rounded-lg border border-slate-200 bg-slate-50/40">
                            <div class="w-14 h-14 rounded-lg bg-white border border-slate-200 flex items-center justify-center overflow-hidden shrink-0">
                                @if($item->value)
                                    <img src="{{ Storage::url($item->value) }}" class="w-full h-full object-contain p-1">
                                @else
                                    <i class="ti ti-photo text-xl text-slate-300"></i>
                                @endif
                            </div>

                            <div class="flex-grow">
                                <input type="file" name="{{ $item->key }}" class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-[#EDF2EE] file:text-[#1B4D3E] hover:file:bg-[#DCE7DF] transition-all cursor-pointer">
                                <p class="mt-1 text-[10.5px] text-slate-400">Pilih gambar baru untuk memperbarui (Format: PNG, JPG, maks 1MB)</p>
                            </div>
                        </div>
                    @else
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i class="ti ti-adjustments-horizontal text-sm"></i>
                            </div>
                            <input type="text" name="{{ $item->key }}" value="{{ old($item->key, $item->value) }}"
                                   class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition @error($item->key) border-rose-500 ring-2 ring-rose-500/20 @enderror"
                                   placeholder="Masukkan {{ str_replace('_', ' ', $item->key) }}...">
                        </div>
                        @error($item->key)
                            <p class="field-error-msg text-[11px] font-semibold text-rose-500 mt-1 mb-0">{{ $message }}</p>
                        @enderror
                    @endif
                </div>
                @endforeach
            </div>
        </div>
        @endforeach

        {{-- Submit Button --}}
        <div class="pt-3 flex items-center justify-end gap-2 border-t border-slate-200/80">
            <button type="submit" class="h-[34px] px-4 text-xs font-bold text-white bg-[#1B4D3E] hover:bg-[#143B2F] rounded-lg shadow-xs inline-flex items-center justify-center gap-1.5 transition cursor-pointer">
                <i class="ti ti-device-floppy text-sm"></i>
                <span>Simpan Semua Perubahan</span>
            </button>
        </div>
    </form>
</div>
@endsection
