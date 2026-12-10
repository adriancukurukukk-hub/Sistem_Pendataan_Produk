<aside class="sidebar" id="sidebar" data-compact="true" aria-label="Navigasi samping">
  <div class="sidebar-header">
    <div class="logo">
      <span class="logo-mark" aria-hidden="true">
        <img src="{{ asset('images/ai-center-logo-ucic.png') }}" alt="" class="logo-mark-image">
      </span>
      <span class="logo-wordmark"><strong>SISTEM</strong><span>PENDATAAN PRODUK</span></span>
    </div>
    <button class="sidebar-collapse" id="sidebarCollapse" type="button" aria-controls="sidebar" aria-expanded="false" aria-label="Buka navigasi">
      <x-icon name="chevron-right" />
    </button>
  </div>
  <button class="sidebar-close" id="sidebarClose" type="button" aria-label="Tutup menu"><x-icon name="x" /></button>

  <p class="menu-label">MENU UTAMA</p>
  <nav class="menu" id="primaryNavigation" aria-label="Menu utama">
    <a href="{{ route('pages.dashboard') }}" @class(['menu-dashboard', 'active' => request()->routeIs('pages.dashboard')]) data-tooltip="Dashboard" @if(request()->routeIs('pages.dashboard')) aria-current="page" @endif>
      <x-icon name="home" /><span class="menu-text">Dashboard</span>
    </a>
    @auth
    <a href="{{ route('pages.finance') }}" @class(['menu-finance', 'active' => request()->routeIs('pages.finance')]) data-tooltip="Rencana Keuangan" @if(request()->routeIs('pages.finance')) aria-current="page" @endif>
      <x-icon name="wallet" /><span class="menu-text">Rencana Keuangan</span>
    </a>
    @if(auth()->user()->isAdministrator())
    <a href="{{ route('pages.products') }}" @class(['menu-products', 'active' => request()->routeIs('pages.products')]) data-tooltip="Data Produk" @if(request()->routeIs('pages.products')) aria-current="page" @endif>
      <x-icon name="package" /><span class="menu-text">Data Produk</span>
    </a>
    <a href="{{ route('pages.categories') }}" @class(['menu-categories', 'active' => request()->routeIs('pages.categories')]) data-tooltip="Kategori" @if(request()->routeIs('pages.categories')) aria-current="page" @endif>
      <x-icon name="tag" /><span class="menu-text">Kategori</span>
    </a>
    <a href="{{ route('pages.techstack') }}" @class(['menu-techstack', 'active' => request()->routeIs('pages.techstack')]) data-tooltip="Techstack" @if(request()->routeIs('pages.techstack')) aria-current="page" @endif>
      <x-icon name="code" /><span class="menu-text">Techstack</span>
    </a>
    <a href="{{ route('pages.legalitas') }}" @class(['menu-legality', 'active' => request()->routeIs('pages.legalitas')]) data-tooltip="Legalitas" @if(request()->routeIs('pages.legalitas')) aria-current="page" @endif>
      <x-icon name="shield-check" /><span class="menu-text">Legalitas</span>
    </a>
    @endif
    @endauth
    <button class="menu-theme" id="themeToggle" type="button" aria-label="Aktifkan mode gelap" aria-pressed="false" data-tooltip="Mode Gelap">
      <span class="theme-switch" aria-hidden="true">
        <x-icon name="sun" class="theme-switch-sun" />
        <x-icon name="moon" class="theme-switch-moon" />
      </span>
      <span class="menu-text" id="themeToggleLabel">Mode Gelap</span>
    </button>
  </nav>

  @auth
  <div class="sidebar-footer">
    <div class="side-card"><b>Tips cepat</b><span>Klik kartu statistik atau grafik di dashboard untuk langsung membuka daftar produk yang sudah terfilter.</span></div>
    <div class="sidebar-user" aria-label="Profil pengguna">
      <span class="sidebar-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
      <span class="sidebar-user-copy"><strong>{{ auth()->user()->name }}</strong><span>AI Center UCIC</span></span>
    </div>
  </div>
  @endauth
</aside>
<button class="sidebar-overlay" id="sidebarOverlay" type="button" aria-label="Tutup menu" aria-hidden="true" tabindex="-1"></button>
