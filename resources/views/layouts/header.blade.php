@php
    $user = auth()->user();
    $avatarUrl = $user?->avatar_url ?? 'https://ui-avatars.com/api/?name=Tamu&color=095e70&background=edf8fa&bold=true';
    $userName = $user?->name ?? 'Tamu / Masyarakat';

    $pendingIncompleteOrder = null;
    if ($user && ($user->hasRole('masyarakat') || !$user->role_id)) {
        $pendingIncompleteOrder = \App\Models\Pemesanan::where('user_id', $user->id)
            ->where('status', '!=', 'dibatalkan')
            ->where(function ($q) {
                $q->where('is_form_complete', false)->orWhereNull('is_form_complete');
            })
            ->latest('id')
            ->get()
            ->first(function ($order) {
                return $order->needsFormCompletion();
            });
    }

    // Bottom navigation aktif untuk Masyarakat & Supir di layar mobile
    $hasBottomNav = $user && ($user->hasRole('masyarakat') || !$user->role_id || $user->isSupir());
    
    // Apakah rute ini memiliki Dark Hero Section di bagian atas halaman
    $isDarkHeroPage = request()->routeIs('home') 
        || request()->routeIs('masyarakat.dashboard') 
        || request()->routeIs('donasi') 
        || request()->routeIs('ulasan') 
        || request()->routeIs('masyarakat.info') 
        || request()->routeIs('mitra.*') 
        || request()->routeIs('masyarakat.order.create')
        || request()->routeIs('masyarakat.orders.*');
@endphp

