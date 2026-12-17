@extends('layouts.app')
@use('App\Models\Product')

@section('title', 'Legalitas')
@section('heading', 'Legalitas')
@section('page-class', 'page-legalitas')

@section('content')
  <section class="card">
    <div class="content-header">
      <div>
        <h3>Legalitas dan HAKI Produk</h3>
        <p>Pantau status pengajuan HAKI, jenis hak kekayaan intelektual, dan nomor pendaftarannya.</p>
      </div>
    </div>
    <div class="filters">
      <div class="search">
        <x-icon name="search" />
        <input type="search" id="searchInput" value="{{ $initialFilters['search'] ?? '' }}" placeholder="Cari nama produk..." aria-label="Cari nama produk">
      </div>
      <select id="statusFilter" aria-label="Filter status HAKI">
        <option value="">Semua Status HAKI</option>
        @foreach (Product::HAKI_STATUSES as $status)
          <option value="{{ $status }}" @selected(($initialFilters['status'] ?? '') === $status)>{{ $status }}</option>
        @endforeach
      </select>
    </div>
    <div class="table-wrapper" id="tableWrap">
      <table>
        <thead>
          <tr>
            <th>Produk</th>
            <th>Status HAKI</th>
            <th>Jenis HAKI</th>
            <th>Nomor HAKI</th>
            <th class="right">Aksi</th>
          </tr>
        </thead>
        <tbody id="legalityTable"></tbody>
      </table>
      <div class="empty" id="emptyMessage" hidden></div>
    </div>
    <div class="pager" id="pager"></div>
  </section>
@endsection

@section('dialogs')
<dialog id="legalityDlg" aria-labelledby="legalityDlgTitle">
  <form id="legalityForm" novalidate>
    <div class="modal-head">
      <h3 id="legalityDlgTitle">Ubah legalitas produk</h3>
      <button class="modal-x" type="button" data-close aria-label="Tutup"><x-icon name="x" /></button>
    </div>
    <div class="modal-body">
      <div class="field">
        <p class="product-code">Produk</p>
        <p class="product-name" id="productName"></p>
      </div>
      <div class="field">
        <label for="hakiStatus">Status HAKI <span class="req">*</span></label>
        <select id="hakiStatus" name="haki_status" required>
          @foreach (Product::HAKI_STATUSES as $status)
            <option value="{{ $status }}">{{ $status }}</option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label for="hakiType">Jenis HAKI</label>
        <input id="hakiType" name="haki_type" maxlength="255" placeholder="Contoh: Hak Cipta">
        <div class="hint">Wajib diisi jika status HAKI Terdaftar.</div>
      </div>
      <div class="field">
        <label for="hakiNumber">Nomor HAKI</label>
        <input id="hakiNumber" name="haki_number" maxlength="255" placeholder="Masukkan nomor pendaftaran">
        <div class="hint">Wajib diisi jika status HAKI Terdaftar.</div>
      </div>
      <div class="field">
        <label for="hakiFile">Dokumen HAKI</label>
        <input id="hakiFile" name="haki_file" type="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.webp">
        <div class="hint" id="hakiDocumentCurrent" aria-live="polite">Belum ada dokumen HAKI.</div>
        <div class="hint">Opsional. Pilih file untuk mengunggah atau mengganti dokumen saat ini. Maksimal 10 MB.</div>
      </div>
    </div>
    <div class="modal-foot">
      <button class="btn btn-light" type="button" data-close>Batal</button>
      <button class="btn btn-primary" type="submit" id="saveLegality">Simpan legalitas</button>
    </div>
  </form>
</dialog>
@endsection

@push('scripts')
<script>window.__initialLegalityPage = @json($initialProductPage); window.__initialLegalityFilters = @json($initialFilters);</script>
@verbatim
<script>
const state={page:1,perPage:10,search:'',status:''};
let rows=[],seq=0,editingProductId=null;
const dlg=$('legalityDlg'),form=$('legalityForm');
const STATUS_CLASS={
  'Terdaftar':'completed',
  'Dalam Pengajuan':'testing',
  'Belum Diajukan':'inactive'
};

