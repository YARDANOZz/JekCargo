@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto my-8">
    <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-xl space-y-6">

        <!-- Header -->
        <div class="text-center space-y-2">
            <div class="w-12 h-12 rounded-2xl gradient-brand text-white flex items-center justify-center mx-auto shadow-md">
                <i class="fa-solid fa-lock text-lg"></i>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Masuk ke JekCargo</h1>
            <p class="text-xs text-slate-400">Akses dasbor visibilitas & kontrol pengiriman</p>
        </div>

        <!-- Isi Kredensial Demo Cepat -->
        <div class="bg-emerald-50/60 rounded-2xl p-3 border border-emerald-100 text-xs space-y-2">
            <div class="font-bold text-emerald-800 flex items-center gap-1.5">
                <i class="fa-solid fa-bolt text-emerald-600"></i> Akun Demo Satu Klik:
            </div>
            <div class="grid grid-cols-3 gap-1.5">
                <button type="button" onclick="fillLogin('admin@jekcargo.com', 'password123')"
                        class="px-2 py-1.5 rounded-lg bg-white border border-emerald-200 text-emerald-900 font-bold text-[11px] hover:bg-emerald-100/50 transition">
                    Admin
                </button>
                <button type="button" onclick="fillLogin('operator@jekcargo.com', 'password123')"
                        class="px-2 py-1.5 rounded-lg bg-white border border-emerald-200 text-emerald-900 font-bold text-[11px] hover:bg-emerald-100/50 transition">
                    Operator
                </button>
                <button type="button" onclick="fillLogin('customer@jekcargo.com', 'password123')"
                        class="px-2 py-1.5 rounded-lg bg-white border border-emerald-200 text-emerald-900 font-bold text-[11px] hover:bg-emerald-100/50 transition">
                    Pelanggan
                </button>
            </div>
        </div>

        <!-- Formulir Login -->
        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Alamat Email</label>
                <div class="relative">
                    <i class="fa-regular fa-envelope absolute left-3 top-3 text-slate-400 text-sm"></i>
                    <input type="email" id="emailInput" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Kata Sandi</label>
                <div class="relative">
                    <i class="fa-solid fa-key absolute left-3 top-3 text-slate-400 text-sm"></i>
                    <input type="password" id="passwordInput" name="password" required
                           class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded text-emerald-600 focus:ring-emerald-500">
                    <span class="text-slate-600 font-medium">Ingat saya</span>
                </label>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl gradient-brand text-white font-bold text-sm shadow-md hover:scale-[1.01] active:scale-[0.99] transition">
                Masuk
            </button>
        </form>

        <div class="text-center text-xs text-slate-500 pt-2 border-t border-slate-100">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-emerald-700 hover:underline">Daftar akun pelanggan</a>
        </div>

    </div>
</div>

<script>
    function fillLogin(email, pass) {
        document.getElementById('emailInput').value = email;
        document.getElementById('passwordInput').value = pass;
    }
</script>
@endsection
