@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 space-y-6">
    <h1 class="text-2xl font-bold">Today's Meal Plan</h1>

    @if($plan)
        <div class="bg-white border rounded-2xl p-6">
            <div class="text-slate-700">Rencana makan hari ini tersedia.</div>
            {{-- sesuaikan field meal_plans kamu --}}
        </div>
    @else
        <div class="bg-white border rounded-2xl p-6 text-slate-600">
            No meal plan found.
        </div>
    @endif
</div>
@endsection
