@extends('layouts.admin')

@section('content')
<div class="max-w-6xl space-y-6">

    {{-- Header --}}
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold text-slate-100">Detail Order #{{ $order->id }}</h1>
            <p class="text-sm text-slate-400">
                Dibuat: {{ $order->created_at?->format('d M Y, H:i') }}
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            @php
                // Jika status expired masih dihitung di view, tetap aman.
                $isExpired = $order->status === 'expired'
                    || ($order->status === 'pending' && $order->expired_at && now()->greaterThan($order->expired_at));
                $status = $isExpired ? 'expired' : $order->status;

                $canMarkPaid = $status === 'pending' && $order->expired_at && now()->lessThan($order->expired_at);
            @endphp

            @if($canMarkPaid)
                <form action="{{ route('admin.orders.markPaid', $order) }}" method="POST"
                      onsubmit="return confirm('Tandai order ini sebagai PAID?')">
                    @csrf
                    @method('PATCH')
                    <button class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white">
                        Mark Paid
                    </button>
                </form>
            @endif

            <a href="{{ route('admin.orders.index') }}"
               class="px-4 py-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-white">
                Kembali
            </a>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="bg-emerald-900/40 text-emerald-200 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-900/40 text-red-200 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    {{-- Layout --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT: Summary --}}
        <div class="lg:col-span-1 space-y-6">

            {{-- Status + User --}}
            <div class="bg-slate-800 rounded-xl p-6">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-slate-400">Status</p>

                    @if($status === 'paid')
                        <span class="px-2.5 py-1 rounded-full text-xs bg-emerald-900/40 text-emerald-200 border border-emerald-700/40">
                            Paid
                        </span>
                    @elseif($status === 'pending')
                        <span class="px-2.5 py-1 rounded-full text-xs bg-amber-900/40 text-amber-200 border border-amber-700/40">
                            Pending
                        </span>
                    @else
                        <span class="px-2.5 py-1 rounded-full text-xs bg-red-900/40 text-red-200 border border-red-700/40">
                            Expired
                        </span>
                    @endif
                </div>

                <div class="mt-5">
                    <p class="text-sm text-slate-400">User</p>
                    <p class="text-slate-100 font-semibold leading-tight">{{ $order->user?->name ?? '-' }}</p>
                    <p class="text-xs text-slate-400">{{ $order->user?->email ?? '-' }}</p>
                </div>
            </div>

            {{-- Payment --}}
            <div class="bg-slate-800 rounded-xl p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-slate-200">Pembayaran</h2>
                    <span class="text-xs text-slate-400">
                        {{ $order->payment_method ? strtoupper($order->payment_method) : '-' }}
                    </span>
                </div>

                <div class="text-sm space-y-2">
                    <div class="flex justify-between">
                        <span class="text-slate-400">VA</span>
                        <span class="text-slate-100 font-medium">{{ $order->va_number ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Expired</span>
                        <span class="text-slate-100">
                            {{ $order->expired_at ? $order->expired_at->format('d M Y, H:i') : '-' }}
                        </span>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-700/60 space-y-2 text-sm">
                    @php
                        $serviceFee  = (int) ($order->service_fee ?? 0);
                        $handlingFee = (int) ($order->handling_fee ?? 0);
                        $grandTotal  = (int) ($order->total_price ?? 0);

                        // asumsi total_price = grand total (sudah termasuk fee)
                        $subTotal = max($grandTotal - $serviceFee - $handlingFee, 0);
                    @endphp

                    <div class="flex justify-between">
                        <span class="text-slate-400">Subtotal</span>
                        <span class="text-slate-100">Rp {{ number_format($subTotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Service Fee</span>
                        <span class="text-slate-100">Rp {{ number_format($serviceFee, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400">Handling Fee</span>
                        <span class="text-slate-100">Rp {{ number_format($handlingFee, 0, ',', '.') }}</span>
                    </div>

                    <div class="pt-3 border-t border-slate-700/60 flex justify-between items-center">
                        <span class="text-slate-200 font-semibold">Grand Total</span>
                        <span class="text-slate-100 font-semibold text-base">
                            Rp {{ number_format($grandTotal, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

        </div>

        {{-- RIGHT: Items + Shipping --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Items --}}
            <div class="bg-slate-800 rounded-xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-semibold text-slate-200">Item Order</h2>
                    <span class="text-xs text-slate-400">
                        {{ $order->items?->count() ?? 0 }} item
                    </span>
                </div>

                <div class="overflow-hidden rounded-lg border border-slate-700/60">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-900/40 text-slate-300">
                            <tr>
                                <th class="text-left px-4 py-3">Produk</th>
                                <th class="text-center px-4 py-3 w-24">Qty</th>
                                <th class="text-right px-4 py-3 w-40">Harga</th>
                                <th class="text-right px-4 py-3 w-44">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/60">
                            @forelse($order->items as $item)
                                @php
                                    $qty = (int) ($item->qty ?? $item->quantity ?? 1);
                                    $price = (int) ($item->price ?? 0);
                                    $lineTotal = $qty * $price;

                                    $product = $item->product;
                                    $img = $product?->image ? asset('storage/'.$product->image) : null;
                                @endphp

                                <tr class="bg-slate-800">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-lg overflow-hidden bg-slate-900/30 border border-slate-700/50 flex items-center justify-center">
                                                @if($img)
                                                    <img src="{{ $img }}" class="w-full h-full object-cover" alt="img">
                                                @else
                                                    <span class="text-xs text-slate-500">N/A</span>
                                                @endif
                                            </div>
                                            <div>
                                                <p class="text-slate-100 font-medium leading-tight">
                                                    {{ $product?->name ?? 'Produk tidak ditemukan' }}
                                                </p>
                                                <p class="text-xs text-slate-400">
                                                    ID Produk: {{ $product?->id ?? '-' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center text-slate-100">
                                        {{ $qty }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-slate-100">
                                        Rp {{ number_format($price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold text-slate-100">
                                        Rp {{ number_format($lineTotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-slate-400">
                                        Item belum tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Shipping --}}
            <div class="bg-slate-800 rounded-xl p-6">
                <h2 class="text-sm font-semibold text-slate-200 mb-4">Pengiriman</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div class="bg-slate-900/30 border border-slate-700/50 rounded-lg p-4">
                        <p class="text-slate-400">Penerima</p>
                        <p class="text-slate-100 font-medium">{{ $order->receiver_name ?? '-' }}</p>
                    </div>

                    <div class="bg-slate-900/30 border border-slate-700/50 rounded-lg p-4">
                        <p class="text-slate-400">Telepon</p>
                        <p class="text-slate-100 font-medium">{{ $order->phone ?? '-' }}</p>
                    </div>

                    <div class="md:col-span-2 bg-slate-900/30 border border-slate-700/50 rounded-lg p-4">
                        <p class="text-slate-400">Alamat</p>
                        <p class="text-slate-100 whitespace-pre-line">{{ $order->address ?? '-' }}</p>

                        @if($order->lat && $order->lng)
                            <p class="text-xs text-slate-400 mt-2">
                                Koordinat: {{ $order->lat }}, {{ $order->lng }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
