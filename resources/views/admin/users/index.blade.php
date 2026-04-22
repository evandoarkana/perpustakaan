@extends('layouts.dashboard')

@section('title', 'Data User')
@section('header', 'Data User')

@section('content')

<!-- Header -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">

    <!-- Judul -->
    <h2 class="text-xl font-semibold text-gray-800">
        Data User
    </h2>

    <!-- Actions -->
    <div class="flex items-center gap-2 w-full sm:w-auto">

        <!-- Search -->
        <form method="GET" action="/admin/users" class="flex items-center gap-2 w-full sm:w-auto">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari..."
                class="px-4 py-2 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-gray-900 text-sm w-full sm:w-56">

            <button type="submit"
                class="bg-gray-900 hover:bg-gray-800 text-white px-4 py-2 rounded-xl text-sm transition">
                Cari
            </button>
        </form>

        <!-- Tambah -->
        <a href="/admin/users/create"
            class="bg-gray-900 hover:bg-gray-800 text-white px-4 py-2 rounded-xl text-sm transition whitespace-nowrap">
            + Tambah
        </a>

    </div>

</div>

<!-- Table -->
<div class="overflow-hidden rounded-2xl border border-gray-100 shadow-sm">
    <table class="w-full text-sm">

        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-6 py-3 text-left font-medium">Nama</th>
                <th class="px-6 py-3 text-left font-medium">Email</th>
                <th class="px-6 py-3 text-center font-medium">Role</th>
                <th class="px-6 py-3 text-center font-medium">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y">

            @forelse($users as $user)
                <tr class="hover:bg-gray-50 transition">

                    <td class="px-6 py-3 font-medium text-gray-800">
                        {{ $user->name }}
                    </td>

                    <td class="px-6 py-3 text-gray-600">
                        {{ $user->email }}
                    </td>

                    <td class="px-6 py-3 text-center">
                        <span
                            class="px-2 py-1 text-xs rounded-full 
                            {{ $user->role == 'admin' ? 'bg-gray-900 text-white' : 'bg-gray-200 text-gray-700' }}">
                            {{ $user->role }}
                        </span>
                    </td>

                    <td class="px-6 py-3 text-center space-x-2">

                        <a href="/admin/users/{{ $user->id }}/edit"
                            class="inline-block px-3 py-1 text-xs bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
                            Edit
                        </a>

                        <form action="/admin/users/{{ $user->id }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button
                                class="px-3 py-1 text-xs bg-gray-900 text-white rounded-lg hover:bg-gray-800 transition"
                                onclick="return confirm('Yakin hapus user ini?')">
                                Hapus
                            </button>
                        </form>

                    </td>

                </tr>

            @empty
                <tr>
                    <td colspan="4" class="px-6 py-6 text-center text-gray-500">
                        Data user tidak ditemukan.
                    </td>
                </tr>
            @endforelse

        </tbody>

    </table>
</div>

@endsection