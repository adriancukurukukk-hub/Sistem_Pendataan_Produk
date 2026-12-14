<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="UCIC AI Center menjadi ruang mahasiswa untuk mengembangkan ide, inovasi, dan teknologi menjadi produk nyata.">
  <title>UCIC AI Center — Ide Gila, Jadi Nyata</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Sora:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  @include('public.styles')
  @include('public.landing-styles')
</head>
<body>
  <div class="landing-scroll-progress" aria-hidden="true"><span data-scroll-progress></span></div>
  <!-- Lapisan dekorasi kursor: tidak menerima pointer agar seluruh interaksi halaman tetap berjalan. -->
  <div class="cursor-spotlight" aria-hidden="true"></div>
  <div class="custom-cursor cursor-ring" aria-hidden="true"><span class="cursor-state-icon"></span></div>
  <div class="custom-cursor cursor-ripple" aria-hidden="true"></div>
  <span class="custom-cursor cursor-trail-dot" aria-hidden="true"></span>
  <span class="custom-cursor cursor-trail-dot" aria-hidden="true"></span>
  <span class="custom-cursor cursor-trail-dot" aria-hidden="true"></span>
  <span class="custom-cursor cursor-trail-dot" aria-hidden="true"></span>
  <span class="custom-cursor cursor-trail-dot" aria-hidden="true"></span>
  <div class="custom-cursor cursor-dot" aria-hidden="true"></div>
  <header class="landing-header">
    <div class="wrap landing-header-inner">
      <div class="brand" role="img" aria-label="UCIC AI Center">
        <img src="{{ asset('images/logo-cut.png') }}" alt="" draggable="false">
        <span>UCIC AI CENTER</span>
      </div>
      <nav class="landing-nav" aria-label="Navigasi landing page">
        <a href="#produk">Produk</a>
        <a href="#tahapan">Alur inovasi</a>
        <a class="landing-nav-cta magnetic" href="#pengajuan">Ajukan ide <span aria-hidden="true">&#8599;</span></a>
      </nav>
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
            <a class="button button-yellow magnetic" href="#pengajuan">Ajukan Produkmu Sekarang <span aria-hidden="true">→</span></a>
            <a class="button button-white" href="#tahapan">Persyaratan Pengajuan <span aria-hidden="true">↘</span></a>
          </div>
          <div class="hero-proof"><span><b>01</b> Ide dan kreativitas</span><i></i><span><b>02</b> Teknologi terapan</span><i></i><span><b>03</b> Produk berdampak</span></div>
        </div>

        <article class="featured-product" data-reveal aria-label="Sorotan produk MR. Great">
          <div class="featured-top"><h2 class="featured-product-title">MR. GREAT</h2><span class="featured-status"><span></span> PRODUCT SPOTLIGHT</span></div>
          <div class="featured-photo"><img src="{{ asset('images/products/mr-great.jpeg') }}" alt="MR. Great, robot pintar UCIC AI Center" draggable="false"><span class="featured-photo-label">SMART AI ROBOT</span><span class="featured-index">01 / 03</span></div>
          <div class="featured-copy"><p>MR. Great adalah robot interaktif untuk belajar dan berdiskusi. Ia membantu mahasiswa mengeksplorasi beragam topik lewat percakapan yang terasa lebih dekat.</p></div>
          <div class="feature-points"><span>AI Interactive Robot</span><span>Human Communication</span><span>Smart Learning Partner</span></div>
        </article>
      </div>
      <div class="hero-decoration" aria-hidden="true"><span></span><span></span><span></span></div>
    </section>

    <section class="section products-section" id="produk">
      <div class="wrap">
        <div class="section-title" data-reveal><div><span class="eyebrow">Karya inovator UCIC</span><h2>KENALI PRODUK INOVASI<br><span>UCIC AI CENTER</span></h2></div><p><span class="section-summary-label">DARI IDE KAMPUS, UNTUK DUNIA NYATA</span>Riset, keberanian mencoba, dan kreativitas mahasiswa bertemu dalam karya yang bisa disentuh, dimainkan, dan memberi manfaat.</p></div>
        @php($additionalProducts = [
          ['name' => 'STYLEMATCH AI', 'image' => 'stylematch-ai.jpeg', 'category' => 'AI & FASHION', 'description' => 'Pilih pakaian yang sudah kamu miliki dan temukan rekomendasi padu padan untuk gaya yang paling cocok.', 'tags' => ['Rekomendasi outfit', 'Mix & match']],
          ['name' => 'VELOPOSE', 'image' => 'velopose.jpeg', 'category' => 'AI & OLAHRAGA', 'description' => 'Game balap sepeda yang merespons gerakan tubuh. Kayuhan menambah kecepatan, sementara gerakan condong membantu melewati lintasan.', 'tags' => ['Gerak tubuh', 'Balap interaktif']],
          ['name' => 'SMART RECIPE FINDER AI', 'image' => 'smart-recipe-finder-ai.jpeg', 'category' => 'AI & KULINER', 'description' => 'Pindai bahan makanan dengan kamera atau cari secara manual untuk mendapat rekomendasi resep dan panduan memasak lewat suara.', 'tags' => ['Pengenalan bahan', 'Rekomendasi resep']],
          ['name' => 'J.A.R.V.I.S', 'image' => 'jarvis.jpeg', 'category' => 'INTERACTIVE SYSTEM', 'description' => 'Jelajahi antarmuka holografik yang menampilkan status sistem, sensor, dan pilihan visual interaktif.', 'tags' => ['Visual interaktif', 'Kontrol sistem']],
          ['name' => 'ARSIP NUSANTARA', 'image' => 'arsip-nusantara.jpeg', 'category' => 'BUDAYA & GEOGRAFI', 'description' => 'Kenali budaya dan geografi Indonesia melalui peta interaktif, perbandingan kota, kuis, dan inspirasi wisata.', 'tags' => ['Peta interaktif', 'Budaya Indonesia']],
          ['name' => 'AI GYM', 'image' => 'ai-gym.jpeg', 'category' => 'AI & KEBUGARAN', 'description' => 'Berlatih di depan kamera untuk memantau gerakan, sudut sendi, dan jumlah repetisi dengan pemrosesan yang menjaga privasi.', 'tags' => ['Pelacakan gerak', 'Latihan privat']],
          ['name' => 'ALL-SCIENCE SIMS', 'image' => 'all-science-sims.jpeg', 'category' => 'EDUKASI & SAINS', 'description' => 'Pelajari berbagai bidang sains melalui simulasi interaktif, mulai dari fisika dan kimia hingga biologi dan matematika.', 'tags' => ['Simulasi sains', 'Belajar interaktif']],
          ['name' => 'FLAPPY NEON', 'image' => 'flappy-neon.jpeg', 'category' => 'GAME & ARCADE', 'description' => 'Kendalikan karakter dalam game arcade bernuansa neon dan lewati gerbang laser serta rintangan digital.', 'tags' => ['Game arcade', 'Kontrol responsif']],
          ['name' => 'TATA SURYA 3D', 'image' => 'tata-surya-3d.jpeg', 'category' => 'EDUKASI & ASTRONOMI', 'description' => 'Jelajahi pergerakan planet dalam simulasi 3D. Atur waktu dan pilih objek langit untuk melihat tata surya lebih dekat.', 'tags' => ['Simulasi 3D', 'Eksplorasi planet']],
          ['name' => 'QUIZ AI GAME', 'image' => 'quiz-ai-game.jpeg', 'category' => 'EDUKASI & GAME', 'description' => 'Asah pengetahuan lewat kuis interaktif tentang sains, geografi, satwa, sejarah, dan ruang angkasa.', 'tags' => ['Kuis interaktif', 'Papan peringkat']],
          ['name' => 'RC CAR', 'image' => 'rc-car.jpeg', 'category' => 'ROBOTIKA & IOT', 'description' => 'Kendalikan mobil RC melalui tombol, gerakan jari, atau perintah suara sesuai cara bermain yang kamu pilih.', 'tags' => ['Kendali fleksibel', 'Robotika']],
          ['name' => 'BELAJAR BAHASA ISYARAT', 'image' => 'belajar-bahasa-isyarat.jpeg', 'category' => 'EDUKASI & AKSESIBILITAS', 'description' => 'Latih huruf dan angka SIBI dengan kamera, pelajari kosakata BISINDO, lalu rangkai menjadi percakapan.', 'tags' => ['SIBI & BISINDO', 'Belajar inklusif']],
        ])
        <div class="showcase-carousel" data-showcase-carousel aria-label="Galeri produk inovasi UCIC AI Center">
        <div class="showcase-grid" data-showcase-track tabindex="0" aria-label="Geser untuk menjelajahi produk">
          <article class="showcase-card" data-reveal>
            <div class="showcase-heading"><span>01 / INTERACTIVE AI</span></div>
            <h3>PINKY BOT</h3>
            <div class="showcase-photo pinky-photo"><img src="{{ asset('images/products/pinky-bot.jpeg') }}" alt="Pinky BOT, boneka AI interaktif" draggable="false"></div>
            <p>Pinky BOT adalah teman belajar interaktif berbentuk boneka yang merespons sentuhan dan percakapan. Belajar tentang AI terasa lebih dekat, hangat, dan menyenangkan.</p>
            <div class="showcase-tags"><span>AI companion</span><span>Touch interaction</span></div>
          </article>
          <article class="showcase-card showcase-card-blue" data-reveal>
            <div class="showcase-heading"><span>02 / CULTURE & TECHNOLOGY</span></div>
            <h3>WAYANG KULIT AI</h3>
            <div class="showcase-photo wayang-photo"><img src="{{ asset('images/products/wayang-kulit-ai.jpeg') }}" alt="Wayang Kulit AI, pengalaman wayang interaktif berbasis teknologi" draggable="false"></div>
            <p>Wayang Kulit AI menghidupkan seni pewayangan lewat kendali gestur tangan. Gerakkan tokoh secara langsung dengan kamera atau mouse dan kenali tradisi dengan cara baru.</p>
            <div class="showcase-tags"><span>Budaya digital</span><span>Gestur interaktif</span></div>
          </article>
          <article class="showcase-card" data-reveal>
            <div class="showcase-heading"><span>03 / SMART ROBOTICS</span></div>
            <h3>MR. GREAT</h3>
            <div class="showcase-photo great-photo"><img src="{{ asset('images/products/mr-great.jpeg') }}" alt="MR. Great, robot pintar untuk belajar dan berdiskusi" draggable="false"></div>
            <p>MR. Great adalah robot interaktif untuk belajar dan berdiskusi. Ia membantu mahasiswa mengeksplorasi beragam topik lewat percakapan yang terasa lebih dekat.</p>
            <div class="showcase-tags"><span>AI interaction</span><span>Learning partner</span></div>
          </article>
          @foreach($additionalProducts as $index => $product)
          <article class="showcase-card" data-reveal>
            <div class="showcase-heading"><span>{{ str_pad((string) ($index + 4), 2, '0', STR_PAD_LEFT) }} / {{ $product['category'] }}</span></div>
            <h3>{{ $product['name'] }}</h3>
            <div class="showcase-photo"><img src="{{ asset('images/products/' . $product['image']) }}" alt="{{ $product['name'] }}" loading="lazy" draggable="false"></div>
            <p>{{ $product['description'] }}</p>
            <div class="showcase-tags">@foreach($product['tags'] as $tag)<span>{{ $tag }}</span>@endforeach</div>
          </article>
          @endforeach
        </div>
        <div class="showcase-controls" aria-label="Kontrol galeri produk">
          <span class="showcase-hint">GESER UNTUK MENJELAJAHI</span>
          <div class="showcase-progress" data-showcase-progress role="group" aria-label="Pilih halaman galeri"></div>
          <span class="showcase-counter" data-showcase-counter aria-live="polite">01 / 05</span>
        </div>
        </div>
      </div>
    </section>

    <section class="section process-section" id="tahapan">
      <div class="wrap process-layout">
        <div class="process-main">
          <div class="section-title process-title" data-reveal><div><span class="eyebrow eyebrow-gold">Dari ide menuju dampak</span><h2>TAHAPAN<br>PENGAJUAN PRODUK</h2></div></div>
          <p class="process-intro" data-reveal>Setiap ide melewati alur yang terarah: ceritakan gagasan, tinjau bersama tim, lalu lihat keputusan dan langkah pengembangannya.</p>
          <div class="timeline">
            <article class="timeline-card" data-reveal><div class="timeline-marker">01</div><div class="timeline-copy"><div class="timeline-meta"><span>TAHAP AWAL</span><span>01 — 03</span></div><h3>Kirim ide dan kebutuhan</h3><p>Ceritakan masalah yang ingin diselesaikan, siapa yang akan memakai produk, dan apa yang dibutuhkan untuk mengembangkannya. Lengkapi data tim serta lampirkan proposal dan rincian anggaran.</p></div></article>
            <article class="timeline-card" data-reveal><div class="timeline-marker">02</div><div class="timeline-copy"><div class="timeline-meta"><span>PROSES EVALUASI</span><span>02 — 03</span></div><h3>Tinjauan dan evaluasi</h3><p>Administrator meninjau manfaat, kebaruan, kesiapan pengembangan, dan kewajaran anggaran. Jika ada informasi yang perlu dilengkapi, tim akan menerima arahan melalui kontak yang didaftarkan.</p></div></article>
            <article class="timeline-card" data-reveal><div class="timeline-marker">03</div><div class="timeline-copy"><div class="timeline-meta"><span>HASIL PENGAJUAN</span><span>03 — 03</span></div><h3>Keputusan dan langkah berikutnya</h3><p>Status dan catatan evaluasi dikirim ke email tim. Pengajuan yang disetujui menerima rincian anggaran serta arahan untuk melanjutkan pengembangan produk.</p></div></article>
          </div>
        </div>
        <aside class="process-aside" data-reveal>
          <span class="aside-kicker">PANDUAN PENGAJUAN</span><div class="aside-progress" aria-label="Tiga tahap pemeriksaan"><span>01</span><i></i><span>02</span><i></i><span>03</span></div>
          <h3>Satu alur, tiga langkah menuju karya nyata.</h3><p>Siapkan informasi penting sejak awal. Tim akan mengirim pembaruan status dan hasil evaluasi ke email yang didaftarkan.</p>
          <div class="aside-divider"></div><h4>Siapkan sebelum mengirim</h4><ul><li>Data tim dan kontak email aktif</li><li>Deskripsi produk yang jelas</li><li>Proposal atau dokumen pendukung</li><li>Rencana pasar dan anggaran</li></ul>
          <a class="aside-link" href="#pengajuan">Mulai pengajuan <span>↓</span></a>
        </aside>
      </div>
    </section>

    <section class="section application-section" id="pengajuan">
      <div class="wrap application-layout">
        <div class="application-intro" data-reveal><span class="eyebrow">Buka peluang inovasimu</span><h2>AJUKAN PRODUK<br><span>INOVASIMU SEKARANG</span></h2><p>Ubah gagasan menjadi rencana yang bisa ditinjau. Isi formulir dalam tiga bagian, uraikan kebutuhan, lalu pantau kelengkapannya sebelum mengirim.</p><div class="application-quickfacts"><div><strong>03</strong><span>bagian terarah</span></div><div><strong>Auto</strong><span>total anggaran</span></div><div><strong>20 MB</strong><span>batas berkas</span></div></div></div>
        <div class="application-card" data-reveal>
          @if(session('success'))<div class="success proposal-success" role="status"><span>✓</span><div><b>Pengajuan terkirim</b><br>{{ session('success') }}</div></div>@endif
          @if($errors->any())<div class="form-alert" role="alert"><b>Formulir belum lengkap.</b> Periksa isian yang ditandai di bawah ini.</div>@endif
          <form method="POST" action="{{ route('public.proposals.store') }}" enctype="multipart/form-data" id="publicProposalForm" class="proposal-form" novalidate>
            @csrf
            <div class="proposal-wizard" aria-label="Kemajuan formulir pengajuan">
              <div class="proposal-wizard-heading">
                <div><span class="proposal-form-kicker">PENGAJUAN PRODUK</span><h3 id="proposalCurrentStepTitle">Identitas tim</h3></div>
                <span class="proposal-step-count" id="proposalStepCount">LANGKAH 01 / 03</span>
              </div>
              <nav class="proposal-step-nav" aria-label="Bagian formulir">
                <button type="button" data-proposal-step-nav="0" aria-controls="proposalStepTeam"><span>01</span> Tim</button>
                <button type="button" data-proposal-step-nav="1" aria-controls="proposalStepIdea"><span>02</span> Ide produk</button>
                <button type="button" data-proposal-step-nav="2" aria-controls="proposalStepBudget"><span>03</span> Anggaran &amp; berkas</button>
              </nav>
              <div class="proposal-completion-track" id="proposalCompletionTrack" role="progressbar" aria-label="Kelengkapan isian wajib" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><span id="proposalCompletionFill"></span></div>
              <p class="proposal-completion-copy" id="proposalCompletionText" aria-live="polite">0 isian wajib siap</p>
            </div>

            <section class="proposal-step-pane" data-proposal-step="0" id="proposalStepTeam" aria-labelledby="proposalStepTeamTitle">
              <div class="proposal-step-heading"><span>01</span><div><h4 id="proposalStepTeamTitle">Kontak dan identitas tim</h4><p>Gunakan kontak aktif agar tim mudah menerima kabar pengajuan.</p></div></div>
              <div class="form-grid application-form-grid">
                <div class="field"><label for="email">Email aktif <span>*</span></label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@email.com" required>@error('email')<span class="error">{{ $message }}</span>@enderror</div>
                <div class="field"><label for="phone">Nomor HP yang dapat dihubungi <span>*</span></label><input id="phone" name="phone" type="tel" inputmode="numeric" pattern="[0-9]*" data-digits-only value="{{ old('phone') }}" autocomplete="tel" placeholder="Contoh: 081234567890" required maxlength="32">@error('phone')<span class="error">{{ $message }}</span>@enderror</div>
                <div class="field"><label for="team_leader">Nama ketua tim <span>*</span></label><input id="team_leader" name="team_leader" value="{{ old('team_leader') }}" autocomplete="name" placeholder="Nama lengkap ketua tim" required maxlength="255">@error('team_leader')<span class="error">{{ $message }}</span>@enderror</div>
                <div class="field"><label for="study_program">Program studi <span>*</span></label><input id="study_program" name="study_program" value="{{ old('study_program') }}" placeholder="Contoh: Teknik Informatika" required maxlength="255">@error('study_program')<span class="error">{{ $message }}</span>@enderror</div>
                <div class="field"><label for="semester">Semester kuliah <span>*</span></label><select id="semester" name="semester" required><option value="">Pilih semester</option>@for($semester=1;$semester<=14;$semester++)<option value="{{ $semester }}" @selected((string) old('semester')===(string) $semester)>Semester {{ $semester }}</option>@endfor</select>@error('semester')<span class="error">{{ $message }}</span>@enderror</div>
              </div>
              <div class="proposal-step-actions"><span>Bagian 1 dari 3</span><button type="button" class="proposal-step-next" data-proposal-next>Lanjut ke ide produk <span aria-hidden="true">&rarr;</span></button></div>
            </section>

            <section class="proposal-step-pane" data-proposal-step="1" id="proposalStepIdea" aria-labelledby="proposalStepIdeaTitle">
              <div class="proposal-step-heading"><span>02</span><div><h4 id="proposalStepIdeaTitle">Ceritakan ide produk</h4><p>Jelaskan masalah, calon pengguna, manfaat, dan rencana pengembangannya.</p></div></div>
              <div class="form-grid application-form-grid">
                <div class="field full"><label for="product_name">Nama produk <span>*</span></label><input id="product_name" name="product_name" value="{{ old('product_name') }}" placeholder="Nama produk inovasimu" required maxlength="255">@error('product_name')<span class="error">{{ $message }}</span>@enderror</div>
                <div class="field full"><label for="description">Deskripsi produk dan rencana pengajuan <span>*</span></label><textarea id="description" name="description" rows="5" placeholder="Contoh: masalah yang diselesaikan, siapa penggunanya, manfaat utama, dan tahap pengembangan." required maxlength="12000">{{ old('description') }}</textarea><div class="proposal-character-count"><span>Semakin jelas ceritanya, semakin mudah ditinjau.</span><span id="proposalDescriptionCount" aria-live="polite">0 / 12.000</span></div>@error('description')<span class="error">{{ $message }}</span>@enderror</div>
              </div>
              <div class="proposal-step-actions"><button type="button" class="proposal-step-back" data-proposal-back><span aria-hidden="true">&larr;</span> Kembali</button><span>Bagian 2 dari 3</span><button type="button" class="proposal-step-next" data-proposal-next>Lanjut ke anggaran <span aria-hidden="true">&rarr;</span></button></div>
            </section>

            <section class="proposal-step-pane" data-proposal-step="2" id="proposalStepBudget" aria-labelledby="proposalStepBudgetTitle">
              <div class="proposal-step-heading"><span>03</span><div><h4 id="proposalStepBudgetTitle">Rincian anggaran dan dokumen</h4><p>Tambahkan kebutuhan satu per satu. Total biaya akan dihitung otomatis.</p></div></div>
              <div class="form-grid application-form-grid">
                <div class="field full proposal-budget-field">
                  <div class="proposal-items-heading"><div><label>Kebutuhan dan anggaran yang diajukan <span>*</span></label><small>Nominal hanya menerima angka; isi Rp0 bila tidak membutuhkan biaya.</small></div><button class="proposal-item-add" id="addProposalItem" type="button"><span aria-hidden="true">＋</span> Tambah item</button></div>
                  <div class="proposal-item-list" id="proposalItemList">
                    @foreach(old('items', [['name' => '', 'requested_amount' => '', 'description' => '']]) as $index => $item)
                      <div class="proposal-item-entry"><div class="proposal-item-fields"><label>Nama kebutuhan <input name="items[{{ $index }}][name]" value="{{ $item['name'] ?? '' }}" placeholder="Contoh: Sensor dan komponen" maxlength="255" required>@error("items.$index.name")<span class="error">{{ $message }}</span>@enderror</label><label>Harga (Rp)<input name="items[{{ $index }}][requested_amount]" type="text" inputmode="numeric" pattern="[0-9]*" data-digits-only value="{{ $item['requested_amount'] ?? '' }}" placeholder="0" required>@error("items.$index.requested_amount")<span class="error">{{ $message }}</span>@enderror</label><label class="proposal-item-description">Kegunaan item<textarea name="items[{{ $index }}][description]" rows="2" maxlength="5000" placeholder="Jelaskan alasan kebutuhan item ini" required>{{ $item['description'] ?? '' }}</textarea>@error("items.$index.description")<span class="error">{{ $message }}</span>@enderror</label></div><button class="proposal-item-remove" type="button" aria-label="Hapus kebutuhan">Hapus item</button></div>
                    @endforeach
                  </div>
                  <div class="proposal-item-total"><span>Total anggaran yang diajukan</span><strong id="proposalItemTotal">Rp0</strong></div>
                  @error('items')<span class="error">{{ $message }}</span>@enderror
                </div>
                <div class="field full"><label for="attachment">Proposal atau berkas pendukung <span>*</span></label><label class="upload-zone" for="attachment" id="uploadZone"><input id="attachment" name="attachment" type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp" required><span class="upload-icon" aria-hidden="true">&uarr;</span><b class="upload-title">Pilih berkas atau tarik ke area ini</b><span class="upload-subtitle">PDF, dokumen Office, atau gambar &middot; Maksimal 20 MB</span><span class="upload-filename" id="uploadFilename" aria-live="polite">Belum ada file dipilih</span></label><small class="upload-hint">Unggah dokumen yang menjelaskan produk dan rencana anggaran.</small>@error('attachment')<span class="error">{{ $message }}</span>@enderror</div>
              </div>
              <div class="proposal-step-actions"><button type="button" class="proposal-step-back" data-proposal-back><span aria-hidden="true">&larr;</span> Kembali</button><span>Bagian 3 dari 3</span></div>
              <button class="button button-blue submit-proposal magnetic" type="submit"><span>KIRIM PENGAJUAN PRODUK</span><span class="submit-arrow" aria-hidden="true">&rarr;</span></button>
              <p class="privacy-note">Data pengajuan hanya digunakan oleh administrator UCIC AI Center untuk proses evaluasi.</p>
            </section>
          </form>
        </div>
      </div>
    </section>
  </main>

  <footer class="landing-footer"><div class="wrap footer-inner"><div class="brand footer-brand" role="img" aria-label="UCIC AI Center"><img src="{{ asset('images/logo-cut.png') }}" alt="" draggable="false"><span>UCIC AI CENTER</span></div><span>© 2026 UCIC AI Center. All Rights Reserved.</span></div></footer>

  <script>
    (() => {
      const scrollProgressFill = document.querySelector('[data-scroll-progress]');
      let scrollProgressFrame = 0;
      const updateScrollProgress = () => {
        const scrollRange = Math.max(document.documentElement.scrollHeight - window.innerHeight, 1);
        scrollProgressFill.style.transform = `scaleX(${Math.min(1, Math.max(0, window.scrollY / scrollRange))})`;
        scrollProgressFrame = 0;
      };
      const requestScrollProgressUpdate = () => {
        if (!scrollProgressFrame) scrollProgressFrame = window.requestAnimationFrame(updateScrollProgress);
      };
      window.addEventListener('scroll', requestScrollProgressUpdate, { passive: true });
      window.addEventListener('resize', requestScrollProgressUpdate);
      updateScrollProgress();

      const showcaseCarousel = document.querySelector('[data-showcase-carousel]');
      if (showcaseCarousel) {
        const track = showcaseCarousel.querySelector('[data-showcase-track]');
        const cards = [...track.querySelectorAll('.showcase-card')];
        const progress = showcaseCarousel.querySelector('[data-showcase-progress]');
        const counter = showcaseCarousel.querySelector('[data-showcase-counter]');
        let activePage = 0;
        let pageCount = 1;
        let activeProductCard = null;
        const cardsPerPage = () => Number.parseInt(getComputedStyle(track).getPropertyValue('--showcase-columns'), 10) || 1;
        const setActiveProductCard = (card) => {
          if (card === activeProductCard) return;
          activeProductCard = card;
          track.classList.toggle('has-active-card', Boolean(card));
          cards.forEach((productCard) => productCard.classList.toggle('is-cursor-near', productCard === card));
        };
        track.addEventListener('pointermove', (event) => {
          if (event.pointerType !== 'mouse') return;
          const card = event.target instanceof Element ? event.target.closest('.showcase-card') : null;
          setActiveProductCard(card && track.contains(card) ? card : null);
        });
        track.addEventListener('pointerleave', () => setActiveProductCard(null));
        window.addEventListener('scroll', () => setActiveProductCard(null), { passive: true });
        const syncProgress = () => {
          pageCount = Math.max(1, Math.ceil(cards.length / cardsPerPage()));
          activePage = Math.min(activePage, pageCount - 1);
          const visiblePageCount = window.innerWidth <= 540 ? Math.min(5, pageCount) : pageCount;
          const firstVisiblePage = Math.max(0, Math.min(activePage - Math.floor(visiblePageCount / 2), pageCount - visiblePageCount));
          progress.innerHTML = Array.from({ length: visiblePageCount }, (_, index) => {
            const page = firstVisiblePage + index;
            return `<button class="showcase-progress-step${page === activePage ? ' is-active' : ''}" type="button" data-showcase-page="${page}" aria-label="Halaman ${page + 1} dari ${pageCount}" aria-pressed="${page === activePage}"><span></span></button>`;
          }).join('');
          counter.textContent = `${String(activePage + 1).padStart(2, '0')} / ${String(pageCount).padStart(2, '0')}`;
        };
        const goToPage = (page) => {
          activePage = (page + pageCount) % pageCount;
          track.scrollTo({ left: activePage * track.clientWidth, behavior: 'smooth' });
          syncProgress();
        };
        syncProgress();
        progress.addEventListener('click', (event) => {
          const button = event.target.closest('[data-showcase-page]');
          if (button) goToPage(Number(button.dataset.showcasePage));
        });
        let scrollTimer;
        track.addEventListener('scroll', () => {
          window.clearTimeout(scrollTimer);
          scrollTimer = window.setTimeout(() => {
            activePage = Math.min(pageCount - 1, Math.round(track.scrollLeft / track.clientWidth));
            syncProgress();
          }, 100);
        }, { passive: true });
        let dragStartX = 0;
        let dragStartScroll = 0;
        let isDragging = false;
        track.querySelectorAll('img').forEach((image) => {
          image.draggable = false;
          image.addEventListener('dragstart', (event) => event.preventDefault());
        });
        track.addEventListener('pointerdown', (event) => {
          if (event.pointerType !== 'mouse' || event.button !== 0) return;
          event.preventDefault();
          dragStartX = event.clientX;
          dragStartScroll = track.scrollLeft;
          isDragging = true;
          track.classList.add('is-dragging');
          track.setPointerCapture(event.pointerId);
        });
        track.addEventListener('pointermove', (event) => {
          if (!track.hasPointerCapture(event.pointerId)) return;
          track.scrollLeft = dragStartScroll - (event.clientX - dragStartX);
        });
        const finishDrag = () => {
          if (!isDragging) return;
          isDragging = false;
          track.classList.remove('is-dragging');
          activePage = Math.max(0, Math.min(pageCount - 1, Math.round(track.scrollLeft / track.clientWidth)));
          track.scrollTo({ left: activePage * track.clientWidth, behavior: 'smooth' });
          syncProgress();
        };
        ['pointerup', 'pointercancel', 'lostpointercapture'].forEach((eventName) => track.addEventListener(eventName, finishDrag));
        track.addEventListener('keydown', (event) => {
          if (event.key === 'ArrowRight') { event.preventDefault(); goToPage(activePage + 1); }
          if (event.key === 'ArrowLeft') { event.preventDefault(); goToPage(activePage - 1); }
        });
        window.addEventListener('resize', () => {
          const previousPageCount = pageCount;
          syncProgress();
          if (pageCount !== previousPageCount) track.scrollTo({ left: activePage * track.clientWidth, behavior: 'auto' });
        });
      }

      const input = document.getElementById('attachment');
      const zone = document.getElementById('uploadZone');
      const filename = document.getElementById('uploadFilename');
      const maxFileSize = 20 * 1024 * 1024;
      const itemList = document.getElementById('proposalItemList');
      const itemTotal = document.getElementById('proposalItemTotal');
      const publicProposalForm = document.getElementById('publicProposalForm');
      const acceptedExtensions = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'webp'];
      const proposalStepPanes = [...publicProposalForm.querySelectorAll('[data-proposal-step]')];
      const proposalStepButtons = [...publicProposalForm.querySelectorAll('[data-proposal-step-nav]')];
      const proposalSubmitButton = publicProposalForm.querySelector('.submit-proposal');
      const proposalStepTitles = ['Identitas tim', 'Ide produk', 'Anggaran & berkas'];
      const proposalCurrentStepTitle = document.getElementById('proposalCurrentStepTitle');
      const proposalStepCount = document.getElementById('proposalStepCount');
      const proposalCompletionTrack = document.getElementById('proposalCompletionTrack');
      const proposalCompletionFill = document.getElementById('proposalCompletionFill');
      const proposalCompletionText = document.getElementById('proposalCompletionText');
      const proposalDescription = document.getElementById('description');
      const proposalDescriptionCount = document.getElementById('proposalDescriptionCount');
      let activeProposalStep = 0;

      const updateProposalCompletion = () => {
        const requiredFields = [...publicProposalForm.querySelectorAll('[required]')].filter((field) => !field.disabled);
        const readyFields = requiredFields.filter((field) => {
          const hasValue = field.type === 'file' ? field.files.length > 0 : field.value.trim() !== '';
          return hasValue && field.checkValidity();
        }).length;
        const percentage = requiredFields.length ? Math.round((readyFields / requiredFields.length) * 100) : 0;
        proposalCompletionFill.style.width = `${percentage}%`;
        proposalCompletionTrack.setAttribute('aria-valuenow', String(percentage));
        proposalCompletionText.textContent = `${readyFields} dari ${requiredFields.length} isian wajib siap`;
        proposalDescriptionCount.textContent = `${new Intl.NumberFormat('id-ID').format(proposalDescription.value.length)} / 12.000`;
      };

      const showProposalStep = (stepIndex, shouldFocus = false) => {
        activeProposalStep = Math.max(0, Math.min(proposalStepPanes.length - 1, stepIndex));
        proposalStepPanes.forEach((pane, index) => {
          const isCurrent = index === activeProposalStep;
          pane.classList.toggle('is-current', isCurrent);
          pane.setAttribute('aria-hidden', String(!isCurrent));
        });
        proposalStepButtons.forEach((button, index) => {
          const isCurrent = index === activeProposalStep;
          button.classList.toggle('is-current', isCurrent);
          button.disabled = index > activeProposalStep;
          if (isCurrent) button.setAttribute('aria-current', 'step');
          else button.removeAttribute('aria-current');
        });
        proposalSubmitButton.disabled = activeProposalStep !== proposalStepPanes.length - 1;
        proposalCurrentStepTitle.textContent = proposalStepTitles[activeProposalStep];
        proposalStepCount.textContent = `LANGKAH ${String(activeProposalStep + 1).padStart(2, '0')} / ${String(proposalStepPanes.length).padStart(2, '0')}`;
        updateProposalCompletion();
        if (shouldFocus) {
          const nextField = proposalStepPanes[activeProposalStep].querySelector('input:not([type="file"]), select, textarea');
          nextField?.focus({ preventScroll: true });
          proposalStepPanes[activeProposalStep].scrollIntoView({ behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth', block: 'nearest' });
        }
      };

      publicProposalForm.classList.add('is-wizard-ready');
      const firstErrorStep = proposalStepPanes.findIndex((pane) => pane.querySelector('.error'));
      showProposalStep(firstErrorStep >= 0 ? firstErrorStep : 0);
      proposalStepButtons.forEach((button) => button.addEventListener('click', () => {
        const requestedStep = Number(button.dataset.proposalStepNav);
        if (requestedStep <= activeProposalStep) showProposalStep(requestedStep, true);
      }));
      publicProposalForm.addEventListener('click', (event) => {
        if (event.target.closest('[data-proposal-next]')) {
          const currentPane = proposalStepPanes[activeProposalStep];
          const invalidField = [...currentPane.querySelectorAll('[required]')].find((field) => !field.disabled && !field.checkValidity());
          if (invalidField) {
            invalidField.reportValidity();
            return;
          }
          showProposalStep(activeProposalStep + 1, true);
        }
        if (event.target.closest('[data-proposal-back]')) showProposalStep(activeProposalStep - 1, true);
      });
      publicProposalForm.addEventListener('input', updateProposalCompletion);
      publicProposalForm.addEventListener('change', updateProposalCompletion);
      publicProposalForm.addEventListener('submit', (event) => {
        const invalidField = [...publicProposalForm.querySelectorAll('[required]')].find((field) => !field.disabled && !field.checkValidity());
        if (!invalidField) return;
        event.preventDefault();
        const invalidPane = invalidField.closest('[data-proposal-step]');
        const invalidStep = proposalStepPanes.indexOf(invalidPane);
        if (invalidStep >= 0) showProposalStep(invalidStep, true);
        window.requestAnimationFrame(() => invalidField.reportValidity());
      });
      updateProposalCompletion();

      publicProposalForm.addEventListener('keydown', (event) => {
        if (!event.target.matches('[data-digits-only]') || event.ctrlKey || event.metaKey || event.altKey) return;
        if (event.key.length === 1 && !/\d/.test(event.key)) event.preventDefault();
      });
      publicProposalForm.addEventListener('input', (event) => {
        const field = event.target;
        if (!field.matches('[data-digits-only]')) return;

        const caretPosition = field.selectionStart ?? field.value.length;
        const digitsBeforeCaret = field.value.slice(0, caretPosition).replace(/\D/g, '').length;
        const digitsOnlyValue = field.value.replace(/\D/g, '');
        if (field.value !== digitsOnlyValue) {
          field.value = digitsOnlyValue;
          field.setSelectionRange(digitsBeforeCaret, digitsBeforeCaret);
        }
        updateProposalCompletion();
      });
      publicProposalForm.querySelectorAll('[data-digits-only]').forEach((field) => {
        field.value = field.value.replace(/\D/g, '');
      });
      let nextProposalItemIndex = [...itemList.querySelectorAll('input[name$="[name]"]')]
        .reduce((nextIndex, field) => Math.max(nextIndex, Number(field.name.match(/^items\[(\d+)\]/)?.[1] ?? -1) + 1), 0);

      const recalculateItems = () => {
        const total = [...itemList.querySelectorAll('input[name$="[requested_amount]"]')]
          .reduce((sum, field) => sum + (Number(field.value) || 0), 0);
        itemTotal.textContent = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(total);
        updateProposalCompletion();
      };

      document.getElementById('addProposalItem').addEventListener('click', () => {
        const index = nextProposalItemIndex++;
        const row = document.createElement('div');
        row.className = 'proposal-item-entry';
        row.innerHTML = `<div class="proposal-item-fields"><label>Nama kebutuhan <input name="items[${index}][name]" placeholder="Contoh: Sensor dan komponen" maxlength="255" required></label><label>Harga (Rp)<input name="items[${index}][requested_amount]" type="text" inputmode="numeric" pattern="[0-9]*" data-digits-only placeholder="0" required></label><label class="proposal-item-description">Kegunaan item<textarea name="items[${index}][description]" rows="2" maxlength="5000" placeholder="Jelaskan alasan kebutuhan item ini" required></textarea></label></div><button class="proposal-item-remove" type="button" aria-label="Hapus kebutuhan">Hapus item</button>`;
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

      document.querySelectorAll('.showcase-card').forEach((element, index) => {
        element.style.setProperty('--reveal-delay', `${(index % 3) * 90}ms`);
      });
      document.querySelectorAll('.timeline-card').forEach((element, index) => {
        element.style.setProperty('--reveal-delay', `${index * 130}ms`);
      });

      const revealSelector = [
        '[data-reveal]',
        '.landing-header .brand', '.landing-nav a', '.header-note',
        'main h1', 'main h2', 'main h3', 'main h4', 'main p', 'main img',
        'main a', 'main button:not(.showcase-progress-step)', 'main label:not(.upload-zone)',
        'main input:not([type="file"])', 'main textarea', 'main select', 'main .eyebrow',
        'main .timeline-marker', 'main .timeline-meta', 'main .showcase-heading',
        'main .showcase-tags span', 'main .section-summary-label', 'main .hero-proof > span',
        'main .featured-status', 'main .featured-photo-label', 'main .featured-index',
        'main .feature-points span', 'main .application-quickfacts > div',
        'main .upload-zone', 'main .upload-icon', 'main .upload-title', 'main .upload-subtitle',
        'main .proposal-step-count', 'main .proposal-character-count', 'main .proposal-item-total',
        'main .proposal-step-actions > span', 'main .proposal-wizard-heading > *', 'main .proposal-step-heading > *',
        '.landing-footer .footer-brand', '.landing-footer .footer-inner > span',
      ].join(',');
      const hasRevealParent = (element) => Boolean(element.parentElement?.closest('[data-reveal]'));
      const revealTargets = [...document.querySelectorAll(revealSelector)].filter((element) => !hasRevealParent(element));
      if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const observedRevealTargets = new WeakSet();
        const observer = new IntersectionObserver((entries) => entries.forEach((entry) => {
          entry.target.classList.toggle('is-visible', entry.isIntersecting);
        }), { threshold: 0.12 });
        const observeRevealTargets = (root) => {
          const targets = [];
          if (root instanceof Element && root.matches(revealSelector)) targets.push(root);
          if (root.querySelectorAll) targets.push(...root.querySelectorAll(revealSelector));
          targets.forEach((element) => {
            if (hasRevealParent(element)) return;
            if (observedRevealTargets.has(element)) return;
            observedRevealTargets.add(element);
            element.setAttribute('data-reveal', '');
            observer.observe(element);
          });
        };
        observeRevealTargets(document);
        new MutationObserver((records) => records.forEach((record) => record.addedNodes.forEach((node) => {
          if (node instanceof Element) observeRevealTargets(node);
        }))).observe(document.body, { childList: true, subtree: true });
      } else {
        revealTargets.forEach((element) => element.classList.add('is-visible'));
      }

      if (window.location.hash === '#pengajuan') document.getElementById('email').focus({ preventScroll: true });

      // Keep the full custom cursor scoped to mouse and other fine-pointer devices.
      const canUseCustomCursor = window.matchMedia('(any-pointer: fine)').matches;
      const cursorRing = document.querySelector('.cursor-ring');
      const cursorDot = document.querySelector('.cursor-dot');
      const cursorRipple = document.querySelector('.cursor-ripple');
      const cursorSpotlight = document.querySelector('.cursor-spotlight');
      const cursorTrailDots = [...document.querySelectorAll('.cursor-trail-dot')];
      const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      const isEditableTarget = (target) => target instanceof Element && Boolean(target.closest('input, textarea, select, [contenteditable="true"]'));
      document.addEventListener('selectstart', (event) => {
        if (!isEditableTarget(event.target)) event.preventDefault();
      });
      document.addEventListener('copy', (event) => {
        if (!isEditableTarget(event.target)) event.preventDefault();
      });

      if (canUseCustomCursor) {
        if (window.matchMedia('(pointer: fine)').matches) {
          document.documentElement.classList.add('cursor-enhanced');
        }

        let pointerX = -100;
        let pointerY = -100;
        let ringX = pointerX;
        let ringY = pointerY;
        let cursorFrame = 0;
        let pointerIsInside = false;
        let cursorIsPressed = false;
        let activeMagneticElement = null;
        let magneticElements = [...document.querySelectorAll('.magnetic')];
        let lastPointerTarget = document.body;
        let lastPointerSampleX = null;
        let lastPointerSampleY = null;
        let lastPointerMoveAt = 0;
        let lastTrailAt = 0;
        let trailIndex = 0;
        let cursorAngle = 0;
        let targetStretch = 1;
        let targetSquish = 1;
        let currentStretch = 1;
        let currentSquish = 1;
        let rippleTimer;

        const interactiveSelector = 'a, button, select, label, [role="button"], .clickable, [data-showcase-track], input[type="submit"], input[type="button"], summary';
        const getElement = (target, selector) => target instanceof Element ? target.closest(selector) : null;

        const updateCursorMode = () => {
          const disabledTarget = getElement(lastPointerTarget, '[disabled], [aria-disabled="true"], .disabled, .not-allowed');
          const interactiveTarget = getElement(lastPointerTarget, interactiveSelector);
          const isLoading = document.body.classList.contains('is-loading')
            || document.body.classList.contains('loading')
            || Boolean(getElement(lastPointerTarget, '.loading'));
          const mode = isLoading
            ? 'loading'
            : disabledTarget
              ? 'disabled'
              : interactiveTarget
                ? 'interactive'
                : 'idle';

          cursorRing.classList.remove('is-interactive', 'is-loading', 'is-disabled');
          if (mode !== 'idle') cursorRing.classList.add(`is-${mode}`);
          cursorRing.querySelector('.cursor-state-icon').textContent = mode === 'disabled'
            ? '\u00D7'
            : mode === 'interactive'
              ? interactiveTarget.matches('[data-showcase-track]') ? '\u2194' : '\u2197'
              : '';
        };

        const animateCursor = () => {
          if (cursorIsPressed) {
            ringX = pointerX;
            ringY = pointerY;
          } else {
            ringX += (pointerX - ringX) * 0.2;
            ringY += (pointerY - ringY) * 0.2;
          }
          if (performance.now() - lastPointerMoveAt > 70) {
            targetStretch = 1;
            targetSquish = 1;
          }
          currentStretch += (targetStretch - currentStretch) * 0.18;
          currentSquish += (targetSquish - currentSquish) * 0.18;
          cursorRing.style.setProperty('--cursor-x', `${ringX}px`);
          cursorRing.style.setProperty('--cursor-y', `${ringY}px`);
          cursorRing.style.setProperty('--cursor-angle', `${cursorAngle}deg`);
          cursorRing.style.setProperty('--cursor-stretch', currentStretch.toFixed(3));
          cursorRing.style.setProperty('--cursor-squish', currentSquish.toFixed(3));
          cursorDot.style.setProperty('--cursor-x', `${pointerX}px`);
          cursorDot.style.setProperty('--cursor-y', `${pointerY}px`);

          const ringIsSettled = Math.abs(pointerX - ringX) < 0.2 && Math.abs(pointerY - ringY) < 0.2;
          const shapeIsSettled = Math.abs(currentStretch - 1) < 0.005 && Math.abs(currentSquish - 1) < 0.005;
          if ((!ringIsSettled || !shapeIsSettled) && pointerIsInside) {
            cursorFrame = window.requestAnimationFrame(animateCursor);
          } else {
            cursorFrame = 0;
          }
        };

        const scheduleCursorAnimation = () => {
          if (!cursorFrame) cursorFrame = window.requestAnimationFrame(animateCursor);
        };

        const clearMagneticTarget = () => {
          if (!activeMagneticElement) return;
          activeMagneticElement.classList.remove('is-magnetic-active');
          activeMagneticElement.style.removeProperty('--magnetic-x');
          activeMagneticElement.style.removeProperty('--magnetic-y');
          activeMagneticElement = null;
        };

        const hideCursor = () => {
          pointerIsInside = false;
          cursorIsPressed = false;
          cursorRing.classList.remove('is-pressed', 'is-interactive', 'is-loading', 'is-disabled');
          cursorSpotlight.classList.remove('is-active');
          document.documentElement.classList.remove('cursor-enhanced', 'cursor-mouse-active');
          clearMagneticTarget();
        };

        document.addEventListener('pointermove', (event) => {
          if (event.pointerType !== 'mouse') return;

          const now = performance.now();
          const deltaX = lastPointerSampleX === null ? 0 : event.clientX - lastPointerSampleX;
          const deltaY = lastPointerSampleY === null ? 0 : event.clientY - lastPointerSampleY;
          const movementDistance = Math.hypot(deltaX, deltaY);
          const elapsed = Math.max(now - lastPointerMoveAt, 8);
          if (movementDistance > 0.1) {
            cursorAngle = Math.atan2(deltaY, deltaX) * (180 / Math.PI);
            const stretchAmount = prefersReducedMotion ? 0 : Math.min(0.3, (movementDistance / elapsed) * 0.11);
            targetStretch = 1 + stretchAmount;
            targetSquish = 1 - stretchAmount * 0.48;
          }
          lastPointerSampleX = event.clientX;
          lastPointerSampleY = event.clientY;
          lastPointerMoveAt = now;
          pointerX = event.clientX;
          pointerY = event.clientY;
          pointerIsInside = true;
          lastPointerTarget = event.target;
          document.documentElement.classList.add('cursor-enhanced', 'cursor-mouse-active');
          cursorSpotlight.classList.add('is-active');
          cursorSpotlight.style.setProperty('--spotlight-x', `${pointerX}px`);
          cursorSpotlight.style.setProperty('--spotlight-y', `${pointerY}px`);
          updateCursorMode();

          if (!prefersReducedMotion && movementDistance > 9 && now - lastTrailAt > 55) {
            const trailDot = cursorTrailDots[trailIndex];
            trailIndex = (trailIndex + 1) % cursorTrailDots.length;
            trailDot.style.setProperty('--trail-x', `${pointerX}px`);
            trailDot.style.setProperty('--trail-y', `${pointerY}px`);
            trailDot.classList.remove('is-active');
            void trailDot.offsetWidth;
            trailDot.classList.add('is-active');
            lastTrailAt = now;
          }

          const nearbyMagneticTarget = magneticElements
            .map((element) => ({ element, bounds: element.getBoundingClientRect() }))
            .filter(({ bounds }) => pointerX >= bounds.left - 48 && pointerX <= bounds.right + 48 && pointerY >= bounds.top - 48 && pointerY <= bounds.bottom + 48)
            .sort((first, second) => {
              const firstDistance = Math.hypot(pointerX - (first.bounds.left + first.bounds.width / 2), pointerY - (first.bounds.top + first.bounds.height / 2));
              const secondDistance = Math.hypot(pointerX - (second.bounds.left + second.bounds.width / 2), pointerY - (second.bounds.top + second.bounds.height / 2));
              return firstDistance - secondDistance;
            })[0] || null;
          const magneticElement = nearbyMagneticTarget?.element || null;
          if (magneticElement !== activeMagneticElement) {
            clearMagneticTarget();
            activeMagneticElement = magneticElement;
            activeMagneticElement?.classList.add('is-magnetic-active');
          }
          if (activeMagneticElement) {
            const bounds = nearbyMagneticTarget.bounds;
            const offsetX = (pointerX - (bounds.left + bounds.width / 2)) / Math.max(bounds.width / 2 + 48, 1);
            const offsetY = (pointerY - (bounds.top + bounds.height / 2)) / Math.max(bounds.height / 2 + 48, 1);
            const proximity = 1 - Math.min(1, Math.hypot(offsetX, offsetY));
            const strength = 9 * proximity;
            activeMagneticElement.style.setProperty('--magnetic-x', `${offsetX * strength}px`);
            activeMagneticElement.style.setProperty('--magnetic-y', `${offsetY * strength}px`);
          }

          scheduleCursorAnimation();
        });

        document.addEventListener('pointerleave', (event) => {
          if (!event.pointerType || event.pointerType === 'mouse') hideCursor();
        });
        document.addEventListener('touchstart', hideCursor, { passive: true });

        document.addEventListener('pointerdown', (event) => {
          if (event.pointerType !== 'mouse' || event.button !== 0) return;
          cursorIsPressed = true;
          pointerX = event.clientX;
          pointerY = event.clientY;
          ringX = pointerX;
          ringY = pointerY;
          pointerIsInside = true;
          lastPointerTarget = event.target;
          document.documentElement.classList.add('cursor-enhanced', 'cursor-mouse-active');
          cursorRing.style.setProperty('--cursor-x', `${pointerX}px`);
          cursorRing.style.setProperty('--cursor-y', `${pointerY}px`);
          cursorDot.style.setProperty('--cursor-x', `${pointerX}px`);
          cursorDot.style.setProperty('--cursor-y', `${pointerY}px`);
          cursorSpotlight.classList.add('is-active');
          cursorSpotlight.style.setProperty('--spotlight-x', `${pointerX}px`);
          cursorSpotlight.style.setProperty('--spotlight-y', `${pointerY}px`);
          targetStretch = 1;
          targetSquish = 1;
          updateCursorMode();
          cursorRing.classList.add('is-pressed');
          cursorDot.classList.remove('is-pressed');
          void cursorDot.offsetWidth;
          cursorDot.classList.add('is-pressed');
          cursorRipple.style.left = `${event.clientX}px`;
          cursorRipple.style.top = `${event.clientY}px`;
          cursorRipple.classList.remove('is-active');
          void cursorRipple.offsetWidth;
          cursorRipple.classList.add('is-active');
          window.clearTimeout(rippleTimer);
          rippleTimer = window.setTimeout(() => cursorRipple.classList.remove('is-active'), 650);
          scheduleCursorAnimation();
        });

        const releaseCursorPress = () => {
          cursorIsPressed = false;
          cursorRing.classList.remove('is-pressed');
          scheduleCursorAnimation();
        };
        document.addEventListener('pointerup', releaseCursorPress);
        document.addEventListener('pointercancel', releaseCursorPress);

        document.addEventListener('focusin', (event) => {
          lastPointerTarget = event.target;
          updateCursorMode();
        });
        document.addEventListener('focusout', (event) => {
          lastPointerTarget = event.relatedTarget instanceof Element ? event.relatedTarget : document.body;
          updateCursorMode();
        });

        new MutationObserver((records) => {
          const pageRecords = records.filter((record) => !getElement(record.target, '.custom-cursor'));
          if (!pageRecords.length) return;
          if (pageRecords.some((record) => record.type === 'childList')) {
            magneticElements = [...document.querySelectorAll('.magnetic')];
          }
          updateCursorMode();
        }).observe(document.body, { attributes: true, attributeFilter: ['class', 'disabled', 'aria-disabled'], childList: true, subtree: true });

        publicProposalForm.addEventListener('submit', () => document.body.classList.add('is-loading'));
      }
    })();
  </script>
</body>
</html>
