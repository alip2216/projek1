@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto mt-10">

    <h2 class="text-2xl font-bold mb-6">Riwayat BMI</h2>

    @if($histories->isEmpty())
        <p class="text-gray-500">Belum ada data BMI.</p>
    @else
        {{-- CARD CONTAINER --}}
        <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden">

            <table class="w-full border-collapse">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">
                            Tanggal
                        </th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">
                            Berat (kg)
                        </th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">
                            Tinggi (cm)
                        </th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">
                            BMI
                        </th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-600">
                            Status
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @foreach($histories as $index => $item)
                        <tr class="
                            {{ $index % 2 === 0 ? 'bg-white' : 'bg-gray-50' }}
                            hover:bg-emerald-50 transition
                        ">
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $item->created_at->format('d M Y') }}
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $item->weight }}
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $item->height }}
                            </td>

                            <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                                {{ $item->bmi }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    @if($item->status === 'Normal')
                                        bg-green-100 text-green-700
                                    @elseif($item->status === 'Underweight')
                                        bg-yellow-100 text-yellow-700
                                    @elseif($item->status === 'Overweight')
                                        bg-orange-100 text-orange-700
                                    @else
                                        bg-red-100 text-red-700
                                    @endif">
                                    {{ $item->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    @endif

</div>
@endsection
