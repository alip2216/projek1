<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use App\Models\BmiHistory;

class ActivityController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'duration' => 'required|numeric|min:1',
            'activity_date' => 'required|date',
        ]);

        // Ambil data BMI terbaru
        $bmi = BmiHistory::where('user_id', auth()->id())
                         ->latest()
                         ->first();

        if (!$bmi) {
            return back()->withErrors(['msg' => 'Data BMI tidak ditemukan, silakan hitung BMI terlebih dahulu.']);
        }

        $weight = $bmi->weight;

        // Nilai MET
        $metValues = [
            'running' => 8.3,
            'walking' => 3.5,
            'cycling' => 7.5,
            'yoga' => 2.5,
            'swimming' => 6.0,
            'jumping_rope' => 10.0,
        ];

        $activity = $request->type;

        if (!isset($metValues[$activity])) {
            return back()->withErrors(['msg' => 'Invalid activity type selected.']);
        }

        $durationHours = $request->duration / 60;

        // Hitung kalori
        $caloriesBurned = $metValues[$activity] * $weight * $durationHours;

        // Simpan activity
        Activity::create([
            'user_id' => auth()->id(),
            'type' => $activity,
            'duration' => $request->duration,
            'calories_burned' => round($caloriesBurned),
            'activity_date' => $request->activity_date,
        ]);

        return redirect()->route('dashboard')->with('success', 'Activity saved successfully!');
    }
}
