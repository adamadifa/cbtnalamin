<!-- Edit Subject Modal -->
<div x-show="showEditModal" x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-[#0F2920]/55 backdrop-blur-xs" x-cloak>
    <div @click.away="showEditModal = false" class="bg-white rounded-xl w-full max-w-2xl shadow-2xl overflow-hidden border border-[#DCE3DD] transform transition-all">

        <!-- Modal Header -->
        <div class="px-5 py-3.5 bg-white border-b border-slate-200/80 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-[#1B4D3E] text-white flex items-center justify-center shrink-0">
                    <i class="ti ti-edit text-base"></i>
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900">Perbarui Data Materi Uji</h3>
                    <p class="text-[11px] text-slate-500">Ubah data identitas dan pengaturan materi uji.</p>
                </div>
            </div>
            <button type="button" @click="showEditModal = false" class="text-slate-400 hover:text-slate-600 transition-colors shrink-0">
                <i class="ti ti-x text-lg"></i>
            </button>
        </div>

        <div class="p-5 bg-white">
            <form :action="editAction" method="POST" class="space-y-3 v2-validate" novalidate>
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <!-- Name -->
                    <div class="field-group">
                        <label for="edit_name" class="block text-[11px] font-bold text-slate-700 mb-1">Nama Materi Uji <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i class="ti ti-book text-sm"></i>
                            </div>
                            <input id="edit_name" name="name" type="text" required x-model="editName"
                                   class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition @error('name') border-rose-500 ring-2 ring-rose-500/20 @enderror" />
                        </div>
                        @error('name')
                            <p class="field-error-msg text-[11px] font-semibold text-rose-500 mt-1 mb-0">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Code -->
                    <div class="field-group">
                        <label for="edit_code" class="block text-[11px] font-bold text-slate-700 mb-1">Kode Materi <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i class="ti ti-id text-sm"></i>
                            </div>
                            <input id="edit_code" name="code" type="text" required x-model="editCode"
                                   class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold font-mono-code uppercase tracking-wider rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition @error('code') border-rose-500 ring-2 ring-rose-500/20 @enderror" />
                        </div>
                        @error('code')
                            <p class="field-error-msg text-[11px] font-semibold text-rose-500 mt-1 mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <!-- Component -->
                    <div class="field-group">
                        <label for="edit_component" class="block text-[11px] font-bold text-slate-700 mb-1">Komponen</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i class="ti ti-category text-sm"></i>
                            </div>
                            <select id="edit_component" name="component" x-model="editComponent"
                                    class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition">
                                <option value="TPS">TPS</option>
                                <option value="Literasi">Literasi</option>
                            </select>
                        </div>
                    </div>

                    <!-- Order -->
                    <div class="field-group">
                        <label for="edit_order" class="block text-[11px] font-bold text-slate-700 mb-1">Urutan Tampilan</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i class="ti ti-sort-ascending-numbers text-sm"></i>
                            </div>
                            <input id="edit_order" name="order" type="number" x-model="editOrder"
                                   class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold font-mono-code rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition" />
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="field-group">
                    <label for="edit_description" class="block text-[11px] font-bold text-slate-700 mb-1">Deskripsi</label>
                    <div class="relative">
                        <div class="absolute top-2.5 left-0 pl-2.5 flex items-start pointer-events-none text-slate-400 z-10">
                            <i class="ti ti-notes text-sm"></i>
                        </div>
                        <textarea id="edit_description" name="description" rows="3" x-model="editDescription"
                                  class="w-full pl-8 pr-3 py-2 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition resize-none"
                                  placeholder="Penjelasan singkat mengenai materi uji ini..."></textarea>
                    </div>
                </div>

                <!-- Color Accentuation -->
                <div class="field-group">
                    <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Warna Aksentuasi</label>
                    <div class="flex flex-wrap items-center gap-3 py-1">
                        @php
                            $colors = [
                                'pesantren' => '#1B4D3E',
                                'emerald' => '#10b981',
                                'rose' => '#f43f5e',
                                'violet' => '#8b5cf6',
                                'amber' => '#f59e0b',
                                'sky' => '#0ea5e9',
                                'slate' => '#64748b'
                            ];
                        @endphp
                        <input type="hidden" name="color" :value="editColor">
                        @foreach ($colors as $name => $hex)
                            <button type="button" @click="editColor = '{{ $hex }}'"
                                    class="w-8 h-8 rounded-lg border-2 transition-all hover:scale-105 flex items-center justify-center"
                                    :class="editColor === '{{ $hex }}' ? 'border-[#1B4D3E] ring-2 ring-[#1B4D3E]/20' : 'border-transparent'"
                                    style="background-color: {{ $hex }}">
                                <i x-show="editColor === '{{ $hex }}'" class="ti ti-check text-xs text-white"></i>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="pt-3 flex items-center justify-end gap-2 border-t border-slate-100">
                    <button type="button" @click="showEditModal = false" class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs font-bold transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="h-[34px] px-4 text-xs font-bold text-white bg-[#1B4D3E] hover:bg-[#143B2F] rounded-lg shadow-xs inline-flex items-center justify-center gap-1.5 transition cursor-pointer">
                        <i class="ti ti-device-floppy text-sm"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
