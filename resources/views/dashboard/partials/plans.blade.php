<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    {{-- Meal Plan --}}
    <div class="bg-white p-5 rounded-lg shadow">
        <h2 class="font-bold text-lg mb-4">Today's Meal Plan</h2>

        @if(isset($mealPlan) && is_object($mealPlan))
            <ul class="list-disc ml-5 space-y-1">
                <li><strong>Breakfast:</strong> {{ $mealPlan->breakfast ?? '-' }}</li>
                <li><strong>Lunch:</strong> {{ $mealPlan->lunch ?? '-' }}</li>
                <li><strong>Dinner:</strong> {{ $mealPlan->dinner ?? '-' }}</li>
            </ul>
        @else
            <p class="text-gray-500">No meal plan found.</p>
        @endif
    </div>

    {{-- Workout Plan --}}
    <div class="bg-white p-5 rounded-lg shadow">
        <h2 class="font-bold text-lg mb-4">Workout Plan</h2>

        @if(isset($workouts) && $workouts instanceof \Illuminate\Support\Collection && $workouts->isNotEmpty())
            @foreach($workouts as $workout)
                <div class="mb-3">
                    <p class="font-semibold">{{ $workout->title ?? '-' }}</p>
                    <p class="text-sm text-gray-600">{{ $workout->description ?? '-' }}</p>
                </div>
            @endforeach
        @else
            <p class="text-gray-500">No workout plan available.</p>
        @endif
    </div>

</div>
