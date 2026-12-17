@props(['showCta' => null])

@php
    $user = auth()->user();
    $displayCta = $showCta ?? (request()->routeIs('home') || request()->is('/'));
    $orgName = \App\Models\SettingAplikasi::getVal('nama_organisasi', 'Ambulans Siaga');
    $alamat = \App\Models\SettingAplikasi::getVal('alamat_kantor', 'Jl. Kemanusiaan No. 99, Wilayah Layanan Terpadu');
    $telepon = \App\Models\SettingAplikasi::getVal('telepon_darurat', '0812-3456-7890');
    $email = \App\Models\SettingAplikasi::getVal('email_organisasi', 'info@ambulansiaga.org');
    $lat = \App\Models\SettingAplikasi::getVal('default_lat', '-7.7188');
    $lng = \App\Models\SettingAplikasi::getVal('default_lng', '109.0159');

    $cleanPhone = preg_replace('/[^0-9]/', '', $telepon);
    $mapDirectionsUrl = "https://www.google.com/maps/dir/?api=1&destination={$lat},{$lng}";
    $mapEmbedUrl = "https://www.google.com/maps?q={$lat},{$lng}&hl=id&z=14&output=embed";

    // Navigasi Layanan terstruktur
    $navLinks = [
        ['url' => route('home'), 'label' => 'Beranda'],
        ['url' => route('masyarakat.info'), 'label' => 'Tentang Kami'],
        ['url' => route('masyarakat.order.create'), 'label' => 'Pesan Ambulans'],
        ['url' => route('donasi'), 'label' => 'Donasi & Infaq'],
        ['url' => route('ulasan'), 'label' => 'Ulasan'],
        ['url' => route('mitra.pengemudi'), 'label' => 'Mitra Driver'],
        ['url' => route('mitra.armada'), 'label' => 'Mitra Lembaga'],
    ];

    if ($user) {
        if ($user->hasRole('masyarakat') || !$user->role_id) {
            $navLinks = [
                ['url' => route('masyarakat.dashboard'), 'label' => 'Beranda Warga'],
                ['url' => route('masyarakat.order.create'), 'label' => 'Pesan Ambulans'],
                ['url' => route('masyarakat.orders.index'), 'label' => 'Riwayat Pesanan'],
                ['url' => route('donasi'), 'label' => 'Donasi Operasional'],
                ['url' => route('ulasan'), 'label' => 'Ulasan Layanan'],
                ['url' => route('masyarakat.info'), 'label' => 'Tentang Kami'],
                ['url' => route('profile.edit'), 'label' => 'Profil Saya'],
            ];
        } elseif ($user->isSupir()) {
            $navLinks = [
                ['url' => route('supir.dashboard'), 'label' => 'Dashboard Supir'],
                ['url' => route('supir.tugas.index'), 'label' => 'Daftar Tugas'],
                ['url' => route('supir.perjalanan.aktif'), 'label' => 'Perjalanan Aktif'],
                ['url' => route('supir.riwayat.index'), 'label' => 'Riwayat Tugas'],
                ['url' => route('profile.edit'), 'label' => 'Profil Pengemudi'],
            ];
        } elseif ($user->isMitra()) {
            $navLinks = [
                ['url' => route('filament.mitra.pages.dashboard'), 'label' => 'Dashboard Mitra'],
                ['url' => route('filament.mitra.resources.armada-ambulans.index'), 'label' => 'Armada Saya'],
                ['url' => route('filament.mitra.resources.pengemudi-mitra.index'), 'label' => 'Pengemudi'],
                ['url' => route('filament.mitra.resources.riwayat-pesanan.index'), 'label' => 'Riwayat Pesanan'],
            ];
        } elseif ($user->isAdmin() || $user->isOperator()) {
            $panelRoute = $user->isAdmin() ? 'filament.admin.pages.dashboard' : 'filament.operator.pages.dashboard';
            $radarRoute = $user->isAdmin() ? 'filament.admin.pages.radar-monitoring' : 'filament.operator.pages.radar-monitoring';
            $navLinks = [
                ['url' => route($panelRoute), 'label' => 'Dashboard Panel'],
                ['url' => route($radarRoute), 'label' => 'Radar Live Monitoring'],
                ['url' => route('masyarakat.info'), 'label' => 'Profil Organisasi'],
                ['url' => route('home'), 'label' => 'Halaman Utama'],
            ];
        }
    }
@endphp

