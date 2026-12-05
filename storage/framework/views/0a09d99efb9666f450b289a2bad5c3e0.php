

<?php $__env->startSection('title', 'Identitas Produk'); ?>
<?php $__env->startSection('heading', 'Identitas Produk'); ?>

<?php $__env->startSection('content'); ?>
  <section class="card">
    <div class="content-header">
      <div>
        <h3>Data Identitas Produk</h3>
        <p>Informasi cara kerja, waktu pembuatan, engineer, dan status HAKI produk.</p>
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
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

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
  $('tableWrap').classList.add('loading');

  try{
    const query=new URLSearchParams({page:state.page,per_page:state.perPage});
    if(state.search)query.set('search',state.search);

    const response=await api('/products?'+query);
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

load();
</script>

<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Sistem_Pendataan_Produk\resources\views/identitasproduk.blade.php ENDPATH**/ ?>