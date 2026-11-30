@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Penjelajah Visibilitas Pengiriman</h1>
            <p class="text-xs text-slate-500 mt-0.5">Filter, cari, dan pantau muatan kargo global</p>
        </div>

        @if(!auth()->user()->isCustomer())
            <a href="{{ route('shipments.create') }}" class="px-4 py-2 rounded-xl gradient-brand text-white font-bold text-xs shadow hover:scale-[1.02] transition inline-flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Pengiriman Baru
            </a>
        @endif
    </div>

    <!-- Kartu Filter & Pencarian -->
    <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-sm" x-data="{ expanded: false }">
        <form action="{{ route('shipments.index') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <!-- Input Pencarian -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Pencarian</label>
                    <div class="relative">
                        <i class="fa-solid fa-magnifying-glass text-xs absolute left-3 top-3 text-slate-400"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="No. pengiriman, jenis, catatan..."
                               class="w-full pl-8 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <!-- Filter Status -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="">Semua Status</option>
                        <option value="CREATED" {{ request('status') === 'CREATED' ? 'selected' : '' }}>CREATED</option>
                        <option value="BOOKED" {{ request('status') === 'BOOKED' ? 'selected' : '' }}>BOOKED</option>
                        <option value="PICKED_UP" {{ request('status') === 'PICKED_UP' ? 'selected' : '' }}>PICKED_UP</option>
                        <option value="IN_TRANSIT" {{ request('status') === 'IN_TRANSIT' ? 'selected' : '' }}>IN_TRANSIT</option>
                        <option value="DELIVERED" {{ request('status') === 'DELIVERED' ? 'selected' : '' }}>DELIVERED</option>
                        <option value="EXCEPTION" {{ request('status') === 'EXCEPTION' ? 'selected' : '' }}>EXCEPTION</option>
                        <option value="CANCELLED" {{ request('status') === 'CANCELLED' ? 'selected' : '' }}>CANCELLED</option>
                    </select>
                </div>

                <!-- Filter Operator -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Operator</label>
                    <select name="carrier_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="">Semua Operator</option>
                        @foreach($carriers as $c)
                            <option value="{{ $c->id }}" {{ request('carrier_id') == $c->id ? 'selected' : '' }}>{{ $c->name }} ({{ $c->code }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Keterlambatan -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Kondisi Keterlambatan</label>
                    <select name="is_delayed" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="">Semua Jadwal</option>
                        <option value="1" {{ request('is_delayed') === '1' ? 'selected' : '' }}>Hanya Terlambat</option>
                        <option value="0" {{ request('is_delayed') === '0' ? 'selected' : '' }}>Hanya Tepat Waktu</option>
                    </select>
                </div>
            </div>

            <!-- Laci Filter Lanjutan -->
            <div x-show="expanded" class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-slate-100">
                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Pelabuhan Asal</label>
                    <select name="origin_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="">Semua Asal</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ request('origin_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }} ({{ $loc->city }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Pelabuhan Tujuan</label>
                    <select name="destination_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="">Semua Tujuan</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ request('destination_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }} ({{ $loc->city }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Berangkat Setelah</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-2 py-2 text-xs rounded-xl border border-slate-200">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Tiba Sebelum</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full px-2 py-2 text-xs rounded-xl border border-slate-200">
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex items-center justify-between pt-2">
                <button type="button" @click="expanded = !expanded" class="text-xs font-semibold text-emerald-700 hover:underline">
                    <span x-text="expanded ? 'Sembunyikan Filter Lanjutan' : 'Filter Lanjutan (Tanggal & Lokasi)'"></span>
                </button>

                <div class="flex items-center gap-2">
                    <a href="{{ route('shipments.index') }}" class="px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>
                    <button type="submit" class="px-4 py-1.5 rounded-xl gradient-brand text-white text-xs font-bold shadow">
                        Terapkan Filter
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Pengiriman -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/70 text-slate-400 uppercase tracking-wider border-b border-slate-100">
                        <th class="py-3.5 px-4 font-semibold">No. Pengiriman</th>
                        <th class="py-3.5 px-4 font-semibold">Pelanggan / Pemilik</th>
                        <th class="py-3.5 px-4 font-semibold">Operator</th>
                        <th class="py-3.5 px-4 font-semibold">Rute</th>
                        <th class="py-3.5 px-4 font-semibold">Status</th>
                        <th class="py-3.5 px-4 font-semibold">ETA / Keterlambatan</th>
                        <th class="py-3.5 px-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($shipments as $s)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-emerald-800">
                                <a href="{{ route('shipments.show', $s) }}" class="hover:underline flex items-center gap-1.5">
                                    <i class="fa-solid fa-box text-emerald-600 text-[10px]"></i>
                                    {{ $s->shipment_number }}
                                </a>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-slate-800">{{ $s->user?->name }}</div>
                                <div class="text-[10px] text-slate-400">{{ $s->user?->company ?? $s->user?->email }}</div>
                            </td>
                            <td class="py-3.5 px-4 font-medium text-slate-700">
                                {{ $s->carrier?->name ?? 'Langsung' }}
                                <span class="text-[10px] text-slate-400 block">{{ $s->cargo_type }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                <div class="font-semibold">{{ $s->originLocation?->city }} &rarr; {{ $s->destinationLocation?->city }}</div>
                                <span class="text-[10px] text-slate-400">{{ $s->originLocation?->code }} ke {{ $s->destinationLocation?->code }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold
                                    @if($s->current_status === 'DELIVERED') bg-emerald-100 text-emerald-800
                                    @elseif($s->current_status === 'IN_TRANSIT') bg-sky-100 text-sky-800
                                    @elseif($s->current_status === 'EXCEPTION') bg-rose-100 text-rose-800
                                    @elseif($s->current_status === 'CANCELLED') bg-slate-200 text-slate-700
                                    @else bg-slate-100 text-slate-800 @endif">
                                    {{ $s->current_status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-medium text-slate-700">{{ $s->estimated_arrival->format('d M Y, H:i') }}</div>
                                @if($s->is_delayed)
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold px-1.5 py-0.5 rounded bg-amber-100 text-amber-900 mt-0.5">
                                        <i class="fa-solid fa-clock"></i> +{{ $s->delay_hours }}j ({{ $s->delay_severity }})
                                    </span>
                                @else
                                    <span class="text-[10px] text-emerald-600 font-semibold block">Tepat Jadwal</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right space-x-1">
                                <a href="{{ route('shipments.show', $s) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 hover:text-emerald-900 bg-emerald-50 px-2.5 py-1 rounded-lg">
                                    <i class="fa-solid fa-eye text-[10px]"></i> Lihat
                                </a>
                                @if(!auth()->user()->isCustomer())
                                    <a href="{{ route('shipments.edit', $s) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-slate-600 hover:text-slate-900 bg-slate-100 px-2.5 py-1 rounded-lg">
                                        <i class="fa-solid fa-pen text-[10px]"></i> Edit
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">
                                Tidak ada pengiriman yang cocok dengan filter yang ditentukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Paginasi -->
        @if($shipments->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $shipments->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
