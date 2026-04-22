<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\Buku;
use Illuminate\Http\Request;

class TransaksisController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['user', 'buku']);

        // SEARCH (user + buku)
        if ($request->search) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($u) use ($search) {
                    $u->where('name', 'like', "%$search%");
                })
                    ->orWhereHas('buku', function ($b) use ($search) {
                        $b->where('judul', 'like', "%$search%");
                    });
            });
        }

        // FILTER STATUS
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // FILTER USER
        if ($request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        // FILTER BUKU
        if ($request->buku_id) {
            $query->where('buku_id', $request->buku_id);
        }

        $transaksis = $query->latest()->paginate(10);

        // data untuk dropdown filter
        $users = User::orderBy('name')->get();
        $bukus = Buku::orderBy('judul')->get();

        return view('admin.transaksis.index', compact(
            'transaksis',
            'users',
            'bukus'
        ));
    }

    public function show($id)
    {
        $transaksi = Transaksi::with(['user', 'buku'])->findOrFail($id);
        return view('admin.transaksis.show', compact('transaksi'));
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return back()->with('success', 'Transaksi dihapus');
    }

    // Function Verifikasi / Menerima
    public function approve($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $buku = Buku::findOrFail($transaksi->buku_id);

        if ($transaksi->status !== 'menunggu') {
            return back()->with('error', 'Status tidak valid');
        }

        if ($buku->stok < $transaksi->jumlah) {
            return back()->with('error', 'Stok tidak mencukupi');
        }

        $buku->decrement('stok', $transaksi->jumlah);

        $transaksi->update([
            'status' => 'dipinjam',
            'tanggal_pinjam' => now()
        ]);

        return back()->with('success', 'Peminjaman disetujui');
    }

    // Function Penolakan 
    public function reject(Request $request, $id)
    {
        $request->validate([
            'alasan' => 'required|string|max:255'
        ]);

        $transaksi = Transaksi::findOrFail($id);

        if ($transaksi->status !== 'menunggu') {
            return back()->with('error', 'Transaksi tidak bisa ditolak');
        }

        $transaksi->update([
            'status' => 'ditolak',
            'alasan_penolakan' => $request->alasan
        ]);

        return back()->with('success', 'Transaksi ditolak');
    }

    // Function Pengembalian Admin
    public function kembalikan($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        if ($transaksi->status !== 'dipinjam') {
            return back()->with('error', 'Tidak bisa dikembalikan');
        }

        $transaksi->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now()
        ]);

        Buku::where('id', $transaksi->buku_id)
            ->increment('stok', $transaksi->jumlah);

        return back()->with('success', 'Buku dikembalikan');
    }
}
