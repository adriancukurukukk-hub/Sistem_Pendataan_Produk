@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('page-class', 'page-dashboard')

@section('content')
  <section class="hero">
    <h1 id="greeting">Selamat datang</h1>
    <p>Pantau semua produk perangkat keras dan perangkat lunak AI Center UCIC dalam satu tempat. Pantau progres, cari produk, dan tambahkan produk baru.</p>
    <div class="hero-actions">
      <a class="btn btn-yellow" href="{{ route('pages.products', ['add' => 1]) }}"><x-icon name="plus" /> Tambah produk</a>
      <a class="btn btn-ghost" href="{{ route('pages.products') }}">Lihat data produk <x-icon name="arrow-right" /></a>
    </div>
    <svg class="circuit" viewBox="0 0 400 190" preserveAspectRatio="xMaxYMid slice" aria-hidden="true">
      <path class="c-yellow" d="M60 70H250M120 70L170 120H300"/>
      <path class="c-yellow flow" style="stroke:#fff" d="M60 70H250M120 70L170 120H300"/>
      <path class="c-white" d="M40 150H130L165 175H280"/>
      <path class="c-white flow b" style="stroke:var(--yellow)" d="M40 150H130L165 175H280"/>
      <circle class="node-y node-pulse" cx="60" cy="70" r="13"/>
      <circle class="node-w" cx="270" cy="70" r="12" style="stroke:var(--yellow)"/>
      <circle class="node-y" cx="320" cy="120" r="14"/>
      <circle class="node-w" cx="30" cy="150" r="15"/>
      <circle class="node-w node-pulse" cx="300" cy="175" r="11" style="animation-delay:-1.2s"/>
    </svg>
  </section>

  <section class="stats">
    <a class="stat-card" href="{{ route('pages.products') }}"><div class="stat-top"><p>Total Produk</p><div class="stat-icon"><x-icon name="package" /></div></div><h3 data-count="total">0</h3></a>
    <a class="stat-card" href="{{ route('pages.products', ['product_type' => 'hardware']) }}"><div class="stat-top"><p>Perangkat Keras</p><div class="stat-icon"><x-icon name="cpu" /></div></div><h3 data-count="hardware">0</h3></a>
    <a class="stat-card" href="{{ route('pages.products', ['product_type' => 'software']) }}"><div class="stat-top"><p>Perangkat Lunak</p><div class="stat-icon"><x-icon name="code" /></div></div><h3 data-count="software">0</h3></a>
    <a class="stat-card" href="{{ route('pages.products', ['in_development' => 1]) }}"><div class="stat-top"><p>Dalam Pengembangan</p><div class="stat-icon"><x-icon name="clock" /></div></div><h3 data-count="in_development">0</h3></a>
  </section>

  <section class="grid2">
    <div class="card">
      <h3>Progres produk</h3>
      <p class="sub">Klik salah satu status untuk membuka daftar produk dengan status tersebut.</p>
      <div id="bars"></div>
      <div style="height:18px"></div>
      <div class="donut-wrap">
        <div class="donut" id="donut"><div><span><strong id="donutTotal">0</strong>produk</span></div></div>
        <div class="legend" id="legend"></div>
      </div>
    </div>
    <div class="card">
      <h3>Aktivitas terbaru</h3>
      <p class="sub">Produk yang terakhir ditambahkan atau diperbarui.</p>
      <ul class="activity" id="activity"></ul>
    </div>
  </section>
@endsection

@push('scripts')
@verbatim
<script>
const COLORS={'Konsep':'#b7cdee','Prototipe':'#8fb3e3','Uji Coba':'#f1c740','Revisi':'#f7dd8b','Belum Selesai':'#5b8dd0','Selesai':'#1853a3','Tidak Aktif':'#cbd5e1'};
const shown={};

function countUp(el,to){
  const from=shown[el.dataset.count]??0;shown[el.dataset.count]=to;
  const t0=performance.now(),dur=900;
  (function f(t){const p=Math.min((t-t0)/dur,1);el.textContent=Math.round(from+(to-from)*(1-Math.pow(1-p,3)));if(p<1)requestAnimationFrame(f)})(t0);
}

function render(d){
  document.querySelectorAll('[data-count]').forEach(el=>countUp(el,d[el.dataset.count]));

  const entries=Object.entries(d.by_status),max=Math.max(1,...entries.map(([,n])=>n));
  $('bars').innerHTML=entries.map(([k,n])=>`<a class="bar-row" href="${APP.pages.products}?development_status=${encodeURIComponent(k)}"><span>${esc(k)}</span><span class="bar-track"><span class="bar-fill" style="display:block;background:${COLORS[k]||'#cbd5e1'}" data-w="${n/max*100}"></span></span><b>${n}</b></a>`).join('');
  requestAnimationFrame(()=>requestAnimationFrame(()=>document.querySelectorAll('.bar-fill').forEach(b=>b.style.width=b.dataset.w+'%')));

  let acc=0;const tot=d.total||1;
  const stops=entries.filter(([,n])=>n).map(([k,n])=>{const s=acc/tot*100;acc+=n;return `${COLORS[k]||'#cbd5e1'} ${s}% ${acc/tot*100}%`});
  $('donut').style.background=d.total?`conic-gradient(${stops.join(',')})`:'#eaf1fb';
  $('donutTotal').textContent=d.total;
  $('legend').innerHTML=entries.map(([k,n])=>`<div><i style="background:${COLORS[k]||'#cbd5e1'}"></i>${esc(k)} (${n})</div>`).join('');

  $('activity').innerHTML=d.recent.length?d.recent.map(p=>`<li><div><b>${esc(p.name)}</b> ${p.development_status==='Selesai'?'selesai':'berstatus '+esc(p.development_status)}<small>PRD-${pad(p.id)} • ${esc(p.person_in_charge||'Belum ada penanggung jawab')} • ${fmtDate(p.updated_at)}</small></div></li>`).join(''):'<li><div>Belum ada produk. Tambahkan produk pertama Anda.</div></li>';
}

api('/dashboard').then(res=>render(res.data)).catch(err=>{
  toast(err.message,'error');
  $('bars').innerHTML=`<div class="empty">${icon('alert')}Data dashboard tidak dapat dimuat.</div>`;
});
</script>
@endverbatim
@endpush
