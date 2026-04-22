<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Buku;
use App\Models\Transaksi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // OVERVIEW
        $totalUser = User::count();
        $totalBuku = Buku::count();
        $totalTransaksi = Transaksi::count();

        $transaksiHariIni = Transaksi::whereDate('created_at', Carbon::today())->count();

        // PRIORITY QUEUE (yang harus di-approve)
        $menunggu = Transaksi::with(['user', 'buku'])
            ->where('status', 'menunggu')
            ->latest()
            ->get();

        // PINJAMAN AKTIF
        $dipinjam = Transaksi::with(['user', 'buku'])
            ->where('status', 'dipinjam')
            ->latest()
            ->get();

        // PROBLEM (ditolak)
        $ditolak = Transaksi::with(['user', 'buku'])
            ->where('status', 'ditolak')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUser',
            'totalBuku',
            'totalTransaksi',
            'transaksiHariIni',
            'menunggu',
            'dipinjam',
            'ditolak'
        ));
    }
}