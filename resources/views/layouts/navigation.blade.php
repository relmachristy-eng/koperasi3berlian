<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">

        {{-- Brand --}}
        <a class="navbar-brand" href="{{ route(Auth::user()->role . '.dashboard') }}">
            <div class="brand-icon">
                <i class="fas fa-handshake"></i>
            </div>
            <div class="brand-text-wrap">
                <span>Koperasi <strong>Tiga Berlian</strong></span>
                <span class="brand-sub">Simpan &amp; Pinjam</span>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            {{-- Admin Nav --}}
            @if(Auth::user()->role === 'admin')
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                           href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-tachometer-alt nav-icon"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.anggota.*') ? 'active' : '' }}"
                           href="{{ route('admin.anggota.index') }}">
                            <i class="fas fa-users nav-icon"></i> Anggota
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.simpanan.*') ? 'active' : '' }}"
                           href="{{ route('admin.simpanan.index') }}">
                            <i class="fas fa-piggy-bank nav-icon"></i> Simpanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.pinjaman.*') ? 'active' : '' }}"
                           href="{{ route('admin.pinjaman.index') }}">
                            <i class="fas fa-money-bill nav-icon"></i> Pinjaman
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}"
                           href="{{ route('admin.transaksi.index') }}">
                            <i class="fas fa-exchange-alt nav-icon"></i> Transaksi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.resort.*') ? 'active' : '' }}"
                           href="{{ route('admin.resort.index') }}">
                            <i class="fas fa-map-marked-alt nav-icon"></i> Resort
                        </a>
                    </li>
                </ul>

            {{-- Anggota Nav --}}
            @else
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('anggota.dashboard') ? 'active' : '' }}"
                           href="{{ route('anggota.dashboard') }}">
                            <i class="fas fa-tachometer-alt nav-icon"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('anggota.simpanan.*') ? 'active' : '' }}"
                           href="{{ route('anggota.simpanan.index') }}">
                            <i class="fas fa-piggy-bank nav-icon"></i> Simpanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('anggota.pinjaman.*') ? 'active' : '' }}"
                           href="{{ route('anggota.pinjaman.index') }}">
                            <i class="fas fa-money-bill nav-icon"></i> Pinjaman
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('anggota.transaksi.*') ? 'active' : '' }}"
                           href="{{ route('anggota.transaksi.index') }}">
                            <i class="fas fa-history nav-icon"></i> Transaksi
                        </a>
                    </li>
                </ul>
            @endif

            {{-- User Dropdown --}}
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle user-toggle d-flex align-items-center gap-2"
                       href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                        <span class="user-avatar">
                            <i class="fas fa-user"></i>
                        </span>
                        <span class="user-name">{{ Auth::user()->name }}</span>
                        <span class="user-role-badge">
                            {{ Auth::user()->role === 'admin' ? 'Admin' : 'Anggota' }}
                        </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end nav-dropdown">
                        <li class="dropdown-user-info">
                            <div class="dropdown-user-name">{{ Auth::user()->name }}</div>
                            <div class="dropdown-user-email">{{ Auth::user()->email }}</div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="fas fa-user-edit me-2 item-icon"></i>
                                Edit Profil
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item logout-item">
                                    <i class="fas fa-sign-out-alt me-2"></i>
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>

        </div>
    </div>
</nav>

