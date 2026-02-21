<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // LOGIKA UNTUK ADMIN
        if (Auth::user()->role == 'admin') {
            $stats = [
                'total_buku'    => Buku::count(),
                'total_stok'    => Buku::sum('stok'),
                'total_siswa'   => User::where('role', 'siswa')->count(),
                'pinjam_aktif'  => Peminjaman::where('status', 'dipinjam')->count(),
            ];

            return view('dashboard', compact('stats'));
        }

        // LOGIKA UNTUK SISWA (Search & Katalog)
        $search = $request->input('search');
        $query = Buku::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul_buku', 'LIKE', "%{$search}%")
                    ->orWhere('pengarang', 'LIKE', "%{$search}%");
            });
        }

        $buku = $query->get();
        return view('dashboard', compact('buku'));
    }

    // ─── STAT MODALS ──────────────────────────────────────────────

    public function statsAnggota()
    {
        $data = User::where('role', 'siswa')
            ->select('id_user', 'nama_lengkap', 'username', 'status', 'created_at')
            ->orderBy('nama_lengkap')
            ->get();

        return view('admin.anggota', compact('data'));
    }

    public function statsBuku()
    {
        $buku = Buku::orderBy('id_buku', 'desc')->get();

        return view('buku.index', compact('buku'));
    }

    public function statsPinjaman()
    {
        $data = Peminjaman::with([
            'siswa:id_user,nama_lengkap,username',
            'buku:id_buku,judul_buku',
        ])
            ->where('status', 'dipinjam')
            ->orderBy('tgl_pinjam', 'desc')
            ->get();

        $riwayat = Peminjaman::with([
            'siswa:id_user,nama_lengkap,username',
            'buku:id_buku,judul_buku',
        ])
            ->where('status', 'dikembalikan')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.pinjaman-aktif', compact('data', 'riwayat'));
    }

    public function statsStok()
    {
        // Mengambil buku yang memiliki stok (atau semua buku) 
        // diurutkan berdasarkan stok paling sedikit agar admin tahu mana yang harus restock
        $buku = Buku::select('id_buku', 'judul_buku', 'pengarang', 'stok')
            ->orderBy('stok', 'asc')
            ->get();

        return view('admin.stok-buku', compact('buku'));
    }
}
