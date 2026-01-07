<?php

namespace App\Services\Admin;

use App\Models\User;
use App\Models\Activity;
use App\Models\BmiHistory;
use App\Models\UserBadge;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminAnalyticsService
{
    public function summary(): array
    {
        return [
            // USERS
            'totalUsers' => User::count(),

            'activeUsers' => Activity::where('created_at', '>=', Carbon::now()->subDays(7))
                ->distinct('user_id')
                ->count('user_id'),

            // BMI (AVG)
            'avgBmi' => round(
                (float) BmiHistory::avg('bmi'),
                1
            ),

            // BADGES
            'badgesEarned' => UserBadge::count(),
        ];
    }

    public function bmiDistribution(): array
    {
        return [
            'underweight' => BmiHistory::where('bmi', '<', 18.5)->count(),
            'normal'      => BmiHistory::whereBetween('bmi', [18.5, 24.9])->count(),
            'overweight'  => BmiHistory::whereBetween('bmi', [25, 29.9])->count(),
            'obese'       => BmiHistory::where('bmi', '>=', 30)->count(),
        ];
    }

    public function activityTrend(): array
    {
        $raw = Activity::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', Carbon::now()->subDays(6))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date')
            ->toArray();

        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->toDateString();
            $data[] = $raw[$date] ?? 0;
        }

        return $data;
    }

    public function alerts()
    {
        return User::whereHas('bmiHistories', function ($q) {
                $q->where('bmi', '>=', 30);
            })
            ->latest()
            ->limit(5)
            ->get();
    }

    public function recentUsers()
    {
        return User::latest()
            ->limit(5)
            ->get();
    }
}
