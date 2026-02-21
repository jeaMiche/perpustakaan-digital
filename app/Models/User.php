<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Field yang boleh diisi secara massal (Mass Assignment).
     * Sesuai dengan form registrasi kamu.
     */
    protected $primaryKey = 'id_user';
    protected $fillable = [
        'nama_lengkap',
        'username',
        'nis',
        'kelas',
        'alamat',
        'password',
        'role',
        'status',
    ];

    /**
     * Field yang harus disembunyikan saat data ditampilkan (seperti API).
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting atribut (mengubah tipe data secara otomatis).
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'created_at' => 'datetime',
        ];
    }

    /**
     * Tambahan: Jika kamu menggunakan kolom 'id_user' sebagai Primary Key (bukan 'id'),
     * aktifkan baris di bawah ini:
     */
    // protected $primaryKey = 'id_user';
}