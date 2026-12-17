<x-filament-panels::page>
    @php
        $rekap = $this->getRekap();
    @endphp

    <div style="display: flex; flex-direction: column; gap: 1rem;">
        {{-- Filter Periode & Status dalam Card Filament Compact --}}
        <x-filament::section compact>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 1rem; align-items: end;">
                <div>
                    <label style="display: block; margin-bottom: 0.375rem; font-size: 0.8125rem; font-weight: 500; opacity: 0.85;">Dari Tanggal</label>
                    <x-filament::input.wrapper>
                        <x-filament::input type="date" wire:model.live="startDate" />
                    </x-filament::input.wrapper>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.375rem; font-size: 0.8125rem; font-weight: 500; opacity: 0.85;">Sampai Tanggal</label>
                    <x-filament::input.wrapper>
                        <x-filament::input type="date" wire:model.live="endDate" />
                    </x-filament::input.wrapper>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.375rem; font-size: 0.8125rem; font-weight: 500; opacity: 0.85;">Status Pesanan</label>
                    <x-filament::input.wrapper>
                        <x-filament::input.select wire:model.live="statusFilter">
                            <option value="">Semua Status</option>
                            <option value="menunggu">Menunggu</option>
                            <option value="menunggu_konfirmasi_supir">Menunggu Konfirmasi Supir</option>
                            <option value="diproses">Diproses</option>
                            <option value="menuju_lokasi">Menuju Lokasi</option>
                            <option value="membawa_pasien">Membawa Pasien</option>
                            <option value="selesai">Selesai</option>
                            <option value="dibatalkan">Dibatalkan</option>
                        </x-filament::input.select>
                    </x-filament::input.wrapper>
                </div>
            </div>
        </x-filament::section>

        {{-- 4 Stat Cards Menggunakan Native Class Filament --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1rem;">
            {{-- Card 1: Total Pesanan --}}
            <div class="fi-wi-stats-overview-stat" style="padding: 1rem 1.25rem;">
                <div class="fi-wi-stats-overview-stat-content">
                    <div class="fi-wi-stats-overview-stat-label-ctn" style="justify-content: space-between;">
                        <span class="fi-wi-stats-overview-stat-label">Total Pesanan</span>
                        <x-filament::icon icon="heroicon-o-phone-arrow-down-left" style="width: 1.125rem; height: 1.125rem; color: #077A97;" />
                    </div>
                    <div class="fi-wi-stats-overview-stat-value" style="font-size: 1.625rem; line-height: 2rem;">
                        {{ $rekap['total'] }}
                    </div>
                    <div class="fi-wi-stats-overview-stat-description">
                        <span>{{ $rekap['darurat_count'] }} darurat · {{ $rekap['non_darurat_count'] }} terjadwal</span>
                    </div>
                </div>
            </div>

            {{-- Card 2: Tingkat Keberhasilan --}}
            <div class="fi-wi-stats-overview-stat" style="padding: 1rem 1.25rem;">
                <div class="fi-wi-stats-overview-stat-content">
                    <div class="fi-wi-stats-overview-stat-label-ctn" style="justify-content: space-between;">
                        <span class="fi-wi-stats-overview-stat-label">Tingkat Keberhasilan</span>
                        <x-filament::icon icon="heroicon-o-check-circle" style="width: 1.125rem; height: 1.125rem; color: #10b981;" />
                    </div>
                    <div class="fi-wi-stats-overview-stat-value" style="font-size: 1.625rem; line-height: 2rem; color: #10b981;">
                        {{ $rekap['selesai'] }} <span style="font-size: 0.9375rem; font-weight: 500; opacity: 0.75;">({{ $rekap['success_rate'] }}%)</span>
                    </div>
                    <div class="fi-wi-stats-overview-stat-description">
                        <span>{{ $rekap['batal'] }} dibatalkan dari total misi</span>
                    </div>
                </div>
            </div>

            {{-- Card 3: Respon & Kepuasan --}}
            <div class="fi-wi-stats-overview-stat" style="padding: 1rem 1.25rem;">
                <div class="fi-wi-stats-overview-stat-content">
                    <div class="fi-wi-stats-overview-stat-label-ctn" style="justify-content: space-between;">
                        <span class="fi-wi-stats-overview-stat-label">Respon &amp; Kepuasan</span>
                        <x-filament::icon icon="heroicon-o-clock" style="width: 1.125rem; height: 1.125rem; color: #f59e0b;" />
                    </div>
                    <div class="fi-wi-stats-overview-stat-value" style="font-size: 1.625rem; line-height: 2rem;">
                        {{ $rekap['avg_response'] }} <span style="font-size: 0.9375rem; font-weight: 500; opacity: 0.75;">Menit</span>
                    </div>
                    <div class="fi-wi-stats-overview-stat-description">
                        <span>CSAT: {{ $rekap['avg_rating'] ? "★ {$rekap['avg_rating']}/5 ({$rekap['rating_count']} ulasan)" : 'Belum ada ulasan' }}</span>
                    </div>
                </div>
            </div>

            {{-- Card 4: RS & Armada Teraktif --}}
            <div class="fi-wi-stats-overview-stat" style="padding: 1rem 1.25rem;">
                <div class="fi-wi-stats-overview-stat-content">
                    <div class="fi-wi-stats-overview-stat-label-ctn" style="justify-content: space-between;">
                        <span class="fi-wi-stats-overview-stat-label">RS &amp; Armada Teraktif</span>
                        <x-filament::icon icon="heroicon-o-building-office-2" style="width: 1.125rem; height: 1.125rem; color: #8b5cf6;" />
                    </div>
                    <div class="fi-wi-stats-overview-stat-value"
                         style="font-size: 1.125rem; line-height: 2rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"
                         title="{{ $rekap['top_rs'] }}">
                        {{ $rekap['top_rs'] }}
                    </div>
                    <div class="fi-wi-stats-overview-stat-description">
                        <span>Armada utama: {{ $rekap['top_ambulans'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{ $this->table }}
    </div>
</x-filament-panels::page>
