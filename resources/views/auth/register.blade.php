@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto my-8">
    <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-xl space-y-6">

        <div class="text-center space-y-2">
            <div class="w-12 h-12 rounded-2xl gradient-brand text-white flex items-center justify-center mx-auto shadow-md">
                <i class="fa-solid fa-user-plus text-lg"></i>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Buat Akun Pelanggan</h1>
            <p class="text-xs text-slate-400">Lacak dan kelola pengiriman komersial Anda</p>
        </div>

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Perusahaan / Organisasi</label>
                <input type="text" name="company" value="{{ old('company') }}" placeholder="mis. PT Samudera Perkasa"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Nomor Telepon</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+62 812 3456 7890"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kata Sandi</label>
                <input type="password" name="password" required minlength="8"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" required minlength="8"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>

            <button type="submit" class="w-full py-3 rounded-xl gradient-brand text-white font-bold text-sm shadow-md hover:scale-[1.01] transition">
                Buat Akun
            </button>
        </form>

        <div class="text-center text-xs text-slate-500 pt-2 border-t border-slate-100">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-emerald-700 hover:underline">Masuk</a>
        </div>

    </div>
</div>
@endsection
