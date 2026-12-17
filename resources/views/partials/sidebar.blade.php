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
    <a href="{{ route('admin.proposals.index') }}" @class(['menu-submissions', 'active' => (request()->routeIs('admin.proposals.*') && !request()->routeIs('admin.proposals.periods')) || request()->routeIs('pages.product-submissions*', 'product-submissions.*')]) data-tooltip="Pengajuan Produk" @if((request()->routeIs('admin.proposals.*') && !request()->routeIs('admin.proposals.periods')) || request()->routeIs('pages.product-submissions*', 'product-submissions.*')) aria-current="page" @endif>
      <x-icon name="inbox" /><span class="menu-text">Pengajuan Produk</span>
      <span class="menu-notification-count" data-pending-proposals-url="{{ route('admin.proposals.pending-count') }}" aria-label="{{ $pendingProposalCount }} pengajuan belum diperiksa" @if($pendingProposalCount === 0) hidden @endif>{{ $pendingProposalCount }}</span>
    </a>
    <a href="{{ route('admin.proposals.periods') }}" @class(['menu-periods', 'active' => request()->routeIs('admin.proposals.periods')]) data-tooltip="Periode dan Kuota" @if(request()->routeIs('admin.proposals.periods')) aria-current="page" @endif>
      <x-icon name="calendar" /><span class="menu-text">Periode dan Kuota</span>
    </a>
    @push('scripts')
      <script>
        (() => {
          const badge = document.querySelector('[data-pending-proposals-url]');
          if (!badge) return;

          const updatePendingProposalCount = async () => {
            try {
              const response = await fetch(badge.dataset.pendingProposalsUrl, {
                credentials: 'same-origin',
                headers: { Accept: 'application/json' },
              });
              if (!response.ok) return;

              const result = await response.json();
              const count = Number(result.count);
              if (!Number.isSafeInteger(count) || count < 0) return;

              const previousCount = Number(badge.textContent);
              badge.textContent = String(count);
              badge.hidden = count === 0;
              badge.setAttribute('aria-label', `${count} pengajuan belum diperiksa`);

              if (count > previousCount) {
                badge.classList.remove('is-updated');
                void badge.offsetWidth;
                badge.classList.add('is-updated');
                window.setTimeout(() => badge.classList.remove('is-updated'), 650);
              }
            } catch {
              // The current badge stays visible if a background refresh is unavailable.
            }
          };

          updatePendingProposalCount();
          window.setInterval(updatePendingProposalCount, 30000);
        })();
      </script>
    @endpush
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
