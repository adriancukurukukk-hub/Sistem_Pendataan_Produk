

<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('heading', 'Dashboard'); ?>
<?php $__env->startSection('page-class', 'page-dashboard'); ?>

<?php $__env->startPush('styles'); ?>
<style>
.main.page-dashboard {
  --dash-navy: #102f4a;
  --dash-ocean: #1d5685;
  --dash-steel: #3478a5;
  --dash-gold: #f4cb4d;
  --dash-ice: #eaf2f8;
  --dash-slate: #64748b;
  background:
    radial-gradient(ellipse at 92% 5%, rgba(52, 120, 165, .08), transparent 28rem),
    radial-gradient(ellipse at 4% 34%, rgba(29, 86, 133, .045), transparent 25rem),
    linear-gradient(180deg, #f8fafd 0%, #f2f6fa 100%);
}

.page-dashboard .hero {
  position: relative;
  isolation: isolate;
  min-height: 210px;
  padding: clamp(28px, 3vw, 42px);
  overflow: hidden;
  border: 1px solid rgba(255, 255, 255, .16);
  border-radius: 22px;
  background:
    radial-gradient(ellipse at 78% 12%, rgba(91, 165, 205, .25), transparent 34%),
    linear-gradient(116deg, var(--dash-navy) 0%, var(--dash-ocean) 62%, var(--dash-steel) 100%);
  background-size: 100% 100%, 220% 100%;
  background-position: 0 0, 0% 50%;
  box-shadow: 0 18px 42px rgba(16, 47, 74, .19);
  animation: dashboard-hero-enter .62s cubic-bezier(.2, .75, .25, 1) both, dashboard-gradient-drift 18s ease-in-out 650ms infinite alternate;
}

.page-dashboard .hero::before {
  inset: auto -52px -178px auto;
  width: 390px;
  height: 390px;
  background: radial-gradient(circle, rgba(244, 203, 77, .17), rgba(80, 157, 198, .1) 36%, transparent 70%);
  opacity: .9;
  animation: dashboard-ambient-float 9s ease-in-out infinite alternate;
}

.page-dashboard .hero::after {
  position: absolute;
  z-index: 0;
  inset: 0;
  pointer-events: none;
  content: "";
  background-image:
    linear-gradient(rgba(255, 255, 255, .035) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255, 255, 255, .035) 1px, transparent 1px);
  background-size: 34px 34px;
  mask-image: linear-gradient(90deg, transparent 2%, #000 42%, #000 100%);
}

.page-dashboard .hero h1 {
  max-width: min(760px, 68%);
  font-size: clamp(28px, 3vw, 36px);
  line-height: 1.18;
  letter-spacing: -.045em;
  text-wrap: balance;
}

.page-dashboard .hero .greeting-subtitle {
  max-width: min(620px, 64%);
  margin-top: 11px;
  color: #e3eef8;
  font-size: 14px;
  line-height: 1.65;
}

.page-dashboard .hero-actions {
  gap: 10px;
  margin-top: 21px;
}

.page-dashboard .hero-actions .btn {
  min-height: 42px;
  padding: 10px 15px;
  border-radius: 12px;
  transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease, border-color .2s ease;
}

.page-dashboard .hero-actions .btn:hover { transform: translateY(-2px); }
.page-dashboard .hero-actions .btn:active { transform: scale(.98); }
.page-dashboard .hero-actions .btn:focus-visible,
.page-dashboard .content-header .btn:focus-visible,
.page-dashboard .dashboard-product-card:focus-visible,
.page-dashboard .stat-card:focus-visible {
  outline: 3px solid rgba(244, 203, 77, .82);
  outline-offset: 3px;
}

.page-dashboard .circuit {
  z-index: 1;
  right: 8px;
  width: min(42%, 420px);
  opacity: .9;
  filter: drop-shadow(0 5px 12px rgba(3, 24, 42, .16));
}

.page-dashboard .stats { gap: 13px; }

.page-dashboard .stats > * {
  animation: dashboard-reveal .48s cubic-bezier(.2, .75, .25, 1) both;
}

.page-dashboard .stats > :nth-child(1) { animation-delay: 70ms; }
.page-dashboard .stats > :nth-child(2) { animation-delay: 125ms; }
.page-dashboard .stats > :nth-child(3) { animation-delay: 180ms; }
.page-dashboard .stats > :nth-child(4) { animation-delay: 235ms; }

.page-dashboard .stat-card {
  min-height: 120px;
  padding: 15px 16px;
  border: 1px solid #e2e8f0;
  border-radius: 17px;
  background: rgba(255, 255, 255, .97);
  box-shadow: 0 8px 22px rgba(25, 54, 77, .07);
  backdrop-filter: blur(10px);
  transition: transform .24s cubic-bezier(.2, .75, .25, 1), box-shadow .24s ease, border-color .24s ease;
}

.page-dashboard .stat-card::before {
  position: absolute;
  top: 0;
  left: 16px;
  width: 38px;
  height: 3px;
  border-radius: 0 0 4px 4px;
  background: linear-gradient(90deg, var(--dash-ocean), var(--dash-gold));
  content: "";
}

.page-dashboard .stat-card:hover,
.page-dashboard .stat-card[aria-pressed="true"] {
  transform: translateY(-3px);
  border-color: #bfd1e1;
  box-shadow: 0 13px 28px rgba(25, 54, 77, .13);
}

.page-dashboard .stat-card[aria-pressed="true"] {
  outline: 2px solid rgba(244, 203, 77, .7);
  outline-offset: 1px;
}

.page-dashboard .stat-card:hover .stat-icon { transform: translateY(-1px) scale(1.06) rotate(-3deg); }

.page-dashboard .stat-top { margin-bottom: 12px; }
.page-dashboard .stat-icon { width: 38px; height: 38px; border-radius: 13px; background: var(--dash-ice); color: var(--dash-ocean); }
.page-dashboard .status-filter-group .stat-icon { background: #fff5d6; color: #8a6a00; }
.page-dashboard .stat-card h3 { color: var(--dash-ocean); font-size: 25px; font-weight: 800; }
.page-dashboard .stat-card p { margin: 0; color: var(--dash-navy); font-size: 14px; font-weight: 700; line-height: 1.4; }
.page-dashboard .stat-description { margin-top: 4px; color: var(--dash-slate); font-size: 11px; line-height: 1.45; }

.page-dashboard .dashboard-products {
  position: relative;
  margin-bottom: 26px;
  padding: clamp(18px, 2vw, 26px);
  overflow: hidden;
  border: 1px solid #e2e8f0;
  border-top: 1px solid #e2e8f0;
  border-radius: 20px;
  background: rgba(255, 255, 255, .96);
  box-shadow: 0 12px 30px rgba(25, 54, 77, .065);
  animation: dashboard-reveal .56s 180ms cubic-bezier(.2, .75, .25, 1) both;
}

.page-dashboard .dashboard-products::before {
  position: absolute;
  top: 0;
  left: 25px;
  width: 76px;
  height: 3px;
  border-radius: 0 0 4px 4px;
  background: linear-gradient(90deg, var(--dash-gold), var(--dash-ocean));
  content: "";
}

.page-dashboard .content-header { margin-bottom: 17px; }
.page-dashboard .content-header h3 { color: var(--dash-navy); font-size: 20px; letter-spacing: -.025em; }
.page-dashboard .content-header p { color: var(--dash-slate); font-size: 13px; line-height: 1.55; }
.page-dashboard .content-header .btn { border-radius: 11px; transition: transform .2s ease, box-shadow .2s ease; }
.page-dashboard .content-header .btn:hover { transform: translateY(-2px); box-shadow: 0 7px 16px rgba(25, 54, 77, .1); }

.page-dashboard .dashboard-product-grid {
  grid-template-columns: repeat(auto-fill, minmax(min(100%, 205px), 1fr));
  gap: 16px;
}

.page-dashboard .dashboard-product-card {
  display: grid;
  grid-template-rows: auto 1fr;
  min-height: 100%;
  border: 2px solid #ccd9e5;
  border-radius: 16px;
  background: #fff;
  box-shadow: 0 6px 17px rgba(25, 54, 77, .065);
  animation: dashboard-reveal .42s cubic-bezier(.2, .75, .25, 1) both;
  transition: transform .28s cubic-bezier(.2, .75, .25, 1), box-shadow .28s ease, border-color .28s ease;
}

.page-dashboard .dashboard-product-card:nth-child(1) { animation-delay: 30ms; }
.page-dashboard .dashboard-product-card:nth-child(2) { animation-delay: 75ms; }
.page-dashboard .dashboard-product-card:nth-child(3) { animation-delay: 120ms; }
.page-dashboard .dashboard-product-card:nth-child(4) { animation-delay: 165ms; }
.page-dashboard .dashboard-product-card:nth-child(5) { animation-delay: 210ms; }
.page-dashboard .dashboard-product-card:nth-child(6) { animation-delay: 255ms; }
.page-dashboard .dashboard-product-card:nth-child(7) { animation-delay: 300ms; }
.page-dashboard .dashboard-product-card:nth-child(8) { animation-delay: 345ms; }

.page-dashboard .dashboard-product-card:hover,
.page-dashboard .dashboard-product-card:focus-visible {
  transform: translateY(-5px);
  border-color: #7fa8c8;
  box-shadow: 0 16px 30px rgba(16, 47, 74, .14);
}

.page-dashboard .dashboard-product-image {
  aspect-ratio: 4 / 3;
  background: #eef4f8;
}

.page-dashboard .dashboard-product-image > img {
  scale: 1;
  transition: scale .36s cubic-bezier(.2, .75, .25, 1), filter .36s ease;
}

.page-dashboard .dashboard-product-card:hover .dashboard-product-image > img,
.page-dashboard .dashboard-product-card:focus-visible .dashboard-product-image > img {
  scale: 1.04;
  filter: saturate(1.05);
}

.page-dashboard .dashboard-product-image > .status {
  top: 11px;
  left: 11px;
  padding: 5px 9px;
  border: 1px solid transparent;
  box-shadow: 0 3px 10px rgba(16, 47, 74, .1);
  font-size: 10px;
}

.page-dashboard .dashboard-product-image > .status.completed { border-color: #ccebd6; background: #eaf7ee; color: #176b3a; }
.page-dashboard .dashboard-product-image > .status.prototype { border-color: #f1df9e; background: #fff5d6; color: #80600b; }
.page-dashboard .dashboard-product-image > .status.testing { border-color: #c9dfee; background: #eaf2f8; color: #1d5685; }
.page-dashboard .dashboard-product-image > .status.inactive { border-color: #e2e8f0; background: #f1f5f9; color: #526174; }

.page-dashboard .dashboard-product-open {
  border: 1px solid rgba(255, 255, 255, .7);
  background: rgba(255, 255, 255, .93);
  box-shadow: 0 5px 14px rgba(16, 47, 74, .14);
  color: var(--dash-navy);
  backdrop-filter: blur(8px);
}

.page-dashboard .dashboard-product-copy {
  grid-template-rows: auto minmax(22px, auto) minmax(32px, auto);
  gap: 7px;
  min-height: 126px;
  padding: 12px 13px 14px;
  border-top: 1px solid #e9eef3;
  background: #fff;
}

.page-dashboard .dashboard-product-meta {
  align-items: center;
  gap: 7px;
  color: var(--dash-slate);
  font-size: 9px;
  line-height: 1.35;
}

.page-dashboard .dashboard-product-meta span:first-child {
  padding: 4px 7px;
  border-radius: 7px;
  background: var(--dash-ice);
  color: var(--dash-ocean);
  font-size: 9px;
  letter-spacing: .035em;
}

.page-dashboard .dashboard-product-meta span:last-child {
  color: #75869a;
  font-size: 9px;
  letter-spacing: .03em;
}

.page-dashboard .dashboard-product-name {
  min-height: 22px;
  color: var(--dash-navy);
  font-size: 15px;
  font-weight: 750;
  line-height: 1.4;
}

.page-dashboard .dashboard-product-description {
  min-height: 32px;
  color: #526174;
  font-size: 12px;
  line-height: 1.5;
}

.page-dashboard .grid2 { gap: 16px; }
.page-dashboard .grid2 .card { border-color: #e2e8f0; border-radius: 18px; background: rgba(255, 255, 255, .96); box-shadow: 0 8px 22px rgba(25, 54, 77, .055); animation: dashboard-reveal .5s 250ms cubic-bezier(.2, .75, .25, 1) both; }
.page-dashboard .grid2 .card:nth-child(2) { animation-delay: 315ms; }
.page-dashboard .grid2 .card h3 { color: var(--dash-navy); font-size: 18px; }
.page-dashboard .grid2 .card .sub { color: var(--dash-slate); font-size: 12px; line-height: 1.55; }

@keyframes dashboard-hero-enter {
  from { opacity: 0; translate: 0 10px; }
  to { opacity: 1; translate: 0 0; }
}

@keyframes dashboard-gradient-drift {
  from { background-position: 0 0, 0% 50%; }
  to { background-position: 0 0, 100% 50%; }
}

@keyframes dashboard-reveal {
  from { opacity: 0; translate: 0 12px; }
  to { opacity: 1; translate: 0 0; }
}

@keyframes dashboard-ambient-float {
  from { transform: translate3d(0, 0, 0) scale(1); }
  to { transform: translate3d(-15px, -8px, 0) scale(1.06); }
}

@media (min-width: 1900px) {
  .page-dashboard .dashboard-product-grid { grid-template-columns: repeat(6, minmax(0, 1fr)); }
}

@media (max-width: 800px) {
  .page-dashboard .hero { min-height: 205px; padding: 26px 24px 70px; }
  .page-dashboard .hero h1,
  .page-dashboard .hero .greeting-subtitle { max-width: 100%; }
  .page-dashboard .circuit { right: 8px; bottom: 3px; top: auto; width: 140px; height: 68px; opacity: .35; }
  .page-dashboard .dashboard-product-grid { grid-template-columns: repeat(auto-fill, minmax(min(100%, 205px), 1fr)); }
  .page-dashboard .content-header { align-items: flex-start; }
}

@media (max-width: 520px) {
  .page-dashboard .hero { min-height: 0; padding: 23px 19px 65px; border-radius: 17px; }
  .page-dashboard .hero h1 { max-width: 100%; font-size: clamp(25px, 8vw, 32px); }
  .page-dashboard .hero .greeting-subtitle { max-width: 100%; font-size: 13px; }
  .page-dashboard .hero-actions { gap: 8px; margin-top: 17px; }
  .page-dashboard .hero-actions .btn { min-height: 40px; }
  .page-dashboard .stats { gap: 9px; }
  .page-dashboard .stat-card { min-height: 108px; padding: 12px; }
  .page-dashboard .stat-card h3 { font-size: 22px; }
  .page-dashboard .stat-card p { font-size: 12px; }
  .page-dashboard .stat-description { font-size: 10px; }
  .page-dashboard .dashboard-products { padding: 17px 13px; border-radius: 17px; }
  .page-dashboard .content-header { flex-direction: column; align-items: stretch; }
  .page-dashboard .content-header .btn { align-self: flex-start; }
  .page-dashboard .dashboard-product-grid { gap: 11px; }
  .page-dashboard .dashboard-product-copy { min-height: 124px; padding: 10px; }
  .page-dashboard .dashboard-product-name { font-size: 14px; }
  .page-dashboard .dashboard-product-description { font-size: 11px; }
  .page-dashboard .grid2 { grid-template-columns: 1fr; }
}

@media (max-width: 380px) {
  .page-dashboard .dashboard-product-grid { grid-template-columns: 1fr; }
}

html[data-theme="dark"] .main.page-dashboard {
  background:
    radial-gradient(ellipse at 92% 5%, rgba(54, 223, 255, .07), transparent 28rem),
    linear-gradient(180deg, #0b1524 0%, #101d2d 100%);
}

html[data-theme="dark"] .page-dashboard .stat-card,
html[data-theme="dark"] .page-dashboard .dashboard-products,
html[data-theme="dark"] .page-dashboard .dashboard-product-card,
html[data-theme="dark"] .page-dashboard .grid2 .card {
  border-color: #344d67;
  background: #0f1b2b;
  color: #eaf6ff;
}

html[data-theme="dark"] .page-dashboard .stat-card p,
html[data-theme="dark"] .page-dashboard .stat-card h3,
html[data-theme="dark"] .page-dashboard .content-header h3,
html[data-theme="dark"] .page-dashboard .grid2 .card h3,
html[data-theme="dark"] .page-dashboard .dashboard-product-name { color: #eaf6ff; }

html[data-theme="dark"] .page-dashboard .stat-description,
html[data-theme="dark"] .page-dashboard .content-header p,
html[data-theme="dark"] .page-dashboard .grid2 .card .sub,
html[data-theme="dark"] .page-dashboard .dashboard-product-description { color: #b0c1d3; }

html[data-theme="dark"] .page-dashboard .dashboard-product-copy { border-color: #263b52; background: #0f1b2b; }
html[data-theme="dark"] .page-dashboard .dashboard-product-meta span:first-child { background: #142b41; color: #72eaff; }
html[data-theme="dark"] .page-dashboard .dashboard-product-meta span:last-child { color: #9fb2c9; }
html[data-theme="dark"] .page-dashboard .dashboard-product-image { background: #0b1524; }
html[data-theme="dark"] .page-dashboard .dashboard-product-image > img { background: #0b1524; }
html[data-theme="dark"] .page-dashboard .dashboard-product-open { background: rgba(15, 27, 43, .94); border-color: #36526f; color: #eaf6ff; }

@media (prefers-reduced-motion: reduce) {
  .page-dashboard .hero,
  .page-dashboard .stats > *,
  .page-dashboard .dashboard-products,
  .page-dashboard .dashboard-product-card { animation: none; }

  .page-dashboard .hero::before { animation: none; }
  .page-dashboard .hero-actions .btn,
  .page-dashboard .dashboard-product-image > img { transition: none; }
}
</style>
<?php $__env->stopPush(); ?>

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
      <a class="btn btn-ghost" href="<?php echo e(route('admin.proposals.index')); ?>">Kelola pengajuan <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
      <a class="btn btn-ghost" href="<?php echo e(route('admin.proposals.periods')); ?>">Atur jadwal pengajuan <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
      <div><h3 id="dashboardProductTitle">Semua Produk</h3><p id="dashboardProductSummary">Seluruh produk yang tersedia. Menampilkan <?php echo e(count($initialDashboardProducts)); ?> produk.</p></div>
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
    <div class="dashboard-products-wrap" id="dashboardProductsWrap">
      <div class="dashboard-product-grid" id="dashboardProductGrid"></div>
      <div class="empty" id="dashboardProductEmpty" hidden>Belum ada produk.</div>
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
<script>window.__initialDashboard = <?php echo json_encode($initialDashboard, 15, 512) ?>; window.__initialDashboardProducts = <?php echo json_encode($initialDashboardProducts, 15, 512) ?>;</script>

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
let dashboardProducts=[];
const allDashboardProducts=Array.isArray(window.__initialDashboardProducts)?window.__initialDashboardProducts:[];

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
    <span class="dashboard-product-image">${product.image_url?`<img src="${esc(product.image_url)}" alt="" loading="lazy" style="object-position:${Number(product.image_position_x??50)}% ${Number(product.image_position_y??50)}%;transform:scale(${Number(product.image_zoom??1)})">`:`<span class="dashboard-product-placeholder">${icon('package')}</span>`}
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
      <div class="product-detail-image">${product.image_url?`<img src="${esc(product.image_url)}" alt="Gambar ${esc(product.name)}" style="object-position:${Number(product.image_position_x??50)}% ${Number(product.image_position_y??50)}%;transform:scale(${Number(product.image_zoom??1)})">`:icon('package')}</div>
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
    <section class="product-detail-section"><h4>Dokumen</h4><p>Manual book: ${product.manual_book_available?'Tersedia':'Belum tersedia'}</p>${documentItems.length?`<ul>${documentItems.map(([kind,document])=>{const isManualBook=kind==='manual-book';const documentUrl=isManualBook?(document.view_url||document.download_url):document.download_url;return `<li><a href="${esc(documentUrl)}"${isManualBook?' target="_blank" rel="noopener noreferrer"':''}>${esc(isManualBook?'Manual book':'Bukti HAKI')} · ${esc(document.original_name)}</a></li>`;}).join('')}</ul>`:'<p class="product-detail-muted">Belum ada dokumen.</p>'}</section>`;
  $('dashboardProductDialog').showModal();
}

document.querySelectorAll('[data-detail-close]').forEach(button=>button.addEventListener('click',()=>button.closest('dialog').close()));
$('dashboardProductGrid').addEventListener('click',event=>{
  const card=event.target.closest('[data-product-detail]');
  if(!card)return;
  const product=dashboardProducts.find(item=>item.id===Number(card.dataset.productDetail));
  if(product)renderProductDetail(product);
});

function loadDashboardProducts(filter){
  const categoryFilter=filter.startsWith('category:')?filter.slice('category:'.length):null;
  const developmentStatuses=['Konsep','Prototipe','Uji Coba','Revisi','Belum Selesai'];
  const products=allDashboardProducts.filter(product=>{
    if(filter==='hardware')return product.product_form==='Perangkat/Robot';
    if(filter==='software')return product.product_form!=='Perangkat/Robot';
    if(filter==='in_development')return developmentStatuses.includes(product.development_status);
    if(categoryFilter)return product.technology_category===categoryFilter;
    if(DEVELOPMENT_STATUSES.includes(filter))return product.development_status===filter;
    return true;
  });
  renderDashboardProducts(products,filter);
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

render(window.__initialDashboard||{total:0,hardware:0,software:0,in_development:0,by_status:{},recent:[]});
loadDashboardProducts('all');
</script>

<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\Sistem_Pendataan_Produk\resources\views/dashboard.blade.php ENDPATH**/ ?>