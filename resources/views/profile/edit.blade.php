@extends('layouts.dashboard')

@section('title', 'Profile')
@section('header', 'Profile')

@section('content')
    <div class="max-w-xl mx-auto">

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">

            <h2 class="text-lg font-semibold text-gray-800 mb-6">
                Profil Saya
            </h2>

            <form action="{{ route('profile.update') }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                {{-- Nama --}}
                <div class="space-y-1">
                    <label class="text-sm text-gray-600">Nama</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                        class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm">
                </div>

                {{-- Email --}}
                <div class="space-y-1">
                    <label class="text-sm text-gray-600">Email</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                        class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm">
                </div>

                {{-- Role (readonly) --}}
                <div class="space-y-1">
                    <label class="text-sm text-gray-600">Role</label>
                    <input type="text" value="{{ auth()->user()->role }}" disabled
                        class="w-full bg-gray-100 border border-gray-200 rounded-lg px-4 py-2 text-sm text-gray-500">
                </div>

                {{-- Action --}}
                <div class="flex justify-end pt-4">
                    <button class="bg-gray-800 hover:bg-gray-700 text-white px-5 py-2 rounded-lg text-sm">
                        Simpan
                    </button>
                </div>

            </form>

        </div>

    </div>
@endsection
