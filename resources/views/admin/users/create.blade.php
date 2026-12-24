<!-- Create User Modal -->
<div x-show="showCreateModal" x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-[#0F2920]/55 backdrop-blur-xs" x-cloak>
    <div @click.away="showCreateModal = false" class="bg-white rounded-xl w-full max-w-2xl shadow-2xl overflow-hidden border border-[#DCE3DD] transform transition-all">

        <!-- Modal Header -->
        <div class="px-5 py-3.5 bg-white border-b border-slate-200/80 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-[#1B4D3E] text-white flex items-center justify-center shrink-0">
                    <i class="ti ti-user-plus text-base"></i>
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-slate-900">Tambah User Baru</h3>
                    <p class="text-[11px] text-slate-500">Lengkapi data identitas dan hak akses akun baru.</p>
                </div>
            </div>
            <button type="button" @click="showCreateModal = false" class="text-slate-400 hover:text-slate-600 transition-colors shrink-0">
                <i class="ti ti-x text-lg"></i>
            </button>
        </div>

        <div class="p-5 bg-white">
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-3 v2-validate" novalidate>
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <!-- Name -->
                    <div class="field-group">
                        <label for="create_name" class="block text-[11px] font-bold text-slate-700 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i class="ti ti-user text-sm"></i>
                            </div>
                            <input id="create_name" name="name" type="text" value="{{ old('name') }}" required
                                   class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition @error('name') border-rose-500 ring-2 ring-rose-500/20 @enderror"
                                   placeholder="Masukkan nama lengkap" />
                        </div>
                        @error('name')
                            <p class="field-error-msg text-[11px] font-semibold text-rose-500 mt-1 mb-0">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="field-group">
                        <label for="create_email" class="block text-[11px] font-bold text-slate-700 mb-1">Alamat Email <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i class="ti ti-mail text-sm"></i>
                            </div>
                            <input id="create_email" name="email" type="email" value="{{ old('email') }}" required
                                   class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition @error('email') border-rose-500 ring-2 ring-rose-500/20 @enderror"
                                   placeholder="nama@email.com" />
                        </div>
                        @error('email')
                            <p class="field-error-msg text-[11px] font-semibold text-rose-500 mt-1 mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <!-- Role -->
                    <div class="field-group">
                        <label for="create_role" class="block text-[11px] font-bold text-slate-700 mb-1">Role User <span class="text-rose-500">*</span></label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i class="ti ti-shield-check text-sm"></i>
                            </div>
                            <select name="role" id="create_role" required
                                    class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition @error('role') border-rose-500 ring-2 ring-rose-500/20 @enderror">
                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}" {{ old('role', 'siswa') == $role->name ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('role')
                            <p class="field-error-msg text-[11px] font-semibold text-rose-500 mt-1 mb-0">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- School -->
                    <div class="field-group">
                        <label for="create_school" class="block text-[11px] font-bold text-slate-700 mb-1">Asal Sekolah (Opsional)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                                <i class="ti ti-school text-sm"></i>
                            </div>
                            <input id="create_school" name="school" type="text" value="{{ old('school') }}"
                                   class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition @error('school') border-rose-500 ring-2 ring-rose-500/20 @enderror"
                                   placeholder="Contoh: SMAN 1 Jakarta" />
                        </div>
                        @error('school')
                            <p class="field-error-msg text-[11px] font-semibold text-rose-500 mt-1 mb-0">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Password -->
                <div class="field-group">
                    <label for="create_password" class="block text-[11px] font-bold text-slate-700 mb-1">Password <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none text-slate-400 z-10">
                            <i class="ti ti-lock text-sm"></i>
                        </div>
                        <input id="create_password" name="password" type="password" required minlength="8"
                               class="w-full h-[36px] pl-8 pr-3 text-xs font-semibold rounded-lg border border-slate-200 bg-white text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#1B4D3E]/20 focus:border-[#1B4D3E] transition @error('password') border-rose-500 ring-2 ring-rose-500/20 @enderror"
                               placeholder="Minimal 8 karakter" />
                    </div>
                    @error('password')
                        <p class="field-error-msg text-[11px] font-semibold text-rose-500 mt-1 mb-0">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-3 flex items-center justify-end gap-2 border-t border-slate-100">
                    <button type="button" @click="showCreateModal = false" class="h-[34px] px-4 rounded-lg border border-slate-200 bg-white text-slate-600 hover:bg-slate-50 text-xs font-bold transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="h-[34px] px-4 text-xs font-bold text-white bg-[#1B4D3E] hover:bg-[#143B2F] rounded-lg shadow-xs inline-flex items-center justify-center gap-1.5 transition cursor-pointer">
                        <i class="ti ti-device-floppy text-sm"></i>
                        <span>Simpan User</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
