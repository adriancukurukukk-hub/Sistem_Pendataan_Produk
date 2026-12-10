<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('heading', 'Dashboard'); ?>
<?php $__env->startSection('page-class', 'page-dashboard'); ?>

<?php $__env->startSection('content'); ?>
  <section class="hero">
    <h1 id="greeting">Selamat datang</h1>
    <span class="greeting-subtitle" id="greetingSubtitle">Selamat datang di UCIC AI Center.</span>
    <?php if(auth()->guard()->check()): ?>
    <?php if(auth()->user()->isAdministrator()): ?>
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
    <?php endif; ?>
    <?php endif; ?>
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

  <?php if(auth()->guard()->guest()): ?>
  <dialog class="auth-popup" id="authPopup" aria-label="Masuk atau daftar">
    <div class="auth-choice" id="authChoice">
      <h2 class="auth-choice-title">UCIC AI CENTER</h2>
      <div class="auth-radial">
        <span class="auth-orbit" aria-hidden="true"></span>
        <button class="auth-radial-logo-button" id="authRadialLogo" type="button" aria-label="Tampilkan pilihan" aria-expanded="false">
          <img class="auth-radial-logo" src="<?php echo e(asset('images/logo-cut.png')); ?>" alt="Logo UCIC AI Center">
        </button>
        <button class="auth-radial-option auth-radial-login" type="button" data-auth-choice="login">Masuk</button>
        <button class="auth-radial-option auth-radial-register" type="button" data-auth-choice="register">Daftar</button>
        <button class="auth-radial-option auth-radial-home" type="button" data-auth-choice="home">Kembali ke halaman utama</button>
      </div>
    </div>
    <div class="auth-popup-form" id="authPopupForm" hidden>
      <button class="auth-popup-back" type="button" id="authPopupBack">← Kembali ke pilihan</button>
      <iframe title="Form masuk atau daftar" src="<?php echo e(route('login', ['popup' => 1])); ?>"></iframe>
    </div>
  </dialog>
  <script>
    document.addEventListener('DOMContentLoaded',()=>{
      const popup=document.getElementById('authPopup');
      const choice=document.getElementById('authChoice');
      const form=document.getElementById('authPopupForm');
      const frame=form.querySelector('iframe');
      const radialLogo=document.getElementById('authRadialLogo');
      let menuHideTimer;
      const revealChoices=()=>{
        window.clearTimeout(menuHideTimer);
        choice.classList.add('is-revealed');
        radialLogo.setAttribute('aria-expanded','true');
      };
      const hideChoices=()=>{
        window.clearTimeout(menuHideTimer);
        menuHideTimer=window.setTimeout(()=>{
          if(choice.matches(':hover')||choice.contains(document.activeElement))return;
          choice.classList.remove('is-revealed');
          radialLogo.setAttribute('aria-expanded','false');
        },380);
      };
      radialLogo.addEventListener('pointerenter',revealChoices);
      radialLogo.addEventListener('focus',revealChoices);
      radialLogo.addEventListener('click',revealChoices);
      choice.addEventListener('pointerleave',hideChoices);
      choice.addEventListener('focusout',event=>{
        if(!choice.contains(event.relatedTarget))hideChoices();
      });
      const showAuthForm=mode=>{
        frame.src=mode==='register'?<?php echo json_encode(route('register', ['popup' => 1]), 512) ?>:<?php echo json_encode(route('login', ['popup' => 1]), 512) ?>;
        choice.hidden=true;
        form.hidden=false;
        popup.classList.add('is-authenticating');
      };
      document.querySelectorAll('[data-auth-choice]').forEach(button=>button.addEventListener('click',()=>{
        if(button.dataset.authChoice==='home'){
          popup.close();
          return;
        }
        showAuthForm(button.dataset.authChoice);
      }));
      document.getElementById('authPopupBack').addEventListener('click',()=>{
        form.hidden=true;
        choice.hidden=false;
        popup.classList.remove('is-authenticating');
      });
      document.querySelectorAll('[data-auth-open]').forEach(link=>link.addEventListener('click',event=>{
        event.preventDefault();
        showAuthForm(link.dataset.authOpen==='register'?'register':'login');
      }));
      frame.addEventListener('load',()=>{
        try { if(frame.contentWindow.location.pathname===<?php echo json_encode(route('pages.dashboard', [], false)) ?>) window.location.reload(); } catch {}
      });
      popup.addEventListener('close',()=>{
        form.hidden=true;
        choice.hidden=false;
        popup.classList.remove('is-authenticating');
        choice.classList.remove('is-revealed');
        radialLogo.setAttribute('aria-expanded','false');
      });
      popup.showModal();
    });
  </script>
  <?php endif; ?>

  <section class="stats" aria-label="Filter produk">
    <button class="stat-card" type="button" data-product-filter="all" aria-pressed="true">
      <div class="stat-top"><div class="stat-icon"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></div><h3 data-count="total">0</h3></div>
      <p>Total Produk</p><span class="stat-description">Seluruh produk yang terdaftar</span>
    </button>
    <div class="stat-card-group category-filter-group hardware-category-group" data-category-group="hardware">
      <button class="stat-card" type="button" data-product-filter="hardware" aria-pressed="false" aria-haspopup="true" aria-expanded="false" aria-controls="hardwareCategoryMenu">
        <div class="stat-top"><div class="stat-icon"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></div><h3 data-count="hardware">0</h3></div>
        <p>Perangkat Keras</p><span class="stat-description">Produk fisik dan perangkat</span>
      </button>
      <div class="category-dropdown" id="hardwareCategoryMenu" aria-label="Filter kategori perangkat keras">
        <?php $__currentLoopData = ['IoT', 'Robotika']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <button type="button" data-product-category="<?php echo e($category); ?>" aria-pressed="false">
            <span><?php echo e($category); ?></span><span class="status-count" data-category-count="<?php echo e($category); ?>">0</span>
          </button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
    <div class="stat-card-group category-filter-group software-category-group" data-category-group="software">
      <button class="stat-card" type="button" data-product-filter="software" aria-pressed="false" aria-haspopup="true" aria-expanded="false" aria-controls="softwareCategoryMenu">
        <div class="stat-top"><div class="stat-icon"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></div><h3 data-count="software">0</h3></div>
        <p>Perangkat Lunak</p><span class="stat-description">Aplikasi dan layanan digital</span>
      </button>
      <div class="category-dropdown" id="softwareCategoryMenu" aria-label="Filter kategori perangkat lunak">
        <?php $__currentLoopData = ['AI', 'Machine Learning', 'Software & application', 'Interactive Media & Games']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <button type="button" data-product-category="<?php echo e($category); ?>" aria-pressed="false">
            <span><?php echo e($category); ?></span><span class="status-count" data-category-count="<?php echo e($category); ?>">0</span>
          </button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
    <div class="stat-card-group status-filter-group" id="developmentStatusGroup">
      <button class="stat-card" id="developmentStatusTrigger" type="button" data-product-filter="in_development" aria-pressed="false" aria-haspopup="true" aria-expanded="false" aria-controls="developmentStatusMenu">
        <div class="stat-top"><div class="stat-icon"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?></div><h3 data-count="in_development">0</h3></div>
        <p>Status Pengembangan</p><span class="stat-description">Pantau progres setiap produk</span>
      </button>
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
      <?php if(auth()->guard()->check()): ?>
      <?php if(auth()->user()->isAdministrator()): ?>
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
      <?php endif; ?>
      <?php endif; ?>
    </div>
    <div class="dashboard-products-wrap loading" id="dashboardProductsWrap">
      <div class="dashboard-product-grid" id="dashboardProductGrid"></div>
      <div class="empty" id="dashboardProductEmpty">Memuat produk...</div>
    </div>
  </section>

  <section class="grid2">
    <div class="card">
      <h3>Progres produk</h3>
    <p class="sub">Klik status untuk memfilter produk di dashboard.</p>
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

