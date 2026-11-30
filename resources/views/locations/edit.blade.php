@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('locations.index') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-700 transition inline-flex items-center gap-1 mb-1">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Lokasi
            </a>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Edit Lokasi</h1>
        </div>

        <form action="{{ route('locations.destroy', $location) }}" method="POST" onsubmit="return confirm('Hapus lokasi ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-3 py-1.5 rounded-xl border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold">
                Hapus
            </button>
        </form>
    </div>

    <form action="{{ route('locations.update', $location) }}" method="POST" class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-4">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kode Lokasi *</label>
                <input type="text" name="code" value="{{ old('code', $location->code) }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 uppercase font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tipe Fasilitas *</label>
                <select name="type" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white">
                    <option value="PORT" {{ $location->type === 'PORT' ? 'selected' : '' }}>PORT (Terminal Pelabuhan Laut)</option>
                    <option value="AIRPORT" {{ $location->type === 'AIRPORT' ? 'selected' : '' }}>AIRPORT (Terminal Kargo Udara)</option>
                    <option value="WAREHOUSE" {{ $location->type === 'WAREHOUSE' ? 'selected' : '' }}>WAREHOUSE (Gudang)</option>
                    <option value="HUB" {{ $location->type === 'HUB' ? 'selected' : '' }}>HUB (Pusat Distribusi)</option>
                    <option value="CUSTOMS" {{ $location->type === 'CUSTOMS' ? 'selected' : '' }}>CUSTOMS (Fasilitas Bea Cukai)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Fasilitas *</label>
            <input type="text" name="name" value="{{ old('name', $location->name) }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kota *</label>
                <input type="text" name="city" value="{{ old('city', $location->city) }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Negara *</label>
                <input type="text" name="country" value="{{ old('country', $location->country) }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Lintang (Latitude) *</label>
                <input type="number" step="0.0000001" name="latitude" value="{{ old('latitude', $location->latitude) }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Bujur (Longitude) *</label>
                <input type="number" step="0.0000001" name="longitude" value="{{ old('longitude', $location->longitude) }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Alamat Lengkap</label>
            <textarea name="address" rows="2" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">{{ old('address', $location->address) }}</textarea>
        </div>

        <div class="pt-2 flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded-xl gradient-brand text-white font-bold text-xs shadow hover:scale-[1.01] transition">
                Perbarui Lokasi
            </button>
        </div>
    </form>

</div>
@endsection
