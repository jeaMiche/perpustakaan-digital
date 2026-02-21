<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="header-title">Katalog Buku</h2>
                <p class="header-sub">Pilih buku yang ingin dipinjam</p>
            </div>
            <div class="hidden md:block">
                <div class="date-badge">{{ now()->format('l, d F Y') }}</div>
            </div>
        </div>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap');
        :root {
            --ink:#0f0e0d; --paper:#faf8f5; --cream:#f2ede5; --sand:#e8e0d4;
            --muted:#9b8f82; --accent:#c0392b; --teal:#0d6e6e; --gold:#c9a84c;
            --purple:#6d3fc0; --card-r:1.5rem; --trans:all .3s cubic-bezier(.4,0,.2,1);
        }
        .lib-page, .lib-page * { font-family:'DM Sans',sans-serif; box-sizing:border-box; }
        .lib-page { background:var(--paper); min-height:100vh; padding:3rem 0 5rem; }
        .header-title { font-family:'DM Serif Display',serif; font-size:2rem; color:var(--ink); letter-spacing:-.02em; }
        .header-sub { font-size:.8rem; color:var(--muted); margin-top:.2rem; font-weight:500; }
        .date-badge { font-size:.75rem; font-weight:700; color:var(--ink); background:var(--cream); padding:.3rem .9rem; border-radius:99px; border:1px solid var(--sand); }

        .alert { border-radius:.9rem; padding:1rem 1.5rem; font-size:.83rem; font-weight:500; display:flex; align-items:center; gap:.75rem; margin-bottom:1.75rem; }
        .alert-error { background:#fdecea; color:var(--accent); border:1px solid #f5c0bb; }
        .alert-success { background:#e6f5f2; color:var(--teal); border:1px solid #b8e0d9; }
        .alert ion-icon { font-size:1.1rem; flex-shrink:0; }

        .toolbar { display:flex; align-items:center; gap:1rem; margin-bottom:2rem; flex-wrap:wrap; }
        .search-box { flex:1; min-width:220px; position:relative; }
        .search-box input { width:100%; padding:.75rem 1rem .75rem 2.8rem; border:1.5px solid var(--sand); border-radius:.9rem; background:#fff; font-size:.85rem; color:var(--ink); outline:none; transition:border-color .2s; font-family:'DM Sans',sans-serif; }
        .search-box input:focus { border-color:var(--purple); }
        .search-box ion-icon { position:absolute; left:.9rem; top:50%; transform:translateY(-50%); color:var(--muted); font-size:1rem; pointer-events:none; }

        .book-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:1.5rem; }

        .book-card { background:#fff; border:1px solid var(--sand); border-radius:var(--card-r); overflow:hidden; transition:var(--trans); display:flex; flex-direction:column; }
        .book-card:hover { transform:translateY(-4px); box-shadow:0 12px 32px rgba(15,14,13,.08); border-color:var(--muted); }

        .book-card-body { padding:1.5rem; flex:1; }
        .book-category { font-size:.6rem; font-weight:700; text-transform:uppercase; letter-spacing:.12em; color:var(--teal); background:#e6f5f2; border:1px solid #b8e0d9; padding:.2rem .6rem; border-radius:99px; display:inline-block; margin-bottom:.75rem; }
        .book-title { font-family:'DM Serif Display',serif; font-size:1.1rem; color:var(--ink); line-height:1.3; margin-bottom:.4rem; }
        .book-author { font-size:.78rem; color:var(--muted); font-weight:500; margin-bottom:1rem; }
        .book-meta { display:flex; align-items:center; gap:.5rem; flex-wrap:wrap; }
        .stok-badge { font-size:.68rem; font-weight:700; padding:.25rem .7rem; border-radius:99px; }
        .stok-ok    { background:#e6f5f2; color:var(--teal); border:1px solid #b8e0d9; }
        .stok-low   { background:#fdf6e3; color:var(--gold); border:1px solid #f0dca0; }
        .stok-empty { background:#fdecea; color:var(--accent); border:1px solid #f5c0bb; }

        .book-card-footer { padding:1.25rem 1.5rem; border-top:1px solid var(--cream); background:var(--paper); }

        .field-label { display:block; font-size:.65rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--muted); margin-bottom:.4rem; }

        .durasi-select {
            width:100%; padding:.65rem 1rem;
            border:1.5px solid var(--sand); border-radius:.75rem;
            background:#fff; font-size:.82rem; color:var(--ink);
            font-family:'DM Sans',sans-serif; outline:none;
            margin-bottom:.75rem; transition:border-color .2s;
            appearance:none;
            background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%239b8f82' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat:no-repeat;
            background-position:right .9rem center;
            background-color:#fff;
        }
        .durasi-select:focus { border-color:var(--purple); }

        .btn-pinjam { width:100%; padding:.75rem; border:none; border-radius:.85rem; font-size:.78rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase; cursor:pointer; transition:var(--trans); display:flex; align-items:center; justify-content:center; gap:.5rem; font-family:'DM Sans',sans-serif; }
        .btn-pinjam-active { background:var(--teal); color:#fff; }
        .btn-pinjam-active:hover { background:#0a5a5a; transform:translateY(-1px); box-shadow:0 6px 16px rgba(13,110,110,.25); }
        .btn-pinjam-disabled { background:var(--cream); color:var(--muted); cursor:not-allowed; }

        .empty-state { text-align:center; padding:5rem 2rem; color:var(--muted); }
        .empty-state ion-icon { font-size:3rem; display:block; margin-bottom:1rem; opacity:.4; }
        .empty-state p { font-size:.9rem; }
    </style>

    <div class="lib-page">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            @if(session('error'))
                <div class="alert alert-error">
                    <ion-icon name="alert-circle"></ion-icon> {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    <ion-icon name="checkmark-circle"></ion-icon> {{ session('success') }}
                </div>
            @endif

            <div class="toolbar">
                <div class="search-box">
                    <ion-icon name="search-outline"></ion-icon>
                    <input type="text" id="search-input" placeholder="Cari judul atau pengarang...">
                </div>
            </div>

            @if($buku->isEmpty())
                <div class="empty-state">
                    <ion-icon name="book-outline"></ion-icon>
                    <p>Tidak ada buku tersedia saat ini.</p>
                </div>
            @else
                <div class="book-grid" id="book-grid">
                    @foreach($buku as $b)
                    @php
                        $stok      = $b->stok;
                        $stokClass = $stok == 0 ? 'stok-empty' : ($stok <= 2 ? 'stok-low' : 'stok-ok');
                        $stokLabel = $stok == 0 ? 'Habis' : "Stok: {$stok}";
                    @endphp
                    <div class="book-card" data-search="{{ strtolower($b->judul_buku . ' ' . ($b->pengarang ?? $b->penulis ?? '')) }}">
                        <div class="book-card-body">
                            @if($b->kategori ?? false)
                                <span class="book-category">{{ $b->kategori }}</span>
                            @endif
                            <h3 class="book-title">{{ $b->judul_buku }}</h3>
                            <p class="book-author">{{ $b->pengarang ?? $b->penulis ?? '-' }}</p>
                            <div class="book-meta">
                                <span class="stok-badge {{ $stokClass }}">{{ $stokLabel }}</span>
                                @if($b->tahun_terbit ?? false)
                                    <span style="font-size:.7rem;color:var(--muted);">{{ $b->tahun_terbit }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="book-card-footer">
                            @if($stok > 0)
                                <form action="{{ route('peminjaman.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id_buku" value="{{ $b->id_buku }}">
                                    <label class="field-label">Durasi Peminjaman</label>
                                    <select name="durasi" class="durasi-select" required>
                                        <option value="">Pilih durasi...</option>
                                        <option value="1">1 Hari</option>
                                        <option value="2">2 Hari</option>
                                        <option value="3">3 Hari (Maksimal)</option>
                                    </select>
                                    <button type="submit" class="btn-pinjam btn-pinjam-active">
                                        <ion-icon name="book"></ion-icon> Pinjam Sekarang
                                    </button>
                                </form>
                            @else
                                <button class="btn-pinjam btn-pinjam-disabled" disabled>
                                    <ion-icon name="close-circle"></ion-icon> Stok Habis
                                </button>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>

    @push('scripts')
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script>
        document.getElementById('search-input').addEventListener('input', function () {
            const val = this.value.toLowerCase();
            document.querySelectorAll('#book-grid .book-card').forEach(card => {
                card.style.display = card.dataset.search.includes(val) ? '' : 'none';
            });
        });
    </script>
    @endpush
</x-app-layout>