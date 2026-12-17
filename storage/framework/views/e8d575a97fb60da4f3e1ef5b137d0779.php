<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title><?php echo $__env->yieldContent('title'); ?> | AI Center UCIC</title>

<style>
:root{--primary:#215CA8;--primary-dark:#18477f;--yellow:#f1c740;--white:#fff;--bg:#fff;--text:#1d2b3f;--muted:#6b7a90;--border:#e1e8f2;--tint:#eaf1fb;--danger:#c0392b}
*{margin:0;padding:0;box-sizing:border-box;scrollbar-width:none;-ms-overflow-style:none}
*::-webkit-scrollbar{display:none}
body{font-family:Arial,sans-serif;background:var(--bg);color:var(--text);transition:background .35s ease,color .35s ease}
button,input,select,textarea{font-family:inherit}
:focus-visible{outline:3px solid var(--yellow);outline-offset:2px}
html{scroll-behavior:smooth}
::selection{background:rgba(241,199,64,.55);color:var(--text)}
.icon{width:1.15em;height:1.15em;flex:none;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

.sidebar{position:fixed;left:14px;top:16px;width:290px;height:calc(100vh - 32px);height:calc(100dvh - 32px);background:var(--primary);color:var(--white);border:1px solid #18477f;border-radius:20px;padding:20px 16px;display:flex;flex-direction:column;z-index:45;opacity:1;transform:translateX(0) scale(1);transform-origin:left center;transition:opacity .28s ease,transform .52s cubic-bezier(.16,1,.3,1),box-shadow .35s ease,width .35s cubic-bezier(.16,1,.3,1);will-change:opacity,transform,width}
.sidebar[data-compact="false"]{opacity:1;transform:translateX(calc(-100% + 14px)) scale(.985)}
.sidebar:hover,.sidebar:focus-within,.sidebar[data-mobile-open="true"]{opacity:1;box-shadow:0 20px 50px rgba(5,31,76,.28)}
.sidebar[data-compact="false"]:hover,.sidebar[data-compact="false"]:focus-within,.sidebar[data-mobile-open="true"]{transform:translateX(0) scale(1)}
.sidebar-header{display:flex;align-items:flex-start;justify-content:space-between;gap:10px;margin-bottom:22px}
.logo{display:flex;align-items:center;gap:11px;min-width:0;width:auto;margin:0}
.logo-mark{width:48px;height:48px;display:block;flex:none;overflow:hidden;border-radius:13px;background:var(--primary-dark);box-shadow:0 5px 12px rgba(5,31,76,.2)}
.logo-mark-image{display:block;width:100%;height:100%;object-fit:cover;object-position:left center;transition:transform .45s cubic-bezier(.22,.68,0,1.08)}
.sidebar:hover .logo-mark-image{transform:scale(1.04)}
.logo-wordmark{display:block;max-width:170px;opacity:1;overflow:hidden;white-space:nowrap;transition:max-width .35s ease,opacity .2s ease}
.logo-wordmark strong{display:block;color:var(--white);font-size:12px;letter-spacing:.08em;line-height:1.2}
.logo-wordmark span{display:block;margin-top:3px;color:var(--white);font-size:13px;font-weight:700;line-height:1.2}
.sidebar-collapse{display:inline-flex;align-items:center;justify-content:center;width:40px;height:40px;flex:none;padding:0;border:1px solid rgba(255,255,255,.42);border-radius:11px;background:rgba(255,255,255,.12);color:var(--white);cursor:pointer;transition:background .2s ease,transform .2s ease}
.sidebar-collapse:hover{background:rgba(255,255,255,.24);transform:translateY(-1px)}
.sidebar-collapse .icon{width:18px;height:18px}
.sidebar-close{display:none}
.sidebar[data-compact="true"]{width:92px;padding:20px 10px}
.sidebar[data-compact="true"] .sidebar-header{align-items:center;flex-direction:column;gap:13px}
.sidebar[data-compact="true"] .logo{justify-content:center;gap:0}
.sidebar[data-compact="true"] .logo-wordmark,.sidebar[data-compact="true"] .menu-text,.sidebar[data-compact="true"] .sidebar-user-copy{width:0;max-width:0;opacity:0;pointer-events:none}
.sidebar[data-compact="true"] .menu-label{height:0;margin:0;opacity:0;overflow:hidden}
.sidebar[data-compact="true"] .sidebar-collapse{width:44px;height:40px;padding:0}
.sidebar[data-compact="true"] .menu a{justify-content:center;gap:0;padding:11px 0}
.sidebar[data-compact="true"] .menu a:hover{transform:none}
.sidebar[data-compact="true"] .side-card{max-height:0;margin:0;padding:0;opacity:0;overflow:hidden}
.sidebar[data-compact="true"] .sidebar-user{justify-content:center;gap:0;padding:8px}
.logo-wordmark,.menu-text,.sidebar-user-copy,.menu-label,.side-card,.sidebar-user{transition:max-width .32s ease,opacity .22s ease,margin .32s ease,padding .32s ease}
.sidebar[data-compact="true"] .menu a::after{content:attr(data-tooltip);position:absolute;left:calc(100% + 13px);top:50%;z-index:5;max-width:0;overflow:hidden;transform:translate(-5px,-50%);padding:9px 0;border-left:3px solid var(--yellow);border-radius:8px;background:var(--primary-dark);color:var(--white);font-size:12px;font-weight:700;white-space:nowrap;opacity:0;visibility:hidden;pointer-events:none;transition:max-width .32s cubic-bezier(.16,1,.3,1),padding .32s cubic-bezier(.16,1,.3,1),opacity .16s ease,transform .2s ease,visibility .16s ease}
.sidebar[data-compact="true"] .menu a:hover::after,.sidebar[data-compact="true"] .menu a:focus-visible::after{max-width:190px;transform:translate(0,-50%);padding:9px 12px;opacity:1;visibility:visible}
.sidebar-header~.menu-label{font-size:10px;color:var(--yellow);font-weight:700;letter-spacing:.12em;margin:0 10px 11px}
.menu{display:flex;flex:1;flex-direction:column;gap:5px;min-height:0;overflow-x:hidden;overflow-y:auto;overscroll-behavior:contain;scrollbar-width:none;-ms-overflow-style:none}
.menu::-webkit-scrollbar{display:none}
.menu a{position:relative;display:flex;align-items:center;gap:12px;min-height:48px;padding:9px 12px;border-radius:13px;text-decoration:none;color:var(--white);font-size:13px;font-weight:600;transition:transform .24s cubic-bezier(.16,1,.3,1),background .2s ease,color .2s ease,box-shadow .2s ease}
.menu a .icon{width:37px;height:37px;padding:9px;border-radius:11px;background:rgba(255,255,255,.14);color:var(--white);transition:transform .3s cubic-bezier(.16,1,.3,1),background .2s ease,color .2s ease}
.menu a:hover{background:rgba(255,255,255,.14);color:var(--white);transform:translateX(3px)}
.menu a:hover .icon{background:var(--yellow);color:var(--primary-dark);transform:scale(1.06) rotate(-4deg)}
.menu a[aria-current="page"],.menu a[aria-current="page"]:hover{background:rgba(255,255,255,.12);color:var(--white);box-shadow:none;transform:none}
.menu a[aria-current="page"] .icon{background:transparent;color:var(--yellow);animation:nav-icon-selected .48s cubic-bezier(.16,1,.3,1)}
@keyframes nav-icon-selected{0%{transform:scale(.72) rotate(-14deg)}70%{transform:scale(1.12) rotate(5deg)}100%{transform:scale(1) rotate(0)}}
.sidebar[data-compact="false"] .menu a[aria-current="page"] .icon{animation-name:nav-icon-selected-expanded}
@keyframes nav-icon-selected-expanded{0%{transform:scale(.62) rotate(-16deg)}58%{transform:scale(1.2) rotate(7deg)}82%{transform:scale(.95) rotate(-2deg)}100%{transform:scale(1) rotate(0)}}
.menu a .menu-text{max-width:190px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;transition:max-width .32s ease,opacity .22s ease,transform .32s ease}
.menu-theme{position:relative;display:flex;align-items:center;gap:12px;width:100%;min-height:48px;padding:9px 12px;border:0;border-radius:13px;background:transparent;color:var(--white);font:600 13px Arial,sans-serif;text-align:left;cursor:pointer;transition:transform .24s cubic-bezier(.16,1,0,1),background .2s ease,color .2s ease}
.menu-theme:hover{background:rgba(255,255,255,.14);transform:translateX(3px)}
.menu-theme .menu-text{max-width:190px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.sidebar[data-compact="true"] .menu-theme{justify-content:center;gap:0;padding:11px 0}
.sidebar[data-compact="true"] .menu-theme:hover{transform:none}
.sidebar[data-compact="true"] .menu-theme::after{content:attr(data-tooltip);position:absolute;left:calc(100% + 13px);top:50%;z-index:5;max-width:0;overflow:hidden;transform:translate(-5px,-50%);padding:9px 0;border-left:3px solid var(--yellow);border-radius:8px;background:var(--primary-dark);color:var(--white);font-size:12px;font-weight:700;white-space:nowrap;opacity:0;visibility:hidden;pointer-events:none;transition:max-width .32s cubic-bezier(.16,1,.3,1),padding .32s cubic-bezier(.16,1,.3,1),opacity .16s ease,transform .2s ease,visibility .16s ease}
.sidebar[data-compact="true"] .menu-theme:hover::after,.sidebar[data-compact="true"] .menu-theme:focus-visible::after{max-width:190px;transform:translate(0,-50%);padding:9px 12px;opacity:1;visibility:visible}
.theme-switch{position:relative;display:block;width:24px;height:24px;flex:none;overflow:visible}
.theme-switch .icon{position:absolute;inset:0;width:20px;height:20px;margin:auto;transform-origin:center;transition:opacity .2s ease,transform .35s cubic-bezier(.22,.68,0,1)}
.theme-switch-moon{opacity:1;transform:rotate(0) scale(1)}
.theme-switch-sun{opacity:0;transform:rotate(35deg) scale(.5)}
html[data-theme="dark"] .theme-switch-moon{opacity:0;transform:rotate(-35deg) scale(.5)}
html[data-theme="dark"] .theme-switch-sun{opacity:1;transform:rotate(0) scale(1)}
.sidebar-footer{display:grid;gap:12px;margin-top:auto;padding-top:12px}
.side-card{border-radius:15px;background:rgba(255,255,255,.12);color:var(--white);padding:14px;font-size:11px;line-height:1.55}
.side-card b{display:block;margin-bottom:4px;color:var(--yellow);font-size:12px}
.sidebar-user{display:flex;align-items:center;gap:10px;min-width:0;padding:9px;border:1px solid rgba(255,255,255,.32);border-radius:14px;background:rgba(255,255,255,.1)}
.sidebar-avatar{display:grid;flex:none;place-items:center;width:38px;height:38px;border-radius:12px;background:var(--yellow);color:var(--primary-dark);font-size:15px;font-weight:800}
.sidebar-user-copy{display:grid;min-width:0;gap:3px;overflow:hidden;white-space:nowrap}
.sidebar-user-copy strong{overflow:hidden;color:var(--white);font-size:12px;text-overflow:ellipsis}
.sidebar-user-copy span{overflow:hidden;color:#e4edfa;font-size:10px;text-overflow:ellipsis}
.sidebar-overlay{position:fixed;inset:0;z-index:40;border:0;background:rgba(5,31,76,.7);opacity:0;visibility:hidden;pointer-events:none;transition:opacity .32s ease,visibility .32s ease}
body.sidebar-mobile-open .sidebar-overlay{opacity:1;visibility:visible;pointer-events:auto}
body.sidebar-mobile-open{overflow:hidden}
.mobile-nav-toggle{display:none}
.topbar h2{color:var(--text)}
.clock{color:var(--muted)}
.clock b{color:var(--primary)}
.footer{color:var(--muted)}

.main{margin-left:112px;padding:26px 35px;animation:none;transition:none}
.sidebar{transition:none;will-change:auto}
.menu a[aria-current="page"] .icon{animation:none}
html{scroll-behavior:auto}
.sidebar[data-compact="false"]:hover~.main,.sidebar[data-compact="false"]:focus-within~.main{margin-left:310px}
@media(min-width:701px){.main.page-products{padding-left:12px}.sidebar[data-compact="false"][data-pinned="true"]{opacity:1;transform:translateX(0) scale(1);box-shadow:0 20px 50px rgba(5,31,76,.28)}.sidebar[data-compact="false"][data-pinned="true"]~.main{margin-left:310px}}
.topbar{display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;gap:15px}
.topbar h2{color:var(--text);font-size:22px}
.clock{font-size:13px;color:var(--muted);margin-top:6px}
.clock b{color:var(--primary)}
.user-profile{display:flex;align-items:center;gap:10px;background:#fff;padding:8px 14px;border:1px solid var(--border);border-radius:10px}
.header-actions{display:flex;align-items:center;gap:10px}
.header-actions .btn{min-height:38px;padding:9px 14px}
.header-actions form{margin:0}
.avatar{width:34px;height:34px;background:var(--primary);color:#fff;border-radius:50%;display:grid;place-items:center;font-weight:bold}
.user-profile span{font-size:12px;font-weight:bold}

/* BUTTONS */
.btn{position:relative;display:inline-flex;align-items:center;justify-content:center;gap:8px;border:none;padding:11px 18px;border-radius:8px;font-size:13px;font-weight:bold;cursor:pointer;overflow:hidden;transition:transform .18s ease,box-shadow .18s ease,background .18s ease;text-decoration:none}
.btn:not(:disabled):active{transform:translateY(1px) scale(.98)}
.btn:not(:disabled):hover{box-shadow:0 7px 18px rgba(24,83,163,.14)}
.ripple{position:absolute;border-radius:50%;background:currentColor;opacity:.16;transform:scale(0);animation:ripple .55s ease-out;pointer-events:none}
.icon-btn,.page-btn,.modal-x,.status-dropdown button,.category-dropdown button{position:relative;overflow:hidden}
@keyframes ripple{to{transform:scale(3.5);opacity:0}}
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
.hero{position:relative;overflow:hidden;background:var(--primary);color:#fff;border-radius:16px;padding:32px 34px;margin-bottom:24px;min-height:190px;isolation:isolate}
.hero::before{content:"";position:absolute;inset:-40% -20% auto auto;width:260px;height:260px;border-radius:50%;background:rgba(255,255,255,.055);animation:hero-glow 7s ease-in-out infinite alternate}
@keyframes hero-glow{to{transform:translate(-34px,18px) scale(1.12)}}
.hero h1,.hero p,.greeting-subtitle{position:relative;z-index:1;max-width:calc(50% - 18px)}
.hero h1{font-size:28px;line-height:1.25}
.hero p{margin:10px 0 22px;font-size:14px;line-height:1.6;color:#dbe7f7}
.greeting-subtitle{display:block;margin-top:10px;color:#dbe7f7;font-size:14px;line-height:1.55}
.auth-popup{width:min(720px,calc(100vw - 32px));height:min(650px,calc(100dvh - 32px));max-width:none;max-height:none;margin:auto;padding:0;overflow:visible;border:0;border-radius:24px;background:transparent;box-shadow:none}
.auth-popup.is-authenticating{width:min(1040px,calc(100vw - 32px));height:min(740px,calc(100dvh - 32px))}
.auth-popup::backdrop{background:rgba(8,24,44,.44);backdrop-filter:blur(9px)}
.auth-choice{position:relative;display:grid;width:100%;height:100%;place-items:center;overflow:visible;padding:0;border:0;border-radius:24px;background:transparent;color:#fff;text-align:center}
.auth-choice[hidden]{display:none}
.auth-choice-title{position:absolute;left:50%;margin:0;opacity:0;visibility:hidden;transform:translate(-50%,8px);transition:opacity .35s ease,transform .45s cubic-bezier(.2,.8,.2,1),visibility 0s linear .35s;text-shadow:0 2px 12px rgba(5,25,48,.42)}
.auth-choice-title{top:11%;font-size:clamp(20px,3vw,28px);letter-spacing:.12em}
.auth-choice.is-revealed .auth-choice-title{opacity:1;visibility:visible;transform:translate(-50%,0);transition-delay:0s}
.auth-radial{position:relative;width:min(420px,72vw);aspect-ratio:1;margin:20px auto 0;display:grid;place-items:center}
.auth-orbit{position:absolute;inset:13%;border:1px solid rgba(255,255,255,.34);border-radius:50%;opacity:0;transform:scale(.86);transition:opacity .5s ease,transform .65s cubic-bezier(.16,1,.3,1);box-shadow:0 0 0 18px rgba(255,255,255,.035),0 0 0 38px rgba(255,255,255,.025)}
.auth-orbit::before,.auth-orbit::after{position:absolute;inset:13%;border:1px dashed rgba(255,255,255,.3);border-radius:50%;content:""}
.auth-orbit::after{inset:27%;border-style:solid;border-color:rgba(241,199,64,.8)}
.auth-choice.is-revealed .auth-orbit{opacity:1;transform:scale(1)}
.auth-radial-logo-button{position:relative;z-index:3;display:grid;width:132px;height:132px;place-items:center;padding:8px;border:0;border-radius:50%;background:transparent;cursor:pointer;filter:drop-shadow(0 10px 28px rgba(5,25,48,.32));transition:transform .35s cubic-bezier(.16,1,.3,1),filter .35s ease}
.auth-radial-logo-button:hover,.auth-radial-logo-button:focus-visible{transform:scale(1.06);filter:drop-shadow(0 12px 34px rgba(5,25,48,.5))}
.auth-radial-logo{display:block;width:100%;height:100%;padding:10px;border:4px solid rgba(241,199,64,.92);border-radius:50%;background:rgba(255,255,255,.92);object-fit:contain}
.auth-radial-option{position:absolute;z-index:2;display:grid;min-height:48px;place-items:center;padding:11px 17px;border:1px solid rgba(255,255,255,.55);border-radius:999px;background:rgba(12,35,61,.18);backdrop-filter:blur(8px);color:#fff;font:700 13px Arial,sans-serif;text-shadow:0 1px 5px rgba(0,0,0,.3);white-space:nowrap;cursor:pointer;opacity:0;visibility:hidden;pointer-events:none;box-shadow:0 8px 24px rgba(5,25,48,.12);transition:opacity .32s ease,transform .48s cubic-bezier(.16,1,.3,1),visibility 0s linear .32s,border-color .2s ease,background .2s ease}
.auth-choice.is-revealed .auth-radial-option{opacity:1;visibility:visible;pointer-events:auto;transition-delay:0s}
.auth-radial-option:hover,.auth-radial-option:focus-visible{border-color:var(--yellow);background:rgba(12,35,61,.38);box-shadow:0 12px 28px rgba(5,25,48,.25)}
.auth-radial-login{top:0;left:50%;transform:translate(-50%,38px) scale(.65)}
.auth-choice.is-revealed .auth-radial-login{transform:translate(-50%,0) scale(1)}
.auth-radial-register{bottom:12%;left:-1%;transform:translate(28px,-28px) scale(.65)}
.auth-choice.is-revealed .auth-radial-register{transform:translate(0) scale(1)}
.auth-radial-home{right:-1%;bottom:12%;max-width:48%;white-space:normal;line-height:1.3;transform:translate(-28px,-28px) scale(.65)}
.auth-choice.is-revealed .auth-radial-home{transform:translate(0) scale(1)}
.auth-popup iframe{display:block;width:100%;height:100%;border:0;border-radius:22px;background:transparent}
.auth-popup-close,.auth-popup-back{position:absolute;z-index:2;top:12px;right:12px;min-width:38px;min-height:38px;padding:7px 12px;border:1px solid #e4eaf2;border-radius:999px;background:#fff;color:#172a40;font-size:14px;line-height:1;cursor:pointer;box-shadow:0 3px 12px rgba(17,43,74,.12)}
.auth-popup-form{position:relative;width:100%;height:100%;background:transparent}
.auth-popup-back{right:12px;left:auto;font-size:12px;font-weight:700}
.auth-popup-form iframe{padding-top:0}
.auth-popup-form[hidden]{display:none}
.finance-intro{display:flex;align-items:flex-end;justify-content:space-between;gap:24px;margin-bottom:20px;padding:26px 30px;border-radius:18px;background:linear-gradient(125deg,var(--primary),var(--primary-dark));color:#fff;box-shadow:0 12px 28px rgba(24,83,163,.16)}
.finance-intro h1{margin-top:7px;font-size:26px;line-height:1.2}
.finance-intro p{max-width:600px;margin-top:9px;color:#dbe7f7;font-size:13px;line-height:1.55}
.finance-eyebrow{color:var(--yellow);font-size:10px;font-weight:800;letter-spacing:.14em}
.finance-period-picker{display:grid;min-width:205px;gap:7px;color:#dbe7f7;font-size:12px;font-weight:700}
.finance-period-picker input,.finance-disbursement-form select{min-height:42px;padding:9px 12px;border:1px solid var(--border);border-radius:9px;background:#fff;color:var(--text);font:inherit}
.finance-period-summary{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin-bottom:18px}
.finance-period-summary>div{display:grid;gap:7px;padding:16px 18px;border:1px solid var(--border);border-radius:13px;background:#fff;box-shadow:0 5px 16px rgba(16,40,80,.045)}
.finance-summary-label{color:var(--muted);font-size:11px}
.finance-period-summary strong{color:var(--primary);font-size:16px}
.finance-create-row,.finance-report-heading,.finance-report-total{display:flex;align-items:center;justify-content:space-between;gap:16px}
.finance-create-row{margin:-3px 0 16px;color:var(--muted);font-size:12px}
.finance-history{margin:0 0 15px;padding:12px 14px;border:1px solid var(--border);border-radius:11px;background:#fff;color:var(--primary)}
.finance-history>summary{font-size:11px;font-weight:700;cursor:pointer}
.finance-history>div{display:flex;flex-wrap:wrap;gap:7px;margin-top:10px}
.finance-history button{padding:7px 10px;border:1px solid var(--border);border-radius:8px;background:var(--tint);color:var(--primary);font:700 10px Arial,sans-serif;cursor:pointer}
.finance-history span{color:var(--muted);font-size:10px}
.finance-report-card{margin-bottom:18px;padding:20px 22px;border:1px solid var(--border);border-radius:15px;background:#fff;box-shadow:0 7px 20px rgba(16,40,80,.05)}
.finance-report-heading h2{margin-top:5px;color:var(--text);font-size:17px}
.finance-year-picker{display:grid;gap:5px;color:var(--muted);font-size:11px}
.finance-year-picker input{width:110px;min-height:38px;padding:7px 10px;border:1px solid var(--border);border-radius:8px;background:#fff;color:var(--text);font:inherit}
.finance-report-total{margin:16px 0;padding:13px 15px;border-radius:10px;background:var(--tint);color:var(--muted);font-size:12px}
.finance-report-total strong{color:var(--primary);font-size:17px}
.finance-report-table-wrap{overflow-x:auto}
.finance-report-table{width:100%;border-collapse:collapse;text-align:left;font-size:12px}
.finance-report-table th,.finance-report-table td{padding:10px 9px;border-bottom:1px solid var(--border)}
.finance-report-table th{color:var(--muted);font-size:10px;text-transform:uppercase;letter-spacing:.06em}
.finance-submissions{display:grid;grid-template-columns:minmax(0,1fr);gap:16px}
.finance-submission{min-width:0;padding:22px;border:1px solid var(--border);border-radius:16px;background:#fff;box-shadow:0 8px 24px rgba(16,40,80,.055)}
.finance-submission-header{display:flex;align-items:center;justify-content:space-between;gap:16px;padding-bottom:16px;border-bottom:1px solid var(--border)}
.finance-submission-number{color:var(--primary);font-size:10px;font-weight:800;letter-spacing:.13em}
.finance-submission-header h2{margin-top:5px;color:var(--text);font-size:19px}
.finance-amount{display:grid;gap:5px;text-align:right}
.finance-amount>span{color:var(--muted);font-size:11px}
.finance-amount strong{color:var(--primary);font-size:18px}
.finance-section{padding:17px 0;border-bottom:1px solid var(--border)}
.finance-section:last-child{padding-bottom:0;border-bottom:0}
.finance-section-heading{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px}
.finance-section-heading h3{color:var(--primary);font-size:14px}
.finance-section-heading p{margin-top:5px;color:var(--muted);font-size:11px;line-height:1.45}
.finance-items-list{display:grid;gap:8px;margin-bottom:14px}
.finance-saved-item{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;padding:12px 14px;border:1px solid var(--border);border-radius:10px;background:#f8fafd}
.finance-saved-item strong{font-size:12px}
.finance-saved-item p{margin-top:4px;color:var(--muted);font-size:11px;line-height:1.5;white-space:pre-wrap}
.finance-saved-item>b{flex:none;color:var(--primary);font-size:12px}
.finance-zero-state{padding:12px 14px;border:1px dashed var(--border);border-radius:10px;color:var(--muted);font-size:12px}
.finance-edit-heading{display:flex;align-items:baseline;justify-content:space-between;gap:12px;margin:4px 0 10px}
.finance-edit-heading strong{font-size:12px}
.finance-edit-heading span{color:var(--muted);font-size:10px}
.finance-item-entries{display:grid;gap:10px}
.finance-item-entry{display:grid;grid-template-columns:minmax(180px,1fr) minmax(150px,220px) auto;align-items:start;gap:10px;padding:12px;border:1px solid var(--border);border-radius:11px;background:#fff}
.finance-field{display:grid;min-width:0;gap:6px;color:#58677d;font-size:11px;font-weight:700}
.finance-field b{color:var(--danger)}
.finance-field input,.finance-field textarea{width:100%;min-width:0;padding:10px 11px;border:1px solid var(--border);border-radius:8px;background:#fff;color:var(--text);font:400 12px Arial,sans-serif}
.finance-field textarea{min-height:66px;resize:vertical;line-height:1.45}
.finance-field-description{grid-column:1/3}
.finance-remove-item{min-height:38px;padding:8px 11px;border:1px solid #efd3d0;border-radius:8px;background:#fff;color:var(--danger);font-size:11px;font-weight:700;cursor:pointer}
.finance-form-actions{display:flex;justify-content:space-between;gap:10px;margin-top:12px}
.finance-approval-form{display:grid;justify-items:start;gap:12px}
.finance-approvals{display:flex;flex-wrap:wrap;gap:10px}
.finance-approval{display:flex;align-items:center;gap:8px;min-height:38px;padding:8px 11px;border:1px solid var(--border);border-radius:9px;background:#f8fafd;color:var(--text);font-size:11px}
.finance-approval input{width:16px;height:16px;accent-color:var(--primary)}
.finance-approval-list{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px;margin-bottom:12px}
.finance-approval-row{display:flex;align-items:center;gap:9px;min-width:0;padding:10px;border:1px solid var(--border);border-radius:9px;color:var(--muted)}
.finance-approval-row>span:last-child{display:grid;gap:4px;min-width:0}
.finance-approval-row strong{color:var(--text);font-size:10px}
.finance-approval-row small{color:var(--muted);font-size:9px;line-height:1.4}
.finance-approval-row.is-approved{border-color:#b8e2d2;background:#f2fbf7}
.finance-approval-mark{color:var(--muted);font-size:17px}
.finance-approval-row.is-approved .finance-approval-mark{color:#16845b}
.finance-state-pill,.finance-status-pill{display:inline-flex;align-items:center;min-height:24px;margin-top:8px;padding:4px 9px;border-radius:999px;background:#eef3fa;color:#53657c;font-size:10px;font-weight:700}
.finance-state-pill.state-submitted{background:#edf5ff;color:#215ca8}
.finance-state-pill.state-returned{background:#fff3df;color:#9b6400}
.finance-state-pill.state-draft{background:#f1f2f4;color:#626d7d}
.finance-owner{display:grid;gap:3px;margin-top:8px}
.finance-owner strong{color:var(--text);font-size:12px}
.finance-owner span{color:var(--muted);font-size:10px}
.finance-submit-request{width:100%;margin-top:10px}
.finance-return-note{margin-bottom:12px;padding:12px;border-left:3px solid #d59726;border-radius:6px;background:#fff8eb;color:#765316;font-size:11px}
.finance-return-note p{margin-top:4px;line-height:1.5}
.finance-disbursement-row{display:flex;align-items:center;gap:12px;flex-wrap:wrap}
.finance-return-form{display:grid;grid-template-columns:minmax(0,1fr) auto;align-items:end;gap:10px;margin-top:14px;padding-top:14px;border-top:1px solid var(--border)}
.finance-return-form textarea{min-height:60px;resize:vertical}
.finance-activity{margin-top:10px}
.finance-activity>summary{color:var(--primary);font-size:11px;font-weight:700;cursor:pointer}
.finance-activity ol{display:grid;gap:7px;margin:10px 0 0;padding:0;list-style:none}
.finance-activity li{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:9px 10px;border:1px solid var(--border);border-radius:8px}
.finance-activity li>span{display:grid;gap:4px}
.finance-activity li strong{font-size:10px}
.finance-activity li small,.finance-no-activity{color:var(--muted);font-size:10px}
.finance-activity details summary{color:var(--primary);font-size:10px;cursor:pointer}
.finance-activity pre{max-width:min(560px,70vw);overflow:auto;padding:8px;background:var(--tint);font-size:9px;white-space:pre-wrap}
.finance-no-activity{margin-top:8px}
.finance-disbursement-form{display:flex;align-items:center;gap:10px}
.finance-disbursement-form select{min-width:220px;font-size:12px}
.finance-disbursement-form select:disabled{opacity:.6;cursor:not-allowed}
html[data-theme="dark"] .finance-period-summary>div,html[data-theme="dark"] .finance-submission{background:#0f1b2b;border-color:#263b52}
html[data-theme="dark"] .finance-summary-label,html[data-theme="dark"] .finance-amount>span,html[data-theme="dark"] .finance-section-heading p,html[data-theme="dark"] .finance-saved-item p{color:#9fb2c9}
html[data-theme="dark"] .finance-period-summary strong,html[data-theme="dark"] .finance-submission-number,html[data-theme="dark"] .finance-submission-header h2,html[data-theme="dark"] .finance-amount strong,html[data-theme="dark"] .finance-section-heading h3,html[data-theme="dark"] .finance-edit-heading strong{color:#72eaff}
html[data-theme="dark"] .finance-saved-item,html[data-theme="dark"] .finance-approval{background:#14263b;border-color:#263b52;color:#eaf6ff}
html[data-theme="dark"] .finance-item-entry{background:#101d2d;border-color:#263b52}
html[data-theme="dark"] .finance-field{color:#c2d2e2}
html[data-theme="dark"] .finance-field input,html[data-theme="dark"] .finance-field textarea,html[data-theme="dark"] .finance-period-picker input,html[data-theme="dark"] .finance-disbursement-form select{background:#0b1524;border-color:#2b415a;color:#eaf6ff}
html[data-theme="dark"] .finance-zero-state{border-color:#2b415a;color:#9fb2c9}
html[data-theme="dark"] .finance-remove-item{background:#261a22;border-color:#59303a;color:#ff9999}
html[data-theme="dark"] .finance-report-card{background:#0f1b2b;border-color:#263b52}
html[data-theme="dark"] .finance-history{background:#0f1b2b;border-color:#263b52}
html[data-theme="dark"] .finance-history button{background:#14263b;border-color:#263b52;color:#72eaff}
html[data-theme="dark"] .finance-report-heading h2,html[data-theme="dark"] .finance-approval-row strong,html[data-theme="dark"] .finance-owner strong{color:#eaf6ff}
html[data-theme="dark"] .finance-year-picker input,html[data-theme="dark"] .finance-report-table td{background:#0b1524;border-color:#263b52;color:#eaf6ff}
html[data-theme="dark"] .finance-report-total{background:#14263b}
html[data-theme="dark"] .finance-report-total strong{color:#72eaff}
html[data-theme="dark"] .finance-approval-row{background:#101d2d;border-color:#263b52}
html[data-theme="dark"] .finance-approval-row.is-approved{background:#102820;border-color:#235741}
html[data-theme="dark"] .finance-return-note{background:#2d2516;color:#f4d38d}
.hero-actions{display:flex;gap:10px;flex-wrap:wrap;position:relative;z-index:2}
.circuit{position:absolute;right:0;top:12px;height:min(68%,180px);width:48%;pointer-events:none}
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
.page-dashboard .hero{padding-bottom:72px}
.page-dashboard .stats{position:relative;z-index:3;margin-top:-64px;margin-bottom:34px;padding:0 12px}
.stat-card-group{position:relative;min-width:0}
.stat-card-group:hover,.stat-card-group:focus-within{z-index:20}
.stat-card{position:relative;display:block;width:100%;min-height:126px;appearance:none;font:inherit;color:inherit;text-decoration:none;background:rgba(255,255,255,.97);border:1px solid rgba(24,83,163,.12);border-radius:16px;padding:15px 16px;cursor:pointer;text-align:left;overflow:hidden;backdrop-filter:blur(10px);box-shadow:0 12px 28px rgba(9,38,77,.13);transition:transform .24s cubic-bezier(.22,.68,0,1),box-shadow .24s ease,border-color .24s ease,background .24s ease}
.stat-card::after{content:"";position:absolute;top:-80%;left:-40%;width:35%;height:260%;background:linear-gradient(90deg,transparent,rgba(255,255,255,.7),transparent);transform:rotate(18deg);transition:left .55s ease}
.stat-card:hover{transform:translateY(-5px);box-shadow:0 16px 32px rgba(24,83,163,.2);border-color:rgba(24,83,163,.34)}
.stat-card[aria-pressed="true"]{z-index:2;transform:translateY(-5px) scale(1.025);background:#fff;border-color:rgba(24,83,163,.32);outline:2px solid rgba(241,199,64,.78);outline-offset:2px;box-shadow:0 16px 32px rgba(24,83,163,.22);animation:stat-card-select .4s cubic-bezier(.22,.68,0,1) both}
@keyframes stat-card-select{0%{transform:translateY(0) scale(1)}65%{transform:translateY(-7px) scale(1.04)}100%{transform:translateY(-5px) scale(1.025)}}
.stat-card[aria-pressed="true"]::after{left:110%}
.stat-card[aria-pressed="true"] .stat-icon{transform:scale(1.06);background:var(--primary);color:#fff}
.status-filter-group .stat-card[aria-pressed="true"] .stat-icon,.software-category-group.is-selected .stat-icon{background:var(--yellow);color:#6b5200}
.stat-card:hover::after{left:110%}
.stat-card-group.is-selected{z-index:2}
.status-filter-group .stat-card{height:100%}
.status-filter-group>.stat-card .stat-icon{background:#fdf3cc;color:#8a6a00}
.category-filter-group .stat-card{height:100%}
.category-filter-group .stat-icon{background:var(--tint);color:var(--primary)}
.category-filter-group.is-selected .stat-icon{background:var(--primary);color:#fff}
.software-category-group.is-selected .stat-icon{background:var(--yellow);color:#6b5200}
.status-dropdown,.category-dropdown{position:absolute;top:calc(100% + 8px);left:0;right:0;z-index:40;display:grid;gap:3px;padding:8px;background:#fff;border:1px solid var(--border);border-top:3px solid var(--yellow);border-radius:11px;box-shadow:0 14px 30px rgba(16,40,80,.18);opacity:0;visibility:hidden;transform:translateY(-7px);pointer-events:none;transition:opacity .18s ease,transform .18s ease,visibility .18s ease}
.status-dropdown::before,.category-dropdown::before{content:"";position:absolute;top:-10px;left:0;right:0;height:10px}
.status-filter-group:hover .status-dropdown,.status-filter-group:focus-within .status-dropdown,.category-filter-group:hover .category-dropdown,.category-filter-group:focus-within .category-dropdown{opacity:1;visibility:visible;transform:none;pointer-events:auto}
.status-dropdown button,.category-dropdown button{width:100%;display:flex;align-items:center;justify-content:space-between;gap:10px;padding:9px 10px;border:0;border-radius:7px;background:transparent;color:var(--text);font-size:12px;text-align:left;cursor:pointer;transition:transform .16s ease,background .16s ease,color .16s ease}
.status-dropdown button:hover,.status-dropdown button:focus-visible,.status-dropdown button[aria-pressed="true"],.category-dropdown button:hover,.category-dropdown button:focus-visible,.category-dropdown button[aria-pressed="true"]{background:var(--tint);color:var(--primary-dark);transform:translateX(2px)}
.status-dropdown button:not(:disabled):active,.category-dropdown button:not(:disabled):active{transform:scale(.98)}
.status-count{min-width:25px;padding:3px 7px;border-radius:12px;background:#fdf3cc;color:#6b5200;font-size:11px;font-weight:bold;text-align:center}
.stat-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:12px}
.stat-icon{width:34px;height:34px;display:grid;place-items:center;border-radius:12px;background:var(--tint);color:var(--primary);transition:transform .24s cubic-bezier(.22,.68,0,1),background .24s ease,color .24s ease}
.stat-icon .icon{width:17px;height:17px}
.stat-card p{color:var(--primary-dark);font-size:13px;font-weight:700;letter-spacing:.1px;line-height:1.35}
.stat-card h3{font-size:16px;line-height:1;color:var(--primary);font-variant-numeric:tabular-nums}
.stat-description{display:block;margin-top:4px;color:var(--muted);font-size:10px;line-height:1.45}

/* PANELS */
.grid2{display:grid;grid-template-columns:1.4fr 1fr;gap:16px;margin-bottom:24px}
.card{background:#fff;border:1px solid var(--border);border-radius:12px;padding:22px;transition:box-shadow .25s ease,border-color .25s ease}
.grid2 .card:hover,.page-products .card:hover,.page-categories .card:hover,.page-techstack .card:hover,.page-legalitas .card:hover,.page-identity .card:hover{box-shadow:0 12px 28px rgba(16,40,80,.09)}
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
tbody tr{transition:background .15s,transform .18s ease,box-shadow .18s ease}
tbody tr:hover{background:#f8fbff;box-shadow:inset 3px 0 0 var(--yellow)}
tbody tr:nth-child(2){animation-delay:.025s}tbody tr:nth-child(3){animation-delay:.05s}tbody tr:nth-child(4){animation-delay:.075s}tbody tr:nth-child(5){animation-delay:.1s}tbody tr:nth-child(6){animation-delay:.125s}tbody tr:nth-child(7){animation-delay:.15s}tbody tr:nth-child(8){animation-delay:.175s}tbody tr:nth-child(9){animation-delay:.2s}tbody tr:nth-child(10){animation-delay:.225s}
tr.new{animation:flash 1.8s}
@keyframes flash{from{background:#fdf3cc}to{background:transparent}}
.product-name{font-weight:bold}
.product-code{font-size:11px;color:var(--muted);margin-top:4px}
.product-thumb{width:48px;height:48px;display:grid;place-items:center;overflow:hidden;border:1px solid var(--border);border-radius:9px;background:var(--tint);color:var(--primary)}
.product-thumb img{display:block;width:100%;height:100%;object-fit:contain}
.product-thumb .icon{width:20px;height:20px}
.current-image{margin-top:10px;color:var(--muted);font-size:11px;line-height:1.4}
.current-image img{display:block;width:min(240px,100%);height:160px;object-fit:contain;background:#fff;border:1px solid var(--border);border-radius:9px;margin-bottom:5px}
.cell-desc{max-width:380px;color:#58677d;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.category{display:inline-block;background:var(--tint);color:var(--primary);padding:6px 10px;border-radius:6px;font-size:11px;font-weight:bold;text-decoration:none;white-space:nowrap}
a.category:hover{background:#dbe7f7}
.status{display:inline-block;padding:6px 11px;border-radius:20px;font-size:11px;font-weight:bold;white-space:nowrap}
.completed{background:var(--primary);color:#fff}
.testing{background:var(--yellow);color:#3a2e00}
.prototype{background:#cfe0f6;color:var(--primary-dark)}
.inactive{background:#eef1f5;color:#6b7a90}
.row-actions{display:flex;gap:4px;justify-content:flex-end}
.icon-btn{display:inline-grid;place-items:center;background:none;border:none;color:var(--muted);cursor:pointer;padding:8px;border-radius:6px;transition:transform .18s ease,background .18s ease,color .18s ease}
.icon-btn .icon{width:16px;height:16px}
.icon-btn:hover{background:var(--tint);color:var(--primary);transform:translateY(-1px)}
.icon-btn.del:hover{background:#fdecec;color:var(--danger)}
.icon-btn:not(:disabled):active{transform:scale(.92)}
.empty{text-align:center;padding:35px;color:var(--muted);font-size:13px}
.empty .icon{display:block;width:28px;height:28px;margin:0 auto 10px;color:#a9b6c9}
.footer{text-align:center;margin-top:28px;color:var(--muted);font-size:11px}

/* Page-specific layouts use the shared blue, yellow, and neutral palette. */
.page-dashboard .hero{box-shadow:0 12px 28px rgba(24,83,163,.16)}
.page-dashboard .dashboard-products{margin-bottom:24px;border-top:5px solid var(--yellow);box-shadow:0 8px 24px rgba(16,40,80,.06)}
.dashboard-products-wrap{position:relative;min-height:120px}
.dashboard-products-wrap.loading{opacity:.55;pointer-events:none}
.dashboard-product-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:18px}
.dashboard-product-grid[hidden]{display:none}
.dashboard-product-card{display:block;min-width:0;padding:0;overflow:hidden;border:1px solid var(--border);border-radius:13px;background:#fff;color:inherit;text-align:left;cursor:pointer;box-shadow:0 5px 16px rgba(16,40,80,.06);transition:transform .24s cubic-bezier(.22,.68,0,1),box-shadow .24s ease,border-color .24s ease}
.dashboard-product-card:hover,.dashboard-product-card:focus-visible{transform:translateY(-5px);border-color:#b9cde8;box-shadow:0 14px 28px rgba(16,40,80,.14)}
.dashboard-product-image{position:relative;display:grid;place-items:center;aspect-ratio:1/1;overflow:hidden;background:var(--white)}
.dashboard-product-image>img{position:absolute;inset:0;display:block;width:100%;height:100%;object-fit:contain}
.dashboard-product-image>.status{position:absolute;top:12px;left:12px;max-width:calc(100% - 24px);overflow:hidden;text-overflow:ellipsis;background:var(--primary);color:var(--white);border:2px solid var(--yellow);box-shadow:0 3px 10px rgba(16,40,80,.15)}
.dashboard-product-placeholder{display:grid;place-items:center;width:68px;height:68px;border:2px solid var(--primary);border-radius:20px;background:var(--yellow);color:var(--primary);transform:rotate(-7deg)}
.dashboard-product-placeholder .icon{width:30px;height:30px}
.dashboard-product-open{position:absolute;right:12px;bottom:12px;display:flex;align-items:center;gap:6px;padding:8px 11px;border-radius:20px;background:var(--yellow);color:var(--primary-dark);font-size:11px;font-weight:bold;opacity:0;transform:translateY(5px);transition:opacity .2s ease,transform .2s ease}
.dashboard-product-open .icon{width:13px;height:13px}
.dashboard-product-card:hover .dashboard-product-open,.dashboard-product-card:focus-visible .dashboard-product-open{opacity:1;transform:none}
.dashboard-product-copy{display:grid;grid-template-rows:auto minmax(22px,auto) minmax(30px,auto);gap:5px;min-width:0;min-height:116px;padding:10px 12px 11px;border-top:1px solid rgba(241,199,64,.55);background:linear-gradient(145deg,var(--primary),var(--primary-dark))}
.dashboard-product-meta{display:flex;align-items:flex-start;justify-content:space-between;min-width:0;gap:8px;color:var(--yellow);font-size:10px;line-height:1.35;font-weight:bold;letter-spacing:.04em;text-transform:uppercase}
.dashboard-product-meta span:first-child{display:-webkit-box;flex:1;min-width:0;overflow:hidden;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow-wrap:anywhere}
.dashboard-product-meta span:last-child{flex:none;white-space:nowrap}
.dashboard-product-name{display:-webkit-box;min-width:0;min-height:22px;overflow:hidden;color:var(--white);font-size:15px;line-height:1.35;font-weight:bold;text-overflow:ellipsis;white-space:normal;overflow-wrap:anywhere;-webkit-line-clamp:1;-webkit-box-orient:vertical}
.dashboard-product-description{min-width:0;min-height:30px;color:rgba(255,255,255,.84);font-size:11px;line-height:1.4;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
.product-detail-dialog{max-height:92vh}
.product-detail-dialog>.modal-head,.product-detail-dialog>.modal-foot{flex:none}
.product-detail-body{display:block;max-height:calc(92vh - 132px);padding:22px}
.product-detail-hero{display:grid;grid-template-columns:180px 1fr;gap:20px;align-items:center;padding-bottom:20px;border-bottom:1px solid var(--border)}
.product-detail-image{position:relative;display:grid;place-items:center;aspect-ratio:4/3;overflow:hidden;border-radius:11px;background:var(--tint);color:var(--primary)}
.product-detail-image img{position:absolute;inset:0;display:block;width:100%;height:100%;object-fit:contain}
.product-detail-image .icon{width:42px;height:42px}
.product-detail-hero h4{margin:8px 0;color:var(--primary-dark);font-size:21px}
.product-detail-hero p,.product-detail-section p{color:#58677d;font-size:13px;line-height:1.65}
.product-detail-hero .status{margin-bottom:8px}
.product-detail-section{padding:18px 0;border-bottom:1px solid var(--border)}
.product-detail-section:last-child{border-bottom:0}
.product-detail-section>h4{margin-bottom:11px;color:var(--primary);font-size:14px}
.product-detail-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.product-detail-grid>div{min-width:0}
.product-detail-grid dt{margin-bottom:4px;color:var(--muted);font-size:11px}
.product-detail-grid dd{color:var(--text);font-size:13px;line-height:1.5;overflow-wrap:anywhere}
.product-detail-grid ul,.product-detail-section>ul{display:grid;gap:6px;padding-left:18px;color:#58677d;font-size:12px;line-height:1.5}
.product-detail-section a{color:var(--primary);overflow-wrap:anywhere}
.product-detail-section a span{display:block;color:var(--muted);font-size:11px}
.product-detail-components{list-style:none;padding:0!important}
.product-detail-components li{display:grid;gap:3px;padding:10px 12px;border:1px solid var(--border);border-radius:8px;background:#fbfcff}
.product-detail-components b{color:var(--primary-dark);font-size:12px}
.product-detail-components span,.product-detail-muted{color:var(--muted);font-size:12px;line-height:1.5}
.product-detail-dialog .modal-foot{border-top:1px solid var(--border)}
.page-products .card{border-top:5px solid var(--yellow);box-shadow:0 8px 24px rgba(16,40,80,.06)}
.page-products .content-header{justify-content:flex-start;padding-bottom:16px;border-bottom:1px solid var(--border)}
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
.page-btn{min-width:34px;height:34px;display:inline-grid;place-items:center;padding:0 8px;border:1px solid var(--border);background:#fff;border-radius:8px;color:#58677d;font-size:12px;font-weight:bold;cursor:pointer;transition:transform .18s ease,box-shadow .18s ease,background .18s ease,color .18s ease,border-color .18s ease}
.page-btn .icon{width:16px;height:16px}
.page-btn:hover:not(:disabled){background:var(--tint);color:var(--primary);transform:translateY(-2px);box-shadow:0 5px 12px rgba(24,83,163,.12)}
.page-btn:not(:disabled):active{transform:scale(.94)}
.page-btn.on{background:var(--primary);border-color:var(--primary);color:#fff}
.page-btn:disabled{opacity:.45;cursor:not-allowed}
.page-gap{display:inline-grid;place-items:center;min-width:20px;color:var(--muted)}

/* MODAL + TOAST */
dialog{border:none;border-radius:14px;padding:0;width:min(440px,92vw);max-height:92vh;margin:auto;box-shadow:0 20px 60px rgba(16,40,80,.3);overflow:hidden;color:var(--text)}
dialog[open]{animation:dialog-enter .24s cubic-bezier(.22,.68,0,1) both}
@keyframes dialog-enter{from{opacity:0;transform:translateY(16px) scale(.97)}to{opacity:1;transform:none}}
dialog.wide{width:min(720px,94vw)}
dialog.image-editor-dialog{width:min(460px,92vw)}
dialog::backdrop{background:rgba(16,40,80,.45);backdrop-filter:blur(3px);animation:backdrop-enter .22s ease-out both}
@keyframes backdrop-enter{from{opacity:0}to{opacity:1}}
dialog form{display:flex;flex-direction:column;max-height:92vh}
.modal-head{display:flex;align-items:center;justify-content:space-between;gap:12px;background:var(--primary);color:#fff;padding:18px 22px;border-bottom:4px solid var(--yellow)}
.modal-head h3{font-size:16px}
.modal-x{display:grid;place-items:center;background:none;border:none;color:#fff;cursor:pointer;padding:4px;border-radius:6px;opacity:.85;transition:transform .18s ease,opacity .18s ease,background .18s ease}
.modal-x:hover{opacity:1;background:rgba(255,255,255,.14);transform:rotate(90deg)}
.modal-x:active{transform:scale(.9)}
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
.image-editor-body{display:grid;justify-items:center;gap:12px;padding:18px 22px}
.image-editor-body p{max-width:360px;color:var(--muted);font-size:12px;line-height:1.5;text-align:center}
.image-crop-canvas{display:block;width:min(320px,80vw);height:auto;aspect-ratio:1/1;border:1px solid var(--border);border-radius:8px;background:#fff;cursor:grab;touch-action:none}
.image-crop-canvas.dragging{cursor:grabbing}
.image-editor-zoom{display:grid;gap:6px;width:min(320px,80vw);color:#58677d;font-size:12px;font-weight:bold}
.image-editor-zoom input{width:100%;accent-color:var(--primary)}
.component-item{display:grid;grid-template-columns:1fr 1.4fr auto;gap:10px;align-items:start;margin-bottom:10px;padding:12px;border:1px solid var(--border);border-radius:10px;background:#fbfcff;animation:component-enter .28s cubic-bezier(.22,.68,0,1) both}
@keyframes component-enter{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:none}}
.component-item .field textarea{min-height:78px}
.component-item>.icon-btn{margin-top:24px}
.product-member-item{display:flex;align-items:center;gap:8px;margin-bottom:9px}
.product-member-item input{flex:1;min-width:0;padding:11px 13px;border:1px solid var(--border);border-radius:8px;background:#fff;font-size:13px;color:var(--text)}
.product-member-item input:focus{outline:none;border-color:var(--primary);box-shadow:0 0 0 3px rgba(24,83,163,.15)}
.product-member-item .icon-btn{flex:none}
.field input,.field select,.field textarea,.search input,.filters select{transition:border-color .18s ease,box-shadow .18s ease,background .18s ease}
.field input:hover,.field select:hover,.field textarea:hover,.search input:hover,.filters select:hover{border-color:#c3d2e7}
.table-wrapper.loading::after{content:"";display:block;height:3px;margin:8px 0 0;background:linear-gradient(90deg,var(--tint) 20%,var(--yellow) 50%,var(--tint) 80%);background-size:200% 100%;animation:loading-slide .9s linear infinite;border-radius:10px}
@keyframes loading-slide{to{background-position:-200% 0}}
.toast{position:fixed;right:24px;bottom:24px;max-width:min(420px,calc(100vw - 48px));background:var(--primary);color:#fff;border-left:5px solid var(--yellow);padding:13px 18px;border-radius:10px;font-size:13px;line-height:1.45;box-shadow:0 10px 30px rgba(16,40,80,.3);transform:translateY(90px);opacity:0;transition:.3s;z-index:50;pointer-events:none}
.toast.error{background:#9b2c20}
.toast.show{transform:none;opacity:1}

html[data-theme="dark"]{color-scheme:dark;--primary:#36dfff;--primary-dark:#b5f6ff;--yellow:#d7ff4a;--bg:#070d18;--text:#eaf6ff;--muted:#9bb2c8;--border:#263b52;--tint:#14263b;--danger:#ff788f}
html[data-theme="dark"] body{background:radial-gradient(ellipse at 85% 0%,rgba(28,92,139,.16),transparent 40%),var(--bg);color:var(--text)}
html[data-theme="dark"] .sidebar{background:radial-gradient(ellipse at 85% 5%,rgba(54,223,255,.2),transparent 38%),linear-gradient(135deg,#102c48 0%,#0b1c31 72%,#142b46 100%);border-color:#263b52;box-shadow:0 12px 35px rgba(0,0,0,.4)}
html[data-theme="dark"] .sidebar[data-compact="false"]:hover,html[data-theme="dark"] .sidebar[data-compact="false"]:focus-within,html[data-theme="dark"] .sidebar[data-mobile-open="true"]{box-shadow:0 18px 48px rgba(0,0,0,.56),0 0 24px rgba(54,223,255,.14)}
html[data-theme="dark"] .sidebar-collapse,html[data-theme="dark"] .sidebar-close{border-color:#28425e;background:#13243a;color:#8cecff}
html[data-theme="dark"] .sidebar-collapse:hover,html[data-theme="dark"] .sidebar-close:hover{background:#1b3551}
html[data-theme="dark"] .logo-mark{background:#06111e;box-shadow:0 0 16px rgba(54,223,255,.3)}
html[data-theme="dark"] .logo-wordmark strong,html[data-theme="dark"] .sidebar-header~.menu-label{color:#52e8ff}
html[data-theme="dark"] .logo-wordmark span,html[data-theme="dark"] .sidebar-user-copy strong{color:#eaf6ff}
html[data-theme="dark"] .menu a,html[data-theme="dark"] .menu-theme{color:#d7eaff}
html[data-theme="dark"] .menu a .icon{background:#14263b;color:#65e8ff}
html[data-theme="dark"] .menu a:hover,html[data-theme="dark"] .menu-theme:hover{background:#152a42;color:#fff;box-shadow:0 0 18px rgba(54,223,255,.12)}
html[data-theme="dark"] .menu a:hover .icon{background:#18374c;color:#d7ff4a}
html[data-theme="dark"] .menu a[aria-current="page"] .icon{background:transparent;color:#d7ff4a;filter:drop-shadow(0 0 7px rgba(215,255,74,.68))}
html[data-theme="dark"] .menu-theme::after,html[data-theme="dark"] .menu a::after{background:#11233a;color:#eaf6ff;box-shadow:0 0 16px rgba(54,223,255,.15)}
html[data-theme="dark"] .sidebar-user{border-color:#263b52;background:#101d2e}
html[data-theme="dark"] .sidebar-avatar{background:#d7ff4a;color:#17233a;box-shadow:0 0 14px rgba(215,255,74,.35)}
html[data-theme="dark"] .side-card{background:linear-gradient(145deg,#102b44,#102039);box-shadow:inset 0 0 0 1px rgba(54,223,255,.16),0 0 20px rgba(54,223,255,.08)}
html[data-theme="dark"] .side-card b{color:#d7ff4a}
html[data-theme="dark"] .user-profile,html[data-theme="dark"] .card,html[data-theme="dark"] .stat-card,html[data-theme="dark"] .status-dropdown,html[data-theme="dark"] .category-dropdown,html[data-theme="dark"] .dashboard-product-card,html[data-theme="dark"] .component-item,html[data-theme="dark"] .product-detail-components li{background-color:#0f1b2b;color:var(--text);border-color:#263b52}
html[data-theme="dark"] .stat-card[aria-pressed="true"]{background:#14263b;border-color:#36dfff;box-shadow:0 0 24px rgba(54,223,255,.19)}
html[data-theme="dark"] .stat-card p,html[data-theme="dark"] .stat-card h3,html[data-theme="dark"] .content-header h3,html[data-theme="dark"] .card h3,html[data-theme="dark"] .product-detail-hero h4,html[data-theme="dark"] .product-detail-section>h4{color:#72eaff}
html[data-theme="dark"] .stat-icon,html[data-theme="dark"] .product-thumb{background:#14263b;color:#65e8ff}
html[data-theme="dark"] .stat-card[aria-pressed="true"] .stat-icon,html[data-theme="dark"] .category-filter-group.is-selected .stat-icon{background:#36dfff;color:#07111e}
html[data-theme="dark"] .status-filter-group .stat-card[aria-pressed="true"] .stat-icon,html[data-theme="dark"] .software-category-group.is-selected .stat-icon{background:#d7ff4a;color:#17233a}
html[data-theme="dark"] .status-dropdown button,html[data-theme="dark"] .category-dropdown button{color:#eaf6ff}
html[data-theme="dark"] .status-dropdown button:hover,html[data-theme="dark"] .status-dropdown button:focus-visible,html[data-theme="dark"] .status-dropdown button[aria-pressed="true"],html[data-theme="dark"] .category-dropdown button:hover,html[data-theme="dark"] .category-dropdown button:focus-visible,html[data-theme="dark"] .category-dropdown button[aria-pressed="true"]{background:#18324b;color:#b5f6ff}
html[data-theme="dark"] .status-count,html[data-theme="dark"] .page-categories .category{background:#263218;color:#e4ff75}
html[data-theme="dark"] .bar-track{background:#1b2d42}
html[data-theme="dark"] .bar-row:hover{background:#14263b}
html[data-theme="dark"] .bar-row b,html[data-theme="dark"] .product-detail-section a{color:#52e8ff}
html[data-theme="dark"] .donut div{background:#0f1b2b}
html[data-theme="dark"] .table-wrapper,html[data-theme="dark"] table{color:var(--text)}
html[data-theme="dark"] th,html[data-theme="dark"] .page-products th,html[data-theme="dark"] .page-legalitas th:nth-child(2){background:#15263a;color:#b5f6ff}
html[data-theme="dark"] td{border-color:#263b52}
html[data-theme="dark"] tbody tr:hover{background:#122238;box-shadow:inset 3px 0 0 #d7ff4a}
html[data-theme="dark"] .cell-desc,html[data-theme="dark"] .product-detail-hero p,html[data-theme="dark"] .product-detail-section p,html[data-theme="dark"] .product-detail-grid ul,html[data-theme="dark"] .product-detail-section>ul{color:#b0c2d5}
html[data-theme="dark"] .category{background:#14263b;color:#72eaff}
html[data-theme="dark"] a.category:hover{background:#1c3852}
html[data-theme="dark"] .completed{background:#36dfff;color:#07111e;box-shadow:0 0 12px rgba(54,223,255,.2)}
html[data-theme="dark"] .testing{background:#d7ff4a;color:#1c2813;box-shadow:0 0 12px rgba(215,255,74,.2)}
html[data-theme="dark"] .prototype{background:#263b52;color:#d4e7ff}
html[data-theme="dark"] .inactive{background:#1b2939;color:#b0c2d5}
html[data-theme="dark"] .icon-btn:hover{background:#18324b;color:#52e8ff}
html[data-theme="dark"] .icon-btn.del:hover{background:#3a1c2a;color:#ff9aaa}
html[data-theme="dark"] .empty .icon{color:#5e7893}
html[data-theme="dark"] .hero{background:radial-gradient(ellipse at 85% 5%,rgba(54,223,255,.2),transparent 38%),linear-gradient(135deg,#102c48 0%,#0b1c31 72%,#142b46 100%);box-shadow:0 0 30px rgba(54,223,255,.08)}
html[data-theme="dark"] .hero p{color:#c3d6e8}
html[data-theme="dark"] .node-w{fill:#102c48;stroke:#eaf6ff}
html[data-theme="dark"] .dashboard-product-copy{background:#11243a}
html[data-theme="dark"] .dashboard-product-image{background:#0b1524}
html[data-theme="dark"] .dashboard-product-placeholder{color:#07111e;box-shadow:0 0 18px rgba(215,255,74,.22)}
html[data-theme="dark"] .dashboard-product-image>.status{background:#36dfff;color:#07111e}
html[data-theme="dark"] .dashboard-product-open{color:#07111e}
html[data-theme="dark"] .product-detail-image{background:#14263b;color:#72eaff}
html[data-theme="dark"] .page-categories .card{background:linear-gradient(180deg,#14263b 0,#0f1b2b 150px)}
html[data-theme="dark"] .page-identity .content-header{background:#14263b}
html[data-theme="dark"] .page-legalitas .card{background:linear-gradient(180deg,#252b20 0,#0f1b2b 155px)}
html[data-theme="dark"] .page-legalitas .content-header{border-color:#4b4d2a}
html[data-theme="dark"] .page-techstack .content-header{border-color:#263b52}
html[data-theme="dark"] .page-btn{background:#101d2e;color:#b0c2d5;border-color:#263b52}
html[data-theme="dark"] .page-btn:hover:not(:disabled){background:#18324b;color:#52e8ff}
html[data-theme="dark"] .page-btn.on{background:#36dfff;border-color:#36dfff;color:#07111e;box-shadow:0 0 12px rgba(54,223,255,.28)}
html[data-theme="dark"] dialog{background:#0f1b2b;color:var(--text);border:1px solid #263b52}
html[data-theme="dark"] dialog::backdrop{background:rgba(1,6,14,.72)}
html[data-theme="dark"] .modal-head{background:#112d48;color:#eaf6ff;box-shadow:inset 0 -1px 0 rgba(54,223,255,.2)}
html[data-theme="dark"] .field label,html[data-theme="dark"] .image-editor-zoom{color:#c2d2e2}
html[data-theme="dark"] .field input,html[data-theme="dark"] .field select,html[data-theme="dark"] .field textarea,html[data-theme="dark"] .search input,html[data-theme="dark"] .filters select,html[data-theme="dark"] .product-member-item input{background:#0b1524;color:#eaf6ff;border-color:#2b415a}
html[data-theme="dark"] .field input::placeholder,html[data-theme="dark"] .field textarea::placeholder,html[data-theme="dark"] .search input::placeholder{color:#829bb5}
html[data-theme="dark"] .field input:focus,html[data-theme="dark"] .field select:focus,html[data-theme="dark"] .field textarea:focus,html[data-theme="dark"] .search input:focus,html[data-theme="dark"] .filters select:focus,html[data-theme="dark"] .product-member-item input:focus{border-color:#36dfff;box-shadow:0 0 0 3px rgba(54,223,255,.17)}
html[data-theme="dark"] .field input:hover,html[data-theme="dark"] .field select:hover,html[data-theme="dark"] .field textarea:hover,html[data-theme="dark"] .search input:hover,html[data-theme="dark"] .filters select:hover{border-color:#45627f}
html[data-theme="dark"] .component-item{background:#0d1928}
html[data-theme="dark"] .product-detail-components b{color:#b5f6ff}
html[data-theme="dark"] .btn-primary{background:#36dfff;color:#07111e;box-shadow:0 0 16px rgba(54,223,255,.15)}
html[data-theme="dark"] .btn-primary:hover:not(:disabled){background:#8cecff}
html[data-theme="dark"] .btn-light{background:#14263b;color:#72eaff}
html[data-theme="dark"] .btn-light:hover{background:#1c3852}
html[data-theme="dark"] .avatar{background:#36dfff;color:#07111e}
html[data-theme="dark"] .toast{background:#102d48;color:#eaf6ff;box-shadow:0 0 24px rgba(54,223,255,.16)}
html[data-theme="dark"] .toast.error{background:#481d2b}
html[data-theme="dark"] .mobile-nav-toggle{background:#d7ff4a;color:#17233a;border-color:#f0ff9b;box-shadow:0 0 18px rgba(215,255,74,.24)}
html[data-theme="dark"] :focus-visible{outline-color:#d7ff4a}
html[data-theme="dark"] ::selection{background:rgba(54,223,255,.38);color:#fff}

@media(max-width:1050px){.stats{grid-template-columns:repeat(2,1fr)}.grid2{grid-template-columns:1fr}}
@media(hover:none) and (min-width:701px){.sidebar{left:14px;top:16px;width:92px;height:calc(100vh - 32px);height:calc(100dvh - 32px);padding:20px 10px;transform:translateX(0);opacity:1;box-shadow:0 12px 30px rgba(5,31,76,.18)}.sidebar[data-compact="false"]{width:290px;transform:translateX(0);opacity:1}.main{margin-left:112px;padding:24px}.sidebar[data-compact="false"]~.main{margin-left:310px}}
@media(max-width:700px){
.sidebar{left:0;top:0;width:min(310px,86vw);height:100vh;height:100dvh;padding:22px 18px;border:0;border-radius:0 22px 22px 0;transform:translateX(-104%) scale(1);box-shadow:none}
.sidebar[data-compact="false"]{transform:translateX(-104%) scale(1)}
.sidebar:hover,.sidebar:focus-within,.sidebar[data-compact="false"]:hover,.sidebar[data-compact="false"]:focus-within{transform:translateX(-104%) scale(1);box-shadow:none}
.sidebar[data-mobile-open="true"],.sidebar[data-mobile-open="true"]:hover,.sidebar[data-mobile-open="true"]:focus-within{opacity:1;transform:translateX(0) scale(1);box-shadow:0 20px 50px rgba(5,31,76,.35)}
.sidebar[data-compact="true"]{width:min(310px,86vw);padding:22px 18px}
.sidebar[data-compact="true"] .sidebar-header{align-items:flex-start;flex-direction:row;gap:10px}
.sidebar[data-compact="true"] .logo{justify-content:flex-start}
.sidebar[data-compact="true"] .logo-wordmark,.sidebar[data-compact="true"] .menu-text,.sidebar[data-compact="true"] .sidebar-user-copy{width:auto;max-width:190px;opacity:1;pointer-events:auto}
.sidebar[data-compact="true"] .menu-label{height:auto;margin:0 10px 11px;opacity:1}
.sidebar[data-compact="true"] .sidebar-collapse{display:none}
.sidebar[data-compact="true"] .menu a{justify-content:flex-start;padding:9px 12px}
.sidebar[data-compact="true"] .side-card{max-height:none;margin:0;padding:14px;opacity:1;overflow:visible}
.sidebar[data-compact="true"] .sidebar-user{justify-content:flex-start;padding:9px}
.sidebar[data-compact="true"] .menu a::after{display:none}
.sidebar[data-compact="true"] .menu-theme{justify-content:flex-start;gap:12px;padding:9px 12px}
.sidebar[data-compact="true"] .menu-theme::after{display:none}
.sidebar-collapse{display:none}
.sidebar-close{position:absolute;top:19px;right:17px;display:grid;place-items:center;width:40px;height:40px;border:1px solid #d9e7f8;border-radius:12px;background:var(--tint);color:var(--primary-dark);cursor:pointer}
.sidebar-close .icon{width:19px;height:19px}
.sidebar-header{padding-right:45px}
.sidebar-header .sidebar-collapse{display:none}
.sidebar-overlay{z-index:40}
.mobile-nav-toggle{display:grid;flex:none;place-items:center;width:42px;height:42px;border:1px solid rgba(241,199,64,.55);border-radius:13px;background:var(--yellow);color:var(--primary-dark);cursor:pointer;box-shadow:0 7px 18px rgba(5,31,76,.2)}
.mobile-nav-toggle .icon{width:20px;height:20px}
.topbar-start{display:flex;align-items:center;gap:12px;min-width:0}
.sidebar-user{margin-top:auto}
.sidebar-footer{gap:10px}
.main{margin-left:0;padding:20px 15px}
.sidebar[data-compact="false"]~.main{margin-left:0}
.sidebar[data-compact="false"]:hover~.main,.sidebar[data-compact="false"]:focus-within~.main,.sidebar[data-compact="false"][data-pinned="true"]~.main{margin-left:0}
.user-profile{display:none}
.topbar h2{font-size:19px}
.finance-intro{align-items:stretch;flex-direction:column;padding:22px}
.finance-intro h1{font-size:23px}
.finance-period-picker{min-width:0;max-width:none}
.finance-period-summary{grid-template-columns:1fr;gap:8px}
.finance-period-summary>div{padding:12px 14px}
.finance-submission{padding:16px}
.finance-submission-header{align-items:flex-start}
.finance-submission-header h2{font-size:17px}
.finance-amount strong{font-size:15px}
.finance-item-entry{grid-template-columns:minmax(0,1fr) minmax(110px,.65fr)}
.finance-field-description{grid-column:1/-1}
.finance-remove-item{grid-column:2;justify-self:end}
.finance-edit-heading{align-items:flex-start;flex-direction:column;gap:4px}
.finance-approvals{display:grid;width:100%}
.finance-approval-list{grid-template-columns:1fr}
.finance-disbursement-form{align-items:stretch;flex-direction:column}
.finance-disbursement-form select{width:100%;min-width:0}
.finance-report-card{padding:15px}
.finance-return-form{grid-template-columns:1fr}
.hero{padding:24px 22px}.page-dashboard .hero{padding-bottom:58px}.hero h1{max-width:calc(100% - 78px);font-size:23px}.hero p{max-width:100%}.circuit{display:block;right:12px;top:14px;width:72px;height:36px;opacity:.4}
.hero .greeting-subtitle{max-width:calc(100% - 35px);font-size:12px}
.auth-choice{padding:0}
.auth-radial{width:min(330px,78vw);margin-top:14px}
.auth-radial-logo{width:92px;height:92px;padding:10px;border-width:4px}
.auth-radial-option{min-height:44px;padding:9px 12px;font-size:12px}
.auth-radial-register{left:-3%;bottom:10%}
.auth-radial-home{right:-3%;bottom:10%;max-width:50%;white-space:normal}
.auth-popup.is-authenticating{width:calc(100vw - 20px);height:calc(100dvh - 20px)}
.auth-popup-back{top:8px;right:8px}
.page-dashboard .stats{margin-top:-46px;margin-bottom:27px;padding:0 4px;gap:10px}
.stats{gap:10px}.stat-card{min-height:118px;padding:13px}.stat-card h3{font-size:15px}.stat-icon{width:32px;height:32px}
.content-header{align-items:flex-start;flex-direction:column}
.filters select{flex:1;width:auto;min-width:140px}
.modal-body.form-grid{grid-template-columns:1fr}
.pager{justify-content:center}
.component-item{grid-template-columns:1fr}
.component-item>.icon-btn{margin-top:0;justify-self:end}
.dashboard-product-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
.dashboard-product-copy{min-height:108px;padding:9px 10px 10px;gap:4px}
.dashboard-product-name{min-height:20px;font-size:14px}
.dashboard-product-meta{font-size:9px}
.dashboard-product-open{display:none}
.product-detail-body{padding:16px}
.product-detail-hero{grid-template-columns:1fr;gap:14px}
.product-detail-image{max-height:220px}
.product-detail-grid{grid-template-columns:1fr}
}
@media(max-width:420px){.dashboard-product-grid{grid-template-columns:1fr}}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}::view-transition-old(root),::view-transition-new(root){animation:none!important}.reveal-ready{opacity:1;transform:none}}

/* Admin workspace refresh */
:root{--primary:#164d83;--primary-dark:#10385f;--yellow:#f2c94c;--bg:#f4f7fb;--text:#1d2d40;--muted:#68798d;--border:#dce5ef;--tint:#edf4fb;--danger:#b93832}
*{scrollbar-width:none;-ms-overflow-style:none}
*::-webkit-scrollbar{display:none;width:0;height:0}
html,body{max-width:100%;overflow-x:hidden}
body{min-height:100vh;background:var(--bg);font-family:Inter,"Segoe UI",Arial,sans-serif;color:var(--text)}
.sidebar{left:16px;top:16px;width:276px;height:calc(100dvh - 32px);padding:18px 14px;border:1px solid #173e62;border-radius:22px;background:linear-gradient(165deg,#123b60 0%,#0f2f4d 72%,#0c2944 100%);box-shadow:0 16px 42px rgba(13,43,72,.18)}
.sidebar[data-compact="true"]{width:78px;padding:18px 9px}
.sidebar[data-compact="false"]{transform:translateX(calc(-100% + 14px))}
.sidebar[data-compact="false"]:hover,.sidebar[data-compact="false"]:focus-within,.sidebar[data-compact="false"][data-pinned="true"]{transform:translateX(0)}
.sidebar:hover,.sidebar:focus-within,.sidebar[data-mobile-open="true"]{box-shadow:0 18px 44px rgba(13,43,72,.23)}
.sidebar-header{align-items:center;margin-bottom:24px}
.logo-mark{width:44px;height:44px;border:0;border-radius:0;background:transparent;box-shadow:none}
.logo-mark-image{object-fit:contain;object-position:center;padding:0}
.logo-wordmark strong{font-size:10px;letter-spacing:.13em;color:#b9d4ed}
.logo-wordmark span{font-size:13px;letter-spacing:.01em}
.sidebar-collapse{width:36px;height:36px;border-color:rgba(255,255,255,.16);border-radius:12px;background:rgba(255,255,255,.08);color:#d8e8f7}
.sidebar-collapse:hover{background:rgba(255,255,255,.16)}
.sidebar[data-compact="true"] .sidebar-header{gap:12px}
.sidebar[data-compact="true"] .sidebar-collapse{width:38px;height:36px}
.sidebar-header~.menu-label{margin:0 10px 9px;color:#a9c3dc;font-size:10px;letter-spacing:.14em}
.menu{gap:4px;padding:2px 0 8px}
.menu a,.menu-theme{min-height:46px;padding:7px 10px;border:1px solid transparent;border-radius:12px;color:#dce8f4;font-size:13px;font-weight:600}
.menu a .icon,.menu-theme .icon{width:34px;height:34px;padding:8px;border-radius:10px;background:rgba(255,255,255,.08);color:#bdd0e2}
.menu a:hover,.menu-theme:hover{transform:translateX(2px);background:rgba(255,255,255,.08);color:#fff}
.menu a:hover .icon{transform:none;background:rgba(255,255,255,.15);color:#fff}
.menu a[aria-current="page"],.menu a[aria-current="page"]:hover{border-color:rgba(255,255,255,.14);background:linear-gradient(100deg,rgba(255,255,255,.16),rgba(255,255,255,.08));box-shadow:inset 3px 0 0 var(--yellow);color:#fff}
.menu a[aria-current="page"] .icon{background:transparent;color:var(--yellow);animation:none}
.sidebar .menu{gap:5px}
.sidebar .menu a{gap:11px;padding:6px 10px;font-size:13px;line-height:1.35;letter-spacing:-.01em}
.sidebar .menu a>.icon{flex:0 0 34px}
.sidebar .menu .menu-text{display:block;flex:1;min-width:0;line-height:1.4;letter-spacing:0}
.menu-notification-count{display:inline-flex;flex:none;align-items:center;justify-content:center;min-width:22px;height:22px;padding:0 6px;border-radius:999px;background:var(--yellow);color:var(--primary-dark);font-size:11px;font-weight:800;line-height:1;box-shadow:0 2px 7px rgba(0,0,0,.14)}
.menu-notification-count[hidden]{display:none}
.menu-notification-count.is-updated{animation:proposal-count-pop .55s cubic-bezier(.16,1,.3,1)}
@keyframes proposal-count-pop{0%{transform:scale(.7)}65%{transform:scale(1.22)}100%{transform:scale(1)}}
.sidebar[data-compact="true"] .menu .menu-notification-count{position:absolute;top:1px;right:1px;min-width:19px;height:19px;padding:0 4px;font-size:10px}
.sidebar .menu-label{line-height:1.4;letter-spacing:.15em}
.sidebar .sidebar-user{gap:10px}
.sidebar .sidebar-user-copy strong{line-height:1.35;letter-spacing:-.01em}
.sidebar .sidebar-user-copy span{line-height:1.4;letter-spacing:0}
.sidebar[data-compact="true"] .menu a,.sidebar[data-compact="true"] .menu-theme{padding:8px 0}
.sidebar[data-compact="true"] .menu a[aria-current="page"]{box-shadow:inset 0 -3px 0 var(--yellow)}
.sidebar[data-compact="true"] .menu a::after,.sidebar[data-compact="true"] .menu-theme::after{background:#0b2741;border-left-color:var(--yellow);box-shadow:0 7px 18px rgba(0,0,0,.18)}
.sidebar-user{border-color:rgba(255,255,255,.12);border-radius:14px;background:rgba(255,255,255,.07)}
.sidebar-avatar{width:36px;height:36px;border-radius:11px;background:#f2c94c;color:#173b5c}
.sidebar-user-copy strong{font-size:12px}
.sidebar-user-copy span{font-size:11px;color:#b9cce0}
.main{min-height:100dvh;margin-left:300px;padding:25px clamp(20px,3vw,42px) 30px;animation:none;transition:none}
.main.page-products{padding-left:clamp(20px,3vw,42px)}
.sidebar[data-compact="true"]~.main{margin-left:110px}
.sidebar[data-compact="false"]:hover~.main,.sidebar[data-compact="false"]:focus-within~.main,.sidebar[data-compact="false"][data-pinned="true"]~.main{margin-left:300px}
.topbar{min-height:58px;margin-bottom:26px;padding:0 0 16px;border-bottom:1px solid var(--border);animation:none}
.topbar h2{font-size:clamp(20px,2vw,24px);font-weight:750;letter-spacing:-.035em;color:#193a5c}
.clock{margin-top:5px;font-size:12px;line-height:1.4}
.clock b{color:#35648f;font-weight:650}
.user-profile{gap:10px;padding:6px 12px 6px 7px;border-color:var(--border);border-radius:999px;background:#fff}
.avatar{width:34px;height:34px;background:#e7f0f9;color:#194e7e;font-size:14px}
.user-profile span{max-width:180px;overflow:hidden;color:#314b66;font-size:12px;text-overflow:ellipsis;white-space:nowrap}
.header-actions .btn{min-height:36px;border:1px solid var(--border);border-radius:10px;background:#fff;color:#385a7c}
.btn{min-height:40px;padding:10px 15px;border-radius:10px;font-size:13px;font-weight:650}
.btn-primary{background:#18578f;color:#fff}
.btn-primary:hover:not(:disabled){background:#103f6d}
.btn-light{border:1px solid #dce6f0;background:#f2f6fa;color:#345879}
.btn-yellow{background:var(--yellow);color:#23344a}
.hero{min-height:188px;margin-bottom:24px;padding:30px 32px;border:1px solid rgba(255,255,255,.12);border-radius:20px;background:linear-gradient(115deg,#174f83 0%,#1a6098 70%,#3273a6 100%);box-shadow:0 14px 34px rgba(18,67,111,.15)}
.hero h1{font-size:clamp(25px,3vw,32px);letter-spacing:-.045em}
.greeting-subtitle{font-size:14px;line-height:1.65;color:#d8e7f5}
.page-dashboard .hero{box-shadow:0 14px 34px rgba(18,67,111,.15)}
.hero-actions{gap:9px;margin-top:21px}
.hero-actions .btn{min-height:39px}
.page-dashboard .stats{margin-top:-46px;margin-bottom:28px;padding:0 8px;gap:12px}
.stat-card{min-height:116px;padding:14px 15px;border-color:#e2eaf3;border-radius:15px;box-shadow:0 7px 20px rgba(27,58,91,.075)}
.stat-card:hover,.stat-card[aria-pressed="true"]{transform:translateY(-2px);box-shadow:0 10px 24px rgba(27,58,91,.12)}
.stat-card[aria-pressed="true"]{outline:2px solid rgba(242,201,76,.72);outline-offset:1px}
.stat-card::after{display:none}
.stat-card p{font-size:13px;line-height:1.4}
.stat-description{font-size:11px;line-height:1.45}
.stat-top{margin-bottom:10px}
.card,.proposal-stat,.proposal-table-card,.proposal-box,.finance-report-card,.finance-submission{border-color:#e0e8f1;border-radius:16px;box-shadow:0 5px 18px rgba(20,52,84,.045)}
.card{padding:22px}
.card h3,.content-header h3{font-size:17px;letter-spacing:-.02em;color:#214f79}
.card .sub,.content-header p{font-size:13px;line-height:1.55}
.content-header{align-items:center;margin-bottom:18px}
.content-header p{margin-top:5px}
.filters{gap:10px;margin-bottom:16px}
.search input,.filters select,.field input,.field select,.field textarea{min-height:42px;border-color:#d8e2ed;border-radius:10px;background:#fff;font-size:13px}
.field textarea{min-height:92px}
.search input:focus,.filters select:focus,.field input:focus,.field select:focus,.field textarea:focus{border-color:#4e83b3;box-shadow:0 0 0 3px rgba(33,92,168,.11)}
.table-wrapper,.proposal-table-scroll,.finance-report-table-wrap{border:1px solid #e1e8f0;border-radius:12px;background:#fff}
.table-wrapper{overscroll-behavior-x:contain;scrollbar-gutter:stable;}
.table-wrapper table{min-width:760px}
.page-products .table-wrapper table{min-width:1160px}
.page-categories .table-wrapper table{min-width:860px}
.page-techstack .table-wrapper table{min-width:1280px}
.page-legalitas .table-wrapper table{min-width:860px}
.page-identity .table-wrapper table{min-width:900px}
table{border-collapse:separate;border-spacing:0}
th{position:sticky;top:0;z-index:1;padding:12px 13px;border-bottom:1px solid #dfe7f0;background:#f5f8fc;color:#586d83;font-size:11px;font-weight:700;letter-spacing:.035em;line-height:1.4;white-space:nowrap}
td{padding:12px 13px;border-bottom:1px solid #edf1f5;font-size:13px;line-height:1.5;vertical-align:middle}
tbody tr:last-child td{border-bottom:0}
tbody tr:hover{background:#f7fafe;box-shadow:inset 3px 0 0 #e8bd3e}
.product-name{font-size:13px;line-height:1.4}
.product-code{font-size:11px;line-height:1.4}
.cell-desc{max-width:340px;color:#586b7e;font-size:12px;line-height:1.55}
.category,.status{padding:5px 9px;border-radius:999px;font-size:11px;font-weight:650}
.row-actions{gap:5px}
.icon-btn{width:34px;height:34px;border:1px solid transparent;border-radius:9px}
.icon-btn:hover{border-color:#d9e6f2;background:#eef5fb;transform:none}
.pager{margin-top:16px;font-size:12px;line-height:1.5}
.page-btn{min-width:34px;min-height:34px;border-radius:9px}
.empty{padding:42px 18px;font-size:13px}
.footer{margin-top:30px;padding-top:14px;border-top:1px solid var(--border);font-size:11px}
.main .proposal-admin{gap:16px}
.main .proposal-admin-stats{grid-template-columns:repeat(4,minmax(0,1fr))}
.proposal-admin-head h1{font-size:clamp(22px,2.4vw,28px);letter-spacing:-.035em}
.proposal-admin-head p{font-size:13px;line-height:1.55}
.main .proposal-stat,.main .proposal-table-card,.main .proposal-box{padding:20px}
.proposal-stat strong{font-size:25px}
.proposal-admin-filters{gap:9px}
.proposal-admin-filters input,.proposal-admin-filters select{min-height:42px;border-radius:10px;font-size:13px}
.proposal-table-scroll{overflow:auto;overscroll-behavior-x:contain;scrollbar-gutter:stable}
.proposal-admin-table{min-width:950px}
.main .proposal-admin-table th,.main .proposal-admin-table td{padding:12px 11px;font-size:12px;line-height:1.5}
.main .proposal-admin-table th{font-size:10px}
.main .proposal-box h1{font-size:clamp(23px,2.6vw,30px);letter-spacing:-.035em}
.main .proposal-box h2{font-size:17px}
.main .proposal-meta{gap:14px}
.main .proposal-meta b{font-size:12px}
.main .proposal-meta p{font-size:13px;line-height:1.6}
.main .proposal-form-grid{gap:13px}
.main .proposal-form-grid label{font-size:12px;line-height:1.45}
.main .proposal-form-grid input,.main .proposal-form-grid select,.main .proposal-form-grid textarea{min-height:41px;border-color:#d8e2ed;border-radius:9px;font:inherit;font-size:13px}
.main .proposal-item-table{min-width:760px}
.main .proposal-item-table th,.main .proposal-item-table td{padding:10px;font-size:12px}
.main .proposal-item-table input,.main .proposal-item-table textarea{min-height:39px;border:1px solid var(--border);border-radius:8px;padding:8px 10px;font:inherit;font-size:12px}
.finance-intro{border:1px solid rgba(255,255,255,.12);box-shadow:0 14px 30px rgba(18,67,111,.12)}
.finance-period-summary>div{border-radius:14px;box-shadow:0 4px 14px rgba(20,52,84,.04)}
.finance-period-summary strong{font-size:15px;line-height:1.45;overflow-wrap:anywhere}
.finance-report-table{min-width:560px}
.finance-report-table th,.finance-report-table td{font-size:12px;line-height:1.45}
.finance-submission{padding:20px}
.finance-submission-header h2{font-size:18px}
.main .proposal-stat,.main .proposal-table-card,.main .proposal-box{background:#fff;border-color:#e0e8f1;box-shadow:0 5px 18px rgba(20,52,84,.045)}
.main .proposal-admin-table th{background:#f5f8fc;color:#586d83}
.modal-head{padding:16px 20px;border-bottom-width:3px}
.modal-head h3{font-size:16px}
.modal-body{gap:15px;padding:20px}
.modal-foot{padding:12px 20px 18px}
dialog{border:1px solid #dce5ef;border-radius:18px;box-shadow:0 24px 70px rgba(16,40,80,.24)}
dialog::backdrop{background:rgba(10,31,52,.48)}
@media(min-width:701px) and (max-width:1100px){.sidebar{width:258px}.main{margin-left:282px;padding-right:22px;padding-left:22px}.main.page-products{padding-left:22px}.sidebar[data-compact="false"]:hover~.main,.sidebar[data-compact="false"]:focus-within~.main,.sidebar[data-compact="false"][data-pinned="true"]~.main{margin-left:282px}.sidebar[data-compact="true"]~.main{margin-left:110px}.page-dashboard .stats{grid-template-columns:repeat(2,minmax(0,1fr))}.main .proposal-admin-stats{grid-template-columns:repeat(2,minmax(0,1fr))}.proposal-admin-filters{grid-template-columns:repeat(2,minmax(0,1fr))}.proposal-admin-filters input[type="search"]{grid-column:1/-1}}
@media(max-width:700px){.sidebar[data-compact="false"],.sidebar[data-compact="false"]:hover,.sidebar[data-compact="false"]:focus-within,.sidebar[data-compact="false"][data-pinned="true"]{transform:translateX(-104%) scale(1);box-shadow:none}.sidebar[data-mobile-open="true"],.sidebar[data-mobile-open="true"]:hover,.sidebar[data-mobile-open="true"]:focus-within{transform:translateX(0) scale(1);box-shadow:0 20px 50px rgba(5,31,76,.35)}.main{margin-left:0;padding:16px 14px 24px}.main.page-products{padding-left:14px}.topbar{margin-bottom:20px;padding-bottom:13px}.topbar h2{font-size:19px}.hero{min-height:0;padding:23px 20px;border-radius:17px}.page-dashboard .hero{padding-bottom:58px}.hero-actions{gap:8px}.hero-actions .btn{min-height:38px}.page-dashboard .stats{margin-top:-40px;margin-bottom:23px;padding:0 2px;gap:9px}.stat-card{min-height:108px;padding:12px;border-radius:13px}.stat-card p{font-size:12px}.stat-description{font-size:10px}.card{padding:17px;border-radius:14px}.content-header{gap:12px}.content-header .btn{align-self:stretch}.filters{gap:8px}.search{min-width:100%}.filters select{min-width:calc(50% - 5px);font-size:12px}.table-wrapper,.proposal-table-scroll,.finance-report-table-wrap{border-radius:10px}.table-wrapper table{min-width:720px}.page-products .table-wrapper table{min-width:1120px}.page-categories .table-wrapper table{min-width:820px}.page-identity .table-wrapper table{min-width:850px}.proposal-admin-stats{gap:10px}.main .proposal-stat,.main .proposal-table-card,.main .proposal-box{padding:16px}.proposal-admin-filters{grid-template-columns:1fr}.proposal-admin-filters input[type="search"]{grid-column:auto}.proposal-admin-table{min-width:900px}.proposal-meta,.proposal-form-grid{grid-template-columns:1fr}.proposal-form-grid .full{grid-column:auto}.proposal-back{margin-bottom:10px}}
@media(prefers-reduced-motion:reduce){.menu a[aria-current="page"] .icon{animation:none}}
/* Shared administrator workspace polish */
.main{min-height:100vh;background-color:#f5f8fc}
.topbar{padding-bottom:15px;border-bottom:1px solid #e1e9f2}
.topbar h2{letter-spacing:-.035em}
.card,.pm-panel,.pd-box,.fw-panel,.fw-total-card,.fw-approved-panel{border-radius:17px;box-shadow:0 8px 24px rgba(25,61,94,.055)}
.btn{box-shadow:0 2px 5px rgba(20,61,96,.06)}
.btn:hover{box-shadow:0 7px 16px rgba(20,61,96,.14)}
.pm-table-wrap,.pd-table-wrap,.fw-table-wrap,.table-wrapper{border-color:#dbe6f0}
.pm-table th,.pd-table th,.fw-table th{background:linear-gradient(180deg,#f8fafc,#eff4f8);color:#526b82}
.page-products .products-header{justify-content:space-between}
html[data-theme="dark"] .main{background-color:#0b1524}
html[data-theme="dark"] .pm-table th,html[data-theme="dark"] .pd-table th,html[data-theme="dark"] .fw-table th{background:#15263a;color:#b5f6ff}
@media(max-width:700px){.main{min-height:100dvh}.topbar{padding-bottom:13px}}
@media(max-width:430px){.topbar-start{gap:9px}.mobile-nav-toggle{width:39px;height:39px}.topbar h2{font-size:18px}.clock{font-size:10px}.main{padding-right:12px;padding-left:12px}.page-dashboard .stats{gap:7px}.stat-card{min-height:104px;padding:10px}.stat-card h3{font-size:15px}.stat-card p{font-size:11px}.stat-description{font-size:9px}.proposal-admin-stats{grid-template-columns:1fr 1fr}.proposal-stat strong{font-size:22px}}
html[data-theme="dark"] .main .proposal-stat,html[data-theme="dark"] .main .proposal-table-card,html[data-theme="dark"] .main .proposal-box{background:#0f1b2b;border-color:#263b52;color:var(--text)}
html[data-theme="dark"] .main .proposal-admin-table th{background:#15263a;color:#b5f6ff}
html[data-theme="dark"] .main .proposal-admin-table td,html[data-theme="dark"] .main .proposal-item-table td,html[data-theme="dark"] .main .proposal-item-table th{border-color:#263b52;color:var(--text)}
html[data-theme="dark"] .main .proposal-form-grid input,html[data-theme="dark"] .main .proposal-form-grid select,html[data-theme="dark"] .main .proposal-form-grid textarea,html[data-theme="dark"] .main .proposal-item-table input,html[data-theme="dark"] .main .proposal-item-table textarea{background:#0b1524;color:#eaf6ff;border-color:#2b415a}
@media(prefers-reduced-motion:reduce){.menu a[aria-current="page"] .icon{animation:none}}
/* Admin design system: common surfaces, with a restrained accent for each workspace. */
.main{--page-accent:#e2b638;--surface-shadow:0 14px 36px rgba(23,56,88,.075);background-image:radial-gradient(ellipse at 100% 0,rgba(120,169,209,.12),transparent 34%)}
.main.page-dashboard{--page-accent:#f1c740}
.main.page-products{--page-accent:#e8bd3d}
.main.page-categories{--page-accent:#2877a7}
.main.page-techstack{--page-accent:#16466b}
.main.page-legalitas{--page-accent:#d9aa2e}
.main.page-finance{--page-accent:#3287a4}
.main.page-identity{--page-accent:#806fc1}
.main.page-admin-proposals{--page-accent:#3d87b4}
.main.page-admin-users,.main.page-admin-user-detail{--page-accent:#4d82ae}
.main.page-admin-activities{--page-accent:#4b987e}
.sidebar{background:linear-gradient(165deg,#17466d 0%,#123652 58%,#0e2b43 100%);border-color:#0d2c47}
.sidebar .menu a{border:1px solid transparent}
.sidebar .menu a[aria-current="page"]{border-color:rgba(255,255,255,.12);box-shadow:inset 3px 0 var(--yellow);background:linear-gradient(105deg,rgba(255,255,255,.17),rgba(255,255,255,.07))}
.main .topbar{align-items:center;min-height:58px}
.main .topbar h2{font-size:clamp(20px,2vw,25px);font-weight:750}
.main .user-profile{border-radius:999px;padding:6px 14px 6px 7px;background:rgba(255,255,255,.92);box-shadow:0 4px 14px rgba(24,59,94,.06)}
.main .avatar{box-shadow:inset 0 0 0 1px rgba(33,92,168,.08)}
.main > .card{position:relative;border-top:3px solid var(--page-accent);border-radius:18px;box-shadow:var(--surface-shadow);overflow:hidden}
.main > .card::before{position:absolute;top:-3px;left:24px;width:64px;height:3px;border-radius:0 0 6px 6px;background:linear-gradient(90deg,var(--page-accent),#8fc2e0);content:""}
.main .proposal-stat,.main .proposal-table-card,.main .proposal-box,.main .fw-panel,.main .fw-total-card,.main .fw-approved-panel,.main .pm-panel,.main .pd-box,.main .admin-user-profile,.main .admin-user-access{border-top:2px solid var(--page-accent);box-shadow:var(--surface-shadow)}
.main .card h3,.main .content-header h3,.main .pm-panel h2,.main .pd-box h2{letter-spacing:-.025em}
.main .table-wrapper,.main .proposal-table-scroll,.main .pm-table-wrap,.main .pd-table-wrap,.main .fw-table-wrap{border-color:#d8e4ef;border-radius:13px;box-shadow:0 4px 13px rgba(25,61,94,.025)}
.main .table-wrapper th,.main .proposal-admin-table th,.main .pm-table th,.main .pd-table th,.main .fw-table th{background:linear-gradient(180deg,#f8fafc,#edf3f8);color:#526b82}
.main .table-wrapper tbody tr,.main .proposal-admin-table tbody tr,.main .pm-table tbody tr,.main .pd-table tbody tr,.main .fw-table tbody tr{transition:background-color .18s ease}
.main .table-wrapper tbody tr:hover,.main .proposal-admin-table tbody tr:hover,.main .pm-table tbody tr:hover,.main .pd-table tbody tr:hover,.main .fw-table tbody tr:hover{background:#f5f9fd}
.main .filters input,.main .filters select,.main .proposal-admin-filters input,.main .pm-filter input,.main .pm-filter select,.main .form-grid input,.main .form-grid select,.main .form-grid textarea{border-radius:10px;transition:border-color .18s ease,box-shadow .18s ease,background-color .18s ease}
.main .filters input:focus,.main .filters select:focus,.main .proposal-admin-filters input:focus,.main .pm-filter input:focus,.main .pm-filter select:focus,.main .form-grid input:focus,.main .form-grid select:focus,.main .form-grid textarea:focus{border-color:#78a9d1;box-shadow:0 0 0 3px rgba(33,92,168,.1)}
.main .btn{border-radius:10px;font-weight:700}
.main .btn-primary{background:linear-gradient(135deg,#2166a4,#174d82)}
.main .btn-primary:hover:not(:disabled){background:linear-gradient(135deg,#2876b9,#194b79)}
.main .btn-light{border:1px solid #d9e5ef;background:#f7faff}
.main .btn-light:hover:not(:disabled){border-color:#b7cee2;background:#edf5fc}
.main .pager,.main .proposal-pagination,.main .pm-pagination{color:#637b91}
dialog{border-radius:20px;box-shadow:0 28px 80px rgba(12,39,65,.3)}
dialog .modal-head{background:linear-gradient(110deg,#f8fbfe,#f0f6fb)}
html[data-theme="dark"] .main{background-image:radial-gradient(ellipse at 100% 0,rgba(42,100,143,.16),transparent 34%)}
html[data-theme="dark"] .main > .card{background:#0f1b2b;border-color:#263b52;border-top-color:var(--page-accent);color:var(--text)}
html[data-theme="dark"] .main .table-wrapper th,html[data-theme="dark"] .main .proposal-admin-table th,html[data-theme="dark"] .main .pm-table th,html[data-theme="dark"] .main .pd-table th,html[data-theme="dark"] .main .fw-table th{background:#15263a;color:#b5d5ed}
html[data-theme="dark"] .main .table-wrapper tbody tr:hover,html[data-theme="dark"] .main .proposal-admin-table tbody tr:hover,html[data-theme="dark"] .main .pm-table tbody tr:hover,html[data-theme="dark"] .main .pd-table tbody tr:hover,html[data-theme="dark"] .main .fw-table tbody tr:hover{background:#14243a}
html[data-theme="dark"] dialog .modal-head{background:#15263a}
@media(max-width:700px){.main > .card{border-radius:15px}.main .topbar h2{font-size:19px}.main .user-profile{padding-right:9px}}
@media(prefers-reduced-motion:reduce){.main .table-wrapper tbody tr,.main .proposal-admin-table tbody tr,.main .pm-table tbody tr,.main .pd-table tbody tr,.main .fw-table tbody tr{transition:none}}
</style>

<?php echo $__env->yieldPushContent('styles'); ?>
<style>
dialog,dialog.wide,dialog.image-editor-dialog,dialog.fw-expense-dialog{width:min(440px,calc(100vw - 28px));max-width:none;max-height:min(90dvh,760px);overflow:hidden;border:1px solid #dce5ef;border-radius:18px;background:#fff;box-shadow:0 24px 70px rgba(16,40,80,.24)}
dialog form{min-height:0;max-height:min(90dvh,760px)}
dialog .modal-head,dialog.fw-expense-dialog .fw-dialog-head{flex:none;background:linear-gradient(115deg,#123d61,#1d6696)!important;color:#fff;border-bottom:3px solid #ffd253}
dialog .modal-head h3{color:#fff}
dialog .modal-body{flex:1;min-height:0;overflow-y:auto}
dialog .modal-body.form-grid{grid-template-columns:minmax(0,1fr)}
dialog .modal-foot{flex:none;flex-wrap:wrap}
dialog .component-item{grid-template-columns:minmax(0,1fr);min-width:0}
dialog .component-item>.icon-btn{margin-top:0;justify-self:end}
dialog .product-detail-body{max-height:calc(min(90dvh,760px) - 125px)}
dialog.fw-expense-dialog[open]{display:flex;flex-direction:column}
dialog.fw-expense-dialog .fw-dialog-head{flex:none}
dialog.fw-expense-dialog .fw-form{flex:1;min-height:0;max-height:none;overflow:auto;grid-template-columns:minmax(0,1fr)}
dialog.fw-expense-dialog .fw-expense-details{grid-template-columns:minmax(0,1fr)}
dialog.fw-expense-dialog .fw-item-row{grid-template-columns:repeat(2,minmax(0,1fr))}
dialog.fw-expense-dialog .fw-item-row .fw-remove-item{grid-column:1/-1}
dialog.fw-expense-dialog .fw-alert{flex:none;padding:0 20px 14px}
.image-editor-body{min-width:0}
.image-crop-canvas,.image-editor-zoom{width:min(320px,100%)}
</style>
</head>
<body>

<?php echo $__env->make('partials.icons', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('partials.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<main class="main <?php echo $__env->yieldContent('page-class'); ?>">
  <header class="topbar">
    <div class="topbar-start">
      <button class="mobile-nav-toggle" id="mobileNavToggle" type="button" aria-controls="sidebar" aria-expanded="false" aria-label="Buka navigasi"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'menu']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'menu']); ?>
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
      <div>
      <div class="topbar-heading-row"><h2><?php echo $__env->yieldContent('heading'); ?></h2><?php echo $__env->yieldContent('heading-actions'); ?></div>
      <p class="clock" id="clock"></p>
      </div>
    </div>
    <div class="header-actions">
      <?php if(auth()->guard()->check()): ?>
      <div class="user-profile"><div class="avatar"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?></div><span><?php echo e(auth()->user()->name); ?></span></div>
      <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button class="btn btn-light" type="submit">Keluar</button></form>
      <?php endif; ?>
    </div>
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

<script>window.APP={api:<?php echo json_encode(request()->getBasePath().'/api', 15, 512) ?>,authenticated:<?php echo json_encode(auth()->check(), 15, 512) ?>,userName:<?php echo json_encode(auth()->user()?->name, 15, 512) ?>,userIsAdmin:<?php echo json_encode(auth()->user()?->isAdministrator() ?? false, 15, 512) ?>,pages:{dashboard:<?php echo json_encode(route('admin.dashboard', [], false)) ?>,products:<?php echo json_encode(route('pages.products', [], false)) ?>,categories:<?php echo json_encode(route('pages.categories', [], false)) ?>}};</script>

<script>
const $=id=>document.getElementById(id);
const esc=s=>String(s??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const icon=n=>`<svg class="icon" aria-hidden="true" focusable="false"><use href="#i-${n}"/></svg>`;
const fmtDate=d=>d?new Date(d).toLocaleDateString('id-ID',{day:'2-digit',month:'short',year:'numeric'}):'-';
const pad=(n,len=3)=>String(n).padStart(len,'0');
const sidebarElement=$('sidebar'),sidebarOverlay=$('sidebarOverlay');
const mobileNavToggle=$('mobileNavToggle'),sidebarClose=$('sidebarClose'),sidebarCollapse=$('sidebarCollapse');
const sidebarMobileQuery=window.matchMedia('(max-width:700px)');
let sidebarIsCompact=false;

function setSidebarCompact(isCompact,persist=true){
  sidebarIsCompact=isCompact;
  sidebarElement.dataset.compact=String(isCompact);
  sidebarElement.dataset.pinned=String(!isCompact&&!sidebarMobileQuery.matches);
  if(persist)localStorage.setItem('ucic-sidebar-compact',String(isCompact));
  sidebarCollapse.setAttribute('aria-expanded',String(!isCompact));
  sidebarCollapse.setAttribute('aria-label',isCompact?'Buka navigasi':'Tutup navigasi');
  sidebarCollapse.innerHTML=icon(isCompact?'chevron-right':'chevron-left');
}

function setMobileSidebarOpen(isOpen,restoreFocus=false){
  if(!sidebarMobileQuery.matches)return;
  sidebarElement.dataset.mobileOpen=String(isOpen);
  sidebarElement.inert=!isOpen;
  sidebarOverlay.inert=!isOpen;
  sidebarOverlay.tabIndex=isOpen?0:-1;
  sidebarOverlay.setAttribute('aria-hidden',String(!isOpen));
  document.body.classList.toggle('sidebar-mobile-open',isOpen);
  const mainContent=document.querySelector('.main');
  if(mainContent)mainContent.inert=isOpen;
  mobileNavToggle.setAttribute('aria-expanded',String(isOpen));
  mobileNavToggle.setAttribute('aria-label',isOpen?'Tutup navigasi':'Buka navigasi');
  if(isOpen){
    sidebarClose.focus();
  }else if(restoreFocus){
    mobileNavToggle.focus();
  }
}

function syncSidebarMode(){
  const isMobile=sidebarMobileQuery.matches;
  const isCompact=isMobile?false:localStorage.getItem('ucic-sidebar-compact')==='true';
  setSidebarCompact(isCompact,false);
  sidebarElement.dataset.mobileOpen='false';
  sidebarElement.inert=isMobile;
  sidebarOverlay.inert=true;
  sidebarOverlay.tabIndex=-1;
  sidebarOverlay.setAttribute('aria-hidden','true');
  mobileNavToggle.setAttribute('aria-expanded','false');
  mobileNavToggle.setAttribute('aria-label','Buka navigasi');
  document.body.classList.remove('sidebar-mobile-open');
  const mainContent=document.querySelector('.main');
  if(mainContent)mainContent.inert=false;
}

syncSidebarMode();
sidebarMobileQuery.addEventListener('change',syncSidebarMode);
sidebarCollapse.addEventListener('click',()=>setSidebarCompact(!sidebarIsCompact));
mobileNavToggle.addEventListener('click',()=>setMobileSidebarOpen(true));
sidebarClose.addEventListener('click',()=>setMobileSidebarOpen(false,true));
sidebarOverlay.addEventListener('click',()=>setMobileSidebarOpen(false,true));
document.addEventListener('keydown',event=>{
  if(event.key==='Escape'&&sidebarMobileQuery.matches&&sidebarElement.dataset.mobileOpen==='true'){
    setMobileSidebarOpen(false,true);
    return;
  }
  if(event.key==='Tab'&&sidebarMobileQuery.matches&&sidebarElement.dataset.mobileOpen==='true'){
    const focusable=[...sidebarElement.querySelectorAll('a[href],button:not(:disabled)')].filter(element=>element.offsetParent!==null);
    const first=focusable[0],last=focusable[focusable.length-1];
    if(event.shiftKey&&document.activeElement===first){
      event.preventDefault();
      last?.focus();
    }else if(!event.shiftKey&&document.activeElement===last){
      event.preventDefault();
      first?.focus();
    }
  }
});

/* jam & sapaan */
function tick(){
  const n=new Date(), h=n.getHours();
  const g=h<11?'pagi':h<15?'siang':h<18?'sore':'malam';
  if($('greeting'))$('greeting').textContent='Selamat '+g+', '+(APP.userIsAdmin?'Administrator':(APP.userName||'Tamu'));
  if($('greetingSubtitle'))$('greetingSubtitle').textContent=APP.userIsAdmin
    ?'Kelola data dan pantau progres inovasi hari ini.'
    :APP.authenticated
      ?'Senang melihatmu kembali. Berikut ringkasan produk UCIC AI Center.'
      :'Silakan masuk, daftar, atau jelajahi dashboard UCIC AI Center.';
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
async function api(path,{method='GET',body,signal}={}){
  const isFormData=body instanceof FormData;
  const csrfToken=document.querySelector('meta[name="csrf-token"]').content;
  const headers={Accept:'application/json','X-CSRF-TOKEN':csrfToken,...(body&&!isFormData?{'Content-Type':'application/json'}:{})};
  const res=await fetch(APP.api+path,{method,headers,body:body?(isFormData?body:JSON.stringify(body)):undefined,signal});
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

const INTERACTIVE_BUTTONS='.btn,.icon-btn,.modal-x,.menu-theme,.status-dropdown button,.category-dropdown button';
function addButtonRipple(button,x,y){
  if(!button||button.disabled||window.matchMedia('(prefers-reduced-motion: reduce)').matches)return;
  const rect=button.getBoundingClientRect();
  const ripple=document.createElement('span');
  const size=Math.max(rect.width,rect.height);
  ripple.className='ripple';
  ripple.style.width=ripple.style.height=size+'px';
  ripple.style.left=(x-rect.left-size/2)+'px';
  ripple.style.top=(y-rect.top-size/2)+'px';
  button.appendChild(ripple);
  ripple.addEventListener('animationend',()=>ripple.remove(),{once:true});
}
document.addEventListener('pointerdown',event=>{
  const button=event.target.closest(INTERACTIVE_BUTTONS);
  if(!button)return;
  addButtonRipple(button,event.clientX,event.clientY);
});
document.addEventListener('keydown',event=>{
  if(event.repeat||(event.key!=='Enter'&&event.key!==' '))return;
  const button=event.target.closest(INTERACTIVE_BUTTONS);
  if(!button||button.disabled||(button.tagName==='A'&&event.key!=='Enter'))return;
  const rect=button.getBoundingClientRect();
  addButtonRipple(button,rect.left+rect.width/2,rect.top+rect.height/2);
});
</script>


<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\Sistem_Pendataan_Produk\resources\views/layouts/app.blade.php ENDPATH**/ ?>