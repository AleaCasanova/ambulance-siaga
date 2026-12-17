<div>
    <!-- ========================================================================= -->
    <!-- 1. HERO SECTION (Proporsi & Overlay Seragam dengan Menu Lain)            -->
    <!-- ========================================================================= -->
    <section class="relative pt-20 overflow-hidden bg-[#077A97]">
        <div class="absolute inset-0 z-0 bg-cover bg-center"
             style="background-image: url('{{ asset('images/dokumgsc (27).JPG') }}');">
            <div class="absolute inset-0 bg-black/25"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-black/75 via-black/40 to-transparent"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 lg:px-12 min-h-[460px] sm:min-h-[500px] lg:min-h-[540px] flex items-center relative z-20 py-14 sm:py-16">
            <div class="max-w-3xl text-left text-white pr-4 lg:pr-12">
                <!-- Editorial Eyebrow -->
                <div class="inline-flex items-center gap-3 mb-4 sm:mb-5">
                    <span class="w-8 h-[2px] bg-amber-400 shrink-0"></span>
                    <span class="text-[11px] sm:text-xs font-bold tracking-[0.2em] uppercase text-white/95 drop-shadow-[0_1px_4px_rgba(0,0,0,0.85)]">
                        Transparansi Kualitas &amp; Testimoni Publik
                    </span>
                </div>

                <!-- Big Headline -->
                <h1 class="text-3xl sm:text-5xl lg:text-[60px] font-black leading-[1.15] mb-4 text-white drop-shadow-[0_3px_6px_rgba(0,0,0,0.85)] tracking-[-0.03em]">
                    Ulasan &amp; Rating Layanan Masyarakat
                </h1>

                <!-- Subtitle -->
                <p class="text-xs sm:text-base lg:text-lg text-slate-100 mb-8 max-w-2xl leading-relaxed font-medium drop-shadow-[0_2px_4px_rgba(0,0,0,0.8)]">
                    Baca pengalaman nyata pasien, keluarga, dan donatur terhadap respons armada Ambulans Siaga beserta tanggapan resmi langsung dari tim Admin kami.
                </p>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                    <a href="#tulis-ulasan"
                       class="inline-flex items-center justify-center bg-[#077A97] hover:bg-[#095E70] text-white px-6 sm:px-8 py-3 sm:py-3.5 rounded-[5px] font-bold text-xs sm:text-sm uppercase tracking-[0.05em] transition-colors shadow-lg">
                        Tulis Ulasan Anda
                    </a>

                    <a href="#daftar-ulasan"
                       class="inline-flex items-center justify-center border-2 border-white text-white hover:bg-white hover:text-[#095E70] px-6 sm:px-7 py-3 sm:py-3.5 rounded-[5px] font-bold text-xs sm:text-sm uppercase tracking-[0.05em] transition-colors bg-black/25 backdrop-blur-xs">
                        Lihat Semua Ulasan
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 2. RINGKASAN RATING ALA PLAY STORE & DAFTAR ULASAN (White Background)     -->
    <!-- ========================================================================= -->
    <section id="daftar-ulasan" class="bg-white py-14 sm:py-20 px-4 sm:px-6 lg:px-12 scroll-mt-20">
        <div class="max-w-7xl mx-auto">

            <!-- Section Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 pb-6 border-b border-slate-200">
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <span class="w-8 h-[2px] bg-[#077A97] shrink-0"></span>
                        <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#077A97]">Rating &amp; Penilaian</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl lg:text-[36px] font-black text-[#0F172A] tracking-[-0.025em] leading-[1.2]">
                        Indeks Kepuasan Layanan
                    </h2>
                    <p class="text-xs sm:text-sm text-[#475569] mt-1.5 max-w-xl leading-relaxed">
                        Setiap ulasan pasien dan masyarakat membantu kami menjaga kecepatan respons serta ketulusan pelayanan di lapangan.
                    </p>
                </div>

                <a href="#tulis-ulasan"
                   class="self-start md:self-auto inline-flex items-center justify-center bg-white hover:bg-[#EDF6F8] text-[#095E70] border-[1.5px] border-[#077A97] px-5 py-2.5 rounded-[5px] font-bold text-xs uppercase tracking-[0.05em] transition-colors">
                    Kirim Ulasan Baru &rarr;
                </a>
            </div>

            <!-- Play Store Rating Summary Card -->
            <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-[5px] p-6 sm:p-8 mb-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <!-- Kiri: Skor Besar & Bintang -->
                    <div class="lg:col-span-4 flex flex-col items-start lg:border-r lg:border-[#E2E8F0] lg:pr-8">
                        <div class="flex items-baseline gap-2">
                            <span class="text-5xl sm:text-6xl font-black text-[#0F172A] tracking-tight leading-none">
                                {{ number_format($averageRating, 1) }}
                            </span>
                            <span class="text-base font-bold text-[#64748B]">/ 5.0</span>
                        </div>

                        <div class="flex items-center gap-1 text-amber-400 my-3">
                            @for($s = 1; $s <= 5; $s++)
                                <svg class="w-5 h-5 {{ $s <= round($averageRating) ? 'text-amber-400' : 'text-slate-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>

                        <p class="text-xs sm:text-sm font-semibold text-[#334155]">
                            Berdasarkan <strong class="text-[#0F172A]">{{ number_format($totalReviews) }}</strong> ulasan masyarakat
                        </p>
                        <p class="text-xs font-semibold text-[#077A97] mt-1">
                            {{ number_format($repliedCount) }} ulasan telah ditanggapi Admin
                        </p>
                    </div>

                    <!-- Kanan: 5 Bar Distribusi Bintang ala Play Store -->
                    <div class="lg:col-span-8 space-y-2.5">
                        @foreach($ratingBreakdown as $star => $info)
                            <div class="flex items-center gap-3 text-xs sm:text-sm">
                                <button type="button"
                                        wire:click="setRatingFilter('{{ $star >= 4 ? (string) $star : 'low' }}')"
                                        class="w-10 font-bold text-[#334155] hover:text-[#077A97] text-left shrink-0 cursor-pointer">
                                    {{ $star }} ★
                                </button>
                                <div class="flex-1 h-2.5 bg-[#E2E8F0] rounded-[5px] overflow-hidden">
                                    <div class="h-full bg-[#077A97] rounded-[5px] transition-all duration-300"
                                         style="width: {{ $info['percent'] }}%"></div>
                                </div>
                                <span class="w-12 text-right font-mono text-xs font-bold text-[#475569] shrink-0">
                                    {{ $info['count'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Filter & Sorting Bar ala Play Store (Collapsible agar Rapi di Mobile & Desktop) -->
            @php
                $activeFilterCount = ($ratingFilter !== 'all' ? 1 : 0) + ($statusFilter !== 'all' ? 1 : 0);
            @endphp
            <div x-data="{ showFilters: false }" class="mb-8 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <!-- Tombol Toggle Filter -->
                    <div class="flex items-center gap-2.5">
                        <button type="button"
                                @click="showFilters = !showFilters"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-[5px] text-xs font-bold uppercase tracking-[0.05em] border transition-colors cursor-pointer"
                                :class="showFilters || {{ $activeFilterCount > 0 ? 'true' : 'false' }} ? 'bg-[#077A97] text-white border-[#077A97]' : 'bg-white text-[#334155] border-[#CBD5E1] hover:bg-[#EDF6F8] hover:border-[#077A97]'">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                            </svg>
                            <span>Filter Ulasan{{ $activeFilterCount > 0 ? ' (' . $activeFilterCount . ')' : '' }}</span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="showFilters ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        @if($activeFilterCount > 0)
                            <button type="button"
                                    wire:click="setRatingFilter('all'); setStatusFilter('all')"
                                    class="text-xs font-bold text-[#095E70] hover:text-[#077A97] underline underline-offset-2 cursor-pointer">
                                Reset Filter
                            </button>
                        @endif
                    </div>

                    <!-- Sort Dropdown -->
                    <div class="flex items-center gap-2 shrink-0 ml-auto">
                        <label for="sortBy" class="hidden sm:inline text-[11px] font-bold uppercase tracking-[0.05em] text-[#64748B]">Urutkan:</label>
                        <select id="sortBy" wire:model.live="sortBy"
                                class="px-3.5 py-2.5 rounded-[5px] border border-[#CBD5E1] bg-white text-xs sm:text-sm font-semibold text-[#0F172A] focus:border-[#077A97] focus:ring-2 focus:ring-[#077A97]/20">
                            <option value="latest">Terbaru</option>
                            <option value="highest">Rating Tertinggi</option>
                            <option value="lowest">Rating Terendah</option>
                        </select>
                    </div>
                </div>

                <!-- Panel Filter Tersembunyi (Muncul Saat Tombol Filter Diklik) -->
                <div x-show="showFilters"
                     x-transition.opacity.duration.150ms
                     style="display: none;"
                     class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-[5px] p-4 sm:p-5 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <span class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#64748B] mb-2">Filter Bintang</span>
                            <div class="grid grid-cols-2 sm:flex sm:flex-wrap gap-2">
                                @foreach([
                                    'all' => 'Semua Bintang',
                                    '5' => '5 Bintang',
                                    '4' => '4 Bintang',
                                    'low' => '1–3 Bintang',
                                ] as $key => $label)
                                    <button type="button"
                                            wire:click="setRatingFilter('{{ $key }}')"
                                            class="px-3 py-2 rounded-[5px] text-xs font-bold uppercase tracking-[0.05em] border transition-colors cursor-pointer {{ $ratingFilter === $key ? 'bg-[#077A97] text-white border-[#077A97]' : 'bg-white text-[#334155] border-[#CBD5E1] hover:bg-[#EDF6F8] hover:border-[#077A97]' }}">
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <span class="block text-[11px] font-bold uppercase tracking-[0.05em] text-[#64748B] mb-2">Filter Tanggapan</span>
                            <div class="grid grid-cols-2 sm:flex sm:flex-wrap gap-2">
                                @foreach([
                                    'all' => 'Semua Ulasan',
                                    'replied' => 'Sudah Dibalas Admin',
                                    'unreplied' => 'Belum Dibalas',
                                ] as $sKey => $sLabel)
                                    <button type="button"
                                            wire:click="setStatusFilter('{{ $sKey }}')"
                                            class="px-3 py-2 rounded-[5px] text-xs font-bold uppercase tracking-[0.05em] border transition-colors cursor-pointer {{ $statusFilter === $sKey ? 'bg-[#077A97] text-white border-[#077A97]' : 'bg-white text-[#334155] border-[#CBD5E1] hover:bg-[#EDF6F8] hover:border-[#077A97]' }}">
                                        {{ $sLabel }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grid Kartu Ulasan ala Google Play Store -->
            @if($reviews->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($reviews as $review)
                        <article class="bg-white border border-[#E2E8F0] rounded-[5px] p-6 flex flex-col justify-between transition-colors hover:border-[#78B7C6]">
                            <div>
                                <!-- Header Pengulas -->
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="w-10 h-10 rounded-full bg-[#EDF6F8] border border-[#D4EAEF] text-[#077A97] font-black text-sm flex items-center justify-center shrink-0 uppercase">
                                        {{ mb_substr(trim($review->nama_tampil), 0, 1) }}
                                    </div>
                                    <div class="min-w-0">
                                        <h3 class="text-sm sm:text-base font-extrabold text-[#0F172A] truncate">
                                            {{ $review->nama_tampil }}
                                        </h3>
                                        <p class="text-xs font-semibold text-[#077A97] truncate">
                                            {{ $review->peran_tampil }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Bintang & Tanggal (Gaya Play Store) -->
                                <div class="flex items-center gap-2.5 mb-3">
                                    <div class="flex items-center gap-0.5 text-amber-400">
                                        @for($s = 1; $s <= 5; $s++)
                                            <svg class="w-3.5 h-3.5 {{ $s <= (int) $review->skor ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                    <span class="text-[11px] font-medium text-[#64748B]">
                                        {{ $review->created_at ? $review->created_at->translatedFormat('d M Y') : '' }}
                                    </span>
                                </div>

                                <!-- Isi Ulasan -->
                                <p class="text-xs sm:text-sm text-[#334155] leading-relaxed mb-4">
                                    {{ $review->ulasan }}
                                </p>
                            </div>

                            <!-- Balasan Resmi Admin (Gaya Developer Reply di Play Store) -->
                            @if(!empty($review->admin_reply))
                                <div class="mt-2 p-3.5 rounded-[5px] bg-[#EDF6F8] border border-[#D4EAEF] border-l-[3px] border-l-[#077A97]">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#095E70]">
                                            Admin Ambulans Siaga
                                        </span>
                                        @if($review->replied_at)
                                            <span class="text-[10px] font-semibold text-[#64748B]">
                                                {{ $review->replied_at->translatedFormat('d M Y') }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-[#334155] leading-relaxed">
                                        {{ $review->admin_reply }}
                                    </p>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>

                @if($showAll && $reviews->hasPages())
                    <div class="mt-8">
                        {{ $reviews->links() }}
                    </div>
                @endif

                @if($filteredTotal > 3)
                    <div class="mt-8 text-center">
                        <button type="button"
                                wire:click="toggleShowAll"
                                class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-[5px] bg-white hover:bg-[#EDF6F8] text-[#095E70] border-[1.5px] border-[#077A97] font-bold text-xs sm:text-sm uppercase tracking-[0.05em] transition-colors cursor-pointer">
                            @if($showAll)
                                <span>Tampilkan Lebih Sedikit (3 Terbaru)</span>
                            @else
                                <span>Lihat Semua Ulasan ({{ $filteredTotal }})</span>
                            @endif
                        </button>
                    </div>
                @endif
            @else
                <div class="py-14 text-center bg-[#F8FAFC] border border-[#E2E8F0] rounded-[5px] px-6">
                    <h3 class="text-lg font-extrabold text-[#0F172A] mb-1.5">Belum Ada Ulasan pada Filter Ini</h3>
                    <p class="text-xs sm:text-sm text-[#475569] mb-5">Coba ubah filter di atas atau jadilah yang pertama menuliskan ulasan.</p>
                    <button type="button"
                            wire:click="setRatingFilter('all'); setStatusFilter('all')"
                            class="px-5 py-2.5 rounded-[5px] bg-[#077A97] hover:bg-[#095E70] text-white text-xs font-bold uppercase tracking-[0.05em] transition-colors cursor-pointer">
                        Tampilkan Semua Ulasan
                    </button>
                </div>
            @endif
        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 3. FORMULIR KIRIM ULASAN PUBLIK (#F1F6F7 Alternating Section)             -->
    <!-- ========================================================================= -->
    <section id="tulis-ulasan" class="bg-[#F1F6F7] py-14 sm:py-20 px-4 sm:px-6 lg:px-12 border-t border-[#E2E8F0] scroll-mt-20">
        <div class="max-w-3xl mx-auto">
            <div class="text-center mb-8">
                <div class="flex items-center justify-center gap-3 mb-2.5">
                    <span class="w-8 h-[2px] bg-[#077A97] shrink-0"></span>
                    <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.2em] text-[#077A97]">Umpan Balik Publik</span>
                    <span class="w-8 h-[2px] bg-[#077A97] shrink-0"></span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-[#0F172A] tracking-[-0.025em] leading-[1.2]">
                    Bagikan Pengalaman atau Doa Anda
                </h2>
                <p class="text-xs sm:text-sm text-[#475569] mt-2 max-w-xl mx-auto leading-relaxed">
                    Ulasan yang dikirim akan langsung tampil dan dapat ditanggapi oleh Admin. Demi kenyamanan bersama, tautan/URL dan spam otomatis dibatasi oleh sistem.
                </p>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-[5px] p-6 sm:p-8 shadow-xs">
                @if($feedbackSuccessMessage)
                    <div class="mb-6 p-4 rounded-[5px] bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-bold"
                         x-data="{ show: true }" x-show="show" x-transition>
                        {{ $feedbackSuccessMessage }}
                    </div>
                @endif

                <form wire:submit.prevent="kirimUlasan" class="space-y-5">
                    <!-- Honeypot anti-bot (tersembunyi dari manusia) -->
                    <div class="hidden" aria-hidden="true">
                        <label for="feedbackWebsite">Website</label>
                        <input id="feedbackWebsite" type="text" wire:model="feedbackWebsite" tabindex="-1" autocomplete="off">
                    </div>

                    <!-- Pemilih Bintang Interaktif -->
                    <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-[5px] p-4 sm:p-5 text-center"
                         x-data="{
                             hoverRating: 0,
                             labels: {
                                 1: '1 / 5 — Perlu Banyak Perbaikan',
                                 2: '2 / 5 — Kurang Memuaskan',
                                 3: '3 / 5 — Cukup Baik',
                                 4: '4 / 5 — Puas & Membantu',
                                 5: '5 / 5 — Sangat Puas & Profesional'
                             }
                         }">
                        <label class="block text-[11px] sm:text-xs font-bold text-[#334155] uppercase tracking-[0.05em] mb-2">
                            Beri Rating Pelayanan <span class="text-red-600">*</span>
                        </label>

                        <div class="flex items-center justify-center gap-2 my-1.5" @mouseleave="hoverRating = 0">
                            @for($i = 1; $i <= 5; $i++)
                                <button type="button"
                                        @mouseenter="hoverRating = {{ $i }}"
                                        wire:click="$set('feedbackSkor', {{ $i }})"
                                        class="p-1 transition-transform hover:scale-110 cursor-pointer focus:outline-none"
                                        aria-label="Beri rating {{ $i }} bintang">
                                    <svg class="w-8 h-8 transition-colors"
                                         :class="(hoverRating ? hoverRating >= {{ $i }} : {{ $feedbackSkor }} >= {{ $i }}) ? 'text-amber-400' : 'text-slate-300'"
                                         fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                    </svg>
                                </button>
                            @endfor
                        </div>

                        <p class="text-xs font-bold text-[#095E70] mt-1" x-text="labels[hoverRating || {{ $feedbackSkor }}]"></p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] sm:text-xs font-bold text-[#334155] uppercase tracking-[0.05em] mb-1.5">
                                Nama Lengkap / Inisial <span class="text-red-600">*</span>
                            </label>
                            <input type="text" wire:model="feedbackNama" placeholder="Contoh: Ibu Rina / Hamba Allah"
                                   class="w-full px-3.5 py-2.5 rounded-[5px] border border-[#CBD5E1] bg-[#F8FAFC] focus:bg-white focus:border-[#077A97] focus:ring-2 focus:ring-[#077A97]/20 text-xs sm:text-sm text-[#0F172A]">
                            @error('feedbackNama') <span class="text-xs text-red-600 font-semibold block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-[11px] sm:text-xs font-bold text-[#334155] uppercase tracking-[0.05em] mb-1.5">
                                Status / Peran <span class="text-red-600">*</span>
                            </label>
                            <select wire:model="feedbackPeran"
                                    class="w-full px-3.5 py-2.5 rounded-[5px] border border-[#CBD5E1] bg-[#F8FAFC] focus:bg-white focus:border-[#077A97] focus:ring-2 focus:ring-[#077A97]/20 text-xs sm:text-sm font-semibold text-[#0F172A]">
                                <option value="Keluarga Pasien">Keluarga Pasien</option>
                                <option value="Pasien">Pasien</option>
                                <option value="Donatur">Donatur</option>
                                <option value="Relawan Medis">Relawan Medis</option>
                                <option value="Masyarakat Umum">Masyarakat Umum</option>
                            </select>
                            @error('feedbackPeran') <span class="text-xs text-red-600 font-semibold block mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] sm:text-xs font-bold text-[#334155] uppercase tracking-[0.05em] mb-1.5">
                            Kota / Domisili <span class="text-[#94A3B8] font-normal normal-case">(Opsional)</span>
                        </label>
                        <input type="text" wire:model="feedbackLokasi" placeholder="Contoh: Cilacap Tengah"
                               class="w-full px-3.5 py-2.5 rounded-[5px] border border-[#CBD5E1] bg-[#F8FAFC] focus:bg-white focus:border-[#077A97] focus:ring-2 focus:ring-[#077A97]/20 text-xs sm:text-sm text-[#0F172A]">
                    </div>

                    <div>
                        <label class="block text-[11px] sm:text-xs font-bold text-[#334155] uppercase tracking-[0.05em] mb-1.5">
                            Ulasan Pelayanan <span class="text-red-600">*</span>
                        </label>
                        <textarea wire:model="feedbackPesan" rows="4"
                                  placeholder="Ceritakan pengalaman Anda menggunakan layanan Ambulans Siaga atau tuliskan doa kebaikan bagi tim relawan..."
                                  class="w-full px-3.5 py-2.5 rounded-[5px] border border-[#CBD5E1] bg-[#F8FAFC] focus:bg-white focus:border-[#077A97] focus:ring-2 focus:ring-[#077A97]/20 text-xs sm:text-sm text-[#0F172A] leading-relaxed"></textarea>
                        @error('feedbackPesan') <span class="text-xs text-red-600 font-semibold block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-1 flex justify-end">
                        <button type="submit"
                                class="w-full sm:w-auto px-7 py-3 rounded-[5px] bg-[#077A97] hover:bg-[#095E70] text-white font-bold text-xs sm:text-sm uppercase tracking-[0.05em] transition-colors cursor-pointer">
                            Kirim Ulasan Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <x-landing-footer />
</div>
