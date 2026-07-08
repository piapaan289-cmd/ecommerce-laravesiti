<style>
    :root {
        --ink: #1c1c1c;
        --paper: #fafaf8;
        --line: #e7e5e0;
        --muted: #8a8a8a;
        --accent: #3d5a80;
        --accent-soft: #eef2f6;
    }

    .main-sidebar.sidebar-style-2 {
        background: #fff;
        border-right: 1px solid var(--line);
        box-shadow: none;
    }

    .main-sidebar.sidebar-style-2 #sidebar-wrapper {
        background: #fff;
    }

    .main-sidebar .sidebar-brand {
        padding: 22px 20px;
        border-bottom: 1px solid var(--line);
    }

    .main-sidebar .sidebar-brand a {
        color: var(--ink);
        font-size: 0.95rem;
        font-weight: 700;
        letter-spacing: -0.01em;
        text-decoration: none;
    }

    .main-sidebar .sidebar-brand.sidebar-brand-sm a {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--ink);
    }

    .sidebar-menu {
        padding: 12px 12px;
        list-style: none;
        margin: 0;
    }

    .sidebar-menu .menu-header {
        font-size: 0.68rem;
        font-weight: 600;
        letter-spacing: 1.5px;
        text-transform: uppercase;
        color: var(--muted);
        padding: 10px 12px 8px;
    }

    .sidebar-menu li {
        margin-bottom: 2px;
    }

    .sidebar-menu li .nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border-radius: 6px;
        color: var(--muted);
        font-size: 0.88rem;
        font-weight: 500;
        text-decoration: none;
        transition: background 0.15s ease, color 0.15s ease;
    }

    .sidebar-menu li .nav-link i {
        width: 16px;
        text-align: center;
        font-size: 0.9rem;
        color: var(--muted);
    }

    .sidebar-menu li .nav-link:hover {
        background: var(--paper);
        color: var(--ink);
    }

    .sidebar-menu li .nav-link:hover i {
        color: var(--ink);
    }

    .sidebar-menu li.active .nav-link {
        background: var(--accent-soft);
        color: var(--accent);
        font-weight: 600;
    }

    .sidebar-menu li.active .nav-link i {
        color: var(--accent);
    }
</style>

<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="#">Teknik Informatika | RPL</a>
        </div>
        <div class="sidebar-brand sidebar-brand-sm">
            <a href="#">RPL</a>
        </div>

        <ul class="sidebar-menu">
            <li class="menu-header">Menu</li>

            {{-- DASHBOARD --}}
            <li class="{{ Route::is('admin.dashboard') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            {{-- PRODUK --}}
            <li class="{{ Request::is('product*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.product') }}">
                    <i class="fas fa-box"></i>
                    <span>Produk</span>
                </a>
            </li>

            {{-- DISTRIBUTOR --}}
            <li class="{{ Request::is('distributor*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.distributor') }}">
                    <i class="fas fa-users"></i>
                    <span>Distributor</span>
                </a>
            </li>

            {{-- FLASH SALE --}}
            <li class="{{ Request::is('flashsale*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.flashsale') }}">
                    <i class="fas fa-bolt"></i>
                    <span>Flash Sale</span>
                </a>
            </li>

            {{-- RIWAYAT PEMBELIAN --}}
            <li class="{{ Request::is('history*') ? 'active' : '' }}">
                <a class="nav-link" href="{{ route('admin.history') }}">
                    <i class="fas fa-book"></i>
                    <span>Riwayat Pembelian</span>
                </a>
            </li>

        </ul>
    </aside>
</div>