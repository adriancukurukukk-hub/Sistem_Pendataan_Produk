<aside class="sidebar" id="sidebar" data-compact="false" aria-label="Navigasi samping">
  <div class="sidebar-header">
    <div class="logo">
      <span class="logo-mark" aria-hidden="true">
        <img src="<?php echo e(asset('images/logo-cut.png')); ?>" alt="" class="logo-mark-image">
      </span>
      <span class="logo-wordmark"><strong>SISTEM</strong><span>PENDATAAN PRODUK</span></span>
    </div>
    <button class="sidebar-collapse" id="sidebarCollapse" type="button" aria-controls="sidebar" aria-expanded="true" aria-label="Ringkas navigasi">
      <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'chevron-left']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chevron-left']); ?>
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
    </button>
  </div>
  <button class="sidebar-close" id="sidebarClose" type="button" aria-label="Tutup menu"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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

  <p class="menu-label">MENU UTAMA</p>
  <nav class="menu" id="primaryNavigation" aria-label="Menu utama">
    <a href="<?php echo e(route(auth()->check() && auth()->user()->isAdministrator() ? 'admin.dashboard' : 'public.home')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['menu-dashboard', 'active' => request()->routeIs('admin.dashboard') || request()->routeIs('public.home')]); ?>" data-tooltip="Dashboard" <?php if(request()->routeIs('admin.dashboard') || request()->routeIs('public.home')): ?> aria-current="page" <?php endif; ?>>
      <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'home']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'home']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span class="menu-text">Dashboard</span>
    </a>
    <?php if(auth()->guard()->check()): ?>
    <?php if(auth()->user()->isAdministrator()): ?>
    <a href="<?php echo e(route('admin.proposals.dashboard')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['menu-submissions', 'active' => request()->routeIs('admin.proposals.*') || request()->routeIs('pages.product-submissions*', 'product-submissions.*')]); ?>" data-tooltip="Pengajuan Produk" <?php if(request()->routeIs('admin.proposals.*') || request()->routeIs('pages.product-submissions*', 'product-submissions.*')): ?> aria-current="page" <?php endif; ?>>
      <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'inbox']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'inbox']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span class="menu-text">Pengajuan Produk</span>
    </a>
    <div class="sidebar-proposal-links" aria-label="Menu pengelolaan pengajuan">
      <a href="<?php echo e(route('admin.proposals.dashboard')); ?>" <?php if(request()->routeIs('admin.proposals.dashboard')): ?> aria-current="page" <?php endif; ?>>Dashboard Pengajuan</a>
      <a href="<?php echo e(route('admin.proposals.index')); ?>" <?php if(request()->routeIs('admin.proposals.index')): ?> aria-current="page" <?php endif; ?>>Semua Pengajuan</a>
      <a href="<?php echo e(route('admin.proposals.review')); ?>" <?php if(request()->routeIs('admin.proposals.review')): ?> aria-current="page" <?php endif; ?>>Pemeriksaan Proposal</a>
      <a href="<?php echo e(route('admin.proposals.accepted')); ?>" <?php if(request()->routeIs('admin.proposals.accepted')): ?> aria-current="page" <?php endif; ?>>Pengajuan Diterima</a>
      <a href="<?php echo e(route('admin.proposals.rejected')); ?>" <?php if(request()->routeIs('admin.proposals.rejected')): ?> aria-current="page" <?php endif; ?>>Pengajuan Ditolak</a>
      <a href="<?php echo e(route('admin.proposals.budgets')); ?>" <?php if(request()->routeIs('admin.proposals.budgets')): ?> aria-current="page" <?php endif; ?>>Data Anggaran</a>
      <a href="<?php echo e(route('admin.proposals.periods')); ?>" <?php if(request()->routeIs('admin.proposals.periods')): ?> aria-current="page" <?php endif; ?>>Periode dan Kuota</a>
      <a href="<?php echo e(route('admin.proposals.archive')); ?>" <?php if(request()->routeIs('admin.proposals.archive')): ?> aria-current="page" <?php endif; ?>>Arsip Pengajuan</a>
    </div>
    <a href="<?php echo e(route('admin.finance')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['menu-finance', 'active' => request()->routeIs('admin.finance') || request()->routeIs('pages.finance')]); ?>" data-tooltip="Rencana Keuangan" <?php if(request()->routeIs('admin.finance') || request()->routeIs('pages.finance')): ?> aria-current="page" <?php endif; ?>>
      <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'wallet']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'wallet']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span class="menu-text">Rencana Keuangan</span>
    </a>
    <a href="<?php echo e(route('pages.products')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['menu-products', 'active' => request()->routeIs('pages.products')]); ?>" data-tooltip="Pendataan Produk" <?php if(request()->routeIs('pages.products')): ?> aria-current="page" <?php endif; ?>>
      <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?><span class="menu-text">Pendataan Produk</span>
    </a>
    <a href="<?php echo e(route('pages.categories')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['menu-categories', 'active' => request()->routeIs('pages.categories')]); ?>" data-tooltip="Kategori" <?php if(request()->routeIs('pages.categories')): ?> aria-current="page" <?php endif; ?>>
      <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'tag']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'tag']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span class="menu-text">Kategori</span>
    </a>
    <a href="<?php echo e(route('pages.techstack')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['menu-techstack', 'active' => request()->routeIs('pages.techstack')]); ?>" data-tooltip="Techstack" <?php if(request()->routeIs('pages.techstack')): ?> aria-current="page" <?php endif; ?>>
      <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?><span class="menu-text">Techstack</span>
    </a>
    <a href="<?php echo e(route('pages.legalitas')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['menu-legality', 'active' => request()->routeIs('pages.legalitas')]); ?>" data-tooltip="Legalitas" <?php if(request()->routeIs('pages.legalitas')): ?> aria-current="page" <?php endif; ?>>
      <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'shield-check']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'shield-check']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span class="menu-text">Legalitas</span>
    </a>
    <?php else: ?>
    <a href="<?php echo e(route('pages.product-submissions')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['menu-submissions', 'active' => request()->routeIs('pages.product-submissions*') && !request()->routeIs('pages.product-submissions.history')]); ?>" data-tooltip="Pengajuan Produk" <?php if(request()->routeIs('pages.product-submissions*') && !request()->routeIs('pages.product-submissions.history')): ?> aria-current="page" <?php endif; ?>>
      <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'inbox']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'inbox']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span class="menu-text">Pengajuan Produk</span>
    </a>
    <a href="<?php echo e(route('pages.product-submissions.history')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['menu-submissions-history', 'active' => request()->routeIs('pages.product-submissions.history')]); ?>" data-tooltip="Riwayat Pengajuan" <?php if(request()->routeIs('pages.product-submissions.history')): ?> aria-current="page" <?php endif; ?>>
      <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?><span class="menu-text">Riwayat Pengajuan</span>
    </a>
    <a href="<?php echo e(route('pages.finance.submissions')); ?>" class="<?php echo \Illuminate\Support\Arr::toCssClasses(['menu-finance', 'active' => request()->routeIs('pages.finance.submissions')]); ?>" data-tooltip="Pengajuan Keuangan" <?php if(request()->routeIs('pages.finance.submissions')): ?> aria-current="page" <?php endif; ?>>
      <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'wallet']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'wallet']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span class="menu-text">Pengajuan Keuangan</span>
    </a>
    <?php endif; ?>
    <?php endif; ?>
  </nav>
  <?php if(auth()->check() && auth()->user()->isAdministrator()): ?>
  <style>
    .sidebar-proposal-links{display:grid;gap:5px;margin:0 0 10px 47px;padding:7px 0 8px 12px;border-left:1px solid rgba(255,255,255,.23)}
    .sidebar-proposal-links a{display:flex;align-items:center;min-height:36px;padding:7px 9px;border:1px solid transparent;border-radius:9px;background:transparent;color:#d7e7f5;font-size:13px;font-weight:600;line-height:1.25;text-decoration:none;transition:background .2s ease,border-color .2s ease,color .2s ease,transform .25s cubic-bezier(.16,1,.3,1),box-shadow .2s ease}
    .sidebar-proposal-links a:hover{transform:translateX(3px);background:rgba(255,255,255,.08);color:#fff}
    .sidebar-proposal-links a[aria-current="page"]{border-color:rgba(255,255,255,.14);background:linear-gradient(105deg,rgba(255,255,255,.17),rgba(255,255,255,.08));box-shadow:inset 3px 0 0 #f2c94c;color:#fff;font-weight:750;animation:proposal-nav-select .42s cubic-bezier(.16,1,.3,1) both}
    @keyframes proposal-nav-select{from{opacity:.55;transform:translateX(-7px)}to{opacity:1;transform:translateX(0)}}
    @media(prefers-reduced-motion:reduce){.sidebar-proposal-links a,.sidebar-proposal-links a[aria-current="page"]{animation:none;transition:none}}
    .sidebar[data-compact="true"] .sidebar-proposal-links{display:none}
  </style>
  <?php endif; ?>

  <?php if(auth()->guard()->check()): ?>
  <div class="sidebar-footer">
    <div class="sidebar-user" aria-label="Profil pengguna">
      <span class="sidebar-avatar" aria-hidden="true"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></span>
      <span class="sidebar-user-copy"><strong><?php echo e(auth()->user()->name); ?></strong><span>AI Center UCIC</span></span>
    </div>
  </div>
  <?php endif; ?>
</aside>
<button class="sidebar-overlay" id="sidebarOverlay" type="button" aria-label="Tutup menu" aria-hidden="true" tabindex="-1"></button>
<?php /**PATH C:\laragon\www\Sistem_Pendataan_Produk\resources\views/partials/sidebar.blade.php ENDPATH**/ ?>