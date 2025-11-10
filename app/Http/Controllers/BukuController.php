<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::latest()->get();
        return view('admin.dashboard', compact('buku'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor' => 'required',
            'nama_buku' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'jumlah_buku' => 'required|integer|min:0',
            'deskripsi_buku' => 'nullable|string',
            'gambar_buku' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar_buku')) {
            $data['gambar_buku'] = $request->file('gambar_buku')->store('buku', 'public');
        }

        Buku::create($data);

        return redirect()->route('admin.dashboard')->with('success', '📘 Buku berhasil ditambahkan!');
    }

    public function edit(Buku $buku)
    {
        return view('admin.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'nomor' => 'required',
            'nama_buku' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'jumlah_buku' => 'required|integer|min:0',
            'deskripsi_buku' => 'nullable|string',
            'gambar_buku' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar_buku')) {
            if ($buku->gambar_buku) {
                Storage::delete('public/' . $buku->gambar_buku);
            }
            $data['gambar_buku'] = $request->file('gambar_buku')->store('buku', 'public');
        }

        $buku->update($data);

        return redirect()->route('admin.dashboard')->with('success', '✏️ Buku berhasil diperbarui!');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->gambar_buku) {
            Storage::delete('public/' . $buku->gambar_buku);
        }

        $buku->delete();
        return redirect()->route('admin.buku.index')->with('success', '🗑️ Buku berhasil dihapus!');
    }
}
