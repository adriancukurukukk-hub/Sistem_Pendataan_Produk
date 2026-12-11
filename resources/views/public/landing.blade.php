<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="UCIC AI Center menjadi ruang mahasiswa untuk mengembangkan ide, inovasi, dan teknologi menjadi produk nyata.">
  <title>UCIC AI Center — Ide Gila, Jadi Nyata</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  @include('public.styles')
  @include('public.landing-styles')
</head>
<body>
  <header class="landing-header">
    <div class="wrap landing-header-inner">
      <a class="brand" href="#beranda" aria-label="UCIC AI Center — Beranda">
        <img src="{{ asset('images/logo-cut.png') }}" alt="Logo UCIC AI Center">
      </a>
      <span class="header-note"><span class="live-dot"></span> Innovation & Artificial Intelligence Center</span>
    </div>
  </header>

  <main>
    <section class="hero-public" id="beranda">
      <div class="wrap hero-grid">
        <div class="hero-copy" data-reveal>
          <span class="eyebrow">Ruang tumbuh para inovator muda</span>
          <h1>IDE GILA,<br><span>JADI NYATA.</span></h1>
          <p class="lead">UCIC AI Center merupakan pusat pengembangan inovasi, kreativitas, dan teknologi kecerdasan buatan yang mendorong mahasiswa untuk mewujudkan ide-ide kreatif menjadi produk nyata. Kami menghadirkan ruang bagi inovator muda untuk mengembangkan teknologi, menciptakan solusi, serta mengkomersialisasikan produk melalui pendampingan dan pengembangan bisnis.</p>
          <div class="hero-actions">
            <a class="button button-yellow" href="#pengajuan">Ajukan Produkmu Sekarang <span aria-hidden="true">→</span></a>
            <a class="button button-white" href="#tahapan">Persyaratan Pengajuan <span aria-hidden="true">↘</span></a>
          </div>
          <div class="hero-proof"><span><b>01</b> Ide dan kreativitas</span><i></i><span><b>02</b> Teknologi terapan</span><i></i><span><b>03</b> Produk berdampak</span></div>
        </div>

        <article class="featured-product" data-reveal aria-label="Produk unggulan MR. Great">
          <div class="featured-top"><span class="featured-brand"><img src="{{ asset('images/logo-cut.png') }}" alt="Logo UCIC AI Center"></span><span class="featured-status"><span></span> PRODUCT SPOTLIGHT</span></div>
          <div class="featured-photo"><img src="{{ asset('images/products/mr-great.jpeg') }}" alt="MR. Great, robot pintar UCIC AI Center"><span class="featured-photo-label">SMART AI ROBOT</span><span class="featured-index">01 / 03</span></div>
          <div class="featured-copy"><div><span class="eyebrow">Robotika AI Pintar</span><h2>MR. GREAT</h2></div><p>Kenalkan MR. Great, robotika AI pintar yang dapat berkomunikasi dan berinteraksi dengan manusia. Jadikan MR. Great sebagai partner belajar, teman diskusi, dan asisten pintar untuk mengeksplorasi berbagai bidang ilmu pengetahuan.</p></div>
          <div class="feature-points"><span>AI Interactive Robot</span><span>Human Communication</span><span>Smart Learning Partner</span></div>
        </article>
      </div>
      <div class="hero-decoration" aria-hidden="true"><span></span><span></span><span></span></div>
    </section>

    <section class="section products-section" id="produk">
      <div class="wrap">
        <div class="section-title" data-reveal><div><span class="eyebrow">Karya inovator UCIC</span><h2>KENALI PRODUK INOVASI<br><span>UCIC AI CENTER</span></h2></div><p>Berbagai inovasi teknologi dan kecerdasan buatan hasil kreativitas mahasiswa UCIC yang dikembangkan menjadi produk nyata dan siap memberikan manfaat.</p></div>
        <div class="showcase-grid">
          <article class="showcase-card" data-reveal>
            <div class="showcase-heading"><span>01 / INTERACTIVE AI</span></div>
            <h3>PINKY BOT</h3>
            <div class="showcase-photo pinky-photo"><img src="{{ asset('images/products/pinky-bot.jpeg') }}" alt="Pinky BOT, boneka AI interaktif"></div>
            <p>Boneka AI interaktif yang dapat diajak mengobrol dan berinteraksi dengan sentuhan ajaib! Pinky BOT menghadirkan pengalaman komunikasi yang menyenangkan melalui teknologi kecerdasan buatan.</p>
            <div class="showcase-tags"><span>AI companion</span><span>Touch interaction</span></div>
          </article>
          <article class="showcase-card showcase-card-blue" data-reveal>
            <div class="showcase-heading"><span>02 / CULTURE & TECHNOLOGY</span></div>
            <h3>ROBOTIC ANGKLUNG</h3>
            <div class="showcase-photo angklung-photo"><img src="{{ asset('images/products/robotic-angklung.jpeg') }}" alt="Robotic Angklung, alat musik tradisional berbasis teknologi"></div>
            <p>Robot angklung yang terhubung ke internet dan dapat dimainkan di mana saja. Robotic Angklung siap menerima perintah darimu untuk menghadirkan pengalaman musik tradisional dengan sentuhan teknologi modern.</p>
            <div class="showcase-tags"><span>IoT connected</span><span>Digital instrument</span></div>
          </article>
          <article class="showcase-card" data-reveal>
            <div class="showcase-heading"><span>03 / SMART ROBOTICS</span></div>
            <h3>MR. GREAT</h3>
            <div class="showcase-photo great-photo"><img src="{{ asset('images/products/mr-great.jpeg') }}" alt="MR. Great, robot pintar untuk belajar dan berdiskusi"></div>
            <p>Ucapkan hai! Hai! MR. Great dapat menjadi partner belajarmu dan teman diskusi tentang berbagai bidang ilmu pengetahuan. Robot pintar yang siap membantu mengeksplorasi wawasan baru melalui komunikasi interaktif.</p>
            <div class="showcase-tags"><span>AI interaction</span><span>Learning partner</span></div>
          </article>
        </div>
      </div>
    </section>

    <section class="section process-section" id="tahapan">
      <div class="wrap process-layout">
        <div class="process-main">
          <div class="section-title process-title" data-reveal><div><span class="eyebrow eyebrow-gold">Dari ide menuju dampak</span><h2>TAHAPAN<br>PENGAJUAN PRODUK</h2></div></div>
          <p class="process-intro">Proses pengajuan produk dirancang secara terstruktur dan transparan untuk memastikan setiap inovasi mendapatkan kesempatan pengembangan yang tepat.</p>
          <div class="timeline">
            <article class="timeline-card" data-reveal><div class="timeline-marker">01</div><div class="timeline-copy"><div class="timeline-meta"><span>TAHAP AWAL</span><span>01 — 03</span></div><h3>Upload Proposal Produk</h3><p>Ajukan produk inovasi yang ingin dikembangkan melalui formulir pengajuan. Sertakan deskripsi singkat mengenai produk, konsep bisnis, target pasar (event/kampus/kemitraan), serta dokumen proposal dan rencana anggaran.</p></div></article>
            <article class="timeline-card" data-reveal><div class="timeline-marker">02</div><div class="timeline-copy"><div class="timeline-meta"><span>PROSES EVALUASI</span><span>02 — 03</span></div><h3>Proses Seleksi Administrator</h3><p>Setelah proposal dikirim, administrator akan menerima dan melakukan pemeriksaan terhadap data serta dokumen pengajuan. Produk akan melalui proses evaluasi berdasarkan kelayakan, inovasi, potensi pengembangan, dan kebutuhan anggaran.</p></div></article>
            <article class="timeline-card" data-reveal><div class="timeline-marker">03</div><div class="timeline-copy"><div class="timeline-meta"><span>HASIL PENGAJUAN</span><span>03 — 03</span></div><h3>Hasil Pengajuan & Pencairan Anggaran</h3><p>Hasil pengajuan akan dikirimkan melalui email yang telah didaftarkan. Tim pengaju memperoleh informasi status, hasil evaluasi, serta rincian anggaran yang disetujui. Produk yang diterima dapat dimasukkan ke sistem pendataan produk UCIC AI Center.</p></div></article>
          </div>
        </div>
        <aside class="process-aside" data-reveal>
          <span class="aside-kicker">PANDUAN PENGAJUAN</span><div class="aside-progress" aria-label="Tiga tahap pemeriksaan"><span>01</span><i></i><span>02</span><i></i><span>03</span></div>
          <h3>Proses yang jelas, dari pengajuan sampai hasil.</h3><p>Setiap proposal diperiksa oleh administrator. Hasil evaluasi dan rincian keputusan dikirim ke email yang Anda daftarkan.</p>
          <div class="aside-divider"></div><h4>Siapkan sebelum mengirim</h4><ul><li>Data tim dan kontak email aktif</li><li>Deskripsi produk yang jelas</li><li>Proposal dalam format PDF</li><li>Rencana pasar dan anggaran</li></ul>
          <a class="aside-link" href="#pengajuan">Mulai pengajuan <span>↓</span></a>
        </aside>
      </div>
    </section>

    <section class="section application-section" id="pengajuan">
      <div class="wrap application-layout">
        <div class="application-intro" data-reveal><span class="eyebrow">Buka peluang inovasimu</span><h2>AJUKAN PRODUK<br><span>INOVASIMU SEKARANG</span></h2><p>Lengkapi identitas tim dan unggah proposal produk yang ingin diajukan. Pastikan seluruh informasi telah sesuai sebelum mengirimkan formulir.</p></div>
        <div class="application-card" data-reveal>
          @if(session('success'))<div class="success proposal-success" role="status"><span>✓</span><div><b>Pengajuan terkirim</b><br>{{ session('success') }}</div></div>@endif
          @if($errors->any())<div class="form-alert" role="alert"><b>Formulir belum lengkap.</b> Periksa isian yang ditandai di bawah ini.</div>@endif
          <form method="POST" action="{{ route('public.proposals.store') }}" enctype="multipart/form-data" id="publicProposalForm" novalidate>
            @csrf
            <div class="form-grid application-form-grid">
              <div class="field"><label for="email">Email aktif <span>*</span></label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@email.com" required>@error('email')<span class="error">{{ $message }}</span>@enderror</div>
              <div class="field"><label for="phone">Nomor HP yang dapat dihubungi <span>*</span></label><input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" placeholder="Contoh: 081234567890" required maxlength="32">@error('phone')<span class="error">{{ $message }}</span>@enderror</div>
              <div class="field"><label for="team_leader">Nama ketua tim <span>*</span></label><input id="team_leader" name="team_leader" value="{{ old('team_leader') }}" autocomplete="name" placeholder="Nama lengkap ketua tim" required maxlength="255">@error('team_leader')<span class="error">{{ $message }}</span>@enderror</div>
              <div class="field"><label for="study_program">Program studi <span>*</span></label><input id="study_program" name="study_program" value="{{ old('study_program') }}" placeholder="Contoh: Teknik Informatika" required maxlength="255">@error('study_program')<span class="error">{{ $message }}</span>@enderror</div>
              <div class="field"><label for="semester">Semester kuliah <span>*</span></label><select id="semester" name="semester" required><option value="">Pilih semester</option>@for($semester=1;$semester<=14;$semester++)<option value="{{ $semester }}" @selected((string) old('semester')===(string) $semester)>Semester {{ $semester }}</option>@endfor</select>@error('semester')<span class="error">{{ $message }}</span>@enderror</div>
              <div class="field full"><label for="product_name">Nama produk <span>*</span></label><input id="product_name" name="product_name" value="{{ old('product_name') }}" placeholder="Nama produk inovasimu" required maxlength="255">@error('product_name')<span class="error">{{ $message }}</span>@enderror</div>
              <div class="field full"><label for="description">Deskripsi produk dan rencana pengajuan <span>*</span></label><textarea id="description" name="description" rows="4" placeholder="Jelaskan manfaat, target pasar, tahap pengembangan, dan gambaran anggaran produk." required maxlength="12000">{{ old('description') }}</textarea>@error('description')<span class="error">{{ $message }}</span>@enderror</div>
              <div class="field full"><div class="proposal-items-heading"><div><label>Kebutuhan dan anggaran yang diajukan <span>*</span></label><small>Isi nama kebutuhan, nominal (Rp0 diperbolehkan), dan penjelasan.</small></div><button class="proposal-item-add" id="addProposalItem" type="button">+ Tambah kebutuhan</button></div><div class="proposal-item-list" id="proposalItemList">
                @foreach(old('items', [['name' => '', 'requested_amount' => '', 'description' => '']]) as $index => $item)
                  <div class="proposal-item-entry"><div class="proposal-item-fields"><label>Nama item <input name="items[{{ $index }}][name]" value="{{ $item['name'] ?? '' }}" placeholder="Contoh: Sensor dan komponen" maxlength="255" required>@error("items.$index.name")<span class="error">{{ $message }}</span>@enderror</label><label>Harga (Rp)<input name="items[{{ $index }}][requested_amount]" type="number" min="0" step="0.01" value="{{ $item['requested_amount'] ?? '' }}" placeholder="0" required>@error("items.$index.requested_amount")<span class="error">{{ $message }}</span>@enderror</label><label class="proposal-item-description">Deskripsi kebutuhan<textarea name="items[{{ $index }}][description]" rows="2" maxlength="5000" placeholder="Jelaskan kegunaan item ini" required>{{ $item['description'] ?? '' }}</textarea>@error("items.$index.description")<span class="error">{{ $message }}</span>@enderror</label></div><button class="proposal-item-remove" type="button" aria-label="Hapus kebutuhan">Hapus</button></div>
                @endforeach
              </div><div class="proposal-item-total">Total anggaran yang diajukan <strong id="proposalItemTotal">Rp0</strong></div>@error('items')<span class="error">{{ $message }}</span>@enderror</div>
              <div class="field full"><label for="attachment">Dokumen proposal atau berkas pendukung <span>*</span></label><label class="upload-zone" for="attachment" id="uploadZone"><input id="attachment" name="attachment" type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp" required><span class="upload-icon" aria-hidden="true">↑</span><b class="upload-title">Klik untuk memilih atau tarik berkas ke sini</b><span class="upload-subtitle">PDF, dokumen Office, gambar · Maksimal 20 MB</span><span class="upload-filename" id="uploadFilename" aria-live="polite">Belum ada file dipilih</span></label><small class="upload-hint">Sertakan proposal atau dokumen yang menjelaskan produk dan rencana anggaran.</small>@error('attachment')<span class="error">{{ $message }}</span>@enderror</div>
            </div>
            <button class="button button-blue submit-proposal" type="submit"><span>KIRIM PENGAJUAN PRODUK</span><span class="submit-arrow" aria-hidden="true">→</span></button>
            <p class="privacy-note">Data pengajuan hanya digunakan oleh administrator UCIC AI Center untuk proses evaluasi.</p>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer class="landing-footer"><div class="wrap footer-inner"><a class="brand footer-brand" href="#beranda" aria-label="Kembali ke beranda"><img src="{{ asset('images/logo-cut.png') }}" alt="Logo UCIC AI Center"></a><span>© 2026 UCIC AI Center. All Rights Reserved.</span></div></footer>

  <script>
    (() => {
      const input = document.getElementById('attachment');
      const zone = document.getElementById('uploadZone');
      const filename = document.getElementById('uploadFilename');
      const maxFileSize = 20 * 1024 * 1024;
      const itemList = document.getElementById('proposalItemList');
      const itemTotal = document.getElementById('proposalItemTotal');
      const acceptedExtensions = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'webp'];

      const recalculateItems = () => {
        const total = [...itemList.querySelectorAll('input[name$="[requested_amount]"]')]
          .reduce((sum, field) => sum + (Number(field.value) || 0), 0);
        itemTotal.textContent = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(total);
      };

      document.getElementById('addProposalItem').addEventListener('click', () => {
        const index = itemList.querySelectorAll('.proposal-item-entry').length;
        const row = document.createElement('div');
        row.className = 'proposal-item-entry';
        row.innerHTML = `<div class="proposal-item-fields"><label>Nama item <input name="items[${index}][name]" placeholder="Contoh: Sensor dan komponen" maxlength="255" required></label><label>Harga (Rp)<input name="items[${index}][requested_amount]" type="number" min="0" step="0.01" placeholder="0" required></label><label class="proposal-item-description">Deskripsi kebutuhan<textarea name="items[${index}][description]" rows="2" maxlength="5000" placeholder="Jelaskan kegunaan item ini" required></textarea></label></div><button class="proposal-item-remove" type="button" aria-label="Hapus kebutuhan">Hapus</button>`;
        itemList.append(row);
        recalculateItems();
      });

      itemList.addEventListener('input', (event) => {
        if (event.target.matches('input[name$="[requested_amount]"]')) recalculateItems();
      });
      itemList.addEventListener('click', (event) => {
        const removeButton = event.target.closest('.proposal-item-remove');
        if (!removeButton) return;
        if (itemList.querySelectorAll('.proposal-item-entry').length === 1) {
          itemList.querySelector('input[name$="[name]"]').value = '';
          itemList.querySelector('input[name$="[requested_amount]"]').value = '';
          itemList.querySelector('textarea').value = '';
        } else {
          removeButton.closest('.proposal-item-entry').remove();
        }
        recalculateItems();
      });
      recalculateItems();

      const showFile = (file) => {
        if (!file) {
          filename.textContent = 'Belum ada file dipilih';
          zone.classList.remove('has-file', 'has-error');
          return;
        }

        const extension = file.name.split('.').pop().toLowerCase();
        if (!acceptedExtensions.includes(extension) || file.size > maxFileSize) {
          input.value = '';
          filename.textContent = !acceptedExtensions.includes(extension) ? 'Jenis berkas ini belum didukung.' : 'Ukuran file melebihi 20 MB.';
          zone.classList.add('has-error');
          zone.classList.remove('has-file');
          return;
        }

        filename.textContent = `${file.name} · ${(file.size / 1024 / 1024).toFixed(2)} MB`;
        zone.classList.add('has-file');
        zone.classList.remove('has-error');
      };

      input.addEventListener('change', () => showFile(input.files[0]));
      ['dragenter', 'dragover'].forEach((eventName) => zone.addEventListener(eventName, (event) => {
        event.preventDefault();
        zone.classList.add('is-dragging');
      }));
      ['dragleave', 'drop'].forEach((eventName) => zone.addEventListener(eventName, (event) => {
        event.preventDefault();
        zone.classList.remove('is-dragging');
      }));
      zone.addEventListener('drop', (event) => {
        const file = event.dataTransfer.files[0];
        if (!file) return;
        const transfer = new DataTransfer();
        transfer.items.add(file);
        input.files = transfer.files;
        showFile(file);
      });

      const revealTargets = document.querySelectorAll('[data-reveal]');
      if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const observer = new IntersectionObserver((entries) => entries.forEach((entry) => {
          if (!entry.isIntersecting) return;
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }), { threshold: 0.12 });
        revealTargets.forEach((element) => observer.observe(element));
      } else {
        revealTargets.forEach((element) => element.classList.add('is-visible'));
      }

      if (window.location.hash === '#pengajuan') document.getElementById('email').focus({ preventScroll: true });
    })();
  </script>
</body>
</html>