<?php $__env->startSection('dialogs'); ?>
<dialog id="dashboardProductDialog" class="wide product-detail-dialog" aria-labelledby="dashboardDetailTitle">
  <div class="modal-head">
    <h3 id="dashboardDetailTitle">Detail produk</h3>
    <button class="modal-x" type="button" data-detail-close aria-label="Tutup"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
  <div class="modal-body product-detail-body" id="dashboardProductDetail"></div>
  <div class="modal-foot">
    <button class="btn btn-light" type="button" data-detail-close>Tutup</button>
    <?php if(auth()->check() && auth()->user()->isAdministrator()): ?>
    <a class="btn btn-primary" id="dashboardProductEdit" href="#">Edit produk <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
    <?php endif; ?>
  </div>
</dialog>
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
const PRODUCT_CATEGORY_FILTERS={
  hardware:['IoT','Robotika'],
  software:['AI','Machine Learning','Software & application','Interactive Media & Games']
};
const PRODUCT_STATUS_CLASS={'Selesai':'completed','Uji Coba':'testing','Revisi':'testing','Tidak Aktif':'inactive'};
const shown={};
let productRequest=0;
let dashboardProducts=[];

function getProductFilterDefinition(filter){
  if(filter.startsWith('category:')){
    const category=filter.slice('category:'.length);
    return {title:`Produk kategori ${category}`,description:`Produk dari kategori ${category}.`};
  }

  return PRODUCT_FILTERS[filter]||{title:`Status ${filter}`,description:`Produk dengan status ${filter}.`};
}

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
  $('bars').innerHTML=entries.map(([k,n])=>APP.userIsAdmin
    ?`<a class="bar-row" href="${APP.pages.products}?development_status=${encodeURIComponent(k)}"><span>${esc(k)}</span><span class="bar-track"><span class="bar-fill" style="display:block;background:${COLORS[k]||'#cbd5e1'}" data-w="${n/max*100}"></span></span><b>${n}</b></a>`
    :`<button class="bar-row" type="button" data-dashboard-status="${esc(k)}"><span>${esc(k)}</span><span class="bar-track"><span class="bar-fill" style="display:block;background:${COLORS[k]||'#cbd5e1'}" data-w="${n/max*100}"></span></span><b>${n}</b></button>`
  ).join('');
  requestAnimationFrame(()=>requestAnimationFrame(()=>document.querySelectorAll('.bar-fill').forEach(b=>b.style.width=b.dataset.w+'%')));

  let acc=0;const tot=d.total||1;
  const stops=entries.filter(([,n])=>n).map(([k,n])=>{const s=acc/tot*100;acc+=n;return `${COLORS[k]||'#cbd5e1'} ${s}% ${acc/tot*100}%`});
  $('donut').style.background=d.total?`conic-gradient(${stops.join(',')})`:'#eaf1fb';
  $('donutTotal').textContent=d.total;
  $('legend').innerHTML=entries.map(([k,n])=>`<div><i style="background:${COLORS[k]||'#cbd5e1'}"></i>${esc(k)} (${n})</div>`).join('');

  $('activity').innerHTML=d.recent.length?d.recent.map(p=>`<li><div><b>${esc(p.name)}</b> ${p.development_status==='Selesai'?'selesai':'berstatus '+esc(p.development_status)}<small>PRD-${pad(p.id)} • ${esc(p.person_in_charge||'Belum ada penanggung jawab')} • ${fmtDate(p.updated_at)}</small></div></li>`).join(''):'<li><div>Belum ada produk. Tambahkan produk pertama Anda.</div></li>';
}

