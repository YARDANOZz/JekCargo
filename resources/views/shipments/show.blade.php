@extends('layouts.app')

@section('content')
<div class="space-y-6" x-data="{ trackingModal: false, exceptionModal: false }">

    <!-- Bilah Navigasi & Aksi -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('shipments.index') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-700 transition inline-flex items-center gap-1 mb-1">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Pengiriman
            </a>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">
                    Pengiriman #{{ $shipment->shipment_number }}
                </h1>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                    @if($shipment->current_status === 'DELIVERED') bg-emerald-100 text-emerald-800
                    @elseif($shipment->current_status === 'IN_TRANSIT') bg-sky-100 text-sky-800
                    @elseif($shipment->current_status === 'EXCEPTION') bg-rose-100 text-rose-800
                    @else bg-slate-100 text-slate-800 @endif">
                    {{ $shipment->current_status }}
                </span>
            </div>
        </div>

        @if(!auth()->user()->isCustomer())
            <div class="flex items-center gap-2">
                <button type="button" @click="trackingModal = true" class="px-3.5 py-2 rounded-xl gradient-brand text-white font-bold text-xs shadow hover:scale-[1.02] transition inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-location-crosshairs"></i> Catat Checkpoint
                </button>
                <button type="button" @click="exceptionModal = true" class="px-3.5 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs shadow hover:scale-[1.02] transition inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-triangle-exclamation"></i> Laporkan Insiden
                </button>
                <a href="{{ route('shipments.edit', $shipment) }}" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 font-bold text-xs shadow-sm hover:bg-slate-50 transition inline-flex items-center gap-1">
                    <i class="fa-solid fa-pen"></i> Edit
                </a>
            </div>
        @endif
    </div>

    <!-- Kartu Peringatan Keterlambatan (Jika Terlambat) -->
    @if($shipment->is_delayed)
        <div class="rounded-2xl bg-amber-50 border border-amber-200 p-4 shadow-sm flex items-start justify-between text-amber-950">
            <div class="flex items-start gap-3">
                <i class="fa-solid fa-triangle-exclamation text-amber-600 text-xl mt-0.5"></i>
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-amber-800">
                        Peringatan Keterlambatan Deterministik: +{{ $shipment->delay_hours }} Jam (Tingkat: {{ $shipment->delay_severity }})
                    </div>
                    <p class="text-xs text-amber-900 mt-0.5">{{ $shipment->delay_reason ?? 'Estimasi kedatangan melebihi jadwal kedatangan.' }}</p>
                </div>
            </div>
            <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-amber-200 text-amber-900 font-bold">Mesin Aturan ETA</span>
        </div>
    @endif

    <!-- Kartu Metrik Utama -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pelanggan / Penerima</div>
            <div class="text-sm font-extrabold text-slate-800 mt-1 truncate">{{ $shipment->user?->name }}</div>
            <div class="text-[10px] text-slate-500 truncate">{{ $shipment->user?->company ?? $shipment->user?->email }}</div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Operator / Moda</div>
            <div class="text-sm font-extrabold text-slate-800 mt-1 truncate">{{ $shipment->carrier?->name ?? 'Langsung' }}</div>
            <div class="text-[10px] text-slate-500 truncate">{{ $shipment->cargo_type }}</div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Berat & Volume</div>
            <div class="text-sm font-extrabold text-slate-800 mt-1">{{ number_format($shipment->weight_kg, 1) }} kg</div>
            <div class="text-[10px] text-slate-500">{{ number_format($shipment->volume_cbm, 1) }} CBM</div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Estimasi Kedatangan</div>
            <div class="text-sm font-extrabold text-slate-800 mt-1">{{ $shipment->estimated_arrival->format('d M Y, H:i') }}</div>
            <div class="text-[10px] text-slate-500">Jadwal: {{ $shipment->expected_arrival->format('d M, H:i') }}</div>
        </div>
    </div>

    <!-- Kartu Widget Cuaca -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Cuaca Pelabuhan Asal ({{ $shipment->originLocation?->city }})</span>
                @if($originWeather)
                    <div class="flex items-center gap-3 mt-1">
                        <div class="text-2xl font-black text-slate-800">{{ $originWeather['temperature'] }}°C</div>
                        <div class="text-xs text-slate-600">
                            <span class="font-bold">{{ $originWeather['condition'] }}</span>
                            <span class="text-[10px] text-slate-400 block">Angin: {{ $originWeather['wind_speed'] }} km/j</span>
                        </div>
                    </div>
                @endif
            </div>
            <i class="fa-solid fa-cloud-sun text-2xl text-emerald-600"></i>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Cuaca Tujuan ({{ $shipment->destinationLocation?->city }})</span>
                @if($destWeather)
                    <div class="flex items-center gap-3 mt-1">
                        <div class="text-2xl font-black text-slate-800">{{ $destWeather['temperature'] }}°C</div>
                        <div class="text-xs text-slate-600">
                            <span class="font-bold">{{ $destWeather['condition'] }}</span>
                            <span class="text-[10px] text-slate-400 block">Angin: {{ $destWeather['wind_speed'] }} km/j</span>
                        </div>
                    </div>
                @endif
            </div>
            <i class="fa-solid fa-water text-2xl text-teal-600"></i>
        </div>
    </div>

    <!-- Peta Interaktif & Timeline -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Peta Leaflet (2 Kolom) -->
        <div class="lg:col-span-2 bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-slate-800 text-base">Peta Pelacakan Rute</h3>
                <span class="text-xs font-semibold px-2 py-0.5 rounded bg-emerald-50 text-emerald-700">OpenStreetMap</span>
            </div>
            <div id="shipmentMap" class="w-full h-96 rounded-2xl border border-slate-200 z-10"></div>
        </div>

        <!-- Timeline Vertikal (1 Kolom) -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex flex-col">
            <div class="flex items-center justify-between mb-4 pb-2 border-b border-slate-100">
                <h3 class="font-bold text-slate-800 text-base">Timeline Checkpoint</h3>
                <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800">
                    {{ $shipment->trackingEvents->count() }} catatan
                </span>
            </div>

            <div class="flex-1 overflow-y-auto max-h-[420px] pr-2 space-y-6">
                @forelse($shipment->trackingEvents->sortByDesc('event_time') as $event)
                    <div class="relative pl-6 before:absolute before:left-2 before:top-2 before:bottom-0 before:w-0.5 before:bg-slate-200 last:before:hidden">
                        <div class="absolute left-0 top-1 w-4 h-4 rounded-full border-2 border-white shadow-sm flex items-center justify-center
                            @if($event->status === 'DELIVERED') bg-emerald-500
                            @elseif($event->event_type === 'EXCEPTION') bg-rose-500
                            @else bg-teal-500 @endif">
                        </div>

                        <div>
                            <div class="flex items-center justify-between">
                                <span class="font-extrabold text-xs text-slate-800 uppercase tracking-wider">{{ $event->status }}</span>
                                <span class="text-[10px] text-slate-400 font-medium">{{ $event->event_time->format('d M, H:i') }}</span>
                            </div>
                            <div class="text-xs font-semibold text-emerald-700 mt-0.5">
                                {{ $event->location_name }}
                            </div>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                {{ $event->description }}
                            </p>
                            @if($event->creator)
                                <span class="text-[9px] text-slate-400 block mt-1">Dicatat oleh {{ $event->creator->name }}</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-xs text-slate-400">Belum ada kejadian tercatat.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Grid Item Manifes & Insiden -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Tabel Manifes (2 Kolom) -->
        <div class="lg:col-span-2 bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-4">
            <h3 class="font-bold text-slate-800 text-base">Manifes Item Muatan</h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 uppercase tracking-wider border-b border-slate-100">
                            <th class="pb-3 font-semibold">Item</th>
                            <th class="pb-3 font-semibold">Jml</th>
                            <th class="pb-3 font-semibold">Berat</th>
                            <th class="pb-3 font-semibold">Volume</th>
                            <th class="pb-3 font-semibold">Kode HS</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($shipment->items as $item)
                            <tr>
                                <td class="py-3 font-medium text-slate-800">{{ $item->item_name }}</td>
                                <td class="py-3 font-mono font-bold text-slate-700">{{ $item->quantity }}</td>
                                <td class="py-3 text-slate-600">{{ number_format($item->weight_kg, 1) }} kg</td>
                                <td class="py-3 text-slate-600">{{ number_format($item->volume_cbm, 1) }} m³</td>
                                <td class="py-3 font-mono text-slate-500">{{ $item->hs_code ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-slate-400">Manifes Kontainer Standar</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Riwayat Insiden (1 Kolom) -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-4">
            <h3 class="font-bold text-slate-800 text-base">Riwayat Insiden</h3>

            @forelse($shipment->exceptions as $exc)
                <div class="p-3.5 rounded-2xl border text-xs space-y-1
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
                        Terdeteksi: {{ $exc->detected_at->format('d M H:i') }}
                    </div>

                    @if(!auth()->user()->isCustomer() && $exc->status !== 'RESOLVED')
                        <form action="{{ route('exceptions.update', $exc) }}" method="POST" class="pt-2">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="RESOLVED">
                            <input type="text" name="resolution_notes" placeholder="Catatan penyelesaian..." required class="w-full px-2 py-1 text-[11px] rounded border border-rose-300 mb-1">
                            <button type="submit" class="w-full py-1 rounded bg-emerald-600 text-white font-bold text-[10px]">
                                Tandai Selesai
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="p-6 text-center text-xs text-slate-400">
                    Tidak ada insiden tercatat.
                </div>
            @endforelse
        </div>

    </div>

    <!-- Modal: Tambah Kejadian Pelacakan -->
    <div x-show="trackingModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl" @click.outside="trackingModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-slate-800 text-base">Tambah Checkpoint Pelacakan</h3>
                <button @click="trackingModal = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form action="{{ route('shipments.tracking.store', $shipment) }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Jenis Kejadian *</label>
                    <select name="event_type" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                        <option value="CHECKPOINT">CHECKPOINT (Dalam Perjalanan)</option>
                        <option value="STATUS_CHANGE">STATUS_CHANGE</option>
                        <option value="DEPARTURE">DEPARTURE (Keberangkatan)</option>
                        <option value="ARRIVAL">ARRIVAL (Kedatangan)</option>
                        <option value="CUSTOMS">CUSTOMS (Bea Cukai)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Status Pengiriman Baru *</label>
                    <select name="status" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 font-bold text-emerald-800">
                        <option value="{{ $shipment->current_status }}">Pertahankan ({{ $shipment->current_status }})</option>
                        <option value="BOOKED">BOOKED</option>
                        <option value="PICKED_UP">PICKED_UP</option>
                        <option value="IN_TRANSIT">IN_TRANSIT</option>
                        <option value="DELIVERED">DELIVERED</option>
                        <option value="EXCEPTION">EXCEPTION</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Nama Lokasi *</label>
                    <input type="text" name="location_name" placeholder="mis. Checkpoint Selat Malaka" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Lintang (Latitude)</label>
                        <input type="number" step="0.000001" name="latitude" placeholder="mis. 1.290270" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Bujur (Longitude)</label>
                        <input type="number" step="0.000001" name="longitude" placeholder="mis. 103.851959" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Waktu Kejadian *</label>
                    <input type="datetime-local" name="event_time" value="{{ now()->format('Y-m-d\TH:i') }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Deskripsi / Detail Log *</label>
                    <textarea name="description" rows="2" placeholder="Kapal berangkat dari pelabuhan setelah pemeriksaan bea cukai..." required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200"></textarea>
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" @click="trackingModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl gradient-brand text-white font-bold text-xs shadow">Simpan Checkpoint</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Laporkan Insiden -->
    <div x-show="exceptionModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-2xl" @click.outside="exceptionModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-extrabold text-slate-800 text-base">Laporkan Insiden Operasional</h3>
                <button @click="exceptionModal = false" class="text-slate-400 hover:text-slate-600"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form action="{{ route('shipments.exceptions.store', $shipment) }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Jenis Insiden *</label>
                    <select name="exception_type" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                        <option value="CUSTOMS_HOLD">CUSTOMS_HOLD (Penahanan bea cukai)</option>
                        <option value="WEATHER_DELAY">WEATHER_DELAY (Keterlambatan cuaca buruk)</option>
                        <option value="PORT_CONGESTION">PORT_CONGESTION (Kepadatan dermaga pelabuhan)</option>
                        <option value="DAMAGED">DAMAGED (Kerusakan muatan dilaporkan)</option>
                        <option value="MISROUTED">MISROUTED (Kesalahan rute operator)</option>
                        <option value="DOCUMENTATION_ISSUE">DOCUMENTATION_ISSUE (Dokumen pengiriman kurang)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Tingkat Keparahan *</label>
                    <select name="severity" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                        <option value="LOW">LOW (Rendah)</option>
                        <option value="MEDIUM" selected>MEDIUM (Sedang)</option>
                        <option value="HIGH">HIGH (Tinggi)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Waktu Terdeteksi *</label>
                    <input type="datetime-local" name="detected_at" value="{{ now()->format('Y-m-d\TH:i') }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                </div>

                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Deskripsi & Catatan Insiden *</label>
                    <textarea name="description" rows="3" placeholder="Jelaskan keterlambatan atau anomali operasional..." required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200"></textarea>
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" @click="exceptionModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 text-white font-bold text-xs shadow hover:bg-rose-700">Kirim Insiden</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection

@push('scripts')
@if(!empty($routePoints) && count($routePoints) > 0)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const routeData = @json($routePoints);
        if (routeData.length === 0) return;

        const map = L.map('shipmentMap').setView([routeData[0].lat, routeData[0].lng], 4);

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        const latLngs = [];

        routeData.forEach((point, index) => {
            const latLng = [point.lat, point.lng];
            latLngs.push(latLng);

            let markerColor = '#0d9488';
            let label = `Checkpoint: ${point.name}`;

            if (point.type === 'origin') {
                markerColor = '#059669';
                label = `<strong>Asal:</strong> ${point.name}`;
            } else if (point.type === 'destination') {
                markerColor = '#e11d48';
                label = `<strong>Tujuan:</strong> ${point.name}`;
            }

            const circleMarker = L.circleMarker(latLng, {
                radius: 7,
                fillColor: markerColor,
                color: '#ffffff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.9
            }).addTo(map);

            circleMarker.bindPopup(`
                <div class="text-xs">
                    <div>${label}</div>
                    ${point.status ? `<div class="text-[10px] text-slate-500 font-bold mt-1">Status: ${point.status}</div>` : ''}
                    ${point.time ? `<div class="text-[10px] text-slate-400">${point.time}</div>` : ''}
                    ${point.desc ? `<div class="text-[10px] text-slate-600 mt-1">${point.desc}</div>` : ''}
                </div>
            `);

            if (index === 0 || index === routeData.length - 1) {
                circleMarker.openPopup();
            }
        });

        const polyline = L.polyline(latLngs, {
            color: '#047857',
            weight: 3,
            opacity: 0.8,
            dashArray: '6, 6'
        }).addTo(map);

        map.fitBounds(polyline.getBounds(), { padding: [40, 40] });
    });
</script>
@endif
@endpush
