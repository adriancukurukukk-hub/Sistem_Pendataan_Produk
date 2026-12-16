@extends('layouts.app')

@section('title', 'Kategori')
@section('heading', 'Kategori')
@section('page-class', 'page-categories')

@section('content')
  <section class="card" id="kategori">
    <div class="content-header">
      <div><h3>Data Kategori</h3><p>Kelola kategori teknologi yang dipakai pada data produk.</p></div>
      <button class="btn btn-primary" id="openAdd" type="button"><x-icon name="plus" /> Tambah Kategori</button>
    </div>
    <div class="filters">
      <div class="search"><x-icon name="search" /><input type="search" id="searchInput" placeholder="Cari nama atau deskripsi kategori..." aria-label="Cari kategori"></div>
    </div>
    <div class="table-wrapper" id="tableWrap">
      <table>
        <thead><tr><th>No.</th><th><button type="button" class="table-sort-control" data-category-sort="name" aria-label="Urutkan nama kategori">Nama Kategori <span aria-hidden="true">&#8593;&#8595;</span></button></th><th>Deskripsi</th><th><button type="button" class="table-sort-control" data-category-sort="products_count" aria-label="Urutkan jumlah produk">Jumlah Produk <span aria-hidden="true">&#8593;&#8595;</span></button></th><th><button type="button" class="table-sort-control" data-category-sort="created_at" aria-label="Urutkan tanggal dibuat">Dibuat <span aria-hidden="true">&#8593;&#8595;</span></button></th><th class="right">Aksi</th></tr></thead>
        <tbody id="categoryTable"></tbody>
      </table>
      <div class="empty" id="emptyMessage" hidden></div>
    </div>
    <div class="pager" id="pager"></div>
  </section>
@endsection

@push('styles')
<style>
.table-sort-control{display:inline-flex;align-items:center;gap:6px;padding:0;border:0;background:transparent;color:inherit;font:inherit;font-weight:inherit;white-space:nowrap;cursor:pointer}
.table-sort-control span{color:var(--primary);font-size:13px;font-weight:800;line-height:1}
.table-sort-control:focus-visible{outline:2px solid var(--primary);outline-offset:3px;border-radius:3px}
</style>
@endpush

@section('dialogs')
<dialog id="categoryDlg" aria-labelledby="categoryDlgTitle">
  <form id="categoryForm" novalidate>
    <div class="modal-head"><h3 id="categoryDlgTitle">Tambah kategori</h3><button class="modal-x" type="button" data-close aria-label="Tutup"><x-icon name="x" /></button></div>
    <div class="modal-body">
      <div class="field"><label for="cName">Nama kategori <span class="req">*</span></label><input id="cName" name="name" required maxlength="255" placeholder="Contoh: Computer Vision"></div>
      <div class="field"><label for="cDesc">Deskripsi</label><textarea id="cDesc" name="description" maxlength="1000"></textarea></div>
    </div>
    <div class="modal-foot">
      <button class="btn btn-light" type="button" data-close>Batal</button>
      <button class="btn btn-primary" type="submit" id="saveBtn">Simpan kategori</button>
    </div>
  </form>
</dialog>
@endsection

@push('scripts')
<script>window.__initialCategoryPage = @json($initialCategoryPage);</script>
@verbatim
<script>
const state={page:1,perPage:10,search:'',sort:'name',direction:'asc'};
let rows=[],seq=0,flashId=null,editingId=null,loadController=null;
const dlg=$('categoryDlg'),form=$('categoryForm');

function renderRows(meta){
  $('categoryTable').innerHTML=rows.map((c,i)=>`<tr class="${c.id===flashId?'new':''}"><td>${pad(meta.from+i,2)}</td><td><div class="product-name">${esc(c.name)}</div><div class="product-code">KTG-${pad(c.id)}</div></td><td><div class="cell-desc">${esc(c.description||'-')}</div></td><td><a class="category" href="${APP.pages.products}?technology_category=${encodeURIComponent(c.name)}">${c.products_count} produk</a></td><td>${fmtDate(c.created_at)}</td><td><div class="row-actions"><button class="icon-btn" data-edit="${c.id}" title="Ubah ${esc(c.name)}" aria-label="Ubah ${esc(c.name)}" type="button">${icon('edit')}</button><button class="icon-btn del" data-del="${c.id}" title="Hapus ${esc(c.name)}" aria-label="Hapus ${esc(c.name)}" type="button">${icon('trash')}</button></div></td></tr>`).join('');
  flashId=null;
}
function showEmpty(html){$('emptyMessage').innerHTML=html;$('emptyMessage').hidden=!html}

