<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $transaksi = Transaksi::with('buku')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        // STATISTIK
        $totalPinjam = $transaksi->count();

        $dipinjam = $transaksi->where('status', 'dipinjam')->count();

        $menunggu = $transaksi->where('status', 'menunggu')->count();

        $dikembalikan = $transaksi->where('status', 'dikembalikan')->count();

        $ditolak = $transaksi->where('status', 'ditolak')->count();

        // PINJAMAN AKTIF (yang masih berjalan)
        $pinjamanAktif = $transaksi->whereIn('status', ['dipinjam', 'menunggu']);

        // RIWAYAT (yang sudah selesai / ditolak)
        $riwayat = $transaksi->whereIn('status', ['dikembalikan', 'ditolak'])->take(5);

        return view('user.dashboard', compact(
            'totalPinjam',
            'dipinjam',
            'menunggu',
            'dikembalikan',
            'ditolak',
            'pinjamanAktif',
            'riwayat'
        ));
    }
}