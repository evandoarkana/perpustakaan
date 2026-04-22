@extends('layouts.dashboard')


@section('title', 'Data Buku')
@section('header', 'Data Buku')

@section('content')
    <div class="p-6 space-y-6">

        {{-- HEADER --}}
        <div x-data="{ openFilter: false }" class="flex flex-col gap-6 ">

            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between"> 
                {{-- LEFT: TITLE --}}
            <div>
                <h1 class="text-2xl font-semibold text-gray-800">
                    Data Transaksi
                </h1>
                <p class="text-sm text-gray-500">
                    Kelola semua transaksi peminjaman buku
                </p>
            </div>

            {{-- RIGHT: ACTION --}}
            <div class="flex flex-col md:flex-row gap-2 md:items-center">

                {{-- SEARCH --}}
                <form method="GET" class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..."
                        class="border rounded-lg px-3 py-2 text-sm">

                    <button class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm">
                        Search
                    </button>
                </form>

                {{-- FILTER BUTTON --}}
                <button @click="openFilter = !openFilter" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm">
                    Filter
                </button>

                {{-- TAMBAH --}}
                <a href="" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
                    + Transaksi
                </a>
            </div>
            </div>

            {{-- FILTER PANEL --}}
            <div x-show="openFilter" x-transition class="w-full bg-white border rounded-xl p-4 shadow-sm">

                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3">

                    {{-- STATUS --}}
                    <select name="status" class="border rounded-lg px-3 py-2 text-sm">
                        <option value="">Semua Status</option>
                        <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>
                            Dikembalikan</option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>

                    {{-- USER --}}
                    <select name="user_id" class="border rounded-lg px-3 py-2 text-sm">
                        <option value="">Semua User</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                                {{ $u->name }}
                            </option>
                        @endforeach
                    </select>

                    {{-- BUKU --}}
                    <select name="buku_id" class="border rounded-lg px-3 py-2 text-sm">
                        <option value="">Semua Buku</option>
                        @foreach ($bukus as $b)
                            <option value="{{ $b->id }}" {{ request('buku_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->judul }}
                            </option>
                        @endforeach
                    </select>

                    {{-- BUTTON --}}
                    <div class="flex gap-2">
                        <button class="bg-gray-900 text-white px-4 py-2 rounded-lg text-sm w-full">
                            Apply
                        </button>

                        <a href="{{ url()->current() }}"
                            class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm w-full text-center">
                            Reset
                        </a>
                    </div>

                </form>
            </div>

        </div>
        {{-- TABLE CARD --}}
        <div class="bg-white border rounded-2xl overflow-hidden">

            <div class="overflow-x-auto">
                <table class="w-full text-sm">

                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 text-left">User</th>
                            <th class="px-4 py-3 text-left">Buku</th>
                            <th class="px-4 py-3">Pinjam</th>
                            <th class="px-4 py-3">Kembali</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">

                        @forelse($transaksis as $t)
                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-4 py-3">
                                    <span title="{{ $t->user->name }}">
                                        {{ \Illuminate\Support\Str::limit($t->user->name, 20) }}
                                    </span>
                                </td>

                                <td class="px-4 py-3">
                                    <span title="{{ $t->buku->judul }}">
                                        {{ \Illuminate\Support\Str::limit($t->buku->judul, 30) }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-center text-gray-500">
                                    {{ $t->tanggal_pinjam ?? '-' }}
                                </td>

                                <td class="px-4 py-3 text-center text-gray-500">
                                    {{ $t->tanggal_kembali ?? '-' }}
                                </td>

                                {{-- STATUS --}}
                                <td class="px-4 py-3 text-center">

                                    @php
                                        $badge = match ($t->status) {
                                            'menunggu' => 'bg-yellow-100 text-yellow-700',
                                            'dipinjam' => 'bg-green-100 text-green-700',
                                            'dikembalikan' => 'bg-gray-200 text-gray-700',
                                            default => 'bg-red-100 text-red-700',
                                        };

                                        $label = ucfirst($t->status);
                                    @endphp

                                    <span class="px-2 py-1 rounded-full text-xs {{ $badge }}">
                                        {{ $label }}
                                    </span>

                                </td>

                                {{-- AKSI --}}
                                <td class="px-4 py-3">

                                    <div class="flex justify-center gap-2 flex-wrap">

                                        @if ($t->status == 'menunggu')
                                            <form action="{{ route('admin.transaksis.approve', $t->id) }}" method="POST">
                                                @csrf
                                                <button
                                                    class="px-2 py-1 text-xs bg-green-600 text-white rounded-lg hover:bg-green-500">
                                                    Approve
                                                </button>
                                            </form>

                                            <button onclick="openRejectModal({{ $t->id }})"
                                                class="px-2 py-1 text-xs bg-red-600 text-white rounded-lg hover:bg-red-500">
                                                Reject
                                            </button>
                                        @endif

                                        @if ($t->status == 'dipinjam')
                                            <form action="{{ route('admin.transaksis.kembalikan', $t->id) }}"
                                                method="POST">
                                                @csrf
                                                <button
                                                    class="px-2 py-1 text-xs bg-blue-600 text-white rounded-lg hover:bg-blue-500">
                                                    Kembalikan
                                                </button>
                                            </form>
                                        @endif

                                        @if ($t->status == 'ditolak')
                                            <button onclick='openAlasanModal(@json($t->alasan_penolakan))'
                                                class="px-2 py-1 text-xs bg-yellow-500 text-white rounded-lg hover:bg-yellow-400">
                                                Lihat Alasan
                                            </button>
                                        @endif

                                        <form action="{{ route('admin.transaksis.destroy', $t->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin hapus transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                class="px-2 py-1 text-xs bg-gray-500 text-white rounded-lg hover:bg-gray-400">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>

                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-10 text-gray-400">
                                    Tidak ada data transaksi
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>
    </div>

    {{-- MODAL REJECT --}}
    <div id="rejectModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">

        <div class="bg-white w-full max-w-md rounded-2xl p-5">

            <h2 class="text-lg font-semibold mb-3">Alasan Penolakan</h2>

            <form id="formReject" method="POST">
                @csrf

                <textarea name="alasan" class="w-full border rounded-lg p-2 text-sm mb-3" placeholder="Masukkan alasan..." required></textarea>

                <div class="flex justify-end gap-2">

                    <button type="button" onclick="closeRejectModal()"
                        class="px-3 py-1 text-sm bg-gray-400 text-white rounded-lg">
                        Batal
                    </button>

                    <button class="px-3 py-1 text-sm bg-red-600 text-white rounded-lg">
                        Tolak
                    </button>

                </div>
            </form>

        </div>

    </div>

    {{-- MODAL ALASAN --}}
    <div id="alasanModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">

        <div class="bg-white w-full max-w-md rounded-2xl p-5">

            <h2 class="text-lg font-semibold mb-3">
                Alasan Penolakan
            </h2>

            <p id="alasanText" class="text-sm text-gray-600 whitespace-pre-line"></p>

            <button onclick="closeAlasanModal()" class="mt-5 px-4 py-2 bg-gray-800 text-white rounded-lg">
                Tutup
            </button>

        </div>

    </div>

    {{-- SCRIPT --}}
    <script src="//unpkg.com/alpinejs" defer></script>
    <script>
        function openRejectModal(id) {
            document.getElementById('rejectModal').classList.remove('hidden');
            document.getElementById('formReject').action = `/admin/transaksis/${id}/reject`;
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.add('hidden');
        }

        function openAlasanModal(alasan) {
            document.getElementById('alasanText').innerText = alasan ?? '-';
            document.getElementById('alasanModal').classList.remove('hidden');
            document.getElementById('alasanModal').classList.add('flex');
        }

        function closeAlasanModal() {
            document.getElementById('alasanModal').classList.add('hidden');
            document.getElementById('alasanModal').classList.remove('flex');
        }
    </script>

@endsection
