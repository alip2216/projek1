@extends('layouts.admin')

@section('title','Admin Afsan -Edit User')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Edit User</h3>
    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="table-card">
    <form method="POST" action="{{ route('admin.users.update',$user->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name',$user->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email',$user->email) }}" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Role</label>
            <select name="role" class="form-select">
                <option value="user" {{ $user->role=='user'?'selected':'' }}>User</option>
                <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
            </select>
        </div>

        <button class="btn btn-primary">
            <i class="bi bi-save"></i> Simpan
        </button>
    </form>
</div>

@endsection
