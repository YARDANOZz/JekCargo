@extends('layouts.app')

@section('content')
<div class="space-y-12">

    <!-- Bagian Hero dengan Gradasi Emerald-Teal -->
    <div class="relative overflow-hidden rounded-3xl gradient-brand text-white p-8 md:p-14 shadow-2xl shadow-emerald-950/20">
        <!-- Lingkaran dekoratif latar belakang -->
        <div class="absolute -right-16 -top-16 w-80 h-80 rounded-full bg-white/5 blur-2xl pointer-events-none"></div>
        <div class="absolute left-1/2 -bottom-20 w-96 h-96 rounded-full bg-emerald-400/10 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-3xl mx-auto text-center space-y-6">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs font-semibold uppercase tracking-wider text-emerald-200">
                <i class="fa-solid fa-satellite-dish text-emerald-300 animate-pulse"></i> Visibilitas & Pelacakan Pengiriman Global
            </div>

            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight">
                Lacak Setiap Muatan dengan <span class="text-emerald-300">JekCargo</span>
            </h1>

            <p class="text-emerald-100 text-base sm:text-lg max-w-2xl mx-auto leading-relaxed">
                Visibilitas penuh siklus hidup pengiriman, pelacakan multi-moda, peta rute Leaflet, peringatan keterlambatan deterministik, dan pembaruan cuaca pelabuhan secara langsung.
            </p>

            <!-- Bilah Pencarian Pelacakan Utama -->
            <div class="pt-4 max-w-xl mx-auto">
                <form action="{{ route('public.track') }}" method="GET" class="relative flex flex-col sm:flex-row gap-2 bg-white/95 backdrop-blur-md p-2 rounded-2xl shadow-2xl border border-white/30">
                    <div class="relative flex-1 flex items-center">
                        <i class="fa-solid fa-barcode text-slate-400 text-lg ml-3"></i>
                        <input type="text" name="number" required placeholder="Masukkan nomor pengiriman (mis. JKC-2024-001)"
                               class="w-full pl-3 pr-4 py-3 text-slate-800 placeholder-slate-400 font-medium text-sm focus:outline-none bg-transparent">
                    </div>
                    <button type="submit" class="px-6 py-3 rounded-xl gradient-card text-white font-bold text-sm shadow-md hover:scale-[1.02] active:scale-[0.98] transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-magnifying-glass"></i> Lacak Muatan
                    </button>
                </form>

                <!-- Pil Demo yang Dapat Diklik -->
                <div class="mt-4 flex flex-wrap items-center justify-center gap-2 text-xs text-emerald-100">
                    <span class="font-semibold text-emerald-200">Nomor demo:</span>
                    @forelse($sampleShipments->take(4) as $s)
                        <a href="{{ route('public.track', ['number' => $s->shipment_number]) }}"
                           class="px-2.5 py-1 rounded-lg bg-white/10 hover:bg-white/20 border border-white/20 font-mono transition">
                            {{ $s->shipment_number }}
                        </a>
                    @empty
                        <span class="opacity-75">Seed data demo untuk melihat nomor langsung</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Platform Langsung -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition text-center sm:text-left">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3 mx-auto sm:mx-0">
                <i class="fa-solid fa-boxes-stacked text-xl"></i>
            </div>
            <div class="text-3xl font-extrabold text-slate-800">{{ $stats['total_shipments'] }}</div>
            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mt-1">Total Pengiriman Dikelola</div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition text-center sm:text-left">
            <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center mb-3 mx-auto sm:mx-0">
                <i class="fa-solid fa-ship text-xl"></i>
            </div>
            <div class="text-3xl font-extrabold text-slate-800">{{ $stats['in_transit'] }}</div>
            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mt-1">Muatan Dalam Perjalanan</div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition text-center sm:text-left">
            <div class="w-12 h-12 rounded-xl bg-green-50 text-green-600 flex items-center justify-center mb-3 mx-auto sm:mx-0">
                <i class="fa-solid fa-circle-check text-xl"></i>
            </div>
            <div class="text-3xl font-extrabold text-slate-800">{{ $stats['delivered'] }}</div>
            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mt-1">Pengiriman Terselesaikan</div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm hover:shadow-md transition text-center sm:text-left">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3 mx-auto sm:mx-0">
                <i class="fa-solid fa-network-wired text-xl"></i>
            </div>
            <div class="text-3xl font-extrabold text-slate-800">{{ $stats['carriers_count'] }}</div>
            <div class="text-xs font-semibold text-slate-400 uppercase tracking-wider mt-1">Operator Terintegrasi</div>
        </div>
    </div>

    <!-- Grid Fitur Utama -->
    <div class="space-y-6">
        <div class="text-center max-w-xl mx-auto">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight">Arsitektur Visibilitas Enterprise</h2>
            <p class="text-sm text-slate-500 mt-2">Dibangun mengikuti seluruh spesifikasi proyek akhir Pemrograman Web 2</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center">
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-base">OpenStreetMap & Leaflet.js</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Peta rute interaktif menampilkan pelabuhan asal, titik transit, dan terminal tujuan dengan detail popup dinamis.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-base">Mesin ETA & Keterlambatan Deterministik</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Kalkulasi ETA berbasis aturan membandingkan estimasi kedatangan dengan jadwal pengiriman, mengategorikan keterlambatan ke RENDAH, SEDANG, dan TINGGI.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-base">Manajemen Insiden</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Lacak penahanan bea cukai, keterlambatan cuaca, kemacetan pelabuhan, dan muatan rusak dengan status siklus hidup (OPEN &rarr; INVESTIGATING &rarr; RESOLVED).
                </p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-lg bg-sky-100 text-sky-700 flex items-center justify-center">
                    <i class="fa-solid fa-cloud-sun"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-base">API Cuaca Open-Meteo Langsung</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Pemantauan cuaca real-time untuk lokasi pelabuhan dengan ketahanan timeout otomatis dan deteksi cuaca buruk.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center">
                    <i class="fa-solid fa-code"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-base">Laravel Sanctum REST API</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Endpoint API teraman untuk autentikasi, siklus hidup pengiriman, checkpoint, dan integrasi operator dengan paginasi sisi server.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm space-y-3">
                <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <h3 class="font-bold text-slate-800 text-base">Kontrol Akses Berbasis Peran (RBAC)</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Isolasi akses yang diterapkan server untuk akun Administrator, Operator Logistik, dan Pelanggan dengan pencatatan audit komprehensif.
                </p>
            </div>
        </div>
    </div>

    <!-- Tabel Tampilan Pengiriman Aktif -->
    @if($sampleShipments->isNotEmpty())
        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-800 text-base">Visibilitas Pengiriman Terkini</h3>
                    <p class="text-xs text-slate-400">Klik nomor pelacakan untuk melihat timeline rute lengkap dan peta</p>
                </div>
                <a href="{{ route('login') }}" class="text-xs font-bold text-emerald-700 hover:underline">
                    Akses Dasbor &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 uppercase tracking-wider border-b border-slate-100">
                            <th class="pb-3 font-semibold">No. Pengiriman</th>
                            <th class="pb-3 font-semibold">Operator</th>
                            <th class="pb-3 font-semibold">Rute</th>
                            <th class="pb-3 font-semibold">Status</th>
                            <th class="pb-3 font-semibold">Estimasi Tiba</th>
                            <th class="pb-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($sampleShipments as $shipment)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3 font-mono font-bold text-emerald-700">
                                    <a href="{{ route('public.track', ['number' => $shipment->shipment_number]) }}" class="hover:underline">
                                        {{ $shipment->shipment_number }}
                                    </a>
                                </td>
                                <td class="py-3 font-medium text-slate-700">
                                    {{ $shipment->carrier?->name ?? 'Logistik Langsung' }}
                                </td>
                                <td class="py-3 text-slate-600">
                                    {{ $shipment->originLocation?->city ?? 'Asal' }} &rarr; {{ $shipment->destinationLocation?->city ?? 'Tujuan' }}
                                </td>
                                <td class="py-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold
                                        @if($shipment->current_status === 'DELIVERED') bg-emerald-100 text-emerald-800
                                        @elseif($shipment->current_status === 'IN_TRANSIT') bg-sky-100 text-sky-800
                                        @elseif($shipment->current_status === 'EXCEPTION') bg-rose-100 text-rose-800
                                        @else bg-slate-100 text-slate-800 @endif">
                                        {{ $shipment->current_status }}
                                    </span>
                                </td>
                                <td class="py-3 text-slate-500">
                                    {{ $shipment->expected_arrival->format('d M Y') }}
                                </td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('public.track', ['number' => $shipment->shipment_number]) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 hover:text-emerald-900 bg-emerald-50 px-2.5 py-1 rounded-lg">
                                        <i class="fa-solid fa-eye text-[10px]"></i> Lacak
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>
@endsection
