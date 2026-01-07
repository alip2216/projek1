<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\AdminAnalyticsService;

class DashboardController extends Controller
{
    public function index(AdminAnalyticsService $analytics)
    {
        return view('admin.dashboard', [
            // SUMMARY (KPI)
            ...$analytics->summary(),

            // CHARTS
            'bmiDistribution' => $analytics->bmiDistribution(),
            'activityTrend'   => $analytics->activityTrend(),

            // SIDEBAR DATA
            'alerts'      => $analytics->alerts(),
            'recentUsers' => $analytics->recentUsers(),
        ]);
    }
}