<footer class="relative text-white overflow-hidden pt-12 pb-8 sm:pb-10 font-sans"
        style="background: linear-gradient(135deg, #077A97 0%, #077A97 70%, #095E70 100%);">
    
    <!-- Pattern Garis Diagonal Halus (Sesuai Karakter Web Yayasan Referensi) -->
    <div class="absolute inset-0 pointer-events-none opacity-25"
         style="background-image: repeating-linear-gradient(135deg, rgba(255,255,255,0.06) 0px, rgba(255,255,255,0.06) 1px, transparent 1px, transparent 16px);"></div>

    <!-- Soft Ambient Light Glow -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-cyan-300/15 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-80 h-80 bg-cyan-400/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        @if($displayCta)
        <!-- 1. TOP BANNER CARD: Call to Action (Hanya Tampil di Footer Beranda) -->
        <div class="mb-12 lg:mb-16 rounded-2xl sm:rounded-3xl p-6 sm:p-8 lg:p-10 border border-white/15 shadow-2xl relative overflow-hidden"
             style="background: linear-gradient(135deg, rgba(255,255,255,0.09) 0%, rgba(255,255,255,0.03) 100%); backdrop-filter: blur(12px);">
            
            <!-- Pattern Garis pada Card Banner -->
            <div class="absolute inset-0 pointer-events-none opacity-15"
                 style="background-image: repeating-linear-gradient(135deg, rgba(255,255,255,0.1) 0px, rgba(255,255,255,0.1) 1px, transparent 1px, transparent 14px);"></div>

            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6 lg:gap-10">
                <div class="max-w-2xl">
                    <span class="inline-block text-[11px] sm:text-xs font-bold uppercase tracking-[0.25em] text-amber-300 mb-2">
                        LAYANAN KEMANUSIAAN TERPADU 24 JAM
                    </span>
                    <h3 class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-white tracking-tight leading-tight">
                        Cepat Tanggap, Tulus Melayani Tanpa Syarat.
                    </h3>
                    <p class="text-xs sm:text-sm text-cyan-50/80 mt-2 leading-relaxed">
                        Armada ambulans siaga darurat medis terintegrasi GPS real-time untuk pertolongan pertama, evakuasi, dan rujukan faskes di seluruh wilayah jangkauan layanan kemitraan.
                    </p>
                </div>
                
                <div class="flex flex-wrap sm:flex-nowrap items-center gap-3 shrink-0">
                    <a href="{{ route('masyarakat.order.create') }}" 
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs sm:text-sm font-bold uppercase tracking-wider shadow-lg shadow-red-900/40 transition-all hover:scale-102">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <span>Pesan Darurat</span>
                    </a>

                    <a href="{{ route('donasi') }}" 
                       class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-amber-400 hover:bg-amber-300 text-slate-900 text-xs sm:text-sm font-bold tracking-wide shadow-lg shadow-amber-900/30 transition-all hover:scale-102">
                        <svg class="w-4 h-4 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        <span>Infaq Operasional</span>
                    </a>
                </div>
            </div>
        </div>
        @endif

        <!-- 2. MAIN FOOTER CONTENT: 4 Kolom Proporsional -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8 mb-12">
            
            <!-- Kolom 1 (4 Span): Profil & Identitas Lembaga -->
            <div class="lg:col-span-4 space-y-5">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 bg-white rounded-2xl p-1.5 flex items-center justify-center shadow-md shrink-0 border border-white/20">
                        <img src="{{ asset('images/logo_ambulansiaga.png') }}" alt="Logo {{ $orgName }}" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h4 class="text-white font-extrabold text-lg tracking-tight leading-none">{{ $orgName }}</h4>
                        <span class="text-cyan-200 text-[10px] font-bold uppercase tracking-widest mt-1 block">Jaringan Mitra Siaga Terpadu</span>
                    </div>
                </div>

                <p class="text-xs sm:text-sm text-cyan-50/75 leading-relaxed font-normal">
                    Platform integrasi dan koordinasi tanggap darurat yang berkomitmen mengoperasikan layanan ambulans darurat tanpa tarif secara profesional, transparan, dan siaga 24 jam untuk masyarakat.
                </p>

                <!-- Media Sosial & Kanal Resmi -->
                <div class="flex items-center gap-2.5 pt-1">
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" 
                       class="w-9 h-9 rounded-xl bg-white/10 hover:bg-primary-500 text-cyan-50 hover:text-white flex items-center justify-center border border-white/10 transition-all hover:-translate-y-0.5" 
                       title="Instagram">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" 
                       class="w-9 h-9 rounded-xl bg-white/10 hover:bg-primary-500 text-cyan-50 hover:text-white flex items-center justify-center border border-white/10 transition-all hover:-translate-y-0.5" 
                       title="YouTube">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                    </a>
                    <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" rel="noopener noreferrer" 
                       class="w-9 h-9 rounded-xl bg-white/10 hover:bg-emerald-500 text-cyan-50 hover:text-white flex items-center justify-center border border-white/10 transition-all hover:-translate-y-0.5" 
                       title="WhatsApp Hotline">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Kolom 2 (2 Span): Menu Navigasi Layanan -->
            <div class="lg:col-span-2">
                <h5 class="text-white font-extrabold text-sm uppercase tracking-wider mb-4 pb-2 border-b border-white/10">
                    Layanan
                </h5>
                <ul class="space-y-2.5 text-xs sm:text-sm font-medium">
                    @foreach($navLinks as $item)
                        <li>
                            <a href="{{ $item['url'] }}" 
                               class="text-cyan-50/80 hover:text-white transition-all flex items-center gap-2 group">
                                <span class="text-cyan-300 group-hover:translate-x-0.5 transition-transform text-xs">›</span>
                                <span>{{ $item['label'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Kolom 3 (3 Span): Hubungi Kami & Jam Operasional -->
            <div class="lg:col-span-3 space-y-4">
                <h5 class="text-white font-extrabold text-sm uppercase tracking-wider mb-4 pb-2 border-b border-white/10">
                    Hubungi Kami
                </h5>

                <!-- Alamat -->
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl bg-cyan-400/20 border border-cyan-300/25 flex items-center justify-center shrink-0 mt-0.5 text-cyan-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="block text-[11px] font-bold text-cyan-200 uppercase tracking-wider">Sekretariat Posko</span>
                        <p class="text-xs text-cyan-50/80 leading-relaxed mt-0.5">{{ $alamat }}</p>
                    </div>
                </div>

                <!-- Telepon / Hotline -->
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl bg-cyan-400/20 border border-cyan-300/25 flex items-center justify-center shrink-0 mt-0.5 text-cyan-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="block text-[11px] font-bold text-cyan-200 uppercase tracking-wider">Hotline 24 Jam</span>
                        <a href="tel:{{ $cleanPhone }}" class="text-xs font-bold text-white hover:text-amber-300 transition-colors mt-0.5 block">
                            {{ $telepon }}
                        </a>
                    </div>
                </div>

                <!-- Email -->
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl bg-cyan-400/20 border border-cyan-300/25 flex items-center justify-center shrink-0 mt-0.5 text-cyan-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <span class="block text-[11px] font-bold text-cyan-200 uppercase tracking-wider">Email Resmi</span>
                        <a href="mailto:{{ $email }}" class="text-xs text-cyan-50/80 hover:text-white transition-colors mt-0.5 block truncate max-w-[200px]">
                            {{ $email }}
                        </a>
                    </div>
                </div>

                <!-- Jam Layanan Jadwal (Format Tabel Ringkas Sesuai Referensi) -->
                <div class="pt-2 text-[11px] border-t border-white/10 space-y-1 text-cyan-50/75">
                    <div class="flex items-center justify-between">
                        <span>Layanan Darurat Medis</span>
                        <span class="font-bold text-emerald-300">24 Jam Nonstop</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span>Layanan Administrasi</span>
                        <span class="font-medium">08.00 – 16.00 WIB</span>
                    </div>
                </div>
            </div>

            <!-- Kolom 4 (3 Span): Lokasi Posko & Interactive Mini Map Card -->
            <div class="lg:col-span-3 space-y-3">
                <h5 class="text-white font-extrabold text-sm uppercase tracking-wider mb-4 pb-2 border-b border-white/10">
                    Lokasi Posko
                </h5>

                <!-- Interactive Mini Map Card (Sesuai Referensi Web Yayasan) -->
                <div class="rounded-2xl overflow-hidden border border-white/20 shadow-xl bg-slate-900/60 relative group">
                    <div class="relative w-full h-36">
                        <iframe 
                            src="{{ $mapEmbedUrl }}" 
                            width="100%" 
                            height="100%" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade"
                            class="w-full h-full filter saturate-150 contrast-105 opacity-90 group-hover:opacity-100 transition-opacity">
                        </iframe>

                        <!-- Tombol Open in Maps (Pojok Kiri Atas Peta) -->
                        <a href="{{ $mapDirectionsUrl }}" target="_blank" rel="noopener noreferrer"
                           class="absolute top-2 left-2 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-white/95 hover:bg-white text-slate-800 text-[10px] font-bold shadow-md transition-all hover:scale-105">
                            <span>Buka di Maps</span>
                            <svg class="w-3 h-3 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    </div>

                    <!-- Petunjuk Arah Link -->
                    <div class="px-3.5 py-2.5 bg-black/30 border-t border-white/10 flex items-center justify-between">
                        <a href="{{ $mapDirectionsUrl }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 text-xs font-bold text-amber-300 hover:text-amber-200 transition-colors">
                            <span class="text-amber-400">❖</span>
                            <span>Petunjuk Arah Rute</span>
                        </a>
                        <span class="text-[10px] text-cyan-200/60">Posko Dispatch Terpadu</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- 3. BOTTOM COPYRIGHT & MOTTO BAR -->
        <div class="pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-cyan-200/70">
            <p>
                &copy; {{ date('Y') }} <span class="text-white font-bold">{{ $orgName }}</span> — Jaringan Kemitraan Ambulans Siaga. Seluruh hak cipta dilindungi.
            </p>
            <div class="flex items-center gap-2 text-cyan-50/90 font-medium">
                <span class="text-amber-400">☪</span>
                <span>Melayani umat, siaga menyelamatkan sesama.</span>
            </div>
        </div>

    </div>
</footer>
