<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="header-title">Edit Data Buku</h2>
                <p class="header-sub">Perbarui informasi koleksi perpustakaan</p>
            </div>
            <a href="{{ route('buku.index') }}" class="back-btn">
                <ion-icon name="arrow-back"></ion-icon>
                Kembali
            </a>
        </div>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap');

        :root {
            --ink:    #0f0e0d;
            --paper:  #faf8f5;
            --cream:  #f2ede5;
            --sand:   #e8e0d4;
            --muted:  #9b8f82;
            --accent: #c0392b;
            --teal:   #0d6e6e;
            --gold:   #c9a84c;
            --card-r: 1.5rem;
            --trans:  all .3s cubic-bezier(.4,0,.2,1);
        }

        .lib-page, .lib-page * { font-family: 'DM Sans', sans-serif; box-sizing: border-box; }
        .lib-page { background: var(--paper); min-height: 100vh; padding: 3rem 0 5rem; }

        /* ─── Header ─── */
        .header-title { font-family: 'DM Serif Display', serif; font-size: 2rem; color: var(--ink); letter-spacing: -.02em; margin: 0; }
        .header-sub   { font-size: .8rem; color: var(--muted); margin-top: .2rem; font-weight: 500; }

        .back-btn {
            display: inline-flex; align-items: center; gap: .5rem;
            background: var(--cream); color: var(--ink);
            border: 1px solid var(--sand);
            padding: .7rem 1.4rem;
            border-radius: .9rem;
            font-size: .75rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase;
            text-decoration: none;
            transition: var(--trans);
        }
        .back-btn:hover { background: var(--ink); color: #fff; border-color: var(--ink); }

        /* ─── Section Divider ─── */
        .section-rule { display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; }
        .section-rule span { font-family: 'DM Serif Display', serif; font-size: .8rem; color: var(--muted); white-space: nowrap; font-style: italic; }
        .section-rule::before, .section-rule::after { content: ''; flex: 1; height: 1px; background: var(--sand); }

        /* ─── Form Card ─── */
        .form-card {
            background: #fff;
            border: 1px solid var(--sand);
            border-radius: var(--card-r);
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(15,14,13,.04);
            max-width: 48rem;
            margin: 0 auto;
        }

        .form-card-header {
            padding: 1.75rem 2.25rem;
            border-bottom: 1px solid var(--cream);
            background: var(--paper);
            display: flex; align-items: center; gap: 1rem;
        }
        .form-card-icon {
            width: 2.75rem; height: 2.75rem;
            background: #fdecea; color: var(--accent);
            border-radius: .85rem;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; flex-shrink: 0;
        }
        .form-card-label { font-family: 'DM Serif Display', serif; font-size: 1.1rem; color: var(--ink); margin: 0; }
        .form-card-sub { font-size: .75rem; color: var(--muted); margin-top: .1rem; }

        .form-body { padding: 2.25rem; }

        /* ─── Field Group ─── */
        .field-group { margin-bottom: 1.5rem; }
        .field-label {
            display: block;
            font-size: .7rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .1em;
            color: var(--muted);
            margin-bottom: .5rem;
        }

        .field-input {
            width: 100%;
            padding: .85rem 1.1rem;
            background: var(--paper);
            border: 1.5px solid var(--sand);
            border-radius: .85rem;
            font-size: .9rem; color: var(--ink);
            font-family: 'DM Sans', sans-serif;
            transition: var(--trans);
            outline: none;
        }
        .field-input:focus {
            border-color: var(--accent);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(192,57,43,.08);
        }
        .field-input.is-error { border-color: var(--accent); background: #fff9f9; }

        .field-error {
            font-size: .73rem; color: var(--accent);
            margin-top: .4rem; display: flex; align-items: center; gap: .3rem;
        }

        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
        @media(max-width: 520px) { .grid-2 { grid-template-columns: 1fr; } }

        /* ─── Form Footer ─── */
        .form-footer {
            padding: 1.5rem 2.25rem;
            border-top: 1px solid var(--cream);
            background: var(--paper);
            display: flex; align-items: center; justify-content: flex-end; gap: 1rem;
        }

        .btn-cancel {
            display: inline-flex; align-items: center; gap: .4rem;
            background: transparent; color: var(--muted);
            border: 1.5px solid var(--sand);
            padding: .75rem 1.5rem;
            border-radius: .85rem;
            font-size: .75rem; font-weight: 700; text-transform: uppercase;
            text-decoration: none; transition: var(--trans); cursor: pointer;
        }

        .btn-save {
            display: inline-flex; align-items: center; gap: .5rem;
            background: var(--accent); color: #fff;
            border: none;
            padding: .8rem 2rem;
            border-radius: .85rem;
            font-size: .75rem; font-weight: 700; text-transform: uppercase;
            cursor: pointer; transition: var(--trans);
        }
        .btn-save:hover { background: #a93226; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(192,57,43,.25); }

        .alert-banner {
            border-radius: .9rem; padding: 1rem 1.5rem;
            font-size: .83rem; font-weight: 500;
            display: flex; align-items: center; gap: .75rem;
            margin-bottom: 1.75rem; max-width: 48rem; margin-left: auto; margin-right: auto;
        }
        .alert-error { background: #fdecea; color: var(--accent); border: 1px solid #f5c0bb; }
    </style>

    <div class="lib-page">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            @if($errors->any())
            <div class="alert-banner alert-error">
                <ion-icon name="alert-circle"></ion-icon>
                <span>Terdapat {{ $errors->count() }} kesalahan. Silakan periksa kembali form di bawah.</span>
            </div>
            @endif

            <div class="section-rule"><span>edit koleksi</span></div>

            <div class="form-card">
                <div class="form-card-header">
                    <div class="form-card-icon">
                        <ion-icon name="create"></ion-icon>
                    </div>
                    <div>
                        <p class="form-card-label">{{ $buku->judul_buku }}</p>
                        <p class="form-card-sub">ID Buku: #{{ str_pad($buku->id_buku, 4, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('buku.update', $buku->id_buku) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-body">
                        {{-- Judul --}}
                        <div class="field-group">
                            <label for="judul_buku" class="field-label">Judul Buku</label>
                            <input id="judul_buku" type="text" name="judul_buku"
                                   value="{{ old('judul_buku', $buku->judul_buku) }}"
                                   placeholder="Masukkan judul buku..."
                                   class="field-input {{ $errors->has('judul_buku') ? 'is-error' : '' }}"
                                   required>
                            @error('judul_buku')
                            <p class="field-error"><ion-icon name="alert-circle"></ion-icon> {{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Pengarang --}}
                        <div class="field-group">
                            <label for="pengarang" class="field-label">Pengarang</label>
                            <input id="pengarang" type="text" name="pengarang"
                                   value="{{ old('pengarang', $buku->pengarang) }}"
                                   placeholder="Nama pengarang..."
                                   class="field-input {{ $errors->has('pengarang') ? 'is-error' : '' }}"
                                   required>
                            @error('pengarang')
                            <p class="field-error"><ion-icon name="alert-circle"></ion-icon> {{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Penerbit --}}
                        <div class="field-group">
                            <label for="penerbit" class="field-label">Penerbit</label>
                            <input id="penerbit" type="text" name="penerbit"
                                   value="{{ old('penerbit', $buku->penerbit) }}"
                                   placeholder="Nama penerbit..."
                                   class="field-input {{ $errors->has('penerbit') ? 'is-error' : '' }}"
                                   required>
                            @error('penerbit')
                            <p class="field-error"><ion-icon name="alert-circle"></ion-icon> {{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Kategori --}}
                        <div class="field-group">
                            <label for="kategori" class="field-label">Kategori</label>
                            <input id="kategori" type="text" name="kategori"
                                   value="{{ old('kategori', $buku->kategori) }}"
                                   placeholder="Contoh: Fiksi, Sains, Sejarah..."
                                   class="field-input {{ $errors->has('kategori') ? 'is-error' : '' }}"
                                   required>
                            @error('kategori')
                            <p class="field-error"><ion-icon name="alert-circle"></ion-icon> {{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tahun & Stok --}}
                        <div class="grid-2">
                            <div class="field-group">
                                <label for="tahun_terbit" class="field-label">Tahun Terbit</label>
                                <input id="tahun_terbit" type="number" name="tahun_terbit"
                                       value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                                       placeholder="2024"
                                       class="field-input {{ $errors->has('tahun_terbit') ? 'is-error' : '' }}"
                                       required>
                                @error('tahun_terbit')
                                <p class="field-error"><ion-icon name="alert-circle"></ion-icon> {{ $message }}</p>
                                @enderror
                            </div>
                            <div class="field-group">
                                <label for="stok" class="field-label">Jumlah Stok</label>
                                <input id="stok" type="number" name="stok"
                                       value="{{ old('stok', $buku->stok) }}"
                                       placeholder="0"
                                       min="0"
                                       class="field-input {{ $errors->has('stok') ? 'is-error' : '' }}"
                                       required>
                                @error('stok')
                                <p class="field-error"><ion-icon name="alert-circle"></ion-icon> {{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-footer">
                        <a href="{{ route('buku.index') }}" class="btn-cancel">
                            <ion-icon name="close"></ion-icon>
                            Batal
                        </a>
                        <button type="submit" class="btn-save">
                            <ion-icon name="checkmark-circle"></ion-icon>
                            Update Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    @endpush
</x-app-layout>