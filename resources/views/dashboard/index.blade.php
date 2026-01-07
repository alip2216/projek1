@extends('layouts.app')

@section('content')
<div class="py-10 space-y-10">

    {{-- Welcome --}}
    <h1 class="text-3xl font-bold">
        Welcome, {{ Auth::user()->name }} 👋
    </h1>

    {{-- Analytics / Charts --}}
    @include('dashboard.partials.analytics')

    {{-- Solusi Kesehatan --}}
    @include('dashboard.partials.features')

    {{-- Meal & Workout --}}
    @include('dashboard.partials.plans')

    {{-- Articles --}}
    @include('dashboard.partials.articles')

</div>
@endsection
