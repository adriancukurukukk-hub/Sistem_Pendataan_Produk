<style>
  :root{--navy:#102b4e;--blue:#15559a;--blue2:#2469b3;--yellow:#ffc329;--muted:#65758b;--line:#dfe8f2;--paper:#f5f8fc;--white:#fff;--radius:24px}
  body{font-family:"Manrope",Inter,Arial,sans-serif;color:var(--navy);background:#fff;overflow-x:hidden}
  .landing-header .brand,.hero-copy h1,.section-title h2,.featured-copy h2,.showcase-card h3,.process-title h2,.timeline-copy h3,.process-aside h3,.application-intro h2{font-family:"Sora","Manrope",sans-serif}
  .wrap{width:calc(100% - 48px)}
  .landing-header{height:84px;position:absolute;inset:0 0 auto;z-index:5;background:transparent}
  .landing-header-inner{height:100%;display:flex;align-items:center;justify-content:space-between}
  .landing-header .brand{gap:12px;color:var(--blue);font-size:17px;font-weight:800;line-height:1.08;letter-spacing:-.03em}
  .landing-header .brand img{width:50px;height:50px;object-fit:contain}
  .header-note{display:flex;align-items:center;gap:9px;color:#708198;font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
  .live-dot,.featured-status span{width:8px;height:8px;border-radius:50%;background:#34ca8a;box-shadow:0 0 0 4px #34ca8a22}
  .hero-public{position:relative;isolation:isolate;min-height:760px;padding:142px 0 90px;margin:0;overflow:hidden;background:linear-gradient(120deg,#f9fbfe 0%,#f5f8fc 59%,#eaf2fb 100%)}
  .hero-grid{grid-template-columns:1.06fr .94fr;gap:68px;align-items:center;position:relative;z-index:1}
  .hero-copy{max-width:630px}
  .eyebrow{padding:7px 13px;background:#e6f0ff;color:var(--blue);font-size:10px;letter-spacing:.11em}
  .hero-copy h1{font-size:clamp(52px,6.1vw,78px);line-height:.99;letter-spacing:-.065em;margin:21px 0 20px;font-weight:700;color:var(--navy)}
  .hero-copy h1 span,.section-title h2 span,.application-intro h2 span{color:var(--blue)}
  .hero-copy .lead{max-width:760px;color:#40546d;font-size:16px;line-height:1.8}
  .hero-actions{display:flex;gap:12px;flex-wrap:wrap;margin:26px 0 24px}
  .button{min-height:52px;padding:14px 21px;border-radius:13px;font-size:12px;transition:transform .2s ease,box-shadow .2s ease,background .2s ease}
  .button:hover{transform:translateY(-2px);box-shadow:0 12px 25px #183d6519}
  .button-yellow{background:var(--yellow);color:var(--navy);box-shadow:0 12px 24px #ffbf2234}
  .button-white{background:#fff;border:1px solid #cfdeed;color:#364e6b}
  .hero-proof{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-top:35px;color:#718198;font-size:10px;font-weight:700}
  .hero-proof span{display:flex;align-items:center;gap:7px}.hero-proof b{color:var(--blue);font-size:11px}.hero-proof i{width:4px;height:4px;border-radius:50%;background:#f4b919}
  .featured-product{position:relative;z-index:2;padding:18px;background:#fff;border:1px solid #e1e9f2;border-radius:25px;box-shadow:0 28px 75px #17385818;transform:rotate(.5deg)}
  .featured-top{min-height:38px;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:0 2px 12px}
  .featured-product-title{margin:0;color:var(--navy);font:700 21px/1 "Sora","Manrope",sans-serif;letter-spacing:-.035em}
  .featured-brand{display:flex;align-items:center;gap:8px;color:var(--blue);font-size:10px;font-weight:800;letter-spacing:.07em}
  .featured-brand img{width:34px;height:34px;object-fit:contain}
  .featured-status{display:flex;align-items:center;gap:8px;color:#8493a8;font-size:8px;font-weight:800;letter-spacing:.09em}
  .featured-status span{width:6px;height:6px}
  .featured-photo{position:relative;aspect-ratio:1.48;height:auto;min-height:230px;border-radius:17px;overflow:hidden;display:grid;place-items:center;background:#edf2f7}
  .featured-photo img{display:block;width:100%;height:100%;object-fit:contain!important;object-position:center;background:#edf2f7;-webkit-user-drag:none;-webkit-user-select:none;user-select:none;pointer-events:none}
  .featured-photo-label{position:absolute;left:15px;bottom:15px;padding:8px 11px;border-radius:7px;background:var(--yellow);color:var(--navy);font-size:10px;font-weight:800;letter-spacing:.055em}
  .featured-index{position:absolute;right:15px;bottom:17px;color:#fff;background:#102b4ecc;padding:6px 9px;border-radius:6px;font-size:9px;font-weight:800}
  .featured-copy{display:block;padding:17px 5px 15px}
  .featured-copy p{margin:0;color:#4d5e74;font-size:14px;line-height:1.75}
  .feature-points{display:grid;grid-template-columns:repeat(3,1fr);gap:7px;padding:13px 3px 2px;border-top:1px solid #edf1f6}
  .feature-points span{padding:9px 6px;border-radius:8px;background:#f0f4f8;color:#354e6b;text-align:center;font-size:10px;font-weight:700}
  .hero-decoration{position:absolute;z-index:-1;right:-110px;top:180px;width:500px;height:500px;border:1px solid #3f78b51a;border-radius:50%;box-shadow:0 0 0 36px #3f78b50a,0 0 0 75px #3f78b507}
  .hero-decoration span{position:absolute;width:8px;height:8px;border-radius:50%;background:var(--yellow);left:15%;top:18%;box-shadow:0 0 0 7px #ffc32920}
  .hero-decoration span:nth-child(2){left:auto;right:14%;top:65%;background:var(--blue)}.hero-decoration span:nth-child(3){left:44%;top:auto;bottom:8%;width:5px;height:5px}
  .section{padding:96px 0}.products-section{position:relative;overflow:hidden;background:radial-gradient(ellipse at 4% 12%,#e7f1fc 0,transparent 31%),linear-gradient(180deg,#f7faff 0%,#edf4fb 100%)}
  .section-title{align-items:end;margin-bottom:39px}
  .section-title h2{margin:14px 0 0;font-size:clamp(30px,4vw,45px);line-height:1.12;letter-spacing:-.055em;color:var(--navy)}
  .section-title p{max-width:460px;margin:0;color:#50647d;font-size:14px;line-height:1.8}
  .showcase-carousel{position:relative}
  .showcase-grid{--showcase-columns:3;display:grid;grid-auto-flow:column;grid-auto-columns:calc((100% - 38px)/3);grid-template-rows:1fr;gap:19px;align-items:stretch;overflow-x:auto;overscroll-behavior-x:contain;scroll-snap-type:x mandatory;scrollbar-width:none;scroll-behavior:smooth;cursor:grab;padding:2px 2px 8px}
  .showcase-grid:active,.showcase-grid.is-dragging{cursor:grabbing;scroll-snap-type:none}.showcase-grid::-webkit-scrollbar{display:none}
  .showcase-card{display:flex;flex-direction:column;min-width:0;padding:22px;border:1px solid #dce6f0;border-radius:22px;background:#fff;box-shadow:0 15px 35px #1b3b5a0a;scroll-snap-align:start;transition:transform .28s ease,box-shadow .28s ease,border-color .28s ease}
  .showcase-card:hover{transform:translateY(-7px);border-color:#b9d0ec;box-shadow:0 24px 48px #1b3b5a17}
  .showcase-card-blue{background:#f5f9ff}
  .showcase-heading{display:flex;justify-content:space-between;align-items:center;color:#526b87;font-size:10px;font-weight:800;letter-spacing:.09em}
  .showcase-card h3{margin:14px 0 15px;text-align:center;color:var(--navy);font-size:22px;line-height:1.2;letter-spacing:-.035em}
  .showcase-detail-link{color:inherit;text-decoration:none}.showcase-detail-link:hover{text-decoration:underline;text-decoration-color:var(--blue);text-underline-offset:4px}
  .showcase-detail-action{display:flex;justify-content:space-between;align-items:center;margin-top:14px;padding-top:12px;border-top:1px solid #e9eef4;color:var(--blue);font-size:12px;font-weight:800;text-decoration:none}.showcase-detail-action:hover{text-decoration:underline;text-underline-offset:3px}
  .showcase-photo{aspect-ratio:4/3;min-height:205px;display:grid;place-items:center;overflow:hidden;border-radius:15px;background:#edf2f6}
  .showcase-photo img{display:block;width:100%;height:100%;object-fit:contain!important;object-position:center;background:#edf2f6}
  .showcase-card p{min-height:100px;margin:18px 0 15px;color:#3f536c;font-size:14px;line-height:1.75}
  .showcase-tags{display:flex;gap:7px;flex-wrap:wrap;margin-top:auto;padding-top:14px;border-top:1px solid #e9eef4}
  .showcase-tags span{padding:7px 10px;border-radius:999px;background:#eaf1f8;color:#244d78;font-size:11px;font-weight:700}
  .showcase-controls{display:flex;align-items:center;justify-content:space-between;gap:16px;width:min(100%,560px);margin:28px auto 0;padding:9px 10px 9px 14px;border:1px solid #d9e5f1;border-radius:999px;background:#fff;box-shadow:0 12px 28px #163b5b0c}
  .showcase-controls[hidden]{display:none}
  .showcase-control{display:flex;align-items:center;justify-content:center;gap:10px;min-height:42px;padding:0 16px;border:1px solid #dce6f0;border-radius:999px;background:#f7faff;color:#254a70;font:700 12px "Manrope",sans-serif;cursor:pointer;transition:transform .2s ease,background .2s ease,color .2s ease,border-color .2s ease}
  .showcase-control:hover{transform:translateY(-1px);border-color:#e6b927;background:#fff8df;color:#17385c}.showcase-control span[aria-hidden="true"]{font-size:17px;line-height:1}
  .showcase-control-previous{width:42px;padding:0;flex:none}.showcase-progress{display:flex;align-items:center;justify-content:center;gap:5px;flex:1;min-width:60px}
  .showcase-progress-step{display:grid;place-items:center;width:19px;height:22px;padding:0;border:0;background:transparent;cursor:pointer}
  .showcase-progress-step span{display:block;width:7px;height:7px;border-radius:99px;background:#c5d4e4;transition:width .25s ease,background .25s ease,box-shadow .25s ease}
  .showcase-progress-step.is-active span{width:22px;background:var(--blue);box-shadow:0 0 0 3px #1c559817}
  .showcase-counter{flex:none;color:#71839a;font:700 10px "Manrope",sans-serif;font-variant-numeric:tabular-nums;letter-spacing:.08em}
  .process-section{position:relative;background:#f5f8fc;overflow:hidden}
  .process-layout{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(275px,.65fr);gap:65px;align-items:start}
  .process-title{margin-bottom:13px}.process-title h2{font-size:clamp(35px,4.3vw,52px)}
  .eyebrow-gold{background:#fff3d1;color:#966200}
  .process-intro{max-width:680px;margin:0 0 30px;color:#66778f;font-size:13px;line-height:1.8}
  .timeline{position:relative;display:grid;gap:16px;padding-left:8px}
  .timeline::before{content:"";position:absolute;left:31px;top:38px;bottom:38px;width:2px;background:linear-gradient(var(--yellow),#bfd1e6 48%,var(--blue));opacity:.8}
  .timeline-card{position:relative;display:grid;grid-template-columns:62px 1fr;gap:18px;padding:21px 24px 22px 17px;border:1px solid #d7e3f0;border-left:3px solid #b8d0ed;border-radius:18px;background:linear-gradient(110deg,#fff 0%,#fff 76%,#f8fbff 100%);box-shadow:0 12px 28px #1b3b5a0b;transition:transform .25s ease,box-shadow .25s ease,border-color .25s ease}
  .timeline-card:hover{transform:translateY(-3px);box-shadow:0 17px 34px #1b3b5a14;border-color:#b7cde7}
  .timeline-card:nth-child(2){margin-left:18px;border-left-color:var(--yellow)}.timeline-card:nth-child(3){border-left-color:var(--navy)}
  .timeline-marker{position:relative;z-index:1;display:grid;place-items:center;width:51px;height:51px;border:2px solid #fff;border-radius:16px;background:#edf4ff;color:var(--blue);font-size:18px;font-weight:900;box-shadow:0 0 0 1px #d5e4f4,0 6px 15px #1b3b5a12}
  .timeline-card:nth-child(2) .timeline-marker{background:var(--yellow);border-color:var(--yellow);color:var(--navy)}.timeline-card:nth-child(3) .timeline-marker{background:var(--navy);border-color:var(--navy);color:#fff}
  .timeline-meta{display:flex;justify-content:space-between;gap:8px;color:#7588a1;font-size:9px;font-weight:900;letter-spacing:.11em}
  .timeline-copy h3{margin:9px 0;color:var(--navy);font-size:17px;letter-spacing:-.025em}
  .timeline-copy p{margin:0;color:#5d7089;font-size:12px;line-height:1.8}
  .process-aside{position:sticky;top:28px;padding:30px;border:1px solid #d7e3f0;border-radius:22px;background:linear-gradient(160deg,#1c5795,#15477d);color:#fff;box-shadow:0 20px 42px #123d6a20;overflow:hidden}
  .aside-kicker{color:#d0e3fa;font-size:11px;font-weight:900;letter-spacing:.13em}
  .aside-progress{display:flex;align-items:center;gap:9px;margin:25px 0 29px}.aside-progress span{display:grid;place-items:center;width:36px;height:36px;border:1px solid #ffffff77;border-radius:50%;color:#fff;font-size:12px;font-weight:900}.aside-progress span:first-child{border-color:var(--yellow);background:var(--yellow);color:var(--navy)}.aside-progress i{height:1px;flex:1;background:#ffffff58}
  .process-aside h3{margin:0 0 15px;font-size:30px;line-height:1.25;letter-spacing:-.04em}.process-aside>p{margin:0;color:#e1ebf7;font-size:16px;line-height:1.8}
  .aside-divider{height:1px;margin:24px 0;background:#ffffff38}.process-aside h4{margin:0 0 14px;color:#ffd76d;font-size:12px;letter-spacing:.06em;text-transform:uppercase}
  .process-aside ul{display:grid;gap:12px;padding:0;margin:0 0 24px;list-style:none;color:#f2f6fc;font-size:13px;line-height:1.55}.process-aside li{display:flex;align-items:start;gap:10px}.process-aside li::before{content:"✓";color:var(--yellow);font-weight:900}
  .aside-link{display:flex;align-items:center;justify-content:space-between;padding:14px 15px;border:1px solid #ffffff58;border-radius:11px;color:#fff;font-size:12px;font-weight:800}.aside-link span{color:var(--yellow);font-size:17px}
  .application-section{position:relative;padding:100px 0 110px;background:#f5f8fc}
  .application-layout{display:grid;grid-template-columns:.72fr 1.28fr;gap:65px;align-items:start}
  .application-intro{position:sticky;top:35px;padding-top:15px}.application-intro h2{margin:18px 0;font-size:clamp(34px,4.3vw,51px);line-height:1.08;letter-spacing:-.06em}.application-intro>p{max-width:420px;color:#62748b;font-size:13px;line-height:1.9}
  .application-contact{display:flex;justify-content:space-between;gap:10px;margin-top:38px;padding-top:17px;border-top:1px solid #d5e1ee;color:#73859c;font-size:8px;font-weight:900;letter-spacing:.12em}
  .application-card{padding:clamp(22px,3.2vw,38px);border:1px solid #e1e9f2;border-radius:23px;background:#fff;box-shadow:0 25px 65px #12395f12}
  .proposal-items-heading{display:flex;align-items:center;justify-content:space-between;gap:15px;margin-bottom:10px}.proposal-items-heading label{color:#223d5c;font-size:10px;font-weight:800}.proposal-items-heading label span{color:#eea900}.proposal-items-heading small{display:block;margin-top:5px;color:#8190a4;font-size:9px}.proposal-item-add{flex:none;border:1px solid #cbdced;border-radius:9px;background:#eff5fc;color:#20568c;padding:9px 12px;font-size:9px;font-weight:800;cursor:pointer}.proposal-item-list{display:grid;gap:10px}.proposal-item-entry{display:grid;grid-template-columns:1fr auto;gap:10px;align-items:start;padding:13px;border:1px solid #e0e8f1;border-radius:12px;background:#fbfcfe}.proposal-item-fields{display:grid;grid-template-columns:1fr 150px;gap:10px}.proposal-item-fields label{display:grid;gap:6px;color:#4c617b;font-size:9px;font-weight:800}.proposal-item-fields input,.proposal-item-fields textarea{width:100%;min-width:0;padding:10px;border:1px solid #dce6f1;border-radius:8px;background:#fff;color:var(--navy);font:inherit;font-size:10px}.proposal-item-fields textarea{resize:vertical}.proposal-item-description{grid-column:1/-1}.proposal-item-remove{margin-top:18px;border:0;background:transparent;color:#a33b34;font-size:9px;font-weight:800;cursor:pointer}.proposal-item-total{display:flex;justify-content:space-between;gap:10px;margin-top:12px;padding:11px 13px;border-radius:9px;background:#f1f6fb;color:#60738b;font-size:10px}.proposal-item-total strong{color:var(--blue);font-size:12px}
  .application-form-grid{gap:17px}.application-card .field{gap:7px}.application-card .field label:not(.upload-zone){color:#223d5c;font-size:10px;font-weight:800}.application-card .field label span{color:#eea900}
  .application-card .field input,.application-card .field textarea,.application-card .field select{min-height:46px;padding:12px 13px;border-color:#dce6f1;border-radius:10px;background:#f9fbfd;color:var(--navy);font-size:11px;transition:border .2s,box-shadow .2s}
  .application-card .field textarea{min-height:80px;resize:vertical}.application-card .field input:focus,.application-card .field textarea:focus,.application-card .field select:focus{outline:0;border-color:#5690cd;box-shadow:0 0 0 3px #2870b51b}.application-card .field small{color:#8190a4;font-size:9px}
  .error{color:#b42318;font-size:10px}.form-alert{margin-bottom:17px;padding:12px 14px;border-radius:10px;background:#fff0ef;color:#a32e28;font-size:10px}.form-alert b{margin-right:4px}
  .proposal-success{display:flex;align-items:center;gap:12px;margin:0 0 18px;padding:14px 16px;border:1px solid #b9ebcc;border-radius:12px;font-size:10px;line-height:1.7}.proposal-success>span{display:grid;place-items:center;flex:none;width:29px;height:29px;border-radius:50%;background:#c8f1d7;color:#12693b;font-size:16px;font-weight:900}.proposal-success b{font-size:12px}
  .upload-zone{position:relative;display:flex;min-height:175px;flex-direction:column;align-items:center;justify-content:center;gap:9px;padding:19px;border:1.5px dashed #b8cce1;border-radius:14px;background:#f9fbfe;text-align:center;cursor:pointer;transition:border .2s,background .2s,transform .2s}
  .upload-zone input{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}.upload-zone:focus-within{outline:3px solid #2469b333;outline-offset:2px}.upload-zone:hover,.upload-zone.is-dragging{border-color:#2469b3;background:#eff6ff;transform:translateY(-1px)}
  .upload-icon{display:grid;place-items:center;width:43px;height:43px;border:1px solid #e2eaf4;border-radius:13px;background:#fff;color:var(--blue);font-size:24px;font-weight:500;box-shadow:0 5px 13px #1738580b}
  .upload-title{color:#233f60;font-size:10px;font-weight:800}.upload-subtitle{color:#7f8fa4;font-size:9px}.upload-subtitle strong{color:var(--blue)}.upload-filename{min-height:14px;color:#8090a4;font-size:9px}.upload-zone.has-file{border-color:#46aa73;background:#f3fbf6}.upload-zone.has-file .upload-filename{color:#167243;font-weight:800}.upload-zone.has-error{border-color:#cf5148;background:#fff8f7}.upload-zone.has-error .upload-filename{color:#ad2d25;font-weight:800}.upload-hint{display:block;margin-top:8px;color:#8492a5;font-size:9px!important}
  .submit-proposal{width:100%;justify-content:space-between;min-height:58px;margin-top:22px;padding:10px 12px 10px 20px;border:0;border-radius:12px;background:var(--blue);color:#fff;font-size:11px;letter-spacing:.045em;box-shadow:0 13px 24px #154f8c26;cursor:pointer}
  .submit-arrow{display:grid;place-items:center;width:37px;height:37px;border-radius:50%;background:var(--yellow);color:var(--navy);font-size:20px;transition:transform .2s}.submit-proposal:hover .submit-arrow{transform:translateX(3px)}
  .privacy-note{margin:13px 0 0;color:#92a0b0;text-align:center;font-size:8px}
  .landing-footer{padding:27px 0;background:#0d2748;color:#dbe6f3}.footer-inner{display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap}.footer-brand{color:#fff;font-size:12px;line-height:1.1;letter-spacing:.08em}.footer-brand img{width:39px;height:39px;object-fit:contain;-webkit-user-drag:none;user-select:none;pointer-events:none}.footer-inner p{margin:0;color:#ffc329;font-size:11px;font-weight:700}.footer-inner>span{color:#aabbd0;font-size:9px}
  [data-reveal]{opacity:0;transform:translateY(18px);transition:opacity .65s ease,transform .65s cubic-bezier(.16,1,.3,1)}[data-reveal].is-visible{opacity:1;transform:none}
  @media(max-width:980px){.hero-grid{grid-template-columns:1fr 1fr;gap:30px}.hero-copy h1{font-size:clamp(48px,7vw,67px)}.featured-photo{height:275px}.featured-copy{grid-template-columns:1fr;gap:8px}.process-layout{gap:32px}.application-layout{gap:34px}.showcase-photo{height:230px}}
  @media(max-width:760px){.wrap{width:calc(100% - 30px)}.header-note{font-size:8px;letter-spacing:.08em}.hero-public{padding:120px 0 70px;min-height:auto}.hero-grid{grid-template-columns:1fr;gap:35px}.hero-copy{max-width:850px}.hero-copy h1{font-size:clamp(52px,12vw,76px)}.hero-copy .lead{font-size:15px}.featured-product{max-width:760px;width:100%;margin:auto;transform:none}.featured-photo{height:320px}.featured-copy{grid-template-columns:.8fr 1.2fr}.section{padding:72px 0}.section-title{display:grid;gap:12px}.section-title p{max-width:760px}.showcase-grid{--showcase-columns:2;grid-auto-columns:calc((100% - 19px)/2)}.showcase-card:last-child .showcase-photo{height:300px}.process-layout{grid-template-columns:1fr}.process-aside{position:relative;top:auto}.application-layout{grid-template-columns:1fr;gap:28px}.application-intro{position:relative;top:auto;padding:0}.application-intro>p{max-width:750px}.application-contact{max-width:450px;margin-top:22px}}
  @media(max-width:540px){.wrap{width:calc(100% - 26px)}.landing-header{height:72px}.landing-header .brand img{width:43px;height:43px}.header-note{max-width:145px;text-align:right;font-size:7px;line-height:1.5}.hero-public{padding-top:105px}.hero-copy h1{font-size:50px}.hero-actions{display:grid;grid-template-columns:1fr}.hero-actions .button{width:100%}.hero-proof{gap:8px;font-size:8px}.featured-product{padding:12px;border-radius:20px}.featured-top{height:35px}.featured-photo{height:270px}.featured-copy{grid-template-columns:1fr;padding:15px 4px 12px}.featured-copy p{font-size:9px}.feature-points{gap:4px}.feature-points span{font-size:7px;padding:8px 3px}.section{padding:59px 0}.section-title h2{font-size:33px}.showcase-grid{--showcase-columns:1;grid-auto-columns:100%}.showcase-photo,.showcase-card:last-child .showcase-photo{height:290px}.showcase-card p{min-height:0;font-size:10px}.showcase-controls{gap:8px;margin-top:19px;padding:7px}.showcase-control-next{min-height:39px;padding:0 12px;font-size:11px}.showcase-control-previous{width:39px;min-height:39px}.showcase-progress{gap:2px}.showcase-progress-step{width:14px}.showcase-progress-step.is-active span{width:18px}.showcase-counter{font-size:9px}.process-title h2{font-size:38px}.timeline-card{grid-template-columns:43px 1fr;gap:11px;padding:15px 12px}.timeline-marker{width:38px;height:38px;border-radius:12px;font-size:13px}.timeline::before{left:33px;top:36px;bottom:36px}.timeline-meta{font-size:7px}.timeline-copy h3{font-size:13px}.timeline-copy p{font-size:9px}.process-aside{grid-template-columns:1fr;padding:23px}.aside-progress,.aside-kicker,.aside-divider,.process-aside h4,.process-aside ul,.aside-link{grid-column:auto}.process-aside h3{font-size:22px}.process-aside>p{font-size:12px}.application-section{padding:65px 0 70px}.application-intro h2{font-size:36px}.application-card{padding:19px 15px}.application-form-grid{grid-template-columns:1fr}.application-form-grid .field.full{grid-column:auto}.proposal-items-heading{align-items:start;flex-direction:column}.proposal-item-fields{grid-template-columns:1fr}.proposal-item-description{grid-column:auto}.proposal-item-remove{margin-top:6px;justify-self:end}.upload-zone{min-height:165px}.footer-inner{justify-content:center;text-align:center}.footer-brand{justify-content:center}.footer-inner p,.footer-inner>span{width:100%}}
  @media(max-width:760px){.timeline-card:nth-child(2){margin-left:0}}
  @media(max-width:540px){.timeline-card{grid-template-columns:48px 1fr;gap:12px;padding:17px 14px}.timeline-marker{width:43px;height:43px;font-size:15px}.timeline::before{left:31px;top:32px;bottom:32px}.timeline-copy h3{font-size:15px}.timeline-copy p{font-size:11px}.timeline-meta{font-size:8px}}
  .showcase-card{border-top:3px solid #e5b526}
  .showcase-card-blue{border-top-color:#2469b3}
  .showcase-card:nth-child(3){border-top-color:#2ca67a}
  .showcase-card p{color:#43566d}
  .featured-product{transform:none}
  @media(max-width:980px){.featured-photo{height:auto;aspect-ratio:1.42}}
  @media(max-width:760px){.featured-photo{height:auto;aspect-ratio:1.48}.showcase-photo,.showcase-card:last-child .showcase-photo{height:auto;aspect-ratio:4/3}}
  @media(max-width:540px){.featured-copy p{font-size:12px;line-height:1.75}.feature-points span{font-size:9px}.showcase-card p{min-height:0;font-size:12px;line-height:1.75}.showcase-photo,.showcase-card:last-child .showcase-photo{height:auto;min-height:0;aspect-ratio:4/3}.showcase-card h3{font-size:22px}}
  @media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}[data-reveal]{opacity:1;transform:none;transition:none}.button,.showcase-card{transition:none}}

  /* UCIC Innovation Fieldnotes: technical grid, warm signal accents, editorial product cards. */
  :root{--navy:#0a203b;--blue:#1d5b9d;--blue2:#2c78b9;--yellow:#ffc94a;--muted:#60728a;--paper:#f2f4ef}
  body{background:var(--paper);color:#102945}
  .wrap{width:calc(100% - clamp(32px,3vw,64px));max-width:none}
  .landing-header{height:88px;position:absolute;background:linear-gradient(180deg,rgba(7,24,44,.76),transparent)}
  .landing-header-inner{gap:22px}
  .landing-header .brand{color:#f4f7fc;font-size:15px;letter-spacing:.055em}
  .landing-header .brand img{width:45px;height:45px;padding:4px;border:1px solid #ffffff3a;border-radius:13px;background:#ffffff10;-webkit-user-drag:none;user-select:none;pointer-events:none}
  .landing-nav{display:flex;align-items:center;justify-content:center;gap:clamp(12px,2.2vw,32px);margin-left:auto}
  .landing-nav a{color:#c7d5e5;font-size:12px;font-weight:700;transition:color .2s ease,transform .2s ease}
  .landing-nav a:hover{color:#fff;transform:translateY(-2px)}
  .landing-nav .landing-nav-cta{display:inline-flex;align-items:center;gap:13px;padding:11px 15px;border:1px solid #ffffff35;border-radius:999px;background:#ffffff12;color:#fff}
  .landing-nav-cta span{color:var(--yellow);font-size:17px}
  .header-note{color:#aabbd0;font-size:9px;letter-spacing:.12em}
  .hero-public{display:flex;align-items:center;min-height:790px;padding:145px 0 92px;background:radial-gradient(ellipse at 78% 42%,#1e5282 0,transparent 32%),radial-gradient(ellipse at 12% 100%,#17385d 0,transparent 39%),linear-gradient(118deg,#071a30 0%,#0b2544 56%,#123b63 100%)}
  .hero-public::before{content:"";position:absolute;inset:0;z-index:-1;opacity:.16;background-image:linear-gradient(#b7d0e51c 1px,transparent 1px),linear-gradient(90deg,#b7d0e51c 1px,transparent 1px);background-size:56px 56px;mask-image:linear-gradient(90deg,#000,transparent 95%)}
  .hero-grid{grid-template-columns:minmax(0,1.05fr) minmax(420px,.95fr);gap:clamp(38px,6vw,96px)}
  .hero-copy{max-width:680px}
  .hero-copy .eyebrow{border:1px solid #ffc94a50;background:#ffc94a12;color:#ffd879}
  .hero-copy h1{margin:25px 0 23px;color:#f8fbff;font-size:clamp(58px,7vw,94px);line-height:.96;letter-spacing:-.075em}
  .hero-copy h1 span{color:var(--yellow)}
  .hero-copy .lead{max-width:620px;color:#c0cede;font-size:15px;line-height:1.9}
  .hero-actions{margin-top:29px}
  .hero-actions .button{min-height:54px;border-radius:999px;font-size:12px}
  .hero-actions .button-yellow{background:var(--yellow);box-shadow:0 12px 32px #ffc3292e}
  .hero-actions .button-white{border-color:#ffffff35;background:#ffffff0b;color:#edf4fb}
  .hero-proof{gap:15px;margin-top:34px;color:#c3d0df;font-size:10px;letter-spacing:.025em}
  .hero-proof b{color:var(--yellow)}
  .hero-decoration{right:-90px;top:12%;z-index:-1;width:480px;height:480px;border:1px solid #d2e5f41c;border-radius:50%;opacity:.7}
  .hero-decoration::before,.hero-decoration::after{content:"";position:absolute;inset:48px;border:1px solid #d2e5f41b;border-radius:50%}
  .hero-decoration::after{inset:100px}
  .featured-product{padding:14px;border:1px solid #ffffffb0;border-radius:21px;background:#f8faf8;box-shadow:0 34px 90px #020e1b70;transform:rotate(1.1deg);transition:transform .5s cubic-bezier(.16,1,.3,1),box-shadow .4s ease}
  .featured-product:hover{transform:rotate(0) translateY(-5px);box-shadow:0 40px 100px #020e1b80}
  .featured-product-title{font-size:24px}
  .featured-photo{min-height:0;aspect-ratio:1.48;border-radius:13px;background:#e7ebea}
  .featured-photo img{background:#e7ebea}
  .featured-photo-label{left:13px;bottom:13px;border-radius:999px;padding:9px 13px}
  .featured-index{right:13px;bottom:13px;border-radius:999px}
  .featured-copy{padding:15px 5px 13px}
  .featured-copy p{color:#455970;font-size:13px;line-height:1.7}
  .feature-points{padding-top:11px}
  .feature-points span{border:1px solid #e5eaf0;border-radius:999px;background:#f0f3f2;font-size:9px}
  .products-section{position:relative;isolation:isolate;overflow:hidden;background:#f2f4ef}
  .section-title{align-items:end;margin-bottom:36px}
  .section-title h2{font-size:clamp(36px,5vw,62px);letter-spacing:-.07em;line-height:1.02}
  .section-title h2 span{color:#2067a4}
  .section-title p{max-width:390px;color:#52657b;font-size:14px;line-height:1.8}
  .showcase-grid{gap:16px;grid-auto-columns:calc((100% - 32px)/3);padding:5px 4px 14px}
  .showcase-card{position:relative;padding:14px;border:1px solid #d9dfde;border-radius:17px;background:#fff;box-shadow:0 16px 32px #172f4510;transition:transform .32s cubic-bezier(.16,1,.3,1),box-shadow .32s ease,border-color .25s ease}
  .showcase-card:hover{transform:translateY(-6px);border-color:#8eb1cf;box-shadow:0 24px 45px #172f451a}
  .showcase-card-blue{background:#eaf1f6}
  .showcase-heading span{color:#718198;font-size:9px;letter-spacing:.13em}
  .showcase-card h3{margin:12px 0;font-size:20px;letter-spacing:-.045em}
  .showcase-photo{min-height:0;aspect-ratio:4/3;border:1px solid #dce3e6;border-radius:11px;background:#e7ebea}
  .showcase-photo img{background:#e7ebea}
  .showcase-grid{user-select:none;-webkit-user-select:none}
  .showcase-grid img{-webkit-user-drag:none;user-select:none;pointer-events:none}
  .showcase-grid.is-dragging{cursor:grabbing;scroll-behavior:auto}
  .showcase-card p{min-height:92px;margin:14px 1px;color:#455970;font-size:12px;line-height:1.75}
  .showcase-tags{gap:6px;padding-top:10px;border-color:#e2e7e8}
  .showcase-tags span{border:1px solid #dce3e6;border-radius:999px;background:#f1f4f3;color:#3d5972;font-size:9px}
  .showcase-controls{justify-content:center;gap:16px;width:max-content;max-width:100%;margin-top:24px;padding:9px 18px;border-color:#d6dedf;border-radius:16px;background:#e7ece8;box-shadow:none}
  .showcase-hint{color:#637891;font-size:9px;font-weight:800;letter-spacing:.1em;white-space:nowrap}
  .showcase-progress{flex:none}
  .showcase-control{border-color:#d4dcdf;border-radius:12px;background:#fff;color:#193c5d}
  .showcase-control-next{border-color:#173e65;background:#173e65;color:#fff}
  .showcase-progress-step span{background:#b1bdc8}
  .showcase-progress-step.is-active span{background:var(--blue)}
  .showcase-counter{color:#455970}
  .process-section{background:#0c2746}
  .process-section::before{content:"";position:absolute;inset:0;pointer-events:none;opacity:.14;background:radial-gradient(circle at 8% 10%,#f7c74b 0 1px,transparent 2px),radial-gradient(circle at 88% 74%,#a6d2f2 0 1px,transparent 2px);background-size:38px 38px,51px 51px}
  .process-title h2{color:#f4f7fb;font-size:clamp(37px,4.8vw,58px)}
  .process-intro{color:#b8c7d7}
  .timeline-card{border-color:#ffffff1f;border-left-color:#5d89b2;background:linear-gradient(110deg,#143454,#102b49);box-shadow:0 16px 34px #03142535}
  .timeline-card:hover{border-color:#78a8d2;box-shadow:0 20px 42px #03142555}
  .timeline-copy h3{color:#f5f7fb}
  .timeline-copy p{color:#c1cfde}
  .timeline-meta{color:#9cb1c7}
  .timeline-marker{border-color:#0c2746;background:#eaf2f8;box-shadow:0 0 0 1px #8fb2d0,0 7px 16px #03142550}
  .process-aside{border-color:#f5c94d;background:linear-gradient(150deg,#f6cb50,#eeb83c);color:#112d4c;box-shadow:0 22px 55px #020f1e45}
  .aside-kicker,.process-aside h4{color:#365271}
  .aside-progress span{border-color:#173e63;color:#173e63}
  .aside-progress span:first-child{border-color:#173e63;background:#173e63;color:#fff}
  .aside-progress i{background:#173e6366}
  .process-aside h3{color:#102b49}
  .process-aside>p,.process-aside ul{color:#294761}
  .process-aside li::before{color:#173e63}
  .aside-divider{background:#173e6335}
  .aside-link{border-color:#173e6355;color:#102b49}
  .aside-link span{color:#173e63}
  .application-section{background:#e9eeea}
  .application-intro h2{font-size:clamp(38px,5vw,58px)}
  .application-intro>p{color:#53677d;font-size:14px}
  .application-card{border-color:#d7dfdf;border-radius:18px;box-shadow:0 25px 65px #0d2b4818}
  .application-card .field label:not(.upload-zone),.proposal-items-heading label{font-size:12px}
  .application-card .field input,.application-card .field textarea,.application-card .field select{font-size:13px}
  .proposal-item-fields label{font-size:11px}
  .proposal-item-fields input,.proposal-item-fields textarea{font-size:12px}
  .submit-proposal{border-radius:999px;background:#153f68;font-size:12px}
  .landing-footer{border-top:1px solid #ffffff1a;background:#071b31}
  @media(max-width:980px){.wrap{width:calc(100% - 48px)}.hero-grid{grid-template-columns:1fr 1fr;gap:36px}.header-note{display:none}.showcase-grid{grid-auto-columns:calc((100% - 19px)/2)}}
  @media(max-width:760px){.wrap{width:calc(100% - 30px)}.landing-header{height:76px}.landing-nav{gap:12px}.landing-nav a{font-size:11px}.landing-nav .landing-nav-cta{padding:9px 11px}.hero-public{padding-top:120px}.hero-grid{grid-template-columns:1fr;gap:36px}.hero-copy{max-width:760px}.featured-product{max-width:720px}.featured-product:hover{transform:none}.section{padding:68px 0}.process-layout{gap:34px}.application-layout{grid-template-columns:1fr}.application-intro{max-width:720px}}
  @media(max-width:540px){.wrap{width:calc(100% - 26px)}.landing-header-inner{gap:8px}.landing-header .brand{gap:7px;font-size:11px}.landing-header .brand img{width:38px;height:38px}.landing-nav{gap:7px}.landing-nav a{font-size:9px}.landing-nav .landing-nav-cta{gap:5px;padding:8px 9px}.hero-public{padding-top:105px}.hero-copy h1{font-size:clamp(48px,14vw,68px)}.hero-copy .lead{font-size:13px}.hero-proof{font-size:8px}.featured-photo{height:auto;aspect-ratio:1.25}.section-title h2{font-size:35px}.showcase-grid{--showcase-columns:1;grid-auto-columns:100%}.showcase-card p{min-height:0;font-size:12px}.showcase-controls{border-radius:13px}.process-aside{padding:22px}.application-section{padding:68px 0}.application-intro h2{font-size:37px}}
  @media(max-width:400px){.landing-nav a:not(.landing-nav-cta){display:none}}
  @media(prefers-reduced-motion:reduce){.landing-nav a,.featured-product,.showcase-card,.showcase-control{transition:none}.featured-product:hover,.showcase-card:hover{transform:none}}

  /* Pointer-following glow overlays page surfaces without intercepting pointer events. */
  .cursor-spotlight{position:fixed;inset:0;z-index:2;pointer-events:none;opacity:0;background:radial-gradient(340px circle at var(--spotlight-x,-500px) var(--spotlight-y,-500px),rgba(71,151,218,.13),transparent 72%);transition:opacity .35s ease}
  .cursor-spotlight.is-active{opacity:1}
  main,.landing-footer{position:relative;z-index:1}

  /* Custom pointer: the center dot is direct while the outline eases toward it. */
  .custom-cursor{position:fixed;top:0;left:0;z-index:9999;pointer-events:none;opacity:0;will-change:transform;transform:translate3d(-100px,-100px,0) translate(-50%,-50%);transition:opacity .2s ease}
  .cursor-enhanced,.cursor-enhanced *{cursor:none!important}
  .cursor-enhanced .custom-cursor{opacity:1}
  .cursor-enhanced .cursor-ripple,.cursor-enhanced .cursor-trail-dot{opacity:0}
  .cursor-enhanced .cursor-ripple.is-active{opacity:1}
  .cursor-dot{width:7px;height:7px;border-radius:50%;background:#ffd15a;box-shadow:0 0 15px #ffc94a82;mix-blend-mode:difference}
  .cursor-ring{display:grid;place-items:center;width:38px;height:38px;border:1px solid #f8fbffb8;border-radius:50%;background:#102b4e12;box-shadow:0 0 0 1px #102b4e10;transition:width .24s cubic-bezier(.16,1,.3,1),height .24s cubic-bezier(.16,1,.3,1),border-color .24s ease,background-color .24s ease,border-radius .24s ease,scale .24s ease,opacity .2s ease;animation:cursor-breathe 2.8s ease-in-out infinite}
  .cursor-ring::before{content:"";position:absolute;inset:-4px;border:1px dashed #f8fbff85;border-radius:50%;pointer-events:none;animation:cursor-orbit 12s linear infinite}
  .cursor-state-icon{display:none;pointer-events:none}
  .cursor-ring.is-interactive{width:43px;height:43px;border:1px solid #ffc94a;background:#ffc94a20;border-radius:50%;animation:none}
  .cursor-ring.is-interactive::before{inset:-4px;border-color:#ffc94a75;animation-duration:8s}
  .cursor-ring.is-interactive .cursor-state-icon{display:block;color:#ffe292;font:700 14px/1 "Manrope",sans-serif}
  .cursor-ring.is-interactive,.cursor-ring.is-loading,.cursor-ring.is-disabled{transform:translate3d(var(--cursor-x,-100px),var(--cursor-y,-100px),0) translate(-50%,-50%)}
  .cursor-ring.is-loading{width:34px;height:34px;border:1px solid #ffffff55;background:#102b4e55;animation:none}
  .cursor-ring.is-loading::before{inset:2px;border:2px solid #ffffff45;border-top-color:#ffc94a;border-radius:50%;animation:cursor-orbit .72s linear infinite}
  .cursor-ring.is-loading::after{content:"";position:absolute;inset:7px;border:1px solid #ffffff30;border-bottom-color:#ffc94a;border-radius:50%;animation:cursor-counter-orbit 1.05s linear infinite}
  .cursor-ring.is-disabled{width:34px;height:34px;border-color:#ee7777;background:#ee777724;animation:none}
  .cursor-ring.is-disabled::before{display:none}
  .cursor-ring.is-disabled .cursor-state-icon{display:block;color:#ff9999;font:600 17px/1 "Manrope",sans-serif}
  .cursor-dot.is-pressed{animation:cursor-dot-bounce .38s cubic-bezier(.2,.8,.25,1.2)}
  .cursor-ripple{position:fixed;top:-100px;left:-100px;z-index:9998;width:22px;height:22px;border:0;border-radius:50%;opacity:0;transform:translate(-50%,-50%)}
  .cursor-ripple.is-active{opacity:1}
  .cursor-ripple::before{content:"";position:absolute;inset:0;border:1px solid #ffc94a;border-radius:50%;animation:cursor-ripple-wave .62s ease-out forwards}
  .cursor-trail-dot{z-index:9997;width:5px;height:5px;border-radius:50%;background:#ffc94a;box-shadow:0 0 9px #ffc94a99;opacity:0;transform:translate3d(var(--trail-x,-100px),var(--trail-y,-100px),0) translate(-50%,-50%)}
  .cursor-trail-dot.is-active{animation:cursor-trail-fade .42s ease-out forwards}
  @keyframes cursor-breathe{0%,100%{box-shadow:0 0 0 0 #ffc94a00}50%{box-shadow:0 0 0 5px #ffc94a15}}
  @keyframes cursor-orbit{to{transform:rotate(360deg)}}
  @keyframes cursor-counter-orbit{to{transform:rotate(-360deg)}}
  @keyframes cursor-ripple-wave{0%{transform:scale(.45);opacity:.85}100%{transform:scale(2.8);opacity:0}}
  @keyframes cursor-trail-fade{0%{opacity:.58;transform:translate3d(var(--trail-x),var(--trail-y),0) translate(-50%,-50%) scale(1)}100%{opacity:0;transform:translate3d(var(--trail-x),var(--trail-y),0) translate(-50%,-50%) scale(.12)}}
  @keyframes cursor-dot-bounce{0%{transform:translate3d(var(--cursor-x),var(--cursor-y),0) translate(-50%,-50%) scale(1)}40%{transform:translate3d(var(--cursor-x),var(--cursor-y),0) translate(-50%,-50%) scale(.55)}75%{transform:translate3d(var(--cursor-x),var(--cursor-y),0) translate(-50%,-50%) scale(1.2)}100%{transform:translate3d(var(--cursor-x),var(--cursor-y),0) translate(-50%,-50%) scale(1)}}
  /* Magnetic targets use the independent translate property so existing transforms survive. */
  .magnetic{translate:var(--magnetic-x,0px) var(--magnetic-y,0px);transition:translate .24s cubic-bezier(.16,1,.3,1)}
  .magnetic.is-magnetic-active{transition:translate .07s linear}
  @media(hover:none) and (pointer:coarse){.cursor-spotlight,.custom-cursor{display:none!important}html,html *{cursor:auto!important}.magnetic{translate:none!important}html.cursor-enhanced.cursor-mouse-active,html.cursor-enhanced.cursor-mouse-active *{cursor:none!important}html.cursor-enhanced.cursor-mouse-active .custom-cursor,html.cursor-enhanced.cursor-mouse-active .cursor-spotlight{display:block!important}}
  @media(prefers-reduced-motion:reduce){.cursor-spotlight,.cursor-ripple,.cursor-trail-dot{display:none!important}.cursor-ring,.cursor-ring::before,.cursor-ring::after,.cursor-dot{animation:none!important;transition:none!important}.magnetic{translate:none!important;transition:none!important}}

  /* Editorial typography and stronger contrast keep product details readable. */
  body{font-family:"Manrope",Arial,sans-serif}
  body,body *{-webkit-user-select:none;user-select:none}
  .landing-header .brand,.hero-copy h1,.section-title h2,.featured-copy h2,.showcase-card h3,.process-title h2,.timeline-copy h3,.process-aside h3,.application-intro h2{font-family:"Sora","Manrope",sans-serif}
  .hero-copy .lead{color:#d5e1ee;font-size:16px;line-height:1.85}
  .section-title p{color:#40566e;font-size:15px;line-height:1.8}
  .featured-copy p{color:#354c65;font-size:14px;line-height:1.8}
  .showcase-heading span{color:#536b83;font-size:10px;font-weight:700}
  .showcase-card h3{font-size:21px;letter-spacing:-.04em}
  .showcase-card p{color:#344b63;font-size:13px;line-height:1.8}
  .showcase-tags span{color:#304d68;font-size:10px}
  .process-intro{color:#d1deec;font-size:14px;line-height:1.85}
  .timeline-meta{color:#b7c8da;font-size:10px}
  .timeline-copy h3{font-size:18px}
  .timeline-copy p{color:#d3dfeb;font-size:13px;line-height:1.85}
  .process-aside>p{color:#294761;font-size:15px;line-height:1.8}
  .process-aside ul{font-size:14px}
  .application-intro>p{color:#465d74;font-size:15px;line-height:1.85}
  .application-card .field label:not(.upload-zone),.proposal-items-heading label{color:#1c3653;font-size:13px}
  .application-card .field input,.application-card .field textarea,.application-card .field select{color:#19334f;font-size:14px}
  .application-card input,.application-card textarea,.application-card select,.application-card [contenteditable="true"]{-webkit-user-select:text!important;user-select:text!important}
  .application-card .field small,.upload-hint{color:#5d7187;font-size:11px!important}
  .proposal-item-fields label{color:#38536d;font-size:12px}
  .proposal-item-fields input,.proposal-item-fields textarea{font-size:13px}
  .upload-title{color:#203c5a;font-size:12px}.upload-subtitle{color:#566d84;font-size:11px}.upload-filename{color:#526981;font-size:11px}
  .error,.form-alert{font-size:12px}.privacy-note{color:#5a7086;font-size:10px}
  .button{font-family:"Manrope",Arial,sans-serif;font-size:13px}

  /* Every desktop pointer is custom; coarse pointers restore native behavior below. */
  @media(pointer:fine){html.cursor-enhanced,html.cursor-enhanced *{cursor:none!important}}
  .cursor-ring{transform:translate3d(var(--cursor-x,-100px),var(--cursor-y,-100px),0) translate(-50%,-50%) rotate(var(--cursor-angle,0deg)) scale(var(--cursor-stretch,1),var(--cursor-squish,1))}
  .cursor-dot{transform:translate3d(var(--cursor-x,-100px),var(--cursor-y,-100px),0) translate(-50%,-50%)}
  .cursor-ring.is-loading~.cursor-dot,.cursor-ring.is-disabled~.cursor-dot,.cursor-ring.is-interactive~.cursor-dot{opacity:0}
  .cursor-ripple.is-active{display:block}

  @media(max-width:760px){.showcase-card p{font-size:13px}.timeline-copy p{font-size:12px}}
  @media(max-width:540px){.hero-copy .lead{font-size:14px}.hero-proof{font-size:10px}.eyebrow{font-size:11px}.featured-copy p{font-size:13px}.feature-points span{font-size:10px}.showcase-card p{font-size:12px}.timeline-copy p{font-size:12px}.timeline-copy h3{font-size:16px}.application-intro>p{font-size:14px}.application-card .field input,.application-card .field textarea,.application-card .field select{font-size:14px}}
  @media(prefers-reduced-motion:reduce){.cursor-ring,.cursor-ring::before,.cursor-ring::after,.cursor-dot,.cursor-ripple::before{animation:none!important}}

  /* Scroll cues, editorial product cards, and a guided proposal form. */
  .landing-scroll-progress{position:fixed;inset:0 0 auto;z-index:10010;height:3px;overflow:hidden;pointer-events:none;background:#ffffff24}
  .landing-scroll-progress span{display:block;width:100%;height:100%;transform:scaleX(0);transform-origin:left center;background:linear-gradient(90deg,#44a3e8 0%,#7bd4c0 52%,#ffc94a 100%);box-shadow:0 0 12px #70c9de88;will-change:transform}
  .section-title p{max-width:490px;padding-left:20px;border-left:2px solid #e6b53f;color:#3e536b;font-size:16px;line-height:1.9;text-wrap:pretty}
  .section-summary-label{display:block;margin-bottom:11px;color:#1d5b9d;font-size:10px;font-weight:900;letter-spacing:.14em}
  .showcase-card{isolation:isolate;overflow:hidden;background:linear-gradient(155deg,#fff 0%,#fff 68%,#f7faf8 100%)}
  .showcase-card-blue{background:linear-gradient(155deg,#f0f6fb 0%,#eaf1f6 70%,#e3edf4 100%)}
  .showcase-heading span{color:#48647f;font-size:10px;font-weight:800;letter-spacing:.14em}
  .showcase-card h3{font-family:"Sora","Manrope",sans-serif;font-size:clamp(20px,1.45vw,25px);letter-spacing:-.055em}
  .showcase-photo{position:relative;overflow:hidden;box-shadow:0 12px 24px #18354e12}
  .showcase-photo img{transition:transform .7s cubic-bezier(.16,1,.3,1),filter .7s ease}
  .showcase-photo-placeholder{display:grid;width:100%;height:100%;place-items:center;background:radial-gradient(circle at 50% 38%,#ffffffb8,transparent 25%),linear-gradient(145deg,#dceaf1,#edf2ec 58%,#f9e9bb);color:#1b5687;font:800 clamp(32px,5vw,58px)/1 "Sora","Manrope",sans-serif;letter-spacing:-.08em}
  .showcase-empty{grid-column:1/-1;display:grid;justify-items:center;gap:12px;padding:35px;border:1px dashed #b7cad9;border-radius:16px;background:#ffffffa6;color:#526b87;text-align:center}.showcase-empty p{margin:0;line-height:1.7}
  .proposal-period-status{display:grid;grid-template-columns:48px minmax(0,1fr);align-items:center;gap:13px;margin-top:25px;padding:16px 18px;border:1px solid #d4e1ea;border-radius:16px;background:linear-gradient(120deg,#fff 0%,#f5f9fc 100%);box-shadow:0 10px 28px #173b5c0c;color:#183d5d;font-size:12px;line-height:1.6}.proposal-period-icon{display:grid;width:46px;height:46px;place-items:center;border:1px solid #dce8f0;border-radius:14px;background:#eaf2f8;color:#245e8c}.proposal-period-icon .icon{width:23px;height:23px}.proposal-period-copy{display:grid;gap:2px;min-width:0}.proposal-period-label{color:#57738a;font-size:9px;font-weight:900;letter-spacing:.13em}.proposal-period-copy strong{font-size:14px;line-height:1.45;color:#183d5d}.proposal-period-detail{color:#5e7283;font-size:12px;line-height:1.55}.proposal-period-status.is-open{border-color:#b7dec9;background:linear-gradient(120deg,#f4fbf6,#e9f7ef);color:#245d3b}.proposal-period-status.is-open .proposal-period-icon{border-color:#c4e4d1;background:#dff2e6;color:#187746}.proposal-period-status.is-open .proposal-period-label,.proposal-period-status.is-open .proposal-period-copy strong{color:#17633d}.proposal-period-status.is-open .proposal-period-detail{color:#4c6c59}.proposal-period-status.is-scheduled{border-color:#f0d2a8;background:linear-gradient(120deg,#fffaf1,#fff3df)}.proposal-period-status.is-scheduled .proposal-period-icon{border-color:#f3ddb7;background:#fff0d1;color:#9b6710}.proposal-period-status.is-scheduled .proposal-period-label,.proposal-period-status.is-scheduled .proposal-period-copy strong{color:#80551b}.proposal-period-status.is-full{border-color:#f0c8c3;background:linear-gradient(120deg,#fff7f5,#ffedeb)}.proposal-period-status.is-full .proposal-period-icon{border-color:#f0d2ce;background:#ffe3df;color:#ad4034}.proposal-period-status.is-full .proposal-period-label,.proposal-period-status.is-full .proposal-period-copy strong{color:#943b32}.proposal-period-status.is-ended,.proposal-period-status.is-closed{border-color:#d6dfe7;background:linear-gradient(120deg,#f8fafc,#eef3f7)}.proposal-period-status.is-ended .proposal-period-icon,.proposal-period-status.is-closed .proposal-period-icon,.proposal-period-status.is-unconfigured .proposal-period-icon{background:#e7eef4;color:#45677f}.proposal-period-status.is-ended .proposal-period-label,.proposal-period-status.is-closed .proposal-period-label,.proposal-period-status.is-unconfigured .proposal-period-label{color:#60798d}.proposal-period-status.is-unconfigured{border-color:#d3e2ef;background:linear-gradient(120deg,#f7fbff,#edf5fb)}
  @media(max-width:540px){.proposal-period-status{grid-template-columns:40px minmax(0,1fr);gap:10px;padding:13px}.proposal-period-icon{width:40px;height:40px;border-radius:12px}.proposal-period-copy strong{font-size:13px}.proposal-period-detail{font-size:11px}}
  .showcase-card:hover .showcase-photo img{transform:scale(1.035);filter:saturate(1.04)}
  .showcase-card p{min-height:104px;margin:17px 2px;color:#304a64;font-size:14px;line-height:1.9;letter-spacing:.005em}
  .showcase-tags{padding-top:13px}
  .showcase-tags span{padding:8px 12px;border-color:#d9e2e5;background:#f3f6f4;color:#284a68;font-size:10px;letter-spacing:.01em}
  .showcase-card:hover{border-color:#8db1d0;box-shadow:0 28px 52px #102d481f}
  .showcase-grid:active .showcase-card{transition-duration:.16s}
  .process-section{isolation:isolate}
  .process-section::after{content:"";position:absolute;top:11%;right:-178px;width:390px;height:390px;border:1px solid #a6d2f22b;border-radius:50%;box-shadow:0 0 0 28px #a6d2f20b,0 0 0 68px #a6d2f207;pointer-events:none;animation:process-orbit 18s ease-in-out infinite alternate}
  .process-layout{position:relative;z-index:1}
  .process-title h2{font-family:"Sora","Manrope",sans-serif;letter-spacing:-.065em}
  .process-intro{max-width:710px;margin:0 0 28px;padding-left:16px;border-left:2px solid #ffc94a;color:#d6e2ef;font-size:15px;line-height:1.9}
  .timeline{gap:18px}
  .timeline::before{background:linear-gradient(180deg,#ffc94a 0%,#59a5d5 52%,#a7c5df 100%);box-shadow:0 0 15px #71a9d04a}
  .timeline-card{border-radius:20px;background:linear-gradient(112deg,#173b5c 0%,#102b49 72%,#102641 100%);box-shadow:0 18px 38px #03142545}
  .timeline-card:nth-child(2){border-left-color:#ffc94a}
  .timeline-card:nth-child(3){border-left-color:#72b9df}
  .timeline-marker{transition:transform .3s cubic-bezier(.2,.8,.2,1),box-shadow .3s ease}
  .timeline-card:hover .timeline-marker{transform:rotate(-6deg) scale(1.06);box-shadow:0 0 0 4px #83b9df25,0 9px 20px #03142566}
  .timeline-copy h3{font-family:"Sora","Manrope",sans-serif;font-size:20px;letter-spacing:-.04em}
  .timeline-copy p{max-width:920px;color:#d6e2ed;font-size:14px;line-height:1.9}
  .timeline-meta{font-size:10px;letter-spacing:.14em}
  .process-aside{border:1px solid #ffe09a;background:linear-gradient(145deg,#ffe39a 0%,#f5cd62 55%,#e9b94a 100%);box-shadow:0 28px 68px #020f1e4a}
  .process-aside::after{content:"";position:absolute;right:-76px;top:-82px;width:190px;height:190px;border:1px solid #173e6322;border-radius:50%;box-shadow:0 0 0 18px #173e6308,0 0 0 42px #173e6306;pointer-events:none}
  .aside-kicker{display:inline-flex;padding:7px 10px;border:1px solid #173e6333;border-radius:999px;background:#ffffff32;letter-spacing:.15em}
  .process-aside h3{position:relative;font-family:"Sora","Manrope",sans-serif;font-size:clamp(24px,2.1vw,31px);letter-spacing:-.055em}
  .process-aside>p{color:#294761;font-size:15px;line-height:1.9}
  .process-aside ul{gap:13px;color:#243f5a;font-size:14px}
  .aside-link{position:relative;z-index:1;border-color:#173e6355;background:#ffffff24;transition:transform .24s ease,background .24s ease,box-shadow .24s ease}
  .aside-link:hover{transform:translateY(-2px);background:#ffffff5c;box-shadow:0 10px 22px #704d1020}
  .application-section{overflow:hidden;background:radial-gradient(ellipse at 10% 15%,#ffffff 0,transparent 36%),linear-gradient(145deg,#e9eeea 0%,#f3f5f1 53%,#e6edf0 100%)}
  .application-section::before{content:"";position:absolute;left:-150px;bottom:5%;width:360px;height:360px;border:1px solid #2469b315;border-radius:50%;box-shadow:0 0 0 34px #2469b308,0 0 0 78px #2469b305;pointer-events:none}
  .application-layout{position:relative;z-index:1;gap:clamp(34px,5vw,82px)}
  .application-intro{padding-top:25px}
  .application-intro .eyebrow{border:1px solid #1d5b9d17;background:#e1edfa;color:#1b5b9b}
  .application-intro h2{font-family:"Sora","Manrope",sans-serif;letter-spacing:-.07em}
  .application-intro>p{max-width:470px;color:#40566e;font-size:16px;line-height:1.9}
  .application-quickfacts{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:9px;max-width:490px;margin-top:28px}
  .application-quickfacts>div{display:grid;gap:5px;padding:12px 11px;border:1px solid #d5e0df;border-radius:12px;background:#ffffff96;box-shadow:0 8px 18px #16385808}
  .application-quickfacts strong{color:#1d5b9d;font:800 15px/1 "Sora","Manrope",sans-serif;letter-spacing:-.04em}
  .application-quickfacts span{color:#60758a;font-size:9px;font-weight:800;letter-spacing:.04em}
  .application-contact{max-width:440px;color:#48627d;font-size:10px}
  .application-card{position:relative;overflow:hidden;padding:clamp(22px,3vw,40px);border:1px solid #d2dddf;border-radius:24px;background:linear-gradient(155deg,#fff 0%,#fff 63%,#f6faf8 100%);box-shadow:0 28px 72px #0d2b4820}
  .application-card::before{content:"";position:absolute;inset:0 0 auto;height:4px;background:linear-gradient(90deg,#1d5b9d 0%,#55a2cb 52%,#ffc94a 100%)}
  .proposal-wizard{display:none}
  .proposal-form.is-wizard-ready .proposal-wizard{display:grid;gap:16px;margin:0 0 27px;padding:20px 21px;border:1px solid #dbe5e8;border-radius:17px;background:linear-gradient(120deg,#f4f8fa 0%,#f8faf8 100%)}
  .proposal-wizard-heading{display:flex;align-items:end;justify-content:space-between;gap:14px}
  .proposal-form-kicker{color:#1d5b9d;font-size:9px;font-weight:900;letter-spacing:.16em}
  .proposal-wizard-heading h3{margin:5px 0 0;color:#102b49;font:700 21px/1.25 "Sora","Manrope",sans-serif;letter-spacing:-.045em}
  .proposal-step-count{color:#71839a;font-size:9px;font-weight:900;letter-spacing:.12em;white-space:nowrap}
  .proposal-step-nav{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}
  .proposal-step-nav button{display:flex;align-items:center;gap:9px;min-width:0;padding:10px 11px;border:1px solid #d8e2e7;border-radius:11px;background:#fff;color:#61768b;text-align:left;font:700 11px/1.3 "Manrope",sans-serif;transition:border-color .2s ease,color .2s ease,background .2s ease,transform .2s ease}
  .proposal-step-nav button span{display:grid;place-items:center;flex:none;width:26px;height:26px;border-radius:50%;background:#edf2f5;color:#61768b;font-size:9px}
  .proposal-step-nav button.is-current{border-color:#1d5b9d;background:#edf5fb;color:#173e63;box-shadow:0 5px 14px #1d5b9d12}
  .proposal-step-nav button.is-current span{background:#1d5b9d;color:#fff}
  .proposal-step-nav button:not(:disabled):hover{transform:translateY(-1px);border-color:#8db1d0}
  .proposal-step-nav button:disabled{opacity:.56}
  .proposal-completion-track{height:5px;overflow:hidden;border-radius:999px;background:#dfe8eb}
  .proposal-completion-track span{display:block;width:0;height:100%;border-radius:inherit;background:linear-gradient(90deg,#1d5b9d,#53b6a4 70%,#ffc94a);transition:width .35s cubic-bezier(.16,1,.3,1)}
  .proposal-completion-copy{margin:-9px 0 0;color:#5a7085;font-size:10px;font-weight:700}
  .proposal-step-pane{padding:3px 0 0}
  .proposal-form.is-wizard-ready .proposal-step-pane:not(.is-current){display:none}
  .proposal-form.is-wizard-ready .proposal-step-pane.is-current{animation:proposal-step-enter .35s cubic-bezier(.16,1,.3,1) both}
  .proposal-step-heading{display:flex;align-items:center;gap:14px;margin:0 0 20px;padding-bottom:17px;border-bottom:1px solid #e6ecee}
  .proposal-step-heading>span{display:grid;place-items:center;flex:none;width:42px;height:42px;border:1px solid #a8c6dc;border-radius:14px;background:#e9f2f8;color:#1d5b9d;font:800 13px/1 "Sora","Manrope",sans-serif;box-shadow:0 6px 15px #1d5b9d12}
  .proposal-step-heading h4{margin:0;color:#173653;font:700 17px/1.3 "Sora","Manrope",sans-serif;letter-spacing:-.03em}
  .proposal-step-heading p{margin:4px 0 0;color:#61758a;font-size:12px;line-height:1.65}
  .application-form-grid{gap:18px 16px}
  .application-card .field label:not(.upload-zone),.proposal-items-heading label{font-size:14px}
  .application-card .field input,.application-card .field textarea,.application-card .field select{min-height:51px;padding:13px 15px;border-radius:12px;background:#f8fafb;color:#183653;font-size:14px}
  .application-card .field textarea{min-height:138px;line-height:1.75}
  .application-card .field input:focus,.application-card .field textarea:focus,.application-card .field select:focus{border-color:#3281bc;box-shadow:0 0 0 4px #3281bc20;background:#fff}
  .proposal-character-count{display:flex;justify-content:space-between;gap:12px;color:#63788d;font-size:10px}
  .proposal-character-count span:last-child{flex:none;color:#1d5b9d;font-variant-numeric:tabular-nums;font-weight:800}
  .proposal-step-actions{display:none;align-items:center;justify-content:space-between;gap:12px;margin:23px 0 0;padding-top:16px;border-top:1px solid #e5ecee}
  .proposal-form.is-wizard-ready .proposal-step-actions{display:flex}
  .proposal-step-actions>span{color:#75879a;font-size:10px;font-weight:800;letter-spacing:.05em}
  .proposal-step-back,.proposal-step-next{display:inline-flex;align-items:center;justify-content:center;gap:9px;min-height:43px;padding:0 15px;border:1px solid #d4e0e7;border-radius:11px;background:#fff;color:#284b6c;font:800 11px "Manrope",sans-serif;transition:transform .2s ease,border-color .2s ease,background .2s ease,box-shadow .2s ease}
  .proposal-step-next{border-color:#184c78;background:#174c78;color:#fff;box-shadow:0 9px 18px #174c7824}
  .proposal-step-back:hover,.proposal-step-next:hover{transform:translateY(-2px);box-shadow:0 12px 22px #17385818}
  .proposal-step-next:hover{background:#21679e}
  .proposal-step-back span,.proposal-step-next span{font-size:15px}
  .proposal-items-heading{margin-bottom:14px}
  .proposal-items-heading small{color:#63788d;font-size:11px;line-height:1.6}
  .proposal-item-add{padding:10px 13px;border-color:#c7d8e3;border-radius:10px;background:#edf5fa;color:#1d5b8d;font-size:11px;transition:transform .2s ease,background .2s ease}
  .proposal-item-add:hover{transform:translateY(-1px);background:#e2eff7}
  .proposal-item-entry{padding:15px;border-color:#d8e3e8;border-radius:14px;background:linear-gradient(145deg,#fbfcfc,#f4f8f8);box-shadow:0 6px 16px #16344e08}
  .proposal-item-fields{grid-template-columns:minmax(0,1fr) 170px;gap:13px}
  .proposal-item-fields label{color:#35536e;font-size:12px}
  .proposal-item-fields input,.proposal-item-fields textarea{min-height:45px;padding:11px 12px;border-color:#d7e2e8;border-radius:10px;font-size:13px}
  .proposal-item-fields textarea{min-height:75px;line-height:1.6}
  .proposal-item-remove{margin-top:22px;padding:8px 9px;border:1px solid #ead5d2;border-radius:9px;background:#fff8f7;color:#a23d36;font-size:10px;transition:background .2s ease,transform .2s ease}
  .proposal-item-remove:hover{transform:translateY(-1px);background:#ffefed}
  .proposal-item-total{margin-top:14px;padding:14px 16px;border:1px solid #d4e3e7;border-radius:12px;background:linear-gradient(100deg,#edf5f7,#f4f8f6);color:#46627b;font-size:12px}
  .proposal-item-total strong{color:#174f7f;font-size:17px;font-variant-numeric:tabular-nums}
  .upload-zone{min-height:165px;border-color:#aebfcd;border-radius:16px;background:linear-gradient(145deg,#f8fbfc,#f0f5f7);gap:10px}
  .upload-icon{border-radius:15px;background:#fff;color:#1d5b9d;box-shadow:0 8px 18px #17385812}
  .upload-title{color:#193c5c;font-size:13px}
  .upload-subtitle,.upload-filename{font-size:11px}
  .upload-hint{font-size:12px!important;line-height:1.65}
  .submit-proposal{min-height:62px;margin-top:18px;padding-left:22px;border-radius:14px;background:linear-gradient(100deg,#174c78,#21679e);font-size:12px;box-shadow:0 15px 30px #154f8c2e}
  .submit-proposal:hover{transform:translateY(-2px);box-shadow:0 20px 36px #154f8c39}
  .submit-proposal:disabled{opacity:.58;cursor:not-allowed;transform:none;box-shadow:none}
  .privacy-note{font-size:10px;line-height:1.6}
  [data-reveal]{transition-delay:var(--reveal-delay,0ms)}
  @keyframes proposal-step-enter{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
  @keyframes process-orbit{from{transform:translate3d(0,0,0) rotate(-10deg)}to{transform:translate3d(-24px,22px,0) rotate(12deg)}}
  @media(max-width:760px){.application-intro{position:relative;top:auto}.proposal-item-fields{grid-template-columns:minmax(0,1fr) 140px}.timeline-copy h3{font-size:18px}}
  @media(max-width:540px){.proposal-form.is-wizard-ready .proposal-wizard{padding:15px;gap:13px}.proposal-wizard-heading{align-items:start;flex-direction:column}.proposal-step-nav{gap:6px}.proposal-step-nav button{justify-content:center;gap:6px;padding:8px 5px;font-size:9px}.proposal-step-nav button span{width:21px;height:21px;font-size:8px}.proposal-step-heading{align-items:start;gap:10px}.proposal-step-heading>span{width:36px;height:36px;border-radius:12px}.proposal-step-heading h4{font-size:15px}.proposal-step-heading p{font-size:11px}.proposal-form.is-wizard-ready .proposal-step-actions{display:grid;grid-template-columns:1fr 1fr}.proposal-step-actions>span{grid-column:1/-1;grid-row:1}.proposal-step-back,.proposal-step-next{width:100%;padding:0 9px;font-size:10px}.proposal-step-actions>span{text-align:center}.proposal-character-count{align-items:start;flex-direction:column;gap:4px}.proposal-item-fields{grid-template-columns:1fr}.proposal-item-description{grid-column:auto}.proposal-item-entry{grid-template-columns:1fr}.proposal-item-remove{justify-self:end;margin:0}.proposal-item-total{align-items:start;flex-direction:column;gap:5px}.showcase-card p{min-height:0;font-size:13px}.section-title p{font-size:14px}}
  @media(prefers-reduced-motion:reduce){.landing-scroll-progress span{transition:none}.process-section::after{animation:none}.showcase-photo img,.timeline-marker,.proposal-step-back,.proposal-step-next,.proposal-step-nav button{transition:none}.proposal-form.is-wizard-ready .proposal-step-pane.is-current{animation:none}[data-reveal]{transition-delay:0ms!important}}

  /* Ambient light and fine motion add depth while keeping the product text clear. */
  .hero-public::after{content:"";position:absolute;z-index:-1;top:-12%;right:4%;width:min(58vw,780px);aspect-ratio:1;border-radius:50%;background:radial-gradient(circle,#58a9dc24 0%,#2f76ad12 34%,transparent 70%);filter:blur(10px);pointer-events:none;animation:hero-light-drift 16s ease-in-out infinite alternate}
  .hero-decoration{animation:hero-orbit-drift 72s linear infinite}
  .products-section{background:radial-gradient(ellipse at 4% 8%,#dcecf44a 0%,transparent 34%),radial-gradient(ellipse at 92% 78%,#f6d98621 0%,transparent 35%),linear-gradient(145deg,#f4f6f1 0%,#f0f4f2 54%,#eaf0f2 100%)}
  .products-section::after{content:"";position:absolute;z-index:-1;left:-190px;bottom:-240px;width:520px;height:520px;border:1px solid #4386ae14;border-radius:50%;box-shadow:0 0 0 28px #4386ae08,0 0 0 68px #4386ae05;pointer-events:none;animation:process-orbit 24s ease-in-out infinite alternate}
  .showcase-card{box-shadow:0 18px 38px #152f4510,0 2px 0 #ffffffb8 inset}
  .showcase-card:hover{box-shadow:0 28px 52px #102d4820,0 2px 0 #ffffffd9 inset}
  .showcase-grid .showcase-card{transition:transform .34s cubic-bezier(.16,1,.3,1),box-shadow .34s ease,border-color .28s ease,opacity .28s ease,filter .28s ease}
  .showcase-grid.has-active-card .showcase-card:not(.is-cursor-near){opacity:.64;filter:saturate(.82);transform:scale(.992)}
  .showcase-grid.has-active-card .showcase-card.is-cursor-near{z-index:2;opacity:1;filter:saturate(1.05);transform:translateY(-8px) scale(1.012);border-color:#e4b72f;box-shadow:0 27px 58px #102d4833,0 0 0 3px #e4b72f28}
  .application-card{box-shadow:0 30px 78px #0d2b4824,0 2px 0 #ffffffd9 inset}
  main a[href]:hover,main button:not(:disabled):hover{transform:translateY(-2px)}
  main a[href]:focus-visible,main button:focus-visible{outline:3px solid #ffc94a;outline-offset:3px}
  main [data-reveal].is-visible.button:hover{transform:translateY(-2px)}
  .landing-header .brand,.footer-brand{cursor:default}
  @keyframes hero-light-drift{from{transform:translate3d(0,0,0) scale(.94)}to{transform:translate3d(-36px,28px,0) scale(1.06)}}
  @keyframes hero-orbit-drift{to{transform:rotate(360deg)}}
  @media(max-width:920px){.hero-grid{grid-template-columns:minmax(0,1fr);gap:34px}.hero-copy{max-width:760px}.featured-product{width:min(100%,760px);margin-inline:auto}}
  @media(max-width:760px){.hero-public::after{right:-28%;top:0;width:100vw}.hero-decoration{right:-190px}.products-section::after{left:-300px;bottom:-300px}.showcase-grid.has-active-card .showcase-card:not(.is-cursor-near){opacity:1;filter:none;transform:none}.showcase-grid.has-active-card .showcase-card.is-cursor-near{transform:none;box-shadow:0 18px 38px #152f4510,0 2px 0 #ffffffb8 inset}}
  @media(prefers-reduced-motion:reduce){.hero-public::after,.hero-decoration,.products-section::after,.showcase-grid .showcase-card{animation:none;transition:none}}
</style>
