@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 space-y-6">
    <h1 class="text-2xl font-bold">Workout Plan</h1>

    @forelse($workouts as $w)
        <div class="bg-white border rounded-2xl p-4">
            <div class="font-semibold">{{ $w->title ?? 'Workout' }}</div>
            <div class="text-sm text-slate-600">{{ $w->created_at?->format('d M Y') }}</div>
        </div>
    @empty
        <div class="bg-white border rounded-2xl p-6 text-slate-600">
            No workout plan available.
        </div>
    @endforelse

    <div>{{ $workouts->links() }}</div>
</div>
@endsection
