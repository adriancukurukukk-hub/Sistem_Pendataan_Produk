@extends('layouts.app')

@use('App\Models\Product')

@section('title', 'Data Produk')
@section('heading', 'Data Produk')
@section('page-class', 'page-products')

@section('content')
  <section class="card" id="produk">
    <div class="content-header products-header">
      <h2 class="products-title">Daftar produk perangkat keras dan perangkat lunak</h2>
      <button class="btn btn-primary" id="openAdd" type="button"><x-icon name="plus" /> Tambah Produk</button>
    </div>
    <div class="filters">
      <div class="search"><x-icon name="search" /><input type="search" id="searchInput" placeholder="Cari nama, deskripsi, atau afiliasi..." aria-label="Cari produk"></div>
      <select id="categoryFilter" aria-label="Filter kategori"><option value="">Semua Kategori</option></select>
      <select id="typeFilter" aria-label="Filter jenis">
        <option value="">Semua Jenis</option>
        <option value="hardware">Perangkat Keras</option>
        <option value="software">Perangkat Lunak</option>
      </select>
      <select id="statusFilter" aria-label="Filter status">
        <option value="">Semua Status</option>
        <option value="dev">Dalam Pengembangan</option>
        @foreach (Product::DEVELOPMENT_STATUSES as $status)
          <option>{{ $status }}</option>
        @endforeach
      </select>
    </div>
    <div class="table-wrapper" id="tableWrap">
      <table>
        <thead><tr><th>No.</th><th>Gambar</th><th><button type="button" class="table-sort-control" data-product-sort="name" aria-label="Urutkan nama produk">Nama Produk <span aria-hidden="true">↑↓</span></button></th><th>Kategori</th><th>Bentuk</th><th>Penanggung Jawab</th><th>Status</th><th><button type="button" class="table-sort-control" data-product-sort="created_at" aria-label="Urutkan tanggal produksi">Tanggal <span aria-hidden="true">↓</span></button></th><th class="right">Aksi</th></tr></thead>
        <tbody id="productTable"></tbody>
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
.products-title{margin:0;font-size:18px;color:var(--ink,#193652)}
.products-header{justify-content:space-between}
.page-products .products-header{justify-content:space-between}
@media(max-width:700px){.page-products .products-header{flex-direction:row;align-items:center;flex-wrap:wrap}.page-products .products-header .btn{align-self:auto;margin-left:auto}}
</style>
@endpush

@section('dialogs')
<dialog id="productDlg" class="wide" aria-labelledby="productDlgTitle">
  <form id="productForm" novalidate>
    <div class="modal-head"><h3 id="productDlgTitle">Tambah produk</h3><button class="modal-x" type="button" data-close aria-label="Tutup"><x-icon name="x" /></button></div>
    <div class="modal-body form-grid">
      <div class="field full"><label for="fName">Nama produk <span class="req">*</span></label><input id="fName" name="name" required maxlength="255"></div>
      <div class="field full"><label for="fImage">Gambar produk</label><input id="fImage" name="image" type="file" accept="image/jpeg,image/png,image/webp"><div class="hint">Format JPG, PNG, atau WebP. Maksimal 4 MB. Pilih gambar lalu atur posisi dan zoom sebelum disimpan.</div><div id="currentImage" class="current-image" hidden></div><button class="btn btn-light" id="editImageBtn" type="button" disabled>Atur posisi foto</button></div>
      <div class="field"><label for="fCategory">Kategori <span class="req">*</span></label><select id="fCategory" name="technology_category" required></select><div class="hint" id="categoryHint" hidden>Belum ada kategori. <a href="{{ route('pages.categories') }}">Tambah kategori</a> terlebih dahulu.</div></div>
      <div class="field"><label for="fForm">Bentuk produk <span class="req">*</span></label><select id="fForm" name="product_form" required>@foreach (Product::PRODUCT_FORMS as $v)<option>{{ $v }}</option>@endforeach</select></div>
      <div class="field full"><label for="fMainFunction">Fungsi utama produk</label><textarea id="fMainFunction" name="main_function" maxlength="20000" placeholder="Jelaskan fungsi utama dan manfaat produk."></textarea></div>
      <div class="field"><label for="fStatus">Status pengembangan <span class="req">*</span></label><select id="fStatus" name="development_status" required>@foreach (Product::DEVELOPMENT_STATUSES as $v)<option>{{ $v }}</option>@endforeach</select></div>
      <div class="field"><label for="fOwner">Penanggung jawab</label><input id="fOwner" name="person_in_charge" maxlength="255" placeholder="Contoh: Tim AI"></div>
      <div class="field"><label for="fLead">Lead engineer</label><input id="fLead" name="lead_engineer" maxlength="255"></div>
      <div class="field"><label for="fAffiliation">Afiliasi</label><input id="fAffiliation" name="affiliation" maxlength="255"></div>
      <div class="field"><label for="fStart">Tanggal mulai</label><input id="fStart" name="start_date" type="date"></div>
      <div class="field"><label for="fEnd">Tanggal selesai</label><input id="fEnd" name="end_date" type="date"></div>
      <div class="field"><label for="fHakiStatus">Status HAKI <span class="req">*</span></label><select id="fHakiStatus" name="haki_status" required>@foreach (Product::HAKI_STATUSES as $v)<option>{{ $v }}</option>@endforeach</select></div>
      <div class="field"><label for="fHakiType">Jenis HAKI</label><input id="fHakiType" name="haki_type" maxlength="255" placeholder="Contoh: Hak Cipta"><div class="hint">Wajib diisi jika status HAKI Terdaftar.</div></div>
      <div class="field"><label for="fHakiNumber">Nomor HAKI</label><input id="fHakiNumber" name="haki_number" maxlength="255"></div>
      <div class="field"><label for="fFunding">Sumber pendanaan</label><select id="fFunding" name="funding_source"><option value="">-</option>@foreach (Product::FUNDING_SOURCES as $v)<option>{{ $v }}</option>@endforeach</select></div>
      <div class="field"><label for="fAsset">Kepemilikan aset</label><select id="fAsset" name="asset_ownership"><option value="">-</option>@foreach (Product::ASSET_OWNERSHIPS as $v)<option>{{ $v }}</option>@endforeach</select></div>
      <div class="field full"><label for="fHowItWorks">Cara kerja produk</label><textarea id="fHowItWorks" name="how_it_works" maxlength="20000" placeholder="Jelaskan alur kerja produk, dari input hingga hasil yang diberikan."></textarea></div>
      <div class="field full"><label for="fDesc">Deskripsi</label><textarea id="fDesc" name="description" maxlength="20000"></textarea></div>
      <div class="field full"><label for="fLanguages">Bahasa pemrograman</label><textarea id="fLanguages" maxlength="5000" placeholder="Contoh: PHP, JavaScript"></textarea><div class="hint">Pisahkan dengan koma atau baris baru.</div></div>
      <div class="field"><label for="fFrameworks">Framework</label><textarea id="fFrameworks" maxlength="5000" placeholder="Contoh: Laravel, Vue"></textarea><div class="hint">Pisahkan dengan koma atau baris baru.</div></div>
      <div class="field"><label for="fTools">Tools</label><textarea id="fTools" maxlength="5000" placeholder="Contoh: Git, MySQL"></textarea><div class="hint">Pisahkan dengan koma atau baris baru.</div></div>
      <div class="field full"><label>Komponen perangkat keras</label><div id="productComponents"></div><button class="btn btn-light" id="addProductComponent" type="button"><x-icon name="plus" /> Tambah komponen</button></div>
      <div class="field full"><label>Tim produk</label><div id="productTeam"></div><button class="btn btn-light" id="addProductMember" type="button"><x-icon name="plus" /> Tambah anggota</button></div>
      <div class="field"><label for="fSourceLinks">Tautan sumber</label><textarea id="fSourceLinks" maxlength="20000" placeholder="https://..."></textarea><div class="hint">Satu URL per baris.</div></div>
      <div class="field"><label for="fDemoLinks">Tautan demo</label><textarea id="fDemoLinks" maxlength="20000" placeholder="https://..."></textarea><div class="hint">Satu URL per baris.</div></div>
      <div class="field"><label for="fManualBook">Manual book</label><input id="fManualBook" name="manual_book_file" type="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.webp"><div class="hint" id="manualBookHint">Opsional. PDF, dokumen Office, atau gambar; maksimal 10 MB.</div></div>
      <div class="field"><label for="fHakiFile">Dokumen HAKI</label><input id="fHakiFile" name="haki_file" type="file" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.webp"><div class="hint" id="hakiFileHint">Opsional. PDF, dokumen Office, atau gambar; maksimal 10 MB.</div></div>
      <div class="field full"><div id="currentDocuments" class="current-image" hidden></div></div>
    </div>
    <div class="modal-foot">
      <button class="btn btn-light" type="button" data-close>Batal</button>
      <button class="btn btn-primary" type="submit" id="saveBtn">Simpan produk</button>
    </div>
  </form>
</dialog>
<dialog id="imageEditorDlg" class="image-editor-dialog" aria-labelledby="imageEditorTitle">
  <div class="modal-head"><h3 id="imageEditorTitle">Atur posisi foto</h3><button class="modal-x" type="button" data-close aria-label="Tutup"><x-icon name="x" /></button></div>
  <div class="image-editor-body">
    <p>Geser foto untuk memilih bagian yang tampil pada bingkai persegi. Gunakan penggeser untuk memperbesar atau memperkecil.</p>
    <canvas id="imageCropCanvas" class="image-crop-canvas" width="320" height="320" aria-label="Pratinjau potongan foto yang dapat digeser"></canvas>
    <label class="image-editor-zoom" for="imageZoom">Zoom
      <input id="imageZoom" type="range" min="1" max="3" step="0.01" value="1">
    </label>
  </div>
  <div class="modal-foot">
    <button class="btn btn-light" type="button" data-close>Batal</button>
    <button class="btn btn-primary" type="button" id="applyImageEdit">Gunakan foto ini</button>
  </div>
</dialog>
@endsection

@push('scripts')
<script>window.__initialProductPage = @json($initialProductPage); window.__initialCategoryNames = @json($initialCategoryNames);</script>
@verbatim
<script>
const FIELDS=['name','technology_category','product_form','main_function','development_status','person_in_charge','lead_engineer','affiliation','start_date','end_date','haki_status','haki_type','haki_number','funding_source','asset_ownership','how_it_works','description'];
const STATUS_CLASS={'Selesai':'completed','Uji Coba':'testing','Revisi':'testing','Tidak Aktif':'inactive'};
const state={page:1,perPage:10,search:'',category:'',type:'',status:'',sort:'created_at',direction:'desc'};
let rows=[],seq=0,flashId=null,editingId=null,loadController=null;
let currentProductImage=null,imagePreviewUrl=null,editedImageFile=null;
const cropCanvas=$('imageCropCanvas'),cropContext=cropCanvas.getContext('2d');
const imageEditorDlg=$('imageEditorDlg');
const cropState={image:null,sourceFile:null,zoom:1,offsetX:0,offsetY:0,dragging:false,pointerX:0,pointerY:0};

const dlg=$('productDlg'),form=$('productForm');

function renderImagePreview(file=null){
  if(imagePreviewUrl){
    URL.revokeObjectURL(imagePreviewUrl);
    imagePreviewUrl=null;
  }

  const preview=$('currentImage');
  if(file){
    imagePreviewUrl=URL.createObjectURL(file);
    preview.hidden=false;
    const description=file===editedImageFile?'Pratinjau hasil edit. Posisi foto ini akan disimpan.':'Pratinjau gambar baru. Pilih Atur posisi foto untuk menentukan bagian yang tampil.';
    preview.innerHTML=`<img src="${imagePreviewUrl}" alt="Pratinjau gambar produk"><span>${description}</span>`;
  }else if(currentProductImage){
    preview.hidden=false;
    preview.innerHTML=`<img src="${esc(currentProductImage.url)}" alt="Gambar ${esc(currentProductImage.name)}"><span>Gambar saat ini akan dipakai jika tidak diganti. Seluruh gambar ditampilkan tanpa dipotong.</span>`;
  }else{
    preview.hidden=true;
    preview.innerHTML='';
  }
}

function cropScale(){
  const image=cropState.image;
  return Math.max(cropCanvas.width/image.naturalWidth,cropCanvas.height/image.naturalHeight)*cropState.zoom;
}

function constrainCropPosition(){
  const scale=cropScale();
  const width=cropState.image.naturalWidth*scale;
  const height=cropState.image.naturalHeight*scale;
  cropState.offsetX=Math.min(0,Math.max(cropCanvas.width-width,cropState.offsetX));
  cropState.offsetY=Math.min(0,Math.max(cropCanvas.height-height,cropState.offsetY));
}

function drawCropPreview(){
  if(!cropState.image||!cropContext)return;
  const scale=cropScale();
  cropContext.clearRect(0,0,cropCanvas.width,cropCanvas.height);
  cropContext.drawImage(
    cropState.image,
    cropState.offsetX,
    cropState.offsetY,
    cropState.image.naturalWidth*scale,
    cropState.image.naturalHeight*scale
  );
}

function centerCropImage(){
  const scale=cropScale();
  cropState.offsetX=(cropCanvas.width-cropState.image.naturalWidth*scale)/2;
  cropState.offsetY=(cropCanvas.height-cropState.image.naturalHeight*scale)/2;
  constrainCropPosition();
  drawCropPreview();
}

async function openImageEditor(){
  let sourceFile=editedImageFile||$('fImage').files[0];
  if(!sourceFile&&currentProductImage){
    const editButton=$('editImageBtn');
    editButton.disabled=true;
    try{
      const imageUrl=new URL(currentProductImage.url,location.href);
      const response=await fetch(imageUrl.pathname);
      if(!response.ok)throw new Error('Foto saat ini tidak dapat dimuat untuk diedit.');
      const blob=await response.blob();
      if(!blob.type.startsWith('image/'))throw new Error('Foto saat ini tidak dapat diproses untuk diedit.');
      const extension=blob.type==='image/png'?'png':blob.type==='image/webp'?'webp':'jpg';
      sourceFile=new File([blob],`gambar-produk.${extension}`,{type:blob.type});
    }catch(error){
      toast(error.message,'error');
      return;
    }finally{
      editButton.disabled=!$('fImage').files[0]&&!currentProductImage;
    }
  }
  if(!sourceFile){
    toast('Pilih gambar terlebih dahulu.','error');
    return;
  }
  if(!cropContext){
    toast('Editor gambar tidak dapat dibuka di browser ini.','error');
    return;
  }

  const image=new Image();
  const sourceUrl=URL.createObjectURL(sourceFile);
  image.onload=()=>{
    URL.revokeObjectURL(sourceUrl);
    cropState.image=image;
    cropState.sourceFile=sourceFile;
    cropState.zoom=1;
    $('imageZoom').value='1';
    centerCropImage();
    imageEditorDlg.showModal();
  };
  image.onerror=()=>{
    URL.revokeObjectURL(sourceUrl);
    toast('Gambar tidak dapat dibuka untuk diedit.','error');
  };
  image.src=sourceUrl;
}

function saveImageCrop(){
  const sourceFile=cropState.sourceFile||editedImageFile||$('fImage').files[0];
  if(!sourceFile||!cropState.image){
    toast('Pilih gambar terlebih dahulu.','error');
    return;
  }

  const scale=cropScale();
  const sourceSize=cropCanvas.width/scale;
  const outputSize=Math.max(1,Math.min(1200,Math.round(sourceSize)));
  const outputCanvas=document.createElement('canvas');
  outputCanvas.width=outputSize;
  outputCanvas.height=outputSize;
  const outputContext=outputCanvas.getContext('2d');
  if(!outputContext){
    toast('Gambar tidak dapat diproses di browser ini.','error');
    return;
  }
  outputContext.drawImage(
    cropState.image,
    -cropState.offsetX/scale,
    -cropState.offsetY/scale,
    sourceSize,
    sourceSize,
    0,
    0,
    outputSize,
    outputSize
  );

  outputCanvas.toBlob(blob=>{
    if(!blob){
      toast('Gambar tidak dapat diproses. Silakan coba lagi.','error');
      return;
    }

    const extension=blob.type==='image/png'?'png':blob.type==='image/webp'?'webp':'jpg';
    const baseName=sourceFile.name.replace(/\.[^.]+$/,'')||'gambar-produk';
    const adjustedImage=new File([blob],`${baseName}-crop.${extension}`,{type:blob.type});
    if(adjustedImage.size>4*1024*1024){
      toast('Hasil edit melebihi batas 4 MB. Atur ulang posisi atau zoom gambar.','error');
      return;
    }

    editedImageFile=adjustedImage;
    renderImagePreview(editedImageFile);
    imageEditorDlg.close();
  },sourceFile.type,sourceFile.type==='image/png'?undefined:0.9);
}

function query(){
  const q=new URLSearchParams({page:state.page,per_page:state.perPage,sort:state.sort,direction:state.direction});
  if(state.search)q.set('search',state.search);
  if(state.category)q.set('technology_category',state.category);
  if(state.type)q.set('product_type',state.type);
  if(state.status==='dev')q.set('in_development','1');else if(state.status)q.set('development_status',state.status);
  return q.toString();
}

function updateSortIndicators(){
  document.querySelectorAll('[data-product-sort]').forEach(button=>{
    const active=button.dataset.productSort===state.sort;
    button.querySelector('span').textContent=active?(state.direction==='asc'?'↑':'↓'):'↑↓';
    button.setAttribute('aria-label',`Urutkan ${button.dataset.productSort==='name'?'nama produk':'tanggal produksi'}${active?`, ${state.direction==='asc'?'menaik':'menurun'}`:''}`);
    button.setAttribute('aria-pressed',active?'true':'false');
  });
}

function sortProductsBy(field){
  state.direction=state.sort===field?(state.direction==='asc'?'desc':'asc'):(field==='name'?'asc':'desc');
  state.sort=field;state.page=1;updateSortIndicators();load();
}

function renderRows(meta){
  $('productTable').innerHTML=rows.map((p,i)=>`<tr class="${p.id===flashId?'new':''}"><td>${pad(meta.from+i,2)}</td><td><div class="product-thumb">${p.image_url?`<img src="${esc(p.image_url)}" alt="Gambar ${esc(p.name)}" loading="lazy" style="object-position:${Number(p.image_position_x??50)}% ${Number(p.image_position_y??50)}%;transform:scale(${Number(p.image_zoom??1)})">`:icon('package')}</div></td><td><div class="product-name">${esc(p.name)}</div><div class="product-code">PRD-${pad(p.id)}</div></td><td><span class="category">${esc(p.technology_category)}</span></td><td>${esc(p.product_form)}</td><td>${esc(p.person_in_charge||'-')}</td><td><span class="status ${STATUS_CLASS[p.development_status]||'prototype'}">${esc(p.development_status)}</span></td><td>${fmtDate(p.created_at)}</td><td><div class="row-actions"><button class="icon-btn" data-edit="${p.id}" title="Ubah ${esc(p.name)}" aria-label="Ubah ${esc(p.name)}" type="button">${icon('edit')}</button><button class="icon-btn del" data-del="${p.id}" title="Hapus ${esc(p.name)}" aria-label="Hapus ${esc(p.name)}" type="button">${icon('trash')}</button></div></td></tr>`).join('');
  flashId=null;
}

function showEmpty(html){$('emptyMessage').innerHTML=html;$('emptyMessage').hidden=!html}

async function load(){
  const mine=++seq;
  loadController?.abort();
  loadController=new AbortController();
  try{
    const res=await api('/admin/products?'+query(),{signal:loadController.signal});
    if(mine!==seq)return;
    if(!res.data.length&&res.meta.current_page>1){state.page=res.meta.last_page||1;return load()}
    rows=res.data;renderRows(res.meta);
    const filtered=state.search||state.category||state.type||state.status;
    showEmpty(rows.length?'':icon('inbox')+(filtered?'Produk tidak ditemukan. Ubah kata kunci atau filter.':'Belum ada produk. Klik "Tambah Produk" untuk memulai.'));
    renderPager($('pager'),res.meta,p=>{state.page=p;load()});
  }catch(err){
    if(mine!==seq)return;
    if(err.name==='AbortError')return;
    rows=[];$('productTable').innerHTML='';$('pager').innerHTML='';
    showEmpty(icon('alert')+'Data produk tidak dapat dimuat.');toast(err.message,'error');
  }finally{if(mine===seq)$('tableWrap').classList.remove('loading')}
}

function setCategoryOptions(names){
  $('categoryFilter').innerHTML='<option value="">Semua Kategori</option>'+names.map(n=>`<option>${esc(n)}</option>`).join('');
  $('fCategory').innerHTML=names.map(n=>`<option>${esc(n)}</option>`).join('');
  $('categoryHint').hidden=names.length>0;
}

function splitItems(value){
  return value.split(/[\n,]/).map(item=>item.trim()).filter(Boolean);
}

function addProductComponent(component={name:'',description:''}){
  const row=document.createElement('div');
  row.className='component-item';
  row.dataset.productComponent='';
  row.innerHTML=`<div class="field"><label>Nama komponen</label><input data-product-component-name maxlength="255" value="${esc(component.name||'')}" placeholder="Contoh: ESP32"></div>
    <div class="field"><label>Penjelasan</label><textarea data-product-component-description maxlength="5000" placeholder="Jelaskan fungsi komponen">${esc(component.description||'')}</textarea></div>
    <button class="icon-btn del" type="button" data-remove-product-component aria-label="Hapus komponen">${icon('trash')}</button>`;
  $('productComponents').appendChild(row);
}

function addProductMember(name=''){
  const row=document.createElement('div');
  row.className='product-member-item';
  row.dataset.productMember='';
  row.innerHTML=`<input data-product-member-name maxlength="255" value="${esc(name)}" placeholder="Nama anggota tim" aria-label="Nama anggota tim">
    <button class="icon-btn del" type="button" data-remove-product-member aria-label="Hapus anggota">${icon('trash')}</button>`;
  $('productTeam').appendChild(row);
}

function collectProductComponents(){
  const components=[];
  $('productComponents').querySelectorAll('[data-product-component]').forEach(row=>{
    const name=row.querySelector('[data-product-component-name]').value.trim();
    const description=row.querySelector('[data-product-component-description]').value.trim();
    if(!name&&!description)return;
    if(!name||!description)throw new Error('Nama dan penjelasan setiap komponen harus diisi.');
    components.push({name,description});
  });
  return components;
}

function collectProductMembers(){
  return [...$('productTeam').querySelectorAll('[data-product-member-name]')]
    .map(input=>input.value.trim()).filter(Boolean).map(name=>({name}));
}

function openForm(p){
  editingId=p?p.id:null;
  form.reset();clearErrors(form);
  editedImageFile=null;
  currentProductImage=p?.image_url?{url:p.image_url,name:p.name}:null;
  $('editImageBtn').disabled=!currentProductImage;
  renderImagePreview();
  $('productDlgTitle').textContent=p?'Ubah produk':'Tambah produk';
  $('saveBtn').textContent=p?'Simpan perubahan':'Simpan produk';
  if(p)FIELDS.forEach(k=>{form.elements[k].value=p[k]??''});
  const stack=p?.tech_stack||{};
  $('fLanguages').value=(stack.languages||[]).join('\n');
  $('fFrameworks').value=(stack.frameworks||[]).join('\n');
  $('fTools').value=(stack.tools||[]).join('\n');
  $('productComponents').innerHTML='';
  const components=Array.isArray(p?.hardware_components)?p.hardware_components:[];
  if(components.length)components.forEach(addProductComponent);else addProductComponent();
  $('productTeam').innerHTML='';
  const members=Array.isArray(p?.team_members)?p.team_members:[];
  if(members.length)members.forEach(member=>addProductMember(member.name));else addProductMember();
  $('fSourceLinks').value=(p?.source_links||[]).join('\n');
  $('fDemoLinks').value=(p?.demo_links||[]).join('\n');
  const documents=p?.documents||{};
  const availableDocuments=Object.entries(documents);
  $('currentDocuments').hidden=availableDocuments.length===0;
  $('currentDocuments').innerHTML=availableDocuments.map(([kind,document])=>`<a href="${esc(document.download_url)}">${esc(kind==='manual-book'?'Manual book':'Dokumen HAKI')}: ${esc(document.original_name)}</a>`).join('<br>');
  $('manualBookHint').textContent=documents['manual-book']?'Manual book tersedia. Unggah file baru jika ingin menggantinya. PDF, dokumen Office, atau gambar; maksimal 10 MB.':'Opsional. PDF, dokumen Office, atau gambar; maksimal 10 MB.';
  $('hakiFileHint').textContent=documents.haki?'Dokumen HAKI tersedia. Unggah file baru jika ingin menggantinya. PDF, dokumen Office, atau gambar; maksimal 10 MB.':'Opsional. PDF, dokumen Office, atau gambar; maksimal 10 MB.';
  dlg.showModal();$('fName').focus();
}

function resetFilters(){
  Object.assign(state,{page:1,search:'',category:'',type:'',status:''});
  $('searchInput').value='';$('categoryFilter').value='';$('typeFilter').value='';$('statusFilter').value='';
}

form.addEventListener('submit',async e=>{
  e.preventDefault();clearErrors(form);
  let hardwareComponents;
  try{hardwareComponents=collectProductComponents()}
  catch(error){toast(error.message,'error');return}
  const btn=$('saveBtn'),isEdit=editingId!==null;btn.disabled=true;
  try{
    const body=new FormData();
    Object.entries(formValues(form)).forEach(([key,value])=>{if(!['image','manual_book_file','haki_file'].includes(key))body.append(key,value??'')});
    const image=$('fImage').files[0];
    if(editedImageFile)body.append('image',editedImageFile);
    else if(image)body.append('image',image);
    const manualBook=$('fManualBook').files[0];
    if(manualBook)body.append('manual_book_file',manualBook);
    const hakiFile=$('fHakiFile').files[0];
    if(hakiFile)body.append('haki_file',hakiFile);
    body.append('_team_members_json',JSON.stringify(collectProductMembers()));
    body.append('_source_links_json',JSON.stringify(splitItems($('fSourceLinks').value)));
    body.append('_demo_links_json',JSON.stringify(splitItems($('fDemoLinks').value)));
    body.append('_tech_stack_json',JSON.stringify({
      languages:splitItems($('fLanguages').value),
      frameworks:splitItems($('fFrameworks').value),
      tools:splitItems($('fTools').value)
    }));
    body.append('_hardware_components_json',JSON.stringify(hardwareComponents));
    if(isEdit)body.append('_method','PATCH');
    const res=await api(isEdit?'/products/'+editingId:'/products',{method:'POST',body});
    dlg.close();flashId=res.data.id;
    if(!isEdit)resetFilters();
    toast(isEdit?'Produk diperbarui':'Produk ditambahkan');
    await load();
  }catch(err){
    if(err.status===422&&showErrors(form,err.errors))return;
    toast(err.message,'error');
  }finally{btn.disabled=false}
});

document.querySelectorAll('[data-close]').forEach(b=>b.addEventListener('click',()=>b.closest('dialog').close()));
$('openAdd').addEventListener('click',()=>openForm(null));
$('fImage').addEventListener('change',event=>{
  editedImageFile=null;
  const image=event.currentTarget.files[0]||null;
  $('editImageBtn').disabled=!image&&!currentProductImage;
  renderImagePreview(image);
});
$('editImageBtn').addEventListener('click',openImageEditor);
$('imageZoom').addEventListener('input',event=>{
  if(!cropState.image)return;
  const oldScale=cropScale();
  const centerX=(cropCanvas.width/2-cropState.offsetX)/oldScale;
  const centerY=(cropCanvas.height/2-cropState.offsetY)/oldScale;
  cropState.zoom=Number(event.currentTarget.value);
  const newScale=cropScale();
  cropState.offsetX=cropCanvas.width/2-centerX*newScale;
  cropState.offsetY=cropCanvas.height/2-centerY*newScale;
  constrainCropPosition();
  drawCropPreview();
});
cropCanvas.addEventListener('pointerdown',event=>{
  if(!cropState.image)return;
  cropState.dragging=true;
  cropState.pointerX=event.clientX;
  cropState.pointerY=event.clientY;
  cropCanvas.classList.add('dragging');
  cropCanvas.setPointerCapture(event.pointerId);
});
cropCanvas.addEventListener('pointermove',event=>{
  if(!cropState.dragging)return;
  const bounds=cropCanvas.getBoundingClientRect();
  cropState.offsetX+=(event.clientX-cropState.pointerX)*cropCanvas.width/bounds.width;
  cropState.offsetY+=(event.clientY-cropState.pointerY)*cropCanvas.height/bounds.height;
  cropState.pointerX=event.clientX;
  cropState.pointerY=event.clientY;
  constrainCropPosition();
  drawCropPreview();
});
['pointerup','pointercancel'].forEach(eventName=>cropCanvas.addEventListener(eventName,()=>{
  cropState.dragging=false;
  cropCanvas.classList.remove('dragging');
}));
$('applyImageEdit').addEventListener('click',saveImageCrop);
imageEditorDlg.addEventListener('close',()=>{
  cropState.image=null;
  cropState.sourceFile=null;
  cropState.dragging=false;
});
dlg.addEventListener('close',()=>{
  if(imagePreviewUrl){
    URL.revokeObjectURL(imagePreviewUrl);
    imagePreviewUrl=null;
  }
  editedImageFile=null;
});

$('addProductComponent').addEventListener('click',()=>addProductComponent());
$('addProductMember').addEventListener('click',()=>addProductMember());
$('productComponents').addEventListener('click',event=>{
  const button=event.target.closest('[data-remove-product-component]');
  if(button)button.closest('[data-product-component]').remove();
});
$('productTeam').addEventListener('click',event=>{
  const button=event.target.closest('[data-remove-product-member]');
  if(button)button.closest('[data-product-member]').remove();
});

$('productTable').addEventListener('click',async e=>{
  const ed=e.target.closest('[data-edit]'),del=e.target.closest('[data-del]');
  if(ed)return openForm(rows.find(p=>p.id===+ed.dataset.edit));
  if(!del)return;
  const p=rows.find(r=>r.id===+del.dataset.del);
  if(!await confirmDialog(`Arsipkan produk "${p.name}"? Data dan dokumennya akan tetap tersimpan.`,{title:'Arsipkan produk',okText:'Arsipkan'}))return;
  try{await api('/products/'+p.id,{method:'DELETE'});toast('Produk diarsipkan dan disembunyikan dari katalog');await load()}
  catch(err){toast(err.message,'error')}
});

$('searchInput').addEventListener('input',debounce(e=>{state.search=e.target.value.trim();state.page=1;load()}));
[['categoryFilter','category'],['typeFilter','type'],['statusFilter','status']].forEach(([id,key])=>$(id).addEventListener('change',e=>{state[key]=e.target.value;state.page=1;load()}));
document.querySelectorAll('[data-product-sort]').forEach(button=>button.addEventListener('click',()=>sortProductsBy(button.dataset.productSort)));
updateSortIndicators();

(async function init(){
  setCategoryOptions(window.__initialCategoryNames||[]);
  const url=new URLSearchParams(location.search);
  state.search=url.get('search')||'';
  state.category=url.get('technology_category')||'';
  state.type=['hardware','software'].includes(url.get('product_type'))?url.get('product_type'):'';
  state.status=url.get('in_development')==='1'?'dev':(url.get('development_status')||'');
  $('searchInput').value=state.search;$('typeFilter').value=state.type;
  if(state.category&&![...$('categoryFilter').options].some(o=>o.value===state.category))$('categoryFilter').insertAdjacentHTML('beforeend',`<option>${esc(state.category)}</option>`);
  $('categoryFilter').value=state.category;$('statusFilter').value=state.status;
  if(state.status&&$('statusFilter').value!==state.status)state.status='';

  const initial=window.__initialProductPage;
  if(initial){
    state.page=initial.meta?.current_page||1;state.perPage=initial.meta?.per_page||10;
    rows=initial.data||[];renderRows(initial.meta);
    const filtered=state.search||state.category||state.type||state.status;
    showEmpty(rows.length?'':icon('inbox')+(filtered?'Produk tidak ditemukan. Ubah kata kunci atau filter.':'Belum ada produk. Klik "Tambah Produk" untuk memulai.'));
    renderPager($('pager'),initial.meta,page=>{state.page=page;load()});
  }else{load()}
  if(url.get('edit')){
    try{
      const response=await api('/admin/products/'+encodeURIComponent(url.get('edit')));
      openForm(response.data);
      url.delete('edit');
      const remaining=url.toString();
      history.replaceState(null,'',location.pathname+(remaining?'?'+remaining:''));
    }catch(error){toast(error.message,'error')}
  }else if(url.get('add')==='1'){
    history.replaceState(null,'',location.pathname);
    openForm(null);
  }
})();
</script>
@endverbatim
@endpush
