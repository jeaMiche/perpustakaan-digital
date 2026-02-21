<nav x-data="{ open: false }" class="lib-nav">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap');
        :root { --ink:#0f0e0d; --paper:#faf8f5; --cream:#f2ede5; --sand:#e8e0d4; --muted:#9b8f82; --accent:#c0392b; --teal:#0d6e6e; --trans:all .25s cubic-bezier(.4,0,.2,1); }
        .lib-nav { background:#fff; border-bottom:1px solid var(--sand); font-family:'DM Sans',sans-serif; position:sticky; top:0; z-index:50; }
        .nav-inner { max-width:80rem; margin:0 auto; padding:0 1.5rem; display:flex; align-items:center; justify-content:space-between; height:4rem; }
        .nav-left { display:flex; align-items:center; gap:2.5rem; }
        .nav-logo { font-family:'DM Serif Display',serif; font-size:1.3rem; color:var(--ink); text-decoration:none; letter-spacing:-.02em; display:flex; align-items:center; gap:.5rem; flex-shrink:0; }
        .nav-links { display:none; align-items:center; gap:.25rem; }
        @media(min-width:640px){.nav-links{display:flex;}}
        .nav-link { font-size:.72rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--muted); text-decoration:none; padding:.45rem .85rem; border-radius:.6rem; transition:var(--trans); display:flex; align-items:center; gap:.35rem; }
        .nav-link:hover { background:var(--cream); color:var(--ink); }
        .nav-link.active { background:var(--ink); color:#fff; }
        .nav-link ion-icon { font-size:.9rem; }
        .nav-right { display:flex; align-items:center; gap:1rem; }
        .role-badge { font-size:.6rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; padding:.2rem .65rem; border-radius:99px; display:none; }
        @media(min-width:640px){.role-badge{display:inline-block;}}
        .role-admin { background:#fdecea; color:var(--accent); border:1px solid #f5c0bb; }
        .role-siswa { background:#e6f5f2; color:var(--teal); border:1px solid #b8e0d9; }
        .nav-user-btn { display:none; align-items:center; gap:.6rem; background:var(--cream); border:1px solid var(--sand); border-radius:.75rem; padding:.45rem .85rem .45rem .6rem; cursor:pointer; transition:var(--trans); font-family:'DM Sans',sans-serif; }
        @media(min-width:640px){.nav-user-btn{display:flex;}}
        .nav-user-btn:hover { background:var(--sand); }
        .nav-user-avatar { width:1.75rem; height:1.75rem; border-radius:.5rem; background:var(--ink); color:#fff; display:flex; align-items:center; justify-content:center; font-size:.7rem; font-weight:700; text-transform:uppercase; flex-shrink:0; }
        .nav-user-name { font-size:.78rem; font-weight:600; color:var(--ink); }
        .nav-user-chevron { color:var(--muted); font-size:.85rem; }
        .nav-hamburger { display:flex; align-items:center; justify-content:center; width:2.25rem; height:2.25rem; border-radius:.6rem; border:1px solid var(--sand); background:transparent; cursor:pointer; color:var(--muted); transition:var(--trans); }
        .nav-hamburger:hover { background:var(--cream); color:var(--ink); }
        @media(min-width:640px){.nav-hamburger{display:none;}}
        .nav-mobile { border-top:1px solid var(--cream); background:#fff; padding:1rem 1.5rem 1.5rem; }
        .mob-section-label { font-size:.6rem; font-weight:700; text-transform:uppercase; letter-spacing:.12em; color:var(--muted); margin-bottom:.5rem; margin-top:1rem; }
        .mob-section-label:first-child { margin-top:0; }
        .mob-nav-link { display:flex; align-items:center; gap:.6rem; font-size:.82rem; font-weight:600; color:var(--ink); text-decoration:none; padding:.65rem .75rem; border-radius:.65rem; transition:var(--trans); }
        .mob-nav-link:hover { background:var(--cream); }
        .mob-nav-link.active { background:var(--ink); color:#fff; }
        .mob-nav-link ion-icon { font-size:1rem; }
        .mob-divider { height:1px; background:var(--cream); margin:1rem 0; }
        .mob-user-info { display:flex; align-items:center; gap:.75rem; margin-bottom:1rem; }
        .mob-avatar { width:2.5rem; height:2.5rem; border-radius:.75rem; background:var(--ink); color:#fff; display:flex; align-items:center; justify-content:center; font-size:.85rem; font-weight:700; text-transform:uppercase; flex-shrink:0; }
        .mob-user-name { font-size:.9rem; font-weight:700; color:var(--ink); }
        .mob-user-email { font-size:.75rem; color:var(--muted); }
        .mob-action-link { display:flex; align-items:center; gap:.6rem; font-size:.8rem; font-weight:600; color:var(--muted); text-decoration:none; padding:.6rem .75rem; border-radius:.65rem; transition:var(--trans); width:100%; background:transparent; border:none; cursor:pointer; font-family:'DM Sans',sans-serif; text-align:left; }
        .mob-action-link:hover { background:var(--cream); color:var(--ink); }
        .mob-action-link.logout:hover { background:#fdecea; color:var(--accent); }
        .mob-action-link ion-icon { font-size:1rem; }
    </style>

    <div class="nav-inner">
        <div class="nav-left">
            <a href="{{ route('dashboard') }}" class="nav-logo">
                Perpustakaan
            </a>
            <div class="nav-links">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <ion-icon name="home"></ion-icon>Dashboard
                </a>
                @if(Auth::user()->role == 'admin')
                <a href="{{ route('buku.index') }}" class="nav-link {{ request()->routeIs('buku.*') ? 'active' : '' }}">
                    <ion-icon name="book"></ion-icon>Kelola Buku
                </a>
                @endif
                @if(Auth::user()->role == 'siswa')
                <a href="{{ route('peminjaman.history') }}" class="nav-link {{ request()->routeIs('peminjaman.history') ? 'active' : '' }}">
                    <ion-icon name="time"></ion-icon>Riwayat Pinjam
                </a>
                @endif
            </div>
        </div>

        <div class="nav-right">
            @if(Auth::user()->role == 'admin')
                <span class="role-badge role-admin">Admin</span>
            @else
                <span class="role-badge role-siswa">Siswa</span>
            @endif

            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button class="nav-user-btn">
                        <div class="nav-user-avatar">{{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 2)) }}</div>
                        <span class="nav-user-name">{{ Auth::user()->nama_lengkap }}</span>
                        <ion-icon name="chevron-down" class="nav-user-chevron"></ion-icon>
                    </button>
                </x-slot>
                <x-slot name="content">
                    <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log Out') }}</x-dropdown-link>
                    </form>
                </x-slot>
            </x-dropdown>

            <button @click="open = ! open" class="nav-hamburger">
                <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden nav-mobile">
        <div class="mob-user-info">
            <div class="mob-avatar">{{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 2)) }}</div>
            <div>
                <p class="mob-user-name">{{ Auth::user()->nama_lengkap }}</p>
                <p class="mob-user-email">{{ Auth::user()->username }}</p>
            </div>
        </div>
        <div class="mob-divider"></div>
        <p class="mob-section-label">Navigasi</p>
        <a href="{{ route('dashboard') }}" class="mob-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <ion-icon name="home"></ion-icon> Dashboard
        </a>
        @if(Auth::user()->role == 'admin')
        <a href="{{ route('buku.index') }}" class="mob-nav-link {{ request()->routeIs('buku.*') ? 'active' : '' }}">
            <ion-icon name="book"></ion-icon> Kelola Buku
        </a>
        @endif
        @if(Auth::user()->role == 'siswa')
        <a href="{{ route('peminjaman.history') }}" class="mob-nav-link {{ request()->routeIs('peminjaman.history') ? 'active' : '' }}">
            <ion-icon name="time"></ion-icon> Riwayat Pinjam
        </a>
        @endif
        <div class="mob-divider"></div>
        <p class="mob-section-label">Akun</p>
        <a href="{{ route('profile.edit') }}" class="mob-action-link">
            <ion-icon name="person-circle"></ion-icon> Profile
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="mob-action-link logout">
                <ion-icon name="log-out"></ion-icon> Log Out
            </button>
        </form>
    </div>

</nav>