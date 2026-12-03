<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title>Sistem Pendataan Produk</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body>
    <div class="app-shell"
        id="app"
        data-page="{{ $page }}"
        data-mode="{{ $mode ?? 'index' }}"
        data-product-id="{{ $productId ?? '' }}"
        data-categories="{{ implode('|', \App\Models\Product::TECHNOLOGY_CATEGORIES) }}"
        data-product-forms="{{ implode('|', \App\Models\Product::PRODUCT_FORMS) }}"
        data-development-statuses="{{ implode('|', \App\Models\Product::DEVELOPMENT_STATUSES) }}"
        data-haki-statuses="{{ implode('|', \App\Models\Product::HAKI_STATUSES) }}"
        data-ownership-types="{{ implode('|', \App\Models\Product::ASSET_OWNERSHIPS) }}"
        data-funding-sources="{{ implode('|', \App\Models\Product::FUNDING_SOURCES) }}">
        <aside class="sidebar" id="sidebar">
            <a class="brand" href="/dashboard" aria-label="Ruang Karya - Dashboard">
                <span class="brand-mark">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/><path d="m9 8 2 2 4-4"/></svg>
                </span>
                <span class="brand-copy"><strong>Ruang Karya</strong><small>PRODUCT INVENTORY</small></span>
            </a>

            <div class="nav-caption">MENU UTAMA</div>
            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="/dashboard" data-nav="dashboard">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="2"/><rect x="13" y="3" width="8" height="5" rx="2"/><rect x="13" y="10" width="8" height="11" rx="2"/><rect x="3" y="13" width="8" height="8" rx="2"/></svg>
                    <span>Dashboard</span>
                </a>
                <a href="/products" data-nav="products">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5M3 16l9 5 9-5"/></svg>
                    <span>Data Produk</span>
                </a>
                <a href="/categories" data-nav="categories">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8Z"/><circle cx="7.5" cy="7.5" r="1"/></svg>
                    <span>Kategori</span>
                </a>
            </nav>

            <div class="sidebar-bottom">
                <div class="sidebar-note">
                    <span class="note-icon">✦</span>
                    <strong>Ide jadi karya.</strong>
                    <span>Kelola seluruh inovasi dalam satu ruang.</span>
                </div>
                <div class="user-chip">
                    <span class="avatar">RK</span>
                    <span><strong>Ruang Karya</strong><small>Administrator</small></span>
                    <span class="online-dot" aria-label="Aktif"></span>
                </div>
            </div>
        </aside>

        <div class="main-column">
            <header class="topbar">
                <button class="icon-button mobile-menu" type="button" id="menu-toggle" aria-label="Buka navigasi">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div class="breadcrumbs"><span>Ruang Karya</span><span class="crumb-divider">/</span><strong id="breadcrumb-current">Dashboard</strong></div>
                <div class="topbar-actions">
                    <span class="today-label" id="today-label"></span>
                    <button class="icon-button theme-toggle" type="button" id="theme-toggle" aria-label="Aktifkan mode gelap" title="Ganti tema">
                        <svg class="sun-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>
                        <svg class="moon-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/></svg>
                    </button>
                </div>
            </header>
            <main class="page-content" id="page-content" aria-live="polite">
                <div class="loading-state"><span class="loader"></span><span>Memuat data...</span></div>
            </main>
            <footer class="page-footer"><span>Ruang Karya</span><span>Inventaris inovasi dan produk digital</span></footer>
        </div>
        <div class="toast-region" id="toast-region" aria-live="assertive"></div>
    </div>
</body>
</html>
