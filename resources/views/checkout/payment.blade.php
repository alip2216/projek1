@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8">

    {{-- STEPPER --}}
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-2 text-green-600 font-semibold">
            <div class="w-8 h-8 rounded-full border-2 border-green-600 flex items-center justify-center">✓</div>
            Alamat
        </div>

        <div class="flex-1 h-px bg-gray-300 mx-4"></div>

        <div class="flex items-center gap-2 text-green-600 font-semibold">
            <div class="w-8 h-8 rounded-full border-2 border-green-600 flex items-center justify-center">✓</div>
            Keranjang
        </div>

        <div class="flex-1 h-px bg-gray-300 mx-4"></div>

        <div class="flex items-center gap-2 text-red-600 font-semibold">
            <div class="w-8 h-8 rounded-full border-2 border-red-600 flex items-center justify-center">3</div>
            Pembayaran
        </div>
    </div>

    <h1 class="text-2xl font-bold mb-6">Pembayaran</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow">
            <form method="POST" action="{{ route('checkout.pay') }}">
                @csrf

                <h2 class="font-semibold mb-4">Pilih Metode Pembayaran</h2>

                @php
                    $selected = old('payment_method', 'va_bca');
                @endphp

                <div class="space-y-3">
                    <label class="flex items-center gap-3 border p-4 rounded-lg cursor-pointer">
                        <input type="radio" name="payment_method" value="va_bca" {{ $selected === 'va_bca' ? 'checked' : '' }}>
                        <span class="font-medium">BCA Virtual Account</span>
                    </label>

                    <label class="flex items-center gap-3 border p-4 rounded-lg cursor-pointer">
                        <input type="radio" name="payment_method" value="va_bri" {{ $selected === 'va_bri' ? 'checked' : '' }}>
                        <span class="font-medium">BRI Virtual Account</span>
                    </label>

                    <label class="flex items-center gap-3 border p-4 rounded-lg cursor-pointer">
                        <input type="radio" name="payment_method" value="va_mandiri" {{ $selected === 'va_mandiri' ? 'checked' : '' }}>
                        <span class="font-medium">MANDIRI Virtual Account</span>
                    </label>

                    <label class="flex items-center gap-3 border p-4 rounded-lg cursor-pointer">
                        <input type="radio" name="payment_method" value="va_bni" {{ $selected === 'va_bni' ? 'checked' : '' }}>
                        <span class="font-medium">BNI Virtual Account</span>
                    </label>

                    <label class="flex items-center gap-3 border p-4 rounded-lg cursor-pointer">
                        <input type="radio" name="payment_method" value="ewallet" {{ $selected === 'ewallet' ? 'checked' : '' }}>
                        <span class="font-medium">GoPay / DANA / OVO</span>
                    </label>

                    <label class="flex items-center gap-3 border p-4 rounded-lg cursor-pointer">
                        <input type="radio" name="payment_method" value="retail" {{ $selected === 'retail' ? 'checked' : '' }}>
                        <span class="font-medium">Alfamart / Indomaret</span>
                    </label>
                </div>

                <button type="submit" class="w-full mt-6 bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg font-semibold">
                    Bayar Sekarang
                </button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-xl shadow h-fit">
            <h2 class="font-bold text-lg mb-4">Ringkasan Pembayaran</h2>

            <div class="flex justify-between mb-2">
                <span>Subtotal</span>
                <span>Rp {{ number_format($order->total_price,0,',','.') }}</span>
            </div>

            <div class="flex justify-between mb-2 text-sm text-gray-600">
                <span>Biaya Layanan</span>
                <span>Rp 2.000</span>
            </div>

            <div class="flex justify-between mb-2 text-sm text-gray-600">
                <span>Biaya Penanganan</span>
                <span>Rp 2.500</span>
            </div>

            <hr class="my-3">

            <div class="flex justify-between text-lg font-bold">
                <span>Total</span>
                <span class="text-teal-600">
                    Rp {{ number_format($order->total_price + 4500,0,',','.') }}
                </span>
            </div>
        </div>
    </div>

</div>
@endsection
