<?php use \App\Models\Product; ?>

<?php $__env->startSection('title', 'Data Produk'); ?>
<?php $__env->startSection('heading', 'Data Produk'); ?>

<?php $__env->startSection('content'); ?>
  <section class="card" id="produk">
    <div class="content-header">
      <div><h3>Data Produk</h3><p>Daftar produk perangkat keras dan perangkat lunak.</p></div>
      <button class="btn btn-primary" id="openAdd" type="button"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Tambah Produk</button>
    </div>
    <div class="filters">
      <div class="search"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'search']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'search']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><input type="search" id="searchInput" placeholder="Cari nama, deskripsi, atau afiliasi..." aria-label="Cari produk"></div>
      <select id="categoryFilter" aria-label="Filter kategori"><option value="">Semua Kategori</option></select>
      <select id="typeFilter" aria-label="Filter jenis">
        <option value="">Semua Jenis</option>
        <option value="hardware">Perangkat Keras</option>
        <option value="software">Perangkat Lunak</option>
      </select>
      <select id="statusFilter" aria-label="Filter status">
        <option value="">Semua Status</option>
        <option value="dev">Dalam Pengembangan</option>
        <?php $__currentLoopData = Product::DEVELOPMENT_STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option><?php echo e($status); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </div>
    <div class="table-wrapper" id="tableWrap">
      <table>
        <thead><tr><th>No.</th><th>Nama Produk</th><th>Kategori</th><th>Bentuk</th><th>Penanggung Jawab</th><th>Status</th><th>Tanggal</th><th class="right">Aksi</th></tr></thead>
        <tbody id="productTable"></tbody>
      </table>
      <div class="empty" id="emptyMessage" hidden></div>
    </div>
    <div class="pager" id="pager"></div>
  </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('dialogs'); ?>
<dialog id="productDlg" class="wide" aria-labelledby="productDlgTitle">
  <form id="productForm" novalidate>
    <div class="modal-head"><h3 id="productDlgTitle">Tambah produk</h3><button class="modal-x" type="button" data-close aria-label="Tutup"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'x']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'x']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></button></div>
    <div class="modal-body form-grid">
      <div class="field full"><label for="fName">Nama produk <span class="req">*</span></label><input id="fName" name="name" required maxlength="255"></div>
      <div class="field"><label for="fCategory">Kategori <span class="req">*</span></label><select id="fCategory" name="technology_category" required></select><div class="hint" id="categoryHint" hidden>Belum ada kategori. <a href="<?php echo e(route('pages.categories')); ?>">Tambah kategori</a> terlebih dahulu.</div></div>
      <div class="field"><label for="fForm">Bentuk produk <span class="req">*</span></label><select id="fForm" name="product_form" required><?php $__currentLoopData = Product::PRODUCT_FORMS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
      <div class="field"><label for="fStatus">Status pengembangan <span class="req">*</span></label><select id="fStatus" name="development_status" required><?php $__currentLoopData = Product::DEVELOPMENT_STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
      <div class="field"><label for="fOwner">Penanggung jawab</label><input id="fOwner" name="person_in_charge" maxlength="255" placeholder="Contoh: Tim AI"></div>
      <div class="field"><label for="fLead">Lead engineer</label><input id="fLead" name="lead_engineer" maxlength="255"></div>
      <div class="field"><label for="fAffiliation">Afiliasi</label><input id="fAffiliation" name="affiliation" maxlength="255"></div>
      <div class="field"><label for="fStart">Tanggal mulai</label><input id="fStart" name="start_date" type="date"></div>
      <div class="field"><label for="fEnd">Tanggal selesai</label><input id="fEnd" name="end_date" type="date"></div>
      <div class="field"><label for="fHakiStatus">Status HAKI <span class="req">*</span></label><select id="fHakiStatus" name="haki_status" required><?php $__currentLoopData = Product::HAKI_STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
      <div class="field"><label for="fHakiType">Jenis HAKI</label><input id="fHakiType" name="haki_type" maxlength="255" placeholder="Contoh: Hak Cipta"><div class="hint">Wajib diisi jika status HAKI Terdaftar.</div></div>
      <div class="field"><label for="fHakiNumber">Nomor HAKI</label><input id="fHakiNumber" name="haki_number" maxlength="255"></div>
      <div class="field"><label for="fFunding">Sumber pendanaan</label><select id="fFunding" name="funding_source"><option value="">-</option><?php $__currentLoopData = Product::FUNDING_SOURCES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
      <div class="field"><label for="fAsset">Kepemilikan aset</label><select id="fAsset" name="asset_ownership"><option value="">-</option><?php $__currentLoopData = Product::ASSET_OWNERSHIPS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option><?php echo e($v); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
      <div class="field full"><label for="fDesc">Deskripsi</label><textarea id="fDesc" name="description" maxlength="20000"></textarea></div>
    </div>
    <div class="modal-foot">
      <button class="btn btn-light" type="button" data-close>Batal</button>
      <button class="btn btn-primary" type="submit" id="saveBtn">Simpan produk</button>
    </div>
  </form>
</dialog>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script>
const FIELDS=['name','technology_category','product_form','development_status','person_in_charge','lead_engineer','affiliation','start_date','end_date','haki_status','haki_type','haki_number','funding_source','asset_ownership','description'];
const STATUS_CLASS={'Selesai':'completed','Uji Coba':'testing','Revisi':'testing','Tidak Aktif':'inactive'};
const state={page:1,perPage:10,search:'',category:'',type:'',status:''};
let rows=[],seq=0,flashId=null,editingId=null;

const dlg=$('productDlg'),form=$('productForm');

