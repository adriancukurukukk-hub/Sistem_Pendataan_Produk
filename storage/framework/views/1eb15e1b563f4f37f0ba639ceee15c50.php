<?php $__env->startSection('title', 'Techstack'); ?>
<?php $__env->startSection('heading', 'Techstack'); ?>

<?php $__env->startSection('content'); ?>
  <section class="card">
    <div class="content-header">
      <div>
        <h3>Dokumentasi Techstack</h3>
        <p>Kelola bahasa pemrograman, fungsi, cara kerja, dan komponen yang digunakan setiap produk.</p>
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
            <th>Produk</th>
            <th>Bahasa Pemrograman</th>
            <th>Framework</th>
            <th>Tools</th>
            <th>Aspek Teknis</th>
            <th>Komponen dan Penjelasan</th>
            <th class="right">Aksi</th>
          </tr>
        </thead>
        <tbody id="techStackTable"></tbody>
      </table>
      <div class="empty" id="emptyMessage" hidden></div>
    </div>
    <div class="pager" id="pager"></div>
  </section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('dialogs'); ?>
<dialog id="techstackDlg" class="wide" aria-labelledby="techstackDlgTitle">
  <form id="techstackForm" novalidate>
    <div class="modal-head">
      <h3 id="techstackDlgTitle">Ubah dokumentasi teknis</h3>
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
    <div class="modal-body form-grid">
      <div class="field full">
        <p class="product-code">Produk</p>
        <p class="product-name" id="productName"></p>
      </div>
      <div class="field full">
        <label for="mainFunction">Fungsi utama</label>
        <textarea id="mainFunction" name="main_function" maxlength="20000" placeholder="Jelaskan fungsi utama produk"></textarea>
      </div>
      <div class="field full">
        <label for="howItWorks">Aspek teknis dan cara kerja</label>
        <textarea id="howItWorks" name="how_it_works" maxlength="20000" placeholder="Jelaskan alur kerja, proses, dan aspek teknis produk"></textarea>
      </div>
      <div class="field">
        <label for="languages">Bahasa pemrograman</label>
        <textarea id="languages" maxlength="5000" placeholder="Contoh: PHP, JavaScript"></textarea>
        <div class="hint">Pisahkan setiap bahasa dengan koma atau baris baru.</div>
      </div>
      <div class="field">
        <label for="frameworks">Framework</label>
        <textarea id="frameworks" maxlength="5000" placeholder="Contoh: Laravel, Vue"></textarea>
        <div class="hint">Pisahkan setiap framework dengan koma atau baris baru.</div>
      </div>
      <div class="field full">
        <label for="tools">Tools</label>
        <textarea id="tools" maxlength="5000" placeholder="Contoh: Git, MySQL"></textarea>
        <div class="hint">Pisahkan setiap tools dengan koma atau baris baru.</div>
      </div>
      <div class="field full">
        <label>Komponen perangkat keras</label>
        <div id="componentsList"></div>
        <button class="btn btn-light" id="addComponent" type="button"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Tambah komponen</button>
      </div>
    </div>
    <div class="modal-foot">
      <button class="btn btn-light" type="button" data-close>Batal</button>
      <button class="btn btn-primary" type="submit" id="saveTechstack">Simpan dokumentasi</button>
    </div>
  </form>
</dialog>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script>
const state={page:1,perPage:10,search:''};
let rows=[],seq=0,editingProductId=null;
const dlg=$('techstackDlg'),form=$('techstackForm');
const stackGroups=[
  ['languages','Bahasa pemrograman'],
  ['frameworks','Framework'],
  ['tools','Tools']
];

function renderTags(items){
  return items.length?items.map(item=>`<span class="category">${esc(item)}</span>`).join(' '):'<span class="product-code">—</span>';
}

function renderComponents(components){
  if(!components.length)return '<span class="product-code">Belum ada komponen</span>';
  return components.map(component=>`<div><b>${esc(component.name)}</b><div class="cell-desc">${esc(component.description)}</div></div>`).join('');
}

