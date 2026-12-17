<div x-data="{ 
    showTypeModal: false 
}" class="min-h-screen bg-slate-50/50 font-sans text-slate-800 selection:bg-primary-600 selection:text-white">

    <!-- Dedicated Hero Section: Mitra Armada (Kolaborasi Lembaga & RS) -->
    <section class="relative pt-20 overflow-hidden bg-[#077A97]">
        <!-- Background Image (Deretan Mobil Ambulans Mitra) -->
        <div class="absolute inset-0 z-0 bg-cover bg-center"
             style="background-image: url('{{ asset('images/mitra.jpg') }}');">
            <!-- Overlay Gelap Hitam untuk Mempertajam Teks (Konsisten dengan Hero Menu Lainnya) -->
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
                        Kolaborasi Fleet &amp; Faskes Terpadu 24 Jam
                    </span>
                </div>

                <!-- Big Headline -->
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black leading-tight sm:leading-[1.15] mb-4 text-white drop-shadow-[0_3px_6px_rgba(0,0,0,0.85)] tracking-tight">
                    Kemitraan Terpadu Armada Ambulans Lembaga & Rumah Sakit
                </h1>

                <!-- Subtitle -->
                <p class="text-xs sm:text-base lg:text-lg text-slate-100 mb-8 max-w-2xl leading-relaxed font-medium drop-shadow-[0_2px_4px_rgba(0,0,0,0.8)]">
                    Hubungkan armada ambulans Rumah Sakit, Klinik, Yayasan, dan Lembaga Anda ke dalam ekosistem digital terpadu Ambulans Siaga untuk mengoptimalkan respon evakuasi medis, efisiensi penugasan supir, dan pemantauan terpusat.
                </p>

                <!-- Action Buttons: Clean, bold, without redundant icons -->
                <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                    <a href="{{ route('register.mitra') }}" 
                       class="inline-flex items-center justify-center border-2 border-white text-white hover:bg-white hover:text-primary-700 px-6 sm:px-8 py-3 sm:py-3.5 rounded-xl font-bold text-xs sm:text-sm uppercase tracking-wider transition-all shadow-md active:scale-95 bg-black/25 backdrop-blur-xs">
                        Daftar Mitra Lembaga
                    </a>

                    <a href="{{ route('login') }}" 
                       class="inline-flex items-center justify-center bg-primary-600 hover:bg-primary-700 text-white px-6 sm:px-8 py-3 sm:py-3.5 rounded-xl font-bold text-xs sm:text-sm uppercase tracking-wider transition-all shadow-md active:scale-95">
                        Masuk Web Portal
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section 2: Keunggulan Mitra Lembaga (Statement Card ala Beranda) -->
    <section class="bg-white pt-10 pb-14 sm:pt-14 sm:pb-20 px-4 sm:px-6 lg:px-12">
        <!-- Header 2-Sisi + Category Switcher Sejajar Lebar Card -->
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row md:items-end justify-between gap-5 mb-8 sm:mb-10 pb-6 border-b border-slate-200/80">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <span class="w-8 h-[2px] bg-primary-600 shrink-0"></span>
                    <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-primary-700">Jaringan Kemitraan</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                    Bergabung Bersama Ambulans Siaga
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Tentukan peran terbaik Anda, baik sebagai pengemudi perorangan maupun mitra penyedia armada.
                </p>
            </div>

            <div class="inline-flex items-center p-1 bg-slate-100 rounded-xl border border-slate-200 shadow-xs self-start md:self-auto shrink-0">
                <a href="{{ route('mitra.pengemudi') }}" 
                   class="px-5 py-2.5 rounded-lg text-xs sm:text-sm text-slate-600 hover:text-primary-700 font-semibold transition-all">
                    Perorangan (Pengemudi)
                </a>
                <a href="{{ route('mitra.armada') }}" 
                   class="px-5 py-2.5 rounded-lg text-xs sm:text-sm bg-primary-600 text-white font-bold shadow-xs transition-all">
                    Perusahaan / Lembaga
                </a>
            </div>
        </div>

        <div class="max-w-7xl mx-auto relative overflow-hidden rounded-statement px-6 py-12 sm:px-10 sm:py-16 lg:px-14 lg:py-16 text-white"
             style="background: linear-gradient(135deg, #077A97 0%, #077A97 70%, #095E70 100%);">
            
            <!-- Diagonal Architectural Pattern Overlay -->
            <div class="absolute inset-0 pointer-events-none"
                 style="background-image: repeating-linear-gradient(135deg, rgba(255,255,255,0.045) 0px, rgba(255,255,255,0.045) 1px, transparent 1px, transparent 16px);"></div>

            <!-- Left & Right White Edge Notches (Identitas Visual Statement Card) -->
            <div class="hidden lg:block absolute top-1/2 -translate-y-1/2 -left-3.5 w-7 h-24 bg-white rounded-full pointer-events-none z-10"></div>
            <div class="hidden lg:block absolute top-1/2 -translate-y-1/2 -right-3.5 w-7 h-24 bg-white rounded-full pointer-events-none z-10"></div>

            <div class="relative z-10">
                <!-- Centered Header -->
                <div class="text-center max-w-2xl mx-auto">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white tracking-tight">
                        Keuntungan Bergabung Menjadi Mitra Armada
                    </h2>
                    <p class="text-xs sm:text-sm text-cyan-50/85 mt-2.5 leading-relaxed">
                        Sinergi pengelolaan armada ambulans faskes & lembaga untuk efisiensi respon darurat
                    </p>
                    <div class="w-14 h-1 bg-amber-400 mx-auto mt-4"></div>
                </div>

                <!-- 3 Feature White Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6 mt-8 sm:mt-10 mb-8">
                    
                    <!-- Card 1: Optimalisasi Armada -->
                    <div class="bg-white rounded-xl p-6 sm:p-7 text-slate-800 shadow-sm border border-slate-200/80 flex flex-col justify-between hover:shadow-md transition-shadow">
                        <div>
                            <div class="w-10 h-10 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-2">Optimalisasi Armada</h3>
                            <p class="text-slate-600 text-xs sm:text-sm font-normal leading-relaxed">
                                Unit ambulans yang sedang standby dapat menerima panggilan darurat terdekat sehingga utilisasi armada meningkat signifikan.
                            </p>
                        </div>
                    </div>

                    <!-- Card 2: Manajemen Terpadu -->
                    <div class="bg-white rounded-xl p-6 sm:p-7 text-slate-800 shadow-sm border border-slate-200/80 flex flex-col justify-between hover:shadow-md transition-shadow">
                        <div>
                            <div class="w-10 h-10 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-2">Manajemen Terpadu</h3>
                            <p class="text-slate-600 text-xs sm:text-sm font-normal leading-relaxed">
                                Pantau aktivitas penugasan, status armada, dan log riwayat perjalanan secara real-time melalui dasbor web portal terpusat.
                            </p>
                        </div>
                    </div>

                    <!-- Card 3: Sinergi Relawan -->
                    <div class="bg-white rounded-xl p-6 sm:p-7 text-slate-800 shadow-sm border border-slate-200/80 flex flex-col justify-between hover:shadow-md transition-shadow">
                        <div>
                            <div class="w-10 h-10 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-900 mb-2">Sinergi Relawan</h3>
                            <p class="text-slate-600 text-xs sm:text-sm font-normal leading-relaxed">
                                Terhubung langsung dengan jaringan pengemudi siaga terlatih apabila instansi Anda membutuhkan supir cadangan darurat.
                            </p>
                        </div>
                    </div>

                </div>

                <!-- Bottom Note -->
                <div class="flex items-center justify-center gap-3 max-w-3xl mx-auto text-center text-xs sm:text-sm font-medium text-cyan-50/90 bg-white/[0.06] px-5 py-3.5 border border-white/15">
                    <svg class="w-4 h-4 text-amber-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Ambulans Siaga memverifikasi legalitas instansi dan kelayakan armada demi standarisasi pelayanan medis darurat bagi masyarakat.</span>
                </div>

            </div>
        </div>
    </section>

    <!-- Section 3: Data dan Dokumen yang Dibutuhkan (Lembaga / Perusahaan) -->
    <section id="data-dokumen" class="py-12 md:py-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-10 md:mb-14 space-y-3">
                <div class="w-8 h-[2px] bg-primary-600 mx-auto"></div>
                <h2 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">
                    Data dan Dokumen yang <span class="text-primary-600">Dibutuhkan</span>
                </h2>
                <p class="text-xs sm:text-sm font-medium text-slate-600">
                    Persyaratan pendaftaran: <span class="font-bold text-primary-700 uppercase">Mitra Lembaga / Perusahaan / Pemilik Armada</span>
                </p>
            </div>

            <!-- Milestone Card Container -->
            <div class="relative bg-white rounded-2xl border border-slate-200/90 p-8 sm:p-12 shadow-xs overflow-hidden">
                
                <!-- 3 Steps Timeline Grid -->
                <div class="relative z-10 grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-8">
                    
                    <!-- Connector line behind badges (desktop only) -->
                    <div class="hidden md:block absolute top-[20px] left-[15%] right-[15%] h-0.5 bg-slate-200 -z-0"></div>

                    <!-- STEP 1: Penanggung Jawab Lembaga -->
                    <div class="flex flex-col items-center text-center">
                        <div class="w-10 h-10 rounded-xl bg-primary-600 text-white font-black text-xs sm:text-sm flex items-center justify-center mb-4 shadow-sm relative z-10">
                            01
                        </div>

                        <h3 class="text-lg font-bold text-slate-900 mb-3">
                            Profil & Penanggung Jawab
                        </h3>

                        <ul class="text-left space-y-2.5 text-xs sm:text-sm text-slate-600 font-normal max-w-xs w-full bg-slate-50/80 p-4 rounded-xl border border-slate-100">
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-primary-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Nama resmi Lembaga / Yayasan / RS</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-primary-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Alamat kantor / posko operasional</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-primary-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>e-KTP & NIK Penanggung Jawab</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-primary-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Email resmi & No. WhatsApp aktif</span>
                            </li>
                        </ul>
                    </div>

                    <!-- STEP 2: Legalitas Lembaga -->
                    <div class="flex flex-col items-center text-center">
                        <div class="w-10 h-10 rounded-xl bg-primary-600 text-white font-black text-xs sm:text-sm flex items-center justify-center mb-4 shadow-sm relative z-10">
                            02
                        </div>

                        <h3 class="text-lg font-bold text-slate-900 mb-3">
                            Legalitas Lembaga
                        </h3>

                        <ul class="text-left space-y-2.5 text-xs sm:text-sm text-slate-600 font-normal max-w-xs w-full bg-slate-50/80 p-4 rounded-xl border border-slate-100">
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-primary-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Nomor Izin / Akta Yayasan / NIB</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-primary-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Foto fisik dokumen legalitas resmi</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-primary-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Akta Notaris / SK Kemenkumham</span>
                            </li>
                        </ul>
                    </div>

                    <!-- STEP 3: Armada Ambulans -->
                    <div class="flex flex-col items-center text-center">
                        <div class="w-10 h-10 rounded-xl bg-primary-600 text-white font-black text-xs sm:text-sm flex items-center justify-center mb-4 shadow-sm relative z-10">
                            03
                        </div>

                        <h3 class="text-lg font-bold text-slate-900 mb-3">
                            Armada Ambulans
                        </h3>

                        <ul class="text-left space-y-2.5 text-xs sm:text-sm text-slate-600 font-normal max-w-xs w-full bg-slate-50/80 p-4 rounded-xl border border-slate-100">
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-primary-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Plat nomor unit ambulans operasional</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-primary-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Tipe / merk kendaraan ambulans</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 text-primary-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                <span>Foto fisik unit ambulans & fasilitas</span>
                            </li>
                        </ul>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <!-- Section 4: CTA Banner Bawah -->
    <section class="py-6 md:py-10 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <!-- Call to Action Banner -->
            <div class="relative rounded-2xl p-8 sm:p-12 text-white shadow-xl border border-white/20 overflow-hidden"
                 style="background: linear-gradient(135deg, #077A97 0%, #077A97 70%, #095E70 100%);">
                <!-- Subtle Diagonal Pattern -->
                <div class="absolute inset-0 pointer-events-none opacity-20"
                     style="background-image: repeating-linear-gradient(135deg, rgba(255,255,255,0.08) 0px, rgba(255,255,255,0.08) 1px, transparent 1px, transparent 16px);"></div>

                <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-8">
                    
                    <!-- Left: Headline & Button (Simple, elegant, without icons) -->
                    <div class="space-y-4 text-center lg:text-left max-w-xl">
                        <div class="inline-flex items-center gap-3">
                            <span class="w-8 h-[2px] bg-amber-400 shrink-0"></span>
                            <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-amber-300">Pendaftaran Mitra Armada Terbuka</span>
                        </div>
                        <h3 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white leading-tight tracking-tight">
                            Pasukan siaga kemanusiaan, yuk gabung jadi Mitra sekarang!
                        </h3>
                        <p class="text-xs sm:text-sm text-cyan-50/90 font-normal">
                            Integrasikan armada Anda bersama jaringan tanggap darurat Ambulans Siaga.
                        </p>
                        
                        <div class="pt-2">
                            <a href="{{ route('register.mitra') }}" 
                               class="inline-flex items-center justify-center px-8 py-3.5 rounded-xl bg-white hover:bg-slate-100 text-primary-700 font-bold text-xs sm:text-sm uppercase tracking-wider shadow-md transition-all active:scale-95">
                                Daftar Mitra Armada
                            </a>
                        </div>
                    </div>

                    <!-- Right: Quick 3-Step Journey Card -->
                    <div class="w-full lg:w-80 shrink-0">
                        <div class="bg-white/15 backdrop-blur-xs rounded-xl p-5 border border-white/25 shadow-md space-y-4">
                            <div class="flex items-center justify-between border-b border-white/20 pb-2.5">
                                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-300">Alur Kemitraan</span>
                                <span class="text-[10px] font-semibold text-white px-2 py-0.5 rounded-md bg-white/15">3 Langkah Mudah</span>
                            </div>

                            <div class="space-y-3 text-left">
                                <!-- Step 1 -->
                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 rounded-md bg-white/20 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">
                                        1
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-white">Registrasi Instansi</p>
                                        <p class="text-[11px] text-cyan-50/85 font-normal">Input data yayasan/lembaga & armada</p>
                                    </div>
                                </div>

                                <!-- Step 2 -->
                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 rounded-md bg-white/20 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">
                                        2
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-white">Verifikasi Legalitas</p>
                                        <p class="text-[11px] text-cyan-50/85 font-normal">Validasi izin faskes / akta yayasan</p>
                                    </div>
                                </div>

                                <!-- Step 3 -->
                                <div class="flex items-start gap-3">
                                    <div class="w-6 h-6 rounded-md bg-white/20 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">
                                        3
                                    </div>
                                    <div>
                                        <p class="text-xs font-bold text-white">Integrasi Portal Siaga</p>
                                        <p class="text-[11px] text-cyan-50/85 font-normal">Kelola armada di dasbor terpadu</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <!-- Section 5: Modal Pemilihan Jenis Kemitraan -->
    <div x-show="showTypeModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 sm:p-6 bg-slate-900/60 backdrop-blur-xs"
         style="display: none;">

        <div @click.outside="showTypeModal = false"
             x-show="showTypeModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
             x-transition:leave-end="opacity-0 scale-95 translate-y-4"
             class="relative bg-white rounded-2xl max-w-4xl w-full p-6 sm:p-10 shadow-2xl border border-slate-100 overflow-hidden">
            
            <button type="button" 
                    @click="showTypeModal = false" 
                    class="absolute top-5 right-5 w-9 h-9 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center transition-colors cursor-pointer"
                    title="Tutup">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="text-center mb-8 space-y-1">
                <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                    Pilih Jenis Kemitraan Anda
                </h3>
                <p class="text-xs sm:text-sm font-medium text-slate-500">
                    Pendaftaran resmi tanpa pungutan biaya
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Card 1: Perorangan (Pengemudi) -->
                <div class="bg-cyan-50/60 hover:bg-cyan-50 border border-cyan-200/80 rounded-xl p-6 sm:p-7 flex flex-col justify-between transition-all shadow-xs">
                    <div class="space-y-3">
                        <div class="inline-block px-3 py-1 rounded-md bg-primary-600/10 text-primary-700 text-[11px] font-bold uppercase">
                            Pengemudi Relawan
                        </div>
                        <h4 class="text-xl font-bold text-slate-900">Perorangan (Pengemudi)</h4>
                        <p class="text-xs sm:text-sm font-normal text-slate-600 leading-relaxed">
                            Pendaftaran online cepat. Siapkan KTP, SIM A/B1, dan ikuti proses verifikasi pengemudi ambulans.
                        </p>
                    </div>

                    <div class="mt-6 space-y-2.5">
                        <a href="{{ route('register.supir') }}" 
                           class="w-full inline-flex items-center justify-center py-3 px-6 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs sm:text-sm shadow-xs transition-all">
                            Daftar Pengemudi
                        </a>
                        
                        <a href="{{ route('mitra.pengemudi') }}" 
                           class="block w-full text-center text-xs font-semibold text-slate-600 hover:text-primary-700 py-1">
                            Pelajari Selengkapnya →
                        </a>
                    </div>
                </div>

                <!-- Card 2: Perusahaan / Lembaga (Mitra Armada) -->
                <div class="bg-slate-50 hover:bg-slate-100/80 border border-slate-200 rounded-xl p-6 sm:p-7 flex flex-col justify-between transition-all shadow-xs">
                    <div class="space-y-3">
                        <div class="inline-block px-3 py-1 rounded-md bg-slate-200 text-slate-700 text-[11px] font-bold uppercase">
                            Badan Hukum / Yayasan
                        </div>
                        <h4 class="text-xl font-bold text-slate-900">Perusahaan / Lembaga</h4>
                        <p class="text-xs sm:text-sm font-normal text-slate-600 leading-relaxed">
                            Untuk mitra berbadan hukum, RS, Klinik, Yayasan, atau Ormas. Daftarkan armada ambulans Anda ke jaringan Siaga.
                        </p>
                    </div>

                    <div class="mt-6 space-y-2.5">
                        <a href="{{ route('register.mitra') }}" 
                           class="w-full inline-flex items-center justify-center py-3 px-6 rounded-xl bg-[#077A97] hover:bg-[#077A97] text-white font-bold text-xs sm:text-sm shadow-xs transition-all">
                            Daftar Mitra Armada
                        </a>
                        
                        <a href="{{ route('mitra.armada') }}" 
                           class="block w-full text-center text-xs font-semibold text-slate-600 hover:text-primary-700 py-1">
                            Pelajari Selengkapnya →
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- Footer Landing -->
    <x-landing-footer />
</div>
