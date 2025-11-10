<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class SiswaController extends Controller
{
    public function index()
    {
        $bukus = Buku::all();

        return view('dashboard', compact('bukus'));
    }

    public function show($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.show', compact('buku'));
    }
}
