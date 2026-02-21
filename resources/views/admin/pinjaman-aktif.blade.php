<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('dashboard') }}" class="back-btn">
                    <ion-icon name="arrow-back"></ion-icon>
                </a>
                <div>
                    <h2 class="header-title">Peminjaman Aktif</h2>
                    <p class="header-sub">Total <span class="header-accent">{{ $data->count() }}</span> transaksi aktif</p>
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
            --ink:#0f0e0d; --paper:#faf8f5; --cream:#f2ede5; --sand:#e8e0d4;
            --muted:#9b8f82; --accent:#c0392b; --teal:#0d6e6e; --gold:#c9a84c;
            --purple:#6d3fc0; --card-r:1.5rem; --trans:all .3s cubic-bezier(.4,0,.2,1);
        }
        .detail-page, .detail-page * { font-family:'DM Sans',sans-serif; }
        .detail-page { background:var(--paper); min-height:100vh; padding:3rem 0 5rem; }
        .header-title { font-family:'DM Serif Display',serif; font-size:2rem; color:var(--ink); letter-spacing:-.02em; }
        .header-sub { font-size:.8rem; color:var(--muted); margin-top:.2rem; font-weight:500; }
        .header-accent { color:var(--purple); font-weight:700; }
        .date-badge { font-size:.75rem; font-weight:700; color:var(--ink); background:var(--cream); padding:.3rem .9rem; border-radius:99px; border:1px solid var(--sand); }
        .back-btn { width:2.5rem; height:2.5rem; border:1.5px solid var(--sand); border-radius:.75rem; display:flex; align-items:center; justify-content:center; color:var(--muted); font-size:1.1rem; text-decoration:none; transition:var(--trans); }
        .back-btn:hover { background:var(--ink); color:#fff; border-color:var(--ink); }
        .summary-strip { display:flex; gap:1rem; flex-wrap:wrap; margin-bottom:2rem; }
        .sum-card { flex:1; min-width:120px; background:#fff; border:1px solid var(--sand); border-radius:1.1rem; padding:1.1rem 1.25rem; }
        .sum-label { font-size:.6rem; font-weight:700; text-transform:uppercase; letter-spacing:.12em; color:var(--muted); margin-bottom:.3rem; }
        .sum-value { font-family:'DM Serif Display',serif; font-size:1.8rem; color:var(--ink); line-height:1; }
        .sum-value.red { color:var(--accent); }
        .sum-value.purple { color:var(--purple); }
        .sum-value.teal { color:var(--teal); }
        .sum-value.green { color:#16a34a; }
        .toolbar { display:flex; align-items:center; gap:1rem; margin-bottom:2rem; flex-wrap:wrap; }
        .search-box { flex:1; min-width:220px; position:relative; }
        .search-box input { width:100%; padding:.75rem 1rem .75rem 2.8rem; border:1.5px solid var(--sand); border-radius:.9rem; background:#fff; font-size:.85rem; color:var(--ink); font-family:'DM Sans',sans-serif; outline:none; transition:border-color .2s; }
        .search-box input:focus { border-color:var(--purple); }
        .search-box ion-icon { position:absolute; left:.9rem; top:50%; transform:translateY(-50%); color:var(--muted); font-size:1rem; pointer-events:none; }
        .filter-tabs { display:flex; gap:.5rem; }
        .filter-tab { font-size:.68rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; padding:.4rem .9rem; border-radius:99px; border:1.5px solid var(--sand); background:#fff; color:var(--muted); cursor:pointer; transition:var(--trans); }
        .filter-tab.active { background:var(--ink); color:#fff; border-color:var(--ink); }
        .filter-tab.active-late { background:var(--accent); color:#fff; border-color:var(--accent); }
        .filter-tab.active-ok { background:var(--teal); color:#fff; border-color:var(--teal); }
        .count-chip { font-size:.72rem; font-weight:700; color:var(--muted); background:var(--cream); border:1px solid var(--sand); padding:.4rem .9rem; border-radius:99px; white-space:nowrap; }
        .count-chip span { color:var(--purple); }
        .section-rule { display:flex; align-items:center; gap:1rem; margin-bottom:2rem; margin-top:2rem; }
        .section-rule span { font-family:'DM Serif Display',serif; font-size:.8rem; color:var(--muted); white-space:nowrap; font-style:italic; }
        .section-rule::before, .section-rule::after { content:''; flex:1; height:1px; background:var(--sand); }
        .table-wrap { background:#fff; border:1px solid var(--sand); border-radius:var(--card-r); overflow:hidden; }
        .data-table { width:100%; border-collapse:collapse; }
        .data-table thead tr { background:var(--paper); }
        .data-table th { padding:.8rem 1.25rem; font-size:.6rem; font-weight:700; text-transform:uppercase; letter-spacing:.12em; color:var(--muted); text-align:left; border-bottom:1px solid var(--sand); }
        .data-table td { padding:.9rem 1.25rem; font-size:.83rem; color:var(--ink); border-bottom:1px solid var(--cream); vertical-align:middle; }
        .data-table tbody tr:last-child td { border-bottom:none; }
        .data-table tbody tr:hover td { background:var(--paper); }
        .av { width:2.4rem; height:2.4rem; border-radius:.6rem; flex-shrink:0; display:flex; align-items:center; justify-content:center; font-family:'DM Serif Display',serif; font-size:.9rem; font-weight:700; }
        .av-red    { background:#fdecea; color:#c0392b; border:1.5px solid #f5c0bb; }
        .av-teal   { background:#e6f5f2; color:#0d6e6e; border:1.5px solid #b8e0d9; }
        .av-gold   { background:#fdf6e3; color:#c9a84c; border:1.5px solid #f0dca0; }
        .av-purple { background:#f0ebfa; color:#6d3fc0; border:1.5px solid #d4c4f5; }
        .chip { font-size:.6rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; padding:.25rem .75rem; border-radius:99px; white-space:nowrap; }
        .chip-ok       { background:#e6f5f2; color:#0d6e6e; border:1px solid #b8e0d9; }
        .chip-bad      { background:#fdecea; color:#c0392b; border:1px solid #f5c0bb; }
        .chip-returned { background:#f0fdf4; color:#16a34a; border:1px solid #bbf7d0; }
        .days-late { font-size:.7rem; color:var(--accent); font-weight:700; margin-top:.2rem; }
        .empty-row td { text-align:center; padding:4rem; color:var(--muted); font-size:.85rem; }
        @media(max-width:768px) {
            .data-table th:nth-child(4), .data-table td:nth-child(4) { display:none; }
            .filter-tabs { display:none; }
            .summary-strip { grid-template-columns:1fr 1fr; display:grid; }
        }
    </style>

    <div class="detail-page">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            @php
                $today      = \Carbon\Carbon::today();
                $totalAktif = $data->count();
                $terlambat  = $data->filter(fn($p) =>
                    $p->tgl_kembali &&
                    \Carbon\Carbon::parse($p->tgl_kembali)->startOfDay()->lt($today)
                )->count();
                $tepatWaktu  = $totalAktif - $terlambat;
                $totalKembali = $riwayat->count();
            @endphp

            <div class="summary-strip">
                <div class="sum-card">
                    <p class="sum-label">Total Aktif</p>
                    <p class="sum-value purple">{{ $totalAktif }}</p>
                </div>
                <div class="sum-card">
                    <p class="sum-label">Belum Terlambat</p>
                    <p class="sum-value teal">{{ $tepatWaktu }}</p>
                </div>
                <div class="sum-card">
                    <p class="sum-label">Terlambat</p>
                    <p class="sum-value red">{{ $terlambat }}</p>
                </div>
                <div class="sum-card">
                    <p class="sum-label">Sudah Dikembalikan</p>
                    <p class="sum-value green">{{ $totalKembali }}</p>
                </div>
            </div>

            {{-- ─── ACTIVE LOANS ─── --}}
            <div class="section-rule"><span>peminjaman aktif</span></div>

            <div class="toolbar">
                <div class="search-box">
                    <ion-icon name="search-outline"></ion-icon>
                    <input type="text" id="search-input" placeholder="Cari nama siswa atau judul buku…">
                </div>
                <div class="filter-tabs">
                    <button class="filter-tab active" data-filter="all">Semua</button>
                    <button class="filter-tab" data-filter="ok">Tepat Waktu</button>
                    <button class="filter-tab" data-filter="late">Terlambat</button>
                </div>
                <div class="count-chip">Menampilkan <span id="visible-count">{{ $data->count() }}</span> dari {{ $data->count() }}</div>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Siswa</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="pinjaman-tbody">
                        @forelse($data as $i => $p)
                        @php
                            $avColors  = ['av-red','av-teal','av-gold','av-purple'];
                            $av        = $avColors[$i % 4];
                            $namaAwal  = strtoupper(substr($p->siswa->nama_lengkap ?? $p->siswa->username ?? '?', 0, 1));
                            $isLate    = $p->tgl_kembali && \Carbon\Carbon::parse($p->tgl_kembali)->startOfDay()->lt($today);
                            $daysLate  = $isLate ? (int) \Carbon\Carbon::parse($p->tgl_kembali)->startOfDay()->diffInDays($today) : 0;
                            $statusKey = $isLate ? 'late' : 'ok';
                        @endphp
                        <tr data-search="{{ strtolower(($p->siswa->nama_lengkap ?? $p->siswa->username ?? '').' '.($p->buku->judul_buku ?? '')) }}"
                            data-status="{{ $statusKey }}">
                            <td>{{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div style="display:flex;align-items:center;gap:.8rem;">
                                    <div class="av {{ $av }}">{{ $namaAwal }}</div>
                                    <div>
                                        <div style="font-weight:600;">{{ $p->siswa->nama_lengkap ?? $p->siswa->username ?? '-' }}</div>
                                        <div style="font-size:.7rem;color:var(--muted);">@ {{ $p->siswa->username ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-weight:600;">{{ $p->buku->judul_buku ?? '-' }}</td>
                            <td style="font-size:.78rem;">
                                {{ $p->tgl_pinjam ? \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') : '-' }}
                            </td>
                            <td style="font-size:.78rem;">
                                {{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('d M Y') : '-' }}
                                @if($isLate)
                                    <div class="days-late">{{ $daysLate }} hari terlambat</div>
                                @endif
                            </td>
                            <td>
                                @if($isLate)
                                    <span class="chip chip-bad">Terlambat</span>
                                @else
                                    <span class="chip chip-ok">Belum Terlambat</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr class="empty-row">
                            <td colspan="6">Tidak ada peminjaman aktif saat ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ─── RETURN HISTORY ─── --}}
            <div class="section-rule"><span>riwayat pengembalian</span></div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Siswa</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Dikembalikan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat as $i => $p)
                        @php
                            $avColors = ['av-red','av-teal','av-gold','av-purple'];
                            $av       = $avColors[$i % 4];
                            $namaAwal = strtoupper(substr($p->siswa->nama_lengkap ?? $p->siswa->username ?? '?', 0, 1));
                        @endphp
                        <tr>
                            <td>{{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div style="display:flex;align-items:center;gap:.8rem;">
                                    <div class="av {{ $av }}">{{ $namaAwal }}</div>
                                    <div>
                                        <div style="font-weight:600;">{{ $p->siswa->nama_lengkap ?? $p->siswa->username ?? '-' }}</div>
                                        <div style="font-size:.7rem;color:var(--muted);">@ {{ $p->siswa->username ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-weight:600;">{{ $p->buku->judul_buku ?? '-' }}</td>
                            <td style="font-size:.78rem;">
                                {{ $p->tgl_pinjam ? \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') : '-' }}
                            </td>
                            <td style="font-size:.78rem;">
                                {{ $p->updated_at ? \Carbon\Carbon::parse($p->updated_at)->format('d M Y') : '-' }}
                            </td>
                            <td>
                                <span class="chip chip-returned">Dikembalikan</span>
                            </td>
                        </tr>
                        @empty
                        <tr class="empty-row">
                            <td colspan="6">Belum ada buku yang dikembalikan.</td>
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
            const rows    = document.querySelectorAll('#pinjaman-tbody tr[data-search]');
            const counter = document.getElementById('visible-count');
            const tabs    = document.querySelectorAll('.filter-tab');
            let activeFilter = 'all';
            let searchVal    = '';

            function applyFilters() {
                let visible = 0;
                rows.forEach(r => {
                    const matchSearch = r.dataset.search.includes(searchVal);
                    const matchFilter = activeFilter === 'all' || r.dataset.status === activeFilter;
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
                    const cls = { all:'active', ok:'active-ok', late:'active-late' }[activeFilter];
                    tab.classList.add(cls);
                    applyFilters();
                });
            });
        });
    </script>
    @endpush
</x-app-layout>