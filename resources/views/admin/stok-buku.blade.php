<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="header-title">Laporan Stok Buku</h2>
                <p class="header-sub">Total ketersediaan fisik buku di perpustakaan</p>
            </div>
            <a href="{{ route('dashboard') }}" class="back-btn">
                <ion-icon name="grid-outline"></ion-icon> Dashboard
            </a>
        </div>
    </x-slot>

    <style>
        :root {
            --ink: #0f0e0d; --paper: #faf8f5; --sand: #e8e0d4;
            --muted: #9b8f82; --teal: #0d6e6e; --accent: #c0392b;
        }
        .lib-page { background: var(--paper); min-height: 100vh; padding: 2rem 0; font-family: 'DM Sans', sans-serif; }
        .header-title { font-family: 'DM Serif Display', serif; font-size: 1.8rem; color: var(--ink); }
        
        .back-btn {
            background: #fff; color: var(--ink); border: 1px solid var(--sand);
            padding: .6rem 1.2rem; border-radius: .8rem; font-size: .75rem; 
            font-weight: 700; display: flex; align-items: center; gap: .5rem; text-decoration: none;
        }

        .stok-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem; margin-top: 2rem; }
        .stok-card {
            background: #fff; border: 1px solid var(--sand); border-radius: 1.2rem;
            padding: 1.5rem; display: flex; align-items: center; justify-content: space-between;
            transition: all .3s ease;
        }
        .stok-card:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.03); }
        
        .buku-info h4 { font-family: 'DM Serif Display', serif; font-size: 1.1rem; color: var(--ink); margin: 0; }
        .buku-info p { font-size: .75rem; color: var(--muted); margin: 0.2rem 0 0; }
        
        .stok-badge {
            background: var(--paper); border: 2px solid var(--sand);
            min-width: 3.5rem; height: 3.5rem; border-radius: 1rem;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
        }
        .stok-count { font-weight: 800; font-size: 1.2rem; color: var(--ink); line-height: 1; }
        .stok-label { font-size: 0.5rem; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted); }

        /* Kondisi stok tipis */
        .low-stok { border-color: #f5c0bb; background: #fdecea; }
        .low-stok .stok-count { color: var(--accent); }
    </style>

    <div class="lib-page">
        <div class="max-w-7xl mx-auto px-6">
            
            <div class="stok-grid">
                @foreach($buku as $b)
                <div class="stok-card {{ $b->stok <= 5 ? 'low-stok' : '' }}">
                    <div class="buku-info">
                        <h4>{{ $b->judul_buku }}</h4>
                        <p>{{ $b->pengarang }}</p>
                    </div>
                    <div class="stok-badge">
                        <span class="stok-count">{{ $b->stok }}</span>
                        <span class="stok-label">Unit</span>
                    </div>
                </div>
                @endforeach
            </div>

        </div>
    </div>
</x-app-layout>