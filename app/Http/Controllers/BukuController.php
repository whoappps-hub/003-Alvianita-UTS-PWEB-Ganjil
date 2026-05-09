<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $data = Buku::latest()->get();

        return view('buku.index', compact('data'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_buku' => 'required',
            'penulis' => 'required',
            'kategori' => 'required',
            'tahun_terbit' => 'required',
            'status' => 'required',
        ]);

        Buku::create($request->all());

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'judul_buku' => 'required',
            'penulis' => 'required',
            'kategori' => 'required',
            'tahun_terbit' => 'required',
            'status' => 'required',
        ]);

        $buku->update($request->all());

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Buku $buku)
    {
        $buku->delete();

        return redirect()
            ->route('buku.index')
            ->with('success', 'Data berhasil dihapus');
    }
}