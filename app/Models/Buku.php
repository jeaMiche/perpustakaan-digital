<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku'; // Paksa nama tabel agar tidak jadi 'bukus'
    protected $primaryKey = 'id_buku'; // Sesuaikan dengan database kamu

    protected $fillable = [
        'judul_buku',
        'pengarang',
        'penerbit',
        'tahun_terbit',
        'kategori',
        'stok'
    ];
}