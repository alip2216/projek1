<?php

namespace App\Http\Controllers;

use App\Models\MealPlan;
use Illuminate\Http\Request;

class MealPlanController extends Controller
{
    public function today(Request $request)
    {
        $user = $request->user();

        // Asumsi ada kolom user_id dan date di meal_plans.
        // Kalau struktur beda, kasih screenshot struktur tabel meal_plans biar aku sesuaikan.
        $plan = MealPlan::where('user_id', $user->id)
            ->whereDate('date', now()->toDateString())
            ->latest()
            ->first();

        return view('meal_plans.today', compact('plan'));
    }
}