function renderRows(){
  $('legalityTable').innerHTML=rows.map(product=>{
    const status=product.haki_status||'Belum Diajukan';
    return `<tr>
      <td><div class="product-name">${esc(product.name)}</div><div class="product-code">${esc(product.technology_category||'')}</div></td>
      <td><span class="status ${STATUS_CLASS[status]||'inactive'}">${esc(status)}</span></td>
      <td>${esc(product.haki_type||'—')}</td>
      <td>${esc(product.haki_number||'—')}</td>
      <td class="right"><button class="btn btn-light" data-edit="${product.id}" type="button">Ubah</button></td>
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
    if(state.status)query.set('haki_status',state.status);

    const response=await api('/admin/products?'+query);
    if(mine!==seq)return;

    if(!response.data.length&&response.meta.current_page>1){
      state.page=response.meta.last_page||1;
      return load();
    }

    rows=response.data;
    renderRows();
    showEmpty(rows.length?'':icon('inbox')+(state.search||state.status?'Produk tidak ditemukan untuk filter ini.':'Belum ada data produk.'));
    renderPager($('pager'),response.meta,page=>{state.page=page;load()});
  }catch(error){
    if(mine!==seq)return;
    rows=[];
    $('legalityTable').innerHTML='';
    $('pager').innerHTML='';
    showEmpty(icon('alert')+'Data legalitas tidak dapat dimuat.');
    toast(error.message,'error');
  }
}

function openForm(product){
  editingProductId=product.id;
  form.reset();
  clearErrors(form);
  $('productName').textContent=product.name;
  $('hakiStatus').value=product.haki_status||'Belum Diajukan';
  $('hakiType').value=product.haki_type||'';
  $('hakiNumber').value=product.haki_number||'';
  const currentHakiDocument=product.documents?.haki;
  const currentHakiDocumentMessage=$('hakiDocumentCurrent');
  currentHakiDocumentMessage.replaceChildren();
  if(currentHakiDocument?.download_url){
    const link=document.createElement('a');
    link.href=currentHakiDocument.download_url;
    link.textContent=`Dokumen saat ini: ${currentHakiDocument.original_name}`;
    link.target='_blank';
    link.rel='noopener noreferrer';
    currentHakiDocumentMessage.append(link);
  }else{
    currentHakiDocumentMessage.textContent='Belum ada dokumen HAKI.';
  }
  dlg.showModal();
  $('hakiStatus').focus();
}

$('legalityTable').addEventListener('click',event=>{
  const button=event.target.closest('[data-edit]');
  if(button){
    const product=rows.find(item=>item.id===Number(button.dataset.edit));
    if(product)openForm(product);
  }
});

document.querySelectorAll('[data-close]').forEach(button=>button.addEventListener('click',()=>button.closest('dialog').close()));

form.addEventListener('submit',async event=>{
  event.preventDefault();
  clearErrors(form);
  const body=new FormData();
  body.append('haki_status',$('hakiStatus').value);
  body.append('haki_type',$('hakiType').value.trim());
  body.append('haki_number',$('hakiNumber').value.trim());
  const hakiFile=$('hakiFile').files[0];
  if(hakiFile)body.append('haki_file',hakiFile);
  body.append('_method','PATCH');
  const button=$('saveLegality');
  button.disabled=true;

  try{
    await api('/products/'+editingProductId,{method:'POST',body});
    dlg.close();
    toast('Legalitas produk diperbarui');
    await load();
  }catch(error){
    if(error.status===422&&showErrors(form,error.errors))return;
    toast(error.message,'error');
  }finally{
    button.disabled=false;
  }
});

$('searchInput').addEventListener('input',debounce(event=>{
  state.search=event.target.value.trim();
  state.page=1;
  load();
}));

$('statusFilter').addEventListener('change',event=>{
  state.status=event.target.value;
  state.page=1;
  load();
});

const initial=window.__initialLegalityPage;
if(initial){
  state.page=initial.meta?.current_page||1;
  state.perPage=initial.meta?.per_page||10;
  state.search=String(window.__initialLegalityFilters?.search||'');
  state.status=String(window.__initialLegalityFilters?.status||'');
  rows=initial.data||[];
  renderRows();
  showEmpty(rows.length?'':icon('inbox')+(state.search||state.status?'Produk tidak ditemukan untuk filter ini.':'Belum ada data produk.'));
  renderPager($('pager'),initial.meta,page=>{state.page=page;load()});
}else{load()}
</script>
@endverbatim
@endpush
