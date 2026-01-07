@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow mt-10">

    <h2 class="text-2xl font-semibold mb-4">Add Food Intake</h2>

    <form method="POST" action="{{ route('food.store') }}">
        @csrf

        {{-- Food Name --}}
        <label class="block mb-2 font-medium">Food Name</label>
        <input type="text"
               name="name"
               class="w-full border p-2 rounded mb-4"
               required>

        {{-- Meal Type --}}
        <label class="block mb-2 font-medium">Meal Type</label>
        <select name="meal_type"
                class="w-full border p-2 rounded mb-4"
                required>
            <option value="">-- Select Meal Type --</option>
            <option value="breakfast">Breakfast</option>
            <option value="lunch">Lunch</option>
            <option value="dinner">Dinner</option>
            <option value="snack">Snack</option>
        </select>

        {{-- Calories --}}
        <label class="block mb-2 font-medium">Calories (kcal)</label>
        <input type="number"
               name="calories"
               class="w-full border p-2 rounded mb-4"
               required>

        {{-- Protein --}}
        <label class="block mb-2 font-medium">Protein (g)</label>
        <input type="number"
               name="protein"
               class="w-full border p-2 rounded mb-4">

        {{-- Carbs --}}
        <label class="block mb-2 font-medium">Carbs (g)</label>
        <input type="number"
               name="carbs"
               class="w-full border p-2 rounded mb-4">

        {{-- Fat --}}
        <label class="block mb-2 font-medium">Fat (g)</label>
        <input type="number"
               name="fat"
               class="w-full border p-2 rounded mb-4">

        {{-- Date --}}
        <label class="block mb-2 font-medium">Date</label>
        <input type="date"
               name="eaten_at"
               class="w-full border p-2 rounded mb-4"
               required>

        <button
            class="px-4 py-2 bg-teal-600 text-white rounded hover:bg-teal-700 w-full">
            Save Food Intake
        </button>
    </form>

</div>
@endsection
