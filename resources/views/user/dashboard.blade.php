@extends('layouts.dashboard')

@section('title', 'Dashboard User')
@section('header', 'Dashboard')

@section('content')

    <div class="space-y-6">

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

            <div class="bg-white p-4 rounded-2xl border">
                <p class="text-xs text-gray-500">Total Peminjaman</p>
                <h2 class="text-2xl font-bold">{{ $totalPinjam }}</h2>
            </div>
            
            <div class="bg-white p-4 rounded-2xl border">
                <p class="text-xs text-gray-500">Peminjaman Aktif</p>
                <h2 class="text-2xl font-bold text-green-600">{{ $dipinjam }}</h2>
            </div>

            <div class="bg-white p-4 rounded-2xl border">
                <p class="text-xs text-gray-500">Diproses</p>
                <h2 class="text-2xl font-bold text-yellow-600">{{ $menunggu }}</h2>
            </div>

            <div class="bg-white p-4 rounded-2xl border">
                <p class="text-xs text-gray-500">Dikembalikan</p>
                <h2 class="text-2xl font-bold text-red-600">{{ $dikembalikan }}</h2>
            </div>

        </div>

        {{-- QUICK ACTION --}}
        <div
            class="bg-white p-5 rounded-2xl border border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-3">

            <div>
                <h3 class="font-semibold text-gray-800">Aksi Cepat</h3>
                <p class="text-sm text-gray-500">Akses fitur utama dengan cepat</p>
            </div>

            <div class="flex gap-2">
                <a href="/user/buku"
                    class="px-4 py-2 rounded-lg bg-gray-900 text-white text-sm hover:bg-gray-800 transition">
                    Pinjam Buku
                </a>

                <a href="/user/transaksi" class="px-4 py-2 rounded-lg border text-sm hover:bg-gray-50 transition">
                    Riwayat
                </a>
            </div>

        </div>

        {{-- PINJAMAN AKTIF --}}
        <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden">

            <div class="p-4 border-b">
                <h3 class="font-semibold text-gray-800">Pinjaman Aktif</h3>
            </div>

            <div class="divide-y">

                @forelse ($pinjamanAktif as $p)
                    <div class="p-4 flex justify-between items-center">

                        <div>
                            <p class="font-medium text-gray-800">
                                {{ $p->buku->judul }}
                            </p>
                            <p class="text-xs text-gray-500">
                                Dipinjam Sejak {{ $p->tanggal_pinjam }}
                            </p>
                        </div>

                        @php
                            $statusColor =
                                $p->status == 'disetujui'
                                    ? 'text-green-600'
                                    : ($p->status == 'diproses'
                                        ? 'text-yellow-600'
                                        : 'text-red-600');
                        @endphp

                        <span class="text-xs font-medium {{ $statusColor }}">
                            {{ ucfirst($p->status) }}
                        </span>

                    </div>
                @empty
                    <div class="p-6 text-center text-gray-400 text-sm">
                        Tidak ada pinjaman aktif
                    </div>
                @endforelse

            </div>

        </div>

        {{-- RIWAYAT --}}
        <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden">

            <div class="p-4 border-b">
                <h3 class="font-semibold text-gray-800">Riwayat Terakhir</h3>
            </div>

            <div class="divide-y">

                @forelse ($riwayat as $r)
                    <div class="p-4 flex justify-between">

                        <div>
                            <p class="text-gray-800 font-medium">
                                {{ $r->buku->judul }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $r->created_at->format('d M Y') }}
                            </p>
                        </div>

                        <span class="text-xs text-gray-500">
                            {{ ucfirst($r->status) }}
                        </span>

                    </div>
                @empty
                    <div class="p-6 text-center text-gray-400 text-sm">
                        Belum ada riwayat
                    </div>
                @endforelse

            </div>

        </div>

    </div>

@endsection