function updateSortIndicators(){
  document.querySelectorAll('[data-category-sort]').forEach(button=>{
    const active=button.dataset.categorySort===state.sort;
    button.querySelector('span').textContent=active?(state.direction==='asc'?'↑':'↓'):'↑↓';
    button.setAttribute('aria-label',`Urutkan ${button.dataset.categorySort==='products_count'?'jumlah produk':'tanggal dibuat'}${active?`, ${state.direction==='asc'?'menaik':'menurun'}`:''}`);
    button.setAttribute('aria-pressed',active?'true':'false');
  });
}

function sortCategoriesBy(field){
  state.direction=state.sort===field?(state.direction==='asc'?'desc':'asc'):(field==='name'?'asc':'desc');
  state.sort=field;state.page=1;updateSortIndicators();load();
}

async function load(){
  const mine=++seq;
  loadController?.abort();
  loadController=new AbortController();
  try{
    const q=new URLSearchParams({page:state.page,per_page:state.perPage,sort:state.sort,direction:state.direction});
    if(state.search)q.set('search',state.search);
    const res=await api('/categories?'+q,{signal:loadController.signal});
    if(mine!==seq)return;
    if(!res.data.length&&res.meta.current_page>1){state.page=res.meta.last_page||1;return load()}
    rows=res.data;renderRows(res.meta);
    showEmpty(rows.length?'':icon('inbox')+(state.search?'Kategori tidak ditemukan. Ubah kata kunci.':'Belum ada kategori. Klik "Tambah Kategori" untuk memulai.'));
    renderPager($('pager'),res.meta,p=>{state.page=p;load()});
  }catch(err){
    if(mine!==seq)return;
    if(err.name==='AbortError')return;
    rows=[];$('categoryTable').innerHTML='';$('pager').innerHTML='';
    showEmpty(icon('alert')+'Data kategori tidak dapat dimuat.');toast(err.message,'error');
  }finally{if(mine===seq)$('tableWrap').classList.remove('loading')}
}

function openForm(c){
  editingId=c?c.id:null;form.reset();clearErrors(form);
  $('categoryDlgTitle').textContent=c?'Ubah kategori':'Tambah kategori';
  $('saveBtn').textContent=c?'Simpan perubahan':'Simpan kategori';
  if(c){form.elements.name.value=c.name;form.elements.description.value=c.description??''}
  dlg.showModal();$('cName').focus();
}

form.addEventListener('submit',async e=>{
  e.preventDefault();clearErrors(form);
  const btn=$('saveBtn'),isEdit=editingId!==null;btn.disabled=true;
  const previous=isEdit?rows.find(c=>c.id===editingId):null;
  try{
    const res=await api(isEdit?'/categories/'+editingId:'/categories',{method:isEdit?'PATCH':'POST',body:formValues(form)});
    dlg.close();flashId=res.data.id;
    if(!isEdit){state.page=1;state.search='';$('searchInput').value=''}
    const moved=previous&&previous.name!==res.data.name&&res.data.products_count>0;
    toast(isEdit?'Kategori diperbarui'+(moved?` — ${res.data.products_count} produk ikut diperbarui`:''):'Kategori ditambahkan');
    await load();
  }catch(err){
    if(err.status===422&&showErrors(form,err.errors))return;
    toast(err.message,'error');
  }finally{btn.disabled=false}
});

document.querySelectorAll('[data-close]').forEach(b=>b.addEventListener('click',()=>b.closest('dialog').close()));
$('openAdd').addEventListener('click',()=>openForm(null));

$('categoryTable').addEventListener('click',async e=>{
  const ed=e.target.closest('[data-edit]'),del=e.target.closest('[data-del]');
  if(ed)return openForm(rows.find(c=>c.id===+ed.dataset.edit));
  if(!del)return;
  const c=rows.find(r=>r.id===+del.dataset.del);
  if(!await confirmDialog(`Hapus kategori "${c.name}"? Tindakan ini tidak dapat dibatalkan.`,{title:'Hapus kategori'}))return;
  try{await api('/categories/'+c.id,{method:'DELETE'});toast('Kategori dihapus');await load()}
  catch(err){toast(err.message,'error')}
});

$('searchInput').addEventListener('input',debounce(e=>{state.search=e.target.value.trim();state.page=1;load()}));
document.querySelectorAll('[data-category-sort]').forEach(button=>button.addEventListener('click',()=>sortCategoriesBy(button.dataset.categorySort)));
updateSortIndicators();
const initial=window.__initialCategoryPage;
if(initial){
  state.page=initial.meta?.current_page||1;state.perPage=initial.meta?.per_page||10;
  rows=initial.data||[];renderRows(initial.meta);
  showEmpty(rows.length?'':icon('inbox')+'Belum ada kategori. Klik "Tambah Kategori" untuk memulai.');
  renderPager($('pager'),initial.meta,page=>{state.page=page;load()});
}else{load()}
</script>
@endverbatim
@endpush
