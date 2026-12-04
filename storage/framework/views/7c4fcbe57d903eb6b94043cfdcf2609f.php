
<?php use \App\Models\Product; ?>

<?php $__env->startSection('title', 'Legalitas'); ?>
<?php $__env->startSection('heading', 'Legalitas'); ?>

<?php $__env->startSection('content'); ?>
  <section class="card">
    <div class="content-header">
      <div>
        <h3>Legalitas dan HAKI Produk</h3>
        <p>Pantau status pengajuan HAKI, jenis hak kekayaan intelektual, dan nomor pendaftarannya.</p>
      </div>
    </div>
    <div class="filters">
      <div class="search">
        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?>
        <input type="search" id="searchInput" placeholder="Cari nama produk..." aria-label="Cari nama produk">
      </div>
      <select id="statusFilter" aria-label="Filter status HAKI">
        <option value="">Semua Status HAKI</option>
        <?php $__currentLoopData = Product::HAKI_STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($status); ?>"><?php echo e($status); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('dialogs'); ?>
<dialog id="legalityDlg" aria-labelledby="legalityDlgTitle">
  <form id="legalityForm" novalidate>
    <div class="modal-head">
      <h3 id="legalityDlgTitle">Ubah legalitas produk</h3>
      <button class="modal-x" type="button" data-close aria-label="Tutup"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></button>
    </div>
    <div class="modal-body">
      <div class="field">
        <p class="product-code">Produk</p>
        <p class="product-name" id="productName"></p>
      </div>
      <div class="field">
        <label for="hakiStatus">Status HAKI <span class="req">*</span></label>
        <select id="hakiStatus" name="haki_status" required>
          <?php $__currentLoopData = Product::HAKI_STATUSES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($status); ?>"><?php echo e($status); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
    </div>
    <div class="modal-foot">
      <button class="btn btn-light" type="button" data-close>Batal</button>
      <button class="btn btn-primary" type="submit" id="saveLegality">Simpan legalitas</button>
    </div>
  </form>
</dialog>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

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
  $('tableWrap').classList.add('loading');

  try{
    const query=new URLSearchParams({page:state.page,per_page:state.perPage});
    if(state.search)query.set('search',state.search);
    if(state.status)query.set('haki_status',state.status);

    const response=await api('/products?'+query);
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
  }finally{
    if(mine===seq)$('tableWrap').classList.remove('loading');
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
  const body={
    haki_status:$('hakiStatus').value,
    haki_type:$('hakiType').value.trim()||null,
    haki_number:$('hakiNumber').value.trim()||null
  };
  const button=$('saveLegality');
  button.disabled=true;

  try{
    await api('/products/'+editingProductId,{method:'PATCH',body});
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

load();
</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Sistem_Pendataan_Produk\resources\views/partials/legalitas.blade.php ENDPATH**/ ?>