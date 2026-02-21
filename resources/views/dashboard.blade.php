<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="header-title">
                    {{ Auth::user()->role == 'admin' ? 'Library Overview' : 'Book Catalogue' }}
                </h2>
                <p class="header-sub">Selamat datang kembali, <span class="header-name">{{ Auth::user()->username }}</span></p>
            </div>
            <div class="hidden md:flex flex-col items-end gap-1">
                <div class="date-badge">{{ now()->format('l, d F Y') }}</div>
                <div class="status-dot"><span></span>System Active</div>
            </div>
        </div>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap');
        :root {
            --ink:#0f0e0d; --paper:#faf8f5; --cream:#f2ede5; --sand:#e8e0d4;
            --muted:#9b8f82; --accent:#c0392b; --teal:#0d6e6e; --gold:#c9a84c;
            --card-r:1.5rem; --trans:all .3s cubic-bezier(.4,0,.2,1);
        }
        .lib-page, .lib-page * { font-family:'DM Sans',sans-serif; }
        .lib-page { background:var(--paper); min-height:100vh; padding:3rem 0 5rem; }
        .header-title { font-family:'DM Serif Display',serif; font-size:2rem; color:var(--ink); letter-spacing:-.02em; }
        .header-sub { font-size:.8rem; color:var(--muted); margin-top:.2rem; font-weight:500; }
        .header-name { color:var(--accent); font-weight:600; }
        .date-badge { font-size:.75rem; font-weight:700; color:var(--ink); background:var(--cream); padding:.3rem .9rem; border-radius:99px; border:1px solid var(--sand); }
        .status-dot { font-size:.65rem; font-weight:600; color:var(--teal); letter-spacing:.1em; text-transform:uppercase; display:flex; align-items:center; gap:.4rem; justify-content:flex-end; }
        .status-dot span { width:6px; height:6px; border-radius:50%; background:var(--teal); display:inline-block; animation:pulse 2s infinite; }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.3} }

        .section-rule { display:flex; align-items:center; gap:1rem; margin-bottom:2rem; }
        .section-rule span { font-family:'DM Serif Display',serif; font-size:.8rem; color:var(--muted); white-space:nowrap; font-style:italic; }
        .section-rule::before,.section-rule::after { content:''; flex:1; height:1px; background:var(--sand); }

        .stats-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:1.25rem; margin-bottom:2.5rem; }
        .stat-card { background:#fff; border:1px solid var(--sand); border-radius:var(--card-r); padding:1.6rem 1.75rem; position:relative; overflow:hidden; transition:var(--trans); text-decoration:none; display:block; }
        .stat-card:hover { transform:translateY(-4px); box-shadow:0 20px 40px rgba(15,14,13,.1); border-color:transparent; }
        .stat-card::after { content:''; position:absolute; bottom:0; left:0; right:0; height:3px; background:var(--card-color,var(--accent)); transform:scaleX(0); transform-origin:left; transition:transform .35s ease; }
        .stat-card:hover::after { transform:scaleX(1); }
        .stat-card .view-hint { position:absolute; bottom:1.1rem; right:1.2rem; font-size:.6rem; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.1em; opacity:0; transition:opacity .2s,transform .2s; display:flex; align-items:center; gap:.3rem; transform:translateX(-4px); }
        .stat-card:hover .view-hint { opacity:1; transform:translateX(0); }
        .stat-icon { width:2.6rem; height:2.6rem; border-radius:.75rem; display:flex; align-items:center; justify-content:center; font-size:1.2rem; margin-bottom:1.2rem; }
        .stat-label { font-size:.65rem; font-weight:700; text-transform:uppercase; letter-spacing:.12em; color:var(--muted); margin-bottom:.3rem; }
        .stat-value { font-family:'DM Serif Display',serif; font-size:2.4rem; color:var(--ink); line-height:1; }
        .stat-badge { position:absolute; top:1.2rem; right:1.2rem; font-size:.6rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; padding:.25rem .6rem; border-radius:99px; }

        .search-wrap { max-width:36rem; margin:0 auto 3rem; position:relative; }
        .search-wrap input { width:100%; padding:.95rem 1.25rem .95rem 3.25rem; background:#fff; border:1.5px solid var(--sand); border-radius:99px; font-size:.9rem; color:var(--ink); font-family:'DM Sans',sans-serif; transition:var(--trans); outline:none; }
        .search-wrap input:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(192,57,43,.08); }
        .search-wrap input::placeholder { color:var(--muted); }
        .search-wrap .s-icon { position:absolute; left:1.1rem; top:50%; transform:translateY(-50%); color:var(--muted); font-size:1.1rem; pointer-events:none; transition:color .2s; }
        .search-wrap:focus-within .s-icon { color:var(--accent); }
        .search-wrap .s-btn { position:absolute; right:.45rem; top:50%; transform:translateY(-50%); background:var(--ink); color:#fff; border:none; border-radius:99px; padding:.5rem 1.2rem; font-size:.7rem; font-weight:700; letter-spacing:.08em; text-transform:uppercase; cursor:pointer; transition:var(--trans); }
        .search-wrap .s-btn:hover { background:var(--accent); }

        .books-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:1.5rem; }
        .book-card { background:#fff; border:1px solid var(--sand); border-radius:var(--card-r); padding:1.8rem; display:flex; flex-direction:column; transition:var(--trans); position:relative; overflow:hidden; }
        .book-card:hover { transform:translateY(-5px); box-shadow:0 24px 48px rgba(15,14,13,.09); border-color:transparent; }
        .book-card::before { content:''; position:absolute; left:0; top:0; bottom:0; width:4px; background:var(--accent); transform:scaleY(0); transform-origin:bottom; transition:transform .4s ease; border-radius:0 2px 2px 0; }
        .book-card:hover::before { transform:scaleY(1); }
        .book-top { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:1.25rem; }
        .book-num { font-family:'DM Serif Display',serif; font-size:.75rem; font-style:italic; color:var(--muted); letter-spacing:.06em; }
        .book-stock-badge { font-size:.6rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; padding:.3rem .75rem; border-radius:99px; }
        .stock-ok   { background:#e6f5f2; color:#0d6e6e; border:1px solid #b8e0d9; }
        .stock-low  { background:#fdf6e3; color:#c9a84c; border:1px solid #f0dca0; }
        .stock-none { background:#fdecea; color:#c0392b; border:1px solid #f5c0bb; }
        .book-title { font-family:'DM Serif Display',serif; font-size:1.2rem; color:var(--ink); line-height:1.35; margin-bottom:.4rem; transition:color .2s; }
        .book-card:hover .book-title { color:var(--accent); }
        .book-author { font-size:.72rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:.15em; margin-bottom:1.4rem; }
        .book-meta { display:grid; grid-template-columns:1fr 1fr; gap:.6rem; margin-bottom:1.5rem; }
        .meta-item { background:var(--paper); border:1px solid var(--sand); border-radius:.75rem; padding:.75rem; }
        .meta-lbl { font-size:.6rem; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.1em; margin-bottom:.2rem; }
        .meta-val { font-size:.8rem; font-weight:600; color:var(--ink); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }

        .durasi-select { width:100%; padding:.65rem 1rem; border:1.5px solid var(--sand); border-radius:.75rem; background:#fff; font-size:.82rem; color:var(--ink); font-family:'DM Sans',sans-serif; outline:none; margin-bottom:.75rem; cursor:pointer; appearance:none; background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%239b8f82' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E"); background-repeat:no-repeat; background-position:right .9rem center; background-color:#fff; transition:border-color .2s; }
        .durasi-select:focus { border-color:var(--accent); }

        .borrow-btn { width:100%; padding:.85rem; background:var(--ink); color:#fff; border:none; border-radius:.9rem; font-size:.7rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; cursor:pointer; transition:var(--trans); display:flex; align-items:center; justify-content:center; gap:.5rem; margin-top:auto; }
        .borrow-btn:hover { background:var(--accent); }
        .borrow-btn ion-icon { font-size:.95rem; color:var(--gold); }
        .borrow-btn-disabled { width:100%; padding:.85rem; background:var(--cream); color:var(--muted); border:1.5px dashed var(--sand); border-radius:.9rem; font-size:.7rem; font-weight:700; letter-spacing:.12em; text-transform:uppercase; display:flex; align-items:center; justify-content:center; gap:.5rem; cursor:not-allowed; margin-top:auto; }

        .empty-state { grid-column:1/-1; text-align:center; padding:6rem 2rem; background:#fff; border:2px dashed var(--sand); border-radius:calc(var(--card-r)*2); }
        .empty-icon { font-size:4rem; color:var(--sand); display:block; margin-bottom:1rem; }
        .empty-title { font-family:'DM Serif Display',serif; font-size:1.5rem; color:var(--ink); margin-bottom:.5rem; }
        .empty-sub { font-size:.85rem; color:var(--muted); }

        .alert-banner { border-radius:.9rem; padding:1rem 1.5rem; font-size:.83rem; font-weight:500; display:flex; align-items:center; gap:.75rem; margin-bottom:1.75rem; }
        .alert-success { background:#e6f5f2; color:#0d6e6e; border:1px solid #b8e0d9; }
        .alert-error { background:#fdecea; color:#c0392b; border:1px solid #f5c0bb; }
        .alert-banner ion-icon { font-size:1.1rem; flex-shrink:0; }

        @media(max-width:640px) {
            .stats-grid { grid-template-columns:1fr 1fr; }
        }
    </style>

    <div class="lib-page">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            @if(session('success'))
            <div class="alert-banner alert-success">
                <ion-icon name="checkmark-circle"></ion-icon> {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert-banner alert-error">
                <ion-icon name="alert-circle"></ion-icon> {{ session('error') }}
            </div>
            @endif

            {{-- ═══════════════ ADMIN ═══════════════ --}}
            @if(Auth::user()->role == 'admin')

            <div class="section-rule"><span>at a glance</span></div>

            <div class="stats-grid">
                <a href="{{ route('admin.anggota') }}" class="stat-card" style="--card-color:#c0392b;">
                    <span class="stat-badge" style="background:#fdecea;color:#c0392b;">Members</span>
                    <div class="stat-icon" style="background:#fdecea;color:#c0392b;"><ion-icon name="people"></ion-icon></div>
                    <p class="stat-label">Total Anggota</p>
                    <p class="stat-value">{{ $stats['total_siswa'] }}</p>
                    <span class="view-hint"><ion-icon name="arrow-forward"></ion-icon> Lihat detail</span>
                </a>

                <a href="{{ route('buku.edit.blade') }}" class="stat-card" style="--card-color:#0d6e6e;">
                    <span class="stat-badge" style="background:#e6f5f2;color:#0d6e6e;">Titles</span>
                    <div class="stat-icon" style="background:#e6f5f2;color:#0d6e6e;"><ion-icon name="book"></ion-icon></div>
                    <p class="stat-label">Judul Buku</p>
                    <p class="stat-value">{{ $stats['total_buku'] }}</p>
                    <span class="view-hint"><ion-icon name="arrow-forward"></ion-icon> Lihat detail</span>
                </a>

                <a href="{{ route('admin.stats.stok') }}" class="stat-card" style="--card-color:#c9a84c;">
                    <span class="stat-badge" style="background:#fdf6e3;color:#c9a84c;">Inventory</span>
                    <div class="stat-icon" style="background:#fdf6e3;color:#c9a84c;"><ion-icon name="layers"></ion-icon></div>
                    <p class="stat-label">Stok Tersedia</p>
                    <p class="stat-value">{{ $stats['total_stok'] }}</p>
                    <span class="view-hint"><ion-icon name="arrow-forward"></ion-icon> Lihat detail</span>
                </a>

                <a href="{{ route('admin.pinjaman.aktif') }}" class="stat-card" style="--card-color:#6d3fc0;">
                    <span class="stat-badge" style="background:#f0ebfa;color:#6d3fc0;">Active</span>
                    <div class="stat-icon" style="background:#f0ebfa;color:#6d3fc0;"><ion-icon name="swap-horizontal"></ion-icon></div>
                    <p class="stat-label">Pinjam Aktif</p>
                    <p class="stat-value">{{ $stats['pinjam_aktif'] }}</p>
                    <span class="view-hint"><ion-icon name="arrow-forward"></ion-icon> Lihat detail</span>
                </a>
            </div>

            @endif

            {{-- ═══════════════ SISWA ═══════════════ --}}
            @if(Auth::user()->role == 'siswa')

            <div class="search-wrap">
                <form action="{{ route('dashboard') }}" method="GET">
                    <ion-icon name="search" class="s-icon"></ion-icon>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Cari judul buku atau pengarang…">
                    <button type="submit" class="s-btn">Cari</button>
                </form>
            </div>

            <div class="section-rule">
                <span>{{ request('search') ? 'hasil pencarian: "'.request('search').'"' : 'koleksi buku' }}</span>
            </div>

            <div class="books-grid">
                @forelse($buku as $i => $b)
                <div class="book-card">
                    <div class="book-top">
                        <span class="book-num">#{{ str_pad($b->id_buku, 4, '0', STR_PAD_LEFT) }}</span>
                        @if($b->stok > 2)
                            <span class="book-stock-badge stock-ok">Stok: {{ $b->stok }}</span>
                        @elseif($b->stok > 0)
                            <span class="book-stock-badge stock-low">Stok: {{ $b->stok }}</span>
                        @else
                            <span class="book-stock-badge stock-none">Habis</span>
                        @endif
                    </div>
                    <h4 class="book-title">{{ $b->judul_buku }}</h4>
                    <p class="book-author">By {{ $b->pengarang }}</p>
                    <div class="book-meta">
                        <div class="meta-item">
                            <p class="meta-lbl">Penerbit</p>
                            <p class="meta-val" title="{{ $b->penerbit }}">{{ $b->penerbit }}</p>
                        </div>
                        <div class="meta-item">
                            <p class="meta-lbl">Tahun</p>
                            <p class="meta-val">{{ $b->tahun_terbit }}</p>
                        </div>
                    </div>

                    <form action="{{ route('peminjaman.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id_buku" value="{{ $b->id_buku }}">
                        @if($b->stok > 0)
                            <select name="durasi" class="durasi-select" required>
                                <option value="">Pilih durasi pinjam...</option>
                                <option value="1">1 Hari</option>
                                <option value="2">2 Hari</option>
                                <option value="3">3 Hari (Maksimal)</option>
                            </select>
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
                    <p class="empty-sub">{{ request('search') ? 'Tidak ada buku yang cocok dengan pencarian Anda.' : 'Koleksi buku belum tersedia saat ini.' }}</p>
                </div>
                @endforelse
            </div>

            @endif

        </div>
    </div>

    @push('scripts')
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    @endpush

</x-app-layout>