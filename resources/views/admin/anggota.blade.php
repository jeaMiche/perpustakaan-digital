<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('dashboard') }}" class="back-btn">
                    <ion-icon name="arrow-back"></ion-icon>
                </a>
                <div>
                    <h2 class="header-title">Daftar Anggota</h2>
                    <p class="header-sub">Total <span class="header-accent">{{ $data->count() }}</span> anggota terdaftar</p>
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
            --ink: #0f0e0d;
            --paper: #faf8f5;
            --cream: #f2ede5;
            --sand: #e8e0d4;
            --muted: #9b8f82;
            --accent: #c0392b;
            --teal: #0d6e6e;
            --gold: #c9a84c;
            --purple: #6d3fc0;
            --card-r: 1.5rem;
            --trans: all .3s cubic-bezier(.4, 0, .2, 1);
        }

        .detail-page,
        .detail-page * {
            font-family: 'DM Sans', sans-serif;
            box-sizing: border-box;
        }

        .detail-page {
            background: var(--paper);
            min-height: 100vh;
            padding: 3rem 0 5rem;
        }

        .header-title {
            font-family: 'DM Serif Display', serif;
            font-size: 2rem;
            color: var(--ink);
            letter-spacing: -.02em;
        }

        .header-sub {
            font-size: .8rem;
            color: var(--muted);
            margin-top: .2rem;
            font-weight: 500;
        }

        .header-accent {
            color: var(--purple);
            font-weight: 700;
        }

        .date-badge {
            font-size: .75rem;
            font-weight: 700;
            color: var(--ink);
            background: var(--cream);
            padding: .3rem .9rem;
            border-radius: 99px;
            border: 1px solid var(--sand);
        }

        .back-btn {
            width: 2.5rem;
            height: 2.5rem;
            border: 1.5px solid var(--sand);
            border-radius: .75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            font-size: 1.1rem;
            text-decoration: none;
            transition: var(--trans);
        }

        .back-btn:hover {
            background: var(--ink);
            color: #fff;
            border-color: var(--ink);
        }

        .summary-strip {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }

        .sum-card {
            flex: 1;
            min-width: 120px;
            background: #fff;
            border: 1px solid var(--sand);
            border-radius: 1.1rem;
            padding: 1.1rem 1.25rem;
        }

        .sum-label {
            font-size: .6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--muted);
            margin-bottom: .3rem;
        }

        .sum-value {
            font-family: 'DM Serif Display', serif;
            font-size: 1.8rem;
            color: var(--ink);
            line-height: 1;
        }

        .sum-value.purple {
            color: var(--purple);
        }

        .toolbar {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 220px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: .75rem 1rem .75rem 2.8rem;
            border: 1.5px solid var(--sand);
            border-radius: .9rem;
            background: #fff;
            font-size: .85rem;
            color: var(--ink);
            outline: none;
            transition: border-color .2s;
        }

        .search-box input:focus {
            border-color: var(--purple);
        }

        .search-box ion-icon {
            position: absolute;
            left: .9rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 1rem;
            pointer-events: none;
        }

        .table-wrap {
            background: #fff;
            border: 1px solid var(--sand);
            border-radius: var(--card-r);
            overflow: hidden;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table thead tr {
            background: var(--paper);
        }

        .data-table th {
            padding: .8rem 1.25rem;
            font-size: .6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--muted);
            text-align: left;
            border-bottom: 1px solid var(--sand);
        }

        .data-table td {
            padding: .9rem 1.25rem;
            font-size: .83rem;
            color: var(--ink);
            border-bottom: 1px solid var(--cream);
            vertical-align: middle;
        }

        .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        .data-table tbody tr:hover td {
            background: var(--paper);
        }

        .av {
            width: 2.4rem;
            height: 2.4rem;
            border-radius: .6rem;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'DM Serif Display', serif;
            font-size: .9rem;
            font-weight: 700;
        }

        .av-red {
            background: #fdecea;
            color: #c0392b;
            border: 1.5px solid #f5c0bb;
        }

        .av-teal {
            background: #e6f5f2;
            color: #0d6e6e;
            border: 1.5px solid #b8e0d9;
        }

        .av-gold {
            background: #fdf6e3;
            color: #c9a84c;
            border: 1.5px solid #f0dca0;
        }

        .av-purple {
            background: #f0ebfa;
            color: #6d3fc0;
            border: 1.5px solid #d4c4f5;
        }

        .name-cell {
            display: flex;
            align-items: center;
            gap: .8rem;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            font-size: .7rem;
            font-weight: 700;
            padding: .3rem .75rem;
            border-radius: 99px;
        }

        .badge-aktif {
            background: #e6f5f2;
            color: #0d6e6e;
            border: 1px solid #b8e0d9;
        }

        .badge-nonaktif {
            background: #fdecea;
            color: #c0392b;
            border: 1px solid #f5c0bb;
        }

        .empty-state {
            text-align: center;
            padding: 4rem;
            color: var(--muted);
        }
    </style>

    <div class="detail-page">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            <div class="summary-strip">
                <div class="sum-card">
                    <p class="sum-label">Total Anggota</p>
                    <p class="sum-value purple">{{ $data->count() }}</p>
                </div>
            </div>

            <div class="toolbar">
                <div class="search-box">
                    <ion-icon name="search-outline"></ion-icon>
                    <input type="text" id="search-input" placeholder="Cari nama atau username...">
                </div>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Anggota</th>
                            <th>Username</th>
                            <th>Terdaftar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="anggota-tbody">
                        @forelse($data as $i => $a)
                        @php
                        $avColors = ['av-red','av-teal','av-gold','av-purple'];
                        $av = $avColors[$i % 4];
                        $namaField = $a->nama_lengkap ?? 'N/A';
                        $namaAwal = strtoupper(substr($namaField, 0, 1));
                        @endphp
                        <tr data-search="{{ strtolower($namaField . ' ' . $a->username) }}">
                            <td style="color:var(--muted); font-size:.8rem;">{{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="name-cell">
                                    <div class="av {{ $av }}">{{ $namaAwal }}</div>
                                    <span style="font-weight:600;">{{ $namaField }}</span>
                                </div>
                            </td>
                            <td>{{ $a->username }}</td>
                            <td style="color:var(--muted); font-size:.8rem;">
                                {{ $a->created_at ? $a->created_at->format('d M Y') : '-' }}
                            </td>
                            <td>
                                @if($a->status === 'aktif')
                                <span class="badge badge-aktif">
                                    <ion-icon name="checkmark-circle-outline"></ion-icon> Aktif
                                </span>
                                @else
                                <span class="badge badge-nonaktif">
                                    <ion-icon name="close-circle-outline"></ion-icon> Nonaktif
                                </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="empty-state">Tidak ada data anggota.</td>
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
            const rows = document.querySelectorAll('#anggota-tbody tr[data-search]');
            const searchInput = document.getElementById('search-input');
            searchInput.addEventListener('input', e => {
                const val = e.target.value.toLowerCase();
                rows.forEach(r => {
                    r.style.display = r.dataset.search.includes(val) ? '' : 'none';
                });
            });
        });
    </script>
    @endpush
</x-app-layout>