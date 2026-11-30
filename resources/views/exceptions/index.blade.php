@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Manajemen Insiden & Pengecualian</h1>
            <p class="text-xs text-slate-500 mt-0.5">Lacak penahanan bea cukai, keterlambatan cuaca, laporan kerusakan, dan alur penyelesaian</p>
        </div>
    </div>

    <!-- Kartu Filter -->
    <div class="bg-white rounded-3xl p-4 border border-slate-100 shadow-sm">
        <form action="{{ route('exceptions.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white">
                    <option value="">Semua Status</option>
                    <option value="OPEN" {{ request('status') === 'OPEN' ? 'selected' : '' }}>OPEN</option>
                    <option value="INVESTIGATING" {{ request('status') === 'INVESTIGATING' ? 'selected' : '' }}>INVESTIGATING</option>
                    <option value="RESOLVED" {{ request('status') === 'RESOLVED' ? 'selected' : '' }}>RESOLVED</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Jenis Insiden</label>
                <select name="type" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white">
                    <option value="">Semua Jenis</option>
                    <option value="CUSTOMS_HOLD" {{ request('type') === 'CUSTOMS_HOLD' ? 'selected' : '' }}>CUSTOMS_HOLD</option>
                    <option value="WEATHER_DELAY" {{ request('type') === 'WEATHER_DELAY' ? 'selected' : '' }}>WEATHER_DELAY</option>
                    <option value="PORT_CONGESTION" {{ request('type') === 'PORT_CONGESTION' ? 'selected' : '' }}>PORT_CONGESTION</option>
                    <option value="DAMAGED" {{ request('type') === 'DAMAGED' ? 'selected' : '' }}>DAMAGED</option>
                    <option value="MISROUTED" {{ request('type') === 'MISROUTED' ? 'selected' : '' }}>MISROUTED</option>
                    <option value="DOCUMENTATION_ISSUE" {{ request('type') === 'DOCUMENTATION_ISSUE' ? 'selected' : '' }}>DOCUMENTATION_ISSUE</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Tingkat Keparahan</label>
                <select name="severity" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white">
                    <option value="">Semua Tingkat</option>
                    <option value="LOW" {{ request('severity') === 'LOW' ? 'selected' : '' }}>LOW</option>
                    <option value="MEDIUM" {{ request('severity') === 'MEDIUM' ? 'selected' : '' }}>MEDIUM</option>
                    <option value="HIGH" {{ request('severity') === 'HIGH' ? 'selected' : '' }}>HIGH</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full py-2 rounded-xl gradient-brand text-white font-bold text-xs shadow">
                    Filter
                </button>
                <a href="{{ route('exceptions.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Daftar Insiden -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/70 text-slate-400 uppercase tracking-wider border-b border-slate-100">
                        <th class="py-3 px-4 font-semibold">No. Pengiriman</th>
                        <th class="py-3 px-4 font-semibold">Jenis Insiden</th>
                        <th class="py-3 px-4 font-semibold">Keparahan</th>
                        <th class="py-3 px-4 font-semibold">Status</th>
                        <th class="py-3 px-4 font-semibold">Waktu Terdeteksi</th>
                        <th class="py-3 px-4 font-semibold">Catatan Penyelesaian</th>
                        <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($exceptions as $exc)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3 px-4 font-mono font-bold text-emerald-800">
                                <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="hover:underline">
                                    {{ $exc->shipment?->shipment_number }}
                                </a>
                                <span class="block text-[10px] text-slate-400 font-sans font-normal">{{ $exc->shipment?->user?->name }}</span>
                            </td>
                            <td class="py-3 px-4 font-bold text-slate-800">
                                {{ $exc->exception_type }}
                                <p class="text-[11px] text-slate-500 font-normal mt-0.5 line-clamp-1">{{ $exc->description }}</p>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold
                                    @if($exc->severity === 'HIGH') bg-rose-100 text-rose-800
                                    @elseif($exc->severity === 'MEDIUM') bg-amber-100 text-amber-800
                                    @else bg-slate-100 text-slate-700 @endif">
                                    {{ $exc->severity }}
                                </span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold
                                    @if($exc->status === 'RESOLVED') bg-emerald-100 text-emerald-800
                                    @elseif($exc->status === 'INVESTIGATING') bg-amber-100 text-amber-800
                                    @else bg-rose-100 text-rose-800 @endif">
                                    {{ $exc->status }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-500">
                                {{ $exc->detected_at->format('d M Y, H:i') }}
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                {{ $exc->resolution_notes ?? '-' }}
                                @if($exc->resolved_at)
                                    <span class="block text-[10px] text-emerald-600">Diselesaikan pada {{ $exc->resolved_at->format('d M, H:i') }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 hover:text-emerald-900 bg-emerald-50 px-2.5 py-1 rounded-lg">
                                    Periksa &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Tidak ada catatan insiden ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($exceptions->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $exceptions->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