<header x-data="{ 
            scrolled: false, 
            mobileMenuOpen: false,
            isDarkHero: {{ $isDarkHeroPage ? 'true' : 'false' }}
        }" 
        @scroll.window="scrolled = (window.pageYOffset > 15)"
        @keydown.escape.window="mobileMenuOpen = false"
        x-effect="document.body.style.overflow = mobileMenuOpen ? 'hidden' : ''"
        :class="scrolled 
            ? 'bg-white/95 backdrop-blur-md shadow-md border-b border-slate-200/90 py-3.5' 
            : (isDarkHero 
                ? 'bg-transparent border-b border-white/10 pt-[10px] pb-[10px]' 
                : 'bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-xs py-4')"
        class="fixed top-0 right-0 left-0 z-50 transition-all duration-300 ease-out px-4 sm:px-6 lg:px-8 flex items-center justify-between">
    
    <!-- Left side: Brand Logo -->
    <div class="flex items-center gap-3">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group shrink-0">
            <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-full p-1 flex items-center justify-center transition-all duration-300 overflow-hidden shadow-xs"
                 :class="(!scrolled && isDarkHero) 
                    ? 'bg-white/15 border border-white/30 backdrop-blur-md' 
                    : 'bg-primary-50 border border-primary-100 group-hover:scale-105'">
                <img src="{{ asset('images/logo_ambulansiaga.png') }}" alt="Logo Ambulans Siaga" class="w-full h-full object-contain">
            </div>
            <div class="flex flex-col">
                <span class="font-black text-base sm:text-lg lg:text-xl tracking-tight leading-none transition-colors duration-300"
                      :class="(!scrolled && isDarkHero) ? 'text-white' : 'text-slate-800 group-hover:text-primary-600'">
                    Ambulans Siaga
                </span>
                <span class="text-[8px] sm:text-[9px] font-extrabold tracking-widest uppercase mt-0.5 transition-colors duration-300"
                      :class="(!scrolled && isDarkHero) ? 'text-primary-300' : 'text-primary-600'">
                    Layanan Darurat • Multi-Mitra
                </span>
            </div>
        </a>
    </div>

    <!-- Center: Desktop Navigation Bar dengan Garis Bawah Halus (Underline Indicator) -->
    @php
        $navBase = "relative py-2 text-xs xl:text-sm font-semibold transition-all duration-200";
    @endphp
    <nav class="hidden lg:flex items-center gap-5 xl:gap-7">
        @if(!$user)
            <!-- MENU GUEST -->
            <!-- 1. Beranda -->
            <a href="{{ route('home') }}" 
               class="{{ $navBase }} after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:rounded-full after:transition-all after:duration-200"
               :class="(!scrolled && isDarkHero)
                    ? '{{ request()->routeIs('home') ? 'text-white font-extrabold after:bg-primary-300 after:scale-x-100' : 'text-white/80 hover:text-white after:bg-primary-300 after:scale-x-0 hover:after:scale-x-100' }}'
                    : '{{ request()->routeIs('home') ? 'text-primary-600 font-extrabold after:bg-primary-600 after:scale-x-100' : 'text-slate-700 hover:text-primary-600 after:bg-primary-600 after:scale-x-0 hover:after:scale-x-100' }}'">
                Beranda
            </a>

            <!-- 2. Tentang Kami -->
            <a href="{{ route('masyarakat.info') }}" 
               class="{{ $navBase }} after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:rounded-full after:transition-all after:duration-200"
               :class="(!scrolled && isDarkHero)
                    ? '{{ request()->routeIs('masyarakat.info') ? 'text-white font-extrabold after:bg-primary-300 after:scale-x-100' : 'text-white/80 hover:text-white after:bg-primary-300 after:scale-x-0 hover:after:scale-x-100' }}'
                    : '{{ request()->routeIs('masyarakat.info') ? 'text-primary-600 font-extrabold after:bg-primary-600 after:scale-x-100' : 'text-slate-700 hover:text-primary-600 after:bg-primary-600 after:scale-x-0 hover:after:scale-x-100' }}'">
                Tentang Kami
            </a>

            <!-- 3. Pemesanan -->
            <a href="{{ route('masyarakat.order.create') }}" 
               class="{{ $navBase }} after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:rounded-full after:transition-all after:duration-200"
               :class="(!scrolled && isDarkHero)
                    ? '{{ request()->routeIs('masyarakat.order.create') ? 'text-white font-extrabold after:bg-primary-300 after:scale-x-100' : 'text-white/80 hover:text-white after:bg-primary-300 after:scale-x-0 hover:after:scale-x-100' }}'
                    : '{{ request()->routeIs('masyarakat.order.create') ? 'text-primary-600 font-extrabold after:bg-primary-600 after:scale-x-100' : 'text-slate-700 hover:text-primary-600 after:bg-primary-600 after:scale-x-0 hover:after:scale-x-100' }}'">
                Pemesanan
            </a>

            <!-- 4. Donasi & Infaq -->
            <a href="{{ route('donasi') }}" 
               class="{{ $navBase }} after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:rounded-full after:transition-all after:duration-200"
               :class="(!scrolled && isDarkHero)
                    ? '{{ request()->routeIs('donasi') ? 'text-white font-extrabold after:bg-primary-300 after:scale-x-100' : 'text-white/80 hover:text-white after:bg-primary-300 after:scale-x-0 hover:after:scale-x-100' }}'
                    : '{{ request()->routeIs('donasi') ? 'text-primary-600 font-extrabold after:bg-primary-600 after:scale-x-100' : 'text-slate-700 hover:text-primary-600 after:bg-primary-600 after:scale-x-0 hover:after:scale-x-100' }}'">
                Donasi & Infaq
            </a>

            <!-- 5. Ulasan -->
            <a href="{{ route('ulasan') }}" 
               class="{{ $navBase }} after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:rounded-full after:transition-all after:duration-200"
               :class="(!scrolled && isDarkHero)
                    ? '{{ request()->routeIs('ulasan') ? 'text-white font-extrabold after:bg-primary-300 after:scale-x-100' : 'text-white/80 hover:text-white after:bg-primary-300 after:scale-x-0 hover:after:scale-x-100' }}'
                    : '{{ request()->routeIs('ulasan') ? 'text-primary-600 font-extrabold after:bg-primary-600 after:scale-x-100' : 'text-slate-700 hover:text-primary-600 after:bg-primary-600 after:scale-x-0 hover:after:scale-x-100' }}'">
                Ulasan
            </a>

            <!-- 6. Dropdown Kemitraan (Guest) -->
            <div class="relative" x-data="{ dropMitra: false }">
                <button @click="dropMitra = !dropMitra" @click.outside="dropMitra = false" 
                        class="flex items-center gap-1 {{ $navBase }} after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:rounded-full after:transition-all after:duration-200"
                        :class="(!scrolled && isDarkHero)
                            ? (dropMitra || {{ request()->routeIs('mitra.*') ? 'true' : 'false' }} ? '!text-primary-300 font-extrabold after:bg-primary-300 after:scale-x-100' : 'text-white/80 hover:text-white after:bg-primary-300 after:scale-x-0 hover:after:scale-x-100')
                            : (dropMitra || {{ request()->routeIs('mitra.*') ? 'true' : 'false' }} ? '!text-primary-600 font-extrabold after:bg-primary-600 after:scale-x-100' : 'text-slate-700 hover:text-primary-600 after:bg-primary-600 after:scale-x-0 hover:after:scale-x-100')">
                    <span>Kemitraan</span>
                    <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="{ 'rotate-180': dropMitra }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="dropMitra" 
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                     x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                     class="absolute left-0 mt-3 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 p-1.5 z-50 text-slate-800" style="display: none;">
                    <a href="{{ route('mitra.pengemudi') }}" class="block px-4 py-2.5 rounded-xl text-xs text-slate-700 hover:text-primary-600 hover:bg-primary-50 font-bold transition-all">
                        Mitra Driver
                    </a>
                    <a href="{{ route('mitra.armada') }}" class="block px-4 py-2.5 rounded-xl text-xs text-slate-700 hover:text-primary-600 hover:bg-primary-50 font-bold transition-all">
                        Mitra Lembaga
                    </a>
                </div>
            </div>
        @else
            @if($user->hasRole('masyarakat') || !$user->role_id)
                <!-- MENU MASYARAKAT -->
                <!-- 1. Beranda -->
                <a href="{{ route('masyarakat.dashboard') }}" 
                   class="{{ $navBase }} after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:rounded-full after:transition-all after:duration-200"
                   :class="(!scrolled && isDarkHero)
                        ? '{{ request()->routeIs('masyarakat.dashboard') ? 'text-white font-extrabold after:bg-primary-300 after:scale-x-100' : 'text-white/80 hover:text-white after:bg-primary-300 after:scale-x-0 hover:after:scale-x-100' }}'
                        : '{{ request()->routeIs('masyarakat.dashboard') ? 'text-primary-600 font-extrabold after:bg-primary-600 after:scale-x-100' : 'text-slate-700 hover:text-primary-600 after:bg-primary-600 after:scale-x-0 hover:after:scale-x-100' }}'">
                    Beranda
                </a>

                <!-- 2. Pemesanan -->
                <a href="{{ route('masyarakat.order.create') }}" 
                   class="{{ $navBase }} after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:rounded-full after:transition-all after:duration-200"
                   :class="(!scrolled && isDarkHero)
                        ? '{{ request()->routeIs('masyarakat.order.create') ? 'text-white font-extrabold after:bg-primary-300 after:scale-x-100' : 'text-white/80 hover:text-white after:bg-primary-300 after:scale-x-0 hover:after:scale-x-100' }}'
                        : '{{ request()->routeIs('masyarakat.order.create') ? 'text-primary-600 font-extrabold after:bg-primary-600 after:scale-x-100' : 'text-slate-700 hover:text-primary-600 after:bg-primary-600 after:scale-x-0 hover:after:scale-x-100' }}'">
                    Pemesanan
                </a>

                <!-- 3. Riwayat -->
                <a href="{{ route('masyarakat.orders.index') }}" 
                   class="{{ $navBase }} after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:rounded-full after:transition-all after:duration-200"
                   :class="(!scrolled && isDarkHero)
                        ? '{{ request()->routeIs('masyarakat.orders.*') || request()->routeIs('masyarakat.tracking') ? 'text-white font-extrabold after:bg-primary-300 after:scale-x-100' : 'text-white/80 hover:text-white after:bg-primary-300 after:scale-x-0 hover:after:scale-x-100' }}'
                        : '{{ request()->routeIs('masyarakat.orders.*') || request()->routeIs('masyarakat.tracking') ? 'text-primary-600 font-extrabold after:bg-primary-600 after:scale-x-100' : 'text-slate-700 hover:text-primary-600 after:bg-primary-600 after:scale-x-0 hover:after:scale-x-100' }}'">
                    Riwayat
                </a>

                <!-- 4. Donasi -->
                <a href="{{ route('donasi') }}" 
                   class="{{ $navBase }} after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:rounded-full after:transition-all after:duration-200"
                   :class="(!scrolled && isDarkHero)
                        ? '{{ request()->routeIs('donasi') ? 'text-white font-extrabold after:bg-primary-300 after:scale-x-100' : 'text-white/80 hover:text-white after:bg-primary-300 after:scale-x-0 hover:after:scale-x-100' }}'
                        : '{{ request()->routeIs('donasi') ? 'text-primary-600 font-extrabold after:bg-primary-600 after:scale-x-100' : 'text-slate-700 hover:text-primary-600 after:bg-primary-600 after:scale-x-0 hover:after:scale-x-100' }}'">
                    Donasi
                </a>

                <!-- 5. Ulasan -->
                <a href="{{ route('ulasan') }}" 
                   class="{{ $navBase }} after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:rounded-full after:transition-all after:duration-200"
                   :class="(!scrolled && isDarkHero)
                        ? '{{ request()->routeIs('ulasan') ? 'text-white font-extrabold after:bg-primary-300 after:scale-x-100' : 'text-white/80 hover:text-white after:bg-primary-300 after:scale-x-0 hover:after:scale-x-100' }}'
                        : '{{ request()->routeIs('ulasan') ? 'text-primary-600 font-extrabold after:bg-primary-600 after:scale-x-100' : 'text-slate-700 hover:text-primary-600 after:bg-primary-600 after:scale-x-0 hover:after:scale-x-100' }}'">
                    Ulasan
                </a>

                <!-- 6. Dropdown Informasi & Layanan (Masyarakat) -->
                <div class="relative" x-data="{ dropInfoUser: false }">
                    <button @click="dropInfoUser = !dropInfoUser" @click.outside="dropInfoUser = false" 
                            class="flex items-center gap-1 {{ $navBase }} after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:rounded-full after:transition-all after:duration-200"
                            :class="(!scrolled && isDarkHero)
                                ? (dropInfoUser || {{ request()->routeIs('mitra.*') || request()->routeIs('masyarakat.info') ? 'true' : 'false' }} ? '!text-primary-300 font-extrabold after:bg-primary-300 after:scale-x-100' : 'text-white/80 hover:text-white after:bg-primary-300 after:scale-x-0 hover:after:scale-x-100')
                                : (dropInfoUser || {{ request()->routeIs('mitra.*') || request()->routeIs('masyarakat.info') ? 'true' : 'false' }} ? '!text-primary-600 font-extrabold after:bg-primary-600 after:scale-x-100' : 'text-slate-700 hover:text-primary-600 after:bg-primary-600 after:scale-x-0 hover:after:scale-x-100')">
                        <span>Informasi & Layanan</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="{ 'rotate-180': dropInfoUser }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="dropInfoUser" 
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                         class="absolute left-0 mt-3 w-60 bg-white rounded-2xl shadow-xl border border-slate-100 p-2 z-50 text-slate-800" style="display: none;">
                        <a href="{{ route('masyarakat.dashboard') }}#rumah-sakit" class="block px-4 py-2.5 rounded-xl text-xs text-slate-700 hover:text-primary-600 hover:bg-primary-50 font-bold transition-all">
                            Rumah Sakit & IGD 24 Jam
                        </a>
                        <a href="{{ route('masyarakat.dashboard') }}#panduan-p3k" class="block px-4 py-2.5 rounded-xl text-xs text-slate-700 hover:text-primary-600 hover:bg-primary-50 font-bold transition-all">
                            Panduan P3K Darurat
                        </a>
                        <div class="border-t border-slate-100 my-1"></div>
                        <a href="{{ route('mitra.pengemudi') }}" class="block px-4 py-2.5 rounded-xl text-xs text-slate-700 hover:text-primary-600 hover:bg-primary-50 font-bold transition-all">
                            Gabung Pengemudi
                        </a>
                        <a href="{{ route('mitra.armada') }}" class="block px-4 py-2.5 rounded-xl text-xs text-slate-700 hover:text-primary-600 hover:bg-primary-50 font-bold transition-all">
                            Gabung Mitra Armada
                        </a>
                        <div class="border-t border-slate-100 my-1"></div>
                        <a href="{{ route('masyarakat.info') }}" class="block px-4 py-2.5 rounded-xl text-xs text-slate-700 hover:text-primary-600 hover:bg-primary-50 font-bold transition-all">
                            Tentang Ambulans Siaga
                        </a>
                    </div>
                </div>
            @endif

            @if($user->isSupir())
                <!-- MENU SUPIR -->
                <a href="{{ route('supir.dashboard') }}" 
                   class="{{ $navBase }} after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:rounded-full after:transition-all after:duration-200"
                   :class="(!scrolled && isDarkHero)
                        ? '{{ request()->routeIs('supir.dashboard') ? 'text-white font-extrabold after:bg-primary-300 after:scale-x-100' : 'text-white/80 hover:text-white after:bg-primary-300 after:scale-x-0 hover:after:scale-x-100' }}'
                        : '{{ request()->routeIs('supir.dashboard') ? 'text-primary-600 font-extrabold after:bg-primary-600 after:scale-x-100' : 'text-slate-700 hover:text-primary-600 after:bg-primary-600 after:scale-x-0 hover:after:scale-x-100' }}'">
                    Dashboard
                </a>
                <a href="{{ route('supir.tugas.index') }}" 
                   class="{{ $navBase }} after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:rounded-full after:transition-all after:duration-200"
                   :class="(!scrolled && isDarkHero)
                        ? '{{ request()->routeIs('supir.tugas.*') ? 'text-white font-extrabold after:bg-primary-300 after:scale-x-100' : 'text-white/80 hover:text-white after:bg-primary-300 after:scale-x-0 hover:after:scale-x-100' }}'
                        : '{{ request()->routeIs('supir.tugas.*') ? 'text-primary-600 font-extrabold after:bg-primary-600 after:scale-x-100' : 'text-slate-700 hover:text-primary-600 after:bg-primary-600 after:scale-x-0 hover:after:scale-x-100' }}'">
                    Tugas
                </a>
                <a href="{{ route('supir.perjalanan.aktif') }}" 
                   class="{{ $navBase }} after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:rounded-full after:transition-all after:duration-200"
                   :class="(!scrolled && isDarkHero)
                        ? '{{ request()->routeIs('supir.perjalanan.aktif') || request()->routeIs('supir.orders.show') ? 'text-white font-extrabold after:bg-primary-300 after:scale-x-100' : 'text-white/80 hover:text-white after:bg-primary-300 after:scale-x-0 hover:after:scale-x-100' }}'
                        : '{{ request()->routeIs('supir.perjalanan.aktif') || request()->routeIs('supir.orders.show') ? 'text-primary-600 font-extrabold after:bg-primary-600 after:scale-x-100' : 'text-slate-700 hover:text-primary-600 after:bg-primary-600 after:scale-x-0 hover:after:scale-x-100' }}'">
                    Perjalanan
                </a>
                <a href="{{ route('supir.riwayat.index') }}" 
                   class="{{ $navBase }} after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2.5px] after:rounded-full after:transition-all after:duration-200"
                   :class="(!scrolled && isDarkHero)
                        ? '{{ request()->routeIs('supir.riwayat.*') ? 'text-white font-extrabold after:bg-primary-300 after:scale-x-100' : 'text-white/80 hover:text-white after:bg-primary-300 after:scale-x-0 hover:after:scale-x-100' }}'
                        : '{{ request()->routeIs('supir.riwayat.*') ? 'text-primary-600 font-extrabold after:bg-primary-600 after:scale-x-100' : 'text-slate-700 hover:text-primary-600 after:bg-primary-600 after:scale-x-0 hover:after:scale-x-100' }}'">
                    Riwayat
                </a>
            @endif

            @if($user->isMitra())
                <!-- MENU MITRA -->
                <a href="{{ route('filament.mitra.pages.dashboard') }}" class="{{ $navBase }} text-slate-700 hover:text-primary-600">
                    Panel Mitra
                </a>
                <a href="{{ route('filament.mitra.resources.armada-ambulans.index') }}" class="{{ $navBase }} text-slate-700 hover:text-primary-600">
                    Armada Saya
                </a>
                <a href="{{ route('filament.mitra.resources.pengemudi-mitra.index') }}" class="{{ $navBase }} text-slate-700 hover:text-primary-600">
                    Pengemudi
                </a>
                <a href="{{ route('filament.mitra.resources.riwayat-pesanan.index') }}" class="{{ $navBase }} text-slate-700 hover:text-primary-600">
                    Riwayat Pesanan
                </a>
            @endif

            @if($user->isOperator() || $user->isAdmin())
                <!-- MENU OPERATOR & ADMIN -->
                <a href="{{ $user->isAdmin() ? route('filament.admin.pages.dashboard') : route('filament.operator.pages.dashboard') }}" class="{{ $navBase }} text-slate-700 hover:text-primary-600">
                    Dashboard
                </a>
            @endif

            @if($user->isOperator())
                <!-- Dropdown Operasional (Operator) -->
                <div class="relative" x-data="{ dropOps: false }">
                    <button @click="dropOps = !dropOps" @click.outside="dropOps = false" class="flex items-center gap-1.5 {{ $navBase }} text-slate-700 hover:text-primary-600" :class="{ '!text-primary-600': dropOps }">
                        <span>Operasional</span>
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="dropOps" x-transition class="absolute left-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 text-slate-800" style="display: none;">
                        <a href="{{ route('filament.operator.resources.pesanan-darurat.index') }}" class="block px-4 py-2 text-xs font-bold text-slate-700 hover:bg-primary-50 hover:text-primary-600">Pesanan Darurat</a>
                        <a href="{{ route('filament.operator.pages.radar-monitoring') }}" class="block px-4 py-2 text-xs font-bold text-slate-700 hover:bg-primary-50 hover:text-primary-600">Radar Live Monitoring</a>
                    </div>
                </div>
            @endif

            @if($user->isAdmin())
                <!-- Dropdown Operasional -->
                <div class="relative" x-data="{ dropOps: false }">
                    <button @click="dropOps = !dropOps" @click.outside="dropOps = false" class="flex items-center gap-1.5 {{ $navBase }} text-slate-700 hover:text-primary-600" :class="{ '!text-primary-600': dropOps }">
                        <span>Operasional</span>
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="dropOps" x-transition class="absolute left-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 text-slate-800" style="display: none;">
                        <a href="{{ route('filament.admin.resources.pesanan-darurat.index') }}" class="block px-4 py-2 text-xs font-bold text-slate-700 hover:bg-primary-50 hover:text-primary-600">Pesanan Darurat</a>
                        <a href="{{ route('filament.admin.pages.radar-monitoring') }}" class="block px-4 py-2 text-xs font-bold text-slate-700 hover:bg-primary-50 hover:text-primary-600">Radar Live Monitoring</a>
                        <a href="{{ route('filament.admin.resources.armada-ambulans.index') }}" class="block px-4 py-2 text-xs font-bold text-slate-700 hover:bg-primary-50 hover:text-primary-600">Armada Ambulans</a>
                        <a href="{{ route('filament.admin.resources.rumah-sakit.index') }}" class="block px-4 py-2 text-xs font-bold text-slate-700 hover:bg-primary-50 hover:text-primary-600">Rumah Sakit</a>
                        <a href="{{ route('filament.admin.resources.jadwal-supir.index') }}" class="block px-4 py-2 text-xs font-bold text-slate-700 hover:bg-primary-50 hover:text-primary-600">Jadwal Supir</a>
                    </div>
                </div>

                <!-- Dropdown Manajemen -->
                <div class="relative" x-data="{ dropMgmt: false }">
                    <button @click="dropMgmt = !dropMgmt" @click.outside="dropMgmt = false" class="flex items-center gap-1.5 {{ $navBase }} text-slate-700 hover:text-primary-600" :class="{ '!text-primary-600': dropMgmt }">
                        <span>Manajemen</span>
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="dropMgmt" x-transition class="absolute left-0 mt-2 w-52 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 text-slate-800" style="display: none;">
                        <a href="{{ route('filament.admin.resources.donasi-operasional.index') }}" class="block px-4 py-2 text-xs font-bold text-slate-700 hover:bg-primary-50 hover:text-primary-600">Kelola Donasi</a>
                        <a href="{{ route('filament.admin.resources.pengguna.index') }}" class="block px-4 py-2 text-xs font-bold text-slate-700 hover:bg-primary-50 hover:text-primary-600">Kelola Pengguna</a>
                        <a href="{{ route('filament.admin.resources.log-aktivitas.index') }}" class="block px-4 py-2 text-xs font-bold text-slate-700 hover:bg-primary-50 hover:text-primary-600">Log Aktivitas</a>
                        <a href="{{ route('filament.admin.pages.pengaturan-aplikasi') }}" class="block px-4 py-2 text-xs font-bold text-slate-700 hover:bg-primary-50 hover:text-primary-600">Pengaturan Sistem</a>
                    </div>
                </div>

                <!-- Laporan -->
                <a href="{{ route('filament.admin.pages.laporan-operasional') }}" class="{{ $navBase }} text-slate-700 hover:text-primary-600">
                    Laporan
                </a>
            @endif
        @endif
    </nav>

    <!-- Right side: Tombol Auth Asli Sesuai Sebelumnya (Outline MASUK & Solid DAFTAR) -->
    <div class="flex items-center gap-2 sm:gap-3 xl:gap-4">

        @if($user && $user->isSupir() && $user->supir)
            <!-- Status Supir -->
            <div class="flex items-center gap-1.5 px-3 py-1 rounded-full {{ $user->supir->status_online ? 'bg-primary-50 text-primary-700 border border-primary-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }} text-xs font-bold">
                <span class="w-2 h-2 rounded-full {{ $user->supir->status_online ? 'bg-primary-500 animate-ping' : 'bg-slate-400' }}"></span>
                <span>{{ $user->supir->status_online ? 'SIAGA ONLINE' : 'OFFLINE' }}</span>
            </div>
        @endif

        @if($user)
            <!-- Livewire Notification Dropdown -->
            @livewire('notification-dropdown', ['isDark' => false])
        @endif

        <!-- User Dropdown OR Auth Buttons Asli (Masuk & Daftar) -->
        @if($user)
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" @click.outside="open = false"
                        class="flex items-center gap-2 text-sm font-medium focus:outline-none p-1 rounded-xl transition-all duration-300"
                        :class="(!scrolled && isDarkHero) ? 'text-white hover:bg-white/10' : 'text-slate-700 hover:text-primary-600 hover:bg-slate-50'">
                    <img src="{{ $avatarUrl }}" alt="{{ $userName }}" class="w-9 h-9 rounded-full object-cover border-2"
                         :class="(!scrolled && isDarkHero) ? 'border-white/40' : 'border-primary-500/30'">
                    <span class="hidden md:inline-block max-w-[130px] truncate font-bold text-xs xl:text-sm"
                          :class="(!scrolled && isDarkHero) ? 'text-white' : 'text-slate-800'">
                        {{ $userName }}
                    </span>
                    <svg class="w-4 h-4 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <!-- Dropdown Menu -->
                <div x-show="open"
                     x-transition:enter="transition ease-out duration-100"
                     x-transition:enter-start="transform opacity-0 scale-95"
                     x-transition:enter-end="transform opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-75"
                     x-transition:leave-start="transform opacity-100 scale-100"
                     x-transition:leave-end="transform opacity-0 scale-95"
                     class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 text-slate-800"
                     style="display: none;">

                    <div class="px-4 py-2 border-b border-slate-100">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Masuk Sebagai</p>
                        <p class="text-xs font-bold text-slate-800 truncate">{{ $user->email }}</p>
                        <span class="inline-block px-2 py-0.5 mt-1 rounded bg-primary-50 text-primary-700 text-[10px] font-black uppercase">
                            {{ $user->role_label }}
                        </span>
                    </div>

                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-2 px-4 py-2.5 text-xs text-slate-700 hover:bg-primary-50 hover:text-primary-600 font-bold transition-colors">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>Profil Saya</span>
                    </a>

                    <div class="border-t border-slate-100 my-1"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full text-left flex items-center gap-2 px-4 py-2.5 text-xs text-red-600 hover:bg-red-50 font-bold transition-colors">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                            <span>Keluar Akun</span>
                        </button>
                    </form>
                </div>
            </div>
        @else
            <!-- TOMBOL AUTH ASLI SEBELUMNYA: OUTLINE MASUK & SOLID DAFTAR -->
            <div class="hidden lg:flex items-center gap-2.5 xl:gap-3">
                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center px-4 xl:px-5 py-2 rounded-lg border-2 text-xs font-bold uppercase tracking-wider transition-all duration-300"
                   :class="(!scrolled && isDarkHero)
                        ? 'border-white text-white hover:bg-white hover:text-slate-900'
                        : 'border-primary-600 text-primary-600 hover:bg-primary-50'">
                    Masuk
                </a>
                
                <a href="{{ route('register') }}"
                   class="inline-flex items-center justify-center px-4 xl:px-5 py-2 rounded-lg bg-primary-600 hover:bg-primary-700 text-white text-xs font-bold uppercase tracking-wider shadow-xs hover:shadow transition-all duration-300">
                    Daftar
                </a>
            </div>
        @endif

        @if(!$hasBottomNav)
            <!-- Hamburger Toggle (Mobile < lg) -->
            <button @click="mobileMenuOpen = true"
                    type="button"
                    class="lg:hidden p-2 rounded-lg focus:outline-none transition-all duration-300"
                    :class="(!scrolled && isDarkHero) ? 'text-white hover:bg-white/15' : 'text-slate-700 hover:text-primary-600 hover:bg-slate-100'"
                    aria-label="Buka Menu Navigasi">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                </svg>
            </button>
        @endif
    </div>

    @if(!$hasBottomNav)
    <!-- MOBILE NAVIGATION DRAWER (< lg) -->
    <template x-teleport="body">
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-x-full"
             x-transition:enter-end="opacity-100 translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-x-0"
             x-transition:leave-end="opacity-0 translate-x-full"
             class="fixed inset-0 z-[99999] w-full h-full min-h-screen bg-white text-slate-800 flex flex-col justify-between overflow-y-auto"
             style="display: none;">

            <!-- Header inside Drawer -->
            <div class="px-6 py-4 flex items-center justify-between border-b border-slate-100 shrink-0 bg-white sticky top-0 z-10">
                <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-primary-50 border border-primary-100 p-1 flex items-center justify-center shadow-xs overflow-hidden">
                        <img src="{{ asset('images/logo_ambulansiaga.png') }}" alt="Logo Ambulans Siaga" class="w-full h-full object-contain">
                    </div>
                    <div class="flex flex-col">
                        <span class="font-black text-slate-800 text-base tracking-tight leading-none">Ambulans Siaga</span>
                        <span class="text-primary-600 text-[9px] font-bold tracking-widest uppercase mt-0.5">Layanan Darurat</span>
                    </div>
                </a>

                <button @click="mobileMenuOpen = false" 
                        type="button"
                        class="p-2 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-full focus:outline-none transition-colors"
                        aria-label="Tutup Menu">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Navigation Links -->
            <div class="px-6 py-6 flex-1 space-y-1 overflow-y-auto divide-y divide-slate-100">
                <div class="space-y-1 pb-3">
                    <a href="{{ route('home') }}" @click="mobileMenuOpen = false"
                       class="block py-3 text-base font-bold transition-colors {{ request()->routeIs('home') ? 'text-primary-600' : 'text-slate-700 hover:text-primary-600' }}">
                        Beranda
                    </a>

                    <a href="{{ route('masyarakat.info') }}" @click="mobileMenuOpen = false"
                       class="block py-3 text-base font-bold transition-colors {{ request()->routeIs('masyarakat.info') ? 'text-primary-600' : 'text-slate-700 hover:text-primary-600' }}">
                        Tentang Kami
                    </a>

                    <a href="{{ route('masyarakat.order.create') }}" @click="mobileMenuOpen = false"
                       class="block py-3 text-base font-bold transition-colors {{ request()->routeIs('masyarakat.order.create') ? 'text-primary-600' : 'text-slate-700 hover:text-primary-600' }}">
                        Pemesanan
                    </a>

                    <a href="{{ route('donasi') }}" @click="mobileMenuOpen = false"
                       class="block py-3 text-base font-bold transition-colors {{ request()->routeIs('donasi') ? 'text-primary-600' : 'text-slate-700 hover:text-primary-600' }}">
                        Donasi & Infaq
                    </a>

                    <a href="{{ route('ulasan') }}" @click="mobileMenuOpen = false"
                       class="block py-3 text-base font-bold transition-colors {{ request()->routeIs('ulasan') ? 'text-primary-600' : 'text-slate-700 hover:text-primary-600' }}">
                        Ulasan
                    </a>

                    <div x-data="{ openKemitraan: {{ request()->routeIs('mitra.*') ? 'true' : 'false' }} }" class="py-1">
                        <button @click="openKemitraan = !openKemitraan" 
                                type="button" 
                                class="w-full flex items-center justify-between py-2 text-base font-bold text-slate-700 hover:text-primary-600 transition-colors">
                            <span class="{{ request()->routeIs('mitra.*') ? 'text-primary-600' : '' }}">Kemitraan</span>
                            <svg class="w-5 h-5 transition-transform duration-200 text-slate-400" :class="{ 'rotate-180 text-primary-600': openKemitraan }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="openKemitraan" x-collapse class="pl-4 pr-2 py-1 space-y-1.5 border-l-2 border-primary-500/40 ml-2">
                            <a href="{{ route('mitra.pengemudi') }}" @click="mobileMenuOpen = false" 
                                class="flex items-center gap-2.5 py-1.5 text-sm font-semibold {{ request()->routeIs('mitra.pengemudi') ? 'text-primary-600' : 'text-slate-600 hover:text-primary-600' }} transition-colors">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary-500"></span>
                                <span>Mitra Driver</span>
                            </a>
                            <a href="{{ route('mitra.armada') }}" @click="mobileMenuOpen = false" 
                                class="flex items-center gap-2.5 py-1.5 text-sm font-semibold {{ request()->routeIs('mitra.armada') ? 'text-primary-600' : 'text-slate-600 hover:text-primary-600' }} transition-colors">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary-500"></span>
                                <span>Mitra Lembaga</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Action Drawer -->
            <div class="p-6 border-t border-slate-100 bg-slate-50 shrink-0">
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('login') }}" 
                       class="py-3 px-4 rounded-lg border-2 border-primary-600 text-primary-600 hover:bg-primary-50 font-bold text-xs text-center uppercase tracking-wider transition-all">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" 
                       class="py-3 px-4 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs text-center uppercase tracking-wider shadow-sm transition-all">
                        Daftar
                    </a>
                </div>
            </div>
        </div>
    </template>
    @endif
