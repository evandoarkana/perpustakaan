<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $search     = $request->search;
        $penulis    = $request->penulis;
        $tahun      = $request->tahun;
        $penerbit   = $request->penerbit;

        $bukus = Buku::query()

            // SEARCH
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                        ->orWhere('penulis', 'like', "%{$search}%");
                });
            })

            // FILTER PENULIS
            ->when(
                $penulis,
                fn($q) =>
                $q->where('penulis', 'like', "%{$penulis}%")
            )

            // FILTER TAHUN
            ->when(
                $tahun,
                fn($q) =>
                $q->where('tahun', $tahun)
            )

            // FILTER PENERBIT
            ->when(
                $penerbit,
                fn($q) =>
                $q->where('penerbit', 'like', "%{$penerbit}%")
            )

            ->latest()
            ->paginate(10);

        return view('admin.buku.index', compact('bukus'));
    }

    public function create()
    {
        return view('admin.buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required|numeric',
            'stok' => 'required|numeric',
        ]);

        Buku::create($request->all());

        return redirect('/admin/buku')->with('success', 'Data berhasil ditambah');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('admin.buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'penerbit' => 'required',
            'tahun' => 'required|numeric',
            'stok' => 'required|numeric',
        ]);

        $buku->update($request->all());

        return redirect('/admin/buku')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Buku::destroy($id);
        return back()->with('success', 'Data berhasil dihapus');
    }
}
