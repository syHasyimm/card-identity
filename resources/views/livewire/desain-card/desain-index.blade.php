<div>
    @section('title', 'Desain Card')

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
            <h2 class="text-2xl font-bold text-slate-800 dark:text-white">Desain Card</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola template desain kartu identitas</p>
        </div>
        <button wire:click="openCreateModal" class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white rounded-xl text-sm font-medium shadow-sm transition-all hover:shadow-lg hover:shadow-primary-500/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Tambah Desain
        </button>
    </div>

    <!-- Desain Cards Grid -->
    @if($desains->count() > 0)
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($desains as $desain)
        <div class="group bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200/60 dark:border-slate-700 overflow-hidden hover:shadow-lg transition-all duration-300" wire:key="desain-{{ $desain->id }}">
            <!-- Color Preview Card -->
            <div class="h-32 relative" style="background: linear-gradient(135deg, {{ $desain->warna_primary }}, {{ $desain->warna_secondary }});">
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="bg-white/20 backdrop-blur-sm rounded-xl p-4 text-center">
                        <p class="text-white text-xs font-medium opacity-80">{{ $desain->orientasi === 'landscape' ? '↔ Landscape' : '↕ Portrait' }}</p>
                        <p class="text-white text-sm font-bold mt-1">{{ $desain->nama_sekolah ?? 'Nama Sekolah' }}</p>
                    </div>
                </div>
                <!-- Status badge -->
                <div class="absolute top-3 right-3">
                    <button wire:click="toggleActive({{ $desain->id }})" class="px-2.5 py-1 rounded-full text-xs font-medium transition-colors {{ $desain->is_active ? 'bg-emerald-500/90 text-white' : 'bg-slate-500/90 text-white' }}">
                        {{ $desain->is_active ? 'Aktif' : 'Nonaktif' }}
                    </button>
                </div>
            </div>

            <!-- Info -->
            <div class="p-4">
                <h3 class="font-bold text-slate-800 dark:text-white mb-1">{{ $desain->nama }}</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mb-3 line-clamp-2">{{ $desain->deskripsi ?? 'Tidak ada deskripsi' }}</p>

                <!-- Color Swatches -->
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-6 h-6 rounded-full border-2 border-white dark:border-slate-800 shadow-sm" style="background: {{ $desain->warna_primary }}" title="Primary"></div>
                    <div class="w-6 h-6 rounded-full border-2 border-white dark:border-slate-800 shadow-sm" style="background: {{ $desain->warna_secondary }}" title="Secondary"></div>
                    <div class="w-6 h-6 rounded-full border-2 border-white dark:border-slate-800 shadow-sm" style="background: {{ $desain->warna_teks }}" title="Teks"></div>
                    <span class="text-xs text-slate-400 dark:text-slate-500 ml-1">{{ $desain->kartus_count ?? 0 }} kartu</span>
                </div>

                <!-- Actions -->
                <div class="flex items-center gap-2">
                    <button wire:click="openEditModal({{ $desain->id }})" class="flex-1 px-3 py-2 text-xs font-medium text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-500/10 hover:bg-primary-100 dark:hover:bg-primary-500/20 rounded-lg transition-colors text-center">Edit</button>
                    <button wire:click="confirmDelete({{ $desain->id }})" class="px-3 py-2 text-xs font-medium text-red-500 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $desains->links() }}</div>
    @else
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200/60 dark:border-slate-700 p-12">
        <div class="flex flex-col items-center justify-center">
            <div class="w-20 h-20 rounded-full bg-slate-100 dark:bg-slate-900 flex items-center justify-center mb-4">
                <svg class="w-10 h-10 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-700 dark:text-slate-300 mb-1">Belum ada desain</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 text-center max-w-sm">Tambahkan desain kartu untuk mulai membuat kartu identitas siswa.</p>
        </div>
    </div>
    @endif

    <!-- ==================== FORM MODAL ==================== -->
    @if($showFormModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" wire:click="$set('showFormModal', false)"></div>
        <div class="relative bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto border border-slate-200 dark:border-slate-700">
            <div class="sticky top-0 bg-white dark:bg-slate-800 px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex items-center justify-between z-10">
                <h3 class="text-lg font-bold text-slate-800 dark:text-white">{{ $editId ? 'Edit Desain' : 'Tambah Desain Baru' }}</h3>
                <button wire:click="$set('showFormModal', false)" class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                    <svg class="w-5 h-5 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form wire:submit="save" class="p-6 space-y-5">
                <!-- Nama & Orientasi -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Nama Desain <span class="text-red-500">*</span></label>
                        <input wire:model="nama" type="text" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Nama template desain">
                        @error('nama') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Orientasi</label>
                        <select wire:model="orientasi" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            <option value="landscape">Landscape</option>
                            <option value="portrait">Portrait</option>
                        </select>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Deskripsi</label>
                    <textarea wire:model="deskripsi" rows="2" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent resize-none" placeholder="Deskripsi singkat desain"></textarea>
                </div>

                <!-- Colors -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">Palet Warna</label>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center">
                            <input wire:model="warna_primary" type="color" class="w-full h-12 rounded-xl border border-slate-200 dark:border-slate-700 cursor-pointer bg-slate-50 dark:bg-slate-900/50">
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5">Primary</p>
                        </div>
                        <div class="text-center">
                            <input wire:model="warna_secondary" type="color" class="w-full h-12 rounded-xl border border-slate-200 dark:border-slate-700 cursor-pointer bg-slate-50 dark:bg-slate-900/50">
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5">Secondary</p>
                        </div>
                        <div class="text-center">
                            <input wire:model="warna_teks" type="color" class="w-full h-12 rounded-xl border border-slate-200 dark:border-slate-700 cursor-pointer bg-slate-50 dark:bg-slate-900/50">
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5">Teks</p>
                        </div>
                    </div>
                </div>

                <!-- Info Sekolah -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Nama Sekolah</label>
                        <input wire:model="nama_sekolah" type="text" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="SMA Negeri 1 ...">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Alamat Sekolah</label>
                        <input wire:model="alamat_sekolah" type="text" class="w-full px-4 py-2.5 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent" placeholder="Jl. Pendidikan No. 1">
                    </div>
                </div>

                <!-- File Uploads: Logos -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">Logo Kartu</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        {{-- Logo Sekolah --}}
                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mb-1.5">Logo Sekolah</p>
                            @if($editId && $existingLogoSekolah && !$logo_sekolah)
                                <div class="relative group mb-2">
                                    <img src="{{ asset('storage/' . $existingLogoSekolah) }}" class="w-16 h-16 object-contain rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                                    <button type="button" wire:click="removeImage('logo_sekolah')" class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity shadow-sm" title="Hapus gambar">&times;</button>
                                </div>
                            @endif
                            <input wire:model="logo_sekolah" type="file" accept="image/*" class="w-full text-xs text-slate-500 dark:text-slate-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-primary-50 file:dark:bg-primary-500/10 file:text-primary-700 file:dark:text-primary-400">
                            @if(!$editId || (!$existingLogoSekolah && !$logo_sekolah))
                                <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1 italic">Belum diupload</p>
                            @endif
                        </div>
                        {{-- Logo NISN --}}
                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mb-1.5">Logo NISN</p>
                            @if($editId && $existingLogoNisn && !$logo_nisn)
                                <div class="relative group mb-2">
                                    <img src="{{ asset('storage/' . $existingLogoNisn) }}" class="w-16 h-16 object-contain rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                                    <button type="button" wire:click="removeImage('logo_nisn')" class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity shadow-sm" title="Hapus gambar">&times;</button>
                                </div>
                            @endif
                            <input wire:model="logo_nisn" type="file" accept="image/*" class="w-full text-xs text-slate-500 dark:text-slate-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:dark:bg-blue-500/10 file:text-blue-700 file:dark:text-blue-400">
                            @if(!$editId || (!$existingLogoNisn && !$logo_nisn))
                                <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1 italic">Belum diupload</p>
                            @endif
                        </div>
                        {{-- Logo DAPODIK --}}
                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mb-1.5">Logo DAPODIK</p>
                            @if($editId && $existingLogoDapodik && !$logo_dapodik)
                                <div class="relative group mb-2">
                                    <img src="{{ asset('storage/' . $existingLogoDapodik) }}" class="w-16 h-16 object-contain rounded-lg border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50">
                                    <button type="button" wire:click="removeImage('logo_dapodik')" class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity shadow-sm" title="Hapus gambar">&times;</button>
                                </div>
                            @endif
                            <input wire:model="logo_dapodik" type="file" accept="image/*" class="w-full text-xs text-slate-500 dark:text-slate-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-amber-50 file:dark:bg-amber-500/10 file:text-amber-700 file:dark:text-amber-400">
                            @if(!$editId || (!$existingLogoDapodik && !$logo_dapodik))
                                <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1 italic">Belum diupload</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- File Uploads: Backgrounds -->
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-3">Background Kartu</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        {{-- Background Depan --}}
                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mb-1.5">Background Depan</p>
                            @if($editId && $existingBgDepan && !$background_depan)
                                <div class="relative group mb-2">
                                    <img src="{{ asset('storage/' . $existingBgDepan) }}" class="w-full h-20 object-cover rounded-lg border border-slate-200 dark:border-slate-700">
                                    <button type="button" wire:click="removeImage('background_depan')" class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity shadow-sm" title="Hapus gambar">&times;</button>
                                </div>
                            @endif
                            <input wire:model="background_depan" type="file" accept="image/*" class="w-full text-xs text-slate-500 dark:text-slate-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-primary-50 file:dark:bg-primary-500/10 file:text-primary-700 file:dark:text-primary-400">
                            @if(!$editId || (!$existingBgDepan && !$background_depan))
                                <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1 italic">Belum diupload</p>
                            @endif
                        </div>
                        {{-- Background Belakang --}}
                        <div>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mb-1.5">Background Belakang</p>
                            @if($editId && $existingBgBelakang && !$background_belakang)
                                <div class="relative group mb-2">
                                    <img src="{{ asset('storage/' . $existingBgBelakang) }}" class="w-full h-20 object-cover rounded-lg border border-slate-200 dark:border-slate-700">
                                    <button type="button" wire:click="removeImage('background_belakang')" class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity shadow-sm" title="Hapus gambar">&times;</button>
                                </div>
                            @endif
                            <input wire:model="background_belakang" type="file" accept="image/*" class="w-full text-xs text-slate-500 dark:text-slate-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-primary-50 file:dark:bg-primary-500/10 file:text-primary-700 file:dark:text-primary-400">
                            @if(!$editId || (!$existingBgBelakang && !$background_belakang))
                                <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-1 italic">Belum diupload</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" wire:click="$set('showFormModal', false)" class="px-5 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 rounded-xl transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white rounded-xl text-sm font-medium shadow-sm transition-all" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="save">{{ $editId ? 'Simpan' : 'Tambah Desain' }}</span>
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
                <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-2">Hapus Desain Card?</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">Semua kartu yang menggunakan desain ini juga akan ikut terhapus.</p>
                <div class="flex items-center gap-3 w-full">
                    <button wire:click="$set('showDeleteModal', false)" class="flex-1 px-4 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 rounded-xl transition-colors">Batal</button>
                    <button wire:click="delete" class="flex-1 px-4 py-2.5 bg-red-500 hover:bg-red-600 text-white rounded-xl text-sm font-medium shadow-sm transition-all">Hapus</button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
