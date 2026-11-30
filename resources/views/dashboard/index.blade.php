@extends('layouts.app')

@section('content')
<div class="space-y-8">

    <!-- Header Dasbor -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-800 tracking-tight">
                Dasbor Visibilitas Operasional
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Peran: <span class="uppercase font-bold text-emerald-700">{{ auth()->user()->role }}</span>
                &bull; Cakupan Aktif: {{ $isCustomer ? 'Pengiriman Akun Saya' : 'Operasi Logistik Global' }}
            </p>
        </div>

        @if(!auth()->user()->isCustomer())
            <div class="flex items-center gap-2">
                <a href="{{ route('shipments.create') }}" class="px-4 py-2 rounded-xl gradient-brand text-white font-bold text-xs shadow-md hover:scale-[1.02] transition flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i> Pengiriman Baru
                </a>
            </div>
        @endif
    </div>

    <!-- Grid Kartu Metrik KPI -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Pengiriman</div>
            <div class="text-2xl font-black text-slate-800 mt-1">{{ $totalShipments }}</div>
            <div class="text-[10px] text-slate-500 mt-0.5">Aktif & diarsipkan</div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm">
            <div class="text-[10px] font-bold text-teal-600 uppercase tracking-wider">Dalam Perjalanan</div>
            <div class="text-2xl font-black text-teal-700 mt-1">{{ $inTransitCount }}</div>
            <div class="text-[10px] text-teal-600/70 mt-0.5">Perjalanan aktif</div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm">
            <div class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider">Terkirim</div>
            <div class="text-2xl font-black text-emerald-700 mt-1">{{ $deliveredCount }}</div>
            <div class="text-[10px] text-emerald-600/70 mt-0.5">Terminal selesai</div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm">
            <div class="text-[10px] font-bold text-amber-600 uppercase tracking-wider">Terlambat</div>
            <div class="text-2xl font-black text-amber-700 mt-1">{{ $delayedCount }}</div>
            <div class="text-[10px] text-amber-600/70 mt-0.5">ETA &gt; Jadwal</div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm">
            <div class="text-[10px] font-bold text-rose-600 uppercase tracking-wider">Insiden</div>
            <div class="text-2xl font-black text-rose-700 mt-1">{{ $openExceptionsCount }}</div>
            <div class="text-[10px] text-rose-600/70 mt-0.5">Terbuka & diselidiki</div>
        </div>

        <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm">
            <div class="text-[10px] font-bold text-emerald-800 uppercase tracking-wider">Tingkat Tepat Waktu</div>
            <div class="text-2xl font-black text-emerald-800 mt-1">{{ $metrics['on_time_rate'] }}%</div>
            <div class="text-[10px] text-slate-400 mt-0.5">Rata-rata keterlambatan: {{ $metrics['avg_delay_hours'] }}j</div>
        </div>
    </div>

    <!-- Baris Visualisasi Chart.js -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Grafik Distribusi Status -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-800 text-base">Pengiriman berdasarkan Status Siklus Hidup</h3>
                    <p class="text-xs text-slate-400">Distribusi status aktif dan terminal</p>
                </div>
                <span class="text-xs font-semibold px-2 py-0.5 rounded-lg bg-emerald-50 text-emerald-700">DB Langsung</span>
            </div>
            <div class="h-64 flex items-center justify-center">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <!-- Grafik Pembagian Operator -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-slate-800 text-base">Volume berdasarkan Operator Terintegrasi</h3>
                    <p class="text-xs text-slate-400">Alokasi operator dan volume muatan</p>
                </div>
                <span class="text-xs font-semibold px-2 py-0.5 rounded-lg bg-teal-50 text-teal-700">DB Langsung</span>
            </div>
            <div class="h-64 flex items-center justify-center">
                <canvas id="carrierChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Tabel Pengiriman Terbaru & Insiden -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Tabel Pengiriman Terbaru (2 Kolom) -->
        <div class="lg:col-span-2 bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-slate-800 text-base">Pengiriman Terbaru</h3>
                <a href="{{ route('shipments.index') }}" class="text-xs font-bold text-emerald-700 hover:underline">
                    Lihat Semua Pengiriman &rarr;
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
                            <th class="pb-3 font-semibold">ETA</th>
                            <th class="pb-3 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentShipments as $s)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3 font-mono font-bold text-emerald-800">
                                    <a href="{{ route('shipments.show', $s) }}" class="hover:underline">{{ $s->shipment_number }}</a>
                                </td>
                                <td class="py-3 font-medium text-slate-700">{{ $s->carrier?->name ?? 'Langsung' }}</td>
                                <td class="py-3 text-slate-600">{{ $s->originLocation?->city }} &rarr; {{ $s->destinationLocation?->city }}</td>
                                <td class="py-3">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold
                                        @if($s->current_status === 'DELIVERED') bg-emerald-100 text-emerald-800
                                        @elseif($s->current_status === 'IN_TRANSIT') bg-sky-100 text-sky-800
                                        @elseif($s->current_status === 'EXCEPTION') bg-rose-100 text-rose-800
                                        @else bg-slate-100 text-slate-800 @endif">
                                        {{ $s->current_status }}
                                    </span>
                                </td>
                                <td class="py-3 text-slate-500">
                                    {{ $s->estimated_arrival->format('d M, H:i') }}
                                    @if($s->is_delayed)
                                        <span class="text-[10px] text-amber-600 font-bold block">+{{ $s->delay_hours }}j</span>
                                    @endif
                                </td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('shipments.show', $s) }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900 bg-emerald-50 px-2 py-1 rounded-lg">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 text-center text-slate-400">Belum ada pengiriman terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Insiden Aktif - Aksi Cepat (1 Kolom) -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-slate-800 text-base">Insiden Aktif</h3>
                <a href="{{ route('exceptions.index') }}" class="text-xs font-bold text-amber-600 hover:underline">
                    Kelola &rarr;
                </a>
            </div>

            <div class="space-y-3">
                @forelse($activeExceptions as $exc)
                    <div class="p-3.5 rounded-2xl bg-amber-50/60 border border-amber-200 text-xs space-y-1">
                        <div class="flex items-center justify-between font-bold text-amber-950">
                            <span class="font-mono text-emerald-800">#{{ $exc->shipment->shipment_number }}</span>
                            <span class="text-[10px] px-2 py-0.5 rounded-full bg-amber-200 text-amber-900 font-bold">
                                {{ $exc->severity }}
                            </span>
                        </div>
                        <div class="font-bold text-amber-900">{{ $exc->exception_type }}</div>
                        <p class="text-[11px] text-amber-800 line-clamp-2 leading-relaxed">{{ $exc->description }}</p>
                        <div class="pt-1 flex items-center justify-between text-[10px] text-amber-700">
                            <span>Terdeteksi: {{ $exc->detected_at->format('d M H:i') }}</span>
                            <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="font-bold underline hover:text-amber-950">
                                Lihat &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400">
                        <i class="fa-solid fa-circle-check text-emerald-500 text-xl mb-1 block"></i>
                        Tidak ada insiden terbuka. Semua pengiriman berjalan lancar.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Grafik Donat Status
        const statusData = @json($statusCounts);
        const statusLabels = Object.keys(statusData);
        const statusValues = Object.values(statusData);

        const statusCtx = document.getElementById('statusChart')?.getContext('2d');
        if (statusCtx && statusLabels.length > 0) {
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: statusLabels,
                    datasets: [{
                        data: statusValues,
                        backgroundColor: [
                            '#059669', // Emerald
                            '#0d9488', // Teal
                            '#38bdf8', // Sky
                            '#f59e0b', // Amber
                            '#f43f5e', // Rose
                            '#94a3b8'  // Slate
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
                    }
                }
            });
        }

        // Grafik Batang Operator
        const carrierData = @json($carrierCounts);
        const carrierLabels = Object.keys(carrierData);
        const carrierValues = Object.values(carrierData);

        const carrierCtx = document.getElementById('carrierChart')?.getContext('2d');
        if (carrierCtx && carrierLabels.length > 0) {
            new Chart(carrierCtx, {
                type: 'bar',
                data: {
                    labels: carrierLabels,
                    datasets: [{
                        label: 'Volume Pengiriman',
                        data: carrierValues,
                        backgroundColor: '#047857',
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 } },
                        x: { ticks: { font: { size: 10 } } }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });
        }
    });
</script>
@endpush
