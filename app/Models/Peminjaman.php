<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';
    protected $primaryKey = 'id_peminjaman';

    protected $fillable = [
        'user_id', 
        'id_buku', 
        'tgl_pinjam', 
        'tgl_kembali', 
        'status'
    ];

    // ✅ user_id is the FK in peminjaman table
    // ✅ id_user is the PK in users table
    public function siswa()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku', 'id_buku');
    }
}