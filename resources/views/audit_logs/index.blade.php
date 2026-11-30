@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Log Keamanan & Audit</h1>
            <p class="text-xs text-slate-500 mt-0.5">Jejak audit permanen atas operasi sistem, perubahan status, dan aktivitas pengguna</p>
        </div>
    </div>

    <!-- Kartu Filter -->
    <div class="bg-white rounded-3xl p-4 border border-slate-100 shadow-sm">
        <form action="{{ route('audit-logs.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Aksi</label>
                <input type="text" name="action" value="{{ request('action') }}" placeholder="mis. SHIPMENT_CREATED" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Tipe Entitas</label>
                <input type="text" name="entity_type" value="{{ request('entity_type') }}" placeholder="mis. Shipment" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full py-2 rounded-xl gradient-brand text-white font-bold text-xs shadow">
                    Filter Log
                </button>
                <a href="{{ route('audit-logs.index') }}" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Tabel Log -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-slate-50/70 text-slate-400 uppercase tracking-wider border-b border-slate-100">
                        <th class="py-3 px-4 font-semibold">Waktu</th>
                        <th class="py-3 px-4 font-semibold">Aktor / Pengguna</th>
                        <th class="py-3 px-4 font-semibold">Aksi</th>
                        <th class="py-3 px-4 font-semibold">Entitas Target</th>
                        <th class="py-3 px-4 font-semibold">Alamat IP</th>
                        <th class="py-3 px-4 font-semibold">Snapshot Data</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3 px-4 text-slate-500 whitespace-nowrap">
                                {{ $log->created_at->format('d M Y, H:i:s') }}
                            </td>
                            <td class="py-3 px-4">
                                @if($log->user)
                                    <span class="font-bold text-slate-800">{{ $log->user->name }}</span>
                                    <span class="text-[10px] text-emerald-700 block uppercase font-bold">{{ $log->user->role }}</span>
                                @else
                                    <span class="text-slate-400 italic">Sistem / Publik</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2 py-0.5 rounded-md font-mono text-[10px] font-bold bg-slate-100 text-slate-800">
                                    {{ $log->action }}
                                </span>
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-700">
                                {{ $log->entity_type }} #{{ $log->entity_id ?? 'N/A' }}
                            </td>
                            <td class="py-3 px-4 font-mono text-slate-400 text-[11px]">
                                {{ $log->ip_address }}
                            </td>
                            <td class="py-3 px-4 max-w-xs truncate text-[10px] font-mono text-slate-500">
                                @if($log->new_values)
                                    {{ json_encode($log->new_values) }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">Belum ada log audit yang tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