function renderDashboardProducts(products,filter){
  const definition=getProductFilterDefinition(filter);
  dashboardProducts=products;
  if(filter==='all'){
    const categoryCounts=products.reduce((counts,product)=>{
      counts[product.technology_category]=(counts[product.technology_category]||0)+1;
      return counts;
    },{});
    document.querySelectorAll('[data-category-count]').forEach(element=>{
      element.textContent=categoryCounts[element.dataset.categoryCount]||0;
    });
  }
  $('dashboardProductTitle').textContent=definition.title;
  $('dashboardProductSummary').textContent=`${definition.description} Menampilkan ${products.length} produk.`;
  $('dashboardProductGrid').innerHTML=products.map(product=>{
    const description=[product.description,product.main_function]
      .map(value=>String(value??'').trim())
      .find(value=>value&&value!=='-')||'Belum ada deskripsi singkat untuk produk ini.';
    return `<button class="dashboard-product-card" type="button" data-product-detail="${product.id}" aria-label="Lihat detail ${esc(product.name)}">
    <span class="dashboard-product-image">${product.image_url?`<img src="${esc(product.image_url)}" alt="" loading="lazy">`:`<span class="dashboard-product-placeholder">${icon('package')}</span>`}
      <span class="status ${PRODUCT_STATUS_CLASS[product.development_status]||'prototype'}">${esc(product.development_status)}</span>
      <span class="dashboard-product-open">${icon('arrow-right')} Lihat produk</span>
    </span>
    <span class="dashboard-product-copy">
      <span class="dashboard-product-meta"><span>${esc(product.technology_category)}</span><span>PRD-${pad(product.id)}</span></span>
      <span class="dashboard-product-name">${esc(product.name)}</span>
      <span class="dashboard-product-description">${esc(description)}</span>
    </span>
  </button>`;
  }).join('');
  $('dashboardProductEmpty').hidden=products.length>0;
  $('dashboardProductGrid').hidden=products.length===0;
  $('dashboardProductEmpty').innerHTML=icon('inbox')+'Belum ada produk pada pilihan ini.';
}

