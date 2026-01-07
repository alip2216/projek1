@extends('layouts.app')

@section('content')
    <div class="max-w-xl mx-auto p-6 bg-white rounded shadow mt-10">
        <h2 class="text-2xl font-semibold mb-4">Add Activity</h2>
        @if ($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form method="POST" action="{{ route('activity.store') }}">
            @csrf

            <label class="block mb-2 font-medium">Activity Type</label>
            <select name="type" class="w-full border p-2 rounded mb-4" required>
                <option value="">-- Choose Activity --</option>
                <option value="running">Running</option>
                <option value="walking">Walking</option>
                <option value="cycling">Cycling</option>
                <option value="yoga">Yoga</option>
                <option value="swimming">Swimming</option>
                <option value="jumping_rope">Jumping Rope</option>
            </select>
            <label class="block mb-2 font-medium">Duration (minutes)</label>
            <input type="number" name="duration" class="w-full border p-2 rounded mb-4" required>
            <div>
                <label class="block mb-2 font-medium">Date</label>
                <input type="date" name="activity_date" class="w-full border p-2 rounded mb-4" required>
            </div>
            <button class="w-full bg-teal-600 hover:bg-teal-700 text-white p-2 rounded">
                Save Activity
            </button>
        </form>
    </div>
@endsection
