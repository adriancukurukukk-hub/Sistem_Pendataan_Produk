<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('heading', 'Dashboard'); ?>
<?php $__env->startSection('page-class', 'page-dashboard'); ?>

<?php $__env->startSection('content'); ?>
  <section class="hero">
    <h1 id="greeting">Selamat datang</h1>
    <p>Pantau semua produk perangkat keras dan perangkat lunak AI Center UCIC dalam satu tempat. Pantau progres, cari produk, dan tambahkan produk baru.</p>
    <div class="hero-actions">
      <a class="btn btn-yellow" href="<?php echo e(route('pages.products', ['add' => 1])); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Tambah produk</a>
      <a class="btn btn-ghost" href="<?php echo e(route('pages.products')); ?>">Lihat data produk <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-right']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-right']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></a>
    </div>
    <svg class="circuit" viewBox="0 0 400 190" preserveAspectRatio="xMaxYMid meet" aria-hidden="true">
      <path class="c-yellow" d="M60 70H250M120 70L170 120H300"/>
      <path class="c-yellow flow" style="stroke:#fff" d="M60 70H250M120 70L170 120H300"/>
      <path class="c-white" d="M40 150H130L165 175H280"/>
      <circle class="node-y node-pulse" cx="60" cy="70" r="13"/>
      <circle class="node-w" cx="270" cy="70" r="12" style="stroke:var(--yellow)"/>
      <circle class="node-y" cx="320" cy="120" r="14"/>
      <circle class="node-w" cx="30" cy="150" r="15"/>
      <circle class="node-w node-pulse" cx="300" cy="175" r="11" style="animation-delay:-1.2s"/>
    </svg>
  </section>

  <section class="stats" aria-label="Filter produk">
    <button class="stat-card" type="button" data-product-filter="all" aria-pressed="true"><div class="stat-top"><p>Total Produk</p><div class="stat-icon"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'package']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'package']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></div></div><h3 data-count="total">0</h3></button>
    <button class="stat-card" type="button" data-product-filter="hardware" aria-pressed="false"><div class="stat-top"><p>Perangkat Keras</p><div class="stat-icon"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'cpu']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'cpu']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></div></div><h3 data-count="hardware">0</h3></button>
    <button class="stat-card" type="button" data-product-filter="software" aria-pressed="false"><div class="stat-top"><p>Perangkat Lunak</p><div class="stat-icon"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'code']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'code']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></div></div><h3 data-count="software">0</h3></button>
    <div class="stat-card-group status-filter-group" id="developmentStatusGroup">
      <button class="stat-card" id="developmentStatusTrigger" type="button" data-product-filter="in_development" aria-pressed="false" aria-haspopup="true" aria-expanded="false" aria-controls="developmentStatusMenu"><div class="stat-top"><p>Status Pengembangan</p><div class="stat-icon"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'clock']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'clock']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></div></div><h3 data-count="in_development">0</h3></button>
      <div class="status-dropdown" id="developmentStatusMenu" aria-label="Filter berdasarkan status pengembangan">
        <?php $__currentLoopData = ['Belum Selesai', 'Selesai', 'Konsep', 'Revisi', 'Prototipe', 'Uji Coba', 'Tidak Aktif']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php if(in_array($status, \App\Models\Product::DEVELOPMENT_STATUSES, true)): ?>
            <button type="button" data-development-status="<?php echo e($status); ?>" aria-pressed="false">
              <span><?php echo e($status); ?></span><span class="status-count" data-status-count="<?php echo e($status); ?>">0</span>
            </button>
          <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
  </section>

  <section class="card dashboard-products" id="dashboardProductsSection" aria-labelledby="dashboardProductTitle">
    <div class="content-header">
      <div><h3 id="dashboardProductTitle">Semua Produk</h3><p id="dashboardProductSummary">Memuat daftar produk...</p></div>
      <a class="btn btn-light" href="<?php echo e(route('pages.products')); ?>">Kelola data produk <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-right']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-right']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></a>
    </div>
    <div class="table-wrapper loading" id="dashboardProductsWrap">
      <table>
        <thead><tr><th>No.</th><th>Gambar</th><th>Nama Produk</th><th>Kategori</th><th>Bentuk</th><th>Status</th></tr></thead>
        <tbody id="dashboardProductTable"></tbody>
      </table>
      <div class="empty" id="dashboardProductEmpty">Memuat produk...</div>
    </div>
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
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>

<script>
const COLORS={'Konsep':'#b7cdee','Prototipe':'#8fb3e3','Uji Coba':'#f1c740','Revisi':'#f7dd8b','Belum Selesai':'#5b8dd0','Selesai':'#1853a3','Tidak Aktif':'#cbd5e1'};
const DEVELOPMENT_STATUSES=Array.from(document.querySelectorAll('[data-development-status]'),button=>button.dataset.developmentStatus);
const PRODUCT_FILTERS={
  all:{title:'Semua Produk',description:'Seluruh produk yang tersedia.'},
  hardware:{title:'Produk Perangkat Keras',description:'Produk dengan bentuk perangkat keras atau robot.'},
  software:{title:'Produk Perangkat Lunak',description:'Produk berbentuk perangkat lunak.'},
  in_development:{title:'Produk Dalam Pengembangan',description:'Produk yang masih dalam proses pengembangan.'}
};
const PRODUCT_STATUS_CLASS={'Selesai':'completed','Uji Coba':'testing','Revisi':'testing','Tidak Aktif':'inactive'};
const shown={};
let productRequest=0;

