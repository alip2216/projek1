<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\BmiHistory;
use App\Models\Food;
use App\Models\Activity;
use App\Models\MealPlan;
use App\Models\Workout;
use App\Models\Article;
use Illuminate\Support\Carbon;
use App\Models\Badge;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // BMI
        $bmi = BmiHistory::where('user_id', $user->id)
                         ->latest()
                         ->first();

        // Calories
        $todayCalories = Food::where('user_id', $user->id)
                             ->whereDate('eaten_at', today())
                             ->sum('calories');

        // =============================
        // Calorie Chart (Today)
        // =============================
        $calorieChart = Food::where('user_id', $user->id)
            ->whereDate('eaten_at', today())
            ->selectRaw('meal_type, SUM(calories) as total_calories')
            ->groupBy('meal_type')
            ->get();

        // Labels & values untuk doughnut chart
        $calorieLabels = $calorieChart->pluck('meal_type');
        $calorieValues = $calorieChart->pluck('total_calories');

        // TDEE
        $tdee = $bmi->tdee ?? 0;

        // =============================
        //     ACTIVITY SECTION
        // =============================

        // Semua aktivitas user
        $activities = Activity::where('user_id', $user->id)
                            ->orderBy('activity_date', 'desc')
                            ->get();

        // Total steps (semua kalori terbakar)
        $totalSteps = Activity::where('user_id', $user->id)
                            ->sum('calories_burned');

        // Total duration (all time)
        $totalDuration = Activity::where('user_id', $user->id)
                                ->sum('duration');

        // Steps hari ini
        $todaySteps = Activity::where('user_id', $user->id)
                            ->whereDate('activity_date', today())
                            ->sum('calories_burned');

        // Aktivitas terbaru (5 data)
        $recentActivities = Activity::where('user_id', $user->id)
                                    ->orderBy('activity_date', 'desc')
                                    ->limit(5)
                                    ->get();

        // =============================
        // Weight Progress
        // =============================
        $weightLabels = BmiHistory::where('user_id', $user->id)
                                ->pluck('created_at')
                                ->map->format('M d');

        $weightValues = BmiHistory::where('user_id', $user->id)
                                ->pluck('weight');

        // =============================
        // Badges
        // =============================
        $badges = $user->badges()->latest('user_badges.earned_at')->get();

        // =============================
        // Meal Plan
        // =============================
        $mealPlan = MealPlan::where('bmi_category', $bmi->status ?? null)
                            ->first();

        // =============================
        // Workouts
        // =============================
        // Normalisasi status BMI agar konsisten (Normal → normal, dll)
        $bmiStatus = strtolower($bmi->status ?? 'normal');

        // Ambil workout sesuai kategori BMI
        $workouts = Workout::where('category', $bmiStatus)->get();

        // =============================
        // Articles
        // =============================
        $articles = Article::latest()->limit(3)->get();
        $banners = Article::latest()->take(3)->get();

        // =============================
        // Activity Chart (Last 7 Days)
        // =============================
        $activityChart = Activity::where('user_id', $user->id)
            ->whereDate('activity_date', '>=', now()->subDays(6))
            ->selectRaw('DATE(activity_date) as date, SUM(calories_burned) as steps')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Labels & values untuk Chart.js
        $activityLabels = $activityChart->pluck('date')
            ->map(fn ($date) => Carbon::parse($date)->format('D'));

        $activityValues = $activityChart->pluck('steps');

        return view('dashboard.index', compact(
            'bmi',
            'todayCalories',
            'tdee',
            'todaySteps',
            'totalSteps',
            'totalDuration',
            'activities',
            'recentActivities',
            'weightLabels',
            'weightValues',
            'badges',
            'mealPlan',
            'workouts',
            'articles',
            'banners',
            'activityLabels',
            'activityValues',
            'calorieLabels',
            'calorieValues'
        ));
    }
    public function bmiHistory()
    {
        $histories = BmiHistory::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard.bmi-history', compact('histories'));
    }

    public function bmiForm()
    {
        return view('dashboard.bmi-form');
    }

    public function bmiStore(Request $request)
    {
        $request->validate([
            'weight' => 'required|numeric|min:20|max:300',
            'height' => 'required|numeric|min:100|max:250',
        ]);

        $user = Auth::user();

        // Hitung BMI
        $heightMeter = $request->height / 100;
        $bmiValue = $request->weight / ($heightMeter * $heightMeter);

        // Tentukan status BMI
        if ($bmiValue < 18.5) $status = 'Underweight';
        elseif ($bmiValue < 25) $status = 'Normal';
        elseif ($bmiValue < 30) $status = 'Overweight';
        else $status = 'Obesity';

        // Pastikan gender dan age tersedia
        if (!$user->gender || !$user->age) {
            return back()->with('error', 'Please update your gender and age in profile settings.');
        }

        // Hitung BMR (Mifflin-St Jeor Equation)
        if ($user->gender === 'male') {
            $bmr = 10 * $request->weight + 6.25 * $request->height - 5 * $user->age + 5;
        } else {
            $bmr = 10 * $request->weight + 6.25 * $request->height - 5 * $user->age - 161;
        }

        // Hitung TDEE (activity level default = moderate 1.55)
        $tdee = $bmr * 1.55;

        // Simpan ke database
        BmiHistory::create([
            'user_id' => $user->id,
            'weight' => $request->weight,
            'height' => $request->height,
            'bmi' => round($bmiValue, 2),
            'status' => $status,
            'bmr' => round($bmr),
            'tdee' => round($tdee),
        ]);

        return back()->with('bmi_result', [
            'bmi'    => round($bmiValue, 1),
            'status' => $status,
            'height' => $request->height,
            'weight' => $request->weight,
            'gender' => $user->gender,
        ]);
    }

    public function activityForm()
    {
        return view('dashboard.activity-form');
    }
    public function activityStore(Request $request)
    {
        $request->validate([
            'type' => 'required|string|max:255',
            'duration' => 'required|numeric|min:1',
            'calories_burned' => 'required|numeric|min:0',
            'activity_date' => 'required|date',
        ]);

        Activity::create([
            'user_id' => Auth::id(),
            'type' => $request->type,
            'duration' => $request->duration,
            'calories_burned' => $request->calories_burned,
            'activity_date' => $request->activity_date,
        ]);

        return redirect()->route('dashboard')->with('success', 'Activity added successfully!');
    }
    public function foodForm()
    {
        return view('dashboard.food-form');
    }

    public function foodStore(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'meal_type' => 'required|in:breakfast,lunch,dinner,snack',
            'calories'  => 'required|numeric|min:0',
            'protein'   => 'nullable|numeric|min:0',
            'carbs'     => 'nullable|numeric|min:0',
            'fat'       => 'nullable|numeric|min:0',
            'eaten_at'  => 'required|date',
        ]);


        Food::create([
            'user_id'   => Auth::id(),
            'name'      => $request->name,
            'meal_type' => $request->meal_type,
            'calories'  => $request->calories,
            'protein'   => $request->protein,
            'carbs'     => $request->carbs,
            'fat'       => $request->fat,
            'eaten_at'  => $request->eaten_at,
        ]);

        return redirect()->route('dashboard')->with('success', 'Food entry added successfully!');
    }

}
