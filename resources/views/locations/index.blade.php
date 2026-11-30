@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Lokasi Pelabuhan & Terminal</h1>
            <p class="text-xs text-slate-500 mt-0.5">Koordinat asal, tujuan, dan hub transit</p>
        </div>

        <a href="{{ route('locations.create') }}" class="px-4 py-2 rounded-xl gradient-brand text-white font-bold text-xs shadow hover:scale-[1.02] transition inline-flex items-center gap-1.5">
            <i class="fa-solid fa-plus"></i> Tambah Lokasi
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/70 text-slate-400 uppercase tracking-wider border-b border-slate-100">
                        <th class="py-3 px-4 font-semibold">Kode</th>
                        <th class="py-3 px-4 font-semibold">Nama Fasilitas</th>
                        <th class="py-3 px-4 font-semibold">Kota & Negara</th>
                        <th class="py-3 px-4 font-semibold">Koordinat (Lat, Lng)</th>
                        <th class="py-3 px-4 font-semibold">Tipe</th>
                        <th class="py-3 px-4 font-semibold">Trafik Pengiriman</th>
                        <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($locations as $loc)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3 px-4 font-mono font-bold text-emerald-800">{{ $loc->code }}</td>
                            <td class="py-3 px-4 font-bold text-slate-800">{{ $loc->name }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $loc->city }}, {{ $loc->country }}</td>
                            <td class="py-3 px-4 font-mono text-slate-500 text-[11px]">
                                {{ number_format($loc->latitude, 4) }}, {{ number_format($loc->longitude, 4) }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700">
                                    {{ $loc->type }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                <span class="text-emerald-700 font-bold">{{ $loc->outbound_shipments_count ?? 0 }} Keluar</span> /
                                <span class="text-teal-700 font-bold">{{ $loc->inbound_shipments_count ?? 0 }} Masuk</span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('locations.edit', $loc) }}" class="text-xs font-semibold text-slate-600 hover:text-emerald-700 px-2 py-1 rounded bg-slate-50">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-400">Belum ada lokasi dibuat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
