<style>
  :root{--navy:#102b4e;--blue:#15559a;--blue2:#2469b3;--yellow:#ffc329;--muted:#65758b;--line:#dfe8f2;--paper:#f5f8fc;--white:#fff;--radius:24px}
  body{font-family:"Plus Jakarta Sans",Inter,Arial,sans-serif;color:var(--navy);background:#fff;overflow-x:hidden}
  .wrap{width:min(1200px,calc(100% - 64px))}
  .landing-header{height:84px;position:absolute;inset:0 0 auto;z-index:5;background:transparent}
  .landing-header-inner{height:100%;display:flex;align-items:center;justify-content:space-between}
  .landing-header .brand{gap:12px;color:var(--blue);font-size:17px;line-height:1.08;letter-spacing:-.03em}
  .landing-header .brand img{width:50px;height:50px;object-fit:contain}
  .header-note{display:flex;align-items:center;gap:9px;color:#708198;font-size:11px;font-weight:800;letter-spacing:.12em;text-transform:uppercase}
  .live-dot,.featured-status span{width:8px;height:8px;border-radius:50%;background:#34ca8a;box-shadow:0 0 0 4px #34ca8a22}
  .hero-public{position:relative;isolation:isolate;min-height:760px;padding:142px 0 90px;margin:0;overflow:hidden;background:linear-gradient(120deg,#f9fbfe 0%,#f5f8fc 59%,#eaf2fb 100%)}
  .hero-grid{grid-template-columns:1.06fr .94fr;gap:68px;align-items:center;position:relative;z-index:1}
  .hero-copy{max-width:630px}
  .eyebrow{padding:7px 13px;background:#e6f0ff;color:var(--blue);font-size:10px;letter-spacing:.11em}
  .hero-copy h1{font-size:clamp(52px,6.1vw,78px);line-height:.99;letter-spacing:-.075em;margin:21px 0 20px;font-weight:800;color:var(--navy)}
  .hero-copy h1 span,.section-title h2 span,.application-intro h2 span{color:var(--blue)}
  .hero-copy .lead{max-width:600px;color:#586a81;font-size:15px;line-height:1.86}
  .hero-actions{display:flex;gap:12px;flex-wrap:wrap;margin:26px 0 24px}
  .button{min-height:52px;padding:14px 21px;border-radius:13px;font-size:12px;transition:transform .2s ease,box-shadow .2s ease,background .2s ease}
  .button:hover{transform:translateY(-2px);box-shadow:0 12px 25px #183d6519}
  .button-yellow{background:var(--yellow);color:var(--navy);box-shadow:0 12px 24px #ffbf2234}
  .button-white{background:#fff;border:1px solid #cfdeed;color:#364e6b}
  .hero-proof{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-top:35px;color:#718198;font-size:10px;font-weight:700}
  .hero-proof span{display:flex;align-items:center;gap:7px}.hero-proof b{color:var(--blue);font-size:11px}.hero-proof i{width:4px;height:4px;border-radius:50%;background:#f4b919}
  .featured-product{position:relative;z-index:2;padding:18px;background:#fff;border:1px solid #e1e9f2;border-radius:25px;box-shadow:0 28px 75px #17385818;transform:rotate(.5deg)}
  .featured-top{height:38px;display:flex;align-items:center;justify-content:space-between;padding:0 2px 12px}
  .featured-brand{display:flex;align-items:center;gap:8px;color:var(--blue);font-size:10px;font-weight:800;letter-spacing:.07em}
  .featured-brand img{width:34px;height:34px;object-fit:contain}
  .featured-status{display:flex;align-items:center;gap:8px;color:#8493a8;font-size:8px;font-weight:800;letter-spacing:.09em}
  .featured-status span{width:6px;height:6px}
  .featured-photo{position:relative;height:322px;border-radius:17px;overflow:hidden;display:grid;place-items:center;background:linear-gradient(145deg,#dce7f3,#f4f7fb)}
  .featured-photo img{width:100%;height:100%;object-fit:contain;object-position:center 48%;mix-blend-mode:multiply}
  .featured-photo-label{position:absolute;left:15px;bottom:15px;padding:7px 10px;border-radius:6px;background:var(--yellow);color:var(--navy);font-size:9px;font-weight:900;letter-spacing:.08em}
  .featured-index{position:absolute;right:15px;bottom:17px;color:#fff;background:#102b4ecc;padding:6px 9px;border-radius:6px;font-size:9px;font-weight:800}
  .featured-copy{display:grid;grid-template-columns:.8fr 1.2fr;gap:18px;align-items:start;padding:20px 5px 15px}
  .featured-copy .eyebrow{padding:0;background:transparent;color:#9b7415;font-size:8px}
  .featured-copy h2{font-size:27px;line-height:1;margin:7px 0 0;letter-spacing:-.05em}
  .featured-copy p{margin:0;color:#65758b;font-size:10px;line-height:1.75}
  .feature-points{display:grid;grid-template-columns:repeat(3,1fr);gap:7px;padding:13px 3px 2px;border-top:1px solid #edf1f6}
  .feature-points span{padding:8px 5px;border-radius:8px;background:#f3f7fc;color:#49627f;text-align:center;font-size:8px;font-weight:800}
  .hero-decoration{position:absolute;z-index:-1;right:-110px;top:180px;width:500px;height:500px;border:1px solid #3f78b51a;border-radius:50%;box-shadow:0 0 0 36px #3f78b50a,0 0 0 75px #3f78b507}
  .hero-decoration span{position:absolute;width:8px;height:8px;border-radius:50%;background:var(--yellow);left:15%;top:18%;box-shadow:0 0 0 7px #ffc32920}
  .hero-decoration span:nth-child(2){left:auto;right:14%;top:65%;background:var(--blue)}.hero-decoration span:nth-child(3){left:44%;top:auto;bottom:8%;width:5px;height:5px}
  .section{padding:96px 0}.products-section{background:#fff}
  .section-title{align-items:end;margin-bottom:39px}
  .section-title h2{margin:14px 0 0;font-size:clamp(30px,4vw,45px);line-height:1.12;letter-spacing:-.055em;color:var(--navy)}
  .section-title p{max-width:395px;margin:0;color:#687990;font-size:13px;line-height:1.85}
  .showcase-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:19px;align-items:stretch}
  .showcase-card{display:flex;flex-direction:column;padding:22px;border:1px solid #e3eaf2;border-radius:22px;background:#fff;box-shadow:0 15px 35px #1b3b5a0a;transition:transform .28s ease,box-shadow .28s ease,border-color .28s ease}
  .showcase-card:hover{transform:translateY(-7px);border-color:#b9d0ec;box-shadow:0 24px 48px #1b3b5a17}
  .showcase-card-blue{background:#f5f9ff}
  .showcase-heading{display:flex;justify-content:space-between;align-items:center;color:#7f91a8;font-size:8px;font-weight:900;letter-spacing:.12em}
  .showcase-card h3{margin:14px 0 15px;text-align:center;color:var(--navy);font-size:19px;letter-spacing:-.04em}
  .showcase-photo{height:270px;display:grid;place-items:center;overflow:hidden;border-radius:15px;background:#eff4f8}
  .showcase-photo img{width:100%;height:100%;object-fit:contain;object-position:center}
  .pinky-photo img{object-position:center 47%}.angklung-photo img{object-position:center 52%}.great-photo img{object-position:center 40%}
  .showcase-card p{min-height:92px;margin:18px 0 15px;color:#61728a;font-size:11px;line-height:1.8}
  .showcase-tags{display:flex;gap:7px;flex-wrap:wrap;margin-top:auto;padding-top:14px;border-top:1px solid #e9eef4}
  .showcase-tags span{padding:7px 9px;border-radius:999px;background:#eef4fb;color:#315f94;font-size:8px;font-weight:800}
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
  .landing-footer{padding:27px 0;background:#0d2748;color:#dbe6f3}.footer-inner{display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap}.footer-brand{color:#fff;font-size:12px;line-height:1.1;letter-spacing:.08em}.footer-brand img{width:39px;height:39px;object-fit:contain}.footer-inner p{margin:0;color:#ffc329;font-size:11px;font-weight:700}.footer-inner>span{color:#aabbd0;font-size:9px}
  [data-reveal]{opacity:0;transform:translateY(18px);transition:opacity .65s ease,transform .65s cubic-bezier(.16,1,.3,1)}[data-reveal].is-visible{opacity:1;transform:none}
  @media(max-width:980px){.hero-grid{grid-template-columns:1fr 1fr;gap:30px}.hero-copy h1{font-size:clamp(48px,7vw,67px)}.featured-photo{height:275px}.featured-copy{grid-template-columns:1fr;gap:8px}.process-layout{gap:32px}.application-layout{gap:34px}.showcase-photo{height:230px}}
  @media(max-width:760px){.wrap{width:min(100% - 38px,1200px)}.header-note{font-size:8px;letter-spacing:.08em}.hero-public{padding:120px 0 70px;min-height:auto}.hero-grid{grid-template-columns:1fr;gap:35px}.hero-copy{max-width:650px}.hero-copy h1{font-size:clamp(52px,12vw,76px)}.hero-copy .lead{font-size:13px}.featured-product{max-width:540px;width:100%;margin:auto;transform:none}.featured-photo{height:320px}.featured-copy{grid-template-columns:.8fr 1.2fr}.section{padding:72px 0}.section-title{display:grid;gap:12px}.section-title p{max-width:600px}.showcase-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.showcase-card:last-child{grid-column:1/-1}.showcase-card:last-child .showcase-photo{height:300px}.process-layout{grid-template-columns:1fr}.process-aside{position:relative;top:auto}.application-layout{grid-template-columns:1fr;gap:28px}.application-intro{position:relative;top:auto;padding:0}.application-intro>p{max-width:650px}.application-contact{max-width:450px;margin-top:22px}}
  @media(max-width:540px){.wrap{width:calc(100% - 30px)}.landing-header{height:72px}.landing-header .brand img{width:43px;height:43px}.header-note{max-width:145px;text-align:right;font-size:7px;line-height:1.5}.hero-public{padding-top:105px}.hero-copy h1{font-size:50px}.hero-actions{display:grid;grid-template-columns:1fr}.hero-actions .button{width:100%}.hero-proof{gap:8px;font-size:8px}.featured-product{padding:12px;border-radius:20px}.featured-top{height:35px}.featured-photo{height:270px}.featured-copy{grid-template-columns:1fr;padding:15px 4px 12px}.featured-copy p{font-size:9px}.feature-points{gap:4px}.feature-points span{font-size:7px;padding:8px 3px}.section{padding:59px 0}.section-title h2{font-size:33px}.showcase-grid{grid-template-columns:1fr}.showcase-card:last-child{grid-column:auto}.showcase-photo,.showcase-card:last-child .showcase-photo{height:290px}.showcase-card p{min-height:0;font-size:10px}.process-title h2{font-size:38px}.timeline-card{grid-template-columns:43px 1fr;gap:11px;padding:15px 12px}.timeline-marker{width:38px;height:38px;border-radius:12px;font-size:13px}.timeline::before{left:33px;top:36px;bottom:36px}.timeline-meta{font-size:7px}.timeline-copy h3{font-size:13px}.timeline-copy p{font-size:9px}.process-aside{grid-template-columns:1fr;padding:23px}.aside-progress,.aside-kicker,.aside-divider,.process-aside h4,.process-aside ul,.aside-link{grid-column:auto}.process-aside h3{font-size:22px}.process-aside>p{font-size:12px}.application-section{padding:65px 0 70px}.application-intro h2{font-size:36px}.application-card{padding:19px 15px}.application-form-grid{grid-template-columns:1fr}.application-form-grid .field.full{grid-column:auto}.proposal-items-heading{align-items:start;flex-direction:column}.proposal-item-fields{grid-template-columns:1fr}.proposal-item-description{grid-column:auto}.proposal-item-remove{margin-top:6px;justify-self:end}.upload-zone{min-height:165px}.footer-inner{justify-content:center;text-align:center}.footer-brand{justify-content:center}.footer-inner p,.footer-inner>span{width:100%}}
  @media(max-width:760px){.timeline-card:nth-child(2){margin-left:0}}
  @media(max-width:540px){.timeline-card{grid-template-columns:48px 1fr;gap:12px;padding:17px 14px}.timeline-marker{width:43px;height:43px;font-size:15px}.timeline::before{left:31px;top:32px;bottom:32px}.timeline-copy h3{font-size:15px}.timeline-copy p{font-size:11px}.timeline-meta{font-size:8px}}
  @media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}[data-reveal]{opacity:1;transform:none;transition:none}.button,.showcase-card{transition:none}}
</style>
