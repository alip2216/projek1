@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8 space-y-6">
    <h1 class="text-2xl font-bold">Badges</h1>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($badges as $b)
            <div class="bg-white border rounded-2xl p-4">
                <div class="font-semibold">{{ $b->name ?? 'Badge' }}</div>
                <div class="text-sm text-slate-600 mt-1">{{ $b->description ?? '-' }}</div>
            </div>
        @endforeach
    </div>
</div>
@endsection
