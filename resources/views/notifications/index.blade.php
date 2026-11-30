@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Pusat Notifikasi</h1>
            <p class="text-xs text-slate-500 mt-0.5">Peringatan real-time, pembaruan checkpoint, dan peringatan operasional</p>
        </div>

        <form action="{{ route('notifications.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="px-3.5 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50 transition">
                <i class="fa-solid fa-check-double mr-1 text-emerald-600"></i> Tandai Semua Sudah Dibaca
            </button>
        </form>
    </div>

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm divide-y divide-slate-100 overflow-hidden">
        @forelse($notifications as $n)
            <div class="p-4 sm:p-5 flex items-start justify-between gap-4 transition {{ $n->is_read ? 'bg-white opacity-70' : 'bg-emerald-50/30' }}">
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-xl flex items-center justify-center text-sm mt-0.5
                        @if($n->type === 'DANGER') bg-rose-100 text-rose-600
                        @elseif($n->type === 'WARNING') bg-amber-100 text-amber-600
                        @elseif($n->type === 'SUCCESS') bg-emerald-100 text-emerald-600
                        @else bg-teal-100 text-teal-600 @endif">
                        <i class="fa-solid
                            @if($n->type === 'DANGER') fa-circle-exclamation
                            @elseif($n->type === 'WARNING') fa-triangle-exclamation
                            @elseif($n->type === 'SUCCESS') fa-circle-check
                            @else fa-circle-info @endif">
                        </i>
                    </div>

                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-xs text-slate-800">{{ $n->title }}</span>
                            @if(!$n->is_read)
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ $n->message }}</p>
                        <span class="text-[10px] text-slate-400 mt-1 block">{{ $n->created_at->diffForHumans() }}</span>
                    </div>
                </div>

                @if(!$n->is_read)
                    <form action="{{ route('notifications.read', $n) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="text-xs font-bold text-emerald-700 hover:underline whitespace-nowrap">
                            Tandai Dibaca &rarr;
                        </button>
                    </form>
                @endif
            </div>
        @empty
            <div class="p-12 text-center text-xs text-slate-400">
                <i class="fa-regular fa-bell-slash text-2xl text-slate-300 mb-2 block"></i>
                Anda belum memiliki notifikasi saat ini.
            </div>
        @endforelse
    </div>

    @if($notifications->hasPages())
        <div>
            {{ $notifications->links() }}
        </div>
    @endif

</div>
@endsection
