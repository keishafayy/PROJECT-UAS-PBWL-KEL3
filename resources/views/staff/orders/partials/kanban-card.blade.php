<div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-3 hover:border-amber-300 transition">
    <div class="flex items-center justify-between text-xs">
        <span class="font-extrabold text-slate-900">#{{ $order->id }}</span>
        <span class="text-[10px] text-slate-400 font-medium">Jam: {{ $order->created_at->format('H:i') }}</span>
    </div>

    <div>
        <p class="text-xs font-bold text-slate-800">{{ $order->user->nama ?? 'Pelanggan' }}</p>
        <p class="text-[11px] text-slate-500 line-clamp-2 mt-0.5" title="{{ $order->alamat_pengiriman }}">
            📍 {{ $order->alamat_pengiriman }}
        </p>
    </div>

    <!-- Items List -->
    <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-100 space-y-1">
        <span class="text-[10px] uppercase font-bold text-slate-400 block">Daftar Porsi:</span>
        @foreach($order->items as $item)
            <div class="flex items-center justify-between text-xs text-slate-700">
                <span class="font-medium truncate max-w-[130px]">{{ $item->menu->nama ?? 'Menu' }}</span>
                <span class="font-extrabold text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded text-[10px]">
                    &times; {{ $item->jumlah }}
                </span>
            </div>
        @endforeach
    </div>

    @if($order->delivery && $order->delivery->staff)
        <p class="text-[10px] text-slate-500">
            Kurir: <strong>{{ $order->delivery->staff->nama }}</strong>
        </p>
    @endif

    <!-- Action Button Form to Advance Status -->
    <form method="POST" action="{{ route('staff.orders.status', $order) }}">
        @csrf
        @method('PATCH')
        <input type="hidden" name="status" value="{{ $nextStatus }}">
        <button type="submit" class="w-full py-2 px-3 text-white text-xs font-bold rounded-xl shadow-sm transition {{ $btnClass }}">
            {{ $btnText }} &rarr;
        </button>
    </form>
</div>
