@extends('layouts.admin')

@section('content')

<div class="space-y-8">

    {{-- TOP SUMMARY --}}
    <div>
        <h2 class="text-xl font-semibold text-slate-100">
            Welcome back, Admin 👋
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
            <x-admin.summary
                title="Total Users"
                :value="$totalUsers"
                icon="people"
            />

            <x-admin.summary
                title="Active Users (7 Days)"
                :value="$activeUsers"
                icon="activity"
            />

            <x-admin.summary
                title="Avg BMI"
                :value="$avgBmi"
                badge="{{ $avgBmi == 0 ? 'N/A' : ($avgBmi < 25 ? 'Normal' : 'Overweight') }}"
                icon="heart-pulse"
            />

            <x-admin.summary
                title="Badges Earned"
                :value="$badgesEarned"
                icon="award"
            />
        </div>

    </div>

    {{-- MAIN CONTENT --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- LEFT --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-slate-800 rounded-xl p-6">
                <h4 class="text-sm font-semibold text-slate-200 mb-1">
                    BMI Distribution
                </h4>

                <p class="text-xs text-slate-400 mb-4">
                    Grafik ini menunjukkan proporsi kategori BMI seluruh user berdasarkan data pengukuran terakhir.
                </p>

                <div class="relative h-56">
                    <canvas id="bmiChart"></canvas>
                </div>
            </div>

            <div class="bg-slate-800 rounded-xl p-6">
                <h4 class="text-sm font-semibold text-slate-200 mb-1">
                    Activity Trend
                </h4>

                <p class="text-xs text-slate-400 mb-4">
                    Grafik ini menampilkan jumlah aktivitas user per hari dalam 7 hari terakhir.
                </p>

                <div class="relative h-56">
                    <canvas id="activityChart"></canvas>
                </div>
            </div>  
        </div>

        {{-- RIGHT --}}
        <div class="space-y-6">
            <div class="bg-slate-800 rounded-xl p-6">
                <h4 class="text-sm font-semibold mb-3 text-slate-200">
                    Alerts
                </h4>
                @foreach($alerts as $user)
                    <x-admin.alert
                        :name="$user->name"
                        message="Perlu perhatian"
                    />
                @endforeach
            </div>

            <div class="bg-slate-800 rounded-xl p-6">
                <h4 class="text-sm font-semibold mb-3 text-slate-200">
                    Recent Users
                </h4>
                @foreach($recentUsers as $user)
                    <x-admin.recent-user
                        :name="$user->name"
                        :email="$user->email"
                    />
                @endforeach
            </div>
        </div>
    </div>

</div>

@endsection
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {

    /* ================= BMI DISTRIBUTION ================= */
    const bmiCtx = document.getElementById('bmiChart');
    if (bmiCtx) {
        new Chart(bmiCtx, {
            type: 'doughnut',
            data: {
                labels: ['Underweight', 'Normal', 'Overweight', 'Obese'],
                datasets: [{
                    data: [
                        {{ $bmiDistribution['underweight'] }},
                        {{ $bmiDistribution['normal'] }},
                        {{ $bmiDistribution['overweight'] }},
                        {{ $bmiDistribution['obese'] }}
                    ],
                    backgroundColor: [
                        '#60a5fa',
                        '#10b981',
                        '#facc15',
                        '#ef4444'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#e5e7eb' }
                    }
                }
            }
        });
    }

    /* ================= ACTIVITY TREND ================= */
    const activityCtx = document.getElementById('activityChart');
    if (activityCtx) {
        new Chart(activityCtx, {
            type: 'line',
            data: {
                labels: ['6 Hari','5 Hari','4 Hari','3 Hari','2 Hari','1 Hari','Hari Ini'],
                datasets: [{
                    label: 'Aktivitas',
                    data: @json($activityTrend),
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16,185,129,0.15)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { ticks: { color: '#9ca3af' } },
                    y: { ticks: { color: '#9ca3af' } }
                }
            }
        });
    }

});
</script>
@endpush
