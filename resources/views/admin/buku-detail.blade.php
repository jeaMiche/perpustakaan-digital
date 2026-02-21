<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('dashboard') }}" class="back-btn">
                    <ion-icon name="arrow-back"></ion-icon>
                </a>
                <div>
                    <h2 class="header-title">Katalog Buku</h2>
                    <p class="header-sub">Total <span class="header-accent">{{ $data->count() }}</span> judul buku</p>
                </div>
            </div>
            <div class="hidden md:block">
                <div class="date-badge">{{ now()->format('l, d F Y') }}</div>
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
        .detail-page, .detail-page * { font-family:'DM Sans',sans-serif; }
        .detail-page { background:var(--paper); min-height:100vh; padding:3rem 0 5rem; }

        .header-title  { font-family:'DM Serif Display',serif; font-size:2rem; color:var(--ink); letter-spacing:-.02em; }
        .header-sub    { font-size:.8rem; color:var(--muted); margin-top:.2rem; font-weight:500; }
        .header-accent { color:var(--teal); font-weight:700; }
        .date-badge    { font-size:.75rem; font-weight:700; color:var(--ink); background:var(--cream); padding:.3rem .9rem; border-radius:99px; border:1px solid var(--sand); }

        .back-btn {
            width:2.5rem; height:2.5rem;
            border:1.5px solid var(--sand); border-radius:.75rem;
            display:flex; align-items:center; justify-content:center;
            color:var(--muted); font-size:1.1rem; text-decoration:none;
            transition:var(--trans);
        }
        .back-btn:hover { background:var(--ink); color:#fff; border-color:var(--ink); }

        /* ─── TOOLBAR ─── */
        .toolbar { display:flex; align-items:center; gap:1rem; margin-bottom:2rem; flex-wrap:wrap; }
        .search-box { flex:1; min-width:220px; position:relative; }
        .search-box input {
            width:100%; padding:.75rem 1rem .75rem 2.8rem;
            border:1.5px solid var(--sand); border-radius:.9rem;
            background:#fff; font-size:.85rem; color:var(--ink);
            font-family:'DM Sans',sans-serif; outline:none; transition:border-color .2s;
        }
        .search-box input:focus { border-color:var(--teal); }
        .search-box ion-icon { position:absolute; left:.9rem; top:50%; transform:translateY(-50%); color:var(--muted); font-size:1rem; pointer-events:none; }

        .filter-tabs { display:flex; gap:.5rem; }
        .filter-tab {
            font-size:.68rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em;
            padding:.4rem .9rem; border-radius:99px; border:1.5px solid var(--sand);
            background:#fff; color:var(--muted); cursor:pointer; transition:var(--trans);
        }
        .filter-tab:hover, .filter-tab.active { background:var(--ink); color:#fff; border-color:var(--ink); }
        .filter-tab.active-ok   { background:var(--teal); color:#fff; border-color:var(--teal); }
        .filter-tab.active-warn { background:var(--gold); color:#fff; border-color:var(--gold); }
        .filter-tab.active-bad  { background:var(--accent); color:#fff; border-color:var(--accent); }

        .count-chip { font-size:.72rem; font-weight:700; color:var(--muted); background:var(--cream); border:1px solid var(--sand); padding:.4rem .9rem; border-radius:99px; white-space:nowrap; }
        .count-chip span { color:var(--teal); }

        .section-rule { display:flex; align-items:center; gap:1rem; margin-bottom:2rem; }
        .section-rule span { font-family:'DM Serif Display',serif; font-size:.8rem; color:var(--muted); white-space:nowrap; font-style:italic; }
        .section-rule::before,.section-rule::after { content:''; flex:1; height:1px; background:var(--sand); }

        /* ─── TABLE ─── */
        .table-wrap { background:#fff; border:1px solid var(--sand); border-radius:var(--card-r); overflow:hidden; }
        .data-table { width:100%; border-collapse:collapse; }
        .data-table thead tr { background:var(--paper); }
        .data-table th {
            padding:.8rem 1.25rem; font-size:.6rem; font-weight:700; text-transform:uppercase;
            letter-spacing:.12em; color:var(--muted); text-align:left; border-bottom:1px solid var(--sand);
        }
        .data-table td { padding:.9rem 1.25rem; font-size:.83rem; color:var(--ink); border-bottom:1px solid var(--cream); vertical-align:middle; }
        .data-table tbody tr:hover td { background:var(--paper); }
        .data-table tbody tr { animation:fadeIn .3s ease both; }

        @keyframes fadeIn { from{opacity:0;transform:translateX(-6px)} to{opacity:1;transform:none} }
        .row-idx { font-family:'DM Serif Display',serif; font-style:italic; color:var(--muted); font-size:.75rem; }
        .book-title-cell { font-weight:700; }
        .book-author-cell { font-size:.72rem; color:var(--muted); margin-top:.15rem; }
        .chip { font-size:.6rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; padding:.25rem .75rem; border-radius:99px; white-space:nowrap; }
        .chip-ok   { background:#e6f5f2; color:#0d6e6e; border:1px solid #b8e0d9; }
        .chip-warn { background:#fdf6e3; color:#c9a84c; border:1px solid #f0dca0; }
        .chip-bad  { background:#fdecea; color:#c0392b; border:1px solid #f5c0bb; }

        @media(max-width:768px){
            .data-table th:nth-child(3), .data-table td:nth-child(3),
            .data-table th:nth-child(4), .data-table td:nth-child(4) { display:none; }
            .filter-tabs { display:none; }
        }
    </style>

    <div class="detail-page">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            <div class="section-rule"><span>semua buku</span></div>

            <div class="toolbar">
                <div class="search-box">
                    <ion-icon name="search-outline"></ion-icon>
                    <input type="text" id="search-input" placeholder="Cari judul, pengarang, atau penerbit…">
                </div>
                <div class="filter-tabs">
                    <button class="filter-tab active" data-filter="all">Semua</button>
                    <button class="filter-tab" data-filter="ok">Stok Oke</button>
                    <button class="filter-tab" data-filter="warn">Stok Sedikit</button>
                    <button class="filter-tab" data-filter="bad">Habis</button>
                </div>
                <div class="count-chip">Menampilkan <span id="visible-count">{{ $data->count() }}</span> dari {{ $data->count() }}</div>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Judul / Pengarang</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody id="buku-tbody">
                        @forelse($data as $i => $b)
                            @php
                                $stok = $b->stok;
                                $stockFilter = $stok > 5 ? 'ok' : ($stok > 0 ? 'warn' : 'bad');
                                $chipClass   = $stok > 5 ? 'chip-ok' : ($stok > 0 ? 'chip-warn' : 'chip-bad');
                                $stockLabel  = $stok > 0 ? $stok.' tersedia' : 'Habis';
                            @endphp
                            <tr data-search="{{ strtolower($b->judul_buku.' '.$b->pengarang.' '.($b->penerbit ?? '')) }}"
                                data-stock="{{ $stockFilter }}">
                                <td><span class="row-idx">#{{ str_pad($b->id_buku ?? $loop->iteration, 4, '0', STR_PAD_LEFT) }}</span></td>
                                <td>
                                    <div class="book-title-cell">{{ $b->judul_buku }}</div>
                                    <div class="book-author-cell">by {{ $b->pengarang }}</div>
                                </td>
                                <td>{{ $b->penerbit ?? '-' }}</td>
                                <td>{{ $b->tahun_terbit ?? '-' }}</td>
                                <td><span class="chip {{ $chipClass }}">{{ $stockLabel }}</span></td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="5">Belum ada buku dalam koleksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    @push('scripts')
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const rows     = document.querySelectorAll('#buku-tbody tr[data-search]');
            const counter  = document.getElementById('visible-count');
            const tabs     = document.querySelectorAll('.filter-tab');
            let activeFilter = 'all';
            let searchVal    = '';

            function applyFilters() {
                let visible = 0;
                rows.forEach(r => {
                    const matchSearch = r.dataset.search.includes(searchVal);
                    const matchFilter = activeFilter === 'all' || r.dataset.stock === activeFilter;
                    const show = matchSearch && matchFilter;
                    r.style.display = show ? '' : 'none';
                    if (show) visible++;
                });
                counter.textContent = visible;
            }

            document.getElementById('search-input').addEventListener('input', e => {
                searchVal = e.target.value.toLowerCase();
                applyFilters();
            });

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    tabs.forEach(t => t.className = 'filter-tab');
                    activeFilter = tab.dataset.filter;
                    const activeClass = { all:'active', ok:'active-ok', warn:'active-warn', bad:'active-bad' }[activeFilter];
                    tab.classList.add(activeClass);
                    applyFilters();
                });
            });
        });
    </script>
    @endpush
</x-app-layout>