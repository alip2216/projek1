@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow mt-10">

    <h2 class="text-2xl font-bold mb-4 text-center">Calculate Your BMI</h2>

    {{-- ERROR --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc ml-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM BMI --}}
    <form action="{{ route('bmi.store') }}" method="POST">
        @csrf

        <label class="block mb-2 font-semibold">Weight (kg)</label>
        <input type="number" name="weight"
               class="w-full p-2 border rounded mb-4"
               required>

        <label class="block mb-2 font-semibold">Height (cm)</label>
        <input type="number" name="height"
               class="w-full p-2 border rounded mb-4"
               required>

        <button type="submit"
                class="w-full bg-teal-600 hover:bg-teal-700 text-white p-2 rounded">
            Calculate BMI
        </button>
    </form>

    {{-- RESULT BMI --}}
    @if(session('bmi_result'))
    @php $result = session('bmi_result'); @endphp

    <div class="mt-8 bg-gray-50 rounded-xl border p-6 text-center">

        <h3 class="text-lg font-semibold mb-1">
            BMI untuk {{ $result['gender'] === 'male' ? 'Laki-laki' : 'Perempuan' }}
        </h3>

        <p class="text-3xl font-bold text-red-600 mb-4">
            {{ $result['status'] }}
        </p>

        <div class="flex justify-center gap-10 mb-6">
            <div>
                <p class="text-gray-500 text-sm">Tinggi (cm)</p>
                <p class="font-bold">{{ $result['height'] }}</p>
            </div>
            <div>
                <p class="text-gray-500 text-sm">Berat (kg)</p>
                <p class="font-bold">{{ $result['weight'] }}</p>
            </div>
        </div>

        {{-- BMI BAR --}}
        <div class="relative w-full h-4 bg-gray-200 rounded-full mb-4">
            <div class="absolute inset-0 bg-gradient-to-r from-red-500 via-green-400 to-red-500 rounded-full"></div>

            <div class="absolute -top-3"
                 style="left: {{ min(max(($result['bmi'] / 40) * 100, 0), 100) }}%;">
                <span class="bg-black text-white text-xs px-2 py-1 rounded-full">
                    {{ $result['bmi'] }}
                </span>
            </div>
        </div>

        <p class="text-gray-600 mb-4">
            Pastikan asupan kalori sesuai kebutuhan harian & konsumsi makanan sehat
        </p>

        <a href="{{ route('bmi.form') }}"
           class="text-red-500 font-semibold hover:underline">
            Cek Ulang
        </a>
        <div class="mt-4">
            <a href="{{ route('bmi.history') }}"
            class="inline-block text-teal-600 font-semibold hover:underline">
                Lihat Riwayat BMI
            </a>
        </div>
    </div>
    @endif

</div>
@endsection
