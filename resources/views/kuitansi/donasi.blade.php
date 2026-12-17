<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi Donasi - {{ $nomorKuitansi }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                padding: 0 !important;
            }
            .kuitansi-wrapper {
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }
            .kuitansi-card {
                border: 2px solid #077A97 !important;
                box-shadow: none !important;
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-100 via-sky-50 to-blue-100 min-h-screen py-6 sm:py-10 px-3 sm:px-6">

    <!-- Action Bar (Screen Only) -->
    <div class="max-w-4xl mx-auto mb-6 flex flex-wrap items-center justify-between gap-3 no-print">
        <a href="javascript:history.back()"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white text-slate-700 hover:text-slate-900 font-semibold text-xs border border-slate-200 shadow-sm transition-all hover:bg-slate-50">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            <span>Kembali</span>
        </a>

        <div class="flex items-center gap-2.5">
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-sky-600 hover:bg-sky-700 text-white font-bold text-xs shadow-md shadow-sky-600/20 transition-all hover:shadow-lg">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>

    <!-- Main Kuitansi Card -->
    <div class="kuitansi-wrapper max-w-4xl mx-auto">
        <div class="kuitansi-card bg-white rounded-2xl border-2 border-sky-600 shadow-xl overflow-hidden p-6 sm:p-9 relative">
            
            <!-- Watermark Background -->
            <div class="absolute inset-0 flex items-center justify-center opacity-[0.03] pointer-events-none select-none">
                <img src="{{ asset('images/logo_ambulansiaga.png') }}" alt="" class="w-96 h-96 object-contain">
            </div>

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-5 border-b-2 border-sky-600 relative z-10">
                <!-- Left: Logo & Info -->
                <div class="flex items-center gap-3.5">
                    <div class="w-16 h-16 rounded-xl p-1 bg-white border border-slate-100 shadow-xs flex-shrink-0 flex items-center justify-center">
                        <img src="{{ asset('images/logo_ambulansiaga.png') }}" alt="Logo" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <h1 class="text-base sm:text-lg font-black text-[#0F4C81] tracking-tight uppercase">
                            JARINGAN KEMITRAAN AMBULANS SIAGA
                        </h1>
                        <p class="text-[11px] text-slate-500 font-medium leading-relaxed max-w-md mt-0.5">
                            {{ $alamat }}<br>
                            Telp/WA: {{ $telepon }} &nbsp;|&nbsp; Email: {{ $email }}
                        </p>
                    </div>
                </div>

                <!-- Right: Document Title & Badge -->
                <div class="text-left sm:text-right flex-shrink-0">
                    <h2 class="text-xl sm:text-[22px] font-black text-sky-700 tracking-tight leading-tight uppercase">
                        BUKTI SETOR DONASI
                    </h2>
                    <p class="font-mono text-xs font-bold text-slate-800 mt-1 tracking-wide">
                        {{ $nomorKuitansi }}
                    </p>
                    <div class="mt-2">
                        <span class="inline-block px-3 py-1 rounded-full text-[11px] font-extrabold uppercase tracking-wider bg-teal-100 text-teal-800 border border-teal-200">
                            TERVERIFIKASI
                        </span>
                    </div>
                </div>
            </div>

            <!-- Body Details -->
            <div class="py-5 space-y-2.5 text-xs text-slate-800 relative z-10">
                <div class="grid grid-cols-1 sm:grid-cols-12 gap-1 sm:gap-2 items-baseline">
                    <div class="sm:col-span-3 text-slate-500 font-semibold">Telah Diterima Dari</div>
                    <div class="sm:col-span-9 font-bold text-slate-900 flex items-center gap-1.5">
                        <span class="text-slate-400 font-normal">:</span>
                        <span class="text-sm font-black">{{ $donasi->is_anonim ? 'Hamba Allah (Anonim)' : $donasi->nama }}</span>
                        @if($donasi->is_anonim)
                            <span class="text-[10px] font-semibold text-slate-500 italic">(a.n. Hamba Allah)</span>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-1 sm:gap-2 items-baseline">
                    <div class="sm:col-span-3 text-slate-500 font-semibold">Alamat / Kontak</div>
                    <div class="sm:col-span-9 font-medium text-slate-700 flex items-center gap-1.5">
                        <span class="text-slate-400 font-normal">:</span>
                        <span>
                            {{ $donasi->whatsapp ? 'WA: ' . $donasi->whatsapp : 'Wilayah Layanan Kemitraan' }}
                            @if($donasi->email && !$donasi->is_anonim)
                                &nbsp;|&nbsp; {{ $donasi->email }}
                            @endif
                        </span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-1 sm:gap-2 items-baseline">
                    <div class="sm:col-span-3 text-slate-500 font-semibold">Jenis Dana / Program</div>
                    <div class="sm:col-span-9 font-semibold text-slate-800 flex items-center gap-1.5">
                        <span class="text-slate-400 font-normal">:</span>
                        <span>Infaq / Sedekah - <strong class="text-sky-700 font-bold">Operasional Ambulans Siaga & Evakuasi Medis</strong></span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-12 gap-1 sm:gap-2 items-baseline">
                    <div class="sm:col-span-3 text-slate-500 font-semibold">Metode Pembayaran</div>
                    <div class="sm:col-span-9 font-medium text-slate-700 flex items-center gap-1.5">
                        <span class="text-slate-400 font-normal">:</span>
                        <span>Midtrans Payment Gateway (QRIS / Transfer Bank) &nbsp;|&nbsp; Tgl: {{ $waktuIndo }}</span>
                    </div>
                </div>
            </div>

            <!-- Highlight Amount Box -->
            <div class="my-3 rounded-xl border border-dashed border-sky-500 bg-sky-50/70 p-4 sm:p-5 relative z-10">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                    <!-- Left: Nominal -->
                    <div class="md:col-span-5 md:border-r border-sky-300 md:pr-4">
                        <span class="block text-[11px] font-black uppercase tracking-wider text-sky-800">
                            JUMLAH DONASI:
                        </span>
                        <div class="text-2xl sm:text-3xl font-black text-[#077A97] mt-0.5 tracking-tight">
                            Rp {{ number_format($donasi->nominal, 0, ',', '.') }},-
                        </div>
                    </div>

                    <!-- Right: Terbilang -->
                    <div class="md:col-span-7 md:pl-2">
                        <span class="block text-[11px] font-black uppercase tracking-wider text-sky-800">
                            TERBILANG:
                        </span>
                        <p class="text-xs sm:text-sm font-bold italic text-slate-800 mt-1 leading-snug">
                            "{{ $terbilang }}"
                        </p>
                    </div>
                </div>
            </div>

            <!-- Footer: QR Code, Doa, & Signatures -->
            <div class="pt-5 mt-4 border-t border-slate-200 relative z-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end">
                    
                    <!-- Left: QR Code & Doa Donatur (5 cols) -->
                    <div class="lg:col-span-6 flex items-start gap-3.5">
                        <div class="text-center flex-shrink-0">
                            <div class="w-20 h-20 bg-white border border-slate-200 rounded-lg p-1.5 shadow-xs flex items-center justify-center">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode(route('donasi.kuitansi', $donasi->id)) }}"
                                     alt="QR Code" class="w-full h-full object-contain">
                            </div>
                            <span class="text-[9px] text-slate-400 font-semibold block mt-1 tracking-tight">
                                Scan Validasi<br>Keaslian
                            </span>
                        </div>

                        <div class="bg-slate-50 rounded-xl p-3 border-l-4 border-sky-500 flex-1 text-[11px]">
                            <span class="font-bold text-sky-800 block mb-0.5">Doa untuk Donatur:</span>
                            <p class="text-slate-600 italic leading-relaxed">
                                "Semoga Allah memberikan pahala atas apa yang engkau berikan, dan menjadikannya pembersih bagimu, serta memberkahi harta yang masih ada padamu."
                            </p>
                            @if($donasi->pesan)
                                <p class="text-slate-700 font-medium mt-1 pt-1 border-t border-slate-200/80">
                                    Pesan: "{{ $donasi->pesan }}"
                                </p>
                            @endif
                        </div>
                    </div>

                    <!-- Center & Right: Signatures (6 cols) -->
                    <div class="lg:col-span-6 grid grid-cols-2 gap-4 text-center text-xs">
                        <!-- Donatur -->
                        <div class="flex flex-col justify-between h-32">
                            <p class="text-slate-500 font-semibold text-[11px]">Yang Menyerahkan (Donatur),</p>
                            <p class="text-slate-300 font-medium italic text-[11px]">[ Tanda Tangan ]</p>
                            <div class="border-t border-slate-300 pt-1">
                                <p class="font-bold text-slate-800 text-[11px] truncate uppercase">
                                    {{ $donasi->is_anonim ? 'Hamba Allah' : $donasi->nama }}
                                </p>
                                <p class="text-[10px] text-slate-400">Donatur</p>
                            </div>
                        </div>

                        <!-- Bendahara Ambulans Siaga -->
                        <div class="flex flex-col justify-between h-32 relative">
                            <p class="text-slate-500 font-semibold text-[11px]">
                                Posko Terpadu, {{ $tanggalIndo }}<br>
                                <span class="text-slate-600 font-bold">Petugas Penerima / Bendahara,</span>
                            </p>
                            
                            <!-- Stamp/Signature Element -->
                            <div class="flex items-center justify-center my-auto">
                                <div class="px-2.5 py-1 rounded-md border border-red-500/80 text-red-600 text-[10px] font-black uppercase tracking-wider rotate-[-5deg] bg-red-50/40">
                                    LUNAS / TERVERIFIKASI
                                </div>
                            </div>

                            <div class="border-t border-slate-800 pt-1">
                                <p class="font-black text-slate-900 text-[11px] uppercase">
                                    BENDAHARA AMBULANS SIAGA
                                </p>
                                <p class="text-[10px] text-slate-500 font-medium">Pengurus & Pengelola Donasi</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</body>
</html>
