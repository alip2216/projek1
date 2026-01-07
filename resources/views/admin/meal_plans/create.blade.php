@extends('layouts.admin')
@section('title','Admin Afsan - Tambah Meal Plan')

@section('content')
<div class="max-w-3xl space-y-6">
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-xl font-semibold text-slate-100">Tambah Meal Plan</h1>
      <p class="text-sm text-slate-400">Set menu per hari dan kategori BMI.</p>
    </div>
    <a href="{{ route('admin.meal-plans.index') }}" class="px-4 py-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-white">Kembali</a>
  </div>

  <form method="POST" action="{{ route('admin.meal-plans.store') }}" class="bg-slate-800 rounded-2xl p-6 space-y-4 border border-slate-700/60">
    @csrf

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="text-sm text-slate-300">BMI Category</label>
        <select name="bmi_category" class="mt-2 w-full bg-slate-900/40 border border-slate-700 rounded-lg px-3 py-2 text-slate-100">
          <option value="underweight">underweight</option>
          <option value="normal">normal</option>
          <option value="overweight">overweight</option>
          <option value="obese">obesity</option>
        </select>
        @error('bmi_category') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
      </div>

      <div>
        <label class="text-sm text-slate-300">Day</label>
        <select name="day" class="mt-2 w-full bg-slate-900/40 border border-slate-700 rounded-lg px-3 py-2 text-slate-100">
          @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d)
            <option value="{{ $d }}">{{ $d }}</option>
          @endforeach
        </select>
        @error('day') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
      </div>
    </div>

    <div>
      <label class="text-sm text-slate-300">Breakfast</label>
      <input name="breakfast" value="{{ old('breakfast') }}"
             class="mt-2 w-full bg-slate-900/40 border border-slate-700 rounded-lg px-3 py-2 text-slate-100">
      @error('breakfast') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="text-sm text-slate-300">Lunch</label>
      <input name="lunch" value="{{ old('lunch') }}"
             class="mt-2 w-full bg-slate-900/40 border border-slate-700 rounded-lg px-3 py-2 text-slate-100">
      @error('lunch') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
      <label class="text-sm text-slate-300">Dinner</label>
      <input name="dinner" value="{{ old('dinner') }}"
             class="mt-2 w-full bg-slate-900/40 border border-slate-700 rounded-lg px-3 py-2 text-slate-100">
      @error('dinner') <p class="text-xs text-red-400 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-2">
      <button class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white">Simpan</button>
      <a href="{{ route('admin.meal-plans.index') }}" class="px-5 py-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-white">Batal</a>
    </div>
  </form>
</div>
@endsection
