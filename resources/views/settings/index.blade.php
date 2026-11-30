@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Aturan Bisnis & Konfigurasi Sistem</h1>
        <p class="text-xs text-slate-500 mt-0.5">Konfigurasikan ambang batas ETA deterministik dan parameter skenario kelompok UAS</p>
    </div>

    <form action="{{ route('settings.update') }}" method="POST" class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-5">
        @csrf

        <div class="space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Perusahaan / Merek</label>
                <input type="text" name="company_name" value="{{ old('company_name', $companyName) }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                <span class="text-[10px] text-slate-400 mt-0.5 block">Identitas merek platform visibilitas global</span>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Ambang Batas Peringatan Keterlambatan (Jam) *</label>
                <input type="number" step="0.5" min="1" max="168" name="delay_threshold_hours" value="{{ old('delay_threshold_hours', $threshold) }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 font-mono font-bold">
                <div class="flex items-center gap-2 mt-2 text-[11px] text-slate-500">
                    <span>Preset cepat:</span>
                    <button type="button" onclick="document.getElementsByName('delay_threshold_hours')[0].value=12" class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-800 font-bold border border-emerald-200">12j (Kelompok A)</button>
                    <button type="button" onclick="document.getElementsByName('delay_threshold_hours')[0].value=18" class="px-2 py-0.5 rounded bg-teal-50 text-teal-800 font-bold border border-teal-200">18j (Kelompok B)</button>
                    <button type="button" onclick="document.getElementsByName('delay_threshold_hours')[0].value=24" class="px-2 py-0.5 rounded bg-sky-50 text-sky-800 font-bold border border-sky-200">24j (Kelompok C)</button>
                </div>
                <span class="text-[10px] text-slate-400 mt-1 block">Peringatan keterlambatan aktif ketika estimasi kedatangan melebihi jadwal kedatangan sebesar ambang batas ini.</span>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Pengidentifikasi Skenario Kelompok *</label>
                <input type="text" name="group_scenario_name" value="{{ old('group_scenario_name', $groupScenario) }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                <span class="text-[10px] text-slate-400 mt-0.5 block">Mengidentifikasi skenario perutean & insiden spesifik untuk pengujian.</span>
            </div>
        </div>

        <div class="pt-2 flex justify-end">
            <button type="submit" class="px-5 py-2.5 rounded-xl gradient-brand text-white font-bold text-xs shadow hover:scale-[1.01] transition">
                Simpan Parameter
            </button>
        </div>
    </form>

</div>
@endsection
