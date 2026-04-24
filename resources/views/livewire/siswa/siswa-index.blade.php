<div>
    @section('title', 'Data Siswa')

    <!-- Flash Message -->
    @if (session()->has('message'))
        <div class="mb-4 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 text-emerald-700 dark:text-emerald-400 text-sm flex items-center gap-2"
             x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('message') }}
        </div>
    @endif

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 dark:text-white">Data Siswa</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola data siswa dan import dari Excel</p>
        </div>
        <div class="flex items-center gap-3">
            <button wire:click="confirmDeleteAll" class="inline-flex items-center gap-2 px-4 py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-xl text-sm font-medium shadow-sm transition-all hover:shadow-lg hover:shadow-red-500/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Hapus Semua
            </button>
            <button wire:click="openImportModal" class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl text-sm font-medium shadow-sm transition-all hover:shadow-lg hover:shadow-emerald-500/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                Import Excel
            </button>
            <button wire:click="openCreateModal" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white rounded-xl text-sm font-medium shadow-sm transition-all hover:shadow-lg hover:shadow-primary-500/30">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                Tambah Siswa
            </button>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200/60 dark:border-slate-700 overflow-hidden">
        <!-- Search & Filter -->
        <div class="p-4 border-b border-slate-200 dark:border-slate-700">
            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama, NIS, NISN..." class="w-full pl-10 pr-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all">
                </div>
                <select wire:model.live="filterKelas" class="px-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k }}">{{ $k }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Table -->
        @if($siswas->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/50">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600 dark:text-slate-300">#</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600 dark:text-slate-300">Siswa</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600 dark:text-slate-300">NIS</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600 dark:text-slate-300">Kelas</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600 dark:text-slate-300">JK</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600 dark:text-slate-300">TTL</th>
                        <th class="px-4 py-3 text-center font-semibold text-slate-600 dark:text-slate-300">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                    @foreach($siswas as $index => $siswa)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors" wire:key="siswa-{{ $siswa->id }}">
                        <td class="px-4 py-3 text-slate-500 dark:text-slate-400">{{ $siswas->firstItem() + $index }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $siswa->foto_url }}" alt="{{ $siswa->nama }}" class="w-9 h-9 rounded-full object-cover border-2 border-slate-200 dark:border-slate-700">
                                <div>
                                    <p class="font-medium text-slate-800 dark:text-white">{{ $siswa->nama }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $siswa->nisn ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-slate-600 dark:text-slate-300 font-mono">{{ $siswa->nis }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-lg bg-primary-50 dark:bg-primary-500/10 text-primary-700 dark:text-primary-400 text-xs font-medium">{{ $siswa->kelas }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-md text-xs font-medium {{ $siswa->jenis_kelamin === 'L' ? 'bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400' : 'bg-pink-50 dark:bg-pink-500/10 text-pink-600 dark:text-pink-400' }}">
                                {{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-600 dark:text-slate-400 text-xs">
                            @if($siswa->tempat_lahir && $siswa->tanggal_lahir)
                                {{ $siswa->tempat_lahir }}, {{ $siswa->tanggal_lahir->format('d/m/Y') }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-1">
                                <button wire:click="openEditModal({{ $siswa->id }})" class="p-2 rounded-lg text-slate-500 dark:text-slate-400 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-primary-500/10 transition-colors" title="Edit">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button wire:click="confirmDelete({{ $siswa->id }})" class="p-2 rounded-lg text-slate-500 dark:text-slate-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-700">
            {{ $siswas->links() }}
        </div>
        @else
        <!-- Empty State -->
        <div class="flex flex-col items-center justify-center py-16 px-6">
            <div class="w-20 h-20 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center mb-4">
                <svg class="w-10 h-10 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-700 dark:text-slate-300 mb-1">Belum ada data siswa</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 text-center max-w-sm">Mulai dengan menambahkan data siswa manual atau import dari Excel.</p>
        </div>
        @endif
    </div>

    <!-- ==================== FORM MODAL ==================== -->
    @if($showFormModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4" x-data x-init="document.body.classList.add('overflow-hidden')" x-on:remove.window="document.body.classList.remove('overflow-hidden')">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="$set('showFormModal', false)"></div>
        <div class="relative bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto border border-slate-200 dark:border-slate-700">
            <!-- Modal Header -->
            <div class="sticky top-0 bg-white dark:bg-slate-800 px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between z-10">
                <h3 class="text-lg font-bold text-slate-800 dark:text-white">{{ $editId ? 'Edit Siswa' : 'Tambah Siswa Baru' }}</h3>
                <button wire:click="$set('showFormModal', false)" class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                    <svg class="w-5 h-5 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Modal Body -->
            <form wire:submit="save" class="p-6 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- NIS -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">NIS <span class="text-red-500">*</span></label>
                        <input wire:model="nis" type="text" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nomor Induk Siswa">
                        @error('nis') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <!-- NISN -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">NISN</label>
                        <input wire:model="nisn" type="text" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nomor Induk Siswa Nasional">
                        @error('nisn') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Nama -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input wire:model="nama" type="text" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nama lengkap siswa">
                    @error('nama') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <!-- Jenis Kelamin -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Jenis Kelamin <span class="text-red-500">*</span></label>
                        <select wire:model="jenis_kelamin" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <!-- Kelas -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Kelas <span class="text-red-500">*</span></label>
                        <input wire:model="kelas" type="text" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Contoh: X-IPA-1">
                        @error('kelas') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <!-- Tahun Ajaran -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Tahun Ajaran</label>
                        <input wire:model="tahun_ajaran" type="text" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="2025/2026">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Tempat Lahir -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Tempat Lahir</label>
                        <input wire:model="tempat_lahir" type="text" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Kota lahir">
                    </div>
                    <!-- Tanggal Lahir -->
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Tanggal Lahir</label>
                        <input wire:model="tanggal_lahir" type="date" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    </div>
                </div>

                <!-- Alamat -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Alamat</label>
                    <textarea wire:model="alamat" rows="2" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none" placeholder="Alamat lengkap siswa"></textarea>
                </div>

                <!-- Foto -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Foto</label>
                    <input wire:model="foto" type="file" accept="image/*" class="w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary-50 file:dark:bg-primary-500/10 file:text-primary-700 file:dark:text-primary-400 hover:file:bg-primary-100 hover:file:dark:bg-primary-500/20">
                    @error('foto') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    <div wire:loading wire:target="foto" class="mt-2 text-xs text-primary-500">Mengupload foto...</div>
                </div>

                <!-- Submit -->
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" wire:click="$set('showFormModal', false)" class="px-5 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white rounded-xl text-sm font-medium shadow-sm transition-all" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="save">{{ $editId ? 'Simpan Perubahan' : 'Tambah Siswa' }}</span>
                        <span wire:loading wire:target="save">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- ==================== DELETE MODAL ==================== -->
    @if($showDeleteModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="$set('showDeleteModal', false)"></div>
        <div class="relative bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-md p-6 border border-slate-200 dark:border-slate-700">
            <div class="flex flex-col items-center text-center">
                <div class="w-14 h-14 rounded-full bg-red-100 dark:bg-red-500/10 flex items-center justify-center mb-4">
                    <svg class="w-7 h-7 text-red-500 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-2">Hapus Data Siswa?</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">Data yang dihapus tidak dapat dikembalikan. Kartu identitas yang terkait juga akan ikut terhapus.</p>
                <div class="flex items-center gap-3 w-full">
                    <button wire:click="$set('showDeleteModal', false)" class="flex-1 px-4 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 rounded-xl transition-colors">Batal</button>
                    <button wire:click="delete" class="flex-1 px-4 py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-xl text-sm font-medium shadow-sm transition-all">Hapus</button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- ==================== DELETE ALL MODAL ==================== -->
    @if($showDeleteAllModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="$set('showDeleteAllModal', false)"></div>
        <div class="relative bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-md p-6 border border-slate-200 dark:border-slate-700">
            <div class="flex flex-col items-center text-center">
                <div class="w-14 h-14 rounded-full bg-red-100 dark:bg-red-500/10 flex items-center justify-center mb-4">
                    <svg class="w-7 h-7 text-red-500 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-2">Hapus Semua Data Siswa?</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">
                    @if($search || $filterKelas)
                        Semua data siswa <span class="font-semibold text-red-500 dark:text-red-400">yang sesuai filter saat ini</span> akan dihapus secara permanen. Kartu identitas yang terkait juga akan ikut terhapus.
                    @else
                        <span class="font-semibold text-red-500 dark:text-red-400">Seluruh data siswa</span> akan dihapus secara permanen. Kartu identitas yang terkait juga akan ikut terhapus. Tindakan ini tidak dapat dibatalkan.
                    @endif
                </p>
                <div class="flex items-center gap-3 w-full">
                    <button wire:click="$set('showDeleteAllModal', false)" class="flex-1 px-4 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 rounded-xl transition-colors">Batal</button>
                    <button wire:click="deleteAll" class="flex-1 px-4 py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-xl text-sm font-medium shadow-sm transition-all">
                        <span wire:loading.remove wire:target="deleteAll">Ya, Hapus Semua</span>
                        <span wire:loading wire:target="deleteAll">Menghapus...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- ==================== IMPORT MODAL ==================== -->
    @if($showImportModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="$set('showImportModal', false)"></div>
        <div class="relative bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-lg p-6 border border-slate-200 dark:border-slate-700">
            <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-4">Import Data Siswa dari Excel</h3>

            <!-- Template Download & Info -->
            <div class="mb-4 p-4 rounded-xl bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800/50">
                <div class="flex items-start justify-between gap-3 mb-3">
                    <p class="text-sm text-blue-700 dark:text-blue-400 font-medium">Format kolom Excel yang diperlukan:</p>
                    <button wire:click="downloadTemplate" type="button" class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-medium shadow-sm transition-all hover:shadow-md">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span wire:loading.remove wire:target="downloadTemplate">Download Template</span>
                        <span wire:loading wire:target="downloadTemplate">Mengunduh...</span>
                    </button>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    @foreach(['nis*', 'nisn', 'nama*', 'jenis_kelamin*', 'kelas*', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'tahun_ajaran'] as $col)
                        <span class="px-2 py-0.5 rounded-md bg-blue-100 dark:bg-blue-800/30 text-blue-700 dark:text-blue-300 text-xs font-mono">{{ $col }}</span>
                    @endforeach
                </div>
                <p class="text-xs text-blue-500 dark:text-blue-400 mt-2">* = wajib diisi. Baris pertama harus berupa header.</p>
            </div>

            <form wire:submit="importExcel" class="space-y-4">
                <div>
                    <input wire:model="importFile" type="file" accept=".xlsx,.xls,.csv" class="w-full text-sm text-slate-500 dark:text-slate-400 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-emerald-50 file:dark:bg-emerald-500/10 file:text-emerald-700 file:dark:text-emerald-400 hover:file:bg-emerald-100 hover:file:dark:bg-emerald-500/20">
                    @error('importFile') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    <div wire:loading wire:target="importFile" class="mt-2 text-xs text-primary-500">Mengupload file...</div>
                </div>

                @if($importMessage && str_starts_with($importMessage, 'Error'))
                    <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-600 text-sm">{{ $importMessage }}</div>
                @endif

                <div class="flex items-center justify-end gap-3">
                    <button type="button" wire:click="$set('showImportModal', false)" class="px-5 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-xl text-sm font-medium shadow-sm transition-all" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="importExcel">Import Data</span>
                        <span wire:loading wire:target="importExcel">Mengimport...</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
