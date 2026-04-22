<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    // daftar buku
    public function buku(Request $request)
    {
        $search   = $request->search;
        $penulis  = $request->penulis;
        $tahun    = $request->tahun;
        $penerbit = $request->penerbit;

        $bukus = Buku::query()

            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                        ->orWhere('penulis', 'like', "%{$search}%");
                });
            })

            ->when($penulis, fn($q) => $q->where('penulis', 'like', "%{$penulis}%"))
            ->when($tahun, fn($q) => $q->where('tahun', $tahun))
            ->when($penerbit, fn($q) => $q->where('penerbit', 'like', "%{$penerbit}%"))

            ->latest()
            ->paginate(10)
            ->withQueryString(); // penting biar filter ga hilang pas pagination

        return view('user.buku.index', compact('bukus'));
    }

    // buku yang dipinjam
    public function transaksi()
    {
        $transaksis = Transaksi::where('user_id', auth()->id())->get();
        return view('user.transaksi.index', compact('transaksis'));
    }

    // pinjam buku
    public function pinjam(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->stok < 0) {
            return back()->with('error', 'Stok tidak mencukupi');
        }

        Transaksi::create([
            'user_id' => auth()->id(),
            'buku_id' => $id,
            'tanggal_pinjam' => now(),
            'status' => 'menunggu'
        ]);

        return redirect()->route('user.transaksi.index')
            ->with('success', 'Peminjaman berhasil, menunggu verifikasi');
    }

    // kembalikan buku
    public function kembali($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $transaksi->update([
            'status' => 'menunggu',
            'tanggal_kembali' => now()
        ]);

        return back()->with('success', 'Menunggu Verifikasi Pengembalian');
    }
}