function detailList(items){
  return items.length?`<ul>${items.map(item=>`<li>${esc(item)}</li>`).join('')}</ul>`:'<p class="product-detail-muted">Belum diisi</p>';
}

function renderProductDetail(product){
  const stack=product.tech_stack||{};
  const documentItems=Object.entries(product.documents||{});
  const componentItems=Array.isArray(product.hardware_components)?product.hardware_components:[];
  const members=Array.isArray(product.team_members)?product.team_members:[];
  const links=[
    ...(product.source_links||[]).map((url,index)=>({label:`Sumber ${index+1}`,url})),
    ...(product.demo_links||[]).map((url,index)=>({label:`Demo ${index+1}`,url}))
  ];
  const metadata=[
    ['Kategori',product.technology_category],['Bentuk produk',product.product_form],
    ['Status pengembangan',product.development_status],['Penanggung jawab',product.person_in_charge],
    ['Lead engineer',product.lead_engineer],['Afiliasi',product.affiliation],
    ['Tanggal mulai',fmtDate(product.start_date)],['Tanggal selesai',fmtDate(product.end_date)],
    ['Status HAKI',product.haki_status],['Jenis HAKI',product.haki_type],
    ['Nomor HAKI',product.haki_number],['Pendanaan',product.funding_source],
    ['Kepemilikan aset',product.asset_ownership],['Ditambahkan',fmtDate(product.created_at)],
    ['Terakhir diperbarui',fmtDate(product.updated_at)]
  ];
  const statusClass=PRODUCT_STATUS_CLASS[product.development_status]||'prototype';

  $('dashboardDetailTitle').textContent=product.name;
  if($('dashboardProductEdit'))$('dashboardProductEdit').href=`${APP.pages.products}?edit=${encodeURIComponent(product.id)}`;
  $('dashboardProductDetail').innerHTML=`
    <div class="product-detail-hero">
      <div class="product-detail-image">${product.image_url?`<img src="${esc(product.image_url)}" alt="Gambar ${esc(product.name)}">`:icon('package')}</div>
      <div><span class="product-code">PRD-${pad(product.id)} · ${esc(product.technology_category)}</span><h4>${esc(product.name)}</h4><span class="status ${statusClass}">${esc(product.development_status)}</span>
      <p>${esc(product.description||'Belum ada deskripsi produk.')}</p></div>
    </div>
    <section class="product-detail-section"><h4>Informasi produk</h4><dl class="product-detail-grid">${metadata.map(([label,value])=>`<div><dt>${esc(label)}</dt><dd>${esc(value||'—')}</dd></div>`).join('')}</dl></section>
    <section class="product-detail-section"><h4>Fungsi utama</h4><p>${esc(product.main_function||'Belum diisi')}</p></section>
    <section class="product-detail-section"><h4>Cara kerja</h4><p>${esc(product.how_it_works||'Belum diisi')}</p></section>
    <section class="product-detail-section"><h4>Tech stack</h4><dl class="product-detail-grid">
      <div><dt>Bahasa pemrograman</dt>${detailList(stack.languages||[])}</div>
      <div><dt>Framework</dt>${detailList(stack.frameworks||[])}</div>
      <div><dt>Tools</dt>${detailList(stack.tools||[])}</div>
    </dl></section>
    <section class="product-detail-section"><h4>Komponen perangkat keras</h4>${componentItems.length?`<ul class="product-detail-components">${componentItems.map(item=>`<li><b>${esc(item.name)}</b><span>${esc(item.description)}</span></li>`).join('')}</ul>`:'<p class="product-detail-muted">Belum ada komponen.</p>'}</section>
    <section class="product-detail-section"><h4>Tim produk</h4>${detailList(members.map(member=>member.name))}</section>
    <section class="product-detail-section"><h4>Tautan</h4>${links.length?`<ul>${links.map(link=>`<li><a href="${esc(link.url)}" target="_blank" rel="noopener noreferrer">${esc(link.label)} <span>${esc(link.url)}</span></a></li>`).join('')}</ul>`:'<p class="product-detail-muted">Belum ada tautan.</p>'}</section>
    <section class="product-detail-section"><h4>Dokumen</h4><p>Manual book: ${product.manual_book_available?'Tersedia':'Belum tersedia'}</p>${documentItems.length?`<ul>${documentItems.map(([kind,document])=>`<li><a href="${esc(document.download_url)}">${esc(kind==='manual-book'?'Manual book':'Bukti HAKI')} · ${esc(document.original_name)}</a></li>`).join('')}</ul>`:'<p class="product-detail-muted">Belum ada dokumen.</p>'}</section>`;
  $('dashboardProductDialog').showModal();
}

