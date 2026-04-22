@extends('layouts.dashboard')

@section('title', 'Tambah Buku')
@section('header', 'Tambah Buku')

@section('content')
    <div class="min-h-[70vh] flex items-start justify-center pt-10">

        <div class="w-full max-w-2xl bg-white p-6 rounded-2xl shadow-sm border border-gray-100">

            <form action="/admin/buku" method="POST" class="space-y-5">
                @csrf

                {{-- Judul --}}
                <div class="space-y-1">
                    <label class="text-sm text-gray-600">Judul Buku</label>
                    <input type="text" name="judul" value="{{ old('judul') }}"
                        class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm
                           focus:ring-2 focus:ring-gray-800 focus:outline-none">
                </div>

                {{-- Penulis --}}
                <div class="space-y-1">
                    <label class="text-sm text-gray-600">Penulis</label>
                    <input type="text" name="penulis" value="{{ old('penulis') }}"
                        class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm
                           focus:ring-2 focus:ring-gray-800 focus:outline-none">
                </div>

                {{-- Penerbit --}}
                <div class="space-y-1">
                    <label class="text-sm text-gray-600">Penerbit</label>
                    <input type="text" name="penerbit" value="{{ old('penerbit') }}"
                        class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm
                           focus:ring-2 focus:ring-gray-800 focus:outline-none">
                </div>

                {{-- Tahun & Stok --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-sm text-gray-600">Tahun Terbit</label>
                        <input type="number" name="tahun" value="{{ old('tahun') }}"
                            class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm
                               focus:ring-2 focus:ring-gray-800 focus:outline-none">
                    </div>

                    <div class="space-y-1">
                        <label class="text-sm text-gray-600">Stok</label>
                        <input type="number" name="stok" value="{{ old('stok') }}"
                            class="w-full border border-gray-200 rounded-lg px-4 py-2 text-sm
                               focus:ring-2 focus:ring-gray-800 focus:outline-none">
                    </div>
                </div>

                {{-- Action --}}
                <div class="flex justify-end gap-2 pt-4">
                    <a href="/admin/buku" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">
                        Batal
                    </a>

                    <button class="bg-gray-800 hover:bg-gray-700 text-white px-5 py-2 rounded-lg text-sm">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>
@endsection