</header>

@if($pendingIncompleteOrder && !request()->routeIs('masyarakat.order.complete'))
    <!-- Action Reminder: Notifikasi Data Pesanan Belum Lengkap (Posisi Kiri Bawah agar Tidak Bertabrakan dengan Floating Donasi) -->
    <div x-data="{ showCompleteAlertModal: true }"
         x-show="showCompleteAlertModal"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4"
         class="fixed bottom-5 left-5 z-50 w-80 max-w-[calc(100vw-2.5rem)] bg-white rounded-xl shadow-[0_12px_36px_rgba(15,23,42,0.14)] border border-slate-200 border-t-[3px] border-t-amber-500 overflow-hidden">

        <!-- Header Reminder -->
        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between gap-2">
            <span class="font-extrabold text-xs text-slate-900 tracking-tight">Data Pesanan Belum Lengkap</span>
            <button @click="showCompleteAlertModal = false" class="text-slate-400 hover:text-slate-700 font-bold text-base leading-none p-0.5 rounded transition-colors cursor-pointer" title="Tutup Pengingat">&times;</button>
        </div>

        <!-- Body Reminder -->
        <div class="p-4 space-y-3">
            <div class="flex items-center justify-between gap-2">
                <span class="font-mono text-[11px] font-bold text-slate-600">
                    #{{ $pendingIncompleteOrder->kode_order }}
                </span>
                <span class="text-[10px] font-bold text-amber-700 uppercase tracking-wider">
                    Perlu Dilengkapi
                </span>
            </div>
            <p class="text-xs text-slate-600 leading-relaxed">
                @if($pendingIncompleteOrder->status === 'selesai')
                    Perjalanan telah selesai, namun data pasien &amp; dokumen (KTP/KK) belum dilengkapi. Mohon lengkapi untuk arsip layanan.
                @else
                    Lengkapi formulir medis &amp; dokumen (KTP/KK) agar tim ambulans dapat mempersiapkan penanganan pasien secara tepat.
                @endif
            </p>
            <a href="{{ route('masyarakat.order.complete', $pendingIncompleteOrder->id) }}"
               class="block w-full py-2.5 px-4 rounded-lg bg-primary-600 hover:bg-primary-700 text-white font-bold text-xs uppercase tracking-wider text-center transition-colors">
                Lengkapi Data Medis
            </a>
        </div>
    </div>
@endif
