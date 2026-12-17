<div style="display: inline-flex; align-items: center; gap: 0.5rem; margin-right: 0.25rem;"
     x-data="{
        soundActive: localStorage.getItem('ambulance_emergency_sound') !== 'false',
        bannerVisible: false,
        bannerData: {
            kodeOrder: '',
            namaPasien: '',
            lokasiJemput: '',
            kondisi: '',
            targetUrl: @js($targetUrl)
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
                const filter = ctx.createBiquadFilter();

                osc.type = 'sawtooth';
                filter.type = 'lowpass';
                filter.frequency.setValueAtTime(1400, now);

                osc.frequency.setValueAtTime(920, now);
                osc.frequency.setValueAtTime(720, now + 0.22);
                osc.frequency.setValueAtTime(920, now + 0.44);
                osc.frequency.setValueAtTime(720, now + 0.66);
                osc.frequency.setValueAtTime(920, now + 0.88);
                osc.frequency.setValueAtTime(720, now + 1.10);

                gain.gain.setValueAtTime(0.01, now);
                gain.gain.linearRampToValueAtTime(0.25, now + 0.05);
                gain.gain.setValueAtTime(0.25, now + 1.10);
                gain.gain.exponentialRampToValueAtTime(0.001, now + 1.45);

                osc.connect(filter);
                filter.connect(gain);
                gain.connect(ctx.destination);

                osc.start(now);
                osc.stop(now + 1.5);
            } catch (e) {
                console.warn('Emergency chime audio warning:', e);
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
            window.addEventListener('filament-emergency-siren', (e) => {
                const raw = e.detail || {};
                this.bannerData = Array.isArray(raw) ? (raw[0] || {}) : raw;
                this.bannerVisible = true;
                this.playEmergencyChime();

                setTimeout(() => {
                    this.bannerVisible = false;
                }, 14000);
            });
        }
     }"
     wire:poll.8s>

    <button type="button"
            @click="toggleSound()"
            :title="soundActive ? 'Sirine Darurat Aktif (Klik untuk Mute)' : 'Sirine Darurat Nonaktif (Klik untuk Aktifkan)'"
            style="display: inline-flex; align-items: center; gap: 0.375rem; padding: 0.375rem 0.625rem; border-radius: 0.5rem; font-size: 0.75rem; font-weight: 600; border: 1px solid; cursor: pointer; transition: opacity 0.15s;"
            :style="soundActive ? { borderColor: 'rgba(16,185,129,0.45)', backgroundColor: 'rgba(16,185,129,0.12)', color: '#10b981' } : { borderColor: 'rgba(148,163,184,0.35)', backgroundColor: 'rgba(148,163,184,0.1)', color: '#94a3b8' }">
        <span style="width: 0.5rem; height: 0.5rem; border-radius: 9999px; display: inline-block; flex-shrink: 0;"
              :style="{ backgroundColor: soundActive ? '#10b981' : '#94a3b8' }"></span>
        <span x-text="soundActive ? 'Sirine: On' : 'Sirine: Off'"></span>
    </button>

    @if($pendingCount > 0)
        <x-filament::button
            tag="a"
            :href="$targetUrl"
            color="danger"
            size="xs"
            icon="heroicon-m-bell-alert"
        >
            {{ $pendingCount }} Darurat
        </x-filament::button>
    @endif

    <!-- Floating Banner Alert Panggilan Baru -->
    <div x-show="bannerVisible"
         x-cloak
         x-transition
         class="fi-section"
         style="display: none; position: fixed; bottom: 1.25rem; right: 1.25rem; z-index: 50; width: 21rem; max-width: calc(100vw - 2rem); padding: 1rem; border: 1px solid rgba(244, 63, 94, 0.5); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.35);">
        <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 0.5rem;">
            <div style="min-width: 0;">
                <div style="font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #f43f5e;">
                    Panggilan Darurat Baru
                </div>
                <div style="margin-top: 0.25rem; font-size: 0.875rem; font-weight: 700;"
                     x-text="bannerData.namaPasien + ' (' + bannerData.kodeOrder + ')'"></div>
                <div style="margin-top: 0.125rem; font-size: 0.75rem; opacity: 0.75;"
                     x-text="bannerData.lokasiJemput"></div>
            </div>
            <button type="button"
                    @click="bannerVisible = false"
                    style="background: transparent; border: none; font-size: 1.125rem; line-height: 1; font-weight: 700; opacity: 0.6; cursor: pointer; padding: 0.125rem 0.25rem;">&times;</button>
        </div>
        <div style="margin-top: 0.75rem; display: flex; justify-content: flex-end; gap: 0.5rem;">
            <x-filament::button
                tag="a"
                x-bind:href="bannerData.targetUrl || @js($targetUrl)"
                color="danger"
                size="sm"
            >
                Tangani Sekarang
            </x-filament::button>
        </div>
    </div>
</div>
