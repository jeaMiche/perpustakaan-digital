<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Penting untuk hapus file lama

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::all();
        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_buku' => 'required|max:150',
            'pengarang' => 'required|max:100',
            'penerbit' => 'required|max:100',
            'tahun_terbit' => 'required|digits:4|integer|min:1901|max:' . (date('Y') + 1), // Validasi range tahun agar tidak error
            'kategori' => 'required|max:50',
            'stok' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        // LOGIKA UPLOAD FOTO
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $nama_foto = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/buku', $nama_foto); // Simpan file ke storage
            $data['foto'] = $nama_foto; // Simpan nama file ke database
        }

        Buku::create($data);
        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);

        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku)
    {
        $request->validate([
            'judul_buku' => 'required|max:150',
            'pengarang' => 'required|max:100',
            'penerbit' => 'required|max:100',
            'tahun_terbit' => 'required|digits:4|integer|min:1901|max:' . (date('Y') + 1),
            'kategori' => 'required|max:50',
            'stok' => 'required|numeric',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        // LOGIKA UPDATE FOTO (Hapus foto lama jika ada upload baru)
        if ($request->hasFile('foto')) {
            // Hapus foto lama dari storage agar tidak memenuhi disk
            if ($buku->foto) {
                Storage::delete('public/buku/' . $buku->foto);
            }

            $file = $request->file('foto');
            $nama_foto = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/buku', $nama_foto);
            $data['foto'] = $nama_foto;
        }

        $buku->update($data);
        return redirect()->route('buku.index')->with('success', 'Buku berhasil diupdate');
    }

    public function destroy(Buku $buku)
    {
        // Hapus foto dari storage saat data buku dihapus
        if ($buku->foto) {
            Storage::delete('public/buku/' . $buku->foto);
        }

        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus');
    }
}
