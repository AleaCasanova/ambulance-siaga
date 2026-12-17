<div class="bg-slate-50 min-h-screen">
    <!-- Dedicated Hero Section: Pemesanan Ambulans Darurat -->
    <section class="relative pt-20 overflow-hidden bg-[#077A97]">
        <!-- Background Image (Evakuasi Pasien & Respon Cepat Medis) -->
        <div class="absolute inset-0 z-0 bg-cover bg-center"
             style="background-image: url('{{ asset('images/beranda_utama_bg.jpg') }}');">
            <!-- Overlay Transparan untuk Mempertajam Teks (Terang & Jernih) -->
            <div class="absolute inset-0 bg-black/20"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-black/65 via-black/25 to-transparent"></div>
        </div>

        <!-- Hero Content -->
        <div class="max-w-7xl mx-auto px-6 lg:px-12 min-h-[460px] sm:min-h-[500px] lg:min-h-[540px] flex items-center relative z-20 py-14 sm:py-16">
            <div class="max-w-3xl text-left text-white pr-4 lg:pr-12">
                <!-- Editorial Eyebrow -->
                <div class="inline-flex items-center gap-3 mb-4 sm:mb-5">
                    <span class="w-8 h-[2px] bg-amber-400 shrink-0"></span>
                    <span class="text-[11px] sm:text-xs font-bold tracking-[0.2em] uppercase text-white/95 drop-shadow-[0_1px_4px_rgba(0,0,0,0.85)]">
                        Layanan Darurat 24 Jam &bull; Tanpa Tarif
                    </span>
                </div>

                <!-- Big Headline -->
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black leading-tight sm:leading-[1.15] mb-4 text-white drop-shadow-[0_3px_6px_rgba(0,0,0,0.85)] tracking-tight">
                    Pesan Ambulans Darurat Cepat & Profesional
                </h1>

                <!-- Subtitle -->
                <p class="text-xs sm:text-base lg:text-lg text-slate-100 mb-8 max-w-2xl leading-relaxed font-medium drop-shadow-[0_2px_4px_rgba(0,0,0,0.8)]">
                    Layanan pemesanan ambulans gawat darurat dan evakuasi medis terintegrasi 24 jam untuk rujukan rumah sakit, pertolongan pertama, dan penjemputan pasien secara 100% tanpa tarif.
                </p>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                    <a href="#form-pemesanan" 
                       class="inline-flex items-center justify-center gap-2 border-2 border-white text-white hover:bg-white hover:text-primary-600 px-6 sm:px-8 py-3 sm:py-3.5 rounded-lg font-bold text-xs sm:text-sm uppercase tracking-wider transition-all shadow-[0_4px_15px_rgba(0,0,0,0.4)] hover:shadow-xl active:scale-95 bg-black/25 backdrop-blur-xs">
                        <span>Isi Formulir Pemesanan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                    </a>

                    <a href="tel:{{ str_replace('-', '', $telepon ?? '081234567890') }}" 
                       class="inline-flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-5 sm:px-7 py-3 sm:py-3.5 rounded-lg font-bold text-xs sm:text-sm uppercase tracking-wider transition-all shadow-[0_4px_15px_rgba(9,94,112,0.4)] hover:shadow-lg active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>Hotline: {{ $telepon ?? '0812-3456-7890' }}</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content: Form & Map Section -->
    <main id="form-pemesanan" class="scroll-mt-20 py-12 sm:py-16 px-4 sm:px-6 lg:px-12 max-w-7xl mx-auto min-h-screen relative">
        <!-- Section Header -->
        <div class="mb-8 flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-200/80 pb-6">
            <div>
                <div class="flex items-center gap-3 mb-2.5">
                    <span class="w-8 h-[2px] bg-primary-600 shrink-0"></span>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-primary-700">Formulir Kedaruratan &amp; Peta Digital</span>
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-[2.25rem] font-black text-slate-900 leading-tight tracking-tight">Formulir Pemesanan Ambulans</h2>
                <p class="text-slate-600 text-xs sm:text-sm mt-1.5 max-w-xl font-medium">Lengkapi data pasien atau tentukan titik penjemputan secara presisi melalui peta interaktif.</p>
            </div>

            <div class="flex items-center gap-2 self-start sm:self-auto">
                <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-700">
                    Layanan 100% Tanpa Tarif
                </span>
            </div>
        </div>

        <!-- Pengingat Halus Pesanan Sebelumnya yang Datanya Belum Lengkap (Tidak Memblokir Darurat) -->
        @if(isset($incompleteOrders) && $incompleteOrders->count() > 0)
            @php $firstIncomplete = $incompleteOrders->first(); @endphp
            <div class="mb-8 bg-white rounded-xl border border-amber-200 border-l-4 border-l-amber-500 p-4 sm:p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-amber-700">
                            Perhatian: {{ $incompleteOrders->count() }} Pesanan Belum Melengkapi Data
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Pesanan <span class="font-mono font-bold text-slate-800">#{{ $firstIncomplete->kode_order }}</span> ({{ $firstIncomplete->nama_pasien }}) belum melengkapi data pasien &amp; dokumen KTP/KK. Anda tetap dapat memesan untuk kondisi darurat, namun mohon segera melengkapi data pesanan sebelumnya.
                    </p>
                </div>
                <a href="{{ route('masyarakat.order.complete', $firstIncomplete->id) }}"
                   class="shrink-0 inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs uppercase tracking-wider transition-colors">
                    Lengkapi Sekarang
                </a>
            </div>
        @endif

        <!-- Main Grid: Form (Left) & Leaflet Map (Right) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8"
         x-data="orderMapComponent(
             {{ $jemput_lat }}, 
             {{ $jemput_lng }}, 
             {{ json_encode($rumahSakits->keyBy('id')->map(fn($rs) => [
                 'id' => $rs->id, 
                 'nama' => $rs->nama, 
                 'alamat' => $rs->alamat,
                 'telepon' => $rs->telepon,
                 'kapasitas_igd' => $rs->kapasitas_igd,
                 'lat' => (float)$rs->lat, 
                 'lng' => (float)$rs->lng
             ])) }},
             {{ $rumah_sakit_id ? (int)$rumah_sakit_id : 'null' }}
         )"
         x-init="initMap(); $watch('$wire.rumah_sakit_id', (val) => { selectedRsId = val ? parseInt(val) : null; updateHospitalMarker(selectedRsId); })">

        <!-- Left Column: Form Pemesanan -->
        <div class="lg:col-span-6 bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-8 shadow-xs relative overflow-hidden">
            
            <form wire:submit="submitOrder" class="space-y-5 relative z-10">

                <!-- Switcher Pasien Rutin vs Pasien Baru (Tampil jika sudah login & memiliki pasien tersimpan) -->
                @if(auth()->check() && isset($savedPasiens) && $savedPasiens->count() > 0)
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <span class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Jenis Pasien</span>
                            <div class="inline-flex p-0.5 bg-white rounded-lg border border-slate-200">
                                <button type="button" wire:click="setTipePasien('rutin')"
                                        class="px-3.5 py-1.5 rounded-md text-xs font-bold transition-colors cursor-pointer {{ $tipe_pasien === 'rutin' ? 'bg-primary-600 text-white' : 'text-slate-600 hover:text-primary-700' }}">
                                    Pasien Rutin ({{ $savedPasiens->count() }})
                                </button>
                                <button type="button" wire:click="setTipePasien('baru')"
                                        class="px-3.5 py-1.5 rounded-md text-xs font-bold transition-colors cursor-pointer {{ $tipe_pasien === 'baru' ? 'bg-primary-600 text-white' : 'text-slate-600 hover:text-primary-700' }}">
                                    Pasien Baru
                                </button>
                            </div>
                        </div>

                        @if($tipe_pasien === 'rutin')
                            <div>
                                <select wire:model.live="selected_pasien_id"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-primary-600 focus:ring-4 focus:ring-primary-600/10 text-xs sm:text-sm font-bold text-slate-800">
                                    @foreach($savedPasiens as $sp)
                                        <option value="{{ $sp->id }}">
                                            {{ $sp->nama_pasien }} {{ $sp->nik ? '• NIK ' . $sp->nik : '' }} {{ $sp->foto_ktp ? '• KTP Tersimpan' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="text-[11px] text-slate-500 mt-1.5">
                                    Data identitas &amp; dokumen KTP/KK pasien terpilih otomatis digunakan tanpa perlu mengisi ulang formulir.
                                </p>
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Pemohon / Pendamping (Jika yang memesan bukan pasien sendiri) -->
                <div class="p-4 rounded-xl bg-slate-50/70 border border-slate-200/70 space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                        <div class="sm:col-span-5">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                Pemohon / Pendamping
                            </label>
                            <select wire:model.live="hubungan_pendamping"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white focus:border-primary-600 focus:ring-4 focus:ring-primary-600/10 text-xs sm:text-sm font-semibold text-slate-800">
                                <option value="Diri Sendiri">Diri Sendiri</option>
                                <option value="Keluarga / Kerabat">Keluarga / Kerabat</option>
                                <option value="Tetangga / Pengurus Wilayah">Tetangga / Pengurus Wilayah</option>
                                <option value="Saksi Kejadian">Saksi Kejadian (Darurat)</option>
                            </select>
                        </div>
                        <div class="sm:col-span-7">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                Nama &amp; Kontak Pemohon
                            </label>
                            <div class="grid grid-cols-2 gap-2">
                                <input type="text" wire:model="nama_pendamping" placeholder="Nama pemohon"
                                       class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white focus:border-primary-600 text-xs sm:text-sm font-medium">
                                <input type="text" wire:model="no_hp_pendamping" placeholder="No. WA aktif"
                                       class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white focus:border-primary-600 text-xs sm:text-sm font-medium">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Nama & Usia Pasien -->
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                    <div class="sm:col-span-8">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">
                            Nama Pasien <span class="text-red-500">*</span>
                        </label>
                        <input type="text" wire:model="nama_pasien"
                               placeholder="Contoh: Bpk. Hartono / Ibu Halimah"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-primary-600 focus:ring-4 focus:ring-primary-600/10 text-sm font-medium transition-all">
                        @error('nama_pasien') <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-4">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">
                            Usia Pasien <span class="text-red-500">*</span>
                        </label>
                        <input type="text" wire:model="usia_pasien"
                               placeholder="Cth: 45 Tahun"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-primary-600 focus:ring-4 focus:ring-primary-600/10 text-sm font-medium transition-all">
                        @error('usia_pasien') <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <!-- Kondisi Pasien / Situasi Darurat -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        Kondisi Pasien / Situasi Darurat <span class="text-red-500">*</span>
                    </label>
                    <textarea wire:model="kondisi_pasien" rows="3"
                              placeholder="Sebutkan kondisi pasien secara singkat (Contoh: Sesak napas parah, tidak sadarkan diri, atau kecelakaan motor)..."
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-primary-600 focus:ring-4 focus:ring-primary-600/10 text-sm font-medium transition-all"></textarea>
                    @error('kondisi_pasien') <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Alamat / Patokan Penjemputan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        Alamat / Patokan Penjemputan <span class="text-red-500">*</span>
                    </label>
                    <input type="text" wire:model="lokasi_jemput"
                           placeholder="Contoh: Jl. Gatot Subroto No. 45 (Depan Gerbang Merah / Samping Masjid)"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-primary-600 focus:ring-4 focus:ring-primary-600/10 text-sm font-medium transition-all">
                    @error('lokasi_jemput') <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Slot Map untuk Tampilan Mobile: Terletak di antara Alamat dan Titik Koordinat (lg:hidden) -->
                <div id="mobile-map-slot" wire:ignore class="block lg:hidden">
                    <!-- Map Card Container -->
                    <div id="map-card-wrapper" class="w-full">
                        <div class="bg-white rounded-2xl border border-slate-200/90 p-4 sm:p-5 shadow-xs flex flex-col relative overflow-hidden">
                            
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3 relative z-10">
                                <div>
                                    <h2 class="font-bold text-slate-800 text-xs sm:text-sm md:text-base flex items-center gap-1.5 sm:gap-2">
                                        <span class="w-2 h-2 sm:w-2.5 sm:h-2.5 rounded-full bg-primary-600"></span>
                                        <span>Peta Penentuan Titik Penjemputan</span>
                                    </h2>
                                    <p class="text-[11px] sm:text-xs text-slate-500 mt-0.5">Klik peta atau gunakan GPS untuk menentukan koordinat.</p>
                                </div>
                                <div class="flex items-center gap-2 flex-shrink-0">
                                    <button type="button" @click="locateByGps()" :disabled="isLocatingGps"
                                            class="px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-xl text-[11px] sm:text-xs font-bold bg-primary-600 hover:bg-primary-700 disabled:opacity-60 disabled:cursor-wait text-white transition-all flex items-center gap-1.5 shadow-sm shadow-primary-600/20 cursor-pointer">
                                        <svg x-show="!isLocatingGps" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4zm8.94 3A8.994 8.994 0 0013 3.06V1h-2v2.06A8.994 8.994 0 003.06 11H1v2h2.06A8.994 8.994 0 0011 20.94V23h2v-2.06A8.994 8.994 0 0020.94 13H23v-2h-2.06zM12 19c-3.87 0-7-3.13-7-7s3.13-7 7-7 7 3.13 7 7-3.13 7-7 7z"/>
                                        </svg>
                                        <svg x-show="isLocatingGps" x-cloak class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span x-text="isLocatingGps ? 'Mencari GPS...' : 'Lokasi Saya (GPS)'"></span>
                                    </button>
                                </div>
                            </div>

                            <!-- GPS Error Alert -->
                            <div x-show="gpsError" x-transition style="display: none;"
                                 class="mb-3 px-3 py-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium flex items-center justify-between gap-2 relative z-10">
                                <span x-text="gpsError"></span>
                                <button type="button" @click="gpsError = null" class="text-rose-500 hover:text-rose-700 font-bold cursor-pointer">&times;</button>
                            </div>

                            <!-- Leaflet Container: Ukuran Kotak 1:1 di Mobile, Tinggi Optimal di Desktop -->
                            <div class="relative w-full aspect-square lg:aspect-auto lg:h-[450px] rounded-2xl border border-slate-200 shadow-inner overflow-hidden z-10">
                                <div id="booking-map" class="absolute inset-0 w-full h-full"></div>

                                <!-- Estimasi Waktu (ETA Card) -->
                                <div x-show="routeSummary" x-transition style="display: none;"
                                     class="absolute top-3 left-3 right-3 sm:right-auto sm:max-w-xs z-[1000] bg-white/95 backdrop-blur-md p-3 rounded-xl sm:rounded-2xl border border-slate-200/80 shadow-xl flex items-center gap-2.5">
                                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-lg sm:rounded-xl bg-primary-600 text-white flex items-center justify-center shrink-0 shadow-md shadow-primary-600/30">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-1.5 mb-0.5">
                                            <span class="text-xs sm:text-sm font-extrabold text-slate-800" x-text="routeEta"></span>
                                            <span class="text-[9px] sm:text-[10px] font-bold text-primary-700 bg-primary-50 px-2 py-0.5 rounded-full border border-primary-100" x-text="routeDistance"></span>
                                        </div>
                                        <p class="text-[10px] sm:text-[11px] text-slate-500 font-medium truncate" x-text="'Rute: ' + routeSummary"></p>
                                    </div>
                                </div>
                            </div>

                            <!-- Info Box Koordinat Terpilih (Khusus Desktop) -->
                            <div class="hidden lg:flex mt-4 pt-3.5 border-t border-slate-100 items-center justify-between text-xs text-slate-600">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span class="font-semibold text-slate-700">Koordinat Aktif:</span>
                                </div>
                                <div class="font-mono font-bold text-slate-800 bg-slate-100 px-2.5 py-1 rounded-lg">
                                    <span x-text="lat.toFixed(6)"></span>, <span x-text="lng.toFixed(6)"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Koordinat GPS -->
                <div class="grid grid-cols-2 gap-3 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs">
                    <div>
                        <span class="text-slate-400 block font-semibold text-[10px] tracking-wider uppercase">LATITUDE</span>
                        <span class="font-bold text-slate-800 text-sm" x-text="lat.toFixed(6)"></span>
                    </div>
                    <div>
                        <span class="text-slate-400 block font-semibold text-[10px] tracking-wider uppercase">LONGITUDE</span>
                        <span class="font-bold text-slate-800 text-sm" x-text="lng.toFixed(6)"></span>
                    </div>
                </div>

                <!-- Pilih Rumah Sakit Rujukan & Rekomendasi Terdekat -->
                <div class="space-y-1.5" @click.outside="dropdownOpen = false">
                    <!-- Hidden field to sync with Livewire form submission -->
                    <input type="hidden" wire:model="rumah_sakit_id" :value="selectedRsId">

                    <!-- Header Label & Quick Action -->
                    <div class="flex items-center justify-between text-xs">
                        <label class="font-bold text-slate-700">
                            Pilih Rumah Sakit Rujukan <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        
                        <!-- Quick 'Pilih Terdekat' shortcut -->
                        <template x-if="nearestHospital && selectedRsId !== nearestHospital.id">
                            <button type="button" 
                                    @click="chooseNearest()"
                                    class="text-primary-600 hover:text-primary-700 font-medium flex items-center gap-1 hover:underline cursor-pointer transition-colors">
                                <span>Terdekat:</span>
                                <span class="font-semibold" x-text="nearestHospital.nama.length > 22 ? nearestHospital.nama.substring(0, 20) + '...' : nearestHospital.nama"></span>
                                <span class="text-slate-400 font-mono text-[11px]" x-text="'(' + nearestHospital.distanceText + ')'"></span>
                            </button>
                        </template>
                        <template x-if="nearestHospital && selectedRsId === nearestHospital.id">
                            <span class="text-emerald-600 font-medium flex items-center gap-1 text-[11px]">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                Terdekat terpilih
                            </span>
                        </template>
                    </div>

                    <!-- Unified Combobox Trigger & Input -->
                    <div class="relative">
                        
                        <!-- STATE 1: Display Selected RS (when not actively searching) -->
                        <div x-show="selectedHospital && !dropdownOpen"
                             @click="dropdownOpen = true; hospitalSearch = ''; $nextTick(() => $refs.hospitalSearchInput?.focus())"
                             class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 hover:bg-white hover:border-slate-300 flex items-center justify-between gap-3 cursor-pointer transition-all shadow-2xs">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <svg class="w-4 h-4 text-primary-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                <span class="text-sm font-semibold text-slate-800 truncate" x-text="selectedHospital ? selectedHospital.nama : ''"></span>
                                <span class="text-xs font-mono text-slate-400 shrink-0" x-text="selectedHospital ? formatDistance(calculateDistance(lat, lng, selectedHospital.lat, selectedHospital.lng)) : ''"></span>
                            </div>

                            <div class="flex items-center gap-1 shrink-0">
                                <button type="button"
                                        @click.stop="clearHospital()"
                                        title="Batal pilih RS"
                                        class="p-1 rounded-md text-slate-400 hover:text-red-500 hover:bg-slate-200/60 transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>

                        <!-- STATE 2: Search Input Field (when searching or no RS selected) -->
                        <div x-show="!selectedHospital || dropdownOpen" class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            
                            <input type="text"
                                   x-ref="hospitalSearchInput"
                                   x-model="hospitalSearch"
                                   @focus="dropdownOpen = true"
                                   @click="dropdownOpen = true"
                                   placeholder="Cari nama rumah sakit, puskesmas, atau biarkan kosong..."
                                   class="w-full pl-10 pr-12 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-primary-600 focus:ring-4 focus:ring-primary-600/10 text-sm font-medium transition-all shadow-2xs">

                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center gap-1">
                                <button type="button" x-show="hospitalSearch" @click="hospitalSearch = ''" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                                <button type="button" @click="dropdownOpen = !dropdownOpen" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">
                                    <svg class="w-4 h-4 transition-transform duration-150" :class="{ 'rotate-180': dropdownOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Clean Minimalist Dropdown Menu Popover -->
                        <div x-show="dropdownOpen"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="opacity-0 translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 translate-y-1"
                             style="display: none;"
                             class="absolute left-0 right-0 mt-1 z-50 bg-white rounded-xl border border-slate-200 shadow-xl overflow-hidden max-h-64 flex flex-col">
                            
                            <div class="overflow-y-auto divide-y divide-slate-100 flex-1">
                                
                                <!-- Option: Biarkan Operator Menentukan -->
                                <button type="button"
                                        @click="clearHospital()"
                                        class="w-full px-4 py-2.5 text-left hover:bg-slate-50 transition-colors flex items-center justify-between text-xs cursor-pointer border-b border-slate-100"
                                        :class="!selectedRsId ? 'bg-slate-50 font-semibold text-primary-700' : 'text-slate-700'">
                                    <div class="min-w-0">
                                        <div class="font-medium text-slate-800">Biarkan Operator Menentukan (Otomatis)</div>
                                        <p class="text-[11px] text-slate-400 font-normal mt-0.5">Dipilihkan RS darurat terdekat yang IGD-nya paling siap</p>
                                    </div>
                                    <template x-if="!selectedRsId">
                                        <svg class="w-4 h-4 text-primary-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </template>
                                </button>

                                <!-- Daftar Faskes Terdekat -->
                                <template x-for="rs in filteredHospitals" :key="rs.id">
                                    <button type="button"
                                            @click="selectHospital(rs.id)"
                                            :class="selectedRsId === rs.id ? 'bg-primary-50/60' : 'hover:bg-slate-50'"
                                            class="w-full px-4 py-2.5 text-left transition-colors flex items-center justify-between gap-3 group cursor-pointer">
                                        <div class="min-w-0 flex-1">
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs font-semibold text-slate-900 group-hover:text-primary-700 truncate" x-text="rs.nama"></span>
                                                <template x-if="nearestHospital && rs.id === nearestHospital.id">
                                                    <span class="text-[10px] font-medium px-1.5 py-0.2 rounded bg-slate-100 text-slate-600 shrink-0">
                                                        Terdekat
                                                    </span>
                                                </template>
                                            </div>
                                            <p class="text-[11px] text-slate-500 truncate mt-0.5">
                                                <span x-text="rs.alamat"></span>
                                                <span class="text-slate-300 mx-1">•</span>
                                                <span class="text-slate-600 font-medium" x-text="rs.kapasitas_igd"></span>
                                            </p>
                                        </div>

                                        <div class="flex items-center gap-2 shrink-0">
                                            <span class="text-xs font-mono font-medium text-slate-500" x-text="rs.distanceText"></span>
                                            <template x-if="selectedRsId === rs.id">
                                                <svg class="w-4 h-4 text-primary-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                            </template>
                                        </div>
                                    </button>
                                </template>

                                <!-- Empty State jika tidak ditemukan -->
                                <template x-if="filteredHospitals.length === 0">
                                    <div class="p-4 text-center text-slate-400 text-xs">
                                        <p>Tidak ada rumah sakit yang cocok dengan "<span x-text="hospitalSearch" class="font-medium text-slate-600"></span>"</p>
                                        <button type="button" @click="hospitalSearch = ''" class="mt-1 text-primary-600 hover:underline cursor-pointer">
                                            Tampilkan semua
                                        </button>
                                    </div>
                                </template>

                            </div>
                        </div>
                    </div>
                </div>

                <!-- Catatan Tambahan untuk Supir -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">
                        Catatan Tambahan untuk Supir
                    </label>
                    <input type="text" wire:model="catatan_tambahan"
                           placeholder="Contoh: Bawa kursi roda / gerbang rumah samping masjid"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 focus:bg-white focus:border-primary-600 focus:ring-4 focus:ring-primary-600/10 text-sm font-medium transition-all">
                </div>

                <!-- Camera Verification -->
                <div x-data="cameraVerificationComponent()" class="p-5 rounded-2xl border border-slate-200/90 bg-slate-50/80">
                    <div class="flex items-center gap-3.5 mb-3.5">
                        <div class="w-11 h-11 rounded-xl bg-primary-50 border border-primary-200/70 flex items-center justify-center text-primary-700 shrink-0 shadow-2xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-sm">Foto Kondisi Pasien / Lokasi (Wajib) <span class="text-red-500">*</span></h3>
                            <p class="text-[11px] text-slate-500 mt-0.5 leading-snug">
                                Ambil foto langsung di lokasi kejadian. Koordinat GPS dan timestamp akan otomatis tercatat sebagai bukti validasi pesanan.
                            </p>
                        </div>
                    </div>

                    @error('photo_base64') 
                        <div class="mb-3 p-3 rounded-lg bg-red-50 text-red-600 text-xs font-semibold border border-red-200 flex items-start gap-2">
                            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror

                    <!-- Error Alert -->
                    <div x-show="errorMsg" style="display: none;" class="mb-3 p-3 rounded-lg bg-red-50 text-red-600 text-xs font-semibold border border-red-200">
                        <span x-text="errorMsg"></span>
                    </div>

                    <!-- Camera & Preview Area -->
                    <div class="relative w-full aspect-video bg-black rounded-xl overflow-hidden shadow-inner flex items-center justify-center">
                        
                        <!-- Placeholder -->
                        <div x-show="!stream && !photoTaken && !isLoading" class="text-center p-4">
                            <svg class="w-12 h-12 text-slate-600 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <p class="text-slate-400 text-xs font-medium">Kamera belum diaktifkan</p>
                        </div>

                        <!-- Loading -->
                        <div x-show="isLoading" style="display: none;" class="text-center p-4 absolute inset-0 bg-black/80 flex flex-col items-center justify-center z-20">
                            <svg class="w-8 h-8 text-white animate-spin mx-auto mb-2" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <p class="text-white text-xs font-bold" x-text="loadingText"></p>
                        </div>

                        <!-- Video Stream -->
                        <video x-ref="videoElement" x-show="stream && !photoTaken" class="w-full h-full object-cover" autoplay playsinline></video>

                        <!-- Photo Result Preview -->
                        <img x-show="photoTaken" :src="photoDataUrl" class="w-full h-full object-contain bg-slate-900" style="display: none;">
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-4 flex gap-2">
                        <button type="button" x-show="!stream && !photoTaken && !isLoading" @click="initCamera()"
                                class="flex-1 py-3 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-sm font-bold flex items-center justify-center gap-2 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path></svg>
                            Buka Kamera
                        </button>

                        <button type="button" x-show="stream && !photoTaken" @click="takePhoto()" style="display: none;"
                                class="flex-1 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-bold flex items-center justify-center gap-2 transition-colors shadow-lg shadow-emerald-600/30">
                            <span class="w-3 h-3 rounded-full bg-white animate-pulse"></span>
                            Ambil Foto & Simpan Lokasi
                        </button>

                        <button type="button" x-show="photoTaken" @click="retakePhoto()" style="display: none;"
                                class="flex-1 py-3 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-sm font-bold flex items-center justify-center gap-2 transition-colors shadow-lg shadow-amber-500/30">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            Ambil Ulang Foto
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="pt-4">
                    <button type="submit"
                            wire:loading.attr="disabled"
                            class="w-full py-3.5 sm:py-4 rounded-xl bg-[#DC2626] hover:bg-[#B91C1C] active:bg-[#991B1B] active:scale-[0.99] text-white font-extrabold text-sm sm:text-base tracking-wider uppercase shadow-md shadow-red-600/20 hover:shadow-lg hover:shadow-red-600/30 transition-all cursor-pointer flex items-center justify-center">
                        <span wire:loading.remove>Kirim Pesanan Darurat Sekarang</span>
                        <span wire:loading class="flex items-center gap-2">
                            <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span>Memproses Pesanan...</span>
                        </span>
                    </button>
                    <p class="text-center text-xs text-slate-400 mt-2.5 font-medium">
                        Pesanan langsung masuk ke Pusat Kendali Ambulans Siaga &bull; Tanpa Tarif 100%
                    </p>
                </div>

            </form>
        </div>

        <!-- Right Column: Desktop Map Slot (Sticky on Desktop, hidden on Mobile) -->
        <div id="desktop-map-slot" wire:ignore class="hidden lg:block lg:col-span-6 lg:sticky lg:top-24 self-start"></div>

    </div>
    </main>
    <x-landing-footer />

    <!-- Alpine Script for Leaflet Integration -->
    <script>
        function orderMapComponent(defaultLat, defaultLng, hospitals = {}, initialRsId = null) {
            return {
                map: null,
                marker: null,
                hospitalMarker: null,
                polyline: null,
                lat: defaultLat,
                lng: defaultLng,
                hospitals: hospitals || {},
                selectedRsId: initialRsId ? parseInt(initialRsId) : null,
                hospitalSearch: '',
                dropdownOpen: false,
                routeDistance: '',
                routeEta: '',
                routeSummary: '',
                isLocatingGps: false,
                gpsError: null,

                calculateDistance(lat1, lon1, lat2, lon2) {
                    if (lat1 === undefined || lon1 === undefined || lat2 === undefined || lon2 === undefined || isNaN(lat1) || isNaN(lon1) || isNaN(lat2) || isNaN(lon2)) return 999999;
                    const R = 6371; // Earth radius in km
                    const dLat = (lat2 - lat1) * Math.PI / 180;
                    const dLon = (lon2 - lon1) * Math.PI / 180;
                    const a =
                        Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                        Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                        Math.sin(dLon / 2) * Math.sin(dLon / 2);
                    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                    return R * c;
                },

                formatDistance(distKm) {
                    if (distKm === undefined || distKm === null || isNaN(distKm) || distKm >= 99999) return '-';
                    if (distKm < 1) {
                        return Math.round(distKm * 1000) + ' m';
                    }
                    return distKm.toFixed(1) + ' km';
                },

                get sortedHospitals() {
                    const list = Object.values(this.hospitals || {}).map(rs => {
                        const dist = this.calculateDistance(this.lat, this.lng, parseFloat(rs.lat), parseFloat(rs.lng));
                        return {
                            ...rs,
                            distanceKm: dist,
                            distanceText: this.formatDistance(dist)
                        };
                    });
                    list.sort((a, b) => a.distanceKm - b.distanceKm);
                    return list;
                },

                get nearestHospital() {
                    const sorted = this.sortedHospitals;
                    return sorted.length > 0 ? sorted[0] : null;
                },

                get filteredHospitals() {
                    const sorted = this.sortedHospitals;
                    if (!this.hospitalSearch || !this.hospitalSearch.trim()) {
                        return sorted;
                    }
                    const q = this.hospitalSearch.toLowerCase().trim();
                    return sorted.filter(rs =>
                        (rs.nama && rs.nama.toLowerCase().includes(q)) ||
                        (rs.alamat && rs.alamat.toLowerCase().includes(q)) ||
                        (rs.kapasitas_igd && rs.kapasitas_igd.toLowerCase().includes(q))
                    );
                },

                get selectedHospital() {
                    if (!this.selectedRsId) return null;
                    return this.hospitals[this.selectedRsId] || null;
                },

                selectHospital(rsId) {
                    const id = rsId ? parseInt(rsId) : null;
                    this.selectedRsId = id;
                    this.dropdownOpen = false;
                    this.hospitalSearch = '';

                    // Sync with Livewire
                    if (typeof this.$wire !== 'undefined') {
                        this.$wire.set('rumah_sakit_id', id);
                    } else {
                        @this.set('rumah_sakit_id', id);
                    }

                    // Update marker on map and draw OSRM route
                    this.updateHospitalMarker(id);
                },

                chooseNearest() {
                    if (this.nearestHospital) {
                        this.selectHospital(this.nearestHospital.id);
                    }
                },

                clearHospital() {
                    this.selectHospital(null);
                },

                mountMapResponsive() {
                    const mapCard = document.getElementById('map-card-wrapper');
                    const mobileSlot = document.getElementById('mobile-map-slot');
                    const desktopSlot = document.getElementById('desktop-map-slot');

                    if (!mapCard || !mobileSlot || !desktopSlot) return;

                    if (window.innerWidth < 1024) {
                        if (!mobileSlot.contains(mapCard)) {
                            mobileSlot.appendChild(mapCard);
                        }
                    } else {
                        if (!desktopSlot.contains(mapCard)) {
                            desktopSlot.appendChild(mapCard);
                        }
                    }
                },

                initMap() {
                    this.mountMapResponsive();

                    this.$nextTick(() => {
                        const mapEl = document.getElementById('booking-map');
                        if (!mapEl) return;

                        if (!this.map) {
                            // Initialize Leaflet
                            this.map = L.map('booking-map', {
                                zoomControl: true
                            }).setView([this.lat, this.lng], 14);

                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                                maxZoom: 19
                            }).addTo(this.map);

                            const jemputIcon = (typeof window.getPatientPin3DIcon === 'function')
                                ? window.getPatientPin3DIcon({ size: 28, draggable: true })
                                : L.divIcon({
                                    className: 'custom-jemput-icon',
                                    html: `<div style="background: linear-gradient(135deg, #EF4444, #DC2626); width: 34px; height: 34px; border-radius: 50%; border: 3px solid white; box-shadow: 0 4px 12px rgba(239,68,68,0.5); display: flex; align-items: center; justify-content: center; cursor: move;"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-8-4.5-8-11.8A8 8 0 0112 2a8 8 0 018 7.2c0 7.3-8 11.8-8 11.8z"/><circle cx="12" cy="10" r="3" fill="white"/></svg></div>`,
                                    iconSize: [34, 34],
                                    iconAnchor: [17, 34]
                                });

                            // Create Draggable Marker
                            this.marker = L.marker([this.lat, this.lng], {
                                draggable: true,
                                icon: jemputIcon,
                                zIndexOffset: 1000
                            }).addTo(this.map)
                            .bindPopup('<b>Titik Penjemputan Pasien</b><br>Geser atau klik peta untuk ubah lokasi')
                            .openPopup();

                            // Map Click Listener
                            this.map.on('click', (e) => {
                                this.setMarkerPosition(e.latlng.lat, e.latlng.lng);
                            });

                            // Marker Drag End Listener
                            this.marker.on('dragend', (e) => {
                                const pos = e.target.getLatLng();
                                this.setMarkerPosition(pos.lat, pos.lng);
                            });

                            if (this.selectedRsId) {
                                this.updateHospitalMarker(this.selectedRsId);
                            }

                            setTimeout(() => {
                                if (this.map) {
                                    this.map.invalidateSize();
                                }
                            }, 300);

                            let resizeTimer;
                            window.addEventListener('resize', () => {
                                clearTimeout(resizeTimer);
                                resizeTimer = setTimeout(() => {
                                    this.mountMapResponsive();
                                    if (this.map) {
                                        this.map.invalidateSize();
                                    }
                                }, 150);
                            });
                        } else {
                            this.map.invalidateSize();
                        }
                    });
                },

                async setMarkerPosition(newLat, newLng) {
                    this.lat = newLat;
                    this.lng = newLng;
                    if (this.marker) {
                        this.marker.setLatLng([newLat, newLng]);
                    }
                    if (this.map) {
                        this.map.panTo([newLat, newLng]);
                    }

                    this.calculateRoute();

                    @this.call('updateCoordinates', newLat, newLng);

                    // Auto-fill alamat dari koordinat (Reverse Geocoding)
                    try {
                        const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${newLat}&lon=${newLng}&zoom=18&addressdetails=1`);
                        if (response.ok) {
                            const data = await response.json();
                            if (data && data.display_name) {
                                @this.set('lokasi_jemput', data.display_name);
                            }
                        }
                    } catch (e) {
                        console.warn('Gagal mendapatkan alamat:', e);
                    }
                },

                updateHospitalMarker(rsId) {
                    this.selectedRsId = rsId;

                    if (this.hospitalMarker) {
                        this.map.removeLayer(this.hospitalMarker);
                        this.hospitalMarker = null;
                    }

                    if (!rsId || !this.hospitals[rsId]) {
                        if (this.polyline) {
                            this.map.removeLayer(this.polyline);
                            this.polyline = null;
                        }
                        this.routeSummary = null;
                        this.routeDistance = '';
                        this.routeEta = '';
                        return;
                    }

                    const rs = this.hospitals[rsId];
                    const rsLat = parseFloat(rs.lat);
                    const rsLng = parseFloat(rs.lng);
                    const rsNama = rs.nama;

                    if (rsLat && rsLng) {
                        const rsIcon = (typeof window.getHospital3DIcon === 'function')
                            ? window.getHospital3DIcon({ size: 48 })
                            : L.divIcon({
                                className: 'custom-rs-icon',
                                html: `<div style="background: linear-gradient(135deg, #077A97, #077A97); width: 36px; height: 36px; border-radius: 50%; border: 3px solid white; box-shadow: 0 4px 10px rgba(9,94,112,0.4); display: flex; align-items: center; justify-content: center;"><svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M10 4a1 1 0 011-1h2a1 1 0 011 1v5h5a1 1 0 011 1v2a1 1 0 01-1 1h-5v5a1 1 0 01-1 1h-2a1 1 0 01-1-1v-5H5a1 1 0 01-1-1v-2a1 1 0 011-1h5V4z"/></svg></div>`,
                                iconSize: [36, 36],
                                iconAnchor: [18, 18]
                            });

                        this.hospitalMarker = L.marker([rsLat, rsLng], {
                            title: rsNama,
                            icon: rsIcon
                        }).addTo(this.map)
                        .bindPopup(`<b>Rumah Sakit Rujukan:</b><br>${rsNama}`)
                        .openPopup();

                        const bounds = L.latLngBounds([ [this.lat, this.lng], [rsLat, rsLng] ]);
                        this.map.fitBounds(bounds, { padding: [60, 60], maxZoom: 15 });

                        this.calculateRoute();
                    }
                },

                async calculateRoute() {
                    if (!this.selectedRsId || !this.hospitals[this.selectedRsId]) {
                        if (this.polyline) {
                            this.map.removeLayer(this.polyline);
                            this.polyline = null;
                        }
                        this.routeSummary = null;
                        return;
                    }

                    const rs = this.hospitals[this.selectedRsId];
                    const rsLat = parseFloat(rs.lat);
                    const rsLng = parseFloat(rs.lng);

                    // Pastikan marker RS selalu ada di peta saat ada RS yang aktif
                    if (!this.hospitalMarker && rsLat && rsLng) {
                        const rsIcon = (typeof window.getHospital3DIcon === 'function')
                            ? window.getHospital3DIcon({ size: 48 })
                            : L.divIcon({
                                className: 'custom-rs-icon',
                                html: `<div style="background: linear-gradient(135deg, #077A97, #077A97); width: 36px; height: 36px; border-radius: 50%; border: 3px solid white; box-shadow: 0 4px 10px rgba(9,94,112,0.4); display: flex; align-items: center; justify-content: center;"><svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M10 4a1 1 0 011-1h2a1 1 0 011 1v5h5a1 1 0 011 1v2a1 1 0 01-1 1h-5v5a1 1 0 01-1 1h-2a1 1 0 01-1-1v-5H5a1 1 0 01-1-1v-2a1 1 0 011-1h5V4z"/></svg></div>`,
                                iconSize: [36, 36],
                                iconAnchor: [18, 18]
                            });

                        this.hospitalMarker = L.marker([rsLat, rsLng], {
                            title: rs.nama,
                            icon: rsIcon
                        }).addTo(this.map)
                        .bindPopup(`<b>Rumah Sakit Rujukan:</b><br>${rs.nama}`);
                    }

                    if (rsLat && rsLng) {
                        const jemputLatLng = L.latLng(this.lat, this.lng);
                        const rsLatLng = L.latLng(rsLat, rsLng);
                        await this.fetchOsrmRoute(jemputLatLng, rsLatLng);
                    }
                },

                async fetchOsrmRoute(startLatLng, endLatLng) {
                    try {
                        const url = `https://router.project-osrm.org/route/v1/driving/${startLatLng.lng},${startLatLng.lat};${endLatLng.lng},${endLatLng.lat}?overview=full&geometries=geojson&steps=true`;
                        const response = await fetch(url);
                        const data = await response.json();

                        if (data.code === 'Ok' && data.routes && data.routes.length > 0) {
                            const route = data.routes[0];
                            const coords = route.geometry.coordinates.map(c => [c[1], c[0]]);

                            if (this.polyline) {
                                this.map.removeLayer(this.polyline);
                            }

                            this.polyline = L.polyline(coords, {
                                color: '#10B981',
                                weight: 5,
                                opacity: 0.85,
                                lineCap: 'round',
                                lineJoin: 'round',
                                dashArray: '10, 10'
                            }).addTo(this.map);

                            const distKm = (route.distance / 1000).toFixed(1) + ' km';
                            const etaMin = Math.max(1, Math.ceil(route.duration / 60)) + ' Menit';
                            const summary = (route.legs && route.legs[0] && route.legs[0].summary) ? route.legs[0].summary : 'Jalan Utama';

                            this.routeDistance = distKm;
                            this.routeEta = etaMin;
                            this.routeSummary = summary;
                            return;
                        }
                    } catch (e) {
                        console.warn('OSRM routing failed, using fallback line:', e);
                    }

                    if (this.polyline) {
                        this.map.removeLayer(this.polyline);
                    }
                    this.polyline = L.polyline([startLatLng, endLatLng], {
                        color: '#10B981',
                        weight: 5,
                        opacity: 0.85,
                        dashArray: '8, 8'
                    }).addTo(this.map);
                },

                locateByGps() {
                    if (!navigator.geolocation) {
                        this.gpsError = 'Browser Anda tidak mendukung fitur GPS / Geolocation.';
                        return;
                    }

                    this.isLocatingGps = true;
                    this.gpsError = null;

                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            const gpsLat = position.coords.latitude;
                            const gpsLng = position.coords.longitude;

                            this.isLocatingGps = false;
                            this.setMarkerPosition(gpsLat, gpsLng);

                            if (this.map) {
                                this.map.setView([gpsLat, gpsLng], 16, { animate: true });
                            }
                            if (this.marker) {
                                this.marker.openPopup();
                            }
                        },
                        (error) => {
                            this.isLocatingGps = false;
                            switch (error.code) {
                                case error.PERMISSION_DENIED:
                                    this.gpsError = 'Izin akses lokasi ditolak. Aktifkan izin lokasi di browser Anda.';
                                    break;
                                case error.POSITION_UNAVAILABLE:
                                    this.gpsError = 'Informasi lokasi tidak tersedia saat ini.';
                                    break;
                                case error.TIMEOUT:
                                    this.gpsError = 'Waktu pencarian lokasi habis. Silakan coba lagi.';
                                    break;
                                default:
                                    this.gpsError = 'Gagal mendapatkan lokasi GPS.';
                            }
                        },
                        {
                            enableHighAccuracy: true,
                            timeout: 10000,
                            maximumAge: 0
                        }
                    );
                },

                resetToDefault() {
                    this.gpsError = null;
                    this.setMarkerPosition(-7.7188, 109.0159);
                }
            }
        }

        function cameraVerificationComponent() {
            return {
                stream: null,
                photoTaken: false,
                photoDataUrl: null,
                isLoading: false,
                loadingText: '',
                locationData: null,
                errorMsg: null,

                async initCamera() {
                    this.isLoading = true;
                    this.loadingText = 'Mengakses GPS...';
                    this.errorMsg = null;
                    
                    let finalLat, finalLng, finalAccuracy;
                    let isFallback = false;

                    try {
                        const position = await new Promise((resolve, reject) => {
                            navigator.geolocation.getCurrentPosition(resolve, reject, { 
                                enableHighAccuracy: true,
                                timeout: 8000,
                                maximumAge: 0
                            });
                        });
                        
                        finalLat = position.coords.latitude;
                        finalLng = position.coords.longitude;
                        finalAccuracy = position.coords.accuracy;

                        // Perkiraan batas Pulau Jawa (Lat: -9.0 sd -5.0, Lng: 105.0 sd 115.0)
                        const isInsideJava = (finalLat >= -9.0 && finalLat <= -5.0) && (finalLng >= 105.0 && finalLng <= 115.0);
                        const isAccuracyPoor = finalAccuracy > 1000; // Lebih dari 1 KM

                        if (!isInsideJava || isAccuracyPoor) {
                            console.warn("GPS terdeteksi di luar pulau Jawa atau akurasi buruk. Fallback ke Peta.");
                            isFallback = true;
                        }
                    } catch (err) {
                        console.warn('Gagal akses GPS, fallback ke titik peta', err);
                        isFallback = true;
                    }

                    if (isFallback) {
                        // Menggunakan data this.lat & this.lng dari parent komponen Alpine (orderMapComponent)
                        finalLat = this.lat;
                        finalLng = this.lng;
                        finalAccuracy = 0; // 0 menandakan dari peta (manual)
                    }
                    
                    try {
                        this.loadingText = 'Mencari detail alamat...';
                        let addressDetails = {
                            display_name: 'Lokasi ditentukan dari Peta',
                            address: {}
                        };

                        try {
                            const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${finalLat}&lon=${finalLng}&zoom=18&addressdetails=1`);
                            if (response.ok) {
                                addressDetails = await response.json();
                            }
                        } catch (e) {
                            console.error('Nominatim error', e);
                        }
                        
                        this.locationData = {
                            lat: finalLat,
                            lon: finalLng,
                            accuracy: finalAccuracy,
                            address: addressDetails.display_name,
                            district: addressDetails.address?.village || addressDetails.address?.suburb || addressDetails.address?.city_district || '-',
                            city: addressDetails.address?.city || addressDetails.address?.county || addressDetails.address?.town || '-',
                            province: addressDetails.address?.state || '-',
                            country: addressDetails.address?.country || '-',
                            timestamp: new Date().toISOString()
                        };

                        this.loadingText = 'Membuka kamera...';
                        this.stream = await navigator.mediaDevices.getUserMedia({
                            video: { facingMode: 'environment' },
                            audio: false
                        });
                        
                        this.$refs.videoElement.srcObject = this.stream;
                        
                    } catch (err) {
                        console.error(err);
                        this.errorMsg = 'Gagal membuka kamera. Pastikan browser memberi izin kamera dan diakses melalui koneksi aman (HTTPS/Localhost).';
                    } finally {
                        this.isLoading = false;
                    }
                },
                
                takePhoto() {
                    if (!this.locationData) return;
                    
                    const video = this.$refs.videoElement;
                    const canvas = document.createElement('canvas');
                    // Use a reasonable internal resolution
                    const targetWidth = 1280;
                    const scale = targetWidth / video.videoWidth;
                    canvas.width = targetWidth;
                    canvas.height = video.videoHeight * scale;
                    
                    const ctx = canvas.getContext('2d');
                    
                    // Draw video
                    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                    
                    // Draw overlay background
                    const overlayHeight = 220;
                    ctx.fillStyle = 'rgba(0, 0, 0, 0.65)';
                    ctx.fillRect(0, canvas.height - overlayHeight, canvas.width, overlayHeight);
                    
                    // Draw Location Icon / Map Placeholder
                    ctx.fillStyle = 'rgba(255, 255, 255, 0.2)';
                    ctx.fillRect(20, canvas.height - overlayHeight + 20, 180, 180);
                    ctx.fillStyle = 'white';
                    ctx.font = '60px Arial';
                    ctx.textAlign = 'center';
                    ctx.fillText('📍', 110, canvas.height - overlayHeight + 130);
                    ctx.textAlign = 'left';
                    
                    // Draw Text
                    ctx.fillStyle = 'white';
                    ctx.font = 'bold 28px Arial';
                    const locTitle = `${this.locationData.district}, ${this.locationData.province}, ${this.locationData.country}`;
                    ctx.fillText(locTitle.substring(0, 50), 220, canvas.height - overlayHeight + 50);
                    
                    ctx.font = '22px Arial';
                    let addr = this.locationData.address;
                    if(addr.length > 80) addr = addr.substring(0, 80) + '...';
                    ctx.fillText(addr, 220, canvas.height - overlayHeight + 90);
                    
                    ctx.font = '20px Arial';
                    ctx.fillStyle = '#cbd5e1';
                    ctx.fillText(`Lat ${this.locationData.lat.toFixed(6)}° Long ${this.locationData.lon.toFixed(6)}°`, 220, canvas.height - overlayHeight + 130);
                    
                    const dateStr = new Date(this.locationData.timestamp).toLocaleString('id-ID', {
                        weekday: 'long', year: 'numeric', month: 'long', day: 'numeric',
                        hour: '2-digit', minute: '2-digit', second: '2-digit'
                    }) + ' GMT+07:00';
                    ctx.fillText(dateStr, 220, canvas.height - overlayHeight + 170);
                    
                    // Compress and convert to base64
                    this.photoDataUrl = canvas.toDataURL('image/jpeg', 0.6);
                    this.photoTaken = true;
                    
                    // Send to Livewire via $wire
                    @this.set('photo_base64', this.photoDataUrl);
                    @this.set('photo_latitude', this.locationData.lat);
                    @this.set('photo_longitude', this.locationData.lon);
                    @this.set('photo_address', this.locationData.address);
                    @this.set('photo_district', this.locationData.district);
                    @this.set('photo_city', this.locationData.city);
                    @this.set('photo_province', this.locationData.province);
                    @this.set('photo_country', this.locationData.country);
                    @this.set('photo_taken_at', this.locationData.timestamp.replace('T', ' ').substring(0, 19));
                    @this.set('photo_accuracy', this.locationData.accuracy);
                    
                    this.stopCamera();
                },
                
                retakePhoto() {
                    this.photoTaken = false;
                    this.photoDataUrl = null;
                    @this.set('photo_base64', null);
                    this.initCamera();
                },
                
                stopCamera() {
                    if (this.stream) {
                        this.stream.getTracks().forEach(track => track.stop());
                        this.stream = null;
                    }
                }
            }
        }
    </script>

    <!-- Script Auto-Scroll ke Error Validasi -->
    <script>
        document.addEventListener('livewire:initialized', () => {
            Livewire.hook('commit', ({ succeed }) => {
                succeed(() => {
                    setTimeout(() => {
                        // Cari elemen error pertama setelah DOM update
                        // Pesan error di form menggunakan class text-red-600
                        const firstError = document.querySelector('p.text-red-600');
                        if (firstError) {
                            // Dapatkan input element terdekat di atasnya untuk scroll lebih baik
                            const container = firstError.closest('div');
                            if (container) {
                                container.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            } else {
                                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                        }
                    }, 100);
                });
            });
        });
    </script>
</div>
