<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Savebook;
use App\Models\Buku;
use Illuminate\Support\Facades\Auth;

class SavebookController extends Controller
{
    // simpan buku
    public function store($id)
    {
        $user = Auth::user();

        // cek kalau udah pernah disimpan
        $exists = Savebook::where('user_id', $user->id)
                          ->where('buku_id', $id)
                          ->exists();

        if ($exists) {
            return redirect()->back()->with('info', 'Buku sudah kamu simpan sebelumnya!');
        }

        Savebook::create([
            'user_id' => $user->id,
            'buku_id' => $id,
        ]);

        return redirect()->back()->with('success', 'Buku berhasil disimpan!');
    }

    // tampilkan daftar savebook
    public function index()
    {
        $savebooks = Savebook::where('user_id', Auth::id())
            ->with('buku')
            ->get();

        return view('savebook.index', compact('savebooks'));
    }

    // hapus dari savebook
    public function destroy($id)
    {
        $savebook = Savebook::findOrFail($id);
        $savebook->delete();

        return redirect()->back()->with('success', 'Buku dihapus dari daftar simpan.');
    }
}
