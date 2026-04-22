@extends('layouts.dashboard')

@section('title', 'Data Buku')
@section('header', 'Data Buku')

@section('content')

<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
     {{-- Header --}}
     <div class="mb-6 space-y-4">
     
         {{-- Top Bar --}}
         <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
     
             <h2 class="text-xl font-semibold text-gray-800">
                 Daftar Buku
             </h2>
     
             <div class="flex flex-wrap items-center gap-2">
     
                 {{-- Search --}}
                 <form method="GET" class="flex items-center">
     
                     <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buku..."
                         class="w-52 md:w-64 border border-gray-200 rounded-l-lg px-4 py-2 text-sm
                        focus:ring-2 focus:ring-gray-800 focus:outline-none">
     
                     <button class="bg-gray-800 hover:bg-gray-700 text-white px-4 py-2 rounded-r-lg text-sm">
                         Cari
                     </button>
     
                     {{-- Filter Toggle --}}
                     <button type="button" onclick="toggleFilter()"
                         class="ml-2 px-3 py-2 text-sm border border-gray-200 rounded-lg
                        text-gray-700 hover:bg-gray-100 transition">
                         Filter
                     </button>
     
                 </form>
     
                 {{-- Tambah --}}
                 <a href="/admin/buku/create"
                     class="bg-gray-800 hover:bg-gray-700 text-white text-sm px-4 py-2 rounded-lg transition">
                     + Tambah
                 </a>
     
             </div>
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

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-gray-600">

            {{-- Head --}}
            <thead>
                <tr class="text-xs uppercase tracking-wide text-gray-500 border-b">
                    <th class="py-3 px-4 text-left">Judul</th>
                    <th class="py-3 px-4 text-left">Penulis</th>
                    <th class="py-3 px-4 text-left">Stok</th>
                    <th class="py-3 px-4 text-center">Aksi</th>
                </tr>
            </thead>

            {{-- Body --}}
            <tbody class="divide-y">

                @foreach ($bukus as $buku)
                    <tr class="hover:bg-gray-50 transition">

                        {{-- Judul --}}
                        <td class="py-4 px-4 font-medium text-gray-800">
                            {{ $buku->judul }}
                        </td>

                        {{-- Penulis --}}
                        <td class="py-4 px-4">
                            {{ $buku->penulis }}
                        </td>

                        {{-- Stok --}}
                        <td class="py-4 px-4">
                            <span
                                class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium
                                {{ $buku->stok > 5
                                    ? 'bg-green-100 text-green-700'
                                    : ($buku->stok > 0
                                        ? 'bg-yellow-100 text-yellow-700'
                                        : 'bg-red-100 text-red-700') }}">
                                {{ $buku->stok }}
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td class="py-4 px-4">
                            <div class="flex justify-center items-center gap-2">

                                {{-- Edit --}}
                                <a href="/admin/buku/{{ $buku->id }}/edit"
                                    class="px-3 py-1.5 rounded-lg text-xs font-medium
                                           bg-gray-100 text-gray-700 hover:bg-gray-200 transition">
                                    Edit
                                </a>

                                {{-- Delete --}}
                                <form action="/admin/buku/{{ $buku->id }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        class="px-3 py-1.5 rounded-lg text-xs font-medium
                                               bg-red-50 text-red-600 hover:bg-red-100 transition">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                @endforeach

                {{-- Empty state --}}
                @if ($bukus->isEmpty())
                    <tr>
                        <td colspan="4" class="text-center py-10 text-gray-400">
                            Belum ada data buku
                        </td>
                    </tr>
                @endif

            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $bukus->withQueryString()->links() }}
    </div>

</div>

    <script>
        function toggleFilter() {
            const panel = document.getElementById('filterPanel');
            panel.classList.toggle('hidden');
        }
    </script>
@endsection
