@extends('layouts.dashboard')

@section('title', 'Daftar Pinjaman Buku Saya')
@section('header', 'Daftar Pinjaman Buku Saya')

@section('content')

    <div class="space-y-5">

            {{-- Top Bar --}}
            <div class="flex items-center justify-between">

                {{-- Judul --}}
                <h2 class="text-lg font-semibold text-gray-800">
                    Pinjaman Saya
                </h2>

                {{-- CTA --}}
                <a href="/user/buku" class="bg-gray-800 hover:bg-gray-700 text-white text-sm px-4 py-2 rounded-lg transition">
                    + Ajukan Peminjaman
                </a>

            </div>

            {{-- Tabs --}}
            <div class="border-b border-gray-200">

                <div class="flex text-sm font-medium">

                    <button onclick="showTab('aktif')" id="btnAktif"
                        class="flex-1 py-3 border-b-2 border-gray-800 text-gray-800 text-center transition">
                        Peminjaman Aktif
                    </button>

                    <button onclick="showTab('selesai')" id="btnSelesai"
                        class="flex-1 py-3 border-b-2 border-transparent text-gray-500 hover:text-gray-700 text-center transition">
                        Riwayat / Selesai
                    </button>

                </div>

            </div>

        </div>

        {{-- TABLE AKTIF --}}
        <div id="tableAktif" class="bg-white border-b border-gray-100 rounded-xl overflow-hidden">
            <table class="w-full text-sm text-gray-600">

                <thead>
                    <tr class="text-xs uppercase text-gray-500 border-b">
                        <th class="px-4 py-3 text-left">Judul</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse ($transaksis as $t)
                        @if (in_array($t->status, ['menunggu', 'dipinjam']))
                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-4 py-3 font-medium text-gray-800">
                                    {{ $t->buku->judul }}
                                </td>

                                <td class="px-4 py-3">
                                    <span
                                        class="text-xs px-2 py-1 rounded-full
                                    {{ $t->status == 'dipinjam' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                        {{ $t->status }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-center">
                                    @if ($t->status == 'dipinjam')
                                        <form action="/user/kembali/{{ $t->id }}" method="POST">
                                            @csrf
                                            <button
                                                class="px-3 py-1.5 rounded-lg text-xs font-medium
                                                   bg-gray-800 text-white hover:bg-gray-700 transition">
                                                Kembalikan
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-gray-400 text-xs">-</span>
                                    @endif
                                </td>

                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-8 text-gray-400">
                                Tidak ada data
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- TABLE SELESAI --}}
        <div id="tableSelesai" class="hidden bg-white border border-gray-100 rounded-xl overflow-hidden">
            <table class="w-full text-sm text-gray-600">

                <thead>
                    <tr class="text-xs uppercase text-gray-500 border-b">
                        <th class="px-4 py-3 text-left">Judul</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse ($transaksis as $t)
                        @if (in_array($t->status, ['dikembalikan', 'ditolak']))
                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-4 py-3 font-medium text-gray-800">
                                    {{ $t->buku->judul }}
                                </td>

                                <td class="px-4 py-3">
                                    <span
                                        class="text-xs px-2 py-1 rounded-full
                                    {{ $t->status == 'dikembalikan' ? 'bg-gray-100 text-gray-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $t->status }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-center">
                                    @if ($t->status == 'ditolak' && $t->alasan_penolakan)
                                        <button onclick="showAlasan(`{{ $t->alasan_penolakan }}`)"
                                            class="px-3 py-1.5 rounded-lg text-xs font-medium
                                               bg-red-50 text-red-600 hover:bg-red-100 transition">
                                            Lihat Alasan
                                        </button>
                                    @else
                                        <span class="text-gray-400 text-xs">-</span>
                                    @endif
                                </td>

                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-8 text-gray-400">
                                Tidak ada data
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

    </div>

    {{-- MODAL --}}
    <div id="modalAlasan" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50">

        <div class="bg-white w-full max-w-md p-6 rounded-2xl shadow-lg">

            <h2 class="text-lg font-semibold text-gray-800 mb-3">
                Alasan Penolakan
            </h2>

            <p id="textAlasan" class="text-sm text-gray-600 leading-relaxed"></p>

            <div class="mt-5 text-right">
                <button onclick="closeModal()"
                    class="bg-gray-800 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm">
                    Tutup
                </button>
            </div>

        </div>
    </div>

    {{-- SCRIPT --}}
    <script>
        function showAlasan(alasan) {
            document.getElementById('textAlasan').innerText = alasan;
            document.getElementById('modalAlasan').classList.remove('hidden');
            document.getElementById('modalAlasan').classList.add('flex');
        }

        function closeModal() {
            document.getElementById('modalAlasan').classList.add('hidden');
        }

        function showTab(tab) {
            const aktif = document.getElementById('tableAktif');
            const selesai = document.getElementById('tableSelesai');

            const btnAktif = document.getElementById('btnAktif');
            const btnSelesai = document.getElementById('btnSelesai');

            if (tab === 'aktif') {
                aktif.classList.remove('hidden');
                selesai.classList.add('hidden');

                btnAktif.classList.add('border-gray-800', 'text-gray-800');
                btnAktif.classList.remove('border-transparent', 'text-gray-500');

                btnSelesai.classList.remove('border-gray-800', 'text-gray-800');
                btnSelesai.classList.add('border-transparent', 'text-gray-500');

            } else {
                aktif.classList.add('hidden');
                selesai.classList.remove('hidden');

                btnSelesai.classList.add('border-gray-800', 'text-gray-800');
                btnSelesai.classList.remove('border-transparent', 'text-gray-500');

                btnAktif.classList.remove('border-gray-800', 'text-gray-800');
                btnAktif.classList.add('border-transparent', 'text-gray-500');
            }
        }
    </script>

@endsection
