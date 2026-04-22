@extends('layouts.dashboard')

@section('title', 'Tambah User')
@section('header', 'Tambah User')

@section('content')

<form action="/admin/users" method="POST" class="max-w-lg">
    @csrf

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="name" class="w-full border px-3 py-2 rounded" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="w-full border px-3 py-2 rounded" required>
    </div>

    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="w-full border px-3 py-2 rounded" required>
    </div>

    <div class="mb-3">
        <label>Role</label>
        <select name="role" class="w-full border px-3 py-2 rounded" required>
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
    </div>

    <button class="bg-blue-500 text-white px-4 py-2 rounded">
        Simpan
    </button>

</form>

@endsection