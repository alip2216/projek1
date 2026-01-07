<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Workout;
use Illuminate\Http\Request;

class WorkoutPlanController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $workouts = Workout::query()
            ->when($q, function ($query) use ($q) {
                $query->where('category', 'like', "%{$q}%")
                    ->orWhere('title', 'like', "%{$q}%")
                    ->orWhere('difficulty', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.workouts.index', compact('workouts', 'q'));
    }

    public function create()
    {
        return view('admin.workouts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category'     => ['required', 'in:underweight,normal,overweight,obese'],
            'title'        => ['required', 'string', 'max:255'],
            'difficulty'   => ['required', 'string', 'max:255'],
            'description'  => ['required', 'string'],
        ]);

        Workout::create($validated);

        return redirect()
            ->route('admin.workouts.index')
            ->with('success', 'Workout berhasil ditambahkan.');
    }

    public function edit(Workout $workout)
    {
        return view('admin.workouts.edit', compact('workout'));
    }

    public function update(Request $request, Workout $workout)
    {
        $validated = $request->validate([
            'category'     => ['required', 'in:underweight,normal,overweight,obese'],
            'title'        => ['required', 'string', 'max:255'],
            'difficulty'   => ['required', 'string', 'max:255'],
            'description'  => ['required', 'string'],
        ]);

        $workout->update($validated);

        return redirect()
            ->route('admin.workouts.index')
            ->with('success', 'Workout berhasil diperbarui.');
    }

    public function destroy(Workout $workout)
    {
        $workout->delete();

        return redirect()
            ->route('admin.workouts.index')
            ->with('success', 'Workout berhasil dihapus.');
    }
}
