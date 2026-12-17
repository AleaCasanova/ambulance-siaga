<div class="relative flex items-center gap-1.5 sm:gap-2" 
     x-data="{
        notifOpen: false,
        soundActive: localStorage.getItem('ambulance_emergency_sound') !== 'false',
        bannerVisible: false,
        bannerData: {
            orderId: null,
            kodeOrder: '',
            namaPasien: '',
            lokasiJemput: '',
            kondisi: '',
            targetUrl: ''
        },
        playEmergencyChime() {
            if (!this.soundActive) return;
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

                osc.type = 'sawtooth';

                const filter = ctx.createBiquadFilter();
                filter.type = 'lowpass';
                filter.frequency.setValueAtTime(1400, now);

                // Cadence Nada Sirine Darurat (920Hz - 720Hz - 920Hz - 720Hz)
                osc.frequency.setValueAtTime(920, now);
                osc.frequency.setValueAtTime(720, now + 0.22);
                osc.frequency.setValueAtTime(920, now + 0.44);
                osc.frequency.setValueAtTime(720, now + 0.66);
                osc.frequency.setValueAtTime(920, now + 0.88);
                osc.frequency.setValueAtTime(720, now + 1.10);

                gain.gain.setValueAtTime(0.01, now);
                gain.gain.linearRampToValueAtTime(0.28, now + 0.05);
                gain.gain.setValueAtTime(0.28, now + 1.10);
                gain.gain.exponentialRampToValueAtTime(0.001, now + 1.45);

                osc.connect(filter);
                filter.connect(gain);
                gain.connect(ctx.destination);

                osc.start(now);
                osc.stop(now + 1.5);
            } catch (e) {
                console.warn('Audio alert error:', e);
            }
        },
        toggleSound() {
            this.soundActive = !this.soundActive;
            localStorage.setItem('ambulance_emergency_sound', this.soundActive);
            if (this.soundActive) {
                this.playEmergencyChime();
            }
        },
        init() {
            window.addEventListener('emergency-alert-triggered', (e) => {
                const data = e.detail ? (e.detail[0] || e.detail) : {};
                this.bannerData = data;
                this.bannerVisible = true;
                this.playEmergencyChime();

                setTimeout(() => {
                    this.bannerVisible = false;
                }, 14000);
            });
        }
     }" 
     wire:poll.8s>

    <!-- Emergency Siren Sound Control (Admin, Operator, & Supir) -->
    @if(auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isOperator() || auth()->user()->isSupir()))
        <button type="button"
                @click="toggleSound()"
                :title="soundActive ? 'Sirine Panggilan Darurat Aktif (Klik untuk Mute / Uji Coba Suara)' : 'Sirine Panggilan Darurat Dimatikan (Klik untuk Mengaktifkan)'"
                class="px-2.5 py-1.5 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition-all duration-200 focus:outline-none shrink-0"
                :class="soundActive ? 'text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 shadow-2xs' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-100 border border-slate-200/60'">
            <template x-if="soundActive">
                <span class="flex items-center gap-1.5">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                    <span class="hidden md:inline text-[11px] font-bold">Sirine: On</span>
                </span>
            </template>
            <template x-if="!soundActive">
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/></svg>
                    <span class="hidden md:inline text-[11px] font-semibold text-slate-500">Sirine: Off</span>
                </span>
            </template>
        </button>
    @endif

    <!-- Bell Button -->
    @if($isDark)
        <button @click="notifOpen = !notifOpen" @click.outside="notifOpen = false"
                class="relative p-2 rounded-xl transition-all duration-200 text-white/90 bg-transparent hover:bg-white/10 hover:text-white focus:outline-none"
                :class="{ 'bg-white/20 text-white': notifOpen }">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            @if($unreadCount > 0)
                <span class="absolute top-1 right-1 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-red-500 rounded-full shadow-sm animate-pulse">
                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                </span>
            @endif
        </button>
    @else
        <button @click="notifOpen = !notifOpen" @click.outside="notifOpen = false"
                class="relative p-2 rounded-xl transition-all duration-200 bg-transparent focus:outline-none cursor-pointer"
                :class="(typeof scrolled !== 'undefined' && typeof isDarkHero !== 'undefined' && !scrolled && isDarkHero)
                    ? (notifOpen ? 'bg-white/20 text-white' : 'text-white/90 hover:bg-white/15 hover:text-white')
                    : (notifOpen ? 'bg-slate-100 text-primary-600' : 'text-slate-600 hover:bg-slate-100 hover:text-primary-600')">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            @if($unreadCount > 0)
                <span class="absolute top-1 right-1 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-red-500 rounded-full shadow-sm animate-pulse">
                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                </span>
            @endif
        </button>
    @endif

    <!-- Mobile Backdrop Overlay (< sm) -->
    <div x-show="notifOpen" 
         @click="notifOpen = false" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-2xs sm:hidden" 
         style="display: none;"></div>

    <!-- Dropdown Panel (Fixed centered on mobile, absolute right-aligned on desktop) -->
    <div x-show="notifOpen"
         @click.outside="notifOpen = false"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="fixed left-3 right-3 top-[72px] max-w-sm mx-auto sm:max-w-none sm:mx-0 sm:absolute sm:inset-auto sm:right-0 sm:top-full sm:mt-2 sm:w-96 bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden z-50"
         style="display: none;">

        <!-- Header -->
        <div class="px-4 py-3 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="font-bold text-slate-800 text-sm">Notifikasi</span>
                @if($unreadCount > 0)
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-sky-100 text-sky-700">
                        {{ $unreadCount }} Baru
                    </span>
                @endif
                @if($pendingCount > 0)
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-red-100 text-red-700 animate-pulse">
                        {{ $pendingCount }} Darurat
                    </span>
                @endif
            </div>
            <div class="flex items-center gap-2">
                @if($unreadCount > 0)
                    <button wire:click="markAllAsRead"
                            class="text-xs font-semibold text-sky-600 hover:text-sky-700 transition-colors">
                        Tandai Semua Dibaca
                    </button>
                @endif
                <!-- Mobile Close Button (X) -->
                <button type="button" @click="notifOpen = false" 
                        class="sm:hidden p-1 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-200/60 transition-colors"
                        title="Tutup">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <!-- List -->
        <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto">
            @forelse($notifications as $notif)
                <div wire:click="markAsRead({{ $notif->id }})"
                     class="px-4 py-3 hover:bg-slate-50 cursor-pointer transition-colors flex items-start gap-3 {{ !$notif->is_read ? 'bg-sky-50/40' : '' }}">
                    <div class="w-8 h-8 rounded-full flex-shrink-0 flex items-center justify-center {{ $notif->type === 'danger' ? 'bg-red-100 text-red-600' : ($notif->type === 'success' ? 'bg-primary-100 text-primary-600' : 'bg-primary-100 text-primary-600') }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-bold text-slate-800 truncate">{{ $notif->title }}</p>
                        <p class="text-xs text-slate-600 mt-0.5 line-clamp-2">{{ $notif->message }}</p>
                        <span class="text-[10px] text-slate-400 mt-1 block">{{ $notif->created_at->diffForHumans() }}</span>
                    </div>
                    @if(!$notif->is_read)
                        <span class="w-2 h-2 rounded-full bg-sky-600 self-center flex-shrink-0"></span>
                    @endif
                </div>
            @empty
                <div class="py-8 text-center text-slate-400">
                    <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <p class="text-xs font-medium">Belum ada notifikasi baru</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Floating Urgent Alert Banner (Teleported to Body) -->
    <template x-teleport="body">
        <div x-show="bannerVisible"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="transform -translate-y-8 opacity-0 scale-95"
             x-transition:enter-end="transform translate-y-0 opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="transform translate-y-0 opacity-100 scale-100"
             x-transition:leave-end="transform -translate-y-8 opacity-0 scale-95"
             class="fixed top-5 right-5 z-9999 max-w-md w-full bg-white rounded-2xl shadow-2xl border-2 border-red-500 overflow-hidden"
             style="display: none;">
            
            <div class="bg-red-600 text-white px-4 py-2.5 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="flex h-2.5 w-2.5 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-white"></span>
                    </span>
                    <span class="text-xs font-black tracking-wider uppercase">🚨 PANGGILAN AMBULANS DARURAT</span>
                </div>
                <button type="button" @click="bannerVisible = false" class="text-white/80 hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-4 bg-white">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-red-100 text-red-600 flex items-center justify-center flex-shrink-0 font-black text-lg">
                        🚑
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2">
                            <h4 class="text-sm font-bold text-slate-900 truncate" x-text="bannerData.namaPasien || 'Pasien Darurat'"></h4>
                            <span class="text-[11px] font-mono px-2 py-0.5 bg-slate-100 text-slate-700 rounded-md font-semibold" x-text="bannerData.kodeOrder"></span>
                        </div>
                        <p class="text-xs text-red-600 font-semibold mt-1 flex items-center gap-1.5 truncate">
                            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                            <span class="truncate" x-text="bannerData.lokasiJemput || 'Titik Jemput'"></span>
                        </p>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-1 italic" x-text="bannerData.kondisi ? 'Kondisi: ' + bannerData.kondisi : ''"></p>
                    </div>
                </div>

                <div class="mt-3.5 pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
                    <button type="button" @click="playEmergencyChime()" class="text-xs font-semibold text-slate-500 hover:text-slate-800 flex items-center gap-1 transition-colors">
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
                        <span>Ulangi Sirine</span>
                    </button>
                    <a :href="bannerData.targetUrl || '#'" @click="bannerVisible = false"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-xs shadow-md shadow-red-500/20 transition-all">
                        <span>Tugaskan Armada</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </template>
</div>
