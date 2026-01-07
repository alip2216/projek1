<?php

namespace App\Http\Controllers;

use App\Models\Workout;
use Illuminate\Http\Request;

class WorkoutPlanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Asumsi workouts punya user_id
        $workouts = Workout::where('user_id', $user->id)->latest()->paginate(10);

        return view('workouts.index', compact('workouts'));
    }
}
