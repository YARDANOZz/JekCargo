@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('locations.index') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-700 transition inline-flex items-center gap-1 mb-1">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Lokasi
            </a>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Tambah Lokasi Fasilitas</h1>
        </div>
    </div>

    <form action="{{ route('locations.store') }}" method="POST" class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-4">
        @csrf

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kode Lokasi *</label>
                <input type="text" name="code" value="{{ old('code') }}" placeholder="mis. IDJKT" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 uppercase font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Tipe Fasilitas *</label>
                <select name="type" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white">
                    <option value="PORT">PORT (Terminal Pelabuhan Laut)</option>
                    <option value="AIRPORT">AIRPORT (Terminal Kargo Udara)</option>
                    <option value="WAREHOUSE">WAREHOUSE (Gudang)</option>
                    <option value="HUB">HUB (Pusat Distribusi)</option>
                    <option value="CUSTOMS">CUSTOMS (Fasilitas Bea Cukai)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Fasilitas *</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="mis. Pelabuhan Tanjung Priok" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kota *</label>
                <input type="text" name="city" value="{{ old('city') }}" placeholder="mis. Jakarta" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Negara *</label>
                <input type="text" name="country" value="{{ old('country') }}" placeholder="mis. Indonesia" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Lintang (Latitude) *</label>
                <input type="number" step="0.0000001" name="latitude" value="{{ old('latitude', -6.1018) }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Bujur (Longitude) *</label>
                <input type="number" step="0.0000001" name="longitude" value="{{ old('longitude', 106.8827) }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Alamat Lengkap</label>
            <textarea name="address" rows="2" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">{{ old('address') }}</textarea>
        </div>

        <div class="pt-2 flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded-xl gradient-brand text-white font-bold text-xs shadow hover:scale-[1.01] transition">
                Simpan Lokasi
            </button>
        </div>
    </form>

</div>
@endsection
