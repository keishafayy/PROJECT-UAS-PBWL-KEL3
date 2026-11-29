@extends('layouts.app')

@section('title', 'Dapur & Pengantaran - Staff Katering')
@section('page_title', 'Antrean Dapur & Pengantaran')
@section('page_subtitle', 'Pantau dan perbarui alur proses masak di dapur hingga pengantaran ke pelanggan')

@section('content')
<div class="space-y-6" x-data="{ viewMode: 'kanban' }">

    <!-- Filter Tanggal & Switcher Tampilan -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form method="GET" action="{{ route('staff.orders.index') }}" class="flex flex-wrap items-center gap-3">
            <label for="tanggal" class="text-xs font-bold text-slate-700">Tanggal Pengantaran:</label>
            <input type="date" 
                   id="tanggal"
                   name="tanggal" 
                   value="{{ $tanggal }}" 
                   class="rounded-xl border-slate-200 text-xs py-2 px-3 focus:border-amber-500 focus:ring-amber-500 bg-slate-50">
            <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                Tampilkan
            </button>
            <a href="{{ route('staff.orders.index', ['tanggal' => now()->toDateString()]) }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                Hari Ini
            </a>
        </form>

        <div class="flex items-center gap-2 border border-slate-200 p-1 rounded-xl bg-slate-50 self-start md:self-auto">
            <button type="button" 
                    @click="viewMode = 'kanban'" 
                    :class="viewMode === 'kanban' ? 'bg-white shadow-sm font-bold text-amber-600' : 'text-slate-600 font-medium'"
                    class="px-3 py-1.5 rounded-lg text-xs transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" />
                </svg>
                Papan Kanban
            </button>
            <button type="button" 
                    @click="viewMode = 'table'" 
                    :class="viewMode === 'table' ? 'bg-white shadow-sm font-bold text-amber-600' : 'text-slate-600 font-medium'"
                    class="px-3 py-1.5 rounded-lg text-xs transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>
                Tabel Ringkas
            </button>
        </div>
    </div>

    <!-- Ringkasan Statistik Singkat Hari Ini -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
        @php
            $counts = [
                'dikonfirmasi' => $orders->where('status', 'dikonfirmasi')->count(),
                'dimasak'      => $orders->where('status', 'dimasak')->count(),
                'siap'         => $orders->where('status', 'siap')->count(),
                'diantar'      => $orders->where('status', 'diantar')->count(),
                'selesai'      => $orders->where('status', 'selesai')->count(),
            ];
        @endphp
        <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-sm text-center">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Perlu Dimasak</span>
            <p class="text-xl font-extrabold text-indigo-600 mt-0.5">{{ $counts['dikonfirmasi'] }}</p>
        </div>
        <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-sm text-center">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Sedang Dimasak</span>
            <p class="text-xl font-extrabold text-purple-600 mt-0.5">{{ $counts['dimasak'] }}</p>
        </div>
        <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-sm text-center">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Siap Dikirim</span>
            <p class="text-xl font-extrabold text-cyan-600 mt-0.5">{{ $counts['siap'] }}</p>
        </div>
        <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-sm text-center">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Dalam Antar</span>
            <p class="text-xl font-extrabold text-orange-600 mt-0.5">{{ $counts['diantar'] }}</p>
        </div>
        <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-sm text-center col-span-2 sm:col-span-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Selesai Hari Ini</span>
            <p class="text-xl font-extrabold text-emerald-600 mt-0.5">{{ $counts['selesai'] }}</p>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- TAMPILAN 1: KANBAN BOARD                                       -->
    <!-- ============================================================== -->
    <div x-show="viewMode === 'kanban'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 items-start">
        
        <!-- KOLOM 1: Dikonfirmasi (Siap Dimasak) -->
        <div class="bg-slate-100/70 p-4 rounded-2xl border border-slate-200 space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                <span class="text-xs font-bold text-indigo-900 flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span>
                    1. Menunggu Dimasak
                </span>
                <span class="text-[11px] font-bold bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full">
                    {{ $counts['dikonfirmasi'] }}
                </span>
            </div>

            <div class="space-y-3 min-h-[250px]">
                @forelse($orders->where('status', 'dikonfirmasi') as $order)
                    @include('staff.orders.partials.kanban-card', ['order' => $order, 'nextStatus' => 'dimasak', 'btnText' => 'Mulai Masak', 'btnClass' => 'bg-indigo-600 hover:bg-indigo-700'])
                @empty
                    <div class="py-8 text-center text-xs text-slate-400">Tidak ada pesanan antre masak</div>
                @endforelse
            </div>
        </div>

        <!-- KOLOM 2: Sedang Dimasak -->
        <div class="bg-slate-100/70 p-4 rounded-2xl border border-slate-200 space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                <span class="text-xs font-bold text-purple-900 flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-purple-500 animate-pulse"></span>
                    2. Proses Masak
                </span>
                <span class="text-[11px] font-bold bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full">
                    {{ $counts['dimasak'] }}
                </span>
            </div>

            <div class="space-y-3 min-h-[250px]">
                @forelse($orders->where('status', 'dimasak') as $order)
                    @include('staff.orders.partials.kanban-card', ['order' => $order, 'nextStatus' => 'siap', 'btnText' => 'Selesai Masak (Siap)', 'btnClass' => 'bg-purple-600 hover:bg-purple-700'])
                @empty
                    <div class="py-8 text-center text-xs text-slate-400">Tidak ada pesanan sedang dimasak</div>
                @endforelse
            </div>
        </div>

        <!-- KOLOM 3: Siap Diantar / Dalam Antar -->
        <div class="bg-slate-100/70 p-4 rounded-2xl border border-slate-200 space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                <span class="text-xs font-bold text-cyan-900 flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-cyan-500"></span>
                    3. Siap & Dalam Antar
                </span>
                <span class="text-[11px] font-bold bg-cyan-100 text-cyan-700 px-2 py-0.5 rounded-full">
                    {{ $counts['siap'] + $counts['diantar'] }}
                </span>
            </div>

            <div class="space-y-3 min-h-[250px]">
                <!-- Siap Diantar -->
                @foreach($orders->where('status', 'siap') as $order)
                    @include('staff.orders.partials.kanban-card', ['order' => $order, 'nextStatus' => 'diantar', 'btnText' => 'Kirim / Berangkat', 'btnClass' => 'bg-cyan-600 hover:bg-cyan-700'])
                @endforeach

                <!-- Dalam Pengantaran -->
                @foreach($orders->where('status', 'diantar') as $order)
                    @include('staff.orders.partials.kanban-card', ['order' => $order, 'nextStatus' => 'selesai', 'btnText' => 'Tandai Sampai (Selesai)', 'btnClass' => 'bg-emerald-600 hover:bg-emerald-700'])
                @endforeach

                @if($orders->whereIn('status', ['siap', 'diantar'])->isEmpty())
                    <div class="py-8 text-center text-xs text-slate-400">Tidak ada pesanan antre kirim</div>
                @endif
            </div>
        </div>

        <!-- KOLOM 4: Selesai -->
        <div class="bg-slate-100/70 p-4 rounded-2xl border border-slate-200 space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                <span class="text-xs font-bold text-emerald-900 flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                    4. Selesai Hari Ini
                </span>
                <span class="text-[11px] font-bold bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full">
                    {{ $counts['selesai'] }}
                </span>
            </div>

            <div class="space-y-3 min-h-[250px]">
                @forelse($orders->where('status', 'selesai') as $order)
                    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm opacity-85">
                        <div class="flex items-center justify-between mb-2">
                            <span class="font-extrabold text-slate-900 text-xs">#{{ $order->id }} - {{ $order->user->nama ?? 'Pelanggan' }}</span>
                            <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">Selesai</span>
                        </div>
                        <p class="text-[11px] text-slate-500 mb-2 truncate">{{ $order->alamat_pengiriman }}</p>
                        <div class="text-[11px] text-slate-600 border-t border-slate-100 pt-2">
                            @foreach($order->items as $i)
                                <div>&bull; {{ $i->menu->nama ?? 'Menu' }} ({{ $i->jumlah }}x)</div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-slate-400">Belum ada pesanan selesai hari ini</div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- ============================================================== -->
    <!-- TAMPILAN 2: TABEL RINGKAS                                      -->
    <!-- ============================================================== -->
    <div x-show="viewMode === 'table'" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 font-semibold uppercase text-[10px] border-b border-slate-200">
                        <th class="py-3 px-4">Order</th>
                        <th class="py-3 px-4">Pemesan & Lokasi</th>
                        <th class="py-3 px-4">Menu & Jumlah</th>
                        <th class="py-3 px-4">Status Saat Ini</th>
                        <th class="py-3 px-4 text-right">Ubah Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3.5 px-4 font-bold text-slate-900">#{{ $order->id }}</td>
                            <td class="py-3.5 px-4">
                                <p class="font-bold text-slate-800">{{ $order->user->nama ?? 'Pelanggan' }}</p>
                                <p class="text-[11px] text-slate-500 truncate max-w-xs">{{ $order->alamat_pengiriman }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                @foreach($order->items as $item)
                                    <div>{{ $item->menu->nama ?? 'Menu' }} &times; <strong>{{ $item->jumlah }}</strong></div>
                                @endforeach
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase
                                    {{ $order->status === 'dimasak' ? 'bg-purple-100 text-purple-800' : ($order->status === 'siap' ? 'bg-cyan-100 text-cyan-800' : ($order->status === 'diantar' ? 'bg-orange-100 text-orange-800' : ($order->status === 'selesai' ? 'bg-emerald-100 text-emerald-800' : 'bg-indigo-100 text-indigo-800'))) }}">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <form method="POST" action="{{ route('staff.orders.status', $order) }}" class="inline-flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="rounded-lg border-slate-200 text-xs py-1 px-2 bg-slate-50">
                                        <option value="dimasak" @selected($order->status === 'dimasak')>Dimasak</option>
                                        <option value="siap" @selected($order->status === 'siap')>Siap Diantar</option>
                                        <option value="diantar" @selected($order->status === 'diantar')>Diantar</option>
                                        <option value="selesai" @selected($order->status === 'selesai')>Selesai</option>
                                    </select>
                                    <button type="submit" class="px-2.5 py-1 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-xs font-semibold">
                                        Update
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">Tidak ada pesanan katering untuk tanggal {{ $tanggal }}.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
