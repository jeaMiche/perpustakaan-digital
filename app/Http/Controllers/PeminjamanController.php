<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

use function Symfony\Component\Clock\now;

class PeminjamanController extends Controller
{
    public function index()
    {
        $buku = Buku::where('stok', '>', 0)->get();
        return view('peminjaman.index', compact('buku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_buku' => 'required|exists:buku,id_buku',
            'durasi'  => 'required|integer|min:1|max:3',
        ]);

        $buku = Buku::findOrFail($request->id_buku);

        Peminjaman::create([
            'user_id'     => Auth::id(),
            'id_buku'     => $request->id_buku,
            'tgl_pinjam'  => \Carbon\Carbon::now(),
            'tgl_kembali' => \Carbon\Carbon::now()->addDays((int) $request->durasi), // ✅ cast to int
            'status'      => 'dipinjam',
        ]);

        $buku->decrement('stok');

        return redirect()->route('peminjaman.history')->with('success', 'Buku berhasil dipinjam selama ' . $request->durasi . ' hari!');
    }

    public function history()
    {
        // Gunakan where('id_user', Auth::id()) agar yang tampil 
        // HANYA data milik user yang sedang login saat ini.
        $peminjaman = Peminjaman::with('buku')
            ->where('user_id', auth::id()) // Baris kunci perbaikan
            ->orderBy('tgl_pinjam', 'desc')
            ->get();

        return view('peminjaman.history', compact('peminjaman'));
    }

    public function kembali($id)
    {
        // Cari berdasarkan id_peminjaman
        $peminjaman = Peminjaman::where('id_peminjaman', $id)->firstOrFail();

        if ($peminjaman->status === 'dipinjam') {
            // Update status
            $peminjaman->update([
                'status' => 'dikembalikan',
                'tgl_kembali' => now()
            ]);

            // Kembalikan stok buku
            $buku = Buku::where('id_buku', $peminjaman->id_buku)->first();
            if ($buku) {
                $buku->increment('stok');
            }

            return redirect()->route('peminjaman.history')->with('success', 'Buku berhasil dikembalikan!');
        }

        return back()->with('error', 'Gagal mengembalikan buku.');
    }
}
