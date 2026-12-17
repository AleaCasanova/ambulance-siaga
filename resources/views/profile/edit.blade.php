<x-app-layout>
        <div class="-mt-6 sm:-mt-10 pb-12 sm:pb-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
                 x-data="{ activeTab: '{{ (isset($errors) && $errors->userDeletion->isNotEmpty()) ? 'delete' : ((isset($errors) && $errors->updatePassword->isNotEmpty()) ? 'password' : 'profile') }}' }">

                <!-- Page Title (Pure White & Teal Subtitle) -->
                <div class="mb-5 sm:mb-6">
                    <h1 class="text-2xl sm:text-4xl font-black text-white tracking-tight drop-shadow-md">
                        Pengaturan Profil
                    </h1>
                    <p class="text-primary-100 text-xs sm:text-sm mt-1.5 font-medium max-w-2xl">
                        Kelola data diri, kartu identitas darurat, dan informasi kredensial akun Anda.
                    </p>
                </div>

                <!-- 2-Column Grid: Left Sidebar & Right Settings Card -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
                    
                    <!-- Left Sidebar (Dompet Dhuafa Style Card in Cyan Palette) -->
                    <aside class="lg:col-span-4 xl:col-span-3.5 bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                        <!-- Top Header with Cyan Gradient -->
                        <div class="relative bg-gradient-to-br from-primary-600 to-primary-700 p-5 sm:p-6 text-white overflow-hidden rounded-t-2xl sm:rounded-t-3xl">
                            <div class="absolute -right-6 -bottom-6 w-24 h-24 rounded-full bg-white/10 pointer-events-none"></div>
                            
                            <div class="flex items-center gap-4 relative z-10">
                                <!-- User Avatar Badge -->
                                <div class="w-14 h-14 rounded-full bg-white/20 border-2 border-white/60 overflow-hidden flex items-center justify-center shrink-0 shadow-md">
                                    @if(auth()->user()->avatar)
                                        <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-medium text-primary-100">Selamat Datang,</p>
                                    <h2 class="text-base font-black text-white truncate tracking-tight mt-0.5">
                                        {{ auth()->user()->name }}
                                    </h2>
                                    @if(auth()->user()->isSupir())
                                        <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider {{ auth()->user()->supir?->status_online ? 'bg-emerald-500/25 text-emerald-100 border border-emerald-400/30' : 'bg-white/20 text-white/90 border border-white/20' }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ auth()->user()->supir?->status_online ? 'bg-emerald-300 animate-pulse' : 'bg-slate-300' }}"></span>
                                                <span>{{ auth()->user()->supir?->status_online ? 'Siaga (Online)' : 'Offline' }}</span>
                                            </span>
                                            <span class="px-2 py-0.5 rounded-full bg-white/20 border border-white/20 text-white text-[10px] font-bold">
                                                Sopir
                                            </span>
                                        </div>
                                    @else
                                        <span class="inline-block mt-1 px-2 py-0.5 rounded-full bg-white/20 text-white text-[10px] font-bold tracking-wider uppercase">
                                            {{ auth()->user()->role_label }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        @if(auth()->user()->isSupir() && auth()->user()->supir)
                            <div class="px-5 py-3 bg-slate-50 border-b border-slate-100 flex items-center justify-between text-xs">
                                <div class="space-y-0.5 min-w-0">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Armada Ambulans</span>
                                    <span class="font-extrabold text-slate-800 truncate block">{{ auth()->user()->supir->ambulans?->kode_ambulans ?? 'Unit Siaga' }} ({{ auth()->user()->supir->plat_nomor ?? auth()->user()->supir->ambulans?->plat_nomor ?? '-' }})</span>
                                </div>
                                <a href="{{ route('supir.tugas.index') }}" class="text-[11px] font-bold text-primary-700 hover:text-primary-800 hover:underline shrink-0 ml-2">
                                    Konsol Tugas →
                                </a>
                            </div>
                        @endif

                        <!-- Sidebar Menu Items -->
                        <nav class="divide-y divide-slate-100 py-2">
                            <!-- 1. Ubah Profil -->
                            <button type="button" @click="activeTab = 'profile'"
                                    class="w-full text-left flex items-center gap-3.5 px-6 py-3.5 text-sm transition-colors cursor-pointer group border-l-4"
                                    :class="activeTab === 'profile' ? 'font-black text-primary-600 bg-primary-50/70 border-primary-600' : 'font-bold text-slate-600 hover:text-primary-600 hover:bg-slate-50 border-transparent'">
                                <svg class="w-5 h-5 transition-colors" :class="activeTab === 'profile' ? 'text-primary-600' : 'text-slate-400 group-hover:text-primary-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span>Ubah Profil</span>
                            </button>

                            <!-- 2. Ubah Password -->
                            <button type="button" @click="activeTab = 'password'"
                                    class="w-full text-left flex items-center gap-3.5 px-6 py-3.5 text-sm transition-colors cursor-pointer group border-l-4"
                                    :class="activeTab === 'password' ? 'font-black text-primary-600 bg-primary-50/70 border-primary-600' : 'font-bold text-slate-600 hover:text-primary-600 hover:bg-slate-50 border-transparent'">
                                <svg class="w-5 h-5 transition-colors" :class="activeTab === 'password' ? 'text-primary-600' : 'text-slate-400 group-hover:text-primary-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                <span>Ubah Password</span>
                            </button>

                            <!-- 3. Hapus Akun -->
                            <button type="button" @click="activeTab = 'delete'"
                                    class="w-full text-left flex items-center gap-3.5 px-6 py-3.5 text-sm transition-colors cursor-pointer group border-l-4"
                                    :class="activeTab === 'delete' ? 'font-black text-rose-600 bg-rose-50/70 border-rose-600' : 'font-bold text-slate-600 hover:text-rose-600 hover:bg-rose-50/50 border-transparent'">
                                <svg class="w-5 h-5 transition-colors" :class="activeTab === 'delete' ? 'text-rose-600' : 'text-slate-400 group-hover:text-rose-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                <span>Hapus Akun</span>
                            </button>

                            <!-- Logout -->
                            <form method="POST" action="{{ route('logout') }}" class="w-full">
                                @csrf
                                <button type="submit" 
                                        class="w-full flex items-center gap-3.5 px-6 py-3.5 text-sm font-bold text-slate-500 hover:text-rose-600 hover:bg-rose-50/50 transition-colors group cursor-pointer border-l-4 border-transparent">
                                    <svg class="w-5 h-5 text-slate-400 group-hover:text-rose-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </nav>
                    </aside>

                    <!-- Right Main Settings Card -->
                    <section class="lg:col-span-8 xl:col-span-8.5 bg-white rounded-2xl sm:rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8">

                        <!-- Tab 1: Ubah Profil Form -->
                        <div x-show="activeTab === 'profile'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                            @include('profile.partials.update-profile-information-form')
                        </div>

                        <!-- Tab 2: Ubah Password Form -->
                        <div x-show="activeTab === 'password'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" style="display: none;">
                            <div class="max-w-xl">
                                @include('profile.partials.update-password-form')
                            </div>
                        </div>

                        <!-- Tab 3: Hapus Akun Form (Slide Sendiri) -->
                        <div x-show="activeTab === 'delete'" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" style="display: none;">
                            <div class="max-w-xl">
                                @include('profile.partials.delete-user-form')
                            </div>
                        </div>

                    </section>
                </div>
            </div>
        </div>
</x-app-layout>
