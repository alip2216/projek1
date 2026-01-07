@extends('layouts.admin')
@section('title','Admin Afsan - Tambah Workout')

@section('content')
<div class="max-w-3xl space-y-6">
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-xl font-semibold text-slate-100">Tambah Workout</h1>
      <p class="text-sm text-slate-400">Master workout untuk user.</p>
    </div>
    <a href="{{ route('admin.workouts.index') }}" class="px-4 py-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-white">Kembali</a>
  </div>

  <form method="POST" action="{{ route('admin.workouts.store') }}" class="bg-slate-800 rounded-2xl p-6 space-y-4 border border-slate-700/60">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="text-sm text-slate-300">Category</label>
        <select name="category" class="mt-2 w-full bg-slate-900/40 border border-slate-700 rounded-lg px-3 py-2 text-slate-100">
          @foreach(['underweight','normal','overweight','obese'] as $c)
            <option value="{{ $c }}">{{ $c }}</option>
          @endforeach
        </select>
      </div>

      <div>
        <label class="text-sm text-slate-300">Difficulty</label>
        <input name="difficulty" value="{{ old('difficulty') }}"
               class="mt-2 w-full bg-slate-900/40 border border-slate-700 rounded-lg px-3 py-2 text-slate-100">
      </div>
    </div>

    <div>
      <label class="text-sm text-slate-300">Title</label>
      <input name="title" value="{{ old('title') }}"
             class="mt-2 w-full bg-slate-900/40 border border-slate-700 rounded-lg px-3 py-2 text-slate-100">
    </div>

    <div>
      <label class="text-sm text-slate-300">Description</label>
      <textarea name="description" rows="5"
                class="mt-2 w-full bg-slate-900/40 border border-slate-700 rounded-lg px-3 py-2 text-slate-100">{{ old('description') }}</textarea>
    </div>

    <div class="flex gap-2">
      <button class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white">Simpan</button>
      <a href="{{ route('admin.workouts.index') }}" class="px-5 py-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-white">Batal</a>
    </div>
  </form>
</div>
@endsection
