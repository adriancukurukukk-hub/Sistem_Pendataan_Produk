<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#102c48">
  <title>{{ $mode === 'register' ? 'Buat akun' : 'Masuk' }} | AI Center UCIC</title>
  <script>document.documentElement.dataset.theme=localStorage.getItem('ucic-theme')==='dark'?'dark':'light';</script>
  <style>
    :root{--blue:#215ca8;--deep:#18477f;--gold:#f1c740;--ink:#172a40;--muted:#75839a;--line:#e4eaf2;--paper:#fff}
    *{box-sizing:border-box}
    body{min-height:100vh;margin:0;padding:28px;display:grid;place-items:center;background:radial-gradient(ellipse at 12% 14%,rgba(241,199,64,.18),transparent 30%),radial-gradient(ellipse at 88% 88%,rgba(33,92,168,.14),transparent 38%),#f4f7fc;color:var(--ink);font-family:Inter,"Segoe UI",Arial,sans-serif}
    button,input{font:inherit}
    a{color:inherit}
    .auth-shell{width:min(1040px,100%);min-height:650px;display:grid;grid-template-columns:1fr 1fr;overflow:hidden;border:1px solid rgba(226,233,243,.9);border-radius:28px;background:var(--paper);box-shadow:0 32px 90px rgba(24,56,94,.17);animation:shell-arrive .7s cubic-bezier(.16,1,.3,1) both}
    .auth-shell.is-login .auth-story{grid-column:2;grid-row:1}
    .auth-shell.is-login .auth-main{grid-column:1;grid-row:1}
    .auth-shell.is-transitioning.is-login .auth-story{animation:story-panel-from-left .55s cubic-bezier(.16,1,.3,1) both}
    .auth-shell.is-transitioning.is-login .auth-main{animation:main-panel-from-right .55s cubic-bezier(.16,1,.3,1) both}
    .auth-shell.is-transitioning.is-login .brand,.auth-shell.is-transitioning.is-login .story-copy,.auth-shell.is-transitioning.is-login .story-points{animation:text-from-left .42s .04s cubic-bezier(.16,1,.3,1) both}
    .auth-shell.is-transitioning.is-login .auth-eyebrow,.auth-shell.is-transitioning.is-login .auth-title,.auth-shell.is-transitioning.is-login .auth-subtitle,.auth-shell.is-transitioning.is-login .auth-tabs,.auth-shell.is-transitioning.is-login .auth-form-stage,.auth-shell.is-transitioning.is-login .auth-footnote{animation:text-from-right .42s .04s cubic-bezier(.16,1,.3,1) both}
    .auth-shell.is-transitioning:not(.is-login) .auth-story{animation:story-panel-from-right .55s cubic-bezier(.16,1,.3,1) both}
    .auth-shell.is-transitioning:not(.is-login) .auth-main{animation:main-panel-from-left .55s cubic-bezier(.16,1,.3,1) both}
    .auth-shell.is-transitioning:not(.is-login) .brand,.auth-shell.is-transitioning:not(.is-login) .story-copy,.auth-shell.is-transitioning:not(.is-login) .story-points{animation:text-from-right .42s .04s cubic-bezier(.16,1,.3,1) both}
    .auth-shell.is-transitioning:not(.is-login) .auth-eyebrow,.auth-shell.is-transitioning:not(.is-login) .auth-title,.auth-shell.is-transitioning:not(.is-login) .auth-subtitle,.auth-shell.is-transitioning:not(.is-login) .auth-tabs,.auth-shell.is-transitioning:not(.is-login) .auth-form-stage,.auth-shell.is-transitioning:not(.is-login) .auth-footnote{animation:text-from-left .42s .04s cubic-bezier(.16,1,.3,1) both}
    @keyframes story-panel-from-left{from{transform:translateX(-100%)}to{transform:none}}
    @keyframes main-panel-from-right{from{transform:translateX(100%)}to{transform:none}}
    @keyframes story-panel-from-right{from{transform:translateX(100%)}to{transform:none}}
    @keyframes main-panel-from-left{from{transform:translateX(-100%)}to{transform:none}}
    @keyframes text-from-left{from{opacity:.55;transform:translateX(-18px)}to{opacity:1;transform:none}}
    @keyframes text-from-right{from{opacity:.55;transform:translateX(18px)}to{opacity:1;transform:none}}
    @keyframes shell-arrive{from{opacity:0;transform:translateY(16px) scale(.985)}to{opacity:1;transform:none}}
    .auth-story{position:relative;display:flex;flex-direction:column;justify-content:space-between;overflow:hidden;padding:44px;background:radial-gradient(ellipse at 88% 14%,rgba(97,157,240,.3),transparent 34%),linear-gradient(145deg,#173e6b,#102c48 76%);color:#fff}
    .auth-story::before,.auth-story::after{position:absolute;content:"";border:1px solid rgba(255,255,255,.11);border-radius:50%;pointer-events:none}
    .auth-story::before{width:410px;height:410px;right:-170px;top:104px;box-shadow:0 0 0 34px rgba(255,255,255,.035),0 0 0 68px rgba(255,255,255,.025);animation:orbit 22s linear infinite}
    .auth-story::after{width:250px;height:250px;right:-88px;top:185px;border-color:rgba(241,199,64,.36);animation:orbit 16s linear infinite reverse}
    @keyframes orbit{to{transform:rotate(360deg)}}
    .brand{position:relative;z-index:1;display:flex;align-items:center;gap:14px;text-decoration:none}
    .brand-mark{width:53px;height:53px;overflow:hidden;border-radius:15px;background:#fff;box-shadow:0 9px 26px rgba(0,0,0,.2)}
    .brand-mark .logo-mark-image{display:block;width:100%;height:100%;object-fit:contain;object-position:center}
    .brand-copy strong,.brand-copy span{display:block}
    .brand-copy strong{font-size:12px;letter-spacing:.15em}
    .brand-copy span{margin-top:4px;color:#c2d7f0;font-size:11px;letter-spacing:.09em}
    .story-copy{position:relative;z-index:1;max-width:400px;margin:55px 0}
    .story-kicker{display:inline-flex;align-items:center;gap:8px;margin-bottom:19px;color:#ffe27d;font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase}
    .story-kicker::before{width:7px;height:7px;border-radius:50%;background:var(--gold);box-shadow:0 0 13px var(--gold);content:""}
    .story-copy h1{max-width:390px;margin:0;font-size:clamp(34px,4.2vw,51px);font-weight:650;letter-spacing:-.045em;line-height:1.08}
    .story-copy p{max-width:365px;margin:19px 0 0;color:#ccdaeb;font-size:14px;line-height:1.8}
    .story-points{position:relative;z-index:1;display:flex;gap:16px;align-items:center;color:#c2d7f0;font-size:11px}
    .story-points span{display:flex;align-items:center;gap:7px}
    .story-points i{width:6px;height:6px;border-radius:50%;background:var(--gold)}
    .auth-main{position:relative;display:grid;align-content:center;padding:55px clamp(32px,5vw,65px)}
    .theme-toggle{position:absolute;top:23px;right:24px;width:42px;height:42px;display:grid;place-items:center;border:1px solid var(--line);border-radius:13px;background:var(--paper);color:var(--deep);cursor:pointer;transition:transform .2s ease}
    .theme-toggle:hover{transform:translateY(-2px) rotate(-8deg)}
    .theme-toggle svg,.submit-button svg{width:19px;height:19px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}
    .auth-eyebrow{margin:0 0 8px;color:var(--blue);font-size:11px;font-weight:750;letter-spacing:.13em;text-transform:uppercase}
    .auth-title{margin:0;font-size:34px;letter-spacing:-.04em}
    .auth-subtitle{min-height:44px;margin:11px 0 24px;color:var(--muted);font-size:13px;line-height:1.65}
    .auth-tabs{display:grid;grid-template-columns:1fr 1fr;gap:4px;margin-bottom:25px;padding:4px;border:1px solid var(--line);border-radius:13px;background:#f4f7fb}
    .auth-tab{padding:10px 12px;border-radius:9px;color:#76849a;font-size:12px;font-weight:700;text-align:center;text-decoration:none;transition:color .22s ease}
    .auth-tab.is-active{background:var(--paper);color:var(--deep);box-shadow:0 2px 8px rgba(21,48,81,.1);animation:tab-arrive .34s cubic-bezier(.16,1,.3,1) both}
    @keyframes tab-arrive{from{opacity:.55;transform:translateY(3px) scale(.97)}to{opacity:1;transform:none}}
    .auth-form-stage{position:relative;min-height:415px}
    .auth-form{display:grid;align-content:start;gap:17px}
    .auth-form:not(.is-active){position:absolute;inset:0;visibility:hidden;opacity:0;pointer-events:none;transform:translateX(20px)}
    .auth-form.is-active{position:relative;visibility:visible;opacity:1;transform:none;animation:form-arrive .4s cubic-bezier(.16,1,.3,1) both}
    @keyframes form-arrive{from{opacity:0;transform:translateX(16px)}to{opacity:1;transform:none}}
    .field{display:grid;gap:7px}
    .field label{color:#34445a;font-size:12px;font-weight:700}
    .field input{width:100%;height:47px;padding:0 14px;border:1px solid var(--line);border-radius:11px;background:var(--paper);color:var(--ink);font-size:13px;outline:none;transition:border-color .2s ease,box-shadow .2s ease,transform .2s ease}
    .field input::placeholder{color:#a1adbd}
    .field input:focus{transform:translateY(-1px);border-color:#5f92d2;box-shadow:0 0 0 4px rgba(33,92,168,.11)}
    .field input[aria-invalid="true"]{border-color:#c44545}
    .field-error{color:#b43c3c;font-size:11px;line-height:1.4}
    .auth-options{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:-3px}
    .remember{display:flex;align-items:center;gap:8px;color:var(--muted);font-size:11px}
    .remember input{accent-color:var(--blue)}
    .submit-button{display:flex;align-items:center;justify-content:center;gap:10px;width:100%;min-height:49px;margin-top:3px;border:0;border-radius:12px;background:linear-gradient(115deg,#235fa9,#174982);color:#fff;font-size:13px;font-weight:750;cursor:pointer;box-shadow:0 9px 20px rgba(28,78,138,.2);transition:transform .2s ease,box-shadow .2s ease,filter .2s ease}
    .submit-button:hover{transform:translateY(-2px);box-shadow:0 13px 25px rgba(28,78,138,.27);filter:brightness(1.07)}
    .submit-button:active{transform:scale(.99)}
    .submit-button svg{width:16px;height:16px;stroke-width:2}
    .auth-footnote{margin:22px 0 0;color:var(--muted);font-size:11px;line-height:1.7;text-align:center}
    .auth-footnote a{color:var(--blue);font-weight:700;text-decoration:none}
    .auth-footnote a:hover{text-decoration:underline}
    html[data-theme="dark"] body{background:radial-gradient(ellipse at 12% 14%,rgba(215,255,74,.08),transparent 30%),radial-gradient(ellipse at 88% 88%,rgba(54,223,255,.1),transparent 38%),#08111d;color:#eaf3ff}
    html[data-theme="dark"] .auth-shell,html[data-theme="dark"] .auth-main,html[data-theme="dark"] .theme-toggle{background:#0f1b2b;border-color:#263b52}
    html[data-theme="dark"] .auth-tabs,html[data-theme="dark"] .auth-tab.is-active{background:#15263a;border-color:#263b52;color:#eaf3ff}
    html[data-theme="dark"] .auth-title,html[data-theme="dark"] .field label{color:#eaf3ff}
    html[data-theme="dark"] .field input{background:#0b1524;border-color:#263b52;color:#eaf3ff}
    html[data-theme="dark"] .field input:focus{border-color:#36dfff;box-shadow:0 0 0 4px rgba(54,223,255,.1)}
    @media(max-width:760px){body{padding:16px}.auth-shell{width:min(510px,100%);min-height:0;grid-template-columns:1fr;border-radius:22px}.auth-shell.is-login .auth-story,.auth-shell.is-login .auth-main{grid-column:1;grid-row:auto}.auth-shell.is-transitioning .auth-story,.auth-shell.is-transitioning .auth-main,.auth-shell.is-transitioning .brand,.auth-shell.is-transitioning .story-copy,.auth-shell.is-transitioning .story-points,.auth-shell.is-transitioning .auth-eyebrow,.auth-shell.is-transitioning .auth-title,.auth-shell.is-transitioning .auth-subtitle,.auth-shell.is-transitioning .auth-tabs,.auth-shell.is-transitioning .auth-form-stage,.auth-shell.is-transitioning .auth-footnote{animation:none}.auth-story{min-height:205px;padding:23px 25px}.brand-mark{width:44px;height:44px;border-radius:12px}.story-copy{margin:26px 0 5px}.story-kicker{margin-bottom:9px;font-size:9px}.story-copy h1{font-size:28px}.story-copy p{margin-top:8px;font-size:12px;line-height:1.55}.story-points{display:none}.auth-main{padding:35px 27px 32px}.theme-toggle{top:17px;right:17px;width:38px;height:38px}.auth-title{min-height:76px;font-size:29px}.auth-subtitle{margin:8px 0 19px}.auth-footnote{min-height:38px}.auth-tabs{margin-bottom:20px}}
    @media(max-width:380px){body{padding:9px}.auth-story{padding:20px}.auth-main{padding:30px 20px}.auth-subtitle{min-height:66px}.auth-form-stage{min-height:430px}.auth-footnote{min-height:57px}.story-copy h1{font-size:25px}}
    @media(prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}}
  </style>
</head>
<body>
  <main class="auth-shell {{ $mode === 'login' ? 'is-login' : '' }}">
    <section class="auth-story" aria-label="Tentang Sistem Pendataan Produk">
      <a class="brand" href="{{ route('pages.dashboard') }}" aria-label="AI Center UCIC - Dashboard">
        <span class="brand-mark"><img src="{{ asset('images/ai-center-logo-ucic.png') }}" alt="" class="logo-mark-image"></span>
        <span class="brand-copy"><strong>AI CENTER UCIC</strong><span>SISTEM PENDATAAN PRODUK</span></span>
      </a>
      <div class="story-copy">
        <span class="story-kicker">Satu ruang untuk inovasi</span>
        <h1>Ide hebat, tersusun lebih baik.</h1>
        <p>Kelola perjalanan produk AI Center UCIC — dari ide pertama sampai karya yang siap digunakan.</p>
      </div>
      <div class="story-points"><span><i></i> Produk lebih terorganisasi</span><span><i></i> Detail selalu mudah ditemukan</span></div>
    </section>

    <section class="auth-main" aria-labelledby="authTitle">
      <button class="theme-toggle" id="authThemeToggle" type="button" aria-label="Ganti ke mode gelap">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"></path></svg>
      </button>
      <p class="auth-eyebrow">AI Center UCIC</p>
      <h2 class="auth-title" id="authTitle">{{ $mode === 'register' ? 'Buat akun baru' : 'Selamat datang kembali' }}</h2>
      <p class="auth-subtitle" id="authSubtitle">{{ $mode === 'register' ? 'Daftar untuk mulai mengelola produk dan informasi tim.' : 'Masuk untuk mengelola data produk dan melanjutkan pekerjaanmu.' }}</p>
      <nav class="auth-tabs" aria-label="Pilihan autentikasi">
        <a class="auth-tab {{ $mode === 'login' ? 'is-active' : '' }}" data-auth-switch="login" href="{{ route('login') }}" @if($mode === 'login') aria-current="page" @endif>Masuk</a>
        <a class="auth-tab {{ $mode === 'register' ? 'is-active' : '' }}" data-auth-switch="register" href="{{ route('register') }}" @if($mode === 'register') aria-current="page" @endif>Daftar akun</a>
      </nav>
      <div class="auth-form-stage">
        <form class="auth-form {{ $mode === 'login' ? 'is-active' : '' }}" data-auth-form="login" method="POST" action="{{ route('login.store') }}" @if($mode !== 'login') aria-hidden="true" inert @endif>
          @csrf
          <div class="field">
            <label for="loginEmail">Alamat email</label>
            <input id="loginEmail" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required @if($errors->has('email') && $mode === 'login') aria-invalid="true" @endif>
            @if($errors->has('email') && $mode === 'login')<span class="field-error">{{ $errors->first('email') }}</span>@endif
          </div>
          <div class="field">
            <label for="loginPassword">Kata sandi</label>
            <input id="loginPassword" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required @if($errors->has('password') && $mode === 'login') aria-invalid="true" @endif>
            @if($errors->has('password') && $mode === 'login')<span class="field-error">{{ $errors->first('password') }}</span>@endif
          </div>
          <div class="auth-options"><label class="remember"><input type="checkbox" name="remember" value="1"> Ingat saya</label><span class="remember">Dashboard publik tersedia tanpa akun</span></div>
          <button class="submit-button" type="submit">Masuk ke dashboard <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-7-7 7 7-7 7"></path></svg></button>
        </form>

        <form class="auth-form {{ $mode === 'register' ? 'is-active' : '' }}" data-auth-form="register" method="POST" action="{{ route('register.store') }}" @if($mode !== 'register') aria-hidden="true" inert @endif>
          @csrf
          <div class="field">
            <label for="registerName">Nama lengkap</label>
            <input id="registerName" type="text" name="name" value="{{ old('name') }}" placeholder="Nama kamu" autocomplete="name" maxlength="255" required @if($errors->has('name') && $mode === 'register') aria-invalid="true" @endif>
            @if($errors->has('name') && $mode === 'register')<span class="field-error">{{ $errors->first('name') }}</span>@endif
          </div>
          <div class="field">
            <label for="registerEmail">Alamat email</label>
            <input id="registerEmail" type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required @if($errors->has('email') && $mode === 'register') aria-invalid="true" @endif>
            @if($errors->has('email') && $mode === 'register')<span class="field-error">{{ $errors->first('email') }}</span>@endif
          </div>
          <div class="field">
            <label for="registerPassword">Kata sandi <span class="remember">(minimal 8 karakter)</span></label>
            <input id="registerPassword" type="password" name="password" placeholder="Buat kata sandi" autocomplete="new-password" minlength="8" required @if($errors->has('password') && $mode === 'register') aria-invalid="true" @endif>
            @if($errors->has('password') && $mode === 'register')<span class="field-error">{{ $errors->first('password') }}</span>@endif
          </div>
          <div class="field">
            <label for="registerPasswordConfirmation">Ulangi kata sandi</label>
            <input id="registerPasswordConfirmation" type="password" name="password_confirmation" placeholder="Masukkan lagi kata sandi" autocomplete="new-password" minlength="8" required>
          </div>
          <button class="submit-button" type="submit">Buat akun <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-7-7 7 7-7 7"></path></svg></button>
        </form>
      </div>
      <p class="auth-footnote" id="authFootnote">
        {{ $mode === 'register' ? 'Sudah punya akun?' : 'Belum mempunyai akun?' }}
        <a data-auth-switch="{{ $mode === 'register' ? 'login' : 'register' }}" href="{{ $mode === 'register' ? route('login') : route('register') }}">{{ $mode === 'register' ? 'Masuk di sini' : 'Daftar sekarang' }}</a>
        · <a href="{{ route('pages.dashboard') }}">Jelajahi dashboard</a>
      </p>
    </section>
  </main>
  <script>
    const authTabs=document.querySelectorAll('[data-auth-switch]');
    const authForms=document.querySelectorAll('[data-auth-form]');
    const authShell=document.querySelector('.auth-shell');
    const authTitle=document.getElementById('authTitle');
    const authSubtitle=document.getElementById('authSubtitle');
    const authFootnote=document.getElementById('authFootnote');
    const authThemeToggle=document.getElementById('authThemeToggle');
    let authTransitionTimer;

    function setAuthMode(mode){
      const registering=mode==='register';
      if(authShell.classList.contains('is-login')===!registering)return;
      authShell.classList.toggle('is-login',!registering);
      authShell.classList.add('is-transitioning');
      window.clearTimeout(authTransitionTimer);
      authTransitionTimer=window.setTimeout(()=>authShell.classList.remove('is-transitioning'),600);
      authForms.forEach(form=>{
        const active=form.dataset.authForm===mode;
        form.classList.toggle('is-active',active);
        form.inert=!active;
        form.setAttribute('aria-hidden',String(!active));
      });
      authTabs.forEach(tab=>{
        const active=tab.dataset.authSwitch===mode;
        tab.classList.toggle('is-active',active);
        if(active)tab.setAttribute('aria-current','page');
        else tab.removeAttribute('aria-current');
      });
      authTitle.textContent=registering?'Buat akun baru':'Selamat datang kembali';
      authSubtitle.textContent=registering
        ?'Daftar untuk mulai mengelola produk dan informasi tim.'
        :'Masuk untuk mengelola data produk dan melanjutkan pekerjaanmu.';
      authFootnote.innerHTML=registering
        ?`Sudah punya akun? <a data-auth-switch="login" href="{{ route('login') }}">Masuk di sini</a> · <a href="{{ route('pages.dashboard') }}">Jelajahi dashboard</a>`
        :`Belum mempunyai akun? <a data-auth-switch="register" href="{{ route('register') }}">Daftar sekarang</a> · <a href="{{ route('pages.dashboard') }}">Jelajahi dashboard</a>`;
      history.replaceState(null,'',registering?@json(route('register')):@json(route('login')));
    }

    document.addEventListener('click',event=>{
      const switchLink=event.target.closest('[data-auth-switch]');
      if(switchLink){
        event.preventDefault();
        setAuthMode(switchLink.dataset.authSwitch);
      }
    });

    authThemeToggle.addEventListener('click',()=>{
      const isDark=document.documentElement.dataset.theme!=='dark';
      document.documentElement.dataset.theme=isDark?'dark':'light';
      localStorage.setItem('ucic-theme',isDark?'dark':'light');
      authThemeToggle.setAttribute('aria-label',`Ganti ke mode ${isDark?'terang':'gelap'}`);
    });
    authThemeToggle.setAttribute('aria-label',`Ganti ke mode ${document.documentElement.dataset.theme==='dark'?'terang':'gelap'}`);
  </script>
</body>
</html>