function renderRows(){
  $('techStackTable').innerHTML=rows.map(product=>{
    const stack=product.tech_stack||{};
    const stackColumns=stackGroups.map(([key])=>renderTags(Array.isArray(stack[key])?stack[key]:[]));
    const technicalDetails=[
      product.main_function?`<div><b>Fungsi:</b> ${esc(product.main_function)}</div>`:'',
      product.how_it_works?`<div><b>Cara kerja:</b> ${esc(product.how_it_works)}</div>`:''
    ].filter(Boolean).join('');
    const components=Array.isArray(product.hardware_components)?product.hardware_components:[];

    return `<tr>
      <td><div class="product-name">${esc(product.name)}</div><div class="product-code">${esc(product.technology_category||'')}</div></td>
      ${stackColumns.map(column=>`<td>${column}</td>`).join('')}
      <td><div class="cell-desc">${technicalDetails||'Belum diisi'}</div></td>
      <td>${renderComponents(components)}</td>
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
    $('techStackTable').innerHTML='';
    $('pager').innerHTML='';
    showEmpty(icon('alert')+'Data aspek teknis tidak dapat dimuat.');
    toast(error.message,'error');
  }finally{
    if(mine===seq)$('tableWrap').classList.remove('loading');
  }
}

function splitItems(value){
  return value.split(/[\n,]/).map(item=>item.trim()).filter(Boolean);
}

function addComponentRow(component={name:'',description:''}){
  const row=document.createElement('div');
  row.className='component-item';
  row.dataset.component='';
  row.innerHTML=`
    <div class="field">
      <label>Nama komponen</label>
      <input data-component-name maxlength="255" value="${esc(component.name||'')}" placeholder="Contoh: ESP32">
    </div>
    <div class="field">
      <label>Penjelasan</label>
      <textarea data-component-description maxlength="5000" placeholder="Jelaskan fungsi komponen">${esc(component.description||'')}</textarea>
    </div>
    <button class="icon-btn del" type="button" data-remove-component aria-label="Hapus komponen"><svg class="icon" aria-hidden="true" focusable="false"><use href="#i-trash"/></svg></button>`;
  $('componentsList').appendChild(row);
}

function openForm(product){
  editingProductId=product.id;
  form.reset();
  clearErrors(form);
  $('productName').textContent=product.name;
  $('languages').value=(product.tech_stack?.languages||[]).join('\n');
  $('frameworks').value=(product.tech_stack?.frameworks||[]).join('\n');
  $('tools').value=(product.tech_stack?.tools||[]).join('\n');
  $('mainFunction').value=product.main_function||'';
  $('howItWorks').value=product.how_it_works||'';
  $('componentsList').innerHTML='';
  const components=Array.isArray(product.hardware_components)?product.hardware_components:[];
  if(components.length)components.forEach(addComponentRow);else addComponentRow();
  dlg.showModal();
  $('mainFunction').focus();
}

function collectComponents(){
  const components=[];
  $('componentsList').querySelectorAll('[data-component]').forEach(row=>{
    const name=row.querySelector('[data-component-name]').value.trim();
    const description=row.querySelector('[data-component-description]').value.trim();
    if(!name&&!description)return;
    if(!name||!description)throw new Error('Nama dan penjelasan setiap komponen harus diisi.');
    components.push({name,description});
  });
  return components;
}

$('techStackTable').addEventListener('click',event=>{
  const button=event.target.closest('[data-edit]');
  if(button){
    const product=rows.find(item=>item.id===Number(button.dataset.edit));
    if(product)openForm(product);
  }
});

$('componentsList').addEventListener('click',event=>{
  const button=event.target.closest('[data-remove-component]');
  if(button)button.closest('[data-component]').remove();
});

$('addComponent').addEventListener('click',()=>addComponentRow());
document.querySelectorAll('[data-close]').forEach(button=>button.addEventListener('click',()=>button.closest('dialog').close()));

form.addEventListener('submit',async event=>{
  event.preventDefault();
  clearErrors(form);

  let hardwareComponents;
  try{
    hardwareComponents=collectComponents();
  }catch(error){
    toast(error.message,'error');
    return;
  }

  const button=$('saveTechstack');
  button.disabled=true;
  const body={
    main_function:$('mainFunction').value.trim()||null,
    how_it_works:$('howItWorks').value.trim()||null,
    tech_stack:{
      languages:splitItems($('languages').value),
      frameworks:splitItems($('frameworks').value),
      tools:splitItems($('tools').value)
    },
    hardware_components:hardwareComponents
  };

  try{
    await api('/products/'+editingProductId,{method:'PATCH',body});
    dlg.close();
    toast('Dokumentasi aspek teknis disimpan');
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

load();
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Sistem_Pendataan_Produk\resources\views/partials/techstack.blade.php ENDPATH**/ ?>