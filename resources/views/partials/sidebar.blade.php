<aside class="sidebar" id="sidebar" data-compact="false" aria-label="Navigasi samping">
  <div class="sidebar-header">
    <div class="logo">
      <span class="logo-mark" aria-hidden="true">
        <img src="{{ asset('images/logo-cut.png') }}" alt="" class="logo-mark-image">
      </span>
      <span class="logo-wordmark"><strong>SISTEM</strong><span>PENDATAAN PRODUK</span></span>
    </div>
    <button class="sidebar-collapse" id="sidebarCollapse" type="button" aria-controls="sidebar" aria-expanded="true" aria-label="Ringkas navigasi">
      <x-icon name="chevron-left" />
    </button>
  </div>
  <button class="sidebar-close" id="sidebarClose" type="button" aria-label="Tutup menu"><x-icon name="x" /></button>

  <p class="menu-label">MENU UTAMA</p>
  <nav class="menu" id="primaryNavigation" aria-label="Menu utama">
    <a href="{{ route(auth()->check() && auth()->user()->isAdministrator() ? 'admin.dashboard' : 'public.home') }}" @class(['menu-dashboard', 'active' => request()->routeIs('admin.dashboard') || request()->routeIs('public.home')]) data-tooltip="Dashboard" @if(request()->routeIs('admin.dashboard') || request()->routeIs('public.home')) aria-current="page" @endif>
      <x-icon name="home" /><span class="menu-text">Dashboard</span>
    </a>
    @auth
    @if(auth()->user()->isAdministrator())
    <a href="{{ route('admin.proposals.dashboard') }}" @class(['menu-submissions', 'active' => request()->routeIs('admin.proposals.*') || request()->routeIs('pages.product-submissions*', 'product-submissions.*')]) data-tooltip="Pengajuan Produk" @if(request()->routeIs('admin.proposals.*') || request()->routeIs('pages.product-submissions*', 'product-submissions.*')) aria-current="page" @endif>
      <x-icon name="inbox" /><span class="menu-text">Pengajuan Produk</span>
    </a>
    <div class="sidebar-proposal-links" aria-label="Menu pengelolaan pengajuan">
      <a href="{{ route('admin.proposals.dashboard') }}" @if(request()->routeIs('admin.proposals.dashboard')) aria-current="page" @endif>Dashboard Pengajuan</a>
      <a href="{{ route('admin.proposals.index') }}" @if(request()->routeIs('admin.proposals.index')) aria-current="page" @endif>Semua Pengajuan</a>
      <a href="{{ route('admin.proposals.review') }}" @if(request()->routeIs('admin.proposals.review')) aria-current="page" @endif>Pemeriksaan Proposal</a>
      <a href="{{ route('admin.proposals.accepted') }}" @if(request()->routeIs('admin.proposals.accepted')) aria-current="page" @endif>Pengajuan Diterima</a>
      <a href="{{ route('admin.proposals.rejected') }}" @if(request()->routeIs('admin.proposals.rejected')) aria-current="page" @endif>Pengajuan Ditolak</a>
      <a href="{{ route('admin.proposals.budgets') }}" @if(request()->routeIs('admin.proposals.budgets')) aria-current="page" @endif>Data Anggaran</a>
      <a href="{{ route('admin.proposals.periods') }}" @if(request()->routeIs('admin.proposals.periods')) aria-current="page" @endif>Periode dan Kuota</a>
      <a href="{{ route('admin.proposals.archive') }}" @if(request()->routeIs('admin.proposals.archive')) aria-current="page" @endif>Arsip Pengajuan</a>
    </div>
    <a href="{{ route('admin.finance') }}" @class(['menu-finance', 'active' => request()->routeIs('admin.finance') || request()->routeIs('pages.finance')]) data-tooltip="Rencana Keuangan" @if(request()->routeIs('admin.finance') || request()->routeIs('pages.finance')) aria-current="page" @endif>
      <x-icon name="wallet" /><span class="menu-text">Rencana Keuangan</span>
    </a>
    <a href="{{ route('pages.products') }}" @class(['menu-products', 'active' => request()->routeIs('pages.products')]) data-tooltip="Pendataan Produk" @if(request()->routeIs('pages.products')) aria-current="page" @endif>
      <x-icon name="package" /><span class="menu-text">Pendataan Produk</span>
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
    @else
    <a href="{{ route('pages.product-submissions') }}" @class(['menu-submissions', 'active' => request()->routeIs('pages.product-submissions*') && !request()->routeIs('pages.product-submissions.history')]) data-tooltip="Pengajuan Produk" @if(request()->routeIs('pages.product-submissions*') && !request()->routeIs('pages.product-submissions.history')) aria-current="page" @endif>
      <x-icon name="inbox" /><span class="menu-text">Pengajuan Produk</span>
    </a>
    <a href="{{ route('pages.product-submissions.history') }}" @class(['menu-submissions-history', 'active' => request()->routeIs('pages.product-submissions.history')]) data-tooltip="Riwayat Pengajuan" @if(request()->routeIs('pages.product-submissions.history')) aria-current="page" @endif>
      <x-icon name="clock" /><span class="menu-text">Riwayat Pengajuan</span>
    </a>
    <a href="{{ route('pages.finance.submissions') }}" @class(['menu-finance', 'active' => request()->routeIs('pages.finance.submissions')]) data-tooltip="Pengajuan Keuangan" @if(request()->routeIs('pages.finance.submissions')) aria-current="page" @endif>
      <x-icon name="wallet" /><span class="menu-text">Pengajuan Keuangan</span>
    </a>
    @endif
    @endauth
  </nav>
  @if(auth()->check() && auth()->user()->isAdministrator())
  <style>
    .sidebar-proposal-links{display:grid;gap:5px;margin:0 0 10px 47px;padding:7px 0 8px 12px;border-left:1px solid rgba(255,255,255,.23)}
    .sidebar-proposal-links a{display:flex;align-items:center;min-height:36px;padding:7px 9px;border:1px solid transparent;border-radius:9px;background:transparent;color:#d7e7f5;font-size:13px;font-weight:600;line-height:1.25;text-decoration:none;transition:background .2s ease,border-color .2s ease,color .2s ease,transform .25s cubic-bezier(.16,1,.3,1),box-shadow .2s ease}
    .sidebar-proposal-links a:hover{transform:translateX(3px);background:rgba(255,255,255,.08);color:#fff}
    .sidebar-proposal-links a[aria-current="page"]{border-color:rgba(255,255,255,.14);background:linear-gradient(105deg,rgba(255,255,255,.17),rgba(255,255,255,.08));box-shadow:inset 3px 0 0 #f2c94c;color:#fff;font-weight:750;animation:proposal-nav-select .42s cubic-bezier(.16,1,.3,1) both}
    @keyframes proposal-nav-select{from{opacity:.55;transform:translateX(-7px)}to{opacity:1;transform:translateX(0)}}
    @media(prefers-reduced-motion:reduce){.sidebar-proposal-links a,.sidebar-proposal-links a[aria-current="page"]{animation:none;transition:none}}
    .sidebar[data-compact="true"] .sidebar-proposal-links{display:none}
  </style>
  @endif

  @auth
  <div class="sidebar-footer">
    <div class="sidebar-user" aria-label="Profil pengguna">
      <span class="sidebar-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
      <span class="sidebar-user-copy"><strong>{{ auth()->user()->name }}</strong><span>AI Center UCIC</span></span>
    </div>
  </div>
  @endauth
</aside>
<button class="sidebar-overlay" id="sidebarOverlay" type="button" aria-label="Tutup menu" aria-hidden="true" tabindex="-1"></button>
