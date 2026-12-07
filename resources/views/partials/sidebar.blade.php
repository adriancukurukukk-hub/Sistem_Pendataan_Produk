<aside class="sidebar">
  <div class="logo">
    <span class="logo-mark" aria-hidden="true">
      <img src="{{ asset('images/ai-center-logo-ucic.png') }}" alt="" class="logo-mark-image">
    </span>
    <span class="logo-wordmark"><strong>SISTEM</strong><span>PENDATAAN PRODUK</span></span>
  </div>

  <p class="menu-label">MENU UTAMA</p>
  <nav class="menu" aria-label="Menu utama">
    <a href="{{ route('pages.dashboard') }}" @class(['menu-dashboard', 'active' => request()->routeIs('pages.dashboard')]) @if(request()->routeIs('pages.dashboard')) aria-current="page" @endif><x-icon name="grid" /> Dashboard</a>

    <a href="{{ route('pages.products') }}" @class(['menu-products', 'active' => request()->routeIs('pages.products')]) @if(request()->routeIs('pages.products')) aria-current="page" @endif><x-icon name="package" /> Data Produk</a>

    <a href="{{ route('pages.categories') }}" @class(['menu-categories', 'active' => request()->routeIs('pages.categories')]) @if(request()->routeIs('pages.categories')) aria-current="page" @endif><x-icon name="tag" /> Kategori</a>

    <a href="{{ route('pages.product.identity') }}" @class(['menu-identity', 'active' => request()->routeIs('pages.product.identity')]) @if(request()->routeIs('pages.product.identity')) aria-current="page" @endif><x-icon name="tag" /> Identitas produk</a>

    <a href="{{ route('pages.techstack') }}" @class(['menu-techstack', 'active' => request()->routeIs('pages.techstack')]) @if(request()->routeIs('pages.techstack')) aria-current="page" @endif><x-icon name="code" /> Techstack</a>
    
     <a href="{{ route('pages.legalitas') }}" @class(['menu-legality', 'active' => request()->routeIs('pages.legalitas')]) @if(request()->routeIs('pages.legalitas')) aria-current="page" @endif><x-icon name="shield-check" /> Legalitas</a>

     
  </nav>
  <div class="side-card"><b>Tips cepat</b>Klik kartu statistik atau grafik di dashboard untuk langsung membuka daftar produk yang sudah terfilter.</div>
</aside>
