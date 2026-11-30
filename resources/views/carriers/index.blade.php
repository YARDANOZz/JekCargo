@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Operator Logistik</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola operator angkutan laut, udara, dan darat yang terintegrasi</p>
        </div>

        <a href="{{ route('carriers.create') }}" class="px-4 py-2 rounded-xl gradient-brand text-white font-bold text-xs shadow hover:scale-[1.02] transition inline-flex items-center gap-1.5">
            <i class="fa-solid fa-plus"></i> Tambah Operator
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($carriers as $carrier)
            <div class="bg-white rounded-3xl p-5 border border-slate-100 shadow-sm space-y-3 relative group">
                <div class="flex items-start justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl gradient-brand text-white flex items-center justify-center font-bold text-sm">
                            <i class="fa-solid fa-ship"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-800 text-sm">{{ $carrier->name }}</h3>
                            <span class="text-[10px] font-mono text-emerald-700 font-bold">{{ $carrier->code }} &bull; {{ $carrier->carrier_type }}</span>
                        </div>
                    </div>

                    <span class="text-[10px] px-2 py-0.5 rounded-full font-bold {{ $carrier->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                        {{ $carrier->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                <div class="text-xs text-slate-500 space-y-1 pt-1 border-t border-slate-100">
                    <div class="flex items-center gap-2">
                        <i class="fa-regular fa-envelope text-slate-400 text-[10px]"></i>
                        <span>{{ $carrier->contact_email ?? 'Belum ada email' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-phone text-slate-400 text-[10px]"></i>
                        <span>{{ $carrier->phone ?? 'Belum ada telepon' }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-boxes-stacked text-emerald-600 text-[10px]"></i>
                        <span class="font-bold text-slate-700">{{ $carrier->shipments_count ?? 0 }} Pengiriman terhubung</span>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <a href="{{ route('carriers.edit', $carrier) }}" class="text-xs font-semibold text-slate-600 hover:text-emerald-700 px-2 py-1 rounded bg-slate-50">
                        Edit
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white rounded-3xl p-8 text-center text-slate-400 text-xs">
                Belum ada operator terdaftar.
            </div>
        @endforelse
    </div>

</div>
@endsection
