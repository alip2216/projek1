@extends('layouts.admin')

@section('title','Admin Afsan - Meal Plans')

@section('content')
<div class="space-y-6">

  <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
    <div>
      <h1 class="text-xl font-semibold text-slate-100">Meal Plans</h1>
      <p class="text-sm text-slate-400">CRUD meal plan berdasarkan BMI category dan hari.</p>
    </div>

    <div class="flex gap-2">
      <form method="GET" class="flex gap-2">
        <input name="q" value="{{ $q }}" placeholder="Cari category/day/menu..."
               class="w-64 bg-slate-900/40 border border-slate-700 rounded-lg px-3 py-2 text-slate-100 placeholder:text-slate-500">
        <button class="px-4 py-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-white">Cari</button>
      </form>

      <a href="{{ route('admin.meal-plans.create') }}"
        class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm">
        <i class="bi bi-plus-circle me-1"></i> Tambah Meal Plan
      </a>
    </div>
  </div>

  <div class="bg-slate-800 rounded-xl overflow-hidden border border-slate-700/60">
    <table class="w-full text-sm text-slate-200">
      <thead class="text-slate-300 border-b border-slate-700">
        <tr>
          <th class="p-4 text-left">Category</th>
          <th class="p-4 text-left">Day</th>
          <th class="p-4 text-left">Breakfast</th>
          <th class="p-4 text-left">Lunch</th>
          <th class="p-4 text-left">Dinner</th>
          <th class="p-4 text-center w-40">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-700">
        @forelse($mealPlans as $m)
          <tr>
            <td class="p-4 font-semibold text-slate-100">{{ $m->bmi_category }}</td>
            <td class="p-4">{{ $m->day }}</td>
            <td class="p-4">{{ $m->breakfast }}</td>
            <td class="p-4">{{ $m->lunch }}</td>
            <td class="p-4">{{ $m->dinner }}</td>
            <td class="p-4">
              <div class="flex justify-center gap-2">
                <a href="{{ route('admin.meal-plans.edit', $m) }}"
                   class="px-3 py-1 rounded bg-blue-600 hover:bg-blue-700 text-white">Edit</a>

                <form action="{{ route('admin.meal-plans.destroy', $m) }}"
                      method="POST"
                      class="js-confirm-form"
                      data-title="Hapus meal plan?"
                      data-text="Data meal plan ini akan dihapus permanen."
                      data-confirm-text="Ya, hapus"
                      data-icon="warning">
                  @csrf
                  @method('DELETE')
                  <button class="px-3 py-1 rounded bg-red-600 hover:bg-red-700 text-white">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="p-8 text-center text-slate-400">Belum ada meal plan.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div>{{ $mealPlans->links() }}</div>
</div>
@endsection
