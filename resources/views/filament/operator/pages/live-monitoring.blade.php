@php
    $monitoring = $this->getMonitoringData();
@endphp

<x-filament-panels::page>
    <div wire:poll.5s="refreshMarkers"
         x-data="filamentRadarMonitoring(@js($monitoring['markers']))"
         x-init="initMap()"
         @filament-radar-updated.window="updateMarkers($event.detail.markers)"
         style="display: flex; flex-direction: column; gap: 1rem;">

        {{-- 4 Stat Cards Radar Menggunakan Native Class Filament --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            {{-- Stat 1: Menunggu Dispatch --}}
            <div class="fi-wi-stats-overview-stat" style="padding: 1rem 1.25rem;">
                <div class="fi-wi-stats-overview-stat-content">
                    <div class="fi-wi-stats-overview-stat-label-ctn" style="justify-content: space-between;">
                        <span class="fi-wi-stats-overview-stat-label">Menunggu Dispatch</span>
                        <span style="width: 0.5rem; height: 0.5rem; border-radius: 9999px; display: inline-block; flex-shrink: 0; background-color: {{ $monitoring['pendingOrdersCount'] > 0 ? '#f43f5e' : '#94a3b8' }};"></span>
                    </div>
                    <div class="fi-wi-stats-overview-stat-value" style="font-size: 1.625rem; line-height: 2rem; color: #f43f5e;">
                        {{ $monitoring['pendingOrdersCount'] }}
                    </div>
                    <div class="fi-wi-stats-overview-stat-description">
                        <span>Antrean triase darurat</span>
                    </div>
                </div>
            </div>

            {{-- Stat 2: Order Aktif di Peta --}}
            <div class="fi-wi-stats-overview-stat" style="padding: 1rem 1.25rem;">
                <div class="fi-wi-stats-overview-stat-content">
                    <div class="fi-wi-stats-overview-stat-label-ctn" style="justify-content: space-between;">
                        <span class="fi-wi-stats-overview-stat-label">Order Aktif di Peta</span>
                        <span style="width: 0.5rem; height: 0.5rem; border-radius: 9999px; display: inline-block; flex-shrink: 0; background-color: #f59e0b;"></span>
                    </div>
                    <div class="fi-wi-stats-overview-stat-value" style="font-size: 1.625rem; line-height: 2rem; color: #f59e0b;">
                        {{ $monitoring['activeOrdersCount'] }}
                    </div>
                    <div class="fi-wi-stats-overview-stat-description">
                        <span>Sedang dalam perjalanan</span>
                    </div>
                </div>
            </div>

            {{-- Stat 3: Supir Online (Siaga) --}}
            <div class="fi-wi-stats-overview-stat" style="padding: 1rem 1.25rem;">
                <div class="fi-wi-stats-overview-stat-content">
                    <div class="fi-wi-stats-overview-stat-label-ctn" style="justify-content: space-between;">
                        <span class="fi-wi-stats-overview-stat-label">Supir Online (Siaga)</span>
                        <span style="width: 0.5rem; height: 0.5rem; border-radius: 9999px; display: inline-block; flex-shrink: 0; background-color: #10b981;"></span>
                    </div>
                    <div class="fi-wi-stats-overview-stat-value" style="font-size: 1.625rem; line-height: 2rem; color: #10b981;">
                        {{ $monitoring['onlineSupirsCount'] }}
                    </div>
                    <div class="fi-wi-stats-overview-stat-description">
                        <span>Siap menerima tugas</span>
                    </div>
                </div>
            </div>

            {{-- Stat 4: Armada Tersedia --}}
            <div class="fi-wi-stats-overview-stat" style="padding: 1rem 1.25rem;">
                <div class="fi-wi-stats-overview-stat-content">
                    <div class="fi-wi-stats-overview-stat-label-ctn" style="justify-content: space-between;">
                        <span class="fi-wi-stats-overview-stat-label">Armada Tersedia</span>
                        <span style="width: 0.5rem; height: 0.5rem; border-radius: 9999px; display: inline-block; flex-shrink: 0; background-color: #077A97;"></span>
                    </div>
                    <div class="fi-wi-stats-overview-stat-value" style="font-size: 1.625rem; line-height: 2rem; color: #077A97;">
                        {{ $monitoring['availableAmbulancesCount'] }}
                    </div>
                    <div class="fi-wi-stats-overview-stat-description">
                        <span>Unit ambulans siaga</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Peringatan Armada Diam / Belum Berangkat (Anti-AI-Slop Compact Alert) --}}
        @if(!empty($monitoring['stalledAlerts']))
            <x-filament::section compact style="border-left: 4px solid #dc2626;">
                <div style="display: flex; flex-direction: column; gap: 0.625rem;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;">
                        <span style="font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #b91c1c;">
                            Pantauan Keterlambatan Armada ({{ count($monitoring['stalledAlerts']) }})
                        </span>
                        <span style="font-size: 0.75rem; color: #64748b;">
                            Otomatis mendeteksi unit diam / belum berangkat
                        </span>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 0.625rem;">
                        @foreach($monitoring['stalledAlerts'] as $stalled)
                            <div style="padding: 0.75rem 0.875rem; border: 1px solid rgba(220, 38, 38, 0.25); border-radius: 5px; background: rgba(254, 242, 242, 0.55); display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;">
                                <div style="min-width: 0;">
                                    <div style="font-size: 0.8125rem; font-weight: 700; color: #0f172a;">
                                        {{ $stalled['kode_ambulans'] }} &bull; {{ $stalled['supir_name'] }}
                                    </div>
                                    <div style="font-size: 0.75rem; color: #475569; margin-top: 0.125rem;">
                                        <span style="font-family: monospace; font-weight: 700;">#{{ $stalled['kode_order'] }}</span>
                                        &bull; {{ $stalled['reason_label'] }} ({{ $stalled['idle_minutes'] }} menit)
                                    </div>
                                </div>
                                @if(!empty($stalled['wa_url']))
                                    <x-filament::button tag="a" :href="$stalled['wa_url']" target="_blank" color="danger" size="xs">
                                        Hubungi WA
                                    </x-filament::button>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </x-filament::section>
        @endif

        {{-- Container Peta & Toolbar dalam Satu Card Filament Compact --}}
        <x-filament::section compact>
            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.75rem; margin-bottom: 0.75rem; padding-bottom: 0.75rem; border-bottom: 1px solid rgba(148, 163, 184, 0.2);">
                <div x-show="showLegend"
                     x-transition
                     style="display: flex; flex-wrap: wrap; align-items: center; gap: 1rem; font-size: 0.8125rem; font-weight: 500;">
                    <span style="display: inline-flex; align-items: center; gap: 0.375rem;">
                        <span style="width: 0.625rem; height: 0.625rem; border-radius: 9999px; display: inline-block; background-color: #f43f5e;"></span>
                        Titik Jemput Pasien
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 0.375rem;">
                        <span style="width: 0.625rem; height: 0.625rem; border-radius: 9999px; display: inline-block; background-color: #077A97;"></span>
                        Armada / Supir Siaga
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 0.375rem;">
                        <span style="width: 0.625rem; height: 0.625rem; border-radius: 9999px; display: inline-block; background-color: #10b981;"></span>
                        Rumah Sakit Rujukan
                    </span>
                </div>

                <div style="display: inline-flex; align-items: center; gap: 0.5rem; margin-left: auto;">
                    <x-filament::button type="button" color="gray" size="sm" @click="fitAll()">
                        Fokus Semua
                    </x-filament::button>
                    <x-filament::button type="button" color="gray" size="sm" @click="showLegend = !showLegend">
                        <span x-text="showLegend ? 'Sembunyikan Legenda' : 'Tampilkan Legenda'"></span>
                    </x-filament::button>
                </div>
            </div>

            <div id="filament-radar-map"
                 wire:ignore
                 style="height: 540px; width: 100%; border-radius: 0.5rem; overflow: hidden; z-index: 10;"></div>
        </x-filament::section>
    </div>

    <script>
        function filamentRadarMonitoring(initialMarkers) {
            return {
                map: null,
                markersLayer: null,
                markersData: initialMarkers || [],
                showLegend: true,

                initMap() {
                    if (this.map || typeof L === 'undefined') return;

                    this.map = L.map('filament-radar-map', {
                        zoomControl: true,
                        scrollWheelZoom: true
                    }).setView([-7.7188, 109.0159], 13);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors',
                        maxZoom: 19
                    }).addTo(this.map);

                    this.markersLayer = L.layerGroup().addTo(this.map);
                    this.renderMarkers();

                    setTimeout(() => {
                        if (this.map) {
                            this.map.invalidateSize();
                            this.fitAll();
                        }
                    }, 350);
                },

                renderMarkers() {
                    if (!this.markersLayer || typeof L === 'undefined') return;
                    this.markersLayer.clearLayers();

                    this.markersData.forEach((item) => {
                        if (!item.lat || !item.lng) return;

                        let popup = '';
                        let iconHtml = '';

                        if (item.type === 'ambulans') {
                            popup = `
                                <div style="min-width:180px">
                                    <b>${item.kode}</b> (${item.status_online ? 'ONLINE' : 'OFFLINE'})<br>
                                    Supir: ${item.supir}<br>
                                    Telp: ${item.phone || '-'}
                                </div>
                            `;
                            iconHtml = `<div style="background: linear-gradient(135deg, #077A97, #077A97); width: 30px; height: 30px; border-radius: 50%; border: 2.5px solid white; box-shadow: 0 3px 8px rgba(9,94,112,0.5); display: flex; align-items: center; justify-content: center; font-size: 14px;">🚑</div>`;
                        } else if (item.type === 'darurat') {
                            popup = `
                                <div style="min-width:180px">
                                    <b>${item.kode}</b> · ${item.prioritas || 'DARURAT'}<br>
                                    Pasien: <b>${item.pasien}</b><br>
                                    Status: ${item.status || '-'}<br>
                                    ${item.kondisi ? `Kondisi: ${item.kondisi}` : ''}
                                </div>
                            `;
                            iconHtml = `<div style="background: linear-gradient(135deg, #F59E0B, #D97706); width: 30px; height: 30px; border-radius: 50%; border: 2.5px solid white; box-shadow: 0 3px 8px rgba(245,158,11,0.5); display: flex; align-items: center; justify-content: center; font-size: 14px;">🚨</div>`;
                        } else if (item.type === 'rumahsakit') {
                            popup = `
                                <div style="min-width:190px">
                                    <b>${item.nama}</b><br>
                                    ${item.alamat || ''}<br>
                                    Telp: ${item.telepon || '-'} | IGD: ${item.kapasitas || '-'}
                                </div>
                            `;
                            iconHtml = `<div style="background: linear-gradient(135deg, #10B981, #059669); width: 26px; height: 26px; border-radius: 50%; border: 2px solid white; box-shadow: 0 2px 6px rgba(16,185,129,0.4); display: flex; align-items: center; justify-content: center; font-size: 12px;">🏥</div>`;
                        }

                        if (item.type === 'ambulans' && typeof window.createLeafletAmbulance3DMarker === 'function') {
                            window.createLeafletAmbulance3DMarker(this.markersLayer, item.lat, item.lng, {
                                size: 42,
                                autoSpin: false
                            }).bindPopup(popup);
                        } else if (item.type === 'darurat' && typeof window.getPatientPin3DIcon === 'function') {
                            const customIcon = window.getPatientPin3DIcon({ size: 28 });
                            L.marker([item.lat, item.lng], { icon: customIcon, zIndexOffset: 1000 })
                                .addTo(this.markersLayer)
                                .bindPopup(popup);
                        } else if (item.type === 'rumahsakit' && typeof window.getHospital3DIcon === 'function') {
                            const customIcon = window.getHospital3DIcon({ size: 32 });
                            L.marker([item.lat, item.lng], { icon: customIcon, zIndexOffset: 800 })
                                .addTo(this.markersLayer)
                                .bindPopup(popup);
                        } else {
                            const customIcon = L.divIcon({
                                className: 'custom-monitoring-icon',
                                html: iconHtml,
                                iconSize: [28, 28],
                                iconAnchor: [14, 14]
                            });
                            L.marker([item.lat, item.lng], { icon: customIcon })
                                .addTo(this.markersLayer)
                                .bindPopup(popup);
                        }
                    });
                },

                fitAll() {
                    if (!this.map || !this.markersData || this.markersData.length === 0) return;

                    const bounds = L.latLngBounds([]);
                    const priorityMarkers = this.markersData.filter(m => m.type === 'ambulans' || m.type === 'darurat');
                    const targetList = priorityMarkers.length > 0 ? priorityMarkers : this.markersData;

                    targetList.forEach((item) => {
                        if (item.lat && item.lng) {
                            bounds.extend([item.lat, item.lng]);
                        }
                    });

                    if (bounds.isValid()) {
                        this.map.fitBounds(bounds, { padding: [45, 45], maxZoom: 14 });
                    }
                },

                updateMarkers(newMarkers) {
                    this.markersData = newMarkers || [];
                    this.renderMarkers();
                }
            };
        }
    </script>
</x-filament-panels::page>
