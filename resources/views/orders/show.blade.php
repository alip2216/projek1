@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-8 space-y-6">

    {{-- HEADER ORDER --}}
    <div class="bg-white rounded-xl shadow p-6 flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold mb-1">
                Order No.{{ $order->id }}
            </h1>

            <p class="text-sm text-gray-600">
                Tanggal: {{ $order->created_at->format('d M Y, H:i') }}
            </p>
        </div>

        <div class="mt-4 md:mt-0 text-right">
            {{-- STATUS --}}
            @if($order->status === 'pending')
                <span class="inline-block px-4 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-700">
                    PENDING
                </span>
            @elseif($order->status === 'paid')
                <span class="inline-block px-4 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700">
                    PAID
                </span>
            @elseif($order->status === 'expired')
                <span class="inline-block px-4 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-700">
                    EXPIRED
                </span>
            @endif

            <p class="mt-2 text-lg font-bold text-teal-600">
                Rp {{ number_format($order->total_price, 0, ',', '.') }}
            </p>
        </div>
    </div>

    {{-- INFO PEMBAYARAN VA --}}
    @if($order->status === 'pending')
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 mt-4">
        <h2 class="text-lg font-semibold text-yellow-800 mb-2">
            Pembayaran Virtual Account
        </h2>

        <p class="text-sm text-gray-700 mb-2">
            Nomor Virtual Account:
        </p>

        <div class="flex items-center justify-between bg-white border rounded-lg p-4 mb-3">
            <span class="text-xl font-bold tracking-wider">
                {{ $order->va_number }}
            </span>
            <button
                onclick="navigator.clipboard.writeText('{{ $order->va_number }}')"
                class="px-4 py-2 text-sm rounded bg-teal-600 text-white hover:bg-teal-700">
                Salin
            </button>
        </div>

        {{-- COUNTDOWN --}}
        <p class="text-sm text-gray-600">
            Batas pembayaran:
            <span class="font-semibold text-red-600" id="countdown"></span>
        </p>
        {{-- OPTIONAL: INFO --}}
        <p class="mt-3 text-xs text-gray-500">
            Pembayaran akan diverifikasi otomatis setelah berhasil.
        </p>
    </div>

    <script>
    const expiredAt = new Date("{{ $order->expired_at }}").getTime();

    const timer = setInterval(() => {
        const now = new Date().getTime();
        const distance = expiredAt - now;

        if (distance <= 0) {
            clearInterval(timer);
            document.getElementById("countdown").innerHTML = "EXPIRED";
            location.reload();
            return;
        }

        const hours = Math.floor((distance / (1000 * 60 * 60)));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById("countdown").innerHTML =
            hours + "j " + minutes + "m " + seconds + "d";
    }, 1000);
    </script>
    @endif

    {{-- DETAIL PRODUK --}}
    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="px-6 py-4 border-b">
            <h2 class="text-lg font-semibold">Detail Produk</h2>
        </div>

        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Produk</th>
                    <th class="px-6 py-3 text-center">Qty</th>
                    <th class="px-6 py-3 text-right">Harga</th>
                    <th class="px-6 py-3 text-right">Subtotal</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @foreach($order->items as $item)
                    <tr>
                        <td class="px-6 py-4">
                            {{ $item->product->name }}
                        </td>

                        <td class="px-6 py-4 text-center">
                            {{ $item->qty }}
                        </td>

                        <td class="px-6 py-4 text-right">
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </td>

                        <td class="px-6 py-4 text-right font-semibold">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>

            <tfoot class="bg-gray-50">
                <tr>
                    <td colspan="3" class="px-6 py-4 text-right font-bold">
                        Total
                    </td>
                    <td class="px-6 py-4 text-right font-bold text-teal-600">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    {{-- ACTION --}}
    <div class="flex justify-end">
        <a href="{{ route('orders.index') }}"
           class="px-6 py-2 rounded border border-gray-300 text-gray-700 hover:bg-gray-100">
            Kembali ke Riwayat Pesanan
        </a>
    </div>

</div>
@endsection
