{{-- BMI TERAKHIR --}}
@if($bmi)
<div class="max-w-md">

    <div class="bg-white rounded-xl shadow border p-6">

        <p class="text-sm text-gray-500 mb-1">
            BMI Terakhir Kamu
        </p>

        <div class="flex items-center gap-3 mb-2">
            <span class="text-3xl font-bold text-gray-900">
                {{ $bmi->bmi }}
            </span>

            <span class="px-3 py-1 rounded-full text-sm font-semibold
                @if($bmi->status === 'Normal')
                    bg-green-100 text-green-700
                @elseif($bmi->status === 'Underweight')
                    bg-yellow-100 text-yellow-700
                @elseif($bmi->status === 'Overweight')
                    bg-orange-100 text-orange-700
                @else
                    bg-red-100 text-red-700
                @endif">
                {{ $bmi->status }}
            </span>
        </div>

        <p class="text-sm text-gray-500 mb-4">
            Dihitung pada {{ $bmi->created_at->format('d M Y') }}
        </p>

        <div class="flex gap-6">
            <a href="{{ route('bmi.form') }}"
               class="text-teal-600 font-semibold hover:underline text-sm">
                Hitung Ulang
            </a>

            <a href="{{ route('bmi.history') }}"
               class="text-gray-600 font-semibold hover:underline text-sm">
                Lihat Riwayat
            </a>
        </div>

    </div>
</div>
@endif
