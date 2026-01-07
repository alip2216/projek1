<div class="bg-white shadow px-6 py-4 flex justify-between items-center">
    <h2 class="text-xl font-semibold">@yield('title')</h2>

    <div class="flex items-center space-x-3">
        <input type="text" placeholder="Search..." class="border rounded px-3 py-1">
        <span>{{ Auth::user()->name }}</span>
    </div>
</div>
