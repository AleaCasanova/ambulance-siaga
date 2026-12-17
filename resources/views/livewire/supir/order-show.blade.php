<div wire:poll.5s class="space-y-6 mb-8 -mt-4 sm:-mt-6"
     x-data="driverWatchdog(@js($watchdogAlert), '{{ $order->status }}')"
     x-init="init()"
     @watchdog-evaluated.window="onBackendUpdate($event.detail)"
     @watchdog-snoozed.window="onSnoozed($event.detail)"
     @watchdog-gps-sample.window="onGpsSample($event.detail)"
     @watchdog-demo-trigger.window="triggerDemo()">

    <!-- 1. Header Operasional Misi (Clean, No AI Gradient) -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 sm:p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1.5">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                    @if($order->status === 'selesai') bg-emerald-50 text-emerald-700 border border-emerald-200
                    @elseif($order->status === 'menunggu_konfirmasi_supir') bg-amber-50 text-amber-800 border border-amber-200
                    @elseif(in_array($order->status, ['menuju_lokasi', 'membawa_pasien', 'diproses'])) bg-sky-50 text-sky-700 border border-sky-200
                    @else bg-slate-100 text-slate-700 border border-slate-200 @endif">
                    <span class="w-2 h-2 rounded-full @if($order->status === 'selesai') bg-emerald-600 @elseif($order->status === 'menunggu_konfirmasi_supir') bg-amber-500 animate-ping @else bg-sky-600 animate-ping @endif"></span>
                    <span>
                        @if($order->status === 'menunggu_konfirmasi_supir') MENUNGGU KONFIRMASI
                        @elseif($order->status === 'diproses') TUGAS DITERIMA
                        @elseif($order->status === 'menuju_lokasi') MENUJU PENJEMPUTAN
                        @elseif($order->status === 'membawa_pasien') MENUJU RUMAH SAKIT
                        @elseif($order->status === 'selesai') TUGAS SELESAI
                        @else {{ strtoupper(str_replace('_', ' ', $order->status)) }} @endif
                    </span>
                </span>

                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold {{ $order->prioritas_badge_classes }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $order->prioritas_dot_classes }}"></span>
                    <span>PRIORITAS {{ strtoupper($order->prioritas) }}</span>
                </span>

                <span class="font-mono text-xs text-slate-500 font-semibold">#{{ $order->kode_order }}</span>
            </div>

            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">
                {{ $order->nama_pasien }} <span class="text-sm font-normal text-slate-500">({{ $order->usia_pasien ?? '-' }} Thn)</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Dibuat: {{ $order->waktu_pesan ? $order->waktu_pesan->translatedFormat('d M Y, H:i') : '-' }} • Keperluan: <strong class="text-slate-700">{{ $order->keperluan_penggunaan ?: 'IGD Darurat' }}</strong>
            </p>
        </div>

        <div class="flex items-center gap-2.5 shrink-0">
            <a href="{{ route('supir.dashboard') }}"
               class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('supir.tugas.index') }}"
               class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition-colors flex items-center gap-1.5">
                <span>Daftar Tugas</span>
            </a>
        </div>
    </div>

    <!-- Flash Notification Alerts -->
    @if(session()->has('success'))
        <div x-data="{ show: true }" x-show="show" class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
            <button @click="show = false" class="text-emerald-700 font-bold text-sm hover:text-emerald-900">&times;</button>
        </div>
    @endif

    @if(session()->has('warning'))
        <div x-data="{ show: true }" x-show="show" class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs font-semibold flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>{{ session('warning') }}</span>
            </div>
            <button @click="show = false" class="text-amber-700 font-bold text-sm hover:text-amber-900">&times;</button>
        </div>
    @endif

    @if(session()->has('error'))
        <div x-data="{ show: true }" x-show="show" class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 text-xs font-semibold flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <svg class="w-4 h-4 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('error') }}</span>
            </div>
            <button @click="show = false" class="text-red-700 font-bold text-sm hover:text-red-900">&times;</button>
        </div>
    @endif

    <!-- 2. State Machine Action Console (1 Primary Action Berdasarkan Tahapan Misi Secara Berurutan) -->
    <div class="bg-white rounded-2xl sm:rounded-3xl border border-slate-200/90 p-5 sm:p-7 shadow-xs space-y-6">
        @php
            $currentStep = match($order->status) {
                'menunggu_konfirmasi_supir' => 0,
                'diproses' => 1,
                'menuju_lokasi' => 2,
                'membawa_pasien' => 3,
                'selesai' => 4,
                default => 1,
            };
        @endphp

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-5 pb-5 border-b border-slate-100">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider
                    @if($order->status === 'menunggu_konfirmasi_supir') bg-amber-50 text-amber-800 border border-amber-200/70
                    @elseif($order->status === 'selesai') bg-emerald-50 text-emerald-800 border border-emerald-200/70
                    @else bg-cyan-50 text-cyan-800 border border-cyan-200/70 @endif mb-2">
                    <span class="w-2 h-2 rounded-full @if($order->status === 'menunggu_konfirmasi_supir') bg-amber-500 animate-pulse @elseif($order->status === 'selesai') bg-emerald-500 @else bg-primary-500 animate-pulse @endif"></span>
                    <span>
                        @if($order->status === 'menunggu_konfirmasi_supir')
                            Menunggu Konfirmasi Penugasan Anda
                        @else
                            Tahap Operasional Sekarang • Langkah {{ $currentStep }} dari 4
                        @endif
                    </span>
                </div>
                <h2 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                    @if($order->status === 'menunggu_konfirmasi_supir')
                        Penugasan Masuk — Konfirmasi Kesediaan Misi
                    @elseif($order->status === 'diproses')
                        Tugas Diterima — Siap Meluncur ke Titik Jemput
                    @elseif($order->status === 'menuju_lokasi')
                        Ambulans Sedang Bergerak Menuju Titik Jemput
                    @elseif($order->status === 'membawa_pasien')
                        Pasien di Dalam Ambulans — Menuju Rumah Sakit
                    @elseif($order->status === 'selesai')
                        Evakuasi Medis Telah Selesai
                    @endif
                </h2>
            </div>

            <!-- Primary Action Button Berdasarkan State (Hanya Tampil Berurutan Bertahap) -->
            <div class="flex flex-wrap items-center gap-3">
                @php
                    $targetNavLat = ($order->status === 'membawa_pasien') ? ($order->tujuan_lat ?: ($order->rumahSakit?->lat ?? '')) : $order->jemput_lat;
                    $targetNavLng = ($order->status === 'membawa_pasien') ? ($order->tujuan_lng ?: ($order->rumahSakit?->lng ?? '')) : $order->jemput_lng;
                    $targetNavLabel = ($order->status === 'membawa_pasien') ? 'Navigasi RS Tujuan' : 'Navigasi Titik Jemput';
                @endphp

                @if($targetNavLat && $targetNavLng && !in_array($order->status, ['menunggu_konfirmasi_supir', 'selesai']))
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $targetNavLat }},{{ $targetNavLng }}"
                       target="_blank"
                       class="inline-flex items-center gap-2 px-4 sm:px-5 py-2.5 sm:py-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 hover:border-slate-300 text-slate-700 hover:text-primary-700 font-bold text-xs shadow-2xs transition-all">
                        <svg class="w-4 h-4 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        <span>{{ $targetNavLabel }} (Google Maps)</span>
                    </a>
                @endif

                @if($order->status === 'menunggu_konfirmasi_supir')
                    <button type="button"
                            wire:click="rejectTask"
                            wire:confirm="Yakin ingin menolak penugasan evakuasi medis ini? Pesanan akan dikembalikan ke antrean dispatcher."
                            class="inline-flex items-center gap-2 px-4 py-2.5 sm:py-3 rounded-xl border border-red-200 bg-red-50 hover:bg-red-100 text-red-700 font-bold text-xs transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>Tolak Penugasan</span>
                    </button>
                    <button type="button"
                            wire:click="updateStatus('diproses')"
                            class="inline-flex items-center gap-2 px-6 py-2.5 sm:py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-[0.98] text-white font-extrabold text-xs shadow-md shadow-emerald-600/20 transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>✓ Terima & Konfirmasi Tugas</span>
                    </button>
                @elseif($order->status === 'diproses')
                    <button type="button"
                            wire:click="updateStatus('menuju_lokasi')"
                            class="inline-flex items-center gap-2 px-6 py-2.5 sm:py-3 rounded-xl bg-primary-600 hover:bg-primary-700 active:scale-[0.98] text-white font-extrabold text-xs shadow-md shadow-primary-600/20 transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        <span>Tahap 1: Mulai Bergerak ke Titik Jemput &rarr;</span>
                    </button>
                @elseif($order->status === 'menuju_lokasi')
                    <button type="button"
                            wire:click="updateStatus('membawa_pasien')"
                            class="inline-flex items-center gap-2 px-6 py-2.5 sm:py-3 rounded-xl bg-primary-600 hover:bg-primary-700 active:scale-[0.98] text-white font-extrabold text-xs shadow-md shadow-primary-600/20 transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Tahap 2: Pasien Sudah Naik (Bawa ke RS) &rarr;</span>
                    </button>
                @elseif($order->status === 'membawa_pasien')
                    <button type="button"
                            wire:click="updateStatus('selesai')"
                            wire:confirm="Konfirmasi pasien telah tiba dengan selamat di Rumah Sakit dan tugas evakuasi medis selesai?"
                            class="inline-flex items-center gap-2 px-6 py-2.5 sm:py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 active:scale-[0.98] text-white font-extrabold text-xs shadow-md shadow-emerald-600/20 transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Tahap 3: Tiba di RS & Selesaikan Evakuasi</span>
                    </button>
                @elseif($order->status === 'selesai')
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-50 text-emerald-800 text-xs font-bold border border-emerald-200 shadow-2xs">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Misi Evakuasi Selesai</span>
                        </span>
                        <a href="{{ route('supir.tugas.index') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-all">
                            <span>Kembali ke Tugas &rarr;</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>

        @if($order->status === 'menunggu_konfirmasi_supir')
            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <span class="text-lg">⚠️</span>
                    <span class="font-semibold leading-relaxed">
                        Penugasan baru telah dikirimkan oleh Operator Dispatcher. Harap klik <strong>&ldquo;Terima & Konfirmasi Tugas&rdquo;</strong> untuk memulai tahapan evakuasi, atau <strong>&ldquo;Tolak Penugasan&rdquo;</strong> jika armada/kondisi tidak memungkinkan.
                    </span>
                </div>
            </div>
        @endif

        <!-- Stepper Progress Bar (Clean, Balanced & Modern Track) -->
        @php
            $stepList = [
                [
                    'num' => 1,
                    'title' => 'Tugas Diterima',
                    'desc' => 'Penugasan terkonfirmasi',
                ],
                [
                    'num' => 2,
                    'title' => 'Menuju Lokasi Jemput',
                    'desc' => 'Ambulans meluncur ke titik jemput',
                ],
                [
                    'num' => 3,
                    'title' => 'Evakuasi Menuju RS',
                    'desc' => 'Membawa pasien menuju IGD',
                ],
                [
                    'num' => 4,
                    'title' => 'Selesai di IGD RS',
                    'desc' => 'Serah terima medis selesai',
                ],
            ];
        @endphp

        <div class="rounded-2xl bg-slate-50/70 border border-slate-100 p-4 sm:p-5">
            <div class="flex items-start justify-between w-full">
                @foreach($stepList as $idx => $step)
                    @php
                        $isCompleted = $order->status === 'selesai' || $step['num'] < $currentStep;
                        $isActive = $order->status !== 'selesai' && $step['num'] === $currentStep;
                        $isUpcoming = $step['num'] > $currentStep && $order->status !== 'selesai';
                        $isLineActive = $order->status === 'selesai' || $step['num'] < $currentStep;
                    @endphp

                    <div class="flex-1 flex flex-col items-center relative text-center">
                        <!-- Connector Line to Next Step -->
                        @if($idx < count($stepList) - 1)
                            <div class="absolute top-3.5 sm:top-4 left-1/2 w-full h-[2px] -translate-y-1/2 bg-slate-200 z-0 overflow-hidden">
                                <div class="h-full bg-primary-600 transition-all duration-500 {{ $isLineActive ? 'w-full' : 'w-0' }}"></div>
                            </div>
                        @endif

                        <!-- Step Dot (Centered) -->
                        <div class="relative z-10 flex items-center justify-center mb-2.5">
                            @if($isCompleted)
                                <!-- Completed: Solid cyan circle with checkmark -->
                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-primary-600 text-white flex items-center justify-center shadow-xs ring-4 ring-white transition-all">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.8" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                            @elseif($isActive)
                                <!-- Active: Pulsing cyan badge with step number -->
                                <div class="relative flex items-center justify-center">
                                    <span class="absolute w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-primary-500/25 animate-ping"></span>
                                    <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-primary-600 text-white flex items-center justify-center shadow-md shadow-primary-600/30 ring-4 ring-primary-100 font-extrabold text-xs transition-all">
                                        {{ $step['num'] }}
                                    </div>
                                </div>
                            @else
                                <!-- Upcoming: Clean outlined circle with number -->
                                <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white text-slate-400 border border-slate-300 ring-4 ring-white flex items-center justify-center font-bold text-xs transition-all">
                                    {{ $step['num'] }}
                                </div>
                            @endif
                        </div>

                        <!-- Step Text Explanation -->
                        <div class="px-1 max-w-[160px] sm:max-w-[200px]">
                            <h4 class="text-xs sm:text-sm font-bold leading-tight
                                @if($isActive) text-slate-900 font-extrabold
                                @elseif($isCompleted) text-slate-800
                                @else text-slate-400 @endif">
                                {{ $step['title'] }}
                            </h4>
                            <p class="text-[10px] sm:text-[11px] mt-1 leading-snug hidden sm:block
                                @if($isActive) text-primary-700 font-semibold
                                @elseif($isCompleted) text-slate-500
                                @else text-slate-400 @endif">
                                {{ $step['desc'] }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 3. Main Grid: Detail Operasional & Peta Navigasi -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start"
         x-data="supirMapComponent(
             {{ $currentLat }}, 
             {{ $currentLng }}, 
             {{ $order->jemput_lat ?: 'null' }}, 
             {{ $order->jemput_lng ?: 'null' }}, 
             {{ $order->tujuan_lat ? (float)$order->tujuan_lat : ($order->rumahSakit?->lat ?? -7.7289) }}, 
             {{ $order->tujuan_lng ? (float)$order->tujuan_lng : ($order->rumahSakit?->lng ?? 109.0094) }},
             '{{ $order->status }}'
         )"
         x-init="initMap()"
         @gps-updated.window="
            let payload = ($event.detail && typeof $event.detail === 'object' && 'lat' in $event.detail) 
                ? $event.detail 
                : (Array.isArray($event.detail) ? $event.detail[0] : {});
            if (payload && payload.lat && payload.lng) {
                updateAmbulancePos(payload.lat, payload.lng, payload.status);
            }
            if (payload && payload.arrived && window.gpsTrackerInstance) {
                window.gpsTrackerInstance.stopAutoDrive();
            }
         "
         @status-changed.window="
            let st = $event.detail?.status;
            if (st) onStatusChanged(st);
         ">

        <!-- Left Column: Informasi Rute, Pasien, & Safety Center (5 Cols) -->
        <div class="lg:col-span-5 space-y-6">

            <!-- Card: Alur Rute Penjemputan & Tujuan -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-3.5">
                <h3 class="text-sm font-bold text-slate-900 pb-2 border-b border-slate-100">Alur Rute Perjalanan</h3>

                <div class="space-y-2 text-xs">
                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 space-y-1">
                        <div class="flex items-center gap-1.5 text-sky-700 font-bold">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            <span class="uppercase text-[10px]">Titik Penjemputan Pasien</span>
                        </div>
                        <p class="font-bold text-slate-900 text-sm pl-5">{{ $order->lokasi_jemput }}</p>
                    </div>

                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 space-y-1">
                        <div class="flex items-center gap-1.5 text-emerald-700 font-bold">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <span class="uppercase text-[10px]">Tujuan Rumah Sakit / IGD</span>
                        </div>
                        <p class="font-bold text-slate-900 text-sm pl-5">{{ $order->tujuan_lokasi ?? $order->rumahSakit?->nama ?? 'RS Rujukan Terdekat' }}</p>
                    </div>
                </div>

                @if($order->kondisi_pasien)
                    <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-xs">
                        <span class="text-red-700 font-bold block text-[10px] uppercase">Kondisi Pasien</span>
                        <p class="text-slate-800 font-medium mt-0.5">{{ $order->kondisi_pasien }}</p>
                    </div>
                @endif
            </div>

            <!-- Card: Foto Verifikasi & Kondisi Pasien (Geotagging) -->
            @if($order->photo_path)
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-3" x-data="{ showPhotoZoom: false, imgLoaded: false, imgError: false }">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                        <div class="flex items-center gap-1.5">
                            <span class="text-sm">📸</span>
                            <h3 class="text-sm font-bold text-slate-900">Foto Pasien & Lokasi Penjemputan</h3>
                        </div>
                        <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                            Geotagged
                        </span>
                    </div>

                    <div class="relative rounded-xl overflow-hidden border border-slate-200 bg-slate-900 group cursor-pointer"
                         @click="showPhotoZoom = true">
                        <!-- Loading skeleton -->
                        <div x-show="!imgLoaded && !imgError" class="w-full h-44 bg-slate-800 animate-pulse flex items-center justify-center text-slate-400 text-xs">
                            <span>Memuat foto...</span>
                        </div>

                        <img src="{{ $order->photo_url ?? asset('storage/' . $order->photo_path) }}" 
                             alt="Foto Pasien & Lokasi" 
                             class="w-full h-44 object-cover object-center group-hover:scale-105 transition-transform duration-300"
                             x-show="!imgError"
                             x-on:load="imgLoaded = true"
                             x-on:error="imgError = true; imgLoaded = false">

                        <!-- Fallback jika gagal muat -->
                        <div x-show="imgError" class="w-full h-44 bg-slate-800 flex flex-col items-center justify-center p-4 text-center text-slate-300 space-y-1">
                            <span class="text-xl">⚠️</span>
                            <p class="font-bold text-xs">Berkas Foto Tidak Ditemukan</p>
                        </div>

                        <div class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold gap-1.5 backdrop-blur-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/></svg>
                            <span>Klik untuk Perbesar Foto</span>
                        </div>
                    </div>
                    
                    @if($order->photo_address)
                        <p class="text-[11px] text-slate-500 italic">
                            📍 {{ $order->photo_address }}
                        </p>
                    @endif

                    <!-- Lightbox Modal -->
                    <div x-show="showPhotoZoom" 
                         x-transition
                         class="fixed inset-0 z-[20000] bg-black/95 backdrop-blur-md flex items-center justify-center p-4"
                         @click="showPhotoZoom = false" style="display: none;">
                        <button type="button" @click="showPhotoZoom = false"
                                class="absolute top-5 right-5 text-white bg-white/20 hover:bg-white/30 rounded-full p-2.5 transition-colors z-10">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                        <div class="max-w-4xl max-h-[90vh] flex flex-col items-center">
                            <img src="{{ $order->photo_url ?? asset('storage/' . $order->photo_path) }}" 
                                 alt="Foto Pembesaran Pasien" 
                                 class="max-w-full max-h-[82vh] rounded-2xl object-contain shadow-2xl border border-white/10"
                                 @click.stop="">
                            @if($order->photo_address)
                                <div class="mt-2.5 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-xs text-center truncate max-w-lg">
                                    📍 {{ $order->photo_address }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <!-- Card: Safety Center (Pusat Keselamatan Driver) 🛡 -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-3">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                    <div class="flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-primary-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <h3 class="text-sm font-bold text-slate-900">Pusat Keselamatan Driver</h3>
                    </div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase">Emergency Protocol</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                    <a href="https://wa.me/6281234560002?text=Halo%20Dispatcher%20Ambulans%20Siaga,%20saya%20driver%20tugas%20%23{{ $order->kode_order }}%20membutuhkan%20koordinasi."
                       target="_blank"
                       class="p-2.5 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-800 font-semibold transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>Hubungi Dispatcher</span>
                    </a>

                    @if($order->no_hp_kontak)
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->no_hp_kontak) }}"
                           target="_blank"
                           class="p-2.5 rounded-lg bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-800 font-semibold transition-colors flex items-center gap-2">
                            <svg class="w-4 h-4 text-sky-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                            <span>Kontak Pelapor</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Card: Detail Kontak & Medis Pasien -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-3">
                <h3 class="text-sm font-bold text-slate-900 pb-2 border-b border-slate-100">Data Pelapor & Pasien</h3>

                <div class="space-y-2 text-xs">
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">Nama Pelapor / Pendamping:</span>
                        <span class="font-bold text-slate-800 text-right">
                            {{ $order->nama_pendamping ?: ($order->user?->name ?? $order->nama_pasien) }}
                            @if($order->hubungan_pendamping)
                                <span class="text-slate-500 font-normal">({{ $order->hubungan_pendamping }})</span>
                            @endif
                        </span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">No. WhatsApp Kontak:</span>
                        <span class="font-bold text-emerald-600">{{ $order->no_hp_pendamping ?: ($order->no_hp_kontak ?: '-') }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">NIK &amp; Jumlah Pendamping:</span>
                        <span class="font-mono text-slate-700">{{ $order->nik_pasien ?: '-' }} &bull; {{ $order->jumlah_pendamping ?: 1 }} Org</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-slate-50">
                        <span class="text-slate-500">Kelengkapan Dokumen:</span>
                        <span class="font-bold {{ ($order->foto_ktp && $order->foto_kk) ? 'text-emerald-700' : 'text-amber-600' }}">
                            {{ $order->foto_ktp ? 'KTP ✓' : 'KTP -' }} &bull; {{ $order->foto_kk ? 'KK ✓' : 'KK -' }}
                        </span>
                    </div>
                    @if($order->diagnosa_medis)
                        <div class="py-1">
                            <span class="text-slate-500 block">Diagnosa Medis:</span>
                            <span class="font-semibold text-slate-800">{{ $order->diagnosa_medis }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Live Chat Komunikasi Darurat -->
            @if(in_array($order->status, ['diproses', 'menuju_lokasi', 'membawa_pasien']))
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs h-[420px]">
                    <livewire:chat-box :pemesananId="$order->id" />
                </div>
            @endif

        </div>

        <!-- Right Column: Leaflet Map & GPS Broadcast (7 Cols) -->
        <div class="lg:col-span-7 flex flex-col lg:sticky lg:top-24 self-start" wire:ignore>
            <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs flex-1 flex flex-col min-h-[540px]">
                
                <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                            <span>Peta Navigasi & Satelit GPS</span>
                        </h3>
                        <p class="text-[11px] text-slate-500">Rute tercepat terhubung dengan satelit OSRM.</p>
                    </div>

                    <div class="flex items-center gap-2">
                        @if($targetNavLat && $targetNavLng)
                            <a href="https://www.google.com/maps/dir/?api=1&destination={{ $targetNavLat }},{{ $targetNavLng }}"
                               target="_blank"
                               class="px-3 py-1.5 rounded-lg text-xs font-bold bg-sky-50 text-sky-700 border border-sky-200 hover:bg-sky-100 transition-colors flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                <span>Google Maps</span>
                            </a>
                        @endif
                        <button type="button" @click="fitAllMarkers()"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition-colors">
                            Fokus Rute
                        </button>
                    </div>
                </div>

                <!-- Leaflet Map Box (Standardized with Masyarakat) -->
                <div class="relative w-full h-full min-h-[440px] rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden z-10">
                    <div id="supir-map" class="w-full h-full min-h-[440px]"></div>

                    <!-- Turn-by-turn ETA bar (Standardized with Masyarakat) -->
                    <div x-show="routeSummary" x-transition:enter="transition ease-out duration-300"
                         class="absolute top-3.5 left-3.5 sm:max-w-xs z-[1000] bg-white/95 backdrop-blur-md p-3 sm:p-3.5 rounded-2xl border border-slate-100 shadow-xl flex items-center gap-3">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-primary-700 text-white flex items-center justify-center shrink-0 shadow-md">
                            <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5 sm:gap-2">
                                <span class="text-xs sm:text-sm font-extrabold text-slate-900" x-text="routeEta"></span>
                                <span class="text-[10px] sm:text-xs font-bold text-primary-800 bg-primary-100 px-2 py-0.5 rounded-full" x-text="routeDistance"></span>
                            </div>
                            <p class="text-[10px] sm:text-[11px] text-slate-500 font-medium truncate max-w-[200px]" x-text="routeSummary"></p>
                        </div>
                    </div>
                </div>

                <!-- Legend & Panduan Simbol -->
                <div class="mt-3 p-3 sm:p-3.5 rounded-xl sm:rounded-2xl bg-slate-50 border border-slate-100 flex flex-wrap items-center justify-between gap-2.5 sm:gap-4 text-[11px] sm:text-xs">
                    <div class="flex items-center gap-3 sm:gap-4 flex-wrap">
                        <div class="flex items-center gap-1.5 font-bold text-slate-700">
                            <span class="w-2.5 h-2.5 sm:w-3 sm:h-3 rounded-full bg-[#077A97] inline-block flex-shrink-0"></span>
                            <span>Ambulans Siaga</span>
                        </div>
                        <div class="flex items-center gap-1.5 font-bold text-slate-700" x-show="!['membawa_pasien', 'selesai'].includes(orderStatus)">
                            <span class="w-2.5 h-2.5 sm:w-3 sm:h-3 rounded-full bg-[#EF4444] inline-block flex-shrink-0"></span>
                            <span>Titik Jemput Pasien</span>
                        </div>
                        <div class="flex items-center gap-1.5 font-bold text-slate-700" x-show="['membawa_pasien', 'selesai'].includes(orderStatus)">
                            <span class="w-2.5 h-2.5 sm:w-3 sm:h-3 rounded-full bg-[#10B981] inline-block flex-shrink-0"></span>
                            <span>Rumah Sakit Rujukan</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-1.5 text-slate-500 font-medium text-[11px]">
                        <span>🛰️ Satelit GPS Realtime</span>
                    </div>
                </div>

                <!-- GPS Telemetry & Controller Footer -->
                @if(in_array($order->status, ['menuju_lokasi', 'membawa_pasien', 'diproses']))
                    <div class="mt-4 pt-3 border-t border-slate-100 space-y-3"
                         x-data="gpsTracker(@this)"
                         x-init="init()">
                        
                        <!-- Bar Utama: GPS Satelit Nyata (Driver Hardware) -->
                        <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                            <div class="flex items-center flex-wrap gap-2.5">
                                <!-- Tombol Utama GPS Fisik Satelit -->
                                <button type="button"
                                        x-show="gpsSupported"
                                        @click="toggleGps()"
                                        :class="gpsActive ? 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-emerald-600/25 ring-2 ring-emerald-300' : 'bg-slate-900 hover:bg-slate-800 text-white'"
                                        class="px-4 py-2.5 rounded-xl text-xs font-extrabold shadow-md transition-all flex items-center gap-2 cursor-pointer active:scale-95">
                                    <span class="relative flex h-2.5 w-2.5">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full" :class="gpsActive ? 'bg-white opacity-75' : 'bg-slate-400'"></span>
                                        <span class="relative inline-flex rounded-full h-2.5 w-2.5" :class="gpsActive ? 'bg-white' : 'bg-slate-300'"></span>
                                    </span>
                                    <span x-text="gpsActive ? '🛰️ Siaran GPS Satelit: AKTIF' : '🛰️ Aktifkan Siaran GPS HP'"></span>
                                </button>

                                <span x-show="gpsActive" class="text-[11px] font-bold text-emerald-800 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200 flex items-center gap-1.5">
                                    <span>📍</span>
                                    <span x-text="lastCoords || 'Mencari sinyal satelit...'"></span>
                                </span>

                                <span x-show="!gpsActive" class="text-[11px] text-slate-500 font-medium">
                                    Klik tombol untuk menyiarkan posisi ambulans secara langsung ke pasien.
                                </span>
                            </div>

                            <!-- Tombol Buka/Tutup Alat Demo & Pengujian Internal -->
                            <button type="button"
                                    @click="showDemoTools = !showDemoTools"
                                    class="text-[11px] font-bold px-3 py-1.5 rounded-lg border transition-colors flex items-center gap-1.5 cursor-pointer"
                                    :class="showDemoTools ? 'bg-amber-50 text-amber-800 border-amber-300' : 'bg-slate-100 text-slate-600 hover:bg-slate-200 border-slate-200'">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span x-text="showDemoTools ? 'Tutup Alat Demo' : 'Mode Demo & Pengujian'"></span>
                            </button>
                        </div>

                        <!-- Panel Collapsible Alat Pengujian / Demo (Tersembunyi secara default) -->
                        <div x-show="showDemoTools" x-transition class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex flex-wrap items-center justify-between gap-3 text-xs">
                            <div class="flex items-center flex-wrap gap-2">
                                <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-amber-100 text-amber-800 uppercase tracking-wider">
                                    Simulasi Demo
                                </span>
                                <!-- Tombol Auto-Drive Simulasi Otomatis -->
                                <button type="button"
                                        @click="toggleAutoDrive()"
                                        :class="autoDriving ? 'bg-amber-500 hover:bg-amber-600 text-white shadow-amber-500/25 ring-2 ring-amber-300' : 'bg-primary-600 hover:bg-primary-700 text-white shadow-primary-600/25'"
                                        class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition-all shadow-xs flex items-center gap-1.5 cursor-pointer active:scale-95">
                                    <template x-if="!autoDriving">
                                        <span class="flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                            <span>Mulai Simulasi Otomatis</span>
                                        </span>
                                    </template>
                                    <template x-if="autoDriving">
                                        <span class="flex items-center gap-1">
                                            <span class="w-2 h-2 rounded-full bg-white animate-ping"></span>
                                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                                            <span>Jeda Simulasi</span>
                                        </span>
                                    </template>
                                </button>

                                <!-- Tombol Manual 1 Step -->
                                <button type="button"
                                        wire:click="simulateGpsStep"
                                        class="px-3 py-1.5 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 text-xs font-semibold transition-all shadow-2xs active:scale-95 cursor-pointer">
                                    Maju 1 Langkah
                                </button>

                                <!-- Tombol Uji Alarm Watchdog (Demo Atasan) -->
                                <button type="button"
                                        @click="$dispatch('watchdog-demo-trigger')"
                                        class="px-3 py-1.5 rounded-[5px] bg-white hover:bg-red-50 text-red-700 border border-red-200 text-xs font-bold transition-colors cursor-pointer">
                                    Uji Alarm Diam
                                </button>
                            </div>

                            <p class="text-[11px] text-slate-500 italic">
                                *Gunakan mode simulasi untuk presentasi / uji coba tanpa pergerakan ambulans nyata di jalan.
                            </p>
                        </div>
                    </div>
                @endif

            </div>
        </div>

    </div>

    <!-- Leaflet Script for Supir Navigation Map -->
    <script>
        function supirMapComponent(ambLat, ambLng, jemputLat, jemputLng, rsLat, rsLng, orderStatus) {
            return {
                map: null,
                ambMarker: null,
                jemputMarker: null,
                rsMarker: null,
                routeLayerGroup: null,
                routeReqId: 0,
                routeDistance: '',
                routeEta: '',
                routeSummary: '',
                ambLat: ambLat,
                ambLng: ambLng,
                jemputLat: jemputLat,
                jemputLng: jemputLng,
                rsLat: rsLat,
                rsLng: rsLng,
                orderStatus: orderStatus,

                initMap() {
                    window.supirMapInstance = this;
                    const defaultLat = this.ambLat || this.jemputLat || -7.7188;
                    const defaultLng = this.ambLng || this.jemputLng || 109.0159;

                    this.map = L.map('supir-map', {
                        zoomControl: true,
                        attributionControl: false
                    }).setView([defaultLat, defaultLng], 14);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                        maxZoom: 19
                    }).addTo(this.map);

                    this.routeLayerGroup = L.layerGroup().addTo(this.map);

                    const ambIcon = L.divIcon({
                        className: 'custom-amb-icon',
                        html: `<div style="background:#0F2742; width:32px; height:32px; border-radius:50%; border:2px solid white; box-shadow:0 2px 8px rgba(0,0,0,0.3); display:flex; align-items:center; justify-content:center; color:white; font-weight:bold; font-size:13px;">🚑</div>`,
                        iconSize: [32, 32],
                        iconAnchor: [16, 16]
                    });

                    const jemputIcon = (typeof window.getPatientPin3DIcon === 'function')
                        ? window.getPatientPin3DIcon({ size: 28 })
                        : L.divIcon({
                            className: 'custom-jemput-icon',
                            html: `<div style="background:#EF4444; width:28px; height:28px; border-radius:50%; border:2px solid white; box-shadow:0 2px 6px rgba(239,68,68,0.4); display:flex; align-items:center; justify-content:center; color:white; font-size:12px;">📍</div>`,
                            iconSize: [28, 28],
                            iconAnchor: [14, 28]
                        });

                    const rsIcon = (typeof window.getHospital3DIcon === 'function')
                        ? window.getHospital3DIcon({ size: 50 })
                        : L.divIcon({
                            className: 'custom-rs-icon',
                            html: `<div style="background:#16A36A; width:34px; height:34px; border-radius:50%; border:2px solid white; box-shadow:0 2px 6px rgba(22,163,106,0.4); display:flex; align-items:center; justify-content:center; color:white; font-size:16px;">🏥</div>`,
                            iconSize: [34, 34],
                            iconAnchor: [17, 34]
                        });

                    const destLat = ['membawa_pasien', 'selesai'].includes(this.orderStatus) ? this.rsLat : this.jemputLat;
                    const destLng = ['membawa_pasien', 'selesai'].includes(this.orderStatus) ? this.rsLng : this.jemputLng;

                    if (typeof window.createLeafletAmbulance3DMarker === 'function') {
                        this.ambMarker = window.createLeafletAmbulance3DMarker(this.map, defaultLat, defaultLng, {
                            size: 58,
                            autoSpin: false,
                            destLat: destLat,
                            destLng: destLng
                        }).bindPopup('<b>Posisi Ambulans Anda</b><br>Terpantau GPS Realtime');
                    } else {
                        this.ambMarker = L.marker([defaultLat, defaultLng], {
                            icon: ambIcon,
                            title: 'Posisi Ambulans'
                        }).addTo(this.map).bindPopup('<b>Posisi Ambulans</b>');
                    }

                    // Pickup Marker 3D: HANYA saat menuju lokasi jemput / diproses
                    if (this.jemputLat && this.jemputLng && !['membawa_pasien', 'selesai'].includes(this.orderStatus)) {
                        this.jemputMarker = L.marker([this.jemputLat, this.jemputLng], {
                            icon: jemputIcon,
                            zIndexOffset: 1000
                        }).addTo(this.map).bindPopup('<b>Titik Jemput Pasien</b>');
                    }

                    // Hospital Marker: HANYA saat membawa pasien / selesai
                    if (this.rsLat && this.rsLng && this.rsLat !== 0 && ['membawa_pasien', 'selesai'].includes(this.orderStatus)) {
                        this.rsMarker = L.marker([this.rsLat, this.rsLng], {
                            icon: rsIcon
                        }).addTo(this.map).bindPopup('<b>Rumah Sakit Rujukan</b>');
                    }

                    this.drawPolyline(this.orderStatus);
                    this.fitAllMarkers();

                    setTimeout(() => {
                        if (this.map) {
                            this.map.invalidateSize();
                            this.fitAllMarkers();
                        }
                    }, 350);
                },

                onStatusChanged(newStatus) {
                    if (!newStatus) return;
                    this.orderStatus = newStatus;
                    this.drawPolyline(newStatus);
                    this.fitAllMarkers();
                },

                _slideRafId: null,

                slideToPosition(targetLat, targetLng, duration = 1800) {
                    if (!this.ambMarker) return;
                    const startLatLng = this.ambMarker.getLatLng();
                    const startLat = startLatLng.lat;
                    const startLng = startLatLng.lng;

                    const deltaDist = Math.hypot(targetLat - startLat, targetLng - startLng);
                    if (deltaDist < 0.000005) {
                        return;
                    }

                    if (this._slideRafId) {
                        cancelAnimationFrame(this._slideRafId);
                        this._slideRafId = null;
                    }

                    const startTime = performance.now();

                    const step = (currentTime) => {
                        const elapsed = currentTime - startTime;
                        const progress = Math.min(elapsed / duration, 1);
                        const ease = progress < 0.5 ? 2 * progress * progress : 1 - Math.pow(-2 * progress + 2, 2) / 2;

                        const curLat = startLat + (targetLat - startLat) * ease;
                        const curLng = startLng + (targetLng - startLng) * ease;

                        this.ambMarker.setLatLng([curLat, curLng]);
                        if (this.ambMarker.engine3D) {
                            this.ambMarker.engine3D.updatePosition(curLat, curLng);
                        }

                        if (progress < 1) {
                            this._slideRafId = requestAnimationFrame(step);
                        } else {
                            this.ambMarker.setLatLng([targetLat, targetLng]);
                            if (this.ambMarker.engine3D) {
                                this.ambMarker.engine3D.updatePosition(targetLat, targetLng);
                            }
                            this._slideRafId = null;
                        }
                    };

                    this._slideRafId = requestAnimationFrame(step);
                },

                updateAmbulancePos(newLat, newLng, updatedStatus) {
                    let statusChanged = false;
                    if (updatedStatus && updatedStatus !== this.orderStatus) {
                        this.orderStatus = updatedStatus;
                        statusChanged = true;
                    }

                    if (newLat && newLng) {
                        this.ambLat = newLat;
                        this.ambLng = newLng;
                        if (this.ambMarker) {
                            this.slideToPosition(newLat, newLng, 1800);
                        }
                    }

                    this.drawPolyline(this.orderStatus);
                    if (statusChanged) {
                        this.fitAllMarkers();
                    }
                },

                async fetchOsrmRoute(startLatLng, endLatLng, color, weight, opacity, reqId) {
                    let routeCoords = [[startLatLng.lat, startLatLng.lng], [endLatLng.lat, endLatLng.lng]];
                    let distKm = '';
                    let etaMin = '';
                    let summary = 'Jalan Utama';

                    try {
                        const url = `https://router.project-osrm.org/route/v1/driving/${startLatLng.lng},${startLatLng.lat};${endLatLng.lng},${endLatLng.lat}?overview=full&geometries=geojson&steps=true`;
                        const response = await fetch(url);
                        const data = await response.json();

                        if (data.code === 'Ok' && data.routes && data.routes.length > 0) {
                            const route = data.routes[0];
                            routeCoords = route.geometry.coordinates.map(c => [c[1], c[0]]);
                            distKm = (route.distance / 1000).toFixed(1) + ' km';
                            etaMin = Math.max(1, Math.ceil(route.duration / 60)) + ' Menit';
                            summary = (route.legs && route.legs[0] && route.legs[0].summary) ? route.legs[0].summary : 'Jalan Utama';

                            // Arahkan moncong ambulans 3D persis menyusuri rute jalan OSRM!
                            if (routeCoords && routeCoords.length >= 2) {
                                const alignCar = () => {
                                    if (this.ambMarker && this.ambMarker.engine3D) {
                                        this.ambMarker.engine3D.setHeadingAlongRoad(
                                            routeCoords[0][0], routeCoords[0][1],
                                            routeCoords[1][0], routeCoords[1][1]
                                        );
                                    }
                                };
                                alignCar();
                                setTimeout(alignCar, 150);
                            }
                        }
                    } catch (e) {
                        console.warn('OSRM routing fallback:', e);
                    }

                    if (reqId !== this.routeReqId) {
                        return; // Abaikan respons tertunda
                    }

                    if (this.routeLayerGroup) {
                        this.routeLayerGroup.clearLayers();
                        const routeLayer = L.polyline(routeCoords, {
                            color: color,
                            weight: weight,
                            opacity: opacity,
                            lineCap: 'round',
                            lineJoin: 'round'
                        });
                        this.routeLayerGroup.addLayer(routeLayer);
                    }

                    if (distKm) {
                        this.routeDistance = distKm;
                        this.routeEta = etaMin;
                        this.routeSummary = summary;
                    }
                },

                async drawPolyline(statusOrder) {
                    const activeStatus = statusOrder || this.orderStatus;
                    this.orderStatus = activeStatus;
                    this.routeReqId = (this.routeReqId || 0) + 1;
                    const currentReq = this.routeReqId;

                    // Kasus 1: Ambulans membawa pasien ke RS (Tahap 2)
                    if (activeStatus === 'membawa_pasien' || activeStatus === 'selesai') {
                        if (this.jemputMarker) {
                            this.map.removeLayer(this.jemputMarker);
                            this.jemputMarker = null;
                        }
                        if (!this.rsMarker && this.rsLat && this.rsLng) {
                            const rsIcon = (typeof window.getHospital3DIcon === 'function')
                                ? window.getHospital3DIcon({ size: 50 })
                                : L.divIcon({
                                    className: 'custom-rs-icon',
                                    html: `<div style="background:#16A36A; width:34px; height:34px; border-radius:50%; border:2px solid white; box-shadow:0 2px 6px rgba(22,163,106,0.4); display:flex; align-items:center; justify-content:center; color:white; font-size:16px;">🏥</div>`,
                                    iconSize: [34, 34],
                                    iconAnchor: [17, 34]
                                });
                            this.rsMarker = L.marker([this.rsLat, this.rsLng], {
                                icon: rsIcon,
                                zIndexOffset: 950
                            }).addTo(this.map).bindPopup('<b>Rumah Sakit Rujukan</b>');
                        }

                        if (this.ambMarker && this.rsMarker) {
                            await this.fetchOsrmRoute(
                                this.ambMarker.getLatLng(),
                                this.rsMarker.getLatLng(),
                                '#077A97', 5.5, 0.95, currentReq
                            );
                        }
                        return;
                    }

                    // Kasus 2: Ambulans menuju jemput (Tahap 1)
                    if (this.rsMarker) {
                        this.map.removeLayer(this.rsMarker);
                        this.rsMarker = null;
                    }

                    if (!this.jemputMarker && this.jemputLat && this.jemputLng) {
                        const jemputIcon = (typeof window.getPatientPin3DIcon === 'function')
                            ? window.getPatientPin3DIcon({ size: 28 })
                            : L.divIcon({
                                className: 'custom-jemput-icon',
                                html: `<div style="background:#EF4444; width:28px; height:28px; border-radius:50%; border:2px solid white; box-shadow:0 2px 6px rgba(239,68,68,0.4); display:flex; align-items:center; justify-content:center; color:white; font-size:12px;">📍</div>`,
                                iconSize: [28, 28],
                                iconAnchor: [14, 28]
                            });
                        this.jemputMarker = L.marker([this.jemputLat, this.jemputLng], {
                            icon: jemputIcon,
                            zIndexOffset: 1000
                        }).addTo(this.map).bindPopup('<b>Titik Jemput Pasien</b>');
                    }

                    if (this.ambMarker && this.jemputMarker) {
                        await this.fetchOsrmRoute(
                            this.ambMarker.getLatLng(),
                            this.jemputMarker.getLatLng(),
                            '#077A97', 5.5, 0.95, currentReq
                        );
                    }
                },

                fitAllMarkers() {
                    const bounds = L.latLngBounds([]);
                    if (this.ambMarker) bounds.extend(this.ambMarker.getLatLng());
                    if (this.jemputMarker) bounds.extend(this.jemputMarker.getLatLng());
                    if (this.rsMarker) bounds.extend(this.rsMarker.getLatLng());

                    if (bounds.isValid()) {
                        this.map.fitBounds(bounds, { padding: [50, 50], maxZoom: 15 });
                    }
                }
            }
        }
    </script>

    <script>
        function gpsTracker(livewireComponent) {
            return {
                gpsActive: false,
                showDemoTools: false,
                autoDriving: false,
                autoDriveInterval: null,
                gpsSupported: 'geolocation' in navigator,
                watchId: null,
                lastCoords: null,

                init() {
                    window.gpsTrackerInstance = this;
                },

                toggleAutoDrive() {
                    if (this.autoDriving) {
                        this.stopAutoDrive();
                    } else {
                        this.startAutoDrive();
                    }
                },

                startAutoDrive() {
                    this.autoDriving = true;
                    livewireComponent.call('simulateGpsStep');
                    if (this.autoDriveInterval) clearInterval(this.autoDriveInterval);
                    this.autoDriveInterval = setInterval(() => {
                        if (!this.autoDriving) {
                            clearInterval(this.autoDriveInterval);
                            return;
                        }
                        livewireComponent.call('simulateGpsStep');
                    }, 2000);
                },

                stopAutoDrive() {
                    this.autoDriving = false;
                    if (this.autoDriveInterval) {
                        clearInterval(this.autoDriveInterval);
                        this.autoDriveInterval = null;
                    }
                },

                toggleGps() {
                    if (this.gpsActive) {
                        this.stopGps();
                    } else {
                        this.startGps();
                    }
                },

                startGps() {
                    if (!this.gpsSupported) return;

                    const options = {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0 // Wajib fresh satellite fix untuk real-time navigation
                    };

                    this.watchId = navigator.geolocation.watchPosition(
                        (position) => this.onPositionUpdate(position),
                        (error) => this.onPositionError(error),
                        options
                    );

                    this.gpsActive = true;
                    livewireComponent.call('toggleGpsTracking');
                },

                stopGps() {
                    if (this.watchId !== null) {
                        navigator.geolocation.clearWatch(this.watchId);
                        this.watchId = null;
                    }
                    this.gpsActive = false;
                    this.lastCoords = null;
                    livewireComponent.call('toggleGpsTracking');
                },

                onPositionUpdate(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    const speed = position.coords.speed ? Math.round(position.coords.speed * 3.6) : 0;
                    const heading = position.coords.heading ? Math.round(position.coords.heading) : 0;
                    const accuracy = position.coords.accuracy ? Math.round(position.coords.accuracy) : null;

                    this.lastCoords = lat.toFixed(5) + ', ' + lng.toFixed(5) + (accuracy ? ' (±' + accuracy + 'm)' : '');

                    livewireComponent.call('updateGpsLocation', lat, lng, speed, heading);
                    window.dispatchEvent(new CustomEvent('watchdog-gps-sample', {
                        detail: { lat, lng, speed }
                    }));

                    if (window.supirMapInstance) {
                        window.supirMapInstance.updateAmbulancePos(lat, lng);
                        if (window.supirMapInstance.map) {
                            window.supirMapInstance.map.panTo([lat, lng]);
                        }
                    }
                },

                onPositionError(error) {
                    console.warn('[GPS Error]', error.message);
                    if (error.code === error.PERMISSION_DENIED) {
                        alert('Izin lokasi ditolak. Aktifkan izin lokasi (GPS) di pengaturan browser smartphone Anda.');
                        this.stopGps();
                    }
                }
            };
        }

        function driverWatchdog(initialAlert, initialStatus) {
            return {
                orderStatus: initialStatus,
                alertOpen: false,
                soundMuted: false,
                showReasonBox: false,
                snoozedUntil: 0,
                alertData: {
                    reason: null,
                    title: '',
                    message: '',
                    idle_seconds: 0,
                    distance_to_target_m: null,
                },
                anchorLat: null,
                anchorLng: null,
                anchorAt: Date.now(),
                alarmTimer: null,
                idleCheckTimer: null,

                init() {
                    if (initialAlert && initialAlert.is_alert) {
                        this.activateAlert(initialAlert);
                    }

                    // Pantau terus per 10 detik untuk kasus driver mengaktifkan GPS HP tapi tidak bergerak
                    this.idleCheckTimer = setInterval(() => {
                        if (!['diproses', 'menuju_lokasi', 'membawa_pasien'].includes(this.orderStatus)) {
                            this.stopAlarm();
                            return;
                        }
                        if (Date.now() < this.snoozedUntil) return;

                        if (this.anchorLat !== null && this.anchorLng !== null) {
                            const localIdleSec = Math.floor((Date.now() - this.anchorAt) / 1000);
                            const threshold = this.orderStatus === 'diproses' ? 120 : 180;
                            if (localIdleSec >= threshold && !this.alertOpen) {
                                const menit = Math.max(1, Math.floor(localIdleSec / 60));
                                this.activateAlert({
                                    is_alert: true,
                                    reason: this.orderStatus === 'diproses' ? 'belum_berangkat' : 'berhenti_di_jalan',
                                    title: this.orderStatus === 'diproses'
                                        ? 'Segera Berangkat ke Lokasi Pasien'
                                        : 'Armada Terdeteksi Berhenti di Titik yang Sama',
                                    message: `Posisi armada belum bergeser selama ${menit} menit. Segera lanjutkan perjalanan atau laporkan kendala.`,
                                    idle_seconds: localIdleSec,
                                    distance_to_target_m: this.alertData.distance_to_target_m,
                                });
                            }
                        }
                    }, 10000);
                },

                haversineMeters(lat1, lng1, lat2, lng2) {
                    const R = 6371000;
                    const toRad = (d) => d * Math.PI / 180;
                    const dLat = toRad(lat2 - lat1);
                    const dLng = toRad(lng2 - lng1);
                    const a = Math.sin(dLat / 2) ** 2
                        + Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) * Math.sin(dLng / 2) ** 2;
                    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                },

                onGpsSample(sample) {
                    if (!sample || !sample.lat || !sample.lng) return;

                    if (this.anchorLat === null || this.anchorLng === null) {
                        this.anchorLat = sample.lat;
                        this.anchorLng = sample.lng;
                        this.anchorAt = Date.now();
                        return;
                    }

                    const movedM = this.haversineMeters(this.anchorLat, this.anchorLng, sample.lat, sample.lng);
                    // Jika armada bergerak >= 30 meter atau kecepatan > 5 km/jam, reset anchor & hentikan alarm otomatis
                    if (movedM >= 30 || (sample.speed && sample.speed > 5)) {
                        this.anchorLat = sample.lat;
                        this.anchorLng = sample.lng;
                        this.anchorAt = Date.now();
                        if (this.alertOpen) {
                            this.stopAlarm();
                        }
                    }
                },

                onBackendUpdate(rawPayload) {
                    const payload = Array.isArray(rawPayload) ? (rawPayload[0] || {}) : (rawPayload || {});
                    if (payload.status) {
                        this.orderStatus = payload.status;
                    }
                    if (payload.snoozed) {
                        this.stopAlarm();
                        return;
                    }
                    if (Date.now() < this.snoozedUntil) return;

                    if (payload.is_alert) {
                        this.activateAlert(payload);
                    } else if (payload.near_target) {
                        this.stopAlarm();
                    }
                },

                onSnoozed(rawPayload) {
                    const payload = Array.isArray(rawPayload) ? (rawPayload[0] || {}) : (rawPayload || {});
                    const minutes = payload.minutes || 5;
                    this.snoozedUntil = Date.now() + (minutes * 60 * 1000);
                    this.anchorAt = Date.now();
                    this.stopAlarm();
                },

                triggerDemo() {
                    this.snoozedUntil = 0;
                    this.soundMuted = false;
                    this.activateAlert({
                        is_alert: true,
                        reason: this.orderStatus === 'diproses' ? 'belum_berangkat' : 'berhenti_di_jalan',
                        title: this.orderStatus === 'diproses'
                            ? 'Segera Berangkat ke Lokasi Pasien'
                            : 'Armada Terdeteksi Berhenti di Titik yang Sama',
                        message: 'Simulasi Watchdog: Armada terdeteksi diam di koordinat awal. Segera menuju titik penjemputan atau laporkan kendala jalan ke Operator.',
                        idle_seconds: 185,
                        distance_to_target_m: 1450,
                    });
                },

                activateAlert(data) {
                    const wasClosed = !this.alertOpen;
                    this.alertData = { ...this.alertData, ...data };
                    this.alertOpen = true;
                    this.showReasonBox = false;

                    if (wasClosed) {
                        this.playAlertTone();
                        if (navigator.vibrate) {
                            navigator.vibrate([350, 150, 350]);
                        }
                        if (this.alarmTimer) clearInterval(this.alarmTimer);
                        this.alarmTimer = setInterval(() => {
                            if (this.alertOpen && !this.soundMuted) {
                                this.playAlertTone();
                                if (navigator.vibrate) {
                                    navigator.vibrate([300, 150, 300]);
                                }
                            }
                        }, 12000);
                    }
                },

                stopAlarm() {
                    this.alertOpen = false;
                    this.showReasonBox = false;
                    if (this.alarmTimer) {
                        clearInterval(this.alarmTimer);
                        this.alarmTimer = null;
                    }
                },

                acknowledgeContinue() {
                    // Reset anchor timer 3 menit saat driver menekan Lanjutkan Perjalanan
                    this.anchorAt = Date.now();
                    this.snoozedUntil = Date.now() + (90 * 1000);
                    this.stopAlarm();
                },

                playAlertTone() {
                    if (this.soundMuted) return;
                    try {
                        const AudioCtx = window.AudioContext || window.webkitAudioContext;
                        if (!AudioCtx) return;
                        const ctx = new AudioCtx();
                        if (ctx.state === 'suspended') {
                            ctx.resume();
                        }

                        const now = ctx.currentTime;
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.type = 'triangle';

                        osc.frequency.setValueAtTime(880, now);
                        osc.frequency.setValueAtTime(660, now + 0.18);
                        osc.frequency.setValueAtTime(880, now + 0.36);
                        osc.frequency.setValueAtTime(660, now + 0.54);

                        gain.gain.setValueAtTime(0.01, now);
                        gain.gain.linearRampToValueAtTime(0.28, now + 0.04);
                        gain.gain.setValueAtTime(0.28, now + 0.62);
                        gain.gain.exponentialRampToValueAtTime(0.001, now + 0.85);

                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.start(now);
                        osc.stop(now + 0.9);
                    } catch (e) {
                        console.warn('Watchdog audio notice:', e);
                    }
                }
            };
        }
    </script>

    <!-- Modal Pengingat Watchdog Supir (Anti-AI-Slop Editorial Style) -->
    <div x-show="alertOpen"
         x-transition.opacity.duration.150ms
         style="display: none;"
         class="fixed inset-0 z-[120] bg-slate-950/75 flex items-center justify-center p-4">
        <div class="bg-white rounded-[5px] border border-slate-200 border-l-4 border-l-red-600 max-w-md w-full shadow-2xl overflow-hidden">
            <div class="p-6 space-y-4">
                <!-- Editorial Eyebrow -->
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-[2px] bg-red-600 shrink-0"></span>
                        <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-red-700">
                            Pengingat Pengemudi
                        </span>
                    </div>
                    <button type="button"
                            @click="soundMuted = !soundMuted"
                            class="text-[11px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-[5px] border border-slate-200 text-slate-600 hover:bg-slate-50 cursor-pointer"
                            x-text="soundMuted ? 'Suara: Bisu' : 'Suara: Aktif'">
                    </button>
                </div>

                <div>
                    <h3 class="text-lg font-extrabold text-slate-900 tracking-tight leading-snug" x-text="alertData.title"></h3>
                    <p class="text-xs sm:text-sm text-slate-600 mt-1.5 leading-relaxed" x-text="alertData.message"></p>
                </div>

                <!-- Ringkasan Metrik Singkat -->
                <div class="grid grid-cols-2 gap-3 p-3 rounded-[5px] bg-slate-50 border border-slate-200 text-xs">
                    <div>
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Durasi Diam</span>
                        <span class="font-mono font-bold text-slate-900" x-text="Math.max(1, Math.floor((alertData.idle_seconds || 0) / 60)) + ' Menit'"></span>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Jarak ke Tujuan</span>
                        <span class="font-mono font-bold text-slate-900"
                              x-text="alertData.distance_to_target_m !== null ? (alertData.distance_to_target_m >= 1000 ? (alertData.distance_to_target_m / 1000).toFixed(1) + ' km' : alertData.distance_to_target_m + ' m') : '-'"></span>
                    </div>
                </div>

                <!-- Pilihan Alasan Kendala Lapangan (Tunda 5 Menit & Lapor ke Operator) -->
                <div x-show="showReasonBox" x-transition class="p-3.5 rounded-[5px] bg-slate-50 border border-slate-200 space-y-2">
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-slate-700">Pilih Alasan Kendala (Dilaporkan ke Operator):</span>
                    <div class="grid grid-cols-1 gap-2">
                        @foreach(['Macet Lalu Lintas Parah', 'Isi BBM / Kendala Teknis Kendaraan', 'Koordinasi Alamat dengan Keluarga Pasien'] as $alasan)
                            <button type="button"
                                    wire:click="snoozeWatchdogAlert('{{ $alasan }}')"
                                    class="w-full text-left px-3 py-2 rounded-[5px] bg-white hover:bg-[#EDF6F8] border border-slate-200 hover:border-[#077A97] text-xs font-semibold text-slate-800 transition-colors cursor-pointer">
                                {{ $alasan }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Tombol Aksi Utama -->
                <div class="flex flex-col sm:flex-row gap-2.5 pt-2">
                    @if($order->status === 'diproses')
                        <button type="button"
                                wire:click="updateStatus('menuju_lokasi')"
                                @click="stopAlarm()"
                                class="flex-1 py-2.5 px-4 rounded-[5px] bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-wider transition-colors cursor-pointer">
                            Mulai Menuju Lokasi
                        </button>
                    @else
                        <button type="button"
                                @click="acknowledgeContinue()"
                                class="flex-1 py-2.5 px-4 rounded-[5px] bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs uppercase tracking-wider transition-colors cursor-pointer">
                            Lanjutkan Perjalanan
                        </button>
                    @endif

                    <button type="button"
                            @click="showReasonBox = !showReasonBox"
                            class="py-2.5 px-4 rounded-[5px] bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-bold text-xs uppercase tracking-wider transition-colors cursor-pointer">
                        Laporkan Kendala
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
