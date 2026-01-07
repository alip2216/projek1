@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-8">

    <h1 class="text-2xl font-bold mb-6">Riwayat Pesanan</h1>

    @if($orders->isEmpty())
        <div class="bg-white rounded-lg shadow p-6 text-center text-gray-600">
            Belum ada pesanan.
        </div>
    @else
        <div class="bg-white rounded-xl shadow overflow-hidden">

            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3 text-left">ID</th>
                        <th class="px-6 py-3 text-left">Tanggal</th>
                        <th class="px-6 py-3 text-right">Total</th>
                        <th class="px-6 py-3 text-center">Status</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @foreach($orders as $order)
                        <tr class="hover:bg-gray-50 transition">
                            {{-- ID --}}
                            <td class="px-6 py-4 font-medium">
                                #{{ $order->id }}
                            </td>

                            {{-- Tanggal --}}
                            <td class="px-6 py-4 text-gray-600">
                                {{ $order->created_at->format('d M Y, H:i') }}
                            </td>

                            {{-- Total --}}
                            <td class="px-6 py-4 text-right font-semibold text-teal-600">
                                Rp {{ number_format($order->total_price, 0, ',', '.') }}
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-4 text-center">
                                @if($order->status === 'pending')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                        PENDING
                                    </span>
                                @elseif($order->status === 'paid')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                        PAID
                                    </span>
                                @elseif($order->status === 'expired')
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                        EXPIRED
                                    </span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4 text-center space-x-2">
                                <a href="{{ route('orders.show', $order) }}"
                                   class="inline-block text-sm text-teal-600 hover:underline">
                                    Detail
                                </a>

                                @if($order->status === 'pending')
                                    <a href="{{ route('orders.show', $order) }}"
                                       class="inline-block text-sm text-yellow-600 hover:underline">
                                        Bayar
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    @endif

</div>
@endsection
