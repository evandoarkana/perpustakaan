@extends('layouts.dashboard')

@section('title', 'Admin Dashboard')
@section('header', 'Dashboard Admin')

@section('content')

    <div class="space-y-6">

        {{-- STATS --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

            <div class="bg-white p-4 rounded-2xl border">
                <p class="text-xs text-gray-500">User</p>
                <h2 class="text-2xl font-bold">{{ $totalUser }}</h2>
            </div>

            <div class="bg-white p-4 rounded-2xl border">
                <p class="text-xs text-gray-500">Buku</p>
                <h2 class="text-2xl font-bold">{{ $totalBuku }}</h2>
            </div>

            <div class="bg-white p-4 rounded-2xl border">
                <p class="text-xs text-gray-500">Total Transaksi</p>
                <h2 class="text-2xl font-bold">{{ $totalTransaksi }}</h2>
            </div>

            <div class="bg-white p-4 rounded-2xl border">
                <p class="text-xs text-gray-500">Transaksi Hari Ini</p>
                <h2 class="text-2xl font-bold text-green-600">{{ $transaksiHariIni }}</h2>
            </div>

        </div>

        {{-- MENUNGGU APPROVAL --}}
        <div class="bg-white border rounded-2xl overflow-hidden">

            <div class="p-4 border-b">
                <h3 class="font-semibold text-gray-800">Permintaan Menunggu Approval</h3>
            </div>

            <div class="divide-y">

                @forelse ($menunggu as $t)
                    <div class="p-4 flex justify-between items-center">

                        <div>
                            <p class="font-medium text-gray-800">
                                {{ $t->buku->judul }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $t->user->name }}
                            </p>
                        </div>

                        <div class="flex gap-2">

                            <form method="POST" action="/admin/transaksi/{{ $t->id }}/approve">
                                @csrf
                                <button class="px-3 py-1 text-xs bg-green-600 text-white rounded-lg">
                                    Approve
                                </button>
                            </form>

                            <form method="POST" action="/admin/transaksi/{{ $t->id }}/reject">
                                @csrf
                                <button class="px-3 py-1 text-xs bg-red-600 text-white rounded-lg">
                                    Tolak
                                </button>
                            </form>

                        </div>

                    </div>
                @empty
                    <div class="p-6 text-center text-gray-400 text-sm">
                        Tidak ada permintaan
                    </div>
                @endforelse

            </div>

        </div>

        {{-- DIPINJAM --}}
        <div class="bg-white border rounded-2xl overflow-hidden">

            <div class="p-4 border-b">
                <h3 class="font-semibold text-gray-800">Sedang Dipinjam</h3>
            </div>

            <div class="divide-y">

                @forelse ($dipinjam as $t)
                    <div class="p-4 flex justify-between">

                        <div>
                            <p class="font-medium">{{ $t->buku->judul }}</p>
                            <p class="text-xs text-gray-500">{{ $t->user->name }}</p>
                        </div>

                        <span class="text-xs text-blue-600 font-medium">
                            dipinjam
                        </span>

                    </div>
                @empty
                    <div class="p-6 text-center text-gray-400 text-sm">
                        Tidak ada buku dipinjam
                    </div>
                @endforelse

            </div>

        </div>

        {{-- PROBLEM --}}
        <div class="bg-white border rounded-2xl overflow-hidden">

            <div class="p-4 border-b">
                <h3 class="font-semibold text-gray-800">Ditolak Terbaru</h3>
            </div>

            <div class="divide-y">

                @forelse ($ditolak as $t)
                    <div class="p-4 flex justify-between items-center">

                        <div>
                            <p class="font-medium">{{ $t->buku->judul }}</p>
                            <p class="text-xs text-gray-500">{{ $t->user->name }}</p>
                        </div>

                        <button onclick="openAlasanModal(`{{ addslashes($t->alasan_penolakan ?? 'Tidak ada alasan') }}`)"
                            class="text-xs px-3 py-1 rounded-lg bg-red-100 text-red-600 hover:bg-red-200 transition">
                            Lihat Alasan
                        </button>

                    </div>
                @empty
                    <div class="p-6 text-center text-gray-400 text-sm">
                        Tidak ada data
                    </div>
                @endforelse

            </div>

        </div>

    </div>
    <div id="alasanModal" class="fixed inset-0 z-50 bg-black/40 hidden items-center justify-center">

        <div class="bg-white w-full max-w-md rounded-2xl p-5 shadow-lg">

            <div class="flex justify-between items-center mb-3">
                <h3 class="font-semibold text-gray-800">Alasan Penolakan</h3>
                <button onclick="closeAlasanModal()" class="text-gray-400 hover:text-gray-600">
                    ✕
                </button>
            </div>

            <p id="alasanText" class="text-sm text-gray-600 whitespace-pre-line"></p>

        </div>

    </div>

    <script>
    function openAlasanModal(text) {
        document.getElementById('alasanText').innerText = text;
        document.getElementById('alasanModal').classList.remove('hidden');
        document.getElementById('alasanModal').classList.add('flex');
    }

    function closeAlasanModal() {
        document.getElementById('alasanModal').classList.add('hidden');
        document.getElementById('alasanModal').classList.remove('flex');
    }

    // klik luar modal untuk close
    document.getElementById('alasanModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeAlasanModal();
        }
    });
</script>
@endsection
