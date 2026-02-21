<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="header-title">Riwayat Peminjaman</h2>
                <p class="header-sub">Daftar buku yang sedang atau pernah kamu pinjam</p>
            </div>
            <div class="hidden md:flex flex-col items-end gap-1">
                <div class="date-badge">{{ now()->format('l, d F Y') }}</div>
                <div class="status-dot"><span></span>Perpustakaan Aktif</div>
            </div>
        </div>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap');
        :root { --ink:#0f0e0d; --paper:#faf8f5; --cream:#f2ede5; --sand:#e8e0d4; --muted:#9b8f82; --accent:#c0392b; --teal:#0d6e6e; --gold:#c9a84c; --card-r:1.5rem; --trans:all .3s cubic-bezier(.4,0,.2,1); }
        .lib-page,.lib-page *{font-family:'DM Sans',sans-serif;box-sizing:border-box;}
        .lib-page{background:var(--paper);min-height:100vh;padding:3rem 0 5rem;}
        .header-title{font-family:'DM Serif Display',serif;font-size:2rem;color:var(--ink);letter-spacing:-.02em;}
        .header-sub{font-size:.8rem;color:var(--muted);margin-top:.2rem;font-weight:500;}
        .date-badge{font-size:.75rem;font-weight:700;color:var(--ink);background:var(--cream);padding:.3rem .9rem;border-radius:99px;border:1px solid var(--sand);}
        .status-dot{font-size:.65rem;font-weight:600;color:var(--teal);letter-spacing:.1em;text-transform:uppercase;display:flex;align-items:center;gap:.4rem;justify-content:flex-end;}
        .status-dot span{width:6px;height:6px;border-radius:50%;background:var(--teal);display:inline-block;animation:pulse 2s infinite;}
        @keyframes pulse{0%,100%{opacity:1}50%{opacity:.3}}
        .section-rule{display:flex;align-items:center;gap:1rem;margin-bottom:2rem;}
        .section-rule span{font-family:'DM Serif Display',serif;font-size:.8rem;color:var(--muted);white-space:nowrap;font-style:italic;}
        .section-rule::before,.section-rule::after{content:'';flex:1;height:1px;background:var(--sand);}
        .alert-banner{border-radius:.9rem;padding:1rem 1.5rem;font-size:.83rem;font-weight:500;display:flex;align-items:center;gap:.75rem;margin-bottom:1.75rem;}
        .alert-success{background:#e6f5f2;color:var(--teal);border:1px solid #b8e0d9;}
        .alert-error{background:#fdecea;color:var(--accent);border:1px solid #f5c0bb;}
        .alert-banner ion-icon{font-size:1.1rem;flex-shrink:0;}
        .table-card{background:#fff;border:1px solid var(--sand);border-radius:var(--card-r);overflow:hidden;box-shadow:0 4px 24px rgba(15,14,13,.04);}
        .book-table{width:100%;border-collapse:collapse;}
        .book-table thead{background:var(--cream);border-bottom:1px solid var(--sand);}
        .book-table thead th{padding:.9rem 1.25rem;font-size:.62rem;font-weight:700;text-transform:uppercase;letter-spacing:.12em;color:var(--muted);text-align:left;}
        .book-table tbody tr{border-bottom:1px solid var(--cream);transition:background .18s;}
        .book-table tbody tr:last-child{border-bottom:none;}
        .book-table tbody tr:hover{background:var(--paper);}
        .book-table td{padding:1rem 1.25rem;font-size:.85rem;color:var(--ink);vertical-align:middle;}
        .cell-title strong{display:block;font-weight:700;color:var(--ink);font-size:.9rem;}
        .cell-title span{font-size:.72rem;color:var(--muted);font-weight:500;}
        .badge-dipinjam{display:inline-flex;align-items:center;gap:.3rem;background:#fdf6e3;color:var(--gold);border:1px solid #f0dfa0;border-radius:99px;font-size:.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;padding:.3rem .8rem;}
        .badge-dipinjam::before{content:'';width:6px;height:6px;border-radius:50%;background:var(--gold);flex-shrink:0;animation:pulse 2s infinite;}
        .badge-selesai{display:inline-flex;align-items:center;gap:.3rem;background:#e6f5f2;color:var(--teal);border:1px solid #b8e0d9;border-radius:99px;font-size:.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;padding:.3rem .8rem;}
        .badge-selesai::before{content:'';width:6px;height:6px;border-radius:50%;background:var(--teal);flex-shrink:0;}
        .btn-return{display:inline-flex;align-items:center;gap:.35rem;background:#fdecea;color:var(--accent);border:1px solid #f5c0bb;border-radius:.65rem;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;padding:.5rem 1rem;cursor:pointer;transition:var(--trans);}
        .btn-return:hover{background:var(--accent);color:#fff;border-color:var(--accent);}
        .btn-return ion-icon{font-size:.9rem;}
        .empty-row td{text-align:center;padding:5rem 2rem;}
        .empty-icon{font-size:3.5rem;color:var(--sand);display:block;margin-bottom:1rem;}
        .empty-title{font-family:'DM Serif Display',serif;font-size:1.3rem;color:var(--ink);margin-bottom:.4rem;}
        .empty-sub{font-size:.83rem;color:var(--muted);}
    </style>

    <div class="lib-page">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            @if(session('success'))
            <div class="alert-banner alert-success"><ion-icon name="checkmark-circle"></ion-icon>{{ session('success') }}</div>
            @endif
            @if(session('error'))
            <div class="alert-banner alert-error"><ion-icon name="alert-circle"></ion-icon>{{ session('error') }}</div>
            @endif

            <div class="section-rule"><span>riwayat peminjaman</span></div>

            <div class="table-card">
                <div class="overflow-x-auto">
                    <table class="book-table">
                        <thead>
                            <tr>
                                <th style="width:2.5rem">#</th>
                                <th>Judul Buku</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjaman as $i => $p)
                            <tr>
                                <td style="color:var(--muted);font-size:.75rem;font-weight:600;">{{ $i + 1 }}</td>
                                <td class="cell-title">
                                    {{-- PERBAIKAN DI SINI: Null Safe Operator agar tidak error --}}
                                    <strong>{{ $p->buku?->judul_buku ?? 'Buku Tidak Ditemukan' }}</strong>
                                    
                                    @if($p->tgl_pinjam)
                                    <span>Dipinjam: {{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($p->status == 'dipinjam')
                                        <span class="badge-dipinjam">Dipinjam</span>
                                    @else
                                        <span class="badge-selesai">Selesai</span>
                                    @endif
                                </td>
                                <td>
                                    @if($p->status == 'dipinjam')
                                    <form action="{{ route('peminjaman.kembali', $p->id_peminjaman) }}" method="POST"
                                          onsubmit="return confirm('Kembalikan buku ini sekarang?')">
                                        @csrf
                                        <button type="submit" class="btn-return">
                                            <ion-icon name="return-down-back"></ion-icon>Kembalikan
                                        </button>
                                    </form>
                                    @else
                                        <span style="font-size:.75rem;color:var(--muted);font-style:italic;">—</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr class="empty-row">
                                <td colspan="4">
                                    <ion-icon name="book-outline" class="empty-icon"></ion-icon>
                                    <p class="empty-title">Belum Ada Peminjaman</p>
                                    <p class="empty-sub">Kamu belum pernah meminjam buku apapun.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    @endpush
</x-app-layout>