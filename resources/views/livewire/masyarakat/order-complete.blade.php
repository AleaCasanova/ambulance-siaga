<div>
    <!-- Top Teal Background Banner (Identik dengan Tracking) -->
    <div class="absolute top-0 left-0 w-full h-80 bg-gradient-to-br from-primary-600 to-primary-700 -z-10">
        <!-- Decorative Pattern -->
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 32px 32px;"></div>
    </div>

    <main class="pt-24 sm:pt-32 pb-20 sm:pb-24 px-4 sm:px-6 lg:px-12 max-w-7xl mx-auto min-h-screen">
        <div class="relative z-10">

            <!-- Top Bar (Proporsi Identik dengan Tracking) -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="w-14 h-14 sm:w-16 sm:h-16 md:w-20 md:h-20 rounded-2xl bg-white p-1.5 sm:p-2 flex items-center justify-center shadow-lg border-2 border-primary-100/80 flex-shrink-0 overflow-hidden">
                        <img src="{{ asset('images/logo_ambulansiaga.png') }}" alt="Logo Ambulans Siaga" class="w-full h-full object-contain">
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2 mb-1">
                            <span class="text-[10px] sm:text-xs font-bold text-cyan-100 uppercase tracking-[0.16em]">Formulir Medis</span>
                            <span class="text-white/40">/</span>
                            <span class="text-[11px] sm:text-xs font-extrabold uppercase tracking-wider
                                @if($order->status === 'selesai') text-emerald-300
                                @else text-amber-300 @endif">
                                {{ $order->status_label }}
                            </span>
                        </div>
                        <h1 class="text-lg sm:text-2xl md:text-3xl font-black text-white tracking-tight drop-shadow-md truncate sm:overflow-visible">
                            Order #{{ $order->kode_order }}
                        </h1>
                        <p class="text-primary-100 text-xs sm:text-sm mt-0.5 leading-snug">
                            Lengkapi Formulir Kebutuhan Ambulans &bull; Pasien: <strong class="text-white">{{ $order->nama_pasien }}</strong>
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 sm:gap-3 shrink-0">
                    <a href="{{ route('masyarakat.tracking', $order->id) }}"
                       class="inline-flex items-center gap-1.5 sm:gap-2 px-4 py-2.5 rounded-lg bg-white/15 hover:bg-white/25 border border-white/25 text-white font-bold text-xs transition-colors">
                        <span>Lewati ke Tracking &rarr;</span>
                    </a>

                    <a href="{{ route('masyarakat.orders.index') }}"
                       class="inline-flex items-center gap-1.5 sm:gap-2 px-4 py-2.5 rounded-lg bg-white text-primary-700 text-xs font-bold hover:bg-slate-100 transition-colors shadow-sm">
                        <span>&larr; Kembali ke Daftar</span>
                    </a>
                </div>
            </div>

            <!-- Alert Sukses / Info -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-3 shadow-xs">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span class="text-sm font-bold">{{ session('success') }}</span>
                </div>
            @endif

            <!-- Main 2-Column Proportional Form (5 Cols Kiri & 7 Cols Kanan, Identik dengan Tracking) -->
            <form wire:submit="saveCompleteOrder" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- LEFT COLUMN (5 Cols): Pasien Rutin, Pemohon/Pendamping, Data Pasien & Kondisi Medis -->
                <div class="lg:col-span-5 space-y-6">

                    <!-- CARD 0: PILIH PASIEN RUTIN / BARU (Jika sudah ada pasien tersimpan) -->
                    @if(isset($savedPasiens) && $savedPasiens->count() > 0)
                        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-5 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Pilih Data Pasien</span>
                                <div class="inline-flex p-0.5 bg-slate-100 rounded-lg border border-slate-200">
                                    <button type="button" wire:click="setTipePasien('rutin')"
                                            class="px-3 py-1 rounded-md text-xs font-bold transition-colors cursor-pointer {{ $tipe_pasien === 'rutin' ? 'bg-primary-600 text-white' : 'text-slate-600 hover:text-primary-700' }}">
                                        Pasien Rutin
                                    </button>
                                    <button type="button" wire:click="setTipePasien('baru')"
                                            class="px-3 py-1 rounded-md text-xs font-bold transition-colors cursor-pointer {{ $tipe_pasien === 'baru' ? 'bg-primary-600 text-white' : 'text-slate-600 hover:text-primary-700' }}">
                                        Pasien Baru
                                    </button>
                                </div>
                            </div>

                            @if($tipe_pasien === 'rutin')
                                <div>
                                    <select wire:model.live="selected_pasien_id"
                                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-primary-500 text-xs sm:text-sm font-bold text-slate-800">
                                        <option value="">-- Pilih Pasien Tersimpan --</option>
                                        @foreach($savedPasiens as $sp)
                                            <option value="{{ $sp->id }}">
                                                {{ $sp->nama_pasien }} {{ $sp->nik ? '• NIK ' . $sp->nik : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="text-[11px] text-slate-500 mt-1.5">Identitas &amp; dokumen KTP/KK terisi otomatis dari data pasien tersimpan.</p>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- CARD 1: DATA PASIEN & PEMOHON / PENDAMPING -->
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <div class="px-6 py-4 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between">
                            <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wider">Data Pasien &amp; Pendamping</h2>
                            <span class="text-[11px] font-bold text-slate-400 uppercase">Wajib Diisi</span>
                        </div>

                        <div class="p-6 space-y-4">
                            <!-- Pemohon / Pendamping -->
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70 space-y-3">
                                <span class="text-[11px] font-extrabold text-primary-700 uppercase tracking-wider block">Data Pemohon / Pendamping</span>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                                            Nama Pemohon <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" wire:model="nama_pendamping"
                                               placeholder="Nama pemohon / pendamping"
                                               class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs sm:text-sm font-semibold text-slate-800">
                                        @error('nama_pendamping') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                                            Hubungan dengan Pasien <span class="text-red-500">*</span>
                                        </label>
                                        <select wire:model="hubungan_pendamping"
                                                class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs sm:text-sm font-semibold text-slate-800">
                                            <option value="Diri Sendiri">Diri Sendiri</option>
                                            <option value="Keluarga / Kerabat">Keluarga / Kerabat</option>
                                            <option value="Tetangga / Pengurus Wilayah">Tetangga / Pengurus Wilayah</option>
                                            <option value="Saksi Kejadian">Saksi Kejadian (Darurat)</option>
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">
                                        No. WA Pemohon / Pendamping <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" wire:model="no_hp_pendamping"
                                           placeholder="Contoh: 081234567890"
                                           class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white text-xs sm:text-sm font-semibold text-slate-800">
                                    @error('no_hp_pendamping') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Nama Pasien <span class="text-red-500">*</span>
                                </label>
                                <input type="text" wire:model="nama_pasien"
                                       placeholder="Contoh: Rifka / Bpk. Hartono"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-primary-500 focus:ring-4 focus:ring-primary-500/15 text-sm font-semibold text-slate-800 transition-all shadow-2xs">
                                @error('nama_pasien') <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    NIK Pasien @if(!$pasien_tanpa_identitas)<span class="text-red-500">*</span>@endif
                                </label>
                                <input type="text" wire:model="nik_pasien"
                                       @disabled($pasien_tanpa_identitas)
                                       placeholder="{{ $pasien_tanpa_identitas ? 'Identitas belum diketahui' : '16 digit NIK sesuai KTP' }}"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white disabled:bg-slate-100 disabled:text-slate-400 focus:border-primary-500 focus:ring-4 focus:ring-primary-500/15 text-sm font-semibold text-slate-800 transition-all shadow-2xs">
                                @error('nik_pasien') <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p> @enderror
                                <label class="inline-flex items-center gap-2 mt-2 text-xs text-slate-600 cursor-pointer select-none">
                                    <input type="checkbox" wire:model.live="pasien_tanpa_identitas" class="rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                                    <span>Pasien belum diketahui NIK-nya (darurat / kecelakaan)</span>
                                </label>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                        Usia <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" wire:model="usia_pasien"
                                           placeholder="Contoh: 54 Tahun"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-primary-500 focus:ring-4 focus:ring-primary-500/15 text-sm font-semibold text-slate-800 transition-all shadow-2xs">
                                    @error('usia_pasien') <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                        Jml. Pendamping <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number" wire:model="jumlah_pendamping" min="1" max="10"
                                           placeholder="1"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-primary-500 focus:ring-4 focus:ring-primary-500/15 text-sm font-semibold text-slate-800 transition-all shadow-2xs">
                                    @error('jumlah_pendamping') <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    No. HP Kontak <span class="text-red-500">*</span>
                                </label>
                                <input type="text" wire:model="no_hp_kontak"
                                       placeholder="Contoh: 089535801008"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-primary-500 focus:ring-4 focus:ring-primary-500/15 text-sm font-semibold text-slate-800 transition-all shadow-2xs">
                                @error('no_hp_kontak') <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- CARD 2: KONDISI & KEPERLUAN AMBULANS -->
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <div class="px-6 py-4 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between">
                            <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wider">Kondisi &amp; Keperluan</h2>
                            <span class="text-[11px] font-bold text-slate-400 uppercase">Medis</span>
                        </div>

                        <div class="p-6 space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Keperluan Penggunaan <span class="text-red-500">*</span>
                                </label>
                                <select wire:model.live="keperluan_penggunaan"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-primary-500 focus:ring-4 focus:ring-primary-500/15 text-sm font-semibold text-slate-800 transition-all shadow-2xs">
                                    <option value="Kontrol Rutin">Kontrol Rutin</option>
                                    <option value="IGD">IGD</option>
                                    <option value="Pulang Rawat Inap">Pulang Rawat Inap</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                                @error('keperluan_penggunaan') <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p> @enderror
                            </div>

                            @if($keperluan_penggunaan === 'Lainnya')
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                        Sebutkan Keperluan Lainnya <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" wire:model="keperluan_lainnya"
                                           placeholder="Contoh: Antar jenazah / Kegiatan medis sosial..."
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-primary-500 focus:ring-4 focus:ring-primary-500/15 text-sm font-semibold text-slate-800 transition-all shadow-2xs">
                                </div>
                            @endif

                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Diagnosa Medis <span class="text-slate-400 normal-case font-medium">(Opsional)</span>
                                </label>
                                <input type="text" wire:model="diagnosa_medis"
                                       placeholder="Contoh: Kontrol gigi / Demam tinggi / Patah tulang"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-primary-500 focus:ring-4 focus:ring-primary-500/15 text-sm font-semibold text-slate-800 transition-all shadow-2xs">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Kondisi Pasien &amp; Situasi Terkini <span class="text-red-500">*</span>
                                </label>
                                <textarea wire:model="kondisi_pasien" rows="3"
                                          placeholder="Contoh: Sadar penuh / stabil / sesak nafas butuh oksigen"
                                          class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-primary-500 focus:ring-4 focus:ring-primary-500/15 text-sm font-semibold text-slate-800 transition-all shadow-2xs"></textarea>
                                @error('kondisi_pasien') <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                </div>

                <!-- RIGHT COLUMN (7 Cols): Jadwal, Lokasi Penjemputan, RS Rujukan & Submit -->
                <div class="lg:col-span-7 space-y-6">

                    <!-- CARD 3: JADWAL & ALAMAT PENJEMPUTAN / PENGANTARAN -->
                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
                        <div class="px-6 py-4 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between">
                            <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wider">Jadwal &amp; Lokasi Penjemputan</h2>
                            <span class="text-[11px] font-bold text-slate-400 uppercase">Rute &amp; Rujukan</span>
                        </div>

                        <div class="p-6 space-y-4">
                            <!-- Baris 1: Hari & Tanggal Jemput, Jam Penjemputan -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                        Hari &amp; Tanggal Jemput <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date" wire:model="tanggal_jemput"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-primary-500 focus:ring-4 focus:ring-primary-500/15 text-sm font-semibold text-slate-800 transition-all shadow-2xs">
                                    @error('tanggal_jemput') <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                        Jam Penjemputan <span class="text-red-500">*</span>
                                    </label>
                                    <input type="time" wire:model="jam_jemput"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-primary-500 focus:ring-4 focus:ring-primary-500/15 text-sm font-semibold text-slate-800 transition-all shadow-2xs">
                                    @error('jam_jemput') <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <!-- Alamat Lengkap Penjemputan -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Alamat Lengkap Penjemputan <span class="text-red-500">*</span>
                                </label>
                                <input type="text" wire:model="lokasi_jemput"
                                       placeholder="Contoh: Jl. Gatot Subroto No. 45, RT 02 / RW 05"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-primary-500 focus:ring-4 focus:ring-primary-500/15 text-sm font-semibold text-slate-800 transition-all shadow-2xs">
                                @error('lokasi_jemput') <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Koordinat GPS Info Strip -->
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2.5 p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs">
                                <div>
                                    <span class="text-[11px] font-extrabold text-slate-800 block uppercase tracking-wide">Titik Koordinat Penjemputan (GPS)</span>
                                    <span class="text-xs text-slate-500">Terkunci otomatis dari titik lokasi darurat Anda</span>
                                </div>
                                <div class="flex items-center gap-2.5 font-mono font-bold text-slate-800 bg-white px-3 py-1.5 rounded-lg border border-slate-200 self-start sm:self-auto shrink-0">
                                    <span>LAT: {{ number_format($jemput_lat, 6, '.', '') }}</span>
                                    <span class="text-slate-300">|</span>
                                    <span>LNG: {{ number_format($jemput_lng, 6, '.', '') }}</span>
                                </div>
                            </div>

                            <!-- Pilih RS Mitra / Rujukan Cepat (Opsional) -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Pilih RS Mitra / Rujukan Cepat <span class="text-slate-400 normal-case font-medium">(Opsional)</span>
                                </label>
                                <select wire:model.live="rumah_sakit_id"
                                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-primary-500 focus:ring-4 focus:ring-primary-500/15 text-sm font-semibold text-slate-800 transition-all shadow-2xs">
                                    <option value="">-- Pilih RS Mitra (Atau Biarkan Operator Menentukan) --</option>
                                    @foreach($rumahSakits as $rs)
                                        <option value="{{ $rs->id }}">
                                            {{ $rs->nama }} - {{ $rs->kapasitas_igd }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Alamat Antar / Tujuan -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Alamat Antar / Tujuan <span class="text-red-500">*</span>
                                </label>
                                <input type="text" wire:model="tujuan_lokasi"
                                       placeholder="Contoh: RSUD Terdekat / Jl. Sehat Utama No. 1..."
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-primary-500 focus:ring-4 focus:ring-primary-500/15 text-sm font-semibold text-slate-800 transition-all shadow-2xs">
                                @error('tujuan_lokasi') <p class="text-xs text-red-600 font-medium mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- Catatan Tambahan untuk Supir -->
                            <div>
                                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Catatan Tambahan untuk Supir
                                </label>
                                <input type="text" wire:model="catatan_tambahan"
                                       placeholder="Contoh: Bawa kursi roda / gerbang samping masjid"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white focus:border-primary-500 focus:ring-4 focus:ring-primary-500/15 text-sm font-semibold text-slate-800 transition-all shadow-2xs">
                            </div>

                            <!-- Dokumen Kelengkapan: Foto KTP & Foto KK -->
                            <div class="pt-4 mt-2 border-t border-slate-100 space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Dokumen Kelengkapan (KTP &amp; KK)</span>
                                    <span class="text-[11px] font-bold text-red-600 uppercase">Wajib Diunggah</span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <!-- Upload Foto KTP -->
                                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2">
                                        <div class="flex items-center justify-between">
                                            <label class="text-xs font-bold text-slate-700">Foto KTP Pasien <span class="text-red-500">*</span></label>
                                            @if($foto_ktp_existing && !$foto_ktp_upload)
                                                <span class="text-[10px] font-extrabold text-emerald-700 uppercase">Tersimpan</span>
                                            @endif
                                        </div>
                                        @if($foto_ktp_upload)
                                            <img src="{{ $foto_ktp_upload->temporaryUrl() }}" alt="Preview KTP" class="w-full h-28 object-cover rounded-lg border border-slate-200">
                                        @elseif($foto_ktp_existing)
                                            <img src="{{ asset('storage/' . $foto_ktp_existing) }}" alt="KTP Tersimpan" class="w-full h-28 object-cover rounded-lg border border-slate-200">
                                        @endif
                                        <input type="file" wire:model="foto_ktp_upload" accept="image/*"
                                               class="block w-full text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 cursor-pointer">
                                        @error('foto_ktp_upload') <p class="text-xs text-red-600 font-medium">{{ $message }}</p> @enderror
                                    </div>

                                    <!-- Upload Foto KK -->
                                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 space-y-2">
                                        <div class="flex items-center justify-between">
                                            <label class="text-xs font-bold text-slate-700">Foto Kartu Keluarga (KK) <span class="text-red-500">*</span></label>
                                            @if($foto_kk_existing && !$foto_kk_upload)
                                                <span class="text-[10px] font-extrabold text-emerald-700 uppercase">Tersimpan</span>
                                            @endif
                                        </div>
                                        @if($foto_kk_upload)
                                            <img src="{{ $foto_kk_upload->temporaryUrl() }}" alt="Preview KK" class="w-full h-28 object-cover rounded-lg border border-slate-200">
                                        @elseif($foto_kk_existing)
                                            <img src="{{ asset('storage/' . $foto_kk_existing) }}" alt="KK Tersimpan" class="w-full h-28 object-cover rounded-lg border border-slate-200">
                                        @endif
                                        <input type="file" wire:model="foto_kk_upload" accept="image/*"
                                               class="block w-full text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100 cursor-pointer">
                                        @error('foto_kk_upload') <p class="text-xs text-red-600 font-medium">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Simpan ke Daftar Pasien Rutin -->
                            <div class="pt-2">
                                <label class="flex items-start gap-2.5 p-3 rounded-xl bg-primary-50/50 border border-primary-100 text-xs text-slate-700 cursor-pointer select-none">
                                    <input type="checkbox" wire:model="simpan_ke_daftar_pasien" class="mt-0.5 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                                    <span>
                                        <strong class="text-slate-900">Simpan ke Daftar Pasien Rutin</strong> — Data identitas &amp; foto KTP/KK otomatis tersimpan (dicegah ganda berdasarkan NIK) sehingga tidak perlu mengisi ulang pada pesanan berikutnya.
                                    </span>
                                </label>
                            </div>

                            <!-- Action Submit Footer -->
                            <div class="pt-4 mt-2 border-t border-slate-100">
                                <button type="submit"
                                        wire:loading.attr="disabled"
                                        class="w-full py-3.5 px-6 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs sm:text-sm uppercase tracking-wider shadow-sm flex items-center justify-center gap-2 transition-colors cursor-pointer">
                                    <span wire:loading.remove>Simpan &amp; Lengkapi Data Pesanan</span>
                                    <span wire:loading class="flex items-center gap-2">
                                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                        </svg>
                                        <span>Menyimpan Data Pasien...</span>
                                    </span>
                                </button>
                                <p class="text-center text-xs text-slate-400 font-medium mt-2.5">
                                    Pesanan langsung terhubung ke Pusat Kendali &amp; Jaringan Armada Mitra Ambulans Siaga.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

            </form>
        </div>
    </main>

    <x-landing-footer />
</div>
