@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('carriers.index') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-700 transition inline-flex items-center gap-1 mb-1">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Operator
            </a>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Edit Operator</h1>
        </div>

        <form action="{{ route('carriers.destroy', $carrier) }}" method="POST" onsubmit="return confirm('Hapus operator ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-3 py-1.5 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold">
                Hapus
            </button>
        </form>
    </div>

    <form action="{{ route('carriers.update', $carrier) }}" method="POST" class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Operator *</label>
            <input type="text" name="name" value="{{ old('name', $carrier->name) }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kode Operator *</label>
                <input type="text" name="code" value="{{ old('code', $carrier->code) }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 uppercase font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jenis Operator *</label>
                <select name="carrier_type" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white">
                    <option value="SEA" {{ $carrier->carrier_type === 'SEA' ? 'selected' : '' }}>SEA (Angkutan Laut)</option>
                    <option value="AIR" {{ $carrier->carrier_type === 'AIR' ? 'selected' : '' }}>AIR (Kargo Udara)</option>
                    <option value="LAND" {{ $carrier->carrier_type === 'LAND' ? 'selected' : '' }}>LAND (Truk / Kereta)</option>
                    <option value="MULTIMODAL" {{ $carrier->carrier_type === 'MULTIMODAL' ? 'selected' : '' }}>MULTIMODAL</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email Kontak</label>
                <input type="email" name="contact_email" value="{{ old('contact_email', $carrier->contact_email) }}" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $carrier->phone) }}" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Prefiks URL Pelacakan</label>
            <input type="url" name="tracking_url_prefix" value="{{ old('tracking_url_prefix', $carrier->tracking_url_prefix) }}" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
        </div>

        <div class="pt-2 flex items-center justify-between">
            <label class="inline-flex items-center gap-2 cursor-pointer text-xs">
                <input type="checkbox" name="is_active" value="1" {{ $carrier->is_active ? 'checked' : '' }} class="rounded text-emerald-600">
                <span class="font-medium text-slate-700">Operator Aktif</span>
            </label>

            <button type="submit" class="px-5 py-2.5 rounded-xl gradient-brand text-white font-bold text-xs shadow hover:scale-[1.01] transition">
                Perbarui Operator
            </button>
        </div>
    </form>

</div>
@endsection
