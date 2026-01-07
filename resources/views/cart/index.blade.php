@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-8">

    {{-- STEPPER --}}
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-2 text-green-600 font-semibold">
            <div class="w-8 h-8 rounded-full border-2 border-green-600 flex items-center justify-center">✓</div>
            Alamat
        </div>
        <div class="flex-1 h-px bg-gray-300 mx-4"></div>

        <div class="flex items-center gap-2 text-red-600 font-semibold">
            <div class="w-8 h-8 rounded-full border-2 border-red-600 flex items-center justify-center">2</div>
            Keranjang
        </div>

        <div class="flex-1 h-px bg-gray-300 mx-4"></div>
        <div class="flex items-center gap-2 text-gray-400">
            <div class="w-8 h-8 rounded-full border-2 border-gray-300 flex items-center justify-center">3</div>
            Pembayaran
        </div>
    </div>

    <h1 class="text-2xl font-bold mb-6">Review Pesanan</h1>

    @if(empty($cart))
        <div class="bg-white p-6 rounded-xl shadow text-gray-600">
            Keranjang masih kosong.
        </div>

        <div class="mt-6 text-center">
            <a href="{{ route('products.index') }}"
               class="inline-block bg-teal-600 text-white px-6 py-3 rounded-lg">
                Belanja Sekarang
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-4 text-left">Produk</th>
                            <th class="p-4 text-center">Qty</th>
                            <th class="p-4 text-right">Harga</th>
                            <th class="p-4 text-right">Subtotal</th>
                            <th class="p-4"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cart as $id => $item)
                            <tr class="border-t">
                                <td class="p-4 font-medium">{{ $item['name'] }}</td>
                                <td class="p-4 text-center">{{ $item['qty'] }}</td>
                                <td class="p-4 text-right">Rp {{ number_format($item['price'],0,',','.') }}</td>
                                <td class="p-4 text-right font-semibold text-teal-600">
                                    Rp {{ number_format($item['price'] * $item['qty'],0,',','.') }}
                                </td>
                                <td class="p-4 text-center">
                                    <form action="{{ route('cart.remove', $id) }}" method="POST">
                                        @csrf
                                        <button class="text-red-500 hover:underline text-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-white p-6 rounded-xl shadow h-fit">
                <h2 class="font-bold text-lg mb-4">Ringkasan Pembayaran</h2>

                <div class="flex justify-between mb-3">
                    <span>Subtotal</span>
                    <span class="font-semibold">Rp {{ number_format($total,0,',','.') }}</span>
                </div>

                <div class="flex justify-between mb-3 text-sm text-gray-600">
                    <span>Biaya Layanan</span>
                    <span>Rp 2.000</span>
                </div>

                <div class="flex justify-between mb-3 text-sm text-gray-600">
                    <span>Biaya Penanganan</span>
                    <span>Rp 2.500</span>
                </div>

                <hr class="my-4">

                <div class="flex justify-between text-lg font-bold">
                    <span>Total</span>
                    <span class="text-teal-600">Rp {{ number_format($total + 4500,0,',','.') }}</span>
                </div>

                <a href="{{ route('checkout.payment') }}"
                   class="block text-center mt-6 bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg font-semibold">
                    Lanjut ke Pembayaran
                </a>
            </div>
        </div>
    @endif

</div>
@endsection
