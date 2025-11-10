<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
     use HasFactory;

    protected $fillable = [
          'nomor',
        'nama_buku',
        'kategori',
        'jumlah_buku',
        'deskripsi_buku',
        'gambar_buku',
    ];
}
