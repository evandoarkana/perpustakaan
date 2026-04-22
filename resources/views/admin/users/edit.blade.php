@extends('layouts.dashboard')

@section('title', 'Edit User')
@section('header', 'Edit User')

@section('content')

<form action="/admin/users/{{ $user->id }}" method="POST" class="max-w-lg">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" value="{{ $user->name }}" class="w-full border px-3 py-2 rounded" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" value="{{ $user->email }}" class="w-full border px-3 py-2 rounded" required>
    </div>

    <div class="mb-3">
        <label>Password (opsional)</label>
        <input type="password" name="password" class="w-full border px-3 py-2 rounded">
        <small class="text-gray-500">Kosongkan jika tidak ingin mengubah password</small>
    </div>

    <div class="mb-3">
        <label>Role</label>
        <select name="role" class="w-full border px-3 py-2 rounded" required>
            <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User</option>
            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
        </select>
    </div>

    <button class="bg-yellow-500 text-white px-4 py-2 rounded">
        Update
    </button>

</form>

@endsection