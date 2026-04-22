@extends('layouts.dashboard')

@section('title', 'Peminjaman Buku')
@section('header', 'Peminjaman Buku')

@section('content')

    <div class="space-y-5">

        {{-- HEADER + SEARCH --}}
        <div class="space-y-4">

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div>
                    <h2 class="text-lg font-semibold text-gray-800">
                        Daftar Buku
                    </h2>
                    <p class="text-sm text-gray-500">
                        Pilih buku yang ingin kamu pinjam
                    </p>
                </div>

                <form method="GET" class="flex items-center gap-2 flex-wrap">

                    {{-- Search --}}
                    <div class="flex">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buku..."
                            class="w-52 md:w-64 border border-gray-200 rounded-l-lg px-4 py-2 text-sm
                               focus:ring-2 focus:ring-gray-800 focus:outline-none">

                        <button class="bg-gray-800 hover:bg-gray-700 text-white px-4 py-2 rounded-r-lg text-sm">
                            Cari
                        </button>
                    </div>

                    {{-- Toggle Filter --}}
                    <button type="button" onclick="toggleFilter()"
                        class="px-3 py-2 text-sm border border-gray-200 rounded-lg
                           text-gray-700 hover:bg-gray-100 transition">
                        Filter
                    </button>

                </form>

            </div>

            {{-- FILTER PANEL --}}
            <div id="filterPanel"
                class="{{ request()->hasAny(['penulis', 'tahun', 'penerbit']) ? '' : 'hidden' }}
                   border border-gray-200 rounded-xl p-4 bg-white shadow-sm">

                <form method="GET" class="grid md:grid-cols-4 gap-3 items-end">

                    {{-- keep search --}}
                    <input type="hidden" name="search" value="{{ request('search') }}">

                    {{-- Penulis --}}
                    <div class="flex flex-col gap-1">
                        <label class="text-xs text-gray-500">Penulis</label>
                        <input type="text" name="penulis" value="{{ request('penulis') }}"
                            class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gray-800">
                    </div>

                    {{-- Tahun --}}
                    <div class="flex flex-col gap-1">
                        <label class="text-xs text-gray-500">Tahun</label>
                        <input type="number" name="tahun" value="{{ request('tahun') }}"
                            class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gray-800">
                    </div>

                    {{-- Penerbit --}}
                    <div class="flex flex-col gap-1">
                        <label class="text-xs text-gray-500">Penerbit</label>
                        <input type="text" name="penerbit" value="{{ request('penerbit') }}"
                            class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-gray-800">
                    </div>

                    {{-- Actions --}}
                    <div class="flex gap-2">
                        <button class="bg-gray-800 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm">
                            Terapkan
                        </button>

                        <a href="{{ url()->current() }}" class="text-sm px-3 py-2 text-gray-500 hover:text-gray-700">
                            Reset
                        </a>
                    </div>

                </form>
            </div>

            {{-- Search Info --}}
            @if (request('search'))
                <div class="text-sm text-gray-600">
                    Hasil pencarian:
                    <span class="font-medium text-gray-800">"{{ request('search') }}"</span>
                </div>
            @endif

        </div>

        {{-- Card List --}}
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">

    @forelse ($bukus as $buku)
        <div class="bg-white border border-gray-100 rounded-2xl p-4 flex flex-col justify-between hover:shadow-md transition">

            {{-- Judul --}}
            <div>
                <h3 class="font-semibold text-gray-800 line-clamp-2">
                    {{ $buku->judul }}
                </h3>

                {{-- Stok --}}
                <div class="mt-2">
                    <span
                        class="text-xs px-2 py-1 rounded-full
                        {{ $buku->stok > 5
                            ? 'bg-green-100 text-green-700'
                            : ($buku->stok > 0
                                ? 'bg-yellow-100 text-yellow-700'
                                : 'bg-red-100 text-red-700') }}">
                        {{ $buku->stok }} tersedia
                    </span>
                </div>
            </div>

            {{-- Aksi --}}
            <div class="mt-4">
                @if ($buku->stok > 0)
                    <button onclick="openModal('{{ $buku->id }}','{{ addslashes($buku->judul) }}')"
                        class="w-full px-3 py-2 rounded-lg text-xs font-medium
                               bg-gray-800 text-white hover:bg-gray-700 transition">
                        Ajukan
                    </button>
                @else
                    <div class="text-center text-xs text-gray-400 py-2">
                        Tidak tersedia
                    </div>
                @endif
            </div>

        </div>
    @empty
        <div class="col-span-full text-center py-10 text-gray-400">
            Tidak ada buku tersedia
        </div>
    @endforelse

</div>

        </div>

    </div>

    {{-- MODAL KONFIRMASI --}}
    <div id="pinjamModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">

        <div class="bg-white w-full max-w-md p-6 rounded-2xl shadow-lg">

            <h2 class="text-lg font-semibold text-gray-800 mb-2">
                Konfirmasi Peminjaman
            </h2>

            <p class="text-sm text-gray-600 mb-4">
                Kamu akan meminjam buku:
            </p>

            <p id="judulBuku" class="font-medium text-gray-800 mb-5"></p>

            <div class="flex justify-end gap-2">

                <button onclick="closeModal()" class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800">
                    Batal
                </button>

                <form id="formPinjam" method="POST">
                    @csrf
                    <button class="bg-gray-800 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm">
                        Ya, Pinjam
                    </button>
                </form>

            </div>

        </div>
    </div>

    {{-- SCRIPT --}}
    <script>
        function openModal(id, judul) {
            document.getElementById('pinjamModal').classList.remove('hidden');
            document.getElementById('pinjamModal').classList.add('flex');

            document.getElementById('judulBuku').innerText = judul;
            document.getElementById('formPinjam').action = '/user/pinjam/' + id;
        }

        function closeModal() {
            document.getElementById('pinjamModal').classList.add('hidden');
        }
    </script>

    <script>
        function toggleFilter() {
            const panel = document.getElementById('filterPanel');
            panel.classList.toggle('hidden');
        }
    </script>

@endsection
