@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('carriers.index') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-700 transition inline-flex items-center gap-1 mb-1">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Operator
            </a>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Tambah Operator Angkutan</h1>
        </div>
    </div>

    <form action="{{ route('carriers.store') }}" method="POST" class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-4">
        @csrf

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Operator *</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="mis. Maersk Line" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kode Operator *</label>
                <input type="text" name="code" value="{{ old('code') }}" placeholder="mis. MAEU" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 uppercase font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jenis Operator *</label>
                <select name="carrier_type" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white">
                    <option value="SEA">SEA (Angkutan Laut)</option>
                    <option value="AIR">AIR (Kargo Udara)</option>
                    <option value="LAND">LAND (Truk / Kereta)</option>
                    <option value="MULTIMODAL">MULTIMODAL</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Email Kontak</label>
                <input type="email" name="contact_email" value="{{ old('contact_email') }}" placeholder="support@carrier.com" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Telepon</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+62 21 555 1234" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Prefiks URL Pelacakan</label>
            <input type="url" name="tracking_url_prefix" value="{{ old('tracking_url_prefix') }}" placeholder="https://tracking.carrier.com?id=" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
        </div>

        <div class="pt-2 flex items-center justify-between">
            <label class="inline-flex items-center gap-2 cursor-pointer text-xs">
                <input type="checkbox" name="is_active" value="1" checked class="rounded text-emerald-600">
                <span class="font-medium text-slate-700">Operator Aktif</span>
            </label>

            <button type="submit" class="px-5 py-2.5 rounded-xl gradient-brand text-white font-bold text-xs shadow hover:scale-[1.01] transition">
                Simpan Operator
            </button>
        </div>
    </form>

</div>
@endsection
