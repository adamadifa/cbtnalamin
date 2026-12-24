@extends('layouts.admin')

@section('page_title', 'Manajemen User')

@section('content')
<!-- Page Header -->
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-[#E2E8E3] pb-4">
    <div>
        <h1 class="text-xl font-bold text-[#151F1B] tracking-tight">Manajemen User</h1>
        <p class="text-xs text-[#52605A] mt-0.5">Kelola data siswa, guru, dan administrator sistem</p>
    </div>
    <div class="flex items-center gap-2 text-xs text-[#64736B] self-start sm:self-center bg-white px-3.5 py-2 rounded-lg border border-[#DCE3DD]">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 text-[#1B4D3E]" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <path d="M5 12l-2 0l9 -9l9 9l-2 0"></path>
            <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"></path>
            <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"></path>
        </svg>
        <span>/</span>
        <span>Dashboard</span>
        <span>/</span>
        <span class="text-[#1A2420] font-semibold">Manajemen User</span>
    </div>
</div>

<div x-data="{ 
    showImportModal: false, 
    showCreateModal: false,
    showEditModal: false,
    editId: null,
    editName: '',
    editEmail: '',
    editRole: 'siswa',
    editSchool: '',
    editPassword: '',
    editAction: '',
    selectedUsers: [],
    allUserIds: {{ json_encode($users->pluck('id')->toArray()) }},
    get allSelected() {
        return this.allUserIds.length > 0 && this.allUserIds.every(id => this.selectedUsers.includes(id));
    },
    toggleSelectAll() {
        if (this.allSelected) {
            this.selectedUsers = [];
        } else {
            this.selectedUsers = [...this.allUserIds];
        }
    },
    toggleUser(id) {
        if (this.selectedUsers.includes(id)) {
            this.selectedUsers = this.selectedUsers.filter(item => item !== id);
        } else {
            this.selectedUsers.push(id);
        }
    },
    confirmBulkDelete() {
        if (this.selectedUsers.length === 0) return;
        Swal.fire({
            title: 'Hapus ' + this.selectedUsers.length + ' Pengguna?',
            text: 'Semua pengguna yang dipilih akan dihapus secara permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1B4D3E',
            cancelButtonColor: '#ef4444',
            confirmButtonText: 'Ya, Hapus Terpilih!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl shadow-2xl border border-[#DCE3DD]',
                confirmButton: 'rounded-lg font-bold text-xs px-5 py-2.5',
                cancelButton: 'rounded-lg font-bold text-xs px-5 py-2.5'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('bulk-delete-form').submit();
            }
        });
    }
}">
    <!-- Filters & Search Toolbar -->
    <div class="mb-4">
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col md:flex-row gap-2.5 items-center justify-between">
            <div class="w-full md:flex-1 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#7A8A82]">
                    <i class="ti ti-search text-base"></i>
                </div>
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                    class="block w-full pl-10 pr-4 py-2.5 bg-white border border-[#DCE3DD] rounded-lg text-[#1A2420] placeholder-[#94A39C] focus:border-[#1B4D3E] focus:ring-2 focus:ring-[#1B4D3E]/15 text-xs transition-all focus:outline-none"
                    placeholder="Cari nama atau email pengguna...">
            </div>

            <div class="flex items-center gap-2.5 w-full md:w-auto flex-wrap sm:flex-nowrap">
                <select name="role" onchange="this.form.submit()" class="block w-full sm:w-36 py-2.5 px-3 bg-white border border-[#DCE3DD] rounded-lg text-[#415049] focus:border-[#1B4D3E] focus:ring-2 focus:ring-[#1B4D3E]/15 text-xs transition-all focus:outline-none font-medium">
                    <option value="">Semua Peran</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                        </option>
                    @endforeach
                </select>

                <select name="per_page" onchange="this.form.submit()" class="block w-full sm:w-36 py-2.5 px-3 bg-white border border-[#DCE3DD] rounded-lg text-[#415049] focus:border-[#1B4D3E] focus:ring-2 focus:ring-[#1B4D3E]/15 text-xs transition-all focus:outline-none font-medium">
                    <option value="10" {{ request('per_page', '10') == '10' ? 'selected' : '' }}>10 / Halaman</option>
                    <option value="20" {{ request('per_page') == '20' ? 'selected' : '' }}>20 / Halaman</option>
                    <option value="50" {{ request('per_page') == '50' ? 'selected' : '' }}>50 / Halaman</option>
                    <option value="100" {{ request('per_page') == '100' ? 'selected' : '' }}>100 / Halaman</option>
                    <option value="all" {{ request('per_page') == 'all' ? 'selected' : '' }}>Tampilkan Semua</option>
                </select>

                <button type="submit" class="w-full sm:w-auto px-5 py-2.5 bg-[#1B4D3E] hover:bg-[#143B2F] text-[#F8F9F6] rounded-lg font-semibold text-xs transition-colors shrink-0 flex items-center justify-center gap-1.5">
                    <i class="ti ti-filter text-sm"></i>
                    <span>Filter</span>
                </button>

                @if(request('search') || request('role') || (request('per_page') && request('per_page') != '10'))
                    <a href="{{ route('admin.users.index') }}" class="w-full sm:w-auto px-4 py-2.5 border border-[#D4DDD7] bg-white text-[#415049] hover:bg-[#FAFBF9] font-semibold text-xs rounded-lg transition-colors text-center">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Users Cards Container -->
    <div class="space-y-2.5">
        <!-- Top Action & Selection Bar -->
        <div class="bg-[#1B4D3E] border border-[#143B2F] text-[#F8F9F6] px-5 py-3.5 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <!-- Select All Checkbox -->
                <label class="flex items-center gap-2.5 cursor-pointer select-none">
                    <input type="checkbox"
                           @change="toggleSelectAll()"
                           :checked="allSelected"
                           class="w-4 h-4 rounded border-[#C9B07E]/60 text-[#1B4D3E] focus:ring-0 focus:ring-offset-0 bg-white/15 checked:bg-[#F8F9F6] checked:border-[#F8F9F6] transition-all cursor-pointer">
                    <span class="text-xs font-semibold tracking-wide">Pilih Semua</span>
                </label>
                <span class="text-[#2A6854]">|</span>
                <span class="text-[11px] text-[#C8DBD2] font-medium">
                    Total: <strong class="font-mono-code text-white">{{ $users->total() ?? count($users) }}</strong> pengguna
                </span>
            </div>

            <div class="flex items-center gap-2 flex-wrap sm:flex-nowrap">
                <!-- Bulk Delete Action Trigger -->
                <button type="button"
                        x-show="selectedUsers.length > 0"
                        x-transition
                        @click="confirmBulkDelete()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-rose-600 hover:bg-rose-700 text-white rounded-lg font-semibold text-xs transition-colors"
                        x-cloak>
                    <i class="ti ti-trash text-sm"></i>
                    <span>Hapus (<span x-text="selectedUsers.length"></span>)</span>
                </button>

                <button type="button"
                        @click="confirmResetStudentPasswords()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#143B2F] hover:bg-[#0F2E24] text-[#DCE8E2] rounded-lg font-semibold text-xs border border-[#2A6854] transition-colors"
                        title="Reset seluruh password akun siswa ke 12345678">
                    <i class="ti ti-key text-sm text-[#C9B07E]"></i>
                    <span>Reset Password Siswa</span>
                </button>

                <a href="{{ route('admin.users.export', request()->query()) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#143B2F] hover:bg-[#0F2E24] text-[#DCE8E2] rounded-lg font-semibold text-xs border border-[#2A6854] transition-colors">
                    <i class="ti ti-download text-sm text-[#C9B07E]"></i>
                    Export
                </a>

                <button @click="showImportModal = true" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-[#143B2F] hover:bg-[#0F2E24] text-[#DCE8E2] rounded-lg font-semibold text-xs border border-[#2A6854] transition-colors">
                    <i class="ti ti-file-import text-sm text-[#C9B07E]"></i>
                    Import
                </button>

                <button @click="showCreateModal = true" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-[#F8F9F6] hover:bg-[#EAECE6] text-[#1B4D3E] rounded-lg font-bold text-xs transition-colors">
                    <i class="ti ti-plus text-sm"></i>
                    Tambah User
                </button>
            </div>
        </div>

        <!-- Compact User Cards List -->
        <div class="space-y-2">
            @forelse($users as $user)
            <div class="bg-white px-4 py-2.5 rounded-xl border border-[#DCE3DD] hover:border-[#1B4D3E]/40 transition-colors flex flex-col md:flex-row md:items-center justify-between gap-3 group"
                 :class="selectedUsers.includes({{ $user->id }}) ? 'border-[#1B4D3E] bg-[#EDF2EE]/50 ring-1 ring-[#1B4D3E]/20' : ''">

                <!-- Left Section: Checkbox, Avatar, Name & Role -->
                <div class="flex items-center gap-3 min-w-0 flex-1">
                    <!-- Row Checkbox -->
                    <input type="checkbox"
                           :value="{{ $user->id }}"
                           x-model="selectedUsers"
                           class="w-4 h-4 rounded border-[#C5D1C8] text-[#1B4D3E] focus:ring-[#1B4D3E]/20 cursor-pointer shrink-0">

                    <!-- Avatar -->
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=EDF2EE&color=1B4D3E&bold=true"
                         alt="{{ $user->name }}"
                         class="w-8 h-8 rounded-lg object-cover border border-[#D7E2DA] shrink-0">

                    <!-- Name, Email, & Role -->
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-xs font-bold text-[#1A2420] group-hover:text-[#1B4D3E] transition-colors truncate">{{ $user->name }}</span>
                            @foreach($user->roles as $role)
                                <span class="px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider rounded inline-block
                                    {{ $role->name == 'super_admin' ? 'bg-[#13362B] text-[#DFCEBA] border border-[#1B4D3E]' : '' }}
                                    {{ $role->name == 'admin' ? 'bg-[#EDF2EE] text-[#1B4D3E] border border-[#D7E2DA]' : '' }}
                                    {{ $role->name == 'guru' ? 'bg-[#FAF5EB] text-[#8A6D3B] border border-[#E8DBC0]' : '' }}
                                    {{ $role->name == 'siswa' ? 'bg-[#F4F6F4] text-[#415049] border border-[#DCE3DD]' : '' }}">
                                    {{ str_replace('_', ' ', $role->name) }}
                                </span>
                            @endforeach
                        </div>
                        <p class="text-[11px] text-[#64736B] truncate flex items-center gap-1 mt-0.5">
                            <i class="ti ti-mail text-[#7A8A82] text-xs"></i>
                            <span>{{ $user->email }}</span>
                        </p>
                    </div>
                </div>

                <!-- Middle Section: School & Date (Compact) -->
                <div class="flex items-center gap-4 text-[11px] text-[#52605A] px-2 md:px-0 shrink-0 flex-wrap sm:flex-nowrap">
                    <div class="flex items-center gap-1.5" title="Asal Sekolah">
                        <i class="ti ti-school text-[#B5945B] text-sm"></i>
                        <span class="font-medium text-[#415049] truncate max-w-[140px]">{{ $user->school ?? '-' }}</span>
                    </div>

                    <div class="flex items-center gap-1.5 text-[#64736B]" title="Tanggal Terdaftar">
                        <i class="ti ti-calendar text-xs"></i>
                        <span class="font-mono-code text-[11px]">{{ $user->created_at->format('d M Y') }}</span>
                    </div>
                </div>

                <!-- Right Section: Compact Action Buttons -->
                <div class="flex items-center justify-end gap-1 shrink-0 pt-2 md:pt-0 border-t md:border-t-0 border-[#EDF1EE]">
                    <button type="button" @click="showEditModal = true;
                                                  editId = {{ $user->id }};
                                                  editName = '{{ addslashes($user->name) }}';
                                                  editEmail = '{{ addslashes($user->email) }}';
                                                  editRole = '{{ $user->roles[0]->name ?? 'siswa' }}';
                                                  editSchool = '{{ addslashes($user->school ?? '') }}';
                                                  editPassword = '';
                                                  editAction = '{{ route('admin.users.update', $user) }}';"
                            class="p-1.5 text-[#64736B] hover:text-[#1B4D3E] hover:bg-[#EDF2EE] rounded-lg transition-colors" title="Edit Pengguna">
                        <i class="ti ti-edit text-base"></i>
                    </button>

                    <form id="delete-form-{{ $user->id }}" action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="button" @click="confirmDelete({{ $user->id }})"
                                class="p-1.5 text-[#64736B] hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Pengguna">
                            <i class="ti ti-trash text-base"></i>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="bg-white p-8 rounded-xl border border-dashed border-[#C7D3CA] text-center">
                <div class="flex flex-col items-center justify-center gap-2">
                    <div class="p-3 bg-[#EDF2EE] text-[#1B4D3E] rounded-xl border border-[#D7E2DA]">
                        <i class="ti ti-inbox-off text-2xl"></i>
                    </div>
                    <h4 class="text-xs font-bold text-[#1A2420]">Tidak Ada Pengguna Ditemukan</h4>
                    <p class="text-[11px] text-[#64736B]">Silakan ubah filter atau kata kunci pencarian.</p>
                </div>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($users->hasPages())
        <div class="bg-white px-4 py-3 rounded-xl border border-[#DCE3DD] mt-3">
            {{ $users->links() }}
        </div>
        @endif
    </div>

    <!-- Hidden Bulk Delete Form -->
    <form id="bulk-delete-form" action="{{ route('admin.users.bulk-delete') }}" method="POST" style="display: none;">
        @csrf
        <template x-for="id in selectedUsers" :key="id">
            <input type="hidden" name="ids[]" :value="id">
        </template>
    </form>

    <!-- Hidden Reset All Password Siswa Form -->
    <form id="reset-student-passwords-form" action="{{ route('admin.users.reset-student-passwords') }}" method="POST" style="display: none;">
        @csrf
    </form>

    <!-- Import Modal -->
    <div x-show="showImportModal" x-transition.opacity class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-[#0F2920]/55 backdrop-blur-xs" x-cloak>
        <div @click.away="showImportModal = false" class="bg-white rounded-xl w-full max-w-md shadow-2xl border border-[#DCE3DD] transform transition-all overflow-hidden">
            <div class="bg-[#1B4D3E] text-[#F8F9F6] px-6 py-4 flex items-center justify-between border-b border-[#C9B07E]/30">
                <h3 class="text-sm font-bold tracking-wide">Import Masal Peserta</h3>
                <button @click="showImportModal = false" class="text-[#C8DBD2] hover:text-white transition-colors">
                    <i class="ti ti-x text-lg"></i>
                </button>
            </div>
            <div class="p-6">
                <div class="p-4 bg-[#EDF2EE] border border-[#D7E2DA] rounded-xl mb-5">
                    <p class="text-[11px] font-medium text-[#1B4D3E] leading-relaxed">
                        Unduh template CSV, isi data peserta, dan unggah kembali di sini. Password default: <span class="bg-[#1B4D3E] text-[#F8F9F6] px-1.5 py-0.5 rounded ml-1 font-mono-code font-semibold">12345678</span>
                    </p>
                    <a href="{{ route('admin.users.download-template') }}" class="mt-3 inline-flex items-center gap-2 text-xs font-bold text-[#1B4D3E] hover:text-[#143B2F] hover:underline">
                        <i class="ti ti-download text-sm"></i>
                        DOWNLOAD TEMPLATE CSV
                    </a>
                </div>

                <form action="{{ route('admin.users.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-4">
                        <div class="relative group">
                            <input type="file" name="file" id="import_file" required class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <div class="p-6 border-2 border-dashed border-[#CBD5CE] group-hover:border-[#1B4D3E] group-hover:bg-[#EDF2EE]/40 rounded-xl transition-all text-center">
                                <div class="w-10 h-10 bg-[#EDF2EE] rounded-xl flex items-center justify-center mx-auto mb-3 text-[#1B4D3E] transition-all">
                                    <i class="ti ti-upload text-xl"></i>
                                </div>
                                <p class="text-xs font-bold text-[#1A2420]">Klik atau seret file ke sini</p>
                                <p class="text-[10px] font-semibold text-[#64736B] uppercase tracking-widest mt-1">Format file: xlsx, xls, csv</p>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3 bg-[#1B4D3E] hover:bg-[#143B2F] text-[#F8F9F6] rounded-lg font-semibold text-xs uppercase tracking-wider transition-colors flex items-center justify-center gap-2">
                            <i class="ti ti-cloud-upload text-base"></i>
                            Mulai Proses Import
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Create User Modal -->
    @include('admin.users.create')

    <!-- Edit User Modal -->
    @include('admin.users.edit')
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(userId) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data pengguna ini akan dihapus secara permanen!",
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
                document.getElementById('delete-form-' + userId).submit();
            }
        })
    }

    function confirmResetStudentPasswords() {
        Swal.fire({
            title: 'Reset Password Semua Siswa?',
            html: 'Semua akun pengguna dengan peran <b>Siswa</b> akan direset passwordnya menjadi:<br><div class="mt-3 mb-2"><span class="px-4 py-1.5 bg-[#EDF2EE] text-[#1B4D3E] rounded-lg font-mono font-bold text-sm tracking-widest border border-[#D7E2DA] inline-block">12345678</span></div><p class="text-xs text-slate-400 mt-2">Peran Admin, Super Admin, dan Guru tidak akan terpengaruh.</p>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#1B4D3E',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Reset Password Siswa!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl shadow-2xl border border-[#DCE3DD]',
                confirmButton: 'rounded-lg font-bold text-xs px-5 py-2.5',
                cancelButton: 'rounded-lg font-bold text-xs px-5 py-2.5'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('reset-student-passwords-form').submit();
            }
        });
    }

    // Show flash message alert if exists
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
