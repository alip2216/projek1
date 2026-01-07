<div class="grid grid-cols-1 md:grid-cols-4 gap-6">

    {{-- =============================
        WEIGHT TREND
    ============================= --}}
    <div class="bg-white p-5 rounded-lg shadow">
        <h2 class="font-bold text-lg mb-3">Weight Trend</h2>

        <canvas id="weightChart" height="120"></canvas>

        @php
            $first = $weightValues[0] ?? null;
            $last  = count($weightValues) ? $weightValues[count($weightValues) - 1] : null;
            $diff  = ($first !== null && $last !== null) ? $last - $first : null;
        @endphp

        @if($diff !== null && count($weightValues) > 1)
            <p class="text-sm text-gray-600 mt-3">
                Berat badan
                @if($diff < 0)
                    <strong class="text-green-600">
                        turun {{ abs($diff) }} kg
                    </strong>
                @elseif($diff > 0)
                    <strong class="text-red-600">
                        naik {{ $diff }} kg
                    </strong>
                @else
                    <strong class="text-gray-600">
                        tidak berubah
                    </strong>
                @endif
                sejak pengukuran pertama
            </p>
        @else
            <p class="text-sm text-gray-500 mt-3">
                Belum cukup data untuk melihat tren berat badan
            </p>
        @endif
    </div>

    {{-- =============================
        ACTIVITY SUMMARY
    ============================= --}}
    <div class="bg-white p-5 rounded-lg shadow">
        <h2 class="font-bold text-lg mb-3">Activity</h2>

        <p class="text-4xl font-extrabold text-emerald-600">
            {{ $todaySteps ?? 0 }}
        </p>

        <p class="text-sm text-gray-600">steps hari ini</p>

        <p class="mt-3 text-sm text-gray-600">
            Total durasi:
            <strong>{{ $totalDuration ?? 0 }} menit</strong>
        </p>
    </div>

    {{-- =============================
        ACTIVITY CHART (7 DAYS)
    ============================= --}}
    <div class="bg-white p-5 rounded-lg shadow">
        
        <h2 class="font-bold text-lg mb-3">Aktivitas (7 Hari Terakhir)</h2>

        <canvas id="activityChart" height="120"></canvas>

        <p class="text-sm text-gray-600 mt-3">
            Rata-rata
            <strong class="text-emerald-600">
                {{ $activityValues->count() ? round($activityValues->avg()) : 0 }}
            </strong>
            steps / hari
        </p>
    </div>

    {{-- =============================
        BMI TERAKHIR
    ============================= --}}
    @if($bmi)
    <div class="bg-white p-5 rounded-lg shadow border">

        <div class="flex items-center gap-2 mb-1">
            <p class="text-sm text-gray-500">BMI Terakhir Kamu</p>

            {{-- Tooltip --}}
            <div class="relative group cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-4 h-4 text-gray-400 hover:text-teal-600"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M12 20a8 8 0 100-16 8 8 0 000 16z"/>
                </svg>

                <div class="absolute left-1/2 -translate-x-1/2 top-6 w-64
                            bg-gray-900 text-white text-xs rounded-lg p-3
                            opacity-0 invisible group-hover:opacity-100 group-hover:visible
                            transition duration-200 z-50 shadow-lg">
                    <p class="font-semibold mb-1">Apa itu BMI?</p>
                    <p class="mb-2">
                        BMI adalah indikator untuk menilai apakah berat badan
                        ideal berdasarkan tinggi badan.
                    </p>
                    <ul class="space-y-1">
                        <li><span class="text-yellow-300">• Underweight</span>: &lt; 18.5</li>
                        <li><span class="text-green-300">• Normal</span>: 18.5 – 24.9</li>
                        <li><span class="text-orange-300">• Overweight</span>: 25 – 29.9</li>
                        <li><span class="text-red-300">• Obesity</span>: ≥ 30</li>
                    </ul>
                </div>
            </div>
        </div>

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

        <div class="flex gap-4">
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
    @endif

    {{-- =============================
        CALORIE INTAKE
    ============================= --}}
    <div class="bg-white p-5 rounded-lg shadow md:col-span-2">

        <h2 class="font-bold text-lg mb-3">Calorie Intake (Hari Ini)</h2>

        <div class="flex justify-center items-center" style="height:260px;">
            <canvas id="calorieChart" style="max-width:240px; max-height:240px;"></canvas>
        </div>

        <p class="text-sm text-gray-600 mt-4 text-center">
            Total:
            <strong class="text-teal-600">{{ $todayCalories ?? 0 }}</strong> kcal
        </p>
    </div>
    
    <div class="lg:col-span-2">
        @include('dashboard.partials.badges')
    </div>
</div>


{{-- =============================
    CHART.JS
============================= --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // =============================
    // WEIGHT CHART
    // =============================
    new Chart(document.getElementById('weightChart'), {
        type: 'line',
        data: {
            labels: {!! json_encode($weightLabels ?? []) !!},
            datasets: [{
                data: {!! json_encode($weightValues ?? []) !!},
                borderColor: '#14b8a6',
                backgroundColor: 'rgba(20,184,166,0.15)',
                tension: 0.4,
                fill: true,
                pointRadius: 3
            }]
        },
        options: {
            plugins: { legend: { display: false } }
        }
    });

    // =============================
    // ACTIVITY CHART
    // =============================
    new Chart(document.getElementById('activityChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($activityLabels ?? []) !!},
            datasets: [{
                data: {!! json_encode($activityValues ?? []) !!},
                backgroundColor: '#6366f1',
                borderRadius: 6
            }]
        },
        options: {
            plugins: { legend: { display: false } }
        }
    });

    // =============================
    // CALORIE CHART
    // =============================
    const bmiStatus = "{{ $bmi->status ?? 'Normal' }}";
    const calorieColors = {
        Underweight: ['#3b82f6', '#60a5fa', '#93c5fd', '#bfdbfe'],
        Overweight:  ['#f59e0b', '#fbbf24', '#fcd34d', '#fde68a'],
        Obesity:     ['#ef4444', '#f87171', '#fca5a5', '#fecaca'],
        Normal:      ['#22c55e', '#4ade80', '#86efac', '#bbf7d0']
    };

    new Chart(document.getElementById('calorieChart'), {
        type: 'doughnut',
        plugins: [{
            id: 'centerText',
            beforeDraw(chart) {
                const { ctx, chartArea } = chart;
                const x = (chartArea.left + chartArea.right) / 2;
                const y = (chartArea.top + chartArea.bottom) / 2;
                const total = chart._metasets[0].total;

                ctx.save();
                ctx.textAlign = 'center';
                ctx.textBaseline = 'middle';
                ctx.font = 'bold 22px sans-serif';
                ctx.fillStyle = '#16a34a';
                ctx.fillText(`${total} kcal`, x, y - 6);
                ctx.font = '12px sans-serif';
                ctx.fillStyle = '#6b7280';
                ctx.fillText('Total', x, y + 14);
                ctx.restore();
            }
        }],
        data: {
            labels: {!! json_encode($calorieLabels ?? []) !!},
            datasets: [{
                data: {!! json_encode($calorieValues ?? []) !!},
                backgroundColor: calorieColors[bmiStatus] || calorieColors.Normal
            }]
        },
        options: {
            cutout: '70%',
            animation: { duration: 1200 }
        }
    });
</script>
