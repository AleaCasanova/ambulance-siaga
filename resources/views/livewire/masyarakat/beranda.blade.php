<div>
    <!-- Dedicated Hero Section: Beranda (Tanggap Darurat 24 Jam) -->
    <section class="relative pt-20 overflow-hidden bg-[#077A97]">
        <!-- Background Image (Ambulans di depan IGD) -->
        <div class="absolute inset-0 z-0 bg-cover bg-center"
             style="background-image: url('{{ asset('images/ambulance_thumb2.JPG') }}');">
            <!-- Overlay Transparan untuk Mempertajam Teks (Terang & Jernih) -->
            <div class="absolute inset-0 bg-black/20"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-black/65 via-black/25 to-transparent"></div>
        </div>

        <!-- Hero Content -->
        <div class="max-w-7xl mx-auto px-6 lg:px-12 min-h-[500px] sm:min-h-[560px] lg:min-h-[600px] flex items-center relative z-20 py-16 sm:py-20">
            <div class="max-w-3xl text-left text-white pr-4 lg:pr-12">
                <!-- Editorial Eyebrow -->
                <div class="inline-flex items-center gap-3 mb-4 sm:mb-5">
                    <span class="w-8 h-[2px] bg-amber-400 shrink-0"></span>
                    <span class="text-[11px] sm:text-xs font-bold tracking-[0.2em] uppercase text-white/95 drop-shadow-[0_1px_4px_rgba(0,0,0,0.85)]">
                        Jaringan Ambulans Tanggap Darurat 24 Jam
                    </span>
                </div>

                <!-- Big Headline -->
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black leading-tight sm:leading-[1.15] mb-4 sm:mb-6 text-white drop-shadow-[0_3px_6px_rgba(0,0,0,0.85)] tracking-tight">
                    Kecepatan & Kepedulian dalam Menyelamatkan Nyawa
                </h1>

                <!-- Subtitle -->
                <p class="text-xs sm:text-base lg:text-lg text-slate-100 mb-8 sm:mb-10 max-w-2xl leading-relaxed font-medium drop-shadow-[0_2px_4px_rgba(0,0,0,0.8)]">
                    Ambulans Siaga adalah platform tanggap darurat terpadu 24 jam yang menghubungkan armada ambulans lintas-mitra untuk melayani evakuasi medis darurat, rujukan rumah sakit, dan pertolongan pertama secara cepat, tepat, dan transparan.
                </p>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                    <a href="{{ route('masyarakat.order.create') }}" 
                       class="inline-flex items-center justify-center gap-2 border-2 border-white text-white hover:bg-white hover:text-primary-600 px-6 sm:px-8 py-3 sm:py-3.5 rounded-lg font-bold text-xs sm:text-sm uppercase tracking-wider transition-all shadow-[0_4px_15px_rgba(0,0,0,0.4)] hover:shadow-xl active:scale-95 bg-black/25 backdrop-blur-xs">
                        <span class="w-2 h-2 rounded-full bg-red-500 animate-ping"></span>
                        <span>Pesan Ambulans Sekarang</span>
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

    <!-- ========================================================================= -->
    <!-- 2. MARQUEE LOGO MITRA KEBAIKAN (Di Bawah Hero Section)                    -->
    <!-- ========================================================================= -->
    <section class="pt-6 pb-2 sm:pt-8 sm:pb-3 px-4 sm:px-6 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <div class="relative w-full overflow-hidden py-1 select-none cursor-pointer group"
                 x-data="{
                     setPartnerSpeed(rate) {
                         $el.querySelectorAll('.animate-partner-marquee').forEach(el => {
                             el.getAnimations().forEach(anim => {
                                 anim.playbackRate = rate;
                             });
                         });
                     }
                 }"
                 @mouseenter="setPartnerSpeed(0.35)"
                 @mouseleave="setPartnerSpeed(1.0)"
                 @pointerenter="setPartnerSpeed(0.35)"
                 @pointerleave="setPartnerSpeed(1.0)">
                <!-- Left & Right Fade Masks -->
                <div class="absolute left-0 top-0 bottom-0 w-16 sm:w-28 bg-gradient-to-r from-white to-transparent z-10 pointer-events-none"></div>
                <div class="absolute right-0 top-0 bottom-0 w-16 sm:w-28 bg-gradient-to-l from-white to-transparent z-10 pointer-events-none"></div>

                <!-- Marquee Track -->
                <div class="flex overflow-hidden">
                    <!-- Set 1 -->
                    <div class="animate-partner-marquee flex items-center gap-14 sm:gap-24 flex-shrink-0 pr-14 sm:pr-24">
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <span class="text-3xl sm:text-4xl font-black text-green-700 tracking-tighter">BAZNAS</span>
                        </div>
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <div class="text-3xl sm:text-4xl font-black text-orange-500 flex items-center gap-2.5">
                                <svg class="w-9 h-9 sm:w-10 sm:h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3L1 11.4l1.2 1.6L4 11.6V21h16v-9.4l1.8 1.4 1.2-1.6L12 3zm-2 15h-4v-4h4v4zm6 0h-4v-4h4v4z"></path></svg>
                                <span class="tracking-tighter">Rumah Zakat</span>
                            </div>
                        </div>
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <div class="text-3xl sm:text-4xl font-black text-orange-400 tracking-tighter">
                                lazis<span class="text-orange-600">mu</span>
                            </div>
                        </div>
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <div class="text-3xl sm:text-4xl font-black text-green-600 tracking-tighter flex items-center gap-2.5 leading-none">
                                <span class="w-7 h-7 sm:w-8 sm:h-8 bg-green-600 rounded-sm inline-block flex-shrink-0"></span>
                                <span class="text-sm sm:text-base font-black leading-tight tracking-wider">DOMPET<br>DHUAFA</span>
                            </div>
                        </div>
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <span class="text-3xl sm:text-4xl font-black text-sky-500 tracking-tighter">kitabisa</span>
                        </div>
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <span class="text-3xl sm:text-4xl font-black text-green-700 tracking-tighter">BAZNAS</span>
                        </div>
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <div class="text-3xl sm:text-4xl font-black text-orange-500 flex items-center gap-2.5">
                                <svg class="w-9 h-9 sm:w-10 sm:h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3L1 11.4l1.2 1.6L4 11.6V21h16v-9.4l1.8 1.4 1.2-1.6L12 3zm-2 15h-4v-4h4v4zm6 0h-4v-4h4v4z"></path></svg>
                                <span class="tracking-tighter">Rumah Zakat</span>
                            </div>
                        </div>
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <div class="text-3xl sm:text-4xl font-black text-orange-400 tracking-tighter">
                                lazis<span class="text-orange-600">mu</span>
                            </div>
                        </div>
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <div class="text-3xl sm:text-4xl font-black text-green-600 tracking-tighter flex items-center gap-2.5 leading-none">
                                <span class="w-7 h-7 sm:w-8 sm:h-8 bg-green-600 rounded-sm inline-block flex-shrink-0"></span>
                                <span class="text-sm sm:text-base font-black leading-tight tracking-wider">DOMPET<br>DHUAFA</span>
                            </div>
                        </div>
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <span class="text-3xl sm:text-4xl font-black text-sky-500 tracking-tighter">kitabisa</span>
                        </div>
                    </div>

                    <!-- Set 2 (Duplicate for Seamless Infinite Loop) -->
                    <div class="animate-partner-marquee flex items-center gap-14 sm:gap-24 flex-shrink-0 pr-14 sm:pr-24" aria-hidden="true">
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <span class="text-3xl sm:text-4xl font-black text-green-700 tracking-tighter">BAZNAS</span>
                        </div>
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <div class="text-3xl sm:text-4xl font-black text-orange-500 flex items-center gap-2.5">
                                <svg class="w-9 h-9 sm:w-10 sm:h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3L1 11.4l1.2 1.6L4 11.6V21h16v-9.4l1.8 1.4 1.2-1.6L12 3zm-2 15h-4v-4h4v4zm6 0h-4v-4h4v4z"></path></svg>
                                <span class="tracking-tighter">Rumah Zakat</span>
                            </div>
                        </div>
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <div class="text-3xl sm:text-4xl font-black text-orange-400 tracking-tighter">
                                lazis<span class="text-orange-600">mu</span>
                            </div>
                        </div>
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <div class="text-3xl sm:text-4xl font-black text-green-600 tracking-tighter flex items-center gap-2.5 leading-none">
                                <span class="w-7 h-7 sm:w-8 sm:h-8 bg-green-600 rounded-sm inline-block flex-shrink-0"></span>
                                <span class="text-sm sm:text-base font-black leading-tight tracking-wider">DOMPET<br>DHUAFA</span>
                            </div>
                        </div>
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <span class="text-3xl sm:text-4xl font-black text-sky-500 tracking-tighter">kitabisa</span>
                        </div>
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <span class="text-3xl sm:text-4xl font-black text-green-700 tracking-tighter">BAZNAS</span>
                        </div>
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <div class="text-3xl sm:text-4xl font-black text-orange-500 flex items-center gap-2.5">
                                <svg class="w-9 h-9 sm:w-10 sm:h-10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3L1 11.4l1.2 1.6L4 11.6V21h16v-9.4l1.8 1.4 1.2-1.6L12 3zm-2 15h-4v-4h4v4zm6 0h-4v-4h4v4z"></path></svg>
                                <span class="tracking-tighter">Rumah Zakat</span>
                            </div>
                        </div>
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <div class="text-3xl sm:text-4xl font-black text-orange-400 tracking-tighter">
                                lazis<span class="text-orange-600">mu</span>
                            </div>
                        </div>
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <div class="text-3xl sm:text-4xl font-black text-green-600 tracking-tighter flex items-center gap-2.5 leading-none">
                                <span class="w-7 h-7 sm:w-8 sm:h-8 bg-green-600 rounded-sm inline-block flex-shrink-0"></span>
                                <span class="text-sm sm:text-base font-black leading-tight tracking-wider">DOMPET<br>DHUAFA</span>
                            </div>
                        </div>
                        <div class="flex items-center grayscale opacity-60 group-hover:opacity-100 group-hover:grayscale-0 transition-all duration-300 flex-shrink-0">
                            <span class="text-3xl sm:text-4xl font-black text-sky-500 tracking-tighter">kitabisa</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            @keyframes partner-marquee-scroll {
                0% { transform: translateX(0); }
                100% { transform: translateX(-100%); }
            }
            .animate-partner-marquee {
                animation: partner-marquee-scroll 30s linear infinite;
            }
        </style>
    </section>

    <!-- ========================================================================= -->
    <!-- 3. TENTANG AMBULANS SIAGA (Clean White + Integrated Dark Quote Strip)     -->
    <!-- ========================================================================= -->
    <section id="tentang" class="bg-white pt-4 pb-14 sm:pt-6 sm:pb-20 lg:pt-8 lg:pb-24 px-5 sm:px-6 lg:px-12">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <!-- Kolom Kiri: Foto Armada + Dark Quote Strip Terintegrasi -->
            <div class="lg:col-span-5">
                <div class="border border-slate-200 overflow-hidden bg-white">
                    <img src="{{ asset('images/dokumgsc (6).JPG') }}"
                         alt="Pusat Operasional & Armada Ambulans Siaga"
                         class="w-full aspect-[4/3] object-cover block">
                    <div class="bg-[#077A97] text-white p-5 sm:p-6">
                        <blockquote class="border-l-2 border-amber-400 pl-4 text-sm sm:text-base font-medium leading-relaxed text-slate-100">
                            &ldquo;Kecepatan respon dan ketulusan pelayanan adalah komitmen utama setiap armada kami di lapangan.&rdquo;
                        </blockquote>
                        <div class="mt-4 pt-3.5 border-t border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs text-cyan-200 font-semibold">
                            <span>{{ number_format($totalTerbantu) }}+ Pasien Terbantu</span>
                            <span>{{ $totalAmbulans }} Unit Siaga &bull; {{ number_format($totalRelawan) }}+ Relawan</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Narasi Operasional & 4 Keunggulan Bersih 2x2 -->
            <div class="lg:col-span-7">
                <div class="flex items-center gap-3 mb-3">
                    <span class="w-8 h-[2px] bg-primary-600 shrink-0"></span>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-primary-700">Tentang Ambulans Siaga</span>
                </div>

                <h2 class="text-2xl sm:text-3xl lg:text-[2.25rem] font-black text-slate-900 leading-tight tracking-tight mb-4">
                    Evakuasi Medis Cepat, Tanpa Tarif, dan Terkoordinasi
                </h2>

                <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-8">
                    {{ $tentang ?? 'Ambulans Siaga adalah platform tanggap darurat terpadu 24 jam yang menghubungkan armada ambulans lintas-mitra untuk melayani evakuasi medis, rujukan, dan gawat darurat secara cepat dan transparan.' }}
                </p>

                <!-- 4 Keunggulan Grid 2x2 Bersih & Berkontras Tegas -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 mb-8">
                    <!-- Card 1 -->
                    <div class="bg-slate-50/80 border border-slate-200/90 hover:border-primary-600 hover:bg-white rounded-xl p-4 sm:p-5 flex items-start gap-4 transition-all duration-200 shadow-2xs hover:shadow-sm group">
                        <div class="w-11 h-11 rounded-xl bg-primary-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-primary-600/25 group-hover:scale-105 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900 leading-snug">Pelayanan Cepat Tanggap</h3>
                            <p class="text-xs text-slate-600 mt-1 leading-relaxed">Operator dispatch dan tim lapangan bersiaga penuh 24 jam nonstop.</p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-slate-50/80 border border-slate-200/90 hover:border-primary-600 hover:bg-white rounded-xl p-4 sm:p-5 flex items-start gap-4 transition-all duration-200 shadow-2xs hover:shadow-sm group">
                        <div class="w-11 h-11 rounded-xl bg-primary-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-primary-600/25 group-hover:scale-105 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900 leading-snug">Terpercaya &amp; Transparan</h3>
                            <p class="text-xs text-slate-600 mt-1 leading-relaxed">Posisi armada dan riwayat perjalanan tercatat real-time via GPS.</p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-slate-50/80 border border-slate-200/90 hover:border-primary-600 hover:bg-white rounded-xl p-4 sm:p-5 flex items-start gap-4 transition-all duration-200 shadow-2xs hover:shadow-sm group">
                        <div class="w-11 h-11 rounded-xl bg-primary-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-primary-600/25 group-hover:scale-105 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900 leading-snug">Jaringan Lintas Mitra</h3>
                            <p class="text-xs text-slate-600 mt-1 leading-relaxed">Sinergi armada siaga lintas-mitra, relawan kemanusiaan, dan fasilitas kesehatan rujukan.</p>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="bg-slate-50/80 border border-slate-200/90 hover:border-primary-600 hover:bg-white rounded-xl p-4 sm:p-5 flex items-start gap-4 transition-all duration-200 shadow-2xs hover:shadow-sm group">
                        <div class="w-11 h-11 rounded-xl bg-primary-600 text-white flex items-center justify-center shrink-0 shadow-sm shadow-primary-600/25 group-hover:scale-105 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900 leading-snug">Layanan Tanpa Tarif</h3>
                            <p class="text-xs text-slate-600 mt-1 leading-relaxed">100% tanpa tarif untuk pasien dhuafa dan kebutuhan darurat kemanusiaan.</p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('masyarakat.info') }}"
                   class="inline-flex items-center gap-2.5 bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors">
                    <span>Profil &amp; Legalitas Lembaga</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 4. LAYANAN KAMI (Soft Cool-Teal Tinted Surface #F1F6F7)                   -->
    <!-- ========================================================================= -->
    <section id="layanan" class="py-14 sm:py-20 lg:py-24 px-5 sm:px-6 lg:px-12 bg-[#F1F6F7] border-y border-slate-200/80">
        <div class="max-w-7xl mx-auto">
            <!-- Header 2-Sisi -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 sm:mb-12">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="w-8 h-[2px] bg-primary-600 shrink-0"></span>
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-primary-700">Program &amp; Layanan</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl lg:text-[2.25rem] font-black text-slate-900 leading-tight tracking-tight">
                        Layanan Kemanusiaan &amp; Medis Terpadu
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed mt-3">
                        Fokus layanan operasional terpadu mulai dari evakuasi medis darurat hingga pendampingan warga yang membutuhkan.
                    </p>
                </div>

                <a href="{{ route('masyarakat.order.create') }}"
                   class="inline-flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-5 py-3 rounded-lg text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors shrink-0 self-start md:self-auto">
                    <span>Pesan Layanan Sekarang</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>

            <!-- 3 Kartu Layanan Bersih (Tanpa Icon Box) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1: Ambulans Darurat -->
                <article class="bg-white border border-slate-200/90 hover:border-primary-600/50 transition-colors overflow-hidden flex flex-col">
                    <div class="aspect-[16/10] overflow-hidden bg-slate-100">
                        <img src="{{ asset('images/dokumgsc (3).JPG') }}"
                             alt="Ambulans Gawat Darurat"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900 leading-snug mb-2">
                            Ambulans Gawat Darurat
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed flex-1 mb-5">
                            Evakuasi cepat korban kecelakaan, kondisi kritis, dan rujukan darurat rumah sakit tanpa tarif 24 jam di seluruh wilayah jangkauan.
                        </p>
                        <a href="{{ route('masyarakat.order.create') }}"
                           class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-primary-700 hover:text-primary-800 transition-colors">
                            <span>Selengkapnya</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>

                <!-- Card 2: Logistik Tanggap Bencana -->
                <article class="bg-white border border-slate-200/90 hover:border-primary-600/50 transition-colors overflow-hidden flex flex-col">
                    <div class="aspect-[16/10] overflow-hidden bg-slate-100">
                        <img src="{{ asset('images/dokumgsc (14).JPG') }}"
                             alt="Logistik & Tanggap Bencana"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900 leading-snug mb-2">
                            Logistik &amp; Tanggap Bencana
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed flex-1 mb-5">
                            Penyaluran air bersih, perlengkapan medis darurat, oksigen, serta suplai logistik bagi warga di area terdampak musibah.
                        </p>
                        <a href="{{ route('donasi') }}"
                           class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-primary-700 hover:text-primary-800 transition-colors">
                            <span>Selengkapnya</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>

                <!-- Card 3: Pendampingan Sosial Dhuafa -->
                <article class="bg-white border border-slate-200/90 hover:border-primary-600/50 transition-colors overflow-hidden flex flex-col">
                    <div class="aspect-[16/10] overflow-hidden bg-slate-100">
                        <img src="{{ asset('images/dokumgsc (5).JPG') }}"
                             alt="Pendampingan Sosial Dhuafa"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900 leading-snug mb-2">
                            Pendampingan Sosial Dhuafa
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed flex-1 mb-5">
                            Dukungan antar-jemput pasien kontrol rutin, penyaluran bantuan pangan, dan pendampingan keluarga kurang mampu.
                        </p>
                        <a href="{{ route('masyarakat.info') }}"
                           class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-primary-700 hover:text-primary-800 transition-colors">
                            <span>Selengkapnya</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 5. ALUR LAYANAN DARURAT (High-Contrast Deep Teal Showcase ala Al-Baitul)  -->
    <!-- ========================================================================= -->
    <section class="relative overflow-hidden py-14 sm:py-20 lg:py-24 px-5 sm:px-6 lg:px-12 text-white"
             style="background: linear-gradient(135deg, #077A97 0%, #077A97 70%, #095E70 100%);">
        <!-- Subtle Diagonal Architectural Pattern -->
        <div class="absolute inset-0 pointer-events-none"
             style="background-image: repeating-linear-gradient(135deg, rgba(255,255,255,0.04) 0px, rgba(255,255,255,0.04) 1px, transparent 1px, transparent 18px);"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <!-- Header Kiri + CTA Kanan -->
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10 sm:mb-12">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="w-8 h-[2px] bg-amber-400 shrink-0"></span>
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-amber-300">Alur Layanan Darurat</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl lg:text-[2.25rem] font-black text-white leading-tight tracking-tight">
                        Lima Langkah Cepat Mendapatkan Bantuan Ambulans
                    </h2>
                    <p class="text-sm sm:text-base text-cyan-50/85 leading-relaxed mt-3">
                        Sistem dispatch terintegrasi memastikan panggilan darurat warga langsung ditindaklanjuti dalam hitungan menit.
                    </p>
                </div>

                <a href="{{ route('masyarakat.order.create') }}"
                   class="inline-flex items-center justify-center gap-2.5 bg-red-600 hover:bg-red-700 text-white px-6 py-3.5 rounded-lg text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors shrink-0 self-start lg:self-auto">
                    <span class="w-2 h-2 rounded-full bg-white"></span>
                    <span>Pesan Ambulans Sekarang</span>
                </a>
            </div>

            <!-- Horizontal Editorial Stepper 01 - 05 -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 sm:gap-5">
                <!-- Step 01 -->
                <div class="bg-white/[0.08] hover:bg-white/[0.14] border border-white/15 hover:border-cyan-300/50 p-5 sm:p-6 transition-all flex flex-col">
                    <div class="h-[2px] w-full bg-gradient-to-r from-amber-400/90 via-cyan-300/45 to-transparent mb-5"></div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-3xl font-black text-amber-300 font-mono leading-none">01</span>
                        <svg class="w-5 h-5 text-cyan-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <h3 class="text-base sm:text-lg font-extrabold text-white leading-snug mb-2">Pesan Darurat</h3>
                    <p class="text-xs sm:text-sm text-cyan-50/85 leading-relaxed">
                        Isi lokasi penjemputan dan kondisi ringkas pasien melalui formulir darurat.
                    </p>
                </div>

                <!-- Step 02 -->
                <div class="bg-white/[0.08] hover:bg-white/[0.14] border border-white/15 hover:border-cyan-300/50 p-5 sm:p-6 transition-all flex flex-col">
                    <div class="h-[2px] w-full bg-gradient-to-r from-amber-400/90 via-cyan-300/45 to-transparent mb-5"></div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-3xl font-black text-amber-300 font-mono leading-none">02</span>
                        <svg class="w-5 h-5 text-cyan-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </div>
                    <h3 class="text-base sm:text-lg font-extrabold text-white leading-snug mb-2">Verifikasi Operator</h3>
                    <p class="text-xs sm:text-sm text-cyan-50/85 leading-relaxed">
                        Tim operator siaga memverifikasi pesanan dan menetapkan armada terdekat.
                    </p>
                </div>

                <!-- Step 03 -->
                <div class="bg-white/[0.08] hover:bg-white/[0.14] border border-white/15 hover:border-cyan-300/50 p-5 sm:p-6 transition-all flex flex-col">
                    <div class="h-[2px] w-full bg-gradient-to-r from-amber-400/90 via-cyan-300/45 to-transparent mb-5"></div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-3xl font-black text-amber-300 font-mono leading-none">03</span>
                        <svg class="w-5 h-5 text-cyan-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                        </svg>
                    </div>
                    <h3 class="text-base sm:text-lg font-extrabold text-white leading-snug mb-2">Armada Meluncur</h3>
                    <p class="text-xs sm:text-sm text-cyan-50/85 leading-relaxed">
                        Pengemudi langsung menuju lokasi dan posisi GPS dapat dipantau real-time.
                    </p>
                </div>

                <!-- Step 04 -->
                <div class="bg-white/[0.08] hover:bg-white/[0.14] border border-white/15 hover:border-cyan-300/50 p-5 sm:p-6 transition-all flex flex-col">
                    <div class="h-[2px] w-full bg-gradient-to-r from-amber-400/90 via-cyan-300/45 to-transparent mb-5"></div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-3xl font-black text-amber-300 font-mono leading-none">04</span>
                        <svg class="w-5 h-5 text-cyan-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-base sm:text-lg font-extrabold text-white leading-snug mb-2">Pertolongan Tiba</h3>
                    <p class="text-xs sm:text-sm text-cyan-50/85 leading-relaxed">
                        Tim relawan melakukan penanganan awal dan evakuasi aman ke ambulans.
                    </p>
                </div>

                <!-- Step 05 -->
                <div class="bg-white/[0.08] hover:bg-white/[0.14] border border-white/15 hover:border-cyan-300/50 p-5 sm:p-6 transition-all flex flex-col">
                    <div class="h-[2px] w-full bg-gradient-to-r from-amber-400/90 via-cyan-300/45 to-transparent mb-5"></div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-3xl font-black text-amber-300 font-mono leading-none">05</span>
                        <svg class="w-5 h-5 text-cyan-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h6m-3-3v6m-2 11v-4a1 1 0 011-1h2a1 1 0 011 1v4h-4z"/>
                        </svg>
                    </div>
                    <h3 class="text-base sm:text-lg font-extrabold text-white leading-snug mb-2">Rujukan ke IGD</h3>
                    <p class="text-xs sm:text-sm text-cyan-50/85 leading-relaxed">
                        Pasien diantar langsung menuju IGD Rumah Sakit rujukan hingga ditangani.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 6. BERGABUNG BERSAMA KAMI / KEMITRAAN (Clean White bg-white)              -->
    <!-- ========================================================================= -->
    <section class="py-14 sm:py-20 lg:py-24 px-5 sm:px-6 lg:px-12 bg-white">
        <div class="max-w-7xl mx-auto">
            <!-- Bagian Atas: Kiri Teks & CTA, Kanan Gallery Slider Bersih -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center mb-14">
                <div class="lg:col-span-5">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="w-8 h-[2px] bg-primary-600 shrink-0"></span>
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-primary-700">Kemitraan &amp; Relawan</span>
                    </div>

                    <h2 class="text-2xl sm:text-3xl lg:text-[2.25rem] font-black text-slate-900 leading-tight tracking-tight mb-4">
                        Jadilah Bagian dari Jaringan Ambulans Siaga
                    </h2>

                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-7">
                        Buka peluang kolaborasi kebaikan dengan bergabung sebagai pengemudi relawan atau mendaftarkan armada ambulans instansi dan masjid Anda dalam sistem dispatch terpadu.
                    </p>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="{{ route('register.supir') }}"
                           class="inline-flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-5 py-3 rounded-lg text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors">
                            <span>Daftar Pengemudi</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>

                        <a href="{{ route('mitra.armada') }}"
                           class="inline-flex items-center justify-center gap-2 border border-slate-300 hover:border-primary-600 text-slate-700 hover:text-primary-700 px-5 py-3 rounded-lg text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors">
                            <span>Mitra Lembaga / Armada</span>
                        </a>
                    </div>
                </div>

                <!-- Gallery Slider Bersih -->
                <div class="lg:col-span-7"
                     x-data="{
                         active: 0,
                         slides: [
                             { src: '{{ asset('images/dokumgsc (27).JPG') }}', caption: 'Tim Relawan & Operasional Lapangan GSC' },
                             { src: '{{ asset('images/dokumgsc (7).JPG') }}', caption: 'Kesiapsiagaan Armada Ambulans Siaga' },
                             { src: '{{ asset('images/mitra.JPG') }}', caption: 'Kolaborasi Lintas Mitra Layanan Kesehatan' },
                             { src: '{{ asset('images/dokumgsc (28).JPG') }}', caption: 'Pelayanan Evakuasi & Kemanusiaan 24 Jam' }
                         ],
                         next() { this.active = (this.active + 1) % this.slides.length; },
                         prev() { this.active = (this.active - 1 + this.slides.length) % this.slides.length; }
                     }">
                    <div class="aspect-[16/10] w-full overflow-hidden border border-slate-200 relative bg-slate-100">
                        <template x-for="(slide, i) in slides" :key="i">
                            <div x-show="active === i"
                                 x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0"
                                 x-transition:enter-end="opacity-100"
                                 class="absolute inset-0">
                                <img :src="slide.src" :alt="slide.caption" class="w-full h-full object-cover">
                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-950/80 via-slate-950/30 to-transparent px-5 py-4">
                                    <p class="text-xs sm:text-sm font-semibold text-white" x-text="slide.caption"></p>
                                </div>
                            </div>
                        </template>

                        <!-- Controls -->
                        <button @click="prev()"
                                type="button"
                                aria-label="Foto Sebelumnya"
                                class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-slate-800 border border-slate-200 flex items-center justify-center transition-colors z-10">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>
                        <button @click="next()"
                                type="button"
                                aria-label="Foto Berikutnya"
                                class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-slate-800 border border-slate-200 flex items-center justify-center transition-colors z-10">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Dots -->
                    <div class="flex items-center justify-between mt-3">
                        <span class="text-xs text-slate-500 font-medium" x-text="'Dokumentasi ' + (active + 1) + ' dari ' + slides.length"></span>
                        <div class="flex items-center gap-1.5">
                            <template x-for="(slide, i) in slides" :key="'gal-dot-'+i">
                                <button @click="active = i"
                                        type="button"
                                        :aria-label="'Pilih foto ' + (i + 1)"
                                        class="h-2 rounded-full transition-all duration-200"
                                        :class="active === i ? 'w-6 bg-primary-600' : 'w-2 bg-slate-300 hover:bg-slate-400'"></button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bagian Bawah: Alur Pendaftaran Pengemudi (Horizontal Stepper Card dengan Garis Penghubung ala Referensi) -->
            <div class="pt-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-8">
                    <div>
                        <div class="flex items-center gap-2 mb-1.5">
                            <span class="w-6 h-[2px] bg-primary-600 shrink-0"></span>
                            <span class="text-[11px] font-bold uppercase tracking-widest text-primary-700">Tahapan Bergabung</span>
                        </div>
                        <h3 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                            Alur Pendaftaran Pengemudi
                        </h3>
                    </div>
                    <a href="{{ route('mitra.pengemudi') }}" class="text-xs font-bold text-primary-700 hover:text-primary-800 transition-colors inline-flex items-center gap-1">
                        <span>Lihat Panduan Lengkap Kemitraan</span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="relative">
                    <!-- Connecting Horizontal Line (Terlihat jelas menghubungkan antar-kartu pada desktop) -->
                    <div class="hidden lg:block absolute top-12 left-6 right-6 h-[3px] bg-primary-600/80 z-0"></div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 sm:gap-6 relative z-10">
                        <!-- 01: Daftar -->
                        <div class="bg-white border border-slate-200/90 hover:border-primary-600 rounded-2xl p-5 sm:p-6 text-center flex flex-col items-center justify-between shadow-2xs hover:shadow-md transition-all duration-300 group">
                            <div class="flex flex-col items-center w-full">
                                <!-- Icon Box -->
                                <div class="w-12 h-12 rounded-2xl bg-primary-50 border border-primary-200/70 text-primary-700 flex items-center justify-center mb-4 group-hover:bg-primary-600 group-hover:text-white group-hover:scale-105 transition-all duration-300 shadow-xs">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </div>

                                <h4 class="text-base font-extrabold text-slate-900 mb-2 leading-snug">
                                    1. Daftar
                                </h4>
                                <p class="text-xs text-slate-600 leading-relaxed mb-4">
                                    Isi formulir pendaftaran dan data diri pengemudi secara online.
                                </p>
                            </div>
                            <a href="{{ route('register.supir') }}" class="text-xs font-bold text-primary-700 hover:text-primary-800 transition-colors inline-flex items-center gap-1 pt-3 border-t border-slate-100 w-full justify-center">
                                <span>Mulai Daftar</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>

                        <!-- 02: Berkas -->
                        <div class="bg-white border border-slate-200/90 hover:border-primary-600 rounded-2xl p-5 sm:p-6 text-center flex flex-col items-center justify-between shadow-2xs hover:shadow-md transition-all duration-300 group">
                            <div class="flex flex-col items-center w-full">
                                <!-- Icon Box -->
                                <div class="w-12 h-12 rounded-2xl bg-primary-50 border border-primary-200/70 text-primary-700 flex items-center justify-center mb-4 group-hover:bg-primary-600 group-hover:text-white group-hover:scale-105 transition-all duration-300 shadow-xs">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>

                                <h4 class="text-base font-extrabold text-slate-900 mb-2 leading-snug">
                                    2. Berkas
                                </h4>
                                <p class="text-xs text-slate-600 leading-relaxed mb-4">
                                    Unggah kelengkapan KTP, SIM aktif, dan informasi kontak darurat.
                                </p>
                            </div>
                            <a href="{{ route('mitra.pengemudi') }}" class="text-xs font-bold text-primary-700 hover:text-primary-800 transition-colors inline-flex items-center gap-1 pt-3 border-t border-slate-100 w-full justify-center">
                                <span>Cek Syarat</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>

                        <!-- 03: Verifikasi -->
                        <div class="bg-white border border-slate-200/90 hover:border-primary-600 rounded-2xl p-5 sm:p-6 text-center flex flex-col items-center justify-between shadow-2xs hover:shadow-md transition-all duration-300 group">
                            <div class="flex flex-col items-center w-full">
                                <!-- Icon Box -->
                                <div class="w-12 h-12 rounded-2xl bg-primary-50 border border-primary-200/70 text-primary-700 flex items-center justify-center mb-4 group-hover:bg-primary-600 group-hover:text-white group-hover:scale-105 transition-all duration-300 shadow-xs">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                </div>

                                <h4 class="text-base font-extrabold text-slate-900 mb-2 leading-snug">
                                    3. Verifikasi
                                </h4>
                                <p class="text-xs text-slate-600 leading-relaxed mb-4">
                                    Tim admin melakukan validasi keaslian dokumen dan profil relawan.
                                </p>
                            </div>
                            <a href="{{ route('mitra.pengemudi') }}" class="text-xs font-bold text-primary-700 hover:text-primary-800 transition-colors inline-flex items-center gap-1 pt-3 border-t border-slate-100 w-full justify-center">
                                <span>Proses Validasi</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>

                        <!-- 04: Pelatihan -->
                        <div class="bg-white border border-slate-200/90 hover:border-primary-600 rounded-2xl p-5 sm:p-6 text-center flex flex-col items-center justify-between shadow-2xs hover:shadow-md transition-all duration-300 group">
                            <div class="flex flex-col items-center w-full">
                                <!-- Icon Box -->
                                <div class="w-12 h-12 rounded-2xl bg-primary-50 border border-primary-200/70 text-primary-700 flex items-center justify-center mb-4 group-hover:bg-primary-600 group-hover:text-white group-hover:scale-105 transition-all duration-300 shadow-xs">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>

                                <h4 class="text-base font-extrabold text-slate-900 mb-2 leading-snug">
                                    4. Pelatihan
                                </h4>
                                <p class="text-xs text-slate-600 leading-relaxed mb-4">
                                    Briefing SOP evakuasi darurat medis dan panduan penggunaan aplikasi.
                                </p>
                            </div>
                            <a href="{{ route('mitra.pengemudi') }}" class="text-xs font-bold text-primary-700 hover:text-primary-800 transition-colors inline-flex items-center gap-1 pt-3 border-t border-slate-100 w-full justify-center">
                                <span>Pelajari SOP</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>

                        <!-- 05: Siap Siaga -->
                        <div class="bg-white border border-slate-200/90 hover:border-primary-600 rounded-2xl p-5 sm:p-6 text-center flex flex-col items-center justify-between shadow-2xs hover:shadow-md transition-all duration-300 group">
                            <div class="flex flex-col items-center w-full">
                                <!-- Icon Box -->
                                <div class="w-12 h-12 rounded-2xl bg-primary-50 border border-primary-200/70 text-primary-700 flex items-center justify-center mb-4 group-hover:bg-primary-600 group-hover:text-white group-hover:scale-105 transition-all duration-300 shadow-xs">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                </div>

                                <h4 class="text-base font-extrabold text-slate-900 mb-2 leading-snug">
                                    5. Siap Siaga
                                </h4>
                                <p class="text-xs text-slate-600 leading-relaxed mb-4">
                                    Akun aktif dan Anda siap menerima penugasan panggilan darurat.
                                </p>
                            </div>
                            <a href="{{ route('login') }}" class="text-xs font-bold text-primary-700 hover:text-primary-800 transition-colors inline-flex items-center gap-1 pt-3 border-t border-slate-100 w-full justify-center">
                                <span>Masuk Portal</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 7. MITRA FASILITAS KESEHATAN (Soft Cool-Teal Tinted Surface #F1F6F7)      -->
    <!-- ========================================================================= -->
    <section id="rumah-sakit"
             class="py-14 sm:py-20 lg:py-24 px-5 sm:px-6 lg:px-12 bg-[#F1F6F7] border-y border-slate-200/80"
             x-data="{
                 scrollTrack: null,
                 init() {
                     this.scrollTrack = this.$refs.sliderTrack;
                 },
                 scrollNext() {
                     if (!this.scrollTrack) return;
                     const maxScroll = this.scrollTrack.scrollWidth - this.scrollTrack.clientWidth;
                     if (this.scrollTrack.scrollLeft >= maxScroll - 20) {
                         this.scrollTrack.scrollTo({ left: 0, behavior: 'smooth' });
                     } else {
                         const amount = this.scrollTrack.clientWidth * 0.85;
                         this.scrollTrack.scrollBy({ left: amount, behavior: 'smooth' });
                     }
                 },
                 scrollPrev() {
                     if (!this.scrollTrack) return;
                     const maxScroll = this.scrollTrack.scrollWidth - this.scrollTrack.clientWidth;
                     if (this.scrollTrack.scrollLeft <= 20) {
                         this.scrollTrack.scrollTo({ left: maxScroll, behavior: 'smooth' });
                     } else {
                         const amount = this.scrollTrack.clientWidth * 0.85;
                         this.scrollTrack.scrollBy({ left: -amount, behavior: 'smooth' });
                     }
                 }
             }">
        <div class="max-w-7xl mx-auto">
            <!-- Header 2-Sisi dengan Tombol Prev/Next di Pojok Kanan -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="w-8 h-[2px] bg-primary-600 shrink-0"></span>
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-primary-700">Fasilitas Kesehatan Rujukan</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl lg:text-[2.25rem] font-black text-slate-900 leading-tight tracking-tight">
                        Mitra Rumah Sakit &amp; IGD 24 Jam
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed mt-2">
                        Jaringan Rumah Sakit dan fasilitas kesehatan rujukan darurat yang terhubung dalam sistem dispatch terpadu.
                    </p>
                </div>

                @if($rumahSakits->count() > 0)
                    <div class="flex items-center gap-2 shrink-0 self-start sm:self-auto">
                        <button @click="scrollPrev()"
                                type="button"
                                aria-label="Geser ke Fasilitas Sebelumnya"
                                class="w-10 h-10 bg-white border border-slate-300 hover:border-primary-600 hover:bg-primary-600 hover:text-white text-slate-700 flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>
                        <button @click="scrollNext()"
                                type="button"
                                aria-label="Geser ke Fasilitas Berikutnya"
                                class="w-10 h-10 bg-white border border-slate-300 hover:border-primary-600 hover:bg-primary-600 hover:text-white text-slate-700 flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                @endif
            </div>

            @if($rumahSakits->count() > 0)
                <div x-ref="sliderTrack"
                     class="flex gap-5 overflow-x-auto scroll-smooth snap-x snap-mandatory pb-2 [scrollbar-width:none] [-ms-overflow-style:none] [&::-webkit-scrollbar]:hidden">
                    @foreach($rumahSakits as $rs)
                        <div class="snap-start shrink-0 w-[85%] sm:w-[calc(50%-10px)] lg:w-[calc(25%-15px)] bg-white border border-slate-200/90 hover:border-primary-600/50 p-5 flex flex-col justify-between h-[215px] transition-colors">
                            <div>
                                <span class="block text-[11px] font-bold uppercase tracking-wider text-primary-700 mb-2">
                                    IGD 24 Jam
                                </span>
                                <h3 class="text-base sm:text-lg font-extrabold text-slate-900 leading-snug line-clamp-2 min-h-[44px] mb-1.5" title="{{ $rs->nama }}">
                                    {{ $rs->nama }}
                                </h3>
                                <p class="text-xs text-slate-600 leading-relaxed line-clamp-2" title="{{ $rs->alamat }}">
                                    {{ $rs->alamat }}
                                </p>
                            </div>

                            <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between gap-2 mt-auto">
                                <span class="text-xs font-bold text-slate-700 flex items-center gap-1.5 truncate">
                                    <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <span class="truncate">{{ $rs->telepon }}</span>
                                </span>

                                <a href="https://www.google.com/maps?q={{ $rs->lat }},{{ $rs->lng }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   title="Buka Peta Google Maps"
                                   class="w-8 h-8 rounded-full bg-slate-50 border border-slate-200 flex items-center justify-center text-primary-700 hover:bg-primary-600 hover:text-white hover:border-primary-600 transition-colors shrink-0">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 8. STATEMENT CARD FAQ (Clean White + Bold Deep Teal Card ala LaBima)      -->
    <!-- ========================================================================= -->
    <section id="faq" class="bg-white py-14 sm:py-20 px-4 sm:px-6 lg:px-12">
        <div class="max-w-7xl mx-auto relative overflow-hidden rounded-statement px-6 py-12 sm:px-10 sm:py-16 lg:px-14 lg:py-16 text-white"
             style="background: linear-gradient(135deg, #077A97 0%, #077A97 70%, #095E70 100%);">
            <!-- Diagonal Architectural Pattern Overlay -->
            <div class="absolute inset-0 pointer-events-none"
                 style="background-image: repeating-linear-gradient(135deg, rgba(255,255,255,0.045) 0px, rgba(255,255,255,0.045) 1px, transparent 1px, transparent 16px);"></div>

            <!-- Left & Right White Edge Notches (Identitas Visual Statement Card ala Referensi LaBima) -->
            <div class="hidden lg:block absolute top-1/2 -translate-y-1/2 -left-3.5 w-7 h-24 bg-white rounded-full pointer-events-none z-10"></div>
            <div class="hidden lg:block absolute top-1/2 -translate-y-1/2 -right-3.5 w-7 h-24 bg-white rounded-full pointer-events-none z-10"></div>

            <div class="relative z-10" x-data="{ activeFaq: 1 }">
                <!-- Centered Header -->
                <div class="text-center max-w-2xl mx-auto">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-white tracking-tight">
                        Pertanyaan Yang Sering Diajukan
                    </h2>
                    <p class="text-xs sm:text-sm text-cyan-50/85 mt-2.5 leading-relaxed">
                        Temukan jawaban cepat terkait layanan darurat, biaya operasional, dan jangkauan armada Ambulans Siaga.
                    </p>
                    <div class="w-14 h-1 bg-amber-400 mx-auto mt-4"></div>
                </div>

                <!-- 2-Column Interactive Accordion -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 sm:gap-4 mt-8 sm:mt-10 items-start">
                    <!-- FAQ 1 -->
                    <div class="bg-white/[0.08] hover:bg-white/[0.12] border border-white/15 transition-colors overflow-hidden">
                        <button @click="activeFaq = (activeFaq === 1 ? null : 1)"
                                type="button"
                                class="w-full px-4 sm:px-5 py-4 flex items-center justify-between gap-3 text-left focus:outline-none">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 bg-white/10 border border-white/15 text-amber-300 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <span class="text-xs sm:text-sm font-bold text-white leading-snug">Apakah layanan Ambulans Siaga ini benar-benar tanpa tarif?</span>
                            </div>
                            <svg class="w-4 h-4 text-cyan-200 shrink-0 transition-transform duration-200"
                                 :class="{ 'rotate-180 text-amber-300': activeFaq === 1 }"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="activeFaq === 1"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-1"
                             style="display: none;">
                            <div class="px-4 sm:px-5 pb-4 pt-1 text-xs sm:text-sm text-cyan-50/90 leading-relaxed border-t border-white/10">
                                Ya, 100% tanpa tarif dan tanpa dipungut biaya apa pun bagi kaum dhuafa dan pasien gawat darurat. Biaya operasional armada ditopang oleh dana kebaikan publik, infaq, dan kemitraan donatur.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="bg-white/[0.08] hover:bg-white/[0.12] border border-white/15 transition-colors overflow-hidden">
                        <button @click="activeFaq = (activeFaq === 2 ? null : 2)"
                                type="button"
                                class="w-full px-4 sm:px-5 py-4 flex items-center justify-between gap-3 text-left focus:outline-none">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 bg-white/10 border border-white/15 text-amber-300 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <span class="text-xs sm:text-sm font-bold text-white leading-snug">Wilayah mana saja yang dijangkau armada ambulans?</span>
                            </div>
                            <svg class="w-4 h-4 text-cyan-200 shrink-0 transition-transform duration-200"
                                 :class="{ 'rotate-180 text-amber-300': activeFaq === 2 }"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="activeFaq === 2"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-1"
                             style="display: none;">
                            <div class="px-4 sm:px-5 pb-4 pt-1 text-xs sm:text-sm text-cyan-50/90 leading-relaxed border-t border-white/10">
                                Layanan menjangkau seluruh zona wilayah operasional terpadu, area perkotaan hingga pelosok perbatasan, serta rujukan antar-kota sesuai koordinasi posko dispatch.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="bg-white/[0.08] hover:bg-white/[0.12] border border-white/15 transition-colors overflow-hidden">
                        <button @click="activeFaq = (activeFaq === 3 ? null : 3)"
                                type="button"
                                class="w-full px-4 sm:px-5 py-4 flex items-center justify-between gap-3 text-left focus:outline-none">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 bg-white/10 border border-white/15 text-amber-300 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </div>
                                <span class="text-xs sm:text-sm font-bold text-white leading-snug">Bagaimana cara memesan ambulans dalam kondisi darurat?</span>
                            </div>
                            <svg class="w-4 h-4 text-cyan-200 shrink-0 transition-transform duration-200"
                                 :class="{ 'rotate-180 text-amber-300': activeFaq === 3 }"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="activeFaq === 3"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-1"
                             style="display: none;">
                            <div class="px-4 sm:px-5 pb-4 pt-1 text-xs sm:text-sm text-cyan-50/90 leading-relaxed border-t border-white/10">
                                Tekan tombol &ldquo;Pesan Ambulans Sekarang&rdquo; lalu isi lokasi dan kondisi pasien, atau langsung hubungi hotline 24 jam kami di {{ $telepon ?? '0812-3456-7890' }} bila sinyal internet terkendala.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="bg-white/[0.08] hover:bg-white/[0.12] border border-white/15 transition-colors overflow-hidden">
                        <button @click="activeFaq = (activeFaq === 4 ? null : 4)"
                                type="button"
                                class="w-full px-4 sm:px-5 py-4 flex items-center justify-between gap-3 text-left focus:outline-none">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 bg-white/10 border border-white/15 text-amber-300 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                    </svg>
                                </div>
                                <span class="text-xs sm:text-sm font-bold text-white leading-snug">Apakah posisi ambulans bisa dilacak secara langsung?</span>
                            </div>
                            <svg class="w-4 h-4 text-cyan-200 shrink-0 transition-transform duration-200"
                                 :class="{ 'rotate-180 text-amber-300': activeFaq === 4 }"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="activeFaq === 4"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-1"
                             style="display: none;">
                            <div class="px-4 sm:px-5 pb-4 pt-1 text-xs sm:text-sm text-cyan-50/90 leading-relaxed border-t border-white/10">
                                Bisa. Setelah operator menugaskan unit armada, Anda memperoleh halaman pelacakan GPS real-time lengkap dengan identitas pengemudi, nomor plat ambulans, dan status perjalanan.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="bg-white/[0.08] hover:bg-white/[0.12] border border-white/15 transition-colors overflow-hidden">
                        <button @click="activeFaq = (activeFaq === 5 ? null : 5)"
                                type="button"
                                class="w-full px-4 sm:px-5 py-4 flex items-center justify-between gap-3 text-left focus:outline-none">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 bg-white/10 border border-white/15 text-amber-300 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h6m-3-3v6m-2 11v-4a1 1 0 011-1h2a1 1 0 011 1v4h-4z"/>
                                    </svg>
                                </div>
                                <span class="text-xs sm:text-sm font-bold text-white leading-snug">Jenis kondisi medis apa saja yang dapat dilayani?</span>
                            </div>
                            <svg class="w-4 h-4 text-cyan-200 shrink-0 transition-transform duration-200"
                                 :class="{ 'rotate-180 text-amber-300': activeFaq === 5 }"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="activeFaq === 5"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-1"
                             style="display: none;">
                            <div class="px-4 sm:px-5 pb-4 pt-1 text-xs sm:text-sm text-cyan-50/90 leading-relaxed border-t border-white/10">
                                Kami melayani evakuasi kecelakaan lalu lintas, kondisi gawat darurat rumah tangga, rujukan IGD rumah sakit, antar-jemput kontrol pasien rentan/dhuafa, serta tanggap bencana.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 6 -->
                    <div class="bg-white/[0.08] hover:bg-white/[0.12] border border-white/15 transition-colors overflow-hidden">
                        <button @click="activeFaq = (activeFaq === 6 ? null : 6)"
                                type="button"
                                class="w-full px-4 sm:px-5 py-4 flex items-center justify-between gap-3 text-left focus:outline-none">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 bg-white/10 border border-white/15 text-amber-300 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    </svg>
                                </div>
                                <span class="text-xs sm:text-sm font-bold text-white leading-snug">Bagaimana cara berdonasi atau bergabung menjadi mitra?</span>
                            </div>
                            <svg class="w-4 h-4 text-cyan-200 shrink-0 transition-transform duration-200"
                                 :class="{ 'rotate-180 text-amber-300': activeFaq === 6 }"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="activeFaq === 6"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-1"
                             style="display: none;">
                            <div class="px-4 sm:px-5 pb-4 pt-1 text-xs sm:text-sm text-cyan-50/90 leading-relaxed border-t border-white/10">
                                Salurkan infaq BBM, oksigen, dan perawatan medis melalui menu Donasi &amp; Infaq. Lembaga, takmir masjid, atau pengemudi relawan dapat mendaftar melalui menu Kemitraan.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-floating-donasi />
    <x-landing-footer />
</div>
