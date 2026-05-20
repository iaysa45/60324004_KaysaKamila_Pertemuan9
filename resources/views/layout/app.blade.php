<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Digital') — SiPustaka</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --clr-primary:   #1a3c5e;
            --clr-accent:    #e8a020;
            --clr-light-bg: #f5f7fa;
            --clr-card:      #ffffff;
            --clr-border:    #dde3ec;
            --font-display:  'Playfair Display', serif;
            --font-body:     'Plus Jakarta Sans', sans-serif;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--clr-light-bg);
            color: #2d3748;
        }

        /* ── Navbar ── */
        .navbar-sipustaka {
            background: var(--clr-primary);
            box-shadow: 0 2px 12px rgba(0,0,0,.18);
        }
        .navbar-sipustaka .navbar-brand {
            font-family: var(--font-display);
            font-size: 1.4rem;
            color: #fff !important;
            letter-spacing: .5px;
        }
        .navbar-sipustaka .navbar-brand span {
            color: var(--clr-accent);
        }
        .navbar-sipustaka .nav-link {
            color: rgba(255,255,255,.82) !important;
            font-weight: 500;
            font-size: .9rem;
            padding: .5rem 1rem !important;
            border-radius: 6px;
            transition: background .2s, color .2s;
        }
        .navbar-sipustaka .nav-link:hover,
        .navbar-sipustaka .nav-link.active {
            background: rgba(255,255,255,.12);
            color: #fff !important;
        }
        .navbar-sipustaka .nav-link i { margin-right: 5px; }

        /* ── Page Header ── */
        .page-header {
            background: linear-gradient(135deg, var(--clr-primary) 0%, #2a5f96 100%);
            color: #fff;
            padding: 2.2rem 0 2rem;
            margin-bottom: 2rem;
        }
        .page-header h1 {
            font-family: var(--font-display);
            font-size: 1.9rem;
            margin: 0;
        }
        .page-header .breadcrumb {
            margin: .4rem 0 0;
            background: transparent;
            padding: 0;
        }
        .page-header .breadcrumb-item,
        .page-header .breadcrumb-item a {
            color: rgba(255,255,255,.75);
            font-size: .85rem;
            text-decoration: none;
        }
        .page-header .breadcrumb-item.active { color: var(--clr-accent); }
        .page-header .breadcrumb-item+.breadcrumb-item::before { color: rgba(255,255,255,.4); }

        /* ── Cards ── */
        .card { border: 1px solid var(--clr-border); border-radius: 12px; }
        .card-header {
            background: var(--clr-primary);
            color: #fff;
            border-radius: 12px 12px 0 0 !important;
            font-weight: 600;
            padding: .9rem 1.25rem;
        }

        /* ── Tables ── */
        .table thead th {
            background: var(--clr-primary);
            color: #fff;
            font-weight: 600;
            font-size: .85rem;
            letter-spacing: .4px;
            border: none;
        }
        .table tbody tr:hover { background: #eef2f8; }

        /* ── Badges ── */
        .badge-aktif   { background: #d1fae5; color: #065f46; }
        .badge-nonaktif{ background: #fee2e2; color: #991b1b; }

        /* ── Buttons ── */
        .btn-primary-custom {
            background: var(--clr-primary);
            border-color: var(--clr-primary);
            color: #fff;
        }
        .btn-primary-custom:hover { background: #254f7a; border-color: #254f7a; color: #fff; }
        .btn-accent {
            background: var(--clr-accent);
            border-color: var(--clr-accent);
            color: #fff;
            font-weight: 600;
        }
        .btn-accent:hover { background: #c9881a; border-color: #c9881a; color: #fff; }

        /* ── Footer ── */
        footer {
            background: var(--clr-primary);
            color: rgba(255,255,255,.65);
            font-size: .82rem;
            padding: 1.2rem 0;
            margin-top: 3rem;
        }
        footer a { color: var(--clr-accent); text-decoration: none; }
    </style>

    @stack('styles')
</head>
<body>

<!-- ════════════════════ NAVBAR ════════════════════ -->
<nav class="navbar navbar-expand-lg navbar-sipustaka">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <i class="bi bi-book-half me-2"></i>Si<span>Pustaka</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                        <i class="bi bi-house-door"></i>Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('anggota*') ? 'active' : '' }}"
                       href="{{ route('anggota.index') }}">
                        <i class="bi bi-people"></i>Anggota
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('kategori*') ? 'active' : '' }}"
                       href="{{ route('kategori.index') }}">
                        <i class="bi bi-tags"></i>Kategori
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- ════════════════════ PAGE HEADER ════════════════════ -->
<div class="page-header">
    <div class="container">
        <h1>@yield('page-title', 'Dashboard')</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Beranda</a></li>
                @yield('breadcrumb')
            </ol>
        </nav>
    </div>
</div>

<!-- ════════════════════ MAIN CONTENT ════════════════════ -->
<main class="container pb-4">
    @yield('content')
</main>

<!-- ════════════════════ FOOTER ════════════════════ -->
<footer>
    <div class="container text-center">
        &copy; {{ date('Y') }} <strong style="color:#fff">SiPustaka</strong> — Sistem Informasi Perpustakaan Digital.
        Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> menggunakan Laravel &amp; Bootstrap 5.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
