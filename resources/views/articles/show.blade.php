@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8 space-y-6">
    <a href="{{ route('articles.index') }}" class="text-emerald-600">← Kembali</a>

    <h1 class="text-3xl font-bold text-slate-900">{{ $article->title }}</h1>
    <div class="text-sm text-slate-500">{{ $article->created_at?->format('d M Y') }}</div>

    @if(!empty($article->image))
        <img src="{{ asset('storage/'.$article->image) }}" class="w-full rounded-2xl border" alt="img">
    @endif

    <div class="prose max-w-none">
        {!! $article->content !!}
    </div>
</div>
@endsection
