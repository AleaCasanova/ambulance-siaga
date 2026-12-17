<div wire:poll.5s>
    <!-- ========================================================================= -->
    <!-- 1. DEDICATED HERO SECTION (Proporsi Seragam dengan Donasi & Menu Lain)    -->
    <!-- ========================================================================= -->
    <section class="relative pt-20 overflow-hidden bg-[#077A97]">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0 bg-cover bg-center"
             style="background-image: url('{{ asset('images/dokumgsc (6).jpg') }}');">
            <div class="absolute inset-0 bg-black/25"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/40 to-transparent"></div>
        </div>

        <!-- Hero Content -->
        <div class="max-w-7xl mx-auto px-6 lg:px-12 min-h-[460px] sm:min-h-[500px] lg:min-h-[540px] flex items-center relative z-20 py-14 sm:py-16">
            <div class="max-w-3xl text-left text-white pr-4 lg:pr-12">
                <!-- Editorial Eyebrow -->
                <div class="inline-flex items-center gap-3 mb-4 sm:mb-5">
                    <span class="w-8 h-[2px] bg-amber-400 shrink-0"></span>
                    <span class="text-[11px] sm:text-xs font-bold tracking-[0.2em] uppercase text-white/95 drop-shadow-[0_1px_4px_rgba(0,0,0,0.85)]">
                        Riwayat &amp; Monitoring Pesanan 24 Jam
                    </span>
                </div>

                <!-- Big Headline -->
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black leading-tight sm:leading-[1.15] mb-4 text-white drop-shadow-[0_3px_6px_rgba(0,0,0,0.85)] tracking-tight">
                    Daftar Pesanan Ambulans Saya
                </h1>

                <!-- Subtitle -->
                <p class="text-xs sm:text-base lg:text-lg text-slate-100 mb-8 max-w-2xl leading-relaxed font-medium drop-shadow-[0_2px_4px_rgba(0,0,0,0.8)]">
                    Pantau pergerakan armada ambulans yang Anda pesan secara langsung melalui pelacakan GPS real-time, cek informasi pengemudi dan unit yang bertugas, serta tinjau seluruh riwayat layanan evakuasi medis dan rujukan rumah sakit Anda secara transparan 24 jam.
                </p>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                    <a href="{{ route('masyarakat.order.create') }}"
                       class="inline-flex items-center justify-center bg-red-600 hover:bg-red-700 text-white px-6 sm:px-8 py-3 sm:py-3.5 rounded-lg font-bold text-xs sm:text-sm uppercase tracking-wider transition-all shadow-[0_4px_15px_rgba(220,38,38,0.4)] hover:shadow-xl active:scale-95">
                        Pesan Ambulans Baru
                    </a>

                    <a href="#daftar-pesanan"
                       class="inline-flex items-center justify-center border-2 border-white text-white hover:bg-white hover:text-primary-700 px-6 sm:px-7 py-3 sm:py-3.5 rounded-lg font-bold text-xs sm:text-sm uppercase tracking-wider transition-all shadow-[0_4px_15px_rgba(0,0,0,0.35)] bg-black/25 backdrop-blur-xs active:scale-95">
                        Lihat Daftar Pesanan
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 2. DAFTAR PESANAN & RIWAYAT (Clean White Content Section)                 -->
    <!-- ========================================================================= -->
    <main id="daftar-pesanan" class="bg-white py-14 sm:py-20 px-4 sm:px-6 lg:px-12 min-h-[55vh]">
        <div class="max-w-7xl mx-auto">

            <!-- 2-Side Editorial Toolbar Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-10 pb-6 border-b border-slate-200/80">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <span class="w-8 h-[2px] bg-primary-600 shrink-0"></span>
                        <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-primary-700">Monitoring &amp; Riwayat</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                        Status &amp; Riwayat Pesanan
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">
                        Filter pesanan berdasarkan status penugasan armada secara real-time.
                    </p>
                </div>

                <!-- Filter Dropdown -->
                <div class="relative w-full md:w-auto self-start md:self-auto" x-data="{ open: false }">
                    <button type="button" @click="open = !open" @click.outside="open = false"
                            class="w-full md:w-64 inline-flex items-center justify-between gap-3 px-4 py-2.5 rounded-lg bg-slate-50 hover:bg-slate-100 text-slate-800 text-xs sm:text-sm font-bold border border-slate-200 transition-colors cursor-pointer">
                        <span class="truncate">
                            @if($statusFilter === 'menunggu') Status: Menunggu Operator
                            @elseif($statusFilter === 'diproses') Status: Ditugaskan
                            @elseif($statusFilter === 'menuju_lokasi') Status: Menuju Lokasi
                            @elseif($statusFilter === 'membawa_pasien') Status: Membawa Pasien
                            @elseif($statusFilter === 'selesai') Status: Selesai
                            @elseif($statusFilter === 'dibatalkan') Status: Dibatalkan
                            @else Semua Status
                            @endif
                        </span>
                        <svg class="w-4 h-4 text-slate-400 transition-transform duration-200 shrink-0" :class="open ? 'rotate-180 text-primary-600' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open" x-transition.opacity.duration.150ms
                         class="absolute left-0 right-0 md:left-auto md:right-0 top-full mt-2 md:w-64 bg-white rounded-xl shadow-xl border border-slate-200 py-1.5 z-40 overflow-hidden text-slate-800"
                         style="display: none;">
                        <button type="button" @click="$wire.set('statusFilter', ''); open = false"
                                class="w-full text-left px-4 py-2.5 text-xs font-bold flex items-center justify-between hover:bg-primary-50 hover:text-primary-700 transition-colors cursor-pointer {{ $statusFilter === '' ? 'text-primary-700 bg-primary-50/60' : 'text-slate-700' }}">
                            <span>Semua Status</span>
                            @if($statusFilter === '')
                                <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            @endif
                        </button>
                        @foreach([
                            'menunggu' => 'Menunggu Operator',
                            'diproses' => 'Ditugaskan (Diproses)',
                            'menuju_lokasi' => 'Menuju Lokasi Jemput',
                            'membawa_pasien' => 'Membawa Pasien ke RS',
                            'selesai' => 'Selesai',
                            'dibatalkan' => 'Dibatalkan',
                        ] as $val => $lbl)
                            <button type="button" @click="$wire.set('statusFilter', '{{ $val }}'); open = false"
                                    class="w-full text-left px-4 py-2.5 text-xs font-bold flex items-center justify-between hover:bg-primary-50 hover:text-primary-700 transition-colors cursor-pointer {{ $statusFilter === $val ? 'text-primary-700 bg-primary-50/60' : 'text-slate-700' }}">
                                <span>{{ $lbl }}</span>
                                @if($statusFilter === $val)
                                    <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            @if($activeOrders->count() == 0 && $historyOrders->count() == 0)
                <!-- Empty State -->
                <div class="py-16 sm:py-20 text-center bg-slate-50 rounded-2xl border border-slate-200/90 px-6">
                    <h3 class="font-black text-slate-900 text-xl sm:text-2xl mb-2">Belum Ada Riwayat Pesanan</h3>
                    <p class="text-slate-600 text-xs sm:text-sm max-w-md mx-auto mb-7 leading-relaxed">
                        Jika terjadi situasi darurat medis, jangan ragu untuk memesan ambulans dari jaringan Ambulans Siaga tanpa tarif 24 jam.
                    </p>
                    <a href="{{ route('masyarakat.order.create') }}"
                       class="inline-flex items-center justify-center px-7 py-3.5 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs sm:text-sm uppercase tracking-wider transition-colors">
                        Pesan Ambulans Sekarang
                    </a>
                </div>
            @else
                <!-- Active Orders -->
                @if($activeOrders->count() > 0)
                    <div class="mb-12">
                        <div class="flex items-center justify-between mb-5">
                            <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                                Pesanan Aktif Sedang Berjalan
                            </h3>
                            <span class="text-xs font-bold text-primary-700 bg-primary-50 border border-primary-100 px-3 py-1 rounded-md">
                                {{ $activeOrders->count() }} Aktif
                            </span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach($activeOrders as $order)
                                <div class="bg-white rounded-xl border border-slate-200/90 border-t-[3px] border-t-primary-600 p-6 shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between">
                                    <div>
                                        <!-- Top Row: Date, Status & Code -->
                                        <div class="pb-4 mb-5 border-b border-slate-100">
                                            <div class="flex items-center justify-between gap-3 mb-1.5">
                                                <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                                                    {{ $order->waktu_pesan ? $order->waktu_pesan->translatedFormat('d M Y, H:i') : '-' }}
                                                </span>
                                                <span class="px-2.5 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider shrink-0 border
                                                    @if($order->status === 'menunggu') bg-amber-50 text-amber-700 border-amber-200
                                                    @elseif(in_array($order->status, ['diproses', 'menuju_lokasi', 'membawa_pasien'])) bg-primary-50 text-primary-700 border-primary-200
                                                    @else bg-slate-100 text-slate-600 border-slate-200 @endif">
                                                    {{ $order->status_label }}
                                                </span>
                                            </div>
                                            <h4 class="text-base sm:text-lg font-black text-slate-900 font-mono tracking-tight select-all">
                                                {{ $order->kode_order }}
                                            </h4>
                                        </div>

                                        <!-- Structured Order Info -->
                                        <div class="space-y-3.5 text-xs sm:text-sm mb-6">
                                            <div>
                                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Pasien</span>
                                                <span class="font-extrabold text-slate-900 block">{{ $order->nama_pasien }}</span>
                                                @if($order->kondisi_pasien)
                                                    <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $order->kondisi_pasien }}</p>
                                                @endif
                                            </div>

                                            <div>
                                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Lokasi Jemput</span>
                                                <p class="font-semibold text-slate-700 leading-relaxed">{{ $order->lokasi_jemput }}</p>
                                            </div>

                                            @if($order->tujuan_lokasi || $order->rumahSakit)
                                                <div>
                                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-0.5">RS Rujukan</span>
                                                    <p class="font-semibold text-slate-700 leading-relaxed">{{ $order->tujuan_lokasi ?? $order->rumahSakit->nama }}</p>
                                                </div>
                                            @endif

                                            @if($order->ambulans && $order->supir)
                                                <div class="p-3.5 rounded-lg bg-slate-50 border border-slate-200/70 flex items-center justify-between gap-4 text-xs">
                                                    <div>
                                                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Armada</span>
                                                        <span class="font-extrabold text-slate-900">{{ $order->ambulans->kode_ambulans }}</span>
                                                    </div>
                                                    <div class="text-right">
                                                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Pengemudi</span>
                                                        <span class="font-extrabold text-slate-900">{{ $order->supir->user->name }}</span>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Footer Action Buttons -->
                                    <div class="pt-4 mt-auto border-t border-slate-100 flex flex-wrap items-center gap-2.5">
                                        <a href="{{ route('masyarakat.tracking', $order->id) }}"
                                           class="flex-1 py-2.5 px-4 rounded-lg bg-primary-600 hover:bg-primary-700 text-white text-center font-bold text-xs uppercase tracking-wider transition-colors">
                                            Pantau GPS Realtime
                                        </a>

                                        @if($order->needsFormCompletion())
                                            <a href="{{ route('masyarakat.order.complete', $order->id) }}"
                                               class="px-4 py-2.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-xs uppercase tracking-wider border border-amber-300 transition-colors">
                                                Lengkapi Data
                                            </a>
                                        @endif

                                        @if($order->status === 'menunggu')
                                            <button type="button" wire:click="cancelOrder({{ $order->id }})"
                                                    wire:confirm="Yakin ingin membatalkan pesanan ambulans ini?"
                                                    class="px-4 py-2.5 rounded-lg bg-white hover:bg-amber-50 text-amber-700 font-bold text-xs uppercase tracking-wider border border-amber-200 transition-colors cursor-pointer">
                                                Batalkan
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- History Orders -->
                @if($historyOrders->count() > 0)
                    <div>
                        <div class="bg-white rounded-xl border border-slate-200/90 shadow-xs overflow-hidden">
                            <div class="px-6 py-4 border-b border-slate-100 bg-white flex items-center justify-between">
                                <h3 class="text-base sm:text-lg font-extrabold text-slate-900 tracking-tight">
                                    Riwayat Pesanan Terdahulu
                                </h3>
                                <span class="text-xs font-semibold text-slate-400">
                                    {{ $historyOrders->total() }} Total
                                </span>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-left text-sm whitespace-nowrap">
                                    <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 text-[10px] uppercase tracking-wider">
                                        <tr>
                                            <th class="px-6 py-3.5 font-extrabold">ID / Tanggal</th>
                                            <th class="px-6 py-3.5 font-extrabold">Jemput &amp; Rujukan</th>
                                            <th class="px-6 py-3.5 font-extrabold">Armada &amp; Pengemudi</th>
                                            <th class="px-6 py-3.5 font-extrabold text-center">Status</th>
                                            <th class="px-6 py-3.5 font-extrabold text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-slate-700">
                                        @foreach($historyOrders as $order)
                                            <tr class="hover:bg-slate-50/70 transition-colors">
                                                <td class="px-6 py-4">
                                                    <div class="font-bold font-mono text-slate-900 text-xs sm:text-sm">{{ $order->kode_order }}</div>
                                                    <div class="text-xs text-slate-400 mt-0.5">{{ $order->waktu_pesan ? $order->waktu_pesan->translatedFormat('d M Y, H:i') : '-' }}</div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <div class="font-semibold text-slate-800 truncate max-w-[220px]" title="{{ $order->lokasi_jemput }}">{{ $order->lokasi_jemput }}</div>
                                                    <div class="text-xs text-slate-500 truncate max-w-[220px] mt-0.5" title="{{ $order->tujuan_lokasi ?? ($order->rumahSakit->nama ?? '-') }}">
                                                        Ke: {{ $order->tujuan_lokasi ?? ($order->rumahSakit->nama ?? '-') }}
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    @if($order->ambulans)
                                                        <div class="font-bold text-slate-900">{{ $order->ambulans->kode_ambulans }}</div>
                                                        <div class="text-xs text-slate-500">{{ $order->supir->user->name ?? '-' }}</div>
                                                    @else
                                                        <span class="text-xs text-slate-400 italic">Tidak ada armada</span>
                                                    @endif
                                                </td>
                                                <td class="px-6 py-4 text-center">
                                                    <div class="flex flex-col items-center gap-1">
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[10px] font-extrabold uppercase tracking-wider border
                                                            @if($order->status === 'selesai') bg-emerald-50 text-emerald-700 border-emerald-200
                                                            @else bg-rose-50 text-rose-700 border-rose-200 @endif">
                                                            {{ $order->status_label }}
                                                        </span>
                                                        @if($order->needsFormCompletion())
                                                            <span class="text-[10px] font-bold text-amber-700">
                                                                Data Belum Lengkap
                                                            </span>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                                    <div class="flex items-center justify-end gap-1.5">
                                                        @if($order->needsFormCompletion())
                                                            <a href="{{ route('masyarakat.order.complete', $order->id) }}"
                                                               class="px-3 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-[11px] uppercase tracking-wider border border-amber-300 transition-colors"
                                                               title="Lengkapi Data Pasien & Dokumen">
                                                                Lengkapi
                                                            </a>
                                                        @endif
                                                        <a href="{{ route('masyarakat.tracking', $order->id) }}"
                                                           class="w-8 h-8 rounded-lg bg-white text-slate-600 hover:text-primary-700 hover:bg-primary-50 transition-colors border border-slate-200 flex items-center justify-center"
                                                           title="Lihat Detail Pesanan">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                                        </a>
                                                        <button type="button" wire:click="deleteOrderHistory({{ $order->id }})"
                                                                wire:confirm="Yakin ingin menghapus riwayat ini secara permanen?"
                                                                class="w-8 h-8 rounded-lg bg-white text-slate-600 hover:text-rose-600 hover:bg-rose-50 transition-colors border border-slate-200 flex items-center justify-center cursor-pointer"
                                                                title="Hapus Riwayat">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Pagination -->
                        @if($historyOrders->hasPages())
                            <div class="mt-6">
                                {{ $historyOrders->links() }}
                            </div>
                        @endif
                    </div>
                @endif
            @endif
        </div>
    </main>

    <x-landing-footer />
</div>
