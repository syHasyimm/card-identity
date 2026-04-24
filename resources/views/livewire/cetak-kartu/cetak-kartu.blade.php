<div>
    @section('title', 'Cetak Kartu')

    @if (session()->has('message'))
        <div class="mb-4 p-4 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 text-emerald-700 dark:text-emerald-400 text-sm flex items-center gap-2"
             x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('message') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="mb-4 p-4 rounded-xl bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-700 dark:text-red-400 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 dark:text-white">Cetak Kartu</h2>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Pilih kartu dan export sebagai PDF</p>
        </div>
        <button wire:click="cetakPdf"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-violet-500 to-violet-600 hover:from-violet-600 hover:to-violet-700 text-white rounded-xl text-sm font-medium shadow-sm transition-all hover:shadow-lg hover:shadow-violet-500/30 disabled:opacity-50"
            @if(empty($selectedKartu)) disabled @endif>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Cetak {{ count($selectedKartu) }} Kartu ke PDF
        </button>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200/60 dark:border-slate-700 overflow-hidden">
        <div class="p-4 border-b border-slate-200 dark:border-slate-700">
            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama siswa..." class="w-full pl-10 pr-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>
                <select wire:model.live="filterDesain" class="px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white">
                    <option value="">Semua Desain</option>
                    @foreach($desains as $d)
                        <option value="{{ $d->id }}">{{ $d->nama }}</option>
                    @endforeach
                </select>
                <select wire:model.live="filterStatus" class="px-4 py-2 bg-slate-50 dark:bg-slate-900/50 border border-slate-200 dark:border-slate-700 rounded-xl text-sm dark:text-white">
                    <option value="">Semua Status</option>
                    <option value="generated">Generated</option>
                    <option value="printed">Printed</option>
                </select>
            </div>
        </div>

        @if($kartus->count() > 0)
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/50">
                    <tr>
                        <th class="px-4 py-3 text-left">
                            <input type="checkbox" wire:model.live="selectAll" class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 dark:bg-slate-800 text-primary-500 focus:ring-primary-500">
                        </th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600 dark:text-slate-300">Siswa</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600 dark:text-slate-300">Desain</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600 dark:text-slate-300">Status</th>
                        <th class="px-4 py-3 text-left font-semibold text-slate-600 dark:text-slate-300">Tanggal</th>
                        <th class="px-4 py-3 text-center font-semibold text-slate-600 dark:text-slate-300">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700/50">
                    @foreach($kartus as $kartu)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors" wire:key="kartu-{{ $kartu->id }}">
                        <td class="px-4 py-3">
                            <input type="checkbox" wire:model.live="selectedKartu" value="{{ $kartu->id }}" class="w-4 h-4 rounded border-slate-300 dark:border-slate-600 dark:bg-slate-800 text-primary-500 focus:ring-primary-500">
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $kartu->siswa->foto_url }}" class="w-8 h-8 rounded-full object-cover border border-slate-200 dark:border-slate-700">
                                <div>
                                    <p class="font-medium text-slate-800 dark:text-white">{{ $kartu->siswa->nama }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $kartu->siswa->nis }} • {{ $kartu->siswa->kelas }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <div class="w-5 h-5 rounded shrink-0" style="background: linear-gradient(135deg, {{ $kartu->desainCard->warna_primary }}, {{ $kartu->desainCard->warna_secondary }})"></div>
                                <span class="text-slate-600 dark:text-slate-300 text-xs">{{ $kartu->desainCard->nama }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @if($kartu->status === 'printed')
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-medium">Dicetak</span>
                            @else
                                <span class="px-2.5 py-1 rounded-lg bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 text-xs font-medium">Generated</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500 dark:text-slate-400">
                            {{ $kartu->generated_at?->format('d/m/Y H:i') ?? '-' }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <button wire:click="previewKartu({{ $kartu->id }})" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-500/10 hover:bg-primary-100 dark:hover:bg-primary-500/20 rounded-lg transition-colors" title="Preview Kartu">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Lihat
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-5 py-4 border-t border-slate-200 dark:border-slate-700">
            {{ $kartus->links() }}
        </div>
        @else
        <div class="flex flex-col items-center justify-center py-16 px-6">
            <div class="w-20 h-20 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center mb-4">
                <svg class="w-10 h-10 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            </div>
            <h3 class="text-lg font-semibold text-slate-700 dark:text-slate-300 mb-1">Belum ada kartu untuk dicetak</h3>
            <p class="text-sm text-slate-500 dark:text-slate-400 text-center max-w-sm">Generate kartu terlebih dahulu di halaman <a href="{{ route('kartu.generate') }}" class="text-primary-500 hover:underline">Buat Kartu</a>.</p>
        </div>
        @endif
    </div>

    <!-- ==================== PREVIEW CARD MODAL ==================== -->
    @if($showPreview && $previewKartuData)
    @php
        $pSiswa = $previewKartuData->siswa;
        $pDesain = $previewKartuData->desainCard;
    @endphp
    <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" wire:click="closePreview"></div>
        <div class="relative bg-white dark:bg-slate-800 rounded-2xl shadow-2xl w-full max-w-xl p-6 border border-slate-200 dark:border-slate-700 max-h-[90vh] overflow-y-auto font-sans">
            <!-- Modal Header -->
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-slate-800 dark:text-white">Preview Kartu — {{ $pSiswa->nama }}</h3>
                <button wire:click="closePreview" class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors">
                    <svg class="w-5 h-5 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- ====== CARD FRONT ====== -->
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 mb-2 uppercase tracking-wider flex justify-between items-center">
                <span>Kartu Depan</span>
                <span class="text-[10px] font-normal text-slate-400 dark:text-slate-500 normal-case">Ukuran Asli: 85x55mm</span>
            </p>
            <div style="width:85mm;height:55mm;border:1px solid #bfdbfe;overflow:hidden;position:relative;background-color:{{ $pDesain->warna_primary }}15;font-family:Helvetica,Arial,sans-serif;" class="shadow-lg mb-5 mx-auto">
                @if($pDesain->background_depan)
                    <img src="{{ $pDesain->background_depan_url }}" style="position:absolute;top:0;left:0;width:100%;height:100%;object-fit:cover;z-index:0;">
                @endif

                <div style="position:relative;z-index:10;">
                    <!-- === HEADER ROW === -->
                    <table style="width:100%;border-collapse:collapse;">
                        <tr>
                            <td style="width:55%;padding:6px 6px 4px 8px;vertical-align:middle;">
                                <table style="width:100%;border-collapse:collapse;">
                                    <tr>
                                        <td style="width:50px;vertical-align:middle;">
                                            @if($pDesain->logo_sekolah)
                                                <img src="{{ $pDesain->logo_sekolah_url }}" style="width:48px;height:48px;">
                                            @endif
                                        </td>
                                        <td style="vertical-align:middle;padding-left:4px;">
                                            <div style="font-size:10px;font-weight:bold;color:#1e293b;line-height:1.2;">KEMENTERIAN PENDIDIKAN, BUDAYA,</div>
                                            <div style="font-size:10px;font-weight:bold;color:#1e293b;line-height:1.2;">RISET DAN TEKNOLOGI</div>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                            <td style="width:45%;text-align:right;padding:8px 10px;border-bottom-left-radius:12px;color:#fff;background-color:{{ $pDesain->warna_primary }};vertical-align:middle;">
                                <div style="font-size:15px;font-weight:800;letter-spacing:1px;line-height:1;">KARTU NISN</div>
                                <div style="font-size:6.5px;font-weight:700;letter-spacing:2px;margin-top:4px;opacity:0.9;">NOMOR INDUK SISWA NASIONAL</div>
                            </td>
                        </tr>
                    </table>

                    <!-- === NISN LOGO === -->
                    <div style="padding:10px 8px 2px 8px;">
                        @if($pDesain->logo_nisn)
                            <img src="{{ $pDesain->logo_nisn_url }}" style="height:36px;">
                        @endif
                    </div>

                    <!-- === BODY: PHOTO + INFO === -->
                    <table style="width:100%;border-collapse:collapse;padding:0 6px;">
                        <tr>
                            <td style="width:22mm;padding-left:4px;vertical-align:top;">
                                <div style="width:21mm;height:28mm;border:2px solid {{ $pDesain->warna_primary }}80;overflow:hidden;text-align:center;background:#eff6ff;">
                                    @if($pSiswa->foto)
                                        <img src="{{ $pSiswa->foto_url }}" style="width:100%;height:100%;object-fit:cover;">
                                    @else
                                        <div style="padding-top:18px;font-size:7px;color:#9ca3af;font-weight:bold;">FOTO<br>3x4</div>
                                    @endif
                                </div>
                            </td>
                            <td style="padding-left:8px;vertical-align:top;">
                                <table style="width:100%;border-collapse:collapse;font-size:12.5px;color:#1e293b;">
                                    <tr>
                                        <td style="width:62px;font-weight:bold;padding:3px 0;">Nama</td>
                                        <td style="width:8px;text-align:center;padding:3px 0;">:</td>
                                        <td style="padding:3px 0;">{{ $pSiswa->nama }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight:bold;padding:3px 0;">NIS</td>
                                        <td style="text-align:center;padding:3px 0;">:</td>
                                        <td style="padding:3px 0;">{{ $pSiswa->nis }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight:bold;padding:3px 0;">NISN</td>
                                        <td style="text-align:center;padding:3px 0;">:</td>
                                        <td style="padding:3px 0;">{{ $pSiswa->nisn ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight:bold;padding:3px 0;">Kelas</td>
                                        <td style="text-align:center;padding:3px 0;">:</td>
                                        <td style="padding:3px 0;">{{ $pSiswa->kelas }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight:bold;padding:3px 0;">Tempat Lahir</td>
                                        <td style="text-align:center;padding:3px 0;">:</td>
                                        <td style="padding:3px 0;">{{ $pSiswa->tempat_lahir ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td style="font-weight:bold;padding:3px 0;">Tanggal Lahir</td>
                                        <td style="text-align:center;padding:3px 0;">:</td>
                                        <td style="padding:3px 0;">{{ $pSiswa->tanggal_lahir ? $pSiswa->tanggal_lahir->format('d/m/Y') : '-' }}</td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>

                    <!-- === DAPODIK LOGO === -->
                    <div style="position:absolute;bottom:4px;left:0;width:100%;text-align:center;">
                        @if($pDesain->logo_dapodik)
                            <img src="{{ $pDesain->logo_dapodik_url }}" style="height:48px;">
                        @endif
                    </div>
                </div>
            </div>

            <!-- ====== CARD BACK ====== -->
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 mb-2 uppercase tracking-wider mt-6">Kartu Belakang</p>
            <div style="width:85mm;height:55mm;border:1px solid #e5e7eb;overflow:hidden;position:relative;background:#fff;font-family:Helvetica,Arial,sans-serif;" class="shadow-lg mx-auto">
                <!-- Header Banner -->
                <div style="background-color:{{ $pDesain->warna_primary }};padding:8px 14px;text-align:center;">
                    <div style="font-size:14px;font-weight:800;color:#fff;letter-spacing:2px;line-height:1;">KARTU NISN</div>
                    <div style="font-size:7px;font-weight:600;color:#fff;opacity:0.85;margin-top:3px;letter-spacing:1px;">NOMOR INDUK SISWA NASIONAL</div>
                </div>

                <!-- School Name -->
                <div style="text-align:center;padding:5px 12px 4px 12px;border-bottom:1px solid #e2e8f0;margin:0 10px;">
                    <div style="font-size:9px;font-weight:700;color:{{ $pDesain->warna_primary }};letter-spacing:0.5px;">{{ $pDesain->nama_sekolah ?? 'Nama Sekolah' }}</div>
                </div>
                
                <!-- Info Table -->
                <table style="width:100%;border-collapse:collapse;font-size:9px;color:#334155;padding:4px 12px;">
                    <tr>
                        <td style="font-weight:700;padding:2px 0;width:75px;color:#1e293b;">Alamat Siswa</td>
                        <td style="width:8px;text-align:center;padding:2px 0;">:</td>
                        <td style="padding:2px 0;">{{ $pSiswa->alamat ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight:700;padding:2px 0;color:#1e293b;">Sekolah</td>
                        <td style="text-align:center;padding:2px 0;">:</td>
                        <td style="padding:2px 0;">{{ $pDesain->nama_sekolah ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight:700;padding:2px 0;color:#1e293b;">Alamat Sekolah</td>
                        <td style="text-align:center;padding:2px 0;">:</td>
                        <td style="padding:2px 0;">{{ $pDesain->alamat_sekolah ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight:700;padding:2px 0;color:#1e293b;">Tahun Ajaran</td>
                        <td style="text-align:center;padding:2px 0;">:</td>
                        <td style="padding:2px 0;">{{ $pSiswa->tahun_ajaran ?? '-' }}</td>
                    </tr>
                </table>

                <!-- Footer -->
                <div style="position:absolute;bottom:3px;left:0;width:100%;text-align:center;border-top:1px solid #e5e7eb;padding-top:3px;">
                    <div style="padding:4px 10px 3px 10px;">
                        <div style="border-top:1px solid {{ $pDesain->warna_primary }}40;padding-top:3px;text-align:center;">
                            <p style="font-size:6.5px;font-style:italic;color:#64748b;margin:0 0 1px 0;">Kartu ini merupakan identitas resmi pelajar dan berlaku selama masa studi.</p>
                            <p style="font-size:5.5px;color:#94a3b8;margin:0;">Dicetak {{ now()->format('d/m/Y') }} &bull; Data Pokok Pendidikan (DAPODIK)</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 flex justify-end">
                <button wire:click="closePreview" class="px-5 py-2.5 text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 rounded-xl transition-colors">Tutup</button>
            </div>
        </div>
    </div>
    @endif
</div>
