<div>
    @section('title', 'Buat Kartu')

    @if (session()->has('message'))
        <div class="mb-4 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 text-emerald-700 dark:text-emerald-400 text-sm flex items-center gap-2"
             x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('message') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="mb-4 p-4 rounded-xl bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-700 dark:text-red-400 text-sm flex items-center gap-2"
             x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800 dark:text-white">Buat Kartu</h2>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Pilih desain dan siswa, lalu generate kartu identitas</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Step 1: Pilih Desain -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200/60 dark:border-slate-700 p-5">
                <h3 class="text-sm font-bold text-slate-800 dark:text-white mb-4 flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-primary-500 text-white text-xs flex items-center justify-center font-bold">1</span>
                    Pilih Desain Card
                </h3>

                @if($desains->count() > 0)
                <div class="space-y-3">
                    @foreach($desains as $desain)
                    <label class="block cursor-pointer" wire:key="desain-opt-{{ $desain->id }}">
                        <input type="radio" wire:model.live="selectedDesain" value="{{ $desain->id }}" class="hidden peer">
                        <div class="p-3 rounded-xl border-2 transition-all peer-checked:border-primary-500 peer-checked:bg-primary-50 dark:peer-checked:bg-primary-500/10 border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg shrink-0" style="background: linear-gradient(135deg, {{ $desain->warna_primary }}, {{ $desain->warna_secondary }})"></div>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-slate-800 dark:text-white truncate">{{ $desain->nama }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $desain->orientasi }} • {{ $desain->nama_sekolah ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </label>
                    @endforeach
                </div>
                @else
                <p class="text-sm text-slate-500 dark:text-slate-400 text-center py-6">Belum ada desain aktif. <a href="{{ route('desain.index') }}" class="text-primary-500 hover:underline">Buat desain</a></p>
                @endif
            </div>
        </div>

        <!-- Step 2: Pilih Siswa -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200/60 dark:border-slate-700">
                <div class="p-5 border-b border-slate-200 dark:border-slate-700">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-bold text-slate-800 dark:text-white flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-primary-500 text-white text-xs flex items-center justify-center font-bold">2</span>
                            Pilih Siswa
                            @if(count($selectedSiswa) > 0)
                                <span class="px-2 py-0.5 bg-primary-100 dark:bg-primary-500/10 text-primary-600 dark:text-primary-400 text-xs rounded-full">{{ count($selectedSiswa) }} dipilih</span>
                            @endif
                        </h3>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                        <div class="relative flex-1">
                            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input wire:model.live.debounce.300ms="searchSiswa" type="text" placeholder="Cari siswa..." class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        </div>
                        <select wire:model.live="filterKelas" class="px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <option value="">Semua Kelas</option>
                            @foreach($kelasList as $k)
                                <option value="{{ $k }}">{{ $k }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Siswa List -->
                <div class="max-h-96 overflow-y-auto">
                    @if($siswas->count() > 0)
                    <div class="p-3 border-b border-slate-100 dark:border-slate-700/50">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" wire:model.live="selectAll" class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 dark:bg-slate-800 text-primary-500 focus:ring-primary-500">
                            <span class="text-sm font-medium text-slate-600 dark:text-slate-300">Pilih Semua ({{ $siswas->count() }})</span>
                        </label>
                    </div>
                    @foreach($siswas as $siswa)
                    <label class="flex items-center gap-3 px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-700/50 cursor-pointer transition-colors border-b border-slate-50 dark:border-slate-700/50" wire:key="siswa-check-{{ $siswa->id }}">
                        <input type="checkbox" wire:model.live="selectedSiswa" value="{{ $siswa->id }}" class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 dark:bg-slate-800 text-primary-500 focus:ring-primary-500">
                        <img src="{{ $siswa->foto_url }}" class="w-8 h-8 rounded-full object-cover border border-slate-200 dark:border-slate-700">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-800 dark:text-white truncate">{{ $siswa->nama }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $siswa->nis }} • {{ $siswa->kelas }}</p>
                        </div>
                    </label>
                    @endforeach
                    @else
                    <div class="py-12 text-center">
                        <p class="text-sm text-slate-500 dark:text-slate-400">Tidak ada siswa ditemukan.</p>
                    </div>
                    @endif
                </div>

                <!-- Pagination -->
                <div class="px-4 py-3 border-t border-slate-200 dark:border-slate-700">
                    {{ $siswas->links() }}
                </div>

                <!-- Generate Button -->
                <div class="p-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
                    <button wire:click="generateCards"
                        class="w-full px-5 py-3 bg-gradient-to-r from-accent-500 to-accent-600 hover:from-accent-600 hover:to-accent-700 text-white rounded-xl text-sm font-bold shadow-sm transition-all hover:shadow-lg hover:shadow-accent-500/30 disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
                        @if(!$selectedDesain || empty($selectedSiswa)) disabled @endif
                        wire:loading.attr="disabled">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        <span wire:loading.remove wire:target="generateCards">Generate {{ count($selectedSiswa) }} Kartu</span>
                        <span wire:loading wire:target="generateCards">Menggenerate...</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
