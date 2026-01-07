<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MealPlan;
use Illuminate\Http\Request;

class MealPlanController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        $mealPlans = MealPlan::query()
            ->when($q, function ($query) use ($q) {
                $query->where('bmi_category', 'like', "%{$q}%")
                    ->orWhere('day', 'like', "%{$q}%")
                    ->orWhere('breakfast', 'like', "%{$q}%")
                    ->orWhere('lunch', 'like', "%{$q}%")
                    ->orWhere('dinner', 'like', "%{$q}%");
            })
            ->orderBy('day')
            ->paginate(10)
            ->withQueryString();

        return view('admin.meal_plans.index', compact('mealPlans', 'q'));
    }

    public function create()
    {
        return view('admin.meal_plans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bmi_category' => ['required', 'in:underweight,normal,overweight,obese'],
            'day'          => ['required', 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'breakfast'    => ['required', 'string', 'max:255'],
            'lunch'        => ['required', 'string', 'max:255'],
            'dinner'       => ['required', 'string', 'max:255'],
        ]);

        MealPlan::create($validated);

        return redirect()
            ->route('admin.meal-plans.index')
            ->with('success', 'Meal Plan berhasil ditambahkan.');
    }

    public function edit(MealPlan $meal_plan)
    {
        return view('admin.meal_plans.edit', [
            'mealPlan' => $meal_plan
        ]);
    }

    public function update(Request $request, MealPlan $meal_plan)
    {
        $validated = $request->validate([
            'bmi_category' => ['required', 'in:underweight,normal,overweight,obese'],
            'day'          => ['required', 'in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday,Sunday'],
            'breakfast'    => ['required', 'string', 'max:255'],
            'lunch'        => ['required', 'string', 'max:255'],
            'dinner'       => ['required', 'string', 'max:255'],
        ]);

        $meal_plan->update($validated);

        return redirect()
            ->route('admin.meal-plans.index')
            ->with('success', 'Meal Plan berhasil diperbarui.');
    }

    public function destroy(MealPlan $meal_plan)
    {
        $meal_plan->delete();

        return redirect()
            ->route('admin.meal-plans.index')
            ->with('success', 'Meal Plan berhasil dihapus.');
    }
}