<style>
    /* ── Navbar base ── */
    .navbar {
        background: var(--white-pure) !important;
        border-bottom: 1px solid var(--neutral-200) !important;
        box-shadow: 0 2px 16px rgba(192,57,43,0.1), 0 1px 0 rgba(192,57,43,0.08) !important;
        padding: 0.55rem 1.5rem !important;
    }

    /* ── Brand ── */
    .navbar-brand {
        font-family: 'Playfair Display', serif !important;
        font-size: 1.2rem !important;
        font-weight: 700 !important;
        color: var(--red-primary) !important;
        letter-spacing: 0.01em;
        display: flex;
        align-items: center;
        gap: 0.65rem;
        text-decoration: none;
    }

    .navbar-brand strong {
        color: var(--red-deep);
    }

    .brand-icon {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, var(--red-primary), var(--red-deep));
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 0.95rem;
        box-shadow: 0 2px 10px rgba(192,57,43,0.35);
        flex-shrink: 0;
    }

    .brand-text-wrap {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .brand-sub {
        font-family: 'DM Sans', sans-serif !important;
        font-size: 0.62rem !important;
        font-weight: 500 !important;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--text-muted) !important;
        margin-top: 1px;
    }

    /* ── Nav links ── */
    .navbar .nav-link {
        color: var(--text-secondary) !important;
        font-size: 0.775rem !important;
        font-weight: 500 !important;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        padding: 0.55rem 0.9rem !important;
        border-radius: 7px;
        position: relative;
        transition: color 0.2s ease, background 0.2s ease;
    }

    .navbar .nav-link .nav-icon {
        font-size: 0.75rem;
        margin-right: 5px;
        opacity: 0.75;
        transition: opacity 0.2s ease;
    }

    .navbar .nav-link::after {
        content: '';
        position: absolute;
        bottom: 3px;
        left: 0.9rem;
        right: 0.9rem;
        height: 2px;
        background: var(--red-primary);
        border-radius: 2px;
        transform: scaleX(0);
        transition: transform 0.25s ease;
    }

    .navbar .nav-link:hover {
        color: var(--red-primary) !important;
        background: var(--red-pale);
    }

    .navbar .nav-link:hover .nav-icon { opacity: 1; }

    .navbar .nav-link.active {
        color: var(--red-primary) !important;
        background: var(--red-pale);
        font-weight: 600 !important;
    }

    .navbar .nav-link:hover::after,
    .navbar .nav-link.active::after {
        transform: scaleX(1);
    }

    /* ── User toggle ── */
    .user-toggle {
        text-transform: none !important;
        letter-spacing: 0 !important;
        padding: 0.4rem 0.75rem !important;
        border-radius: 50px !important;
        border: 1px solid var(--neutral-200) !important;
        transition: all 0.2s ease !important;
    }

    .user-toggle:hover {
        background: var(--red-pale) !important;
        border-color: var(--red-muted) !important;
    }

    .user-toggle::after { display: none !important; } /* hide underline */

    .user-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--red-primary), var(--red-deep));
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 0.7rem;
        flex-shrink: 0;
    }

    .user-name {
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--text-primary);
        max-width: 130px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .user-role-badge {
        font-size: 0.62rem;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        background: var(--red-pale);
        color: var(--red-primary);
        border: 1px solid rgba(192,57,43,0.2);
        border-radius: 20px;
        padding: 0.15em 0.6em;
    }

    /* Bootstrap caret */
    .user-toggle.dropdown-toggle::after {
        display: inline-block !important;
        margin-left: 4px;
        border-top-color: var(--text-muted);
        transform: scaleX(0); /* re-enable but hide underline trick */
    }

    /* ── Dropdown ── */
    .nav-dropdown {
        background: var(--white-pure) !important;
        border: 1px solid var(--neutral-200) !important;
        border-top: 2px solid var(--red-primary) !important;
        border-radius: 10px !important;
        box-shadow: 0 8px 28px rgba(192,57,43,0.12), 0 2px 8px rgba(0,0,0,0.07) !important;
        min-width: 210px;
        padding: 0.3rem 0 !important;
        margin-top: 6px !important;
    }

    .dropdown-user-info {
        padding: 0.7rem 1.1rem 0.55rem;
    }

    .dropdown-user-name {
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--text-primary);
    }

    .dropdown-user-email {
        font-size: 0.72rem;
        color: var(--text-muted);
        margin-top: 1px;
    }

    .dropdown-divider {
        border-color: var(--neutral-200) !important;
        margin: 0.25rem 0 !important;
    }

    .nav-dropdown .dropdown-item {
        font-size: 0.82rem;
        color: var(--text-secondary);
        padding: 0.55rem 1.1rem;
        transition: all 0.15s ease;
        display: flex;
        align-items: center;
    }

    .nav-dropdown .dropdown-item .item-icon {
        color: var(--red-primary);
        width: 15px;
    }

    .nav-dropdown .dropdown-item:hover {
        background: var(--red-pale) !important;
        color: var(--red-primary) !important;
    }

    .logout-item {
        background: none;
        border: none;
        width: 100%;
        text-align: left;
        color: var(--red-primary) !important;
        font-weight: 500;
    }

    .logout-item:hover {
        background: var(--red-pale) !important;
    }

    .logout-item i {
        color: var(--red-primary);
        opacity: 0.8;
        width: 15px;
    }

    /* ── Toggler ── */
    .navbar-toggler {
        border-color: var(--red-primary) !important;
        padding: 0.3rem 0.6rem;
    }

    .navbar-toggler-icon {
        filter: invert(28%) sepia(60%) saturate(800%) hue-rotate(340deg) !important;
    }

    /* ── Responsive ── */
    @media (max-width: 991px) {
        .navbar-collapse {
            background: var(--white-pure);
            border-top: 1px solid var(--neutral-200);
            padding: 0.75rem 0;
            margin-top: 0.5rem;
        }

        .navbar .nav-link {
            padding: 0.6rem 1rem !important;
            border-radius: 7px;
        }

        .user-toggle {
            border: none !important;
            border-radius: 7px !important;
        }

        .user-role-badge { display: none; }
    }
</style>