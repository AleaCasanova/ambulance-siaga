<div>
    <!-- ========================================================================= -->
    <!-- 1. DEDICATED HERO SECTION: TENTANG KAMI                                  -->
    <!-- ========================================================================= -->
    <section class="relative pt-20 overflow-hidden bg-[#077A97]">
        <!-- Background Image (Armada & Relawan Kemanusiaan) -->
        <div class="absolute inset-0 z-0 bg-cover bg-center"
             style="background-image: url('{{ asset('images/dokumgsc (26).JPG') }}');">
            <!-- Overlay Transparan untuk Mempertajam Teks -->
            <div class="absolute inset-0 bg-black/25"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/40 to-transparent"></div>
        </div>

        <!-- Hero Content -->
        <div class="max-w-7xl mx-auto px-6 lg:px-12 min-h-[480px] sm:min-h-[520px] lg:min-h-[560px] flex items-center relative z-20 py-14 sm:py-16">
            <div class="max-w-3xl text-left text-white pr-4 lg:pr-12">
                <!-- Editorial Eyebrow -->
                <div class="inline-flex items-center gap-3 mb-4 sm:mb-5">
                    <span class="w-8 h-[2px] bg-amber-400 shrink-0"></span>
                    <span class="text-[11px] sm:text-xs font-bold tracking-[0.2em] uppercase text-white/95 drop-shadow-[0_1px_4px_rgba(0,0,0,0.85)]">
                        Profil &amp; Dedikasi Kemanusiaan
                    </span>
                </div>

                <!-- Big Headline -->
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black leading-tight sm:leading-[1.12] mb-4 sm:mb-6 text-white drop-shadow-[0_3px_6px_rgba(0,0,0,0.85)] tracking-tight">
                    Mengenal Dedikasi &amp; Perjalanan Ambulans Siaga
                </h1>

                <!-- Subtitle -->
                <p class="text-xs sm:text-base lg:text-lg text-slate-100 mb-8 sm:mb-10 max-w-2xl leading-relaxed font-medium drop-shadow-[0_2px_4px_rgba(0,0,0,0.8)]">
                    Ekosistem digital tanggap darurat medis terpadu 24 jam yang menghubungkan armada ambulans lintas-mitra secara cepat, profesional, dan 100% tanpa tarif bagi masyarakat yang membutuhkan.
                </p>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                    <a href="#cerita-kami" 
                       class="inline-flex items-center justify-center gap-2 border-2 border-white text-white hover:bg-white hover:text-primary-600 px-6 sm:px-8 py-3 sm:py-3.5 rounded-lg font-bold text-xs sm:text-sm uppercase tracking-wider transition-all shadow-[0_4px_15px_rgba(0,0,0,0.4)] hover:shadow-xl active:scale-95 bg-black/25 backdrop-blur-xs">
                        <span>Baca Cerita Kami</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                    </a>

                    <a href="tel:{{ preg_replace('/[^0-9]/', '', $telepon ?? '081234567890') }}" 
                       class="inline-flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-5 sm:px-7 py-3 sm:py-3.5 rounded-lg font-bold text-xs sm:text-sm uppercase tracking-wider transition-all shadow-[0_4px_15px_rgba(9,94,112,0.4)] hover:shadow-lg active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>Hotline: {{ $telepon ?? '0812-3456-7890' }}</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 2. BAGIAN 1: SEKILAS TENTANG AMBULANS SIAGA (Clean White bg-white)        -->
    <!-- ========================================================================= -->
    <section id="cerita-kami" class="scroll-mt-24 py-14 sm:py-20 lg:py-24 px-5 sm:px-6 lg:px-12 bg-white">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <!-- Kolom Kiri: Foto Terintegrasi + Dark Quote Strip -->
            <div class="lg:col-span-5">
                <div class="border border-slate-200 overflow-hidden bg-white shadow-xs">
                    <div class="relative w-full aspect-[4/3] overflow-hidden bg-slate-100 group">
                        <img src="{{ asset('images/dokumgsc (26).JPG') }}"
                             alt="Armada & Relawan Ambulans Siaga"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/70 via-transparent to-transparent"></div>
                        <div class="absolute bottom-4 left-4 right-4">
                            <span class="inline-block px-3 py-1 bg-primary-600 text-white font-extrabold text-[10px] uppercase tracking-wider rounded-md shadow-xs">
                                Layanan Medis Tanpa Tarif
                            </span>
                        </div>
                    </div>
                    <div class="bg-[#077A97] text-white p-5 sm:p-6">
                        <blockquote class="border-l-2 border-amber-400 pl-4 text-sm sm:text-base font-medium leading-relaxed text-slate-100">
                            &ldquo;Kecepatan respon dan ketulusan pelayanan adalah komitmen utama setiap armada kami di lapangan.&rdquo;
                        </blockquote>
                        <div class="mt-4 pt-3.5 border-t border-white/10 flex flex-wrap items-center justify-between gap-2 text-xs font-semibold">
                            <span class="text-white font-bold">{{ number_format($totalTerbantu) }}+ Pasien Terbantu</span>
                            <span class="text-cyan-200">{{ $totalAmbulans }} Unit Siaga &bull; {{ number_format($totalRelawan) }}+ Relawan</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Narasi Sejarah & 3 Kartu Keunggulan -->
            <div class="lg:col-span-7">
                <div class="flex items-center gap-3 mb-3">
                    <span class="w-8 h-[2px] bg-primary-600 shrink-0"></span>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-primary-700">Cerita &amp; Komitmen</span>
                </div>

                <h2 class="text-2xl sm:text-3xl lg:text-[2.25rem] font-black text-slate-900 leading-tight tracking-tight mb-4">
                    Sekilas Tentang Ambulans Siaga
                </h2>

                <div class="space-y-4 text-sm sm:text-base text-slate-600 leading-relaxed mb-8">
                    <p>
                        <strong class="text-slate-900 font-bold">Ambulans Siaga</strong> adalah platform tanggap darurat medis dan transportasi ambulans tanpa tarif yang dibangun bersama <strong class="text-slate-900 font-bold">Jaringan Mitra Siaga Kemanusiaan</strong>. Platform ini didirikan untuk menjawab urgensi masyarakat yang kerap terhambat dalam memperoleh evakuasi medis darurat akibat kendala tarif dan keterbatasan informasi armada.
                    </p>
                    <p>
                        {{ $tentang ?? 'Ambulans Siaga adalah platform tanggap darurat terpadu 24 jam yang menghubungkan armada ambulans lintas-mitra untuk melayani evakuasi medis, rujukan, dan gawat darurat secara cepat dan transparan.' }}
                    </p>
                </div>

                <!-- 3 Kartu Pilar Keunggulan Berkontras Tegas -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4 mb-8">
                    <!-- Pilar 1 -->
                    <div class="bg-slate-50/80 border border-slate-200/90 hover:border-primary-600 hover:bg-white rounded-xl p-4 transition-all duration-200 shadow-2xs group">
                        <div class="w-10 h-10 rounded-xl bg-primary-600 text-white flex items-center justify-center mb-3 shadow-xs shadow-primary-600/25 group-hover:scale-105 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h4 class="text-sm font-extrabold text-slate-900 leading-snug">24 Jam Penuh</h4>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Operator dan tim relawan siaga respon tanggap darurat nonstop.</p>
                    </div>

                    <!-- Pilar 2 -->
                    <div class="bg-slate-50/80 border border-slate-200/90 hover:border-primary-600 hover:bg-white rounded-xl p-4 transition-all duration-200 shadow-2xs group">
                        <div class="w-10 h-10 rounded-xl bg-primary-600 text-white flex items-center justify-center mb-3 shadow-xs shadow-primary-600/25 group-hover:scale-105 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <h4 class="text-sm font-extrabold text-slate-900 leading-snug">100% Tanpa Tarif</h4>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Didanai infaq, sedekah &amp; partisipasi publik tanpa memungut tarif.</p>
                    </div>

                    <!-- Pilar 3 -->
                    <div class="bg-slate-50/80 border border-slate-200/90 hover:border-primary-600 hover:bg-white rounded-xl p-4 transition-all duration-200 shadow-2xs group">
                        <div class="w-10 h-10 rounded-xl bg-primary-600 text-white flex items-center justify-center mb-3 shadow-xs shadow-primary-600/25 group-hover:scale-105 transition-transform">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h6m-3-3v6m-2 11v-4a1 1 0 011-1h2a1 1 0 011 1v4h-4z"/></svg>
                        </div>
                        <h4 class="text-sm font-extrabold text-slate-900 leading-snug">Multi-Mitra Faskes</h4>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">Terhubung langsung ke jaringan IGD Rumah Sakit dan relawan lokal.</p>
                    </div>
                </div>

                <a href="#visi-misi"
                   class="inline-flex items-center gap-2.5 bg-primary-600 hover:bg-primary-700 text-white px-6 py-3 rounded-lg text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors shadow-sm shadow-primary-600/25">
                    <span>Pelajari Visi &amp; Misi</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 4. BAGIAN 2: VISI & MISI (Soft Cool-Tint Surface #F1F6F7)                 -->
    <!-- ========================================================================= -->
    <section id="visi-misi" class="scroll-mt-24 py-14 sm:py-20 lg:py-24 px-5 sm:px-6 lg:px-12 bg-[#F1F6F7] border-y border-slate-200/80">
        <div class="max-w-7xl mx-auto">
            <!-- Header Section -->
            <div class="max-w-2xl mb-10 sm:mb-12">
                <div class="flex items-center gap-3 mb-3">
                    <span class="w-8 h-[2px] bg-primary-600 shrink-0"></span>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-primary-700">Arah &amp; Tujuan</span>
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-[2.25rem] font-black text-slate-900 leading-tight tracking-tight">
                    Visi &amp; Misi Ambulans Siaga
                </h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed mt-3">
                    Fondasi nilai dan pedoman operasional kami dalam memberikan pelayanan darurat medis kemanusiaan yang terpercaya bagi masyarakat.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                <!-- Kolom Kiri: VISI UTAMA -->
                <div class="lg:col-span-5 flex">
                    <div class="w-full bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-9 shadow-xs hover:border-primary-600 transition-all duration-300 flex flex-col justify-between relative overflow-hidden group">
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="w-12 h-12 rounded-xl bg-primary-600 text-white flex items-center justify-center mb-6 shadow-sm shadow-primary-600/25">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            </div>
                            <span class="text-xs font-bold uppercase tracking-widest text-primary-700 block mb-2">Visi Utama</span>
                            <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight mb-4">Visi Kami</h3>
                            <blockquote class="border-l-3 border-amber-400 pl-4 text-base sm:text-lg font-bold text-slate-800 leading-relaxed mb-6">
                                &ldquo;Menjadi platform integrasi layanan darurat medis dan transportasi ambulans tanpa tarif terdepan di Indonesia yang handal, cepat, dan inklusif.&rdquo;
                            </blockquote>
                            <div class="mt-auto pt-6 border-t border-slate-100 text-xs sm:text-sm text-slate-500 leading-relaxed font-normal">
                                Memperkuat ketahanan aksesibilitas kesehatan, memastikan ketersediaan armada siaga, serta mewujudkan keadilan sosial bagi dhuafa dalam kondisi kritis medis.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: 3 MISI STRATEGIS -->
                <div class="lg:col-span-7 flex flex-col justify-between gap-4">
                    <!-- Misi 1 -->
                    <div class="bg-white border border-slate-200/90 hover:border-primary-600 rounded-2xl p-5 sm:p-6 shadow-xs transition-all duration-300 flex items-start gap-4 group">
                        <div class="w-11 h-11 rounded-xl bg-primary-50 border border-primary-200/70 text-primary-700 flex items-center justify-center shrink-0 group-hover:bg-primary-600 group-hover:text-white transition-all shadow-2xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-extrabold text-base text-slate-900 group-hover:text-primary-700 transition-colors mb-1">Konektivitas &amp; Integrasi Real-Time</h4>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Menghubungkan masyarakat dengan jaringan armada ambulans dari berbagai mitra, takmir masjid, dan komunitas kemanusiaan secara otomatis melalui teknologi GPS terpadu.
                            </p>
                        </div>
                    </div>

                    <!-- Misi 2 -->
                    <div class="bg-white border border-slate-200/90 hover:border-primary-600 rounded-2xl p-5 sm:p-6 shadow-xs transition-all duration-300 flex items-start gap-4 group">
                        <div class="w-11 h-11 rounded-xl bg-primary-50 border border-primary-200/70 text-primary-700 flex items-center justify-center shrink-0 group-hover:bg-primary-600 group-hover:text-white transition-all shadow-2xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-extrabold text-base text-slate-900 group-hover:text-primary-700 transition-colors mb-1">Efisiensi Respon &amp; Penanganan Cepat</h4>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Mengoptimalkan kecepatan evakuasi darurat melalui manajemen alokasi pengemudi relawan terlatih, koordinasi terstruktur, dan penentuan rute rumah sakit rujukan terdekat.
                            </p>
                        </div>
                    </div>

                    <!-- Misi 3 -->
                    <div class="bg-white border border-slate-200/90 hover:border-primary-600 rounded-2xl p-5 sm:p-6 shadow-xs transition-all duration-300 flex items-start gap-4 group">
                        <div class="w-11 h-11 rounded-xl bg-primary-50 border border-primary-200/70 text-primary-700 flex items-center justify-center shrink-0 group-hover:bg-primary-600 group-hover:text-white transition-all shadow-2xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <h4 class="font-extrabold text-base text-slate-900 group-hover:text-primary-700 transition-colors mb-1">Transparansi Layanan Tanpa Tarif</h4>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Menjamin kepastian layanan evakuasi tanpa memungut tarif bagi kaum dhuafa, dengan tata kelola infaq operasional yang akuntabel dan profesional.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 5. BAGIAN 3: MAKNA FILOSOFI LOGO (Deep Cyan Dark Showcase)                 -->
    <!-- ========================================================================= -->
    <section id="makna-logo" class="scroll-mt-24 relative overflow-hidden py-14 sm:py-20 lg:py-24 px-5 sm:px-6 lg:px-12 text-white"
             style="background: linear-gradient(135deg, #077A97 0%, #077A97 70%, #095E70 100%);">
        <!-- Subtle Diagonal Architectural Pattern Overlay -->
        <div class="absolute inset-0 pointer-events-none"
             style="background-image: repeating-linear-gradient(135deg, rgba(255,255,255,0.04) 0px, rgba(255,255,255,0.04) 1px, transparent 1px, transparent 18px);"></div>

        <div class="max-w-7xl mx-auto relative z-10">
            <!-- Header Bar -->
            <div class="max-w-2xl mb-10 sm:mb-12">
                <div class="flex items-center gap-3 mb-3">
                    <span class="w-8 h-[2px] bg-amber-400 shrink-0"></span>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-amber-300">Identitas Visual</span>
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-[2.25rem] font-black text-white leading-tight tracking-tight">
                    Makna Logo &amp; Simbol Ambulans Siaga
                </h2>
                <p class="text-sm sm:text-base text-cyan-50/85 leading-relaxed mt-3">
                    Setiap elemen grafis dan warna dirancang secara cermat untuk merefleksikan nilai kepedulian, keikhlasan relawan, serta profesionalitas penanganan medis.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <!-- Kolom Kiri: Display Logo Resmi -->
                <div class="lg:col-span-5">
                    <div class="bg-white/[0.08] border border-white/15 rounded-2xl p-8 sm:p-10 flex flex-col items-center justify-center text-center relative overflow-hidden group shadow-xl">
                        <!-- Ambient Glow -->
                        <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(255,255,255,0.1)_0%,transparent_70%)] pointer-events-none"></div>

                        <div class="w-40 h-40 sm:w-48 sm:h-48 rounded-2xl bg-white p-4 flex items-center justify-center shadow-lg border border-white/30 group-hover:scale-105 transition-transform duration-500 mb-6">
                            <img src="{{ asset('images/logo_ambulansiaga.png') }}" alt="Logo Resmi Ambulans Siaga" class="w-full h-full object-contain">
                        </div>

                        <h3 class="text-xl sm:text-2xl font-black text-white tracking-wider uppercase">Ambulans Siaga</h3>
                        <span class="text-xs font-bold text-cyan-200 uppercase tracking-widest mt-1">Layanan Darurat &bull; Multi-Mitra</span>
                        <div class="mt-4 pt-3.5 border-t border-white/10 text-xs text-cyan-100/75">
                            Jaringan Kemitraan Ambulans Siaga
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: 4 Kartu Filosofi Simbol (Clean White Cards) -->
                <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                    <!-- Simbol 1: Deep Cyan (Lingkaran Warna) -->
                    <div class="bg-white rounded-xl p-6 shadow-md border border-slate-100 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="w-6 h-6 rounded-full ring-2 ring-primary-100 shadow-2xs mb-3.5" style="background-color: #077A97;"></div>
                            <h4 class="font-extrabold text-base sm:text-[17px] text-slate-900 tracking-tight mb-2">Cyan / Deep Teal</h4>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Melambangkan keandalan, profesionalitas, ketenangan dalam situasi krisis, serta adopsi teknologi digital dalam koordinasi dispatch.
                            </p>
                        </div>
                    </div>

                    <!-- Simbol 2: Putih Bersih (Lingkaran Warna) -->
                    <div class="bg-white rounded-xl p-6 shadow-md border border-slate-100 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="w-6 h-6 rounded-full bg-white border border-slate-300 ring-2 ring-slate-100 shadow-2xs mb-3.5"></div>
                            <h4 class="font-extrabold text-base sm:text-[17px] text-slate-900 tracking-tight mb-2">Putih Bersih</h4>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Mencerminkan kemurnian niat, ketulusan pengabdian relawan, standar higienitas medis, dan ketegasan layanan tanpa tarif.
                            </p>
                        </div>
                    </div>

                    <!-- Simbol 3: Cross / Plus -->
                    <div class="bg-white rounded-xl p-6 shadow-md border border-slate-100 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-xl bg-red-50 border border-red-100 text-red-600 flex items-center justify-center shrink-0 mb-4">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M10 4a1 1 0 011-1h2a1 1 0 011 1v5h5a1 1 0 011 1v2a1 1 0 01-1 1h-5v5a1 1 0 01-1 1h-2a1 1 0 01-1-1v-5H5a1 1 0 01-1-1v-2a1 1 0 011-1h5V4z"/>
                                </svg>
                            </div>
                            <h4 class="font-extrabold text-base sm:text-[17px] text-slate-900 tracking-tight mb-2">Palang Medis (+)</h4>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Simbol pertolongan pertama kedaruratan kesehatan yang berpusat pada keselamatan nyawa pasien dan evakuasi rujukan IGD.
                            </p>
                        </div>
                    </div>

                    <!-- Simbol 4: Armada Kendaraan -->
                    <div class="bg-white rounded-xl p-6 shadow-md border border-slate-100 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="w-10 h-10 rounded-xl bg-primary-50 border border-primary-100 text-primary-700 flex items-center justify-center shrink-0 mb-4">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1 .4-1 1v10c0 .6.4 1 1 1h2m0 0a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h4m-2-2v4"/>
                                </svg>
                            </div>
                            <h4 class="font-extrabold text-base sm:text-[17px] text-slate-900 tracking-tight mb-2">Armada Siaga</h4>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                Menggambarkan mobilitas armada yang selalu bersiaga 24 jam penuh menjangkau gang pemukiman hingga perbatasan wilayah.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 6. BAGIAN 4: PUSAT KOORDINASI & SEKRETARIAT (Clean White bg-white)        -->
    <!-- ========================================================================= -->
    <section id="koordinasi" class="scroll-mt-24 py-14 sm:py-20 lg:py-24 px-5 sm:px-6 lg:px-12 bg-white">
        <div class="max-w-7xl mx-auto">
            <!-- Header 2-Sisi -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10 sm:mb-12">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="w-8 h-[2px] bg-primary-600 shrink-0"></span>
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-primary-700">Layanan Resmi &amp; Posko</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl lg:text-[2.25rem] font-black text-slate-900 leading-tight tracking-tight">
                        Pusat Koordinasi &amp; Sekretariat
                    </h2>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed mt-3">
                        Hubungi kantor posko kami untuk kebutuhan evakuasi medis darurat, pendaftaran armada mitra, atau informasi program sosial kemanusiaan.
                    </p>
                </div>

                <a href="tel:{{ preg_replace('/[^0-9]/', '', $telepon) }}"
                   class="inline-flex items-center justify-center gap-2.5 bg-primary-600 hover:bg-primary-700 text-white px-6 py-3.5 rounded-lg text-xs sm:text-sm font-bold uppercase tracking-wider transition-colors shrink-0 self-start md:self-auto shadow-sm shadow-primary-600/25">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>Hubungi Hotline 24 Jam</span>
                </a>
            </div>

            <!-- 3 Kartu Informasi Kontak Berdiri Sendiri -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Card 1: Alamat Kantor Posko -->
                <div class="bg-slate-50/80 border border-slate-200/90 hover:border-primary-600 hover:bg-white rounded-2xl p-6 sm:p-7 shadow-xs hover:shadow-sm transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-primary-600 text-white flex items-center justify-center mb-5 shadow-sm shadow-primary-600/25 group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <span class="text-[11px] font-bold text-primary-700 uppercase tracking-wider block mb-1.5">Sekretariat Posko</span>
                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900 leading-snug mb-2">Kantor Pengendali Operasional</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $alamat }}</p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200 flex items-center justify-between text-xs font-semibold text-slate-500">
                        <span class="text-slate-600">Wilayah Layanan Kemitraan</span>
                        <span class="text-emerald-700 font-bold">Buka 24 Jam</span>
                    </div>
                </div>

                <!-- Card 2: Hotline Telepon Darurat -->
                <div class="bg-slate-50/80 border border-slate-200/90 hover:border-primary-600 hover:bg-white rounded-2xl p-6 sm:p-7 shadow-xs hover:shadow-sm transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-primary-600 text-white flex items-center justify-center mb-5 shadow-sm shadow-primary-600/25 group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <span class="text-[11px] font-bold text-primary-700 uppercase tracking-wider block mb-1.5">Hotline Darurat</span>
                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900 leading-snug mb-2">Telepon Siaga 24 Jam</h3>
                        <a href="tel:{{ preg_replace('/[^0-9]/', '', $telepon) }}" class="text-base sm:text-lg font-black text-primary-700 hover:text-primary-800 transition-colors block leading-relaxed">
                            {{ $telepon }}
                        </a>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200 flex items-center justify-between text-xs font-semibold text-slate-500">
                        <span class="text-slate-600">Respon Panggilan</span>
                        <span class="text-emerald-700 font-bold">&le; 3 Menit</span>
                    </div>
                </div>

                <!-- Card 3: Email Resmi Lembaga -->
                <div class="bg-slate-50/80 border border-slate-200/90 hover:border-primary-600 hover:bg-white rounded-2xl p-6 sm:p-7 shadow-xs hover:shadow-sm transition-all duration-300 flex flex-col justify-between group">
                    <div>
                        <div class="w-12 h-12 rounded-xl bg-primary-600 text-white flex items-center justify-center mb-5 shadow-sm shadow-primary-600/25 group-hover:scale-105 transition-transform">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <span class="text-[11px] font-bold text-primary-700 uppercase tracking-wider block mb-1.5">Persuratan &amp; Kerjasama</span>
                        <h3 class="text-base sm:text-lg font-extrabold text-slate-900 leading-snug mb-2">Email Resmi Lembaga</h3>
                        <a href="mailto:{{ $email }}" class="text-sm sm:text-base font-bold text-primary-700 hover:text-primary-800 transition-colors block break-all leading-relaxed">
                            {{ $email }}
                        </a>
                    </div>
                    <div class="mt-6 pt-4 border-t border-slate-200 flex items-center justify-between text-xs font-semibold text-slate-500">
                        <span class="text-slate-600">Layanan Administrasi</span>
                        <span class="text-slate-600 font-medium">08.00 – 16.00 WIB</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-floating-donasi />
    <x-landing-footer />
</div>
