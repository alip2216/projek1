@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">
    Admin Dashboard
</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-sm text-gray-500">Total Users</h2>
        <p class="text-2xl font-bold">---</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-sm text-gray-500">Total Orders</h2>
        <p class="text-2xl font-bold">---</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-sm text-gray-500">Total Products</h2>
        <p class="text-2xl font-bold">---</p>
    </div>
</div>
@endsection
