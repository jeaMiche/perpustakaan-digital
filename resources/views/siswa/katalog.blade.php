<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="header-title">Katalog Buku</h2>
                <p class="header-sub">Temukan dan pinjam buku favoritmu</p>
            </div>
            <div class="hidden md:flex flex-col items-end gap-1">
                <div class="date-badge">{{ now()->format('l, d F Y') }}</div>
                <div class="status-dot"><span></span>Perpustakaan Aktif</div>
            </div>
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
        .date-badge   { font-size: .75rem; font-weight: 700; color: var(--ink); background: var(--cream); padding: .3rem .9rem; border-radius: 99px; border: 1px solid var(--sand); }
        .status-dot   { font-size: .65rem; font-weight: 600; color: var(--teal); letter-spacing: .1em; text-transform: uppercase; display: flex; align-items: center; gap: .4rem; justify-content: flex-end; }
        .status-dot span { width: 6px; height: 6px; border-radius: 50%; background: var(--teal); display: inline-block; animation: pulse 2s infinite; }
        @keyframes pulse { 0%,100%{opacity:1}50%{opacity:.3} }

        /* ─── section divider ─── */
        .section-rule { display: flex; align-items: center; gap: 1rem; margin-bottom: 2rem; }
        .section-rule span { font-family: 'DM Serif Display', serif; font-size: .8rem; color: var(--muted); white-space: nowrap; font-style: italic; }
        .section-rule::before, .section-rule::after { content: ''; flex: 1; height: 1px; background: var(--sand); }

        /* ─── alert banners ─── */
        .alert-banner {
            border-radius: .9rem; padding: 1rem 1.5rem;
            font-size: .83rem; font-weight: 500;
            display: flex; align-items: center; gap: .75rem;
            margin-bottom: 1.75rem;
        }
        .alert-success { background: #e6f5f2; color: var(--teal); border: 1px solid #b8e0d9; }
        .alert-error   { background: #fdecea; color: var(--accent); border: 1px solid #f5c0bb; }
        .alert-banner ion-icon { font-size: 1.1rem; flex-shrink: 0; }

        /* ─── search bar ─── */
        .search-wrap { position: relative; max-width: 36rem; margin: 0 auto 2.5rem; }
        .search-wrap input {
            width: 100%;
            padding: .95rem 1.25rem .95rem 3.25rem;
            background: #fff;
            border: 1.5px solid var(--sand);
            border-radius: 99px;
            font-size: .9rem; color: var(--ink);
            font-family: 'DM Sans', sans-serif;
            transition: var(--trans); outline: none;
        }
        .search-wrap input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(192,57,43,.08); }
        .search-wrap input::placeholder { color: var(--muted); }
        .search-wrap .s-icon { position: absolute; left: 1.1rem; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 1.1rem; pointer-events: none; transition: color .2s; }
        .search-wrap:focus-within .s-icon { color: var(--accent); }
        .search-wrap .s-btn {
            position: absolute; right: .45rem; top: 50%; transform: translateY(-50%);
            background: var(--ink); color: #fff; border: none; border-radius: 99px;
            padding: .5rem 1.2rem; font-size: .7rem; font-weight: 700; letter-spacing: .08em;
            text-transform: uppercase; cursor: pointer; transition: var(--trans);
        }
        .search-wrap .s-btn:hover { background: var(--accent); }

        /* ─── book grid ─── */
        .books-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.5rem; }

        .book-card {
            background: #fff;
            border: 1px solid var(--sand);
            border-radius: var(--card-r);
            padding: 1.8rem;
            display: flex; flex-direction: column;
            transition: var(--trans);
            position: relative;
            overflow: hidden;
        }
        .book-card:hover { transform: translateY(-5px); box-shadow: 0 24px 48px rgba(15,14,13,.09); border-color: transparent; }
        .book-card::before {
            content: '';
            position: absolute; left: 0; top: 0; bottom: 0; width: 4px;
            background: var(--accent);
            transform: scaleY(0); transform-origin: bottom;
            transition: transform .4s ease;
            border-radius: 0 2px 2px 0;
        }
        .book-card:hover::before { transform: scaleY(1); }

        .book-top { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 1.25rem; }
        .book-num { font-family: 'DM Serif Display', serif; font-size: .75rem; font-style: italic; color: var(--muted); letter-spacing: .06em; }

        .book-stock-badge { font-size: .6rem; font-weight: 700; text-transform: uppercase; letter-spacing: .1em; padding: .3rem .75rem; border-radius: 99px; }
        .stock-ok   { background: #e6f5f2; color: var(--teal);   border: 1px solid #b8e0d9; }
        .stock-none { background: #fdecea; color: var(--accent);  border: 1px solid #f5c0bb; }

        .book-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1.2rem; color: var(--ink); line-height: 1.35;
            margin-bottom: .4rem; transition: color .2s;
        }
        .book-card:hover .book-title { color: var(--accent); }
        .book-author { font-size: .72rem; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: .15em; margin-bottom: 1.4rem; }

        .book-meta { display: grid; grid-template-columns: 1fr 1fr; gap: .6rem; margin-bottom: 1.5rem; }
        .meta-item { background: var(--paper); border: 1px solid var(--sand); border-radius: .75rem; padding: .75rem; }
        .meta-lbl { font-size: .6rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: .1em; margin-bottom: .2rem; }
        .meta-val { font-size: .8rem; font-weight: 600; color: var(--ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .borrow-btn {
            width: 100%; padding: .85rem;
            background: var(--ink); color: #fff;
            border: none; border-radius: .9rem;
            font-size: .7rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase;
            cursor: pointer; transition: var(--trans);
            display: flex; align-items: center; justify-content: center; gap: .5rem;
            margin-top: auto;
        }
        .borrow-btn:hover { background: var(--accent); }
        .borrow-btn ion-icon { font-size: .95rem; color: var(--gold); }

        .borrow-btn-disabled {
            width: 100%; padding: .85rem;
            background: var(--cream); color: var(--muted);
            border: 1.5px dashed var(--sand); border-radius: .9rem;
            font-size: .7rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase;
            display: flex; align-items: center; justify-content: center; gap: .5rem;
            cursor: not-allowed; margin-top: auto;
        }

        /* ─── empty state ─── */
        .empty-state {
            grid-column: 1 / -1; text-align: center;
            padding: 6rem 2rem; background: #fff;
            border: 2px dashed var(--sand);
            border-radius: calc(var(--card-r) * 2);
        }
        .empty-icon  { font-size: 4rem; color: var(--sand); display: block; margin-bottom: 1rem; }
        .empty-title { font-family: 'DM Serif Display', serif; font-size: 1.5rem; color: var(--ink); margin-bottom: .5rem; }
        .empty-sub   { font-size: .85rem; color: var(--muted); }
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

            {{-- Search --}}
            <form action="{{ request()->url() }}" method="GET" class="search-wrap">
                <ion-icon name="search" class="s-icon"></ion-icon>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari judul buku atau penulis…">
                <button type="submit" class="s-btn">Cari</button>
            </form>

            <div class="section-rule">
                <span>{{ request('search') ? 'hasil pencarian: "' . request('search') . '"' : 'semua koleksi' }}</span>
            </div>

            {{-- Book Grid --}}
            <div class="books-grid">
                @forelse($buku as $i => $b)
                <div class="book-card">

                    <div class="book-top">
                        <span class="book-num">#{{ str_pad($b->id_buku, 4, '0', STR_PAD_LEFT) }}</span>
                        @if($b->stok > 0)
                            <span class="book-stock-badge stock-ok">Stok: {{ $b->stok }}</span>
                        @else
                            <span class="book-stock-badge stock-none">Habis</span>
                        @endif
                    </div>

                    <h4 class="book-title">{{ $b->judul_buku }}</h4>
                    <p class="book-author">By {{ $b->penulis }}</p>

                    <div class="book-meta">
                        <div class="meta-item">
                            <p class="meta-lbl">Penerbit</p>
                            <p class="meta-val" title="{{ $b->penerbit }}">{{ $b->penerbit }}</p>
                        </div>
                        <div class="meta-item">
                            <p class="meta-lbl">Kategori</p>
                            <p class="meta-val" title="{{ $b->kategori ?? '—' }}">{{ $b->kategori ?? '—' }}</p>
                        </div>
                    </div>

                    <form action="{{ route('siswa.pinjam', $b->id_buku) }}" method="POST">
                        @csrf
                        @if($b->stok > 0)
                        <button type="submit" class="borrow-btn">
                            <ion-icon name="flash"></ion-icon>
                            Pinjam Sekarang
                        </button>
                        @else
                        <button type="button" disabled class="borrow-btn-disabled">
                            <ion-icon name="remove-circle"></ion-icon>
                            Stok Habis
                        </button>
                        @endif
                    </form>

                </div>
                @empty
                <div class="empty-state">
                    <ion-icon name="library-outline" class="empty-icon"></ion-icon>
                    <p class="empty-title">Belum Ada Koleksi</p>
                    <p class="empty-sub">
                        {{ request('search') ? 'Tidak ada buku yang cocok dengan pencarian Anda.' : 'Koleksi buku belum tersedia saat ini.' }}
                    </p>
                </div>
                @endforelse
            </div>

        </div>
    </div>

    @push('scripts')
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    @endpush

</x-app-layout>