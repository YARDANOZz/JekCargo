@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Kembali & Bilah Pencarian Baru -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-emerald-700 transition">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
        </a>

        <form action="{{ route('public.track') }}" method="GET" class="w-full sm:w-auto flex items-center gap-2">
            <div class="relative flex-1 sm:w-72">
                <i class="fa-solid fa-barcode text-slate-400 text-xs absolute left-3 top-3"></i>
                <input type="text" name="number" value="{{ $searchedNumber ?? '' }}" placeholder="Lacak pengiriman lain..."
                       class="w-full pl-8 pr-3 py-2 text-xs rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 shadow-sm font-mono">
            </div>
            <button type="submit" class="px-4 py-2 rounded-xl gradient-brand text-white font-bold text-xs shadow hover:scale-[1.02] transition">
                Cari
            </button>
        </form>
    </div>

    @if(!$shipment)
        <!-- Status Tidak Ditemukan -->
        <div class="bg-white rounded-3xl p-12 text-center border border-slate-200 shadow-sm max-w-lg mx-auto space-y-4">
            <div class="w-16 h-16 rounded-2xl bg-rose-50 text-rose-500 flex items-center justify-center mx-auto text-2xl">
                <i class="fa-solid fa-magnifying-glass-chart"></i>
            </div>
            <h2 class="text-xl font-extrabold text-slate-800">Pengiriman Tidak Ditemukan</h2>
            <p class="text-xs text-slate-500">
                Kami tidak dapat menemukan catatan yang cocok dengan <span class="font-mono font-bold text-slate-700">"{{ $searchedNumber }}"</span>.
                Mohon verifikasi nomor pelacakan pengiriman.
            </p>
            <a href="{{ route('home') }}" class="inline-block px-5 py-2.5 rounded-xl gradient-brand text-white text-xs font-bold shadow">
                Coba Pengiriman Demo
            </a>
        </div>
    @else
        <!-- Detail Pengiriman Ditemukan -->

        <!-- Banner Header Atas -->
        <div class="rounded-3xl gradient-brand text-white p-6 sm:p-8 shadow-xl">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="text-xs uppercase tracking-wider font-bold px-3 py-1 rounded-full bg-white/15 backdrop-blur-sm border border-white/20">
                            Pelacakan Pengiriman
                        </span>
                        <span class="text-xs font-mono font-bold text-emerald-200">#{{ $shipment->shipment_number }}</span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-2 flex items-center gap-3">
                        <span>{{ $shipment->originLocation?->city ?? 'Asal' }}</span>
                        <i class="fa-solid fa-arrow-right text-emerald-300 text-lg"></i>
                        <span>{{ $shipment->destinationLocation?->city ?? 'Tujuan' }}</span>
                    </h1>

                    <p class="text-xs text-emerald-100 mt-1">
                        Operator: <strong class="text-white">{{ $shipment->carrier?->name ?? 'Logistik Langsung' }}</strong>
                        &bull; Jenis: {{ $shipment->cargo_type }}
                        &bull; Dipesan pada {{ $shipment->created_at->format('d M Y') }}
                    </p>
                </div>

                <!-- Lencana Status & Keterlambatan -->
                <div class="flex flex-col sm:flex-row md:flex-col items-start md:items-end gap-2">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-white text-slate-900 shadow-md">
                        <span class="w-3 h-3 rounded-full
                            @if($shipment->current_status === 'DELIVERED') bg-emerald-500 animate-none
                            @elseif($shipment->current_status === 'EXCEPTION') bg-rose-500 animate-ping
                            @else bg-teal-500 animate-pulse @endif"></span>
                        <span class="text-sm font-black tracking-wide">{{ $shipment->current_status }}</span>
                    </div>

                    @if($shipment->is_delayed)
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-amber-400 text-amber-950 font-bold text-xs shadow-sm">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                            <span>TERLAMBAT +{{ $shipment->delay_hours }}j ({{ $shipment->delay_severity }})</span>
                        </div>
                    @else
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-emerald-400/20 text-emerald-200 border border-emerald-400/30 text-xs font-semibold">
                            <i class="fa-solid fa-check"></i> Sesuai Jadwal
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Kartu Jadwal & Cuaca Pelabuhan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Estimasi Keberangkatan -->
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Estimasi Keberangkatan</div>
                <div class="text-base font-extrabold text-slate-800 mt-1">
                    {{ $shipment->expected_departure->format('d M Y, H:i') }}
                </div>
                <div class="text-xs text-slate-500 mt-1">
                    {{ $shipment->originLocation?->name }}
                </div>
            </div>

            <!-- ETA vs Estimasi Kedatangan -->
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
                <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Estimasi Kedatangan (ETA)</div>
                <div class="text-base font-extrabold text-slate-800 mt-1">
                    {{ $shipment->estimated_arrival->format('d M Y, H:i') }}
                </div>
                <div class="text-xs text-slate-500 mt-1">
                    Jadwal: {{ $shipment->expected_arrival->format('d M, H:i') }}
                </div>
            </div>

            <!-- Cuaca Langsung di Asal -->
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Cuaca Asal</div>
                    <span class="text-[9px] px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 font-semibold">Open-Meteo</span>
                </div>
                @if($originWeather)
                    <div class="flex items-center gap-3 mt-1">
                        <div class="text-2xl font-black text-slate-800">{{ $originWeather['temperature'] }}°C</div>
                        <div class="text-xs text-slate-600 leading-tight">
                            <div class="font-bold">{{ $originWeather['condition'] }}</div>
                            <div class="text-[10px] text-slate-400">Angin: {{ $originWeather['wind_speed'] }} km/j</div>
                        </div>
                    </div>
                @else
                    <div class="text-xs text-slate-400 mt-2">Cuaca tidak tersedia</div>
                @endif
            </div>

            <!-- Cuaca Langsung di Tujuan -->
            <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Cuaca Tujuan</div>
                    <span class="text-[9px] px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 font-semibold">Open-Meteo</span>
                </div>
                @if($destWeather)
                    <div class="flex items-center gap-3 mt-1">
                        <div class="text-2xl font-black text-slate-800">{{ $destWeather['temperature'] }}°C</div>
                        <div class="text-xs text-slate-600 leading-tight">
                            <div class="font-bold">{{ $destWeather['condition'] }}</div>
                            <div class="text-[10px] text-slate-400">Angin: {{ $destWeather['wind_speed'] }} km/j</div>
                        </div>
                    </div>
                @else
                    <div class="text-xs text-slate-400 mt-2">Cuaca tidak tersedia</div>
                @endif
            </div>
        </div>

        <!-- Grid Konten Utama: Peta & Timeline -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Peta Leaflet Interaktif (2 Kolom di LG) -->
            <div class="lg:col-span-2 bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex flex-col">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-slate-800 text-base">Peta Transit Interaktif</h3>
                        <p class="text-xs text-slate-400">Visualisasi rute Leaflet.js + OpenStreetMap</p>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Asal
                        </span>
                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-teal-700">
                            <span class="w-2.5 h-2.5 rounded-full bg-teal-500"></span> Checkpoint
                        </span>
                        <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-rose-700">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Tujuan
                        </span>
                    </div>
                </div>

                <!-- Wadah Peta -->
                <div id="shipmentMap" class="w-full h-96 rounded-2xl overflow-hidden border border-slate-200 z-10"></div>
            </div>

            <!-- Timeline Vertikal (1 Kolom di LG) -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex flex-col">
                <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
                    <h3 class="font-bold text-slate-800 text-base">Riwayat Pelacakan</h3>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700">
                        {{ $shipment->trackingEvents->count() }} kejadian
                    </span>
                </div>

                <div class="flex-1 overflow-y-auto max-h-[420px] pr-2 space-y-6">
                    @forelse($shipment->trackingEvents->sortByDesc('event_time') as $event)
                        <div class="relative pl-6 before:absolute before:left-2 before:top-2 before:bottom-0 before:w-0.5 before:bg-slate-200 last:before:hidden">
                            <!-- Penanda Titik -->
                            <div class="absolute left-0 top-1 w-4 h-4 rounded-full border-2 border-white shadow-sm flex items-center justify-center
                                @if($event->status === 'DELIVERED') bg-emerald-500
                                @elseif($event->event_type === 'EXCEPTION') bg-rose-500
                                @else bg-teal-500 @endif">
                            </div>

                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="font-extrabold text-xs text-slate-800 uppercase tracking-wider">{{ $event->status }}</span>
                                    <span class="text-[10px] text-slate-400 font-medium">{{ $event->event_time->format('d M Y, H:i') }}</span>
                                </div>
                                <div class="text-xs font-semibold text-emerald-700 mt-0.5">
                                    <i class="fa-solid fa-location-dot text-[10px] mr-1"></i>{{ $event->location_name }}
                                </div>
                                <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                    {{ $event->description }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-xs text-slate-400">Belum ada checkpoint tercatat.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Manifes Muatan & Detail Insiden -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Item Manifes Muatan (2 Kolom) -->
            <div class="lg:col-span-2 bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-slate-800 text-base">Manifes Muatan</h3>
                        <p class="text-xs text-slate-400">Total Berat: {{ number_format($shipment->weight_kg, 2) }} kg &bull; Volume: {{ number_format($shipment->volume_cbm, 2) }} CBM</p>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-xl bg-slate-100 text-slate-700 font-mono">
                        {{ $shipment->items->count() }} item
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="text-slate-400 uppercase tracking-wider border-b border-slate-100">
                                <th class="pb-3 font-semibold">Deskripsi Item</th>
                                <th class="pb-3 font-semibold">Jml</th>
                                <th class="pb-3 font-semibold">Berat</th>
                                <th class="pb-3 font-semibold">Volume</th>
                                <th class="pb-3 font-semibold">Kode HS</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($shipment->items as $item)
                                <tr>
                                    <td class="py-3 font-medium text-slate-800">
                                        {{ $item->item_name }}
                                        @if($item->description)
                                            <span class="block text-[10px] text-slate-400">{{ $item->description }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3 font-mono font-bold text-slate-700">{{ $item->quantity }}</td>
                                    <td class="py-3 text-slate-600">{{ number_format($item->weight_kg, 1) }} kg</td>
                                    <td class="py-3 text-slate-600">{{ number_format($item->volume_cbm, 1) }} m³</td>
                                    <td class="py-3 font-mono text-slate-500">{{ $item->hs_code ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-center text-slate-400">Muatan Kontainer Standar</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Insiden & Catatan Operasional (1 Kolom) -->
            <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-4">
                <h3 class="font-bold text-slate-800 text-base">Insiden & Kejadian</h3>

                @if($shipment->exceptions->isEmpty())
                    <div class="p-6 rounded-2xl bg-emerald-50/50 border border-emerald-100 text-center space-y-2">
                        <i class="fa-solid fa-shield-check text-emerald-600 text-2xl"></i>
                        <p class="text-xs font-bold text-emerald-800">Tidak Ada Insiden Aktif</p>
                        <p class="text-[11px] text-emerald-600">Operasi transit berjalan normal tanpa insiden tercatat.</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach($shipment->exceptions as $exc)
                            <div class="p-4 rounded-2xl border text-xs space-y-1
                                @if($exc->status === 'RESOLVED') bg-slate-50 border-slate-200 text-slate-600
                                @else bg-rose-50 border-rose-200 text-rose-900 @endif">
                                <div class="flex items-center justify-between font-bold">
                                    <span>{{ $exc->exception_type }}</span>
                                    <span class="text-[10px] px-2 py-0.5 rounded-full
                                        @if($exc->status === 'RESOLVED') bg-emerald-100 text-emerald-800
                                        @else bg-rose-200 text-rose-900 @endif">
                                        {{ $exc->status }}
                                    </span>
                                </div>
                                <p class="text-[11px] opacity-90">{{ $exc->description }}</p>
                                <div class="text-[10px] text-slate-400 pt-1">
                                    Terdeteksi: {{ $exc->detected_at->format('d M Y, H:i') }}
                                    @if($exc->resolved_at)
                                        &bull; Diselesaikan: {{ $exc->resolved_at->format('d M, H:i') }}
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>

    @endif

</div>
@endsection

@push('scripts')
@if(!empty($routePoints) && count($routePoints) > 0)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const routeData = @json($routePoints);

        if (routeData.length === 0) return;

        // Inisialisasi Peta
        const map = L.map('shipmentMap').setView([routeData[0].lat, routeData[0].lng], 4);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        const latLngs = [];

        routeData.forEach((point, index) => {
            const latLng = [point.lat, point.lng];
            latLngs.push(latLng);

            // Warna marker kustom
            let markerColor = '#0d9488'; // checkpoint
            let label = `Checkpoint: ${point.name}`;

            if (point.type === 'origin') {
                markerColor = '#059669';
                label = `<strong>Asal:</strong> ${point.name} (${point.city})`;
            } else if (point.type === 'destination') {
                markerColor = '#e11d48';
                label = `<strong>Tujuan:</strong> ${point.name} (${point.city})`;
            }

            const circleMarker = L.circleMarker(latLng, {
                radius: 7,
                fillColor: markerColor,
                color: '#ffffff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.9
            }).addTo(map);

            let popupContent = `<div class="text-xs">
                <div>${label}</div>
                ${point.status ? `<div class="text-[10px] text-slate-500 font-bold mt-1">Status: ${point.status}</div>` : ''}
                ${point.time ? `<div class="text-[10px] text-slate-400">${point.time}</div>` : ''}
                ${point.desc ? `<div class="text-[10px] text-slate-600 mt-1">${point.desc}</div>` : ''}
            </div>`;

            circleMarker.bindPopup(popupContent);

            if (index === 0 || index === routeData.length - 1) {
                circleMarker.openPopup();
            }
        });

        // Gambar polyline menghubungkan titik-titik
        const polyline = L.polyline(latLngs, {
            color: '#047857',
            weight: 3,
            opacity: 0.8,
            dashArray: '6, 6'
        }).addTo(map);

        // Sesuaikan batas peta
        map.fitBounds(polyline.getBounds(), { padding: [50, 50] });
    });
</script>
@endif
@endpush