function countUp(el,to){
  const from=shown[el.dataset.count]??0;shown[el.dataset.count]=to;
  const t0=performance.now(),dur=900;
  (function f(t){const p=Math.min((t-t0)/dur,1);el.textContent=Math.round(from+(to-from)*(1-Math.pow(1-p,3)));if(p<1)requestAnimationFrame(f)})(t0);
}

function render(d){
  document.querySelectorAll('[data-count]').forEach(el=>countUp(el,d[el.dataset.count]));
  document.querySelectorAll('[data-status-count]').forEach(el=>{
    el.textContent=d.by_status[el.dataset.statusCount]??0;
  });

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

function renderDashboardProducts(products,filter){
  const definition=PRODUCT_FILTERS[filter]||{title:`Status ${filter}`,description:`Produk dengan status ${filter}.`};
  $('dashboardProductTitle').textContent=definition.title;
  $('dashboardProductSummary').textContent=`${definition.description} Menampilkan ${products.length} produk.`;
  $('dashboardProductTable').innerHTML=products.map((product,index)=>`<tr>
    <td>${pad(index+1,2)}</td>
    <td><div class="product-thumb">${product.image_url?`<img src="${esc(product.image_url)}" alt="Gambar ${esc(product.name)}" loading="lazy">`:icon('package')}</div></td>
    <td><div class="product-name">${esc(product.name)}</div><div class="product-code">PRD-${pad(product.id)}</div></td>
    <td><span class="category">${esc(product.technology_category)}</span></td>
    <td>${esc(product.product_form)}</td>
    <td><span class="status ${PRODUCT_STATUS_CLASS[product.development_status]||'prototype'}">${esc(product.development_status)}</span></td>
  </tr>`).join('');
  $('dashboardProductEmpty').hidden=products.length>0;
  $('dashboardProductEmpty').innerHTML=icon('inbox')+'Belum ada produk pada pilihan ini.';
}

async function loadDashboardProducts(filter){
  const mine=++productRequest;
  const definition=PRODUCT_FILTERS[filter]||{title:`Status ${filter}`,description:`Produk dengan status ${filter}.`};
  const wrapper=$('dashboardProductsWrap');
  wrapper.classList.add('loading');
  $('dashboardProductTitle').textContent=definition.title;
  $('dashboardProductSummary').textContent='Memuat daftar produk...';
  $('dashboardProductTable').innerHTML='';
  $('dashboardProductEmpty').hidden=false;
  $('dashboardProductEmpty').textContent='Memuat produk...';

  try{
    const products=[];
    let page=1,lastPage=1;
    do{
      const query=new URLSearchParams({page,per_page:100});
      if(filter==='hardware'||filter==='software')query.set('product_type',filter);
      if(filter==='in_development')query.set('in_development','1');
      if(DEVELOPMENT_STATUSES.includes(filter))query.set('development_status',filter);
      const response=await api('/products?'+query.toString());
      if(mine!==productRequest)return;
      products.push(...response.data);
      lastPage=response.meta.last_page;
      page++;
    }while(page<=lastPage);

    if(mine===productRequest)renderDashboardProducts(products,filter);
  }catch(error){
    if(mine!==productRequest)return;
    $('dashboardProductSummary').textContent='Daftar produk tidak dapat dimuat.';
    $('dashboardProductEmpty').innerHTML=icon('alert')+'Gagal memuat produk.';
    $('dashboardProductEmpty').hidden=false;
    toast(error.message,'error');
  }finally{
    if(mine===productRequest)wrapper.classList.remove('loading');
  }
}

function selectProductFilter(filter){
  document.querySelectorAll('[data-product-filter]').forEach(button=>{
    const selected=button.dataset.productFilter===filter
      ||(DEVELOPMENT_STATUSES.includes(filter)&&button.dataset.productFilter==='in_development');
    button.setAttribute('aria-pressed',String(selected));
    const group=button.closest('.stat-card-group');
    if(group)group.classList.toggle('is-selected',selected);
  });
  document.querySelectorAll('[data-development-status]').forEach(button=>{
    button.setAttribute('aria-pressed',String(button.dataset.developmentStatus===filter));
  });
}

document.querySelectorAll('[data-product-filter]').forEach(button=>{
  button.addEventListener('click',()=>{
    const filter=button.dataset.productFilter;
    selectProductFilter(filter);
    loadDashboardProducts(filter);
  });
});

document.querySelectorAll('[data-development-status]').forEach(button=>{
  button.addEventListener('click',()=>{
    const status=button.dataset.developmentStatus;
    selectProductFilter(status);
    loadDashboardProducts(status);
  });
});

const developmentStatusGroup=$('developmentStatusGroup');
const developmentStatusTrigger=$('developmentStatusTrigger');
const setDevelopmentStatusMenuExpanded=expanded=>{
  developmentStatusTrigger.setAttribute('aria-expanded',String(expanded));
};
developmentStatusGroup.addEventListener('pointerenter',()=>setDevelopmentStatusMenuExpanded(true));
developmentStatusGroup.addEventListener('pointerleave',()=>{
  if(!developmentStatusGroup.contains(document.activeElement))setDevelopmentStatusMenuExpanded(false);
});
developmentStatusGroup.addEventListener('focusin',()=>setDevelopmentStatusMenuExpanded(true));
developmentStatusGroup.addEventListener('focusout',event=>{
  if(!developmentStatusGroup.contains(event.relatedTarget))setDevelopmentStatusMenuExpanded(false);
});

loadDashboardProducts('all');

api('/dashboard').then(res=>render(res.data)).catch(err=>{
  toast(err.message,'error');
  $('bars').innerHTML=`<div class="empty">${icon('alert')}Data dashboard tidak dapat dimuat.</div>`;
});
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Sistem_Pendataan_Produk\resources\views/dashboard.blade.php ENDPATH**/ ?>