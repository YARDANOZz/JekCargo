@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('shipments.index') }}" class="text-xs font-bold text-slate-500 hover:text-emerald-700 transition inline-flex items-center gap-1 mb-1">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Pengiriman
            </a>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Buat Pengiriman Komersial</h1>
        </div>
    </div>

    <form action="{{ route('shipments.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Informasi Logistik Utama -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-4">
            <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wider border-b border-slate-100 pb-2">
                1. Pemesanan Angkutan & Logistik
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- Pemilik Pelanggan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Pemilik Pelanggan *</label>
                    <select name="user_id" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="">Pilih akun pelanggan...</option>
                        @foreach($customers as $cust)
                            <option value="{{ $cust->id }}" {{ old('user_id') == $cust->id ? 'selected' : '' }}>
                                {{ $cust->name }} ({{ $cust->company ?? $cust->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Operator -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Operator Carrier</label>
                    <select name="carrier_id" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="">Pengiriman Langsung / Default</option>
                        @foreach($carriers as $c)
                            <option value="{{ $c->id }}" {{ old('carrier_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }} ({{ $c->code }} - {{ $c->carrier_type }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Jenis Kargo -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Jenis Muatan *</label>
                    <select name="cargo_type" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="CONTAINER_FCL">CONTAINER_FCL (Kontainer Penuh)</option>
                        <option value="CONTAINER_LCL">CONTAINER_LCL (Kontainer Parsial)</option>
                        <option value="AIR_FREIGHT">AIR_FREIGHT (Kargo Udara Ekspres)</option>
                        <option value="BULK_DRY">BULK_DRY (Komoditas Curah Kering)</option>
                        <option value="REFRIGERATED">REFRIGERATED (Muatan Berpendingin)</option>
                    </select>
                </div>

                <!-- Pelabuhan Asal -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Pelabuhan / Terminal Asal *</label>
                    <select name="origin_location_id" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="">Pilih pelabuhan asal...</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('origin_location_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Pelabuhan Tujuan -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Pelabuhan / Terminal Tujuan *</label>
                    <select name="destination_location_id" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 bg-white">
                        <option value="">Pilih pelabuhan tujuan...</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" {{ old('destination_location_id') == $loc->id ? 'selected' : '' }}>
                                {{ $loc->name }} ({{ $loc->city }}, {{ $loc->country }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- No. Pengiriman Kustom -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">No. Pengiriman (Kosongkan untuk otomatis)</label>
                    <input type="text" name="shipment_number" value="{{ old('shipment_number') }}" placeholder="Otomatis (mis. JKC-2024-XXXXX)"
                           class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 font-mono">
                </div>
            </div>

            <!-- Berat, Volume, Tanggal -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-2">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Berat (kg) *</label>
                    <input type="number" step="0.01" name="weight_kg" value="{{ old('weight_kg', 1250) }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Volume (CBM) *</label>
                    <input type="number" step="0.01" name="volume_cbm" value="{{ old('volume_cbm', 32) }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Estimasi Keberangkatan *</label>
                    <input type="datetime-local" name="expected_departure" value="{{ old('expected_departure', now()->format('Y-m-d\TH:i')) }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Estimasi Kedatangan *</label>
                    <input type="datetime-local" name="expected_arrival" value="{{ old('expected_arrival', now()->addDays(5)->format('Y-m-d\TH:i')) }}" required class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200">
                </div>
            </div>
        </div>

        <!-- Item Manifes Muatan (Tabel Dinamis) -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-4" x-data="{
            items: [
                { item_name: 'Komponen Elektronik & PCBA', quantity: 200, weight_kg: 850, volume_cbm: 18, hs_code: '8534.00' }
            ],
            addItem() {
                this.items.push({ item_name: '', quantity: 1, weight_kg: 0, volume_cbm: 0, hs_code: '' });
            },
            removeItem(index) {
                if (this.items.length > 1) {
                    this.items.splice(index, 1);
                }
            }
        }">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wider">
                    2. Manifes Item Muatan
                </h2>
                <button type="button" @click="addItem()" class="px-3 py-1 rounded-lg bg-emerald-50 text-emerald-800 font-bold text-xs hover:bg-emerald-100 transition">
                    <i class="fa-solid fa-plus text-[10px]"></i> Tambah Item
                </button>
            </div>

            <div class="space-y-3">
                <template x-for="(item, index) in items" :key="index">
                    <div class="grid grid-cols-1 sm:grid-cols-6 gap-2 p-3 bg-slate-50/70 rounded-2xl border border-slate-100 items-end">
                        <div class="sm:col-span-2">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Nama Item</label>
                            <input type="text" :name="'items['+index+'][item_name]'" x-model="item.item_name" required placeholder="mis. Panel surya" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-200 bg-white">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Jml</label>
                            <input type="number" :name="'items['+index+'][quantity]'" x-model="item.quantity" min="1" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-200 bg-white">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Berat (kg)</label>
                            <input type="number" step="0.1" :name="'items['+index+'][weight_kg]'" x-model="item.weight_kg" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-200 bg-white">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-0.5">Kode HS</label>
                            <input type="text" :name="'items['+index+'][hs_code]'" x-model="item.hs_code" placeholder="8471.30" class="w-full px-2.5 py-1.5 text-xs rounded-lg border border-slate-200 bg-white font-mono">
                        </div>
                        <div class="flex items-center justify-end">
                            <button type="button" @click="removeItem(index)" class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Catatan & Simpan -->
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm space-y-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Catatan Operasional / Penanganan Khusus</label>
                <textarea name="notes" rows="2" placeholder="mis. Peralatan elektronik rapuh, jaga tetap kering, sensitif suhu" class="w-full px-3 py-2 text-xs rounded-xl border border-slate-200 focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('shipments.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl gradient-brand text-white font-bold text-xs shadow-md hover:scale-[1.01] transition">
                    Simpan & Buat Pengiriman
                </button>
            </div>
        </div>

    </form>

</div>
@endsection
