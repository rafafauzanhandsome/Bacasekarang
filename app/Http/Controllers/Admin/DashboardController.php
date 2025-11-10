<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;

class DashboardController extends Controller
{
    public function index()
    {
         $buku = Buku::latest()->get();

        // Jika view kamu berada di resources/views/admin/index.blade.php
        // gunakan 'admin.index'. Kalau viewmu bernama 'admin.dashboard', ganti sesuai.
        return view('admin.dashboard', compact('buku'));
    }
}