function query(){
  const q=new URLSearchParams({page:state.page,per_page:state.perPage});
  if(state.search)q.set('search',state.search);
  if(state.category)q.set('technology_category',state.category);
  if(state.type)q.set('product_type',state.type);
  if(state.status==='dev')q.set('in_development','1');else if(state.status)q.set('development_status',state.status);
  return q.toString();
}

function renderRows(meta){
  $('productTable').innerHTML=rows.map((p,i)=>`<tr class="${p.id===flashId?'new':''}"><td>${pad(meta.from+i,2)}</td><td><div class="product-name">${esc(p.name)}</div><div class="product-code">PRD-${pad(p.id)}</div></td><td><span class="category">${esc(p.technology_category)}</span></td><td>${esc(p.product_form)}</td><td>${esc(p.person_in_charge||'-')}</td><td><span class="status ${STATUS_CLASS[p.development_status]||'prototype'}">${esc(p.development_status)}</span></td><td>${fmtDate(p.created_at)}</td><td><div class="row-actions"><button class="icon-btn" data-edit="${p.id}" title="Ubah ${esc(p.name)}" aria-label="Ubah ${esc(p.name)}" type="button">${icon('edit')}</button><button class="icon-btn del" data-del="${p.id}" title="Hapus ${esc(p.name)}" aria-label="Hapus ${esc(p.name)}" type="button">${icon('trash')}</button></div></td></tr>`).join('');
  flashId=null;
}

function showEmpty(html){$('emptyMessage').innerHTML=html;$('emptyMessage').hidden=!html}

async function load(){
  const mine=++seq;$('tableWrap').classList.add('loading');
  try{
    const res=await api('/products?'+query());
    if(mine!==seq)return;
    if(!res.data.length&&res.meta.current_page>1){state.page=res.meta.last_page||1;return load()}
    rows=res.data;renderRows(res.meta);
    const filtered=state.search||state.category||state.type||state.status;
    showEmpty(rows.length?'':icon('inbox')+(filtered?'Produk tidak ditemukan. Ubah kata kunci atau filter.':'Belum ada produk. Klik "Tambah Produk" untuk memulai.'));
    renderPager($('pager'),res.meta,p=>{state.page=p;load()});
  }catch(err){
    if(mine!==seq)return;
    rows=[];$('productTable').innerHTML='';$('pager').innerHTML='';
    showEmpty(icon('alert')+'Data produk tidak dapat dimuat.');toast(err.message,'error');
  }finally{if(mine===seq)$('tableWrap').classList.remove('loading')}
}

function setCategoryOptions(names){
  $('categoryFilter').innerHTML='<option value="">Semua Kategori</option>'+names.map(n=>`<option>${esc(n)}</option>`).join('');
  $('fCategory').innerHTML=names.map(n=>`<option>${esc(n)}</option>`).join('');
  $('categoryHint').hidden=names.length>0;
}

function openForm(p){
  editingId=p?p.id:null;
  form.reset();clearErrors(form);
  $('productDlgTitle').textContent=p?'Ubah produk':'Tambah produk';
  $('saveBtn').textContent=p?'Simpan perubahan':'Simpan produk';
  if(p)FIELDS.forEach(k=>{form.elements[k].value=p[k]??''});
  dlg.showModal();$('fName').focus();
}

function resetFilters(){
  Object.assign(state,{page:1,search:'',category:'',type:'',status:''});
  $('searchInput').value='';$('categoryFilter').value='';$('typeFilter').value='';$('statusFilter').value='';
}

form.addEventListener('submit',async e=>{
  e.preventDefault();clearErrors(form);
  const btn=$('saveBtn'),isEdit=editingId!==null;btn.disabled=true;
  try{
    const res=await api(isEdit?'/products/'+editingId:'/products',{method:isEdit?'PATCH':'POST',body:formValues(form)});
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

$('productTable').addEventListener('click',async e=>{
  const ed=e.target.closest('[data-edit]'),del=e.target.closest('[data-del]');
  if(ed)return openForm(rows.find(p=>p.id===+ed.dataset.edit));
  if(!del)return;
  const p=rows.find(r=>r.id===+del.dataset.del);
  if(!await confirmDialog(`Hapus produk "${p.name}"? Tindakan ini tidak dapat dibatalkan.`,{title:'Hapus produk'}))return;
  try{await api('/products/'+p.id,{method:'DELETE'});toast('Produk dihapus');await load()}
  catch(err){toast(err.message,'error')}
});

$('searchInput').addEventListener('input',debounce(e=>{state.search=e.target.value.trim();state.page=1;load()}));
[['categoryFilter','category'],['typeFilter','type'],['statusFilter','status']].forEach(([id,key])=>$(id).addEventListener('change',e=>{state[key]=e.target.value;state.page=1;load()}));

(async function init(){
  try{const res=await api('/categories?per_page=100');setCategoryOptions(res.data.map(c=>c.name))}
  catch(err){setCategoryOptions([]);toast(err.message,'error')}

  const url=new URLSearchParams(location.search);
  state.search=url.get('search')||'';
  state.category=url.get('technology_category')||'';
  state.type=['hardware','software'].includes(url.get('product_type'))?url.get('product_type'):'';
  state.status=url.get('in_development')==='1'?'dev':(url.get('development_status')||'');
  $('searchInput').value=state.search;$('typeFilter').value=state.type;
  if(state.category&&![...$('categoryFilter').options].some(o=>o.value===state.category))$('categoryFilter').insertAdjacentHTML('beforeend',`<option>${esc(state.category)}</option>`);
  $('categoryFilter').value=state.category;$('statusFilter').value=state.status;
  if(state.status&&$('statusFilter').value!==state.status)state.status='';

  await load();
  if(url.get('add')==='1'){history.replaceState(null,'',location.pathname);openForm(null)}
})();
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Sistem_Pendataan_Produk\resources\views/products.blade.php ENDPATH**/ ?>