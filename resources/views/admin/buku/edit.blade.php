@extends('layouts.dashboard')

@section('title', 'Edit Buku')
@section('header', 'Edit Buku')

@section('content')

<form action="/admin/buku/{{ $buku->id }}" method="POST" class="space-y-3">
    @csrf
    @method('PUT')

    <input type="text" name="judul" value="{{ $buku->judul }}" class="w-full border p-2">
    <input type="text" name="penulis" value="{{ $buku->penulis }}" class="w-full border p-2">
    <input type="text" name="penerbit" value="{{ $buku->penerbit }}" class="w-full border p-2">
    <input type="number" name="tahun" value="{{ $buku->tahun }}" class="w-full border p-2">
    <input type="number" name="stok" value="{{ $buku->stok }}" class="w-full border p-2">

    <button class="bg-blue-500 text-white px-4 py-2">Update</button>
</form>

@endsection