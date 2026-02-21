<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="header-title">Koleksi Buku</h2>
                <p class="header-sub">Kelola seluruh koleksi perpustakaan Anda</p>
            </div>
            <a href="{{ route('buku.create') }}" class="add-btn">
                <ion-icon name="add-circle"></ion-icon>
                Tambah Buku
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

        /* ─── header ─── */
        .header-title { font-family: 'DM Serif Display', serif; font-size: 2rem; color: var(--ink); letter-spacing: -.02em; }
        .header-sub   { font-size: .8rem; color: var(--muted); margin-top: .2rem; font-weight: 500; }

        .add-btn {
            display: inline-flex; align-items: center; gap: .5rem;
            background: var(--ink); color: #fff;
            padding: .75rem 1.5rem;
            border-radius: .9rem;
            font-size: .75rem; font-weight: 700; letter-spacing: .1em; text-transform: uppercase;
            text-decoration: none;
            transition: var(--trans);
        }
        .add-btn:hover { background: var(--accent); transform: translateY(-2px); }
        .add-btn ion-icon { font-size: 1.1rem; }

        /* ─── section divider ─── */
        .section-rule { display: flex; align-items: center; gap: 1rem; margin-bottom: 1.75rem; }
        .section-rule span { font-family: 'DM Serif Display', serif; font-size: .8rem; color: var(--muted); white-space: nowrap; font-style: italic; }
        .section-rule::before, .section-rule::after { content: ''; flex: 1; height: 1px; background: var(--sand); }

        /* ─── alert banners ─── */
        .alert-banner {
            border-radius: .9rem; padding: 1rem 1.5rem;
            font-size: .83rem; font-weight: 500;
            display: flex; align-items: center; gap: .75rem;
            margin-bottom: 1.75rem;
        }
        .alert-success { background: #e6f5f2; color: #0d6e6e; border: 1px solid #b8e0d9; }
        .alert-error   { background: #fdecea; color: #c0392b; border: 1px solid #f5c0bb; }
        .alert-banner ion-icon { font-size: 1.1rem; flex-shrink: 0; }

        /* ─── toolbar (search + count) ─── */
        .toolbar {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
            gap: 1rem; margin-bottom: 1.5rem;
        }
        .book-count {
            font-size: .75rem; font-weight: 700; color: var(--muted);
            text-transform: uppercase; letter-spacing: .1em;
        }
        .book-count strong { color: var(--ink); }

        .search-wrap { position: relative; flex: 1; max-width: 26rem; }
        .search-wrap input {
            width: 100%;
            padding: .7rem 1rem .7rem 2.75rem;
            background: #fff;
            border: 1.5px solid var(--sand);
            border-radius: 99px;
            font-size: .85rem; color: var(--ink);
            font-family: 'DM Sans', sans-serif;
            transition: var(--trans); outline: none;
        }
        .search-wrap input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(192,57,43,.08); }
        .search-wrap input::placeholder { color: var(--muted); }
        .search-wrap .s-icon { position: absolute; left: .9rem; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 1rem; pointer-events: none; }
        .search-wrap:focus-within .s-icon { color: var(--accent); }

        /* ─── table card wrapper ─── */
        .table-card {
            background: #fff;
            border: 1px solid var(--sand);
            border-radius: var(--card-r);
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(15,14,13,.04);
        }

        /* ─── table ─── */
        .book-table { width: 100%; border-collapse: collapse; }

        .book-table thead { background: var(--cream); border-bottom: 1px solid var(--sand); }
        .book-table thead th {
            padding: .9rem 1.25rem;
            font-size: .62rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .12em;
            color: var(--muted);
            text-align: left;
        }
        .book-table thead th.center { text-align: center; }

        .book-table tbody tr {
            border-bottom: 1px solid var(--cream);
            transition: background .18s;
        }
        .book-table tbody tr:last-child { border-bottom: none; }
        .book-table tbody tr:hover { background: var(--paper); }

        .book-table td {
            padding: 1rem 1.25rem;
            font-size: .85rem; color: var(--ink);
            vertical-align: middle;
        }

        /* book title cell */
        .cell-title strong {
            display: block;
            font-weight: 700; color: var(--ink);
            font-size: .9rem;
        }
        .cell-title span {
            font-size: .72rem; color: var(--muted); font-weight: 500;
        }

        /* category pill */
        .cat-pill {
            display: inline-block;
            background: var(--cream); color: var(--muted);
            border: 1px solid var(--sand);
            border-radius: 99px;
            font-size: .65rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: .08em;
            padding: .2rem .7rem;
        }

        /* stock badge */
        .stock-ok   { display:inline-flex; align-items:center; gap:.3rem; background:#e6f5f2; color:#0d6e6e; border:1px solid #b8e0d9; border-radius:99px; font-size:.68rem; font-weight:700; padding:.25rem .75rem; }
        .stock-none { display:inline-flex; align-items:center; gap:.3rem; background:#fdecea; color:#c0392b; border:1px solid #f5c0bb; border-radius:99px; font-size:.68rem; font-weight:700; padding:.25rem .75rem; }
        .stock-ok::before   { content:''; width:6px; height:6px; border-radius:50%; background:#0d6e6e; flex-shrink:0; }
        .stock-none::before { content:''; width:6px; height:6px; border-radius:50%; background:#c0392b; flex-shrink:0; }

        /* action buttons */
        .action-cell { text-align: center; white-space: nowrap; }
        .btn-edit, .btn-delete {
            display: inline-flex; align-items: center; gap: .3rem;
            font-size: .7rem; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;
            padding: .45rem .9rem; border-radius: .6rem;
            text-decoration: none; border: none; cursor: pointer;
            transition: var(--trans);
        }
        .btn-edit   { background: var(--cream); color: var(--ink); border: 1px solid var(--sand); }
        .btn-edit:hover { background: var(--ink); color: #fff; border-color: var(--ink); }
        .btn-delete { background: #fdecea; color: var(--accent); border: 1px solid #f5c0bb; margin-left: .4rem; }
        .btn-delete:hover { background: var(--accent); color: #fff; border-color: var(--accent); }
        .btn-edit ion-icon, .btn-delete ion-icon { font-size: .85rem; }

        /* ─── empty state ─── */
        .empty-row td {
            text-align: center; padding: 5rem 2rem;
        }
        .empty-icon { font-size: 3.5rem; color: var(--sand); display: block; margin-bottom: 1rem; }
        .empty-title { font-family: 'DM Serif Display', serif; font-size: 1.3rem; color: var(--ink); margin-bottom: .4rem; }
        .empty-sub   { font-size: .83rem; color: var(--muted); }

        /* ─── pagination wrapper ─── */
        .pagination-wrap { padding: 1.25rem 1.5rem; border-top: 1px solid var(--cream); }

        /* ─── responsive ─── */
        @media (max-width: 768px) {
            .book-table thead th:nth-child(3),
            .book-table td:nth-child(3) { display: none; } /* hide Penerbit on mobile */
        }
    </style>

    <div class="lib-page">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            {{-- Flash Messages --}}
            @if(session('success'))
            <div class="alert-banner alert-success">
                <ion-icon name="checkmark-circle"></ion-icon>
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="alert-banner alert-error">
                <ion-icon name="alert-circle"></ion-icon>
                {{ session('error') }}
            </div>
            @endif

            <div class="section-rule"><span>daftar koleksi</span></div>

            {{-- Toolbar --}}
            <div class="toolbar">
                <p class="book-count">
                    Total <strong>{{ $buku->count() }}</strong> judul buku
                </p>
                <form action="{{ route('buku.index') }}" method="GET" class="search-wrap">
                    <ion-icon name="search" class="s-icon"></ion-icon>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari judul, pengarang…">
                </form>
            </div>

            {{-- Table --}}
            <div class="table-card">
                <div class="overflow-x-auto">
                    <table class="book-table">
                        <thead>
                            <tr>
                                <th style="width:2.5rem">#</th>
                                <th>Judul &amp; Pengarang</th>
                                <th>Penerbit</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th class="center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($buku as $i => $b)
                            <tr>
                                <td style="color:var(--muted);font-size:.75rem;font-weight:600;">
                                    {{ ($buku instanceof \Illuminate\Pagination\LengthAwarePaginator ? $buku->firstItem() + $i : $i + 1) }}
                                </td>
                                <td class="cell-title">
                                    <strong>{{ $b->judul_buku }}</strong>
                                    <span>{{ $b->pengarang }}</span>
                                </td>
                                <td style="color:var(--muted);">{{ $b->penerbit }}</td>
                                <td>
                                    <span class="cat-pill">{{ $b->kategori ?? '—' }}</span>
                                </td>
                                <td>
                                    @if($b->stok > 0)
                                        <span class="stock-ok">{{ $b->stok }} tersedia</span>
                                    @else
                                        <span class="stock-none">Habis</span>
                                    @endif
                                </td>
                                <td class="action-cell">
                                    <a href="{{ route('buku.edit', $b->id_buku) }}" class="btn-edit">
                                        <ion-icon name="create-outline"></ion-icon> Edit
                                    </a>
                                    <form action="{{ route('buku.destroy', $b->id_buku) }}" method="POST" class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete">
                                            <ion-icon name="trash-outline"></ion-icon> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr class="empty-row">
                                <td colspan="6">
                                    <ion-icon name="library-outline" class="empty-icon"></ion-icon>
                                    <p class="empty-title">Belum Ada Koleksi</p>
                                    <p class="empty-sub">
                                        {{ request('search') ? 'Tidak ada buku yang cocok dengan pencarian Anda.' : 'Mulai tambahkan buku ke perpustakaan.' }}
                                    </p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination (if using paginate()) --}}
                @if($buku instanceof \Illuminate\Pagination\LengthAwarePaginator && $buku->hasPages())
                <div class="pagination-wrap">
                    {{ $buku->withQueryString()->links() }}
                </div>
                @endif
            </div>

        </div>
    </div>

    @push('scripts')
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    @endpush

</x-app-layout>
