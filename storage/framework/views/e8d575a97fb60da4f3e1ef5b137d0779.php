<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $__env->yieldContent('title'); ?> | AI Center UCIC</title>

<meta name="view-transition" content="same-origin">
<style>
:root{--primary:#1853a3;--primary-dark:#10417f;--yellow:#f1c740;--white:#fff;--bg:#f3f6fb;--text:#1d2b3f;--muted:#6b7a90;--border:#e1e8f2;--tint:#eaf1fb;--danger:#c0392b}
@view-transition{navigation:auto}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Arial,sans-serif;background:var(--bg);color:var(--text)}
button,input,select,textarea{font-family:inherit}
:focus-visible{outline:3px solid var(--yellow);outline-offset:2px}
.icon{width:1.15em;height:1.15em;flex:none;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

.sidebar{position:fixed;left:0;top:0;width:245px;height:100vh;background:var(--white);border-right:1px solid var(--border);padding:22px 18px;display:flex;flex-direction:column}
.logo{display:block;width:100%;height:auto;margin-bottom:6px}
.brand-sub{font-size:11px;color:var(--muted);margin:0 0 26px 2px;padding-bottom:18px;border-bottom:1px solid var(--border)}
.menu-label{font-size:11px;color:var(--muted);margin:6px 10px 12px;letter-spacing:1px}
.menu a{display:flex;align-items:center;gap:12px;padding:13px 14px;margin-bottom:6px;border-radius:8px;text-decoration:none;color:#58677d;font-size:14px;transition:.2s;border-left:4px solid transparent}
.menu a .icon{width:18px;height:18px}
.menu a:hover{background:var(--tint);color:var(--primary)}
.menu a.active{background:var(--tint);color:var(--primary);font-weight:bold;border-left-color:var(--yellow)}
.side-card{margin-top:auto;background:var(--primary);color:#fff;border-radius:12px;padding:16px;font-size:12px;line-height:1.5}
.side-card b{display:block;color:var(--yellow);font-size:13px;margin-bottom:4px}

.main{margin-left:245px;padding:26px 35px;animation:page-enter .35s ease-out both}
@keyframes page-enter{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
::view-transition-old(root){animation:page-leave .16s ease-in both}
::view-transition-new(root){animation:page-enter .3s ease-out both}
@keyframes page-leave{to{opacity:0;transform:translateY(-5px)}}
.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;gap:15px}
.topbar h2{color:var(--primary);font-size:22px}
.clock{font-size:13px;color:var(--muted);margin-top:6px}
.clock b{color:var(--primary)}
.user-profile{display:flex;align-items:center;gap:10px;background:#fff;padding:8px 14px;border:1px solid var(--border);border-radius:10px}
.avatar{width:34px;height:34px;background:var(--primary);color:#fff;border-radius:50%;display:grid;place-items:center;font-weight:bold}
.user-profile span{font-size:12px;font-weight:bold}

/* BUTTONS */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;border:none;padding:11px 18px;border-radius:8px;font-size:13px;font-weight:bold;cursor:pointer;transition:.2s;text-decoration:none}
.btn .icon{width:16px;height:16px}
.btn:disabled{opacity:.6;cursor:not-allowed}
.btn-yellow{background:var(--yellow);color:#1d2b3f}
.btn-yellow:hover{background:#f7d467;transform:translateY(-1px)}
.btn-ghost{background:transparent;color:#fff;border:1.5px solid rgba(255,255,255,.55)}
.btn-ghost:hover{background:rgba(255,255,255,.12)}
.btn-primary{background:var(--primary);color:#fff}
.btn-primary:hover:not(:disabled){background:var(--primary-dark)}
.btn-light{background:var(--tint);color:var(--primary)}
.btn-light:hover{background:#dbe7f7}
.btn-danger{background:var(--danger);color:#fff}
.btn-danger:hover:not(:disabled){background:#a93226}

/* HERO */
.hero{position:relative;overflow:hidden;background:var(--primary);color:#fff;border-radius:16px;padding:32px 34px;margin-bottom:24px;min-height:190px}
.hero h1,.hero p{position:relative;z-index:1;max-width:calc(50% - 18px)}
.hero h1{font-size:28px;line-height:1.25}
.hero p{margin:10px 0 22px;font-size:14px;line-height:1.6;color:#dbe7f7}
.hero-actions{display:flex;gap:10px;flex-wrap:wrap;position:relative;z-index:2}
.circuit{position:absolute;right:0;top:0;height:100%;width:48%;transform:translateY(-12px);pointer-events:none}
.circuit path{fill:none;stroke-width:5;stroke-linecap:round;stroke-linejoin:round}
.c-white{stroke:#fff;opacity:.9}.c-yellow{stroke:var(--yellow)}
.circuit .flow{stroke-dasharray:14 520;animation:flow 4.5s linear infinite}
.circuit .flow.b{animation-delay:-2.2s}
@keyframes flow{from{stroke-dashoffset:534}to{stroke-dashoffset:0}}
.circuit circle{stroke-width:5}
.node-w{fill:var(--primary);stroke:#fff}.node-y{fill:var(--yellow);stroke:var(--yellow)}
.node-pulse{animation:pulse 2.4s ease-in-out infinite;transform-box:fill-box;transform-origin:center}
@keyframes pulse{50%{transform:scale(1.35)}}

/* STATS */
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:24px}
.stat-card{display:block;color:inherit;text-decoration:none;background:#fff;border:1px solid var(--border);border-radius:12px;padding:20px;border-bottom:4px solid var(--primary);cursor:pointer;text-align:left;transition:.2s}
.stat-card:hover{transform:translateY(-3px);box-shadow:0 8px 20px rgba(24,83,163,.12)}
.stat-card:nth-child(4){border-bottom-color:var(--yellow)}
.stat-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:16px}
.stat-icon{width:40px;height:40px;display:grid;place-items:center;border-radius:10px;background:var(--tint);color:var(--primary)}
.stat-icon .icon{width:20px;height:20px}
.stat-card:nth-child(4) .stat-icon{background:#fdf3cc;color:#8a6a00}
.stat-card p{color:var(--muted);font-size:13px}
.stat-card h3{font-size:30px;color:var(--primary);margin-top:6px}

/* PANELS */
.grid2{display:grid;grid-template-columns:1.4fr 1fr;gap:16px;margin-bottom:24px}
.card{background:#fff;border:1px solid var(--border);border-radius:12px;padding:22px}
.card h3{color:var(--primary);font-size:16px}
.card .sub{font-size:12px;color:var(--muted);margin:5px 0 18px}
.bar-row{display:grid;grid-template-columns:104px 1fr 28px;gap:12px;align-items:center;width:100%;background:none;border:none;padding:7px 6px;border-radius:8px;cursor:pointer;font-size:13px;text-align:left;color:var(--text);text-decoration:none}
.bar-row:hover{background:var(--tint)}
.bar-track{height:12px;background:var(--tint);border-radius:20px;overflow:hidden}
.bar-fill{height:100%;border-radius:20px;width:0;transition:width .8s cubic-bezier(.2,.8,.2,1)}
.bar-row b{text-align:right;color:var(--primary)}
.donut-wrap{display:flex;align-items:center;gap:22px;flex-wrap:wrap}
.donut{width:130px;height:130px;border-radius:50%;display:grid;place-items:center;transition:background .6s}
.donut div{width:84px;height:84px;background:#fff;border-radius:50%;display:grid;place-items:center;text-align:center;font-size:11px;color:var(--muted)}
.donut strong{display:block;font-size:22px;color:var(--primary)}
.legend{font-size:13px;display:grid;gap:10px}
.legend i{display:inline-block;width:11px;height:11px;border-radius:3px;margin-right:8px}
.activity{list-style:none;margin-top:4px}
.activity li{display:flex;gap:12px;padding:0 0 14px;position:relative;font-size:13px;line-height:1.4}
.activity li::before{content:"";width:11px;height:11px;border-radius:50%;background:var(--yellow);border:2px solid var(--primary);flex:none;margin-top:3px;z-index:1}
.activity li::after{content:"";position:absolute;left:5px;top:16px;bottom:0;width:2px;background:var(--border)}
.activity li:last-child::after{display:none}
.activity small{display:block;color:var(--muted);font-size:11px;margin-top:2px}

/* TABLE */
.content-header{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:20px}
.content-header h3{color:var(--primary);font-size:17px}
.content-header p{font-size:12px;color:var(--muted);margin-top:6px}
.filters{display:flex;gap:12px;margin-bottom:18px;flex-wrap:wrap}
.search{position:relative;flex:1;min-width:200px}
.search .icon{position:absolute;left:13px;top:50%;transform:translateY(-50%);width:16px;height:16px;color:var(--muted);pointer-events:none}
.search input{padding-left:38px!important}
.search input,.filters select,.field input,.field select,.field textarea{width:100%;padding:11px 13px;border:1px solid var(--border);border-radius:8px;background:#fff;font-size:13px;color:var(--text)}
.search input:focus,.filters select:focus,.field input:focus,.field select:focus,.field textarea:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(24,83,163,.15)}
.filters select{width:180px}
.table-wrapper{overflow-x:auto;transition:opacity .15s}
.table-wrapper.loading{opacity:.5;pointer-events:none}
table{width:100%;border-collapse:collapse;min-width:650px}
th{background:#f3f6fb;color:#58677d;text-align:left;padding:13px 14px;font-size:12px}
td{padding:14px;border-bottom:1px solid var(--border);font-size:13px}
th.right,td.right{text-align:right}
tbody tr{transition:background .15s}
tbody tr:hover{background:#f8fbff}
tr.new{animation:flash 1.8s}
@keyframes flash{from{background:#fdf3cc}to{background:transparent}}
.product-name{font-weight:bold}
.product-code{font-size:11px;color:var(--muted);margin-top:4px}
.cell-desc{max-width:380px;color:#58677d;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.category{display:inline-block;background:var(--tint);color:var(--primary);padding:6px 10px;border-radius:6px;font-size:11px;font-weight:bold;text-decoration:none;white-space:nowrap}
a.category:hover{background:#dbe7f7}
.status{display:inline-block;padding:6px 11px;border-radius:20px;font-size:11px;font-weight:bold;white-space:nowrap}
.completed{background:var(--primary);color:#fff}
.testing{background:var(--yellow);color:#3a2e00}
.prototype{background:#cfe0f6;color:var(--primary-dark)}
.inactive{background:#eef1f5;color:#6b7a90}
.row-actions{display:flex;gap:4px;justify-content:flex-end}
.icon-btn{display:inline-grid;place-items:center;background:none;border:none;color:var(--muted);cursor:pointer;padding:8px;border-radius:6px;transition:.15s}
.icon-btn .icon{width:16px;height:16px}
.icon-btn:hover{background:var(--tint);color:var(--primary)}
.icon-btn.del:hover{background:#fdecec;color:var(--danger)}
.empty{text-align:center;padding:35px;color:var(--muted);font-size:13px}
.empty .icon{display:block;width:28px;height:28px;margin:0 auto 10px;color:#a9b6c9}
.footer{text-align:center;margin-top:28px;color:var(--muted);font-size:11px}

/* Page-specific layouts use the shared blue, yellow, and neutral palette. */
.page-dashboard .hero{box-shadow:0 12px 28px rgba(24,83,163,.16)}
.page-products .card{border-top:5px solid var(--yellow);box-shadow:0 8px 24px rgba(16,40,80,.06)}
.page-products .content-header{padding-bottom:16px;border-bottom:1px solid var(--border)}
.page-products th{background:#fdf7df}
.page-categories .card{border-top:5px solid var(--primary);background:linear-gradient(180deg,var(--tint) 0, var(--white) 150px)}
.page-categories .content-header{padding:10px 12px 18px;border-bottom:1px solid var(--border)}
.page-categories .category{background:#fdf3cc;color:#6b5200}
.page-identity .card{border-left:5px solid var(--primary);padding-left:20px}
.page-identity .content-header{background:var(--tint);padding:16px;border-radius:10px}
.page-techstack .card{border-top:5px solid var(--primary-dark);box-shadow:0 8px 24px rgba(16,40,80,.06)}
.page-techstack .content-header{padding:8px 10px 16px;border-bottom:2px solid var(--tint)}
.page-techstack .category{border-radius:4px;background:var(--tint)}
.page-legalitas .card{border-top:5px solid var(--yellow);background:linear-gradient(180deg,#fdf9e8 0,var(--white) 155px)}
.page-legalitas .content-header{padding:10px 12px 18px;border-bottom:1px solid #f1e4b2}
.page-legalitas th:nth-child(2){background:#fdf3cc}

/* PAGINATION */
.pager{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:18px;font-size:12px;color:var(--muted)}
.pager:empty{display:none}
.pager-nav{display:flex;gap:6px;flex-wrap:wrap}
.page-btn{min-width:34px;height:34px;display:inline-grid;place-items:center;padding:0 8px;border:1px solid var(--border);background:#fff;border-radius:8px;color:#58677d;font-size:12px;font-weight:bold;cursor:pointer;transition:.15s}
.page-btn .icon{width:16px;height:16px}
.page-btn:hover:not(:disabled){background:var(--tint);color:var(--primary)}
.page-btn.on{background:var(--primary);border-color:var(--primary);color:#fff}
.page-btn:disabled{opacity:.45;cursor:not-allowed}
.page-gap{display:inline-grid;place-items:center;min-width:20px;color:var(--muted)}

/* MODAL + TOAST */
dialog{border:none;border-radius:14px;padding:0;width:min(440px,92vw);max-height:92vh;margin:auto;box-shadow:0 20px 60px rgba(16,40,80,.3);overflow:hidden;color:var(--text)}
dialog.wide{width:min(720px,94vw)}
dialog::backdrop{background:rgba(16,40,80,.45)}
dialog form{display:flex;flex-direction:column;max-height:92vh}
.modal-head{display:flex;align-items:center;justify-content:space-between;gap:12px;background:var(--primary);color:#fff;padding:18px 22px;border-bottom:4px solid var(--yellow)}
.modal-head h3{font-size:16px}
.modal-x{display:grid;place-items:center;background:none;border:none;color:#fff;cursor:pointer;padding:4px;border-radius:6px;opacity:.85}
.modal-x:hover{opacity:1;background:rgba(255,255,255,.14)}
.modal-x .icon{width:18px;height:18px}
.modal-body{padding:20px 22px;display:grid;gap:14px;overflow-y:auto}
.modal-body.form-grid{grid-template-columns:1fr 1fr;align-content:start}
.field.full{grid-column:1/-1}
.field label{display:block;font-size:12px;font-weight:bold;color:#58677d;margin-bottom:6px}
.field label .req{color:var(--danger)}
.field textarea{resize:vertical;min-height:84px;line-height:1.5}
.field .hint{font-size:11px;color:var(--muted);margin-top:5px;line-height:1.4}
.field .hint a{color:var(--primary)}
.field .err{font-size:11px;color:var(--danger);margin-top:5px;line-height:1.4}
.field.invalid input,.field.invalid select,.field.invalid textarea{border-color:var(--danger)}
.confirm-text{font-size:13px;line-height:1.6}
.modal-foot{display:flex;justify-content:flex-end;gap:10px;padding:14px 22px 20px}
.toast{position:fixed;right:24px;bottom:24px;max-width:min(420px,calc(100vw - 48px));background:var(--primary);color:#fff;border-left:5px solid var(--yellow);padding:13px 18px;border-radius:10px;font-size:13px;line-height:1.45;box-shadow:0 10px 30px rgba(16,40,80,.3);transform:translateY(90px);opacity:0;transition:.3s;z-index:50;pointer-events:none}
.toast.error{background:#9b2c20}
.toast.show{transform:none;opacity:1}

@media(max-width:1050px){.stats{grid-template-columns:repeat(2,1fr)}.grid2{grid-template-columns:1fr}}
@media(max-width:700px){
.sidebar{position:static;width:100%;height:auto;padding:15px;border-right:none;border-bottom:1px solid var(--border)}
.logo{max-width:210px}.brand-sub{margin-bottom:12px;padding-bottom:12px}
.menu-label,.side-card{display:none}
.menu{display:flex;gap:5px;overflow-x:auto}.menu a{white-space:nowrap;margin:0;padding:10px}
.main{margin-left:0;padding:20px 15px}
.user-profile{display:none}
.hero{padding:24px 22px}.hero h1,.hero p{max-width:100%}.hero h1{font-size:23px}.circuit{display:none}
.stats{gap:10px}.stat-card{padding:15px}.stat-card h3{font-size:24px}
.content-header{align-items:flex-start;flex-direction:column}
.filters select{flex:1;width:auto;min-width:140px}
.modal-body.form-grid{grid-template-columns:1fr}
.pager{justify-content:center}
}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}::view-transition-old(root),::view-transition-new(root){animation:none!important}}
</style>

</head>
<body>

<?php echo $__env->make('partials.icons', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<main class="main <?php echo $__env->yieldContent('page-class'); ?>">
  <header class="topbar">
    <div>
      <h2><?php echo $__env->yieldContent('heading'); ?></h2>
      <p class="clock" id="clock"></p>
    </div>
    <div class="user-profile"><div class="avatar">A</div><span>Administrator</span></div>
  </header>

  <?php echo $__env->yieldContent('content'); ?>

  <footer class="footer">© 2026 AI Center UCIC. All Rights Reserved.</footer>
</main>

<?php echo $__env->yieldContent('dialogs'); ?>

<dialog id="confirmDlg" aria-labelledby="confirmTitle">
  <div class="modal-head"><h3 id="confirmTitle">Konfirmasi</h3></div>
  <div class="modal-body"><p class="confirm-text" id="confirmText"></p></div>
  <div class="modal-foot">
    <button class="btn btn-light" type="button" id="confirmNo">Batal</button>
    <button class="btn btn-danger" type="button" id="confirmYes"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'trash']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'trash']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> <span id="confirmYesText">Hapus</span></button>
  </div>
</dialog>
<div class="toast" id="toast" role="status" aria-live="polite"></div>

<script>window.APP={api:<?php echo json_encode(request()->getBasePath().'/api', 15, 512) ?>,pages:{dashboard:<?php echo json_encode(route('pages.dashboard', [], false)) ?>,products:<?php echo json_encode(route('pages.products', [], false)) ?>,categories:<?php echo json_encode(route('pages.categories', [], false)) ?>}};</script>

<script>
const $=id=>document.getElementById(id);
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const icon=n=>`<svg class="icon" aria-hidden="true" focusable="false"><use href="#i-${n}"/></svg>`;
const fmtDate=d=>d?new Date(d).toLocaleDateString('id-ID',{day:'2-digit',month:'short',year:'numeric'}):'-';
const pad=(n,len=3)=>String(n).padStart(len,'0');

/* jam & sapaan */
function tick(){
  const n=new Date(), h=n.getHours();
  const g=h<11?'pagi':h<15?'siang':h<18?'sore':'malam';
  if($('greeting'))$('greeting').textContent='Selamat '+g+', Administrator';
  $('clock').innerHTML=n.toLocaleDateString('id-ID',{weekday:'long',day:'numeric',month:'long',year:'numeric'})+' • <b>'+n.toLocaleTimeString('id-ID',{hour:'2-digit',minute:'2-digit',second:'2-digit'}).replace(/\./g,':')+'</b>';
}
tick();setInterval(tick,1000);

/* toast */
let toastTimer;
function toast(message,type=''){
  const t=$('toast');t.textContent=message;t.className='toast show'+(type?' '+type:'');
  clearTimeout(toastTimer);toastTimer=setTimeout(()=>t.classList.remove('show'),type==='error'?4500:2600);
}

/* API */
async function api(path,{method='GET',body}={}){
  const res=await fetch(APP.api+path,{method,headers:{Accept:'application/json',...(body?{'Content-Type':'application/json'}:{})},body:body?JSON.stringify(body):undefined});
  if(res.status===204)return null;
  const data=await res.json().catch(()=>null);
  if(!res.ok){
    const err=new Error(data?.message||'Terjadi kesalahan pada server.');
    err.status=res.status;err.errors=data?.errors||{};throw err;
  }
  return data;
}

/* konfirmasi hapus */
function confirmDialog(message,{title='Konfirmasi',okText='Hapus'}={}){
  return new Promise(resolve=>{
    const d=$('confirmDlg');
    $('confirmTitle').textContent=title;$('confirmText').textContent=message;$('confirmYesText').textContent=okText;
    d.returnValue='';
    d.addEventListener('close',()=>resolve(d.returnValue==='yes'),{once:true});
    d.showModal();$('confirmNo').focus();
  });
}
$('confirmYes').addEventListener('click',()=>$('confirmDlg').close('yes'));
$('confirmNo').addEventListener('click',()=>$('confirmDlg').close('no'));

/* form: ambil nilai & tampilkan galat dari server */
function formValues(form){
  const values={};
  new FormData(form).forEach((v,k)=>{values[k]=typeof v==='string'?v.trim()||null:v});
  return values;
}
function clearErrors(form){
  form.querySelectorAll('.field.invalid').forEach(f=>f.classList.remove('invalid'));
  form.querySelectorAll('.field .err').forEach(e=>e.remove());
}
function showErrors(form,errors){
  let first=null;
  Object.entries(errors).forEach(([key,messages])=>{
    const input=form.elements[key],field=input&&input.closest('.field');
    if(!field)return;
    field.classList.add('invalid');
    const el=document.createElement('div');el.className='err';el.textContent=messages[0];field.appendChild(el);
    first=first||input;
  });
  if(first)first.focus();
  return !!first;
}

/* paginasi */
function renderPager(el,meta,go){
  if(!meta||!meta.total){el.innerHTML='';return}
  const {current_page:cur,last_page:last}=meta;
  const pages=[...new Set([1,last,...Array.from({length:5},(_,i)=>cur-2+i)])].filter(p=>p>=1&&p<=last).sort((a,b)=>a-b);
  let nav='',prev=0;
  pages.forEach(p=>{
    if(p-prev>1)nav+='<span class="page-gap">…</span>';
    nav+=`<button class="page-btn ${p===cur?'on':''}" type="button" data-page="${p}" ${p===cur?'aria-current="page"':''}>${p}</button>`;
    prev=p;
  });
  el.innerHTML=`<div>Menampilkan ${meta.from}–${meta.to} dari ${meta.total} data</div>`+
    (last>1?`<div class="pager-nav"><button class="page-btn" type="button" data-page="${cur-1}" aria-label="Halaman sebelumnya" ${cur<=1?'disabled':''}>${icon('chevron-left')}</button>${nav}<button class="page-btn" type="button" data-page="${cur+1}" aria-label="Halaman berikutnya" ${cur>=last?'disabled':''}>${icon('chevron-right')}</button></div>`:'');
  el.onclick=e=>{const b=e.target.closest('[data-page]');if(b&&!b.disabled)go(+b.dataset.page)};
}

const debounce=(fn,ms=300)=>{let t;return(...a)=>{clearTimeout(t);t=setTimeout(()=>fn(...a),ms)}};
</script>


<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\Sistem_Pendataan_Produk\resources\views/layouts/app.blade.php ENDPATH**/ ?>