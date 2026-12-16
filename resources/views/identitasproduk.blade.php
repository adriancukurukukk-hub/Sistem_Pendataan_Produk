@extends('layouts.app')

@section('title', 'Identitas Produk')
@section('heading', 'Identitas Produk')
@section('page-class', 'page-identity')

@section('content')
  <section class="card">
    <div class="content-header">
      <div>
        <h3>Data Identitas Produk</h3>
        <p>Informasi cara kerja, waktu pembuatan, engineer, dan status HAKI produk.</p>
      </div>
    </div>
    <div class="filters">
      <div class="search">
        <x-icon name="search" />
        <input type="search" id="searchInput" placeholder="Cari nama produk..." aria-label="Cari nama produk">
      </div>
    </div>
    <div class="table-wrapper" id="tableWrap">
      <table>
        <thead>
          <tr>
            <th>Nama Produk</th>
            <th>Cara Kerja</th>
            <th>Tanggal Pembuatan</th>
            <th>Tanggal Selesai</th>
            <th>Engineer</th>
            <th>Status HAKI</th>
          </tr>
        </thead>
        <tbody id="identityTable"></tbody>
      </table>
      <div class="empty" id="emptyMessage" hidden></div>
    </div>
    <div class="pager" id="pager"></div>
  </section>
@endsection

@push('scripts')
<script>window.__initialIdentityPage = @json($initialProductPage);</script>
@verbatim
<script>
const state={page:1,perPage:10,search:''};
let rows=[],seq=0;
const HAKI_STATUS_CLASS={
  'Terdaftar':'completed',
  'Dalam Pengajuan':'testing',
  'Belum Diajukan':'inactive'
};

function renderRows(){
  $('identityTable').innerHTML=rows.map(product=>{
    const status=product.haki_status||'Belum Diajukan';

    return `<tr>
      <td><div class="product-name">${esc(product.name)}</div><div class="product-code">${esc(product.technology_category||'')}</div></td>
      <td><div class="cell-desc">${esc(product.how_it_works||'Belum diisi')}</div></td>
      <td>${fmtDate(product.start_date)}</td>
      <td>${fmtDate(product.end_date)}</td>
      <td>${esc(product.lead_engineer||'-')}</td>
      <td><span class="status ${HAKI_STATUS_CLASS[status]||'inactive'}">${esc(status)}</span></td>
    </tr>`;
  }).join('');
}

function showEmpty(html){
  $('emptyMessage').innerHTML=html;
  $('emptyMessage').hidden=!html;
}

async function load(){
  const mine=++seq;

  try{
    const query=new URLSearchParams({page:state.page,per_page:state.perPage});
    if(state.search)query.set('search',state.search);

    const response=await api('/admin/products?'+query);
    if(mine!==seq)return;

    if(!response.data.length&&response.meta.current_page>1){
      state.page=response.meta.last_page||1;
      return load();
    }

    rows=response.data;
    renderRows();
    showEmpty(rows.length?'':icon('inbox')+(state.search?'Produk tidak ditemukan. Ubah kata kunci.':'Belum ada data produk.'));
    renderPager($('pager'),response.meta,page=>{state.page=page;load()});
  }catch(error){
    if(mine!==seq)return;
    rows=[];
    $('identityTable').innerHTML='';
    $('pager').innerHTML='';
    showEmpty(icon('alert')+'Data identitas produk tidak dapat dimuat.');
    toast(error.message,'error');
  }finally{
    if(mine===seq)$('tableWrap').classList.remove('loading');
  }
}

$('searchInput').addEventListener('input',debounce(event=>{
  state.search=event.target.value.trim();
  state.page=1;
  load();
}));

const initial=window.__initialIdentityPage;
if(initial){
  state.page=initial.meta?.current_page||1;state.perPage=initial.meta?.per_page||10;
  rows=initial.data||[];renderRows();
  showEmpty(rows.length?'':icon('inbox')+'Belum ada data produk.');
  renderPager($('pager'),initial.meta,page=>{state.page=page;load()});
}else{load()}
</script>
@endverbatim
@endpush