document.querySelectorAll('[data-detail-close]').forEach(button=>button.addEventListener('click',()=>button.closest('dialog').close()));
$('dashboardProductGrid').addEventListener('click',event=>{
  const card=event.target.closest('[data-product-detail]');
  if(!card)return;
  const product=dashboardProducts.find(item=>item.id===Number(card.dataset.productDetail));
  if(product)renderProductDetail(product);
});

async function loadDashboardProducts(filter){
  const mine=++productRequest;
  const definition=getProductFilterDefinition(filter);
  const categoryFilter=filter.startsWith('category:')?filter.slice('category:'.length):null;
  const wrapper=$('dashboardProductsWrap');
  wrapper.classList.add('loading');
  $('dashboardProductTitle').textContent=definition.title;
  $('dashboardProductSummary').textContent='Memuat daftar produk...';
  $('dashboardProductGrid').innerHTML='';
  $('dashboardProductGrid').hidden=true;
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
      if(categoryFilter)query.set('technology_category',categoryFilter);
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
  const selectedCategory=filter.startsWith('category:')?filter.slice('category:'.length):null;
  let selectedCategoryGroup=null;
  if(selectedCategory){
    for(const [group,categories] of Object.entries(PRODUCT_CATEGORY_FILTERS)){
      if(categories.includes(selectedCategory)){selectedCategoryGroup=group;break}
    }
  }

  document.querySelectorAll('[data-product-filter]').forEach(button=>{
    const selected=button.dataset.productFilter===filter
      ||(DEVELOPMENT_STATUSES.includes(filter)&&button.dataset.productFilter==='in_development')
      ||button.dataset.productFilter===selectedCategoryGroup;
    button.setAttribute('aria-pressed',String(selected));
    const group=button.closest('.stat-card-group');
    if(group)group.classList.toggle('is-selected',selected);
  });
  document.querySelectorAll('[data-product-category]').forEach(button=>{
    button.setAttribute('aria-pressed',String(button.dataset.productCategory===selectedCategory));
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

document.querySelectorAll('[data-product-category]').forEach(button=>{
  button.addEventListener('click',()=>{
    const filter=`category:${button.dataset.productCategory}`;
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

$('bars').addEventListener('click',event=>{
  const button=event.target.closest('[data-dashboard-status]');
  if(!button)return;
  const status=button.dataset.dashboardStatus;
  selectProductFilter(status);
  loadDashboardProducts(status);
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

document.querySelectorAll('.category-filter-group').forEach(group=>{
  const trigger=group.querySelector('.stat-card');
  const setCategoryMenuExpanded=expanded=>{
    trigger.setAttribute('aria-expanded',String(expanded));
  };
  group.addEventListener('pointerenter',()=>setCategoryMenuExpanded(true));
  group.addEventListener('pointerleave',()=>{
    if(!group.contains(document.activeElement))setCategoryMenuExpanded(false);
  });
  group.addEventListener('focusin',()=>setCategoryMenuExpanded(true));
  group.addEventListener('focusout',event=>{
    if(!group.contains(event.relatedTarget))setCategoryMenuExpanded(false);
  });
});

loadDashboardProducts('all');

api('/dashboard').then(res=>render(res.data)).catch(err=>{
  toast(err.message,'error');
  $('bars').innerHTML=`<div class="empty">${icon('alert')}Data dashboard tidak dapat dimuat.</div>`;
});
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Sistem_Pendataan_Produk\resources\views/dashboard.blade.php ENDPATH**/ ?>