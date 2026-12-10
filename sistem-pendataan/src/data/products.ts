import { Product } from '../types/product';

export const CATEGORY_DEFINITIONS = [
  {
    id: 'AI' as const,
    name: 'AI',
    fullName: 'Artificial Intelligence',
    description: 'Sistem visi komputer, pengenalan pola biometrik, dan kecerdasan analitik real-time.',
  },
  {
    id: 'Machine Learning' as const,
    name: 'Machine Learning',
    fullName: 'Machine Learning',
    description: 'Pemodelan prediktif berbasis data historis, klasifikasi, dan optimasi keputusan.',
  },
  {
    id: 'AIoT' as const,
    name: 'AIoT',
    fullName: 'Artificial Intelligence of Things',
    description: 'Integrasi jaringan sensor cerdas, edge computing, dan pemantauan telemetri lapangan.',
  },
  {
    id: 'Robotika' as const,
    name: 'Robotika',
    fullName: 'Robotika & Otomasi',
    description: 'Platform robot bergerak otonom, navigasi LiDAR, dan aktuator industri presisi.',
  },
  {
    id: 'Software & Applications' as const,
    name: 'Software & Applications',
    fullName: 'Software & Applications',
    description: 'Website, aplikasi, dan sistem informasi.',
  },
  {
    id: 'Interactive Media & Games' as const,
    name: 'Interactive Media & Games',
    fullName: 'Interactive Media & Games',
    description: 'Game edukasi dan media interaktif.',
  },
];

export const DEVELOPMENT_STATUS_META: Record<
  Product['development_status'],
  {
    label: string;
    labelId: string;
    bgClass: string;
    textClass: string;
    borderClass: string;
    dotClass: string;
  }
> = {
  Concept: {
    label: 'Concept',
    labelId: 'Konsep (Concept)',
    bgClass: 'bg-slate-100',
    textClass: 'text-slate-700',
    borderClass: 'border-slate-300',
    dotClass: 'bg-slate-500',
  },
  Prototype: {
    label: 'Prototype',
    labelId: 'Prototype',
    bgClass: 'bg-blue-50',
    textClass: 'text-blue-700',
    borderClass: 'border-blue-200',
    dotClass: 'bg-blue-600',
  },
  Testing: {
    label: 'Testing',
    labelId: 'Uji Coba (Testing)',
    bgClass: 'bg-amber-50',
    textClass: 'text-amber-800',
    borderClass: 'border-amber-200',
    dotClass: 'bg-amber-500',
  },
  Revision: {
    label: 'Revision',
    labelId: 'Revisi (Revision)',
    bgClass: 'bg-purple-50',
    textClass: 'text-purple-700',
    borderClass: 'border-purple-200',
    dotClass: 'bg-purple-600',
  },
  Completed: {
    label: 'Completed',
    labelId: 'Selesai (Completed)',
    bgClass: 'bg-emerald-50',
    textClass: 'text-emerald-800',
    borderClass: 'border-emerald-200',
    dotClass: 'bg-emerald-600',
  },
  'Not Completed': {
    label: 'Not Completed',
    labelId: 'Belum Selesai (Not Completed)',
    bgClass: 'bg-red-50',
    textClass: 'text-red-700',
    borderClass: 'border-red-200',
    dotClass: 'bg-red-600',
  },
  Inactive: {
    label: 'Inactive',
    labelId: 'Tidak Aktif (Inactive)',
    bgClass: 'bg-zinc-200',
    textClass: 'text-zinc-800',
    borderClass: 'border-zinc-300',
    dotClass: 'bg-zinc-600',
  },
};

export const PRODUCTS_DATA: Product[] = [
  {
    id: 1,
    product_id: 'AIC-2025-001',
    name: 'AI Object Detection System',
    slug: 'ai-object-detection-system',
    category: 'AI',
    short_description:
      'Sistem inspeksi visual berbasis edge AI untuk deteksi cacat komponen manufaktur secara real-time dengan latensi rendah.',
    description: {
      background:
        'Lini produksi manufaktur presisi sering menghadapi kendala inspeksi kualitas manual yang memakan waktu serta rentan terhadap kelelahan operator, terutama pada komponen mekanik berukuran kecil.',
      problem:
        'Keterlambatan identifikasi cacat permukaan dan ketidakkonsistenan toleransi dimensi menyebabkan tingginya tingkat produk gagal lolos ke tahap perakitan akhir.',
      concept:
        'Menggabungkan kamera optik resolusi tinggi dengan modul komputasi edge neural engine untuk melakukan klasifikasi dan deteksi objek langsung di meja inspeksi tanpa ketergantungan pada server cloud.',
      technologies: ['YOLOv9 Custom Quantized', 'NVIDIA TensorRT', 'OpenCV C++', 'Edge Inference Module', 'REST Telemetry API'],
      advantages: [
        'Pemrosesan frame real-time hingga 60 FPS pada perangkat edge.',
        'Akurasi klasifikasi komponen mencapai 98,4% dalam uji laboratorium terkontrol.',
        'Operasi luring penuh untuk menjaga keamanan data desain industri.',
      ],
    },
    main_function_summary:
      'Sistem ini berfungsi untuk mendeteksi posisi, orientasi, dan jenis komponen mekanik secara real-time pada lini inspeksi sekaligus mengidentifikasi cacat permukaan seperti goresan maupun retak mikro, mencatat log visual anomali berstempel waktu, serta mengirimkan sinyal pemicu ke aktuator penyortiran otomatis melalui jaringan Ethernet industri.',
    main_function: [
      'Mendeteksi posisi, orientasi, dan klasifikasi komponen mekanik pada konveyor atau meja inspeksi.',
      'Mengidentifikasi anomali permukaan seperti goresan, retak mikro, dan ketidaksesuaian geometri.',
      'Mencatat log inspeksi otomatis lengkap dengan stempel waktu dan tangkapan visual anomali.',
      'Mengirimkan sinyal pemicu ke sistem aktuator penyortiran otomatis melalui protokol Ethernet industri.',
    ],
    working_principle: {
      input: 'Aliran video optik 4K dari kamera industri dengan pencahayaan terkalibrasi.',
      process: 'Pra-pemrosesan citra, normalisasi pencahayaan, dan ekstraksi fitur bounding-box multi-skala.',
      system: 'Model visi komputer terkuantisasi berjalan di atas akselerator TensorRT pada unit edge.',
      output: 'Koordinat objek, kelas komponen, skor kepercayaan, dan status lulus/gagal inspeksi.',
      final_result: 'Laporan kendali mutu terstruktur dan sinyal kendali penyortiran lini produksi.',
    },
    image: '/src/assets/images/ai_object_detection_1796107193927.jpg',
    gallery: [
      {
        id: 'g-1-1',
        title: 'Unit Kamera Inspeksi Edge',
        caption: 'Perangkat keras utama di atas meja uji komponen mekanik.',
        image: '/src/assets/images/ai_object_detection_1796107193927.jpg',
      },
      {
        id: 'g-1-2',
        title: 'Diagram Pipeline Inferensi',
        caption: 'Arsitektur pemrosesan citra optik menuju aktuator penyortiran.',
        plateType: 'architecture',
      },
      {
        id: 'g-1-3',
        title: 'Antarmuka Kalibrasi Visi',
        caption: 'Visualisasi bounding box dan toleransi dimensi pada unit monitor.',
        plateType: 'vision',
      },
    ],
    video_url: 'demo://ai-object-detection',
    video_title: 'Demonstrasi Inspeksi Komponen Presisi 60 FPS',
    video_duration: '01:45',
    development_team: {
      name: 'Tim Computer Vision & Edge Systems',
      description:
        'Kelompok riset terapan yang berfokus pada optimasi model deep learning agar mampu berjalan efisien pada perangkat keras tertanam.',
      task_distribution:
        'Pembagian kerja mencakup kurasi dataset citra industri, pelatihan & kuantisasi model, perancangan enclosure optik, serta integrasi antarmuka pemantauan.',
      members: [
        {
          id: 'm-1',
          name: 'Dr. Hendra Wijaya',
          role: 'Lead Computer Vision Engineer',
          contribution: 'Perancangan arsitektur model deteksi dan optimasi TensorRT.',
          initials: 'HW',
        },
        {
          id: 'm-2',
          name: 'Nadia Kusuma, M.T.',
          role: 'Embedded Systems Engineer',
          contribution: 'Integrasi modul kamera industri dan komunikasi Ethernet.',
          initials: 'NK',
        },
        {
          id: 'm-3',
          name: 'Rizky Pratama',
          role: 'Dataset & QA Specialist',
          contribution: 'Anotasi dataset cacat manufaktur dan validasi akurasi uji.',
          initials: 'RP',
        },
      ],
    },
    development_start_date: '2024-03-10',
    development_end_date: '2025-01-22',
    engineer: 'Dr. Hendra Wijaya',
    responsible_team: {
      name: 'Prof. Ir. Bambang Santoso',
      position: 'Kepala Laboratorium Visi Komputer',
      division: 'Divisi Riset Kecerdasan Buatan Terapan',
      role: 'Penanggung Jawab Teknis & Validasi Riset',
      responsibility: 'Menjamin kesesuaian standar pengujian industri dan dokumentasi paten hasil riset.',
    },
    affiliation: {
      institution: 'AI Center — Pusat Riset & Inovasi Teknologi',
      university: 'Universitas Teknologi Nusantara',
      laboratory: 'Laboratorium Computer Vision & Embedded AI',
      research_partners: ['PT Presisi Mekanika Indonesia', 'Balai Standarisasi Industri'],
      organizations: ['Konsorsium Riset AI Manufaktur Nasional'],
    },
    haki_status: 'Terverifikasi HAKI',
    haki_number: 'EC00-2025-DEMO-0104 (Contoh Registrasi)',
    haki_type: 'Hak Cipta Program Komputer',
    haki_holder: 'AI Center — Universitas Teknologi Nusantara',
    haki_date: '2025-02-14',
    development_status: 'Completed',
    development_progress_note:
      'Seluruh tahapan pengembangan, kalibrasi optik, dan uji stabilitas selama 30 hari di lingkungan laboratorium telah selesai dan dinyatakan siap untuk implementasi mitra.',
    funding_source: 'AI Center',
    funding_note: 'Didanai melalui skema Hibah Pengembangan Produk Unggulan AI Center Tahun Anggaran 2024.',
    asset_ownership: 'Kampus',
    asset_owner: 'Universitas Teknologi Nusantara (AI Center)',
    asset_note: 'Seluruh kode sumber, model bobot terlatih, dan purwarupa perangkat keras tercatat sebagai aset inventaris resmi kampus.',
    is_featured: true,
    published_at: '2025-02-20',
    created_at: '2024-03-10',
    updated_at: '2026-01-12',
  },
  {
    id: 2,
    product_id: 'AIC-2025-002',
    name: 'Smart Agriculture Monitoring',
    slug: 'smart-agriculture-monitoring',
    category: 'AIoT',
    short_description:
      'Stasiun pemantauan rumah kaca berbasis AIoT bertenaga surya untuk analisis kelembaban tanah, iklim mikro, dan rekomendasi irigasi otomatis.',
    description: {
      background:
        'Pertanian presisi di rumah kaca memerlukan pengendalian parameter lingkungan yang konsisten untuk menjaga produktivitas tanaman hortikultura di tengah perubahan cuaca.',
      problem:
        'Pemantauan manual menggunakan alat ukur terpisah menyulitkan petani mendapatkan gambaran korelasi antara kelembaban media tanam, suhu kanopi, dan kebutuhan nutrisi.',
      concept:
        'Mengintegrasikan node sensor multi-parameter tahan cuaca dengan panel surya mandiri dan model AI ringan untuk memprediksi waktu irigasi paling efisien.',
      technologies: ['ESP32-S3 LoRaWAN', 'TinyML Moisture Predictor', 'Solar MPPT Controller', 'MQTT Broker', 'Time-Series Storage'],
      advantages: [
        'Mandiri energi dengan panel surya terintegrasi dan baterai cadangan 72 jam.',
        'Transmisi jarak jauh berbasis LoRa tanpa ketergantungan sinyal seluler di area kebun.',
        'Prediksi kebutuhan air adaptif berdasarkan pola evapotranspirasi lokal.',
      ],
    },
    main_function_summary:
      'Perangkat ini berfungsi memantau kelembaban tanah, pH media, suhu udara, kelembaban relatif, dan intensitas cahaya di dalam rumah kaca secara berkelanjutan, lalu menganalisis tren kekeringan menggunakan model prediktif lokal untuk memberikan rekomendasi penjadwalan irigasi tetes otomatis serta menyimpan riwayat data agroklimat harian.',
    main_function: [
      'Mengukur kelembaban tanah, pH media, suhu udara, kelembaban relatif, dan intensitas cahaya secara kontinu.',
      'Menganalisis tren kekeringan media tanam menggunakan model prediktif lokal.',
      'Memberikan rekomendasi penjadwalan irigasi tetes otomatis bagi pengelola rumah kaca.',
      'Menyimpan riwayat kondisi agroklimat harian untuk evaluasi siklus panen.',
    ],
    working_principle: {
      input: 'Sinyal analog dan digital dari probe tanah serta sensor mikroklimat rumah kaca.',
      process: 'Penyaringan derau sensor, agregasi interval 5 menit, dan normalisasi data lingkungan.',
      system: 'Mikrokontroler AIoT dengan inferensi TinyML serta pengiriman paket terenkripsi via LoRaWAN.',
      output: 'Indeks kelayakan kelembaban zona tanam dan status katup irigasi yang disarankan.',
      final_result: 'Efisiensi penggunaan air irigasi dan stabilitas kondisi tumbuh tanaman.',
    },
    image: '/src/assets/images/smart_agriculture_1796107193040.jpg',
    gallery: [
      {
        id: 'g-2-1',
        title: 'Unit Lapangan Rumah Kaca',
        caption: 'Instalasi stasiun sensor surya dengan probe kelembaban tanah.',
        image: '/src/assets/images/smart_agriculture_1796107193040.jpg',
      },
      {
        id: 'g-2-2',
        title: 'Skema Topologi LoRaWAN',
        caption: 'Alur telemetri dari node kebun ke gateway AI Center.',
        plateType: 'telemetry',
      },
    ],
    video_url: 'demo://smart-agriculture',
    video_title: 'Uji Lapangan Stasiun AIoT di Rumah Kaca Riset',
    video_duration: '02:10',
    development_team: {
      name: 'Tim Smart Agro & Embedded IoT',
      description:
        'Tim multidisiplin yang menggabungkan teknik elektro, ilmu komputer, dan agronomi terapan.',
      task_distribution:
        'Perancangan PCB tahan lembab, kalibrasi probe tanah, pemodelan TinyML, dan uji ketahanan lapangan.',
      members: [
        {
          id: 'm-4',
          name: 'Arif Budiman, M.Kom.',
          role: 'AIoT System Architect',
          contribution: 'Desain protokol komunikasi LoRaWAN dan arsitektur node.',
          initials: 'AB',
        },
        {
          id: 'm-5',
          name: 'Siti Rahmawati, S.P.',
          role: 'Agronomy Research Specialist',
          contribution: 'Kalibrasi ambang batas kelembaban untuk tanaman hortikultura.',
          initials: 'SR',
        },
        {
          id: 'm-6',
          name: 'Dimas Prasetyo',
          role: 'Hardware & Power Engineer',
          contribution: 'Perancangan sistem daya surya dan enclosure IP65.',
          initials: 'DP',
        },
      ],
    },
    development_start_date: '2025-01-15',
    development_end_date: null,
    engineer: 'Arif Budiman, M.Kom.',
    responsible_team: {
      name: 'Dr. Eng. Ratna Dewi',
      position: 'Koordinator Riset AIoT & Lingkungan',
      division: 'Divisi Sistem Cerdas Terdistribusi',
      role: 'Penanggung Jawab Uji Lapangan',
      responsibility: 'Mengawasi validasi data agroklimat bersama mitra kelompok tani binaan.',
    },
    affiliation: {
      institution: 'AI Center — Pusat Riset & Inovasi Teknologi',
      university: 'Universitas Teknologi Nusantara',
      laboratory: 'Laboratorium Internet of Things & Pertanian Cerdas',
      research_partners: ['Fakultas Teknologi Pertanian', 'Kebun Percobaan Agrotek'],
      organizations: ['Asosiasi Inovasi Agro-Digital'],
    },
    haki_status: 'Dalam proses pengajuan',
    haki_number: null,
    haki_type: null,
    haki_holder: null,
    haki_date: null,
    development_status: 'Testing',
    development_progress_note:
      'Sedang menjalani uji coba lapangan fase kedua di dua rumah kaca percobaan untuk memvalidasi akurasi prediksi pengairan pada musim kemarau.',
    funding_source: 'AI Center',
    funding_note: 'Pendanaan operasional riset dan fabrikasi 5 unit node uji berasal dari alokasi anggaran AI Center.',
    asset_ownership: 'Bersama',
    asset_owner: 'AI Center & Kebun Percobaan Agrotek',
    asset_note: 'Kepemilikan bersama antara AI Center sebagai pengembang teknologi dan mitra agrotek sebagai penyedia lahan uji dan dataset agronomi.',
    is_featured: true,
    published_at: '2025-09-05',
    created_at: '2025-01-15',
    updated_at: '2026-03-18',
  },
  {
    id: 3,
    product_id: 'AIC-2025-003',
    name: 'Autonomous Mobile Robot',
    slug: 'autonomous-mobile-robot',
    category: 'Robotika',
    short_description:
      'Platform robot bergerak otonom dengan pemetaan LiDAR SLAM 3D untuk logistik internal laboratorium dan fasilitas riset.',
    description: {
      background:
        'Mobilitas pengiriman sampel, komponen elektronik, dan peralatan antar ruang di fasilitas riset besar membutuhkan solusi transportasi internal yang aman dan otonom.',
      problem:
        'Sistem AGV konvensional memerlukan pita magnetik atau penanda lantai permanen sehingga sulit beradaptasi saat tata letak ruangan berubah.',
      concept:
        'Mengembangkan platform AMR beroda empat dengan sensor LiDAR 360 derajat, kamera kedalaman, dan perencanaan jalur dinamis berbasis ROS2.',
      technologies: ['ROS2 Humble', '3D LiDAR SLAM', 'Nav2 Stack', 'Depth Stereo Camera', 'BLDC Motor Controller'],
      advantages: [
        'Navigasi tanpa rel atau penanda lantai dengan penghindaran rintangan dinamis.',
        'Kapasitas angkut hingga 40 kg dengan sasis aluminium industri yang kokoh.',
        'Integrasi tombol henti darurat fisik dan zona perlambatan keselamatan otomatis.',
      ],
    },
    main_function_summary:
      'Robot bergerak otonom ini berfungsi memetakan denah ruangan secara mandiri menggunakan algoritma SLAM dan merencanakan rute bebas tabrakan antar titik tujuan, sehingga mampu mengangkut peralatan laboratorium hingga 40 kg secara stabil di koridor sempit sambil melaporkan posisi dan status baterai ke stasiun kontrol.',
    main_function: [
      'Memetakan denah ruangan secara otomatis menggunakan algoritma SLAM.',
      'Merencanakan rute optimal antar titik tujuan sambil menghindari pejalan kaki atau objek baru.',
      'Mengangkut peralatan laboratorium secara stabil pada koridor sempit.',
      'Melaporkan status baterai, posisi koordinat, dan riwayat misi ke stasiun kontrol.',
    ],
    working_principle: {
      input: 'Point cloud 3D dari pemindai LiDAR, data odometri roda, dan sensor inersia IMU.',
      process: 'Lokalisasi posisi real-time, pembentukan peta okupansi lokal, dan evaluasi rintangan dinamis.',
      system: 'Komputer onboard berbasis ROS2 Nav2 mengirim perintah kecepatan ke pengendali motor BLDC.',
      output: 'Vektor kecepatan linear dan angular serta profil lintasan bebas tabrakan.',
      final_result: 'Pergerakan robot yang mulus dari titik asal ke titik tujuan di dalam gedung.',
    },
    image: '/src/assets/images/autonomous_mobile_robot_1796107194349.jpg',
    gallery: [
      {
        id: 'g-3-1',
        title: 'Sasis Utama AMR-100',
        caption: 'Tampak perspektif unit robot dengan modul LiDAR di bagian atas.',
        image: '/src/assets/images/autonomous_mobile_robot_1796107194349.jpg',
      },
      {
        id: 'g-3-2',
        title: 'Arsitektur Navigasi ROS2',
        caption: 'Diagram alir SLAM, Costmap, dan pengendalian aktuator roda.',
        plateType: 'architecture',
      },
    ],
    video_url: 'demo://autonomous-mobile-robot',
    video_title: 'Uji Navigasi Otonom & Penghindaran Rintangan',
    video_duration: '02:32',
    development_team: {
      name: 'Tim Mekatronika & Robotika Otonom',
      description:
        'Tim insinyur robotika yang menangani desain mekanik, kelistrikan daya, dan sistem navigasi otonom.',
      task_distribution:
        'Fabrikasi sasis, pemrograman firmware motor, integrasi middleware ROS2, dan kalibrasi sensor LiDAR.',
      members: [
        {
          id: 'm-7',
          name: 'Fajar Nugroho, M.T.',
          role: 'Lead Robotics Engineer',
          contribution: 'Implementasi SLAM, Nav2, dan penyetelan kontrol gerak.',
          initials: 'FN',
        },
        {
          id: 'm-8',
          name: 'Bagas Prakoso',
          role: 'Mechanical & CAD Designer',
          contribution: 'Desain sasis aluminium, suspensi, dan dudukan sensor.',
          initials: 'BP',
        },
        {
          id: 'm-9',
          name: 'Tania Putri',
          role: 'Embedded Firmware Developer',
          contribution: 'Pengendali motor BLDC berbasis CAN-Bus dan sistem manajemen baterai.',
          initials: 'TP',
        },
      ],
    },
    development_start_date: '2025-02-01',
    development_end_date: null,
    engineer: 'Fajar Nugroho, M.T.',
    responsible_team: {
      name: 'Ir. Gunawan Halim, M.Sc.',
      position: 'Kepala Laboratorium Robotika',
      division: 'Divisi Sistem Otonom & Mekatronika',
      role: 'Penanggung Jawab Keselamatan & Integrasi',
      responsibility: 'Mengawasi protokol keselamatan navigasi robot di area koridor aktif.',
    },
    affiliation: {
      institution: 'AI Center — Pusat Riset & Inovasi Teknologi',
      university: 'Universitas Teknologi Nusantara',
      laboratory: 'Laboratorium Robotika & Otomasi Industri',
      research_partners: ['Pusat Riset Mekatronika Terapan'],
      organizations: ['Klaster Riset Otomasi Kampus'],
    },
    haki_status: 'Dalam proses pengajuan',
    haki_number: null,
    haki_type: null,
    haki_holder: null,
    haki_date: null,
    development_status: 'Prototype',
    development_progress_note:
      'Purwarupa generasi pertama telah berjalan stabil di lantai laboratorium; pengembangan berikutnya berfokus pada integrasi dok pengisian daya otomatis.',
    funding_source: 'AI Center',
    funding_note: 'Didukung penuh oleh pendanaan pengadaan komponen riset strategis AI Center.',
    asset_ownership: 'Kampus',
    asset_owner: 'Universitas Teknologi Nusantara',
    asset_note: 'Aset perangkat keras purwarupa dan desain mekanik merupakan milik institusi kampus.',
    is_featured: true,
    published_at: '2025-11-12',
    created_at: '2025-02-01',
    updated_at: '2026-04-02',
  },
  {
    id: 4,
    product_id: 'AIC-2024-004',
    name: 'AI-Based Face Recognition',
    slug: 'ai-based-face-recognition',
    category: 'AI',
    short_description:
      'Terminal akses biometrik berbasis pengenalan wajah dual-lensa dengan deteksi keaktifan (anti-spoofing) untuk gedung perkantoran.',
    description: {
      background:
        'Sistem akses kartu RFID tradisional rawan dipindahtangankan, hilang, atau diduplikasi sehingga tidak optimal untuk ruang laboratorium dan arsip sensitif.',
      problem:
        'Banyak sistem pengenalan wajah standar mudah dikelabui oleh foto cetak atau layar ponsel serta melambat saat kondisi cahaya belakang (backlight) kuat.',
      concept:
        'Merancang terminal dinding ringkas dengan kamera RGB + Inframerah untuk memverifikasi identitas sekaligus memastikan keaslian wajah tiga dimensi secara instan.',
      technologies: ['ArcFace Embedding', 'IR Liveness Detection', 'ONNX Runtime', 'AES-256 Template Vault', 'Wiegand / OSDP Interface'],
      advantages: [
        'Waktu verifikasi di bawah 350 milidetik dari jarak 0,5 hingga 1,5 meter.',
        'Proteksi anti-spoofing berbasis sensor inframerah terhadap foto dan video.',
        'Penyimpanan vektor fitur terenkripsi tanpa menyimpan foto wajah mentah.',
      ],
    },
    main_function_summary:
      'Terminal akses biometrik ini berfungsi memverifikasi identitas personel secara nirsentuh pada pintu ruang laboratorium dengan proteksi anti-spoofing untuk menolak foto maupun rekaman layar, sekaligus mengendalikan relai kunci pintu elektrik dan mencatat log kehadiran secara teraudit.',
    main_function: [
      'Memverifikasi identitas personel secara nirsentuh pada pintu akses laboratorium.',
      'Menolak upaya akses tidak sah menggunakan foto, topeng, atau rekaman layar.',
      'Mengirimkan sinyal pembuka kunci elektrik melalui modul relai terisolasi.',
      'Mencatat log kehadiran dan riwayat akses secara teraudit.',
    ],
    working_principle: {
      input: 'Pasangan citra sinkron dari kamera optik RGB dan sensor inframerah dekat (NIR).',
      process: 'Penyelarasan titik wajah (landmark alignment) dan uji kedalaman anti-spoofing.',
      system: 'Ekstraktor fitur ArcFace mencocokkan vektor 512-dimensi dengan basis data lokal terenkripsi.',
      output: 'Hasil verifikasi identitas terotorisasi beserta skor kemiripan biometrik.',
      final_result: 'Pelepasan kunci pintu otomatis dan pencatatan log akses aman.',
    },
    image: '/src/assets/images/face_recognition_terminal_1796107194143.jpg',
    gallery: [
      {
        id: 'g-4-1',
        title: 'Terminal Dinding Terpasang',
        caption: 'Perangkat akses biometrik terpasang pada dinding lobi gedung riset.',
        image: '/src/assets/images/face_recognition_terminal_1796107194143.jpg',
      },
      {
        id: 'g-4-2',
        title: 'Alur Verifikasi Liveness',
        caption: 'Proses validasi dual-sensor RGB dan NIR sebelum pencocokan vektor.',
        plateType: 'vision',
      },
    ],
    video_url: null,
    development_team: {
      name: 'Tim Biometric & Security AI',
      description:
        'Kelompok pengembang independen yang bermitra dalam ekosistem inkubasi AI Center untuk solusi keamanan biometrik.',
      task_distribution:
        'Optimasi model embedding wajah, perancangan modul anti-spoofing NIR, dan integrasi perangkat keras akses pintu.',
      members: [
        {
          id: 'm-10',
          name: 'Kevin Mahendra, S.Kom.',
          role: 'Biometric AI Lead',
          contribution: 'Pelatihan model anti-spoofing dan optimasi ONNX Runtime.',
          initials: 'KM',
        },
        {
          id: 'm-11',
          name: 'Clara Yosephine',
          role: 'Security & Hardware Integrator',
          contribution: 'Enkripsi penyimpanan vektor dan antarmuka kontrol pintu.',
          initials: 'CY',
        },
      ],
    },
    development_start_date: '2024-05-20',
    development_end_date: '2024-12-10',
    engineer: 'Kevin Mahendra, S.Kom.',
    responsible_team: {
      name: 'Dr. Hendra Wijaya',
      position: 'Pembina Inkubasi Produk AI Center',
      division: 'Divisi Visi Komputer & Keamanan Digital',
      role: 'Penanggung Jawab Evaluasi Keamanan',
      responsibility: 'Memastikan kepatuhan privasi data biometrik dan keandalan perangkat di lapangan.',
    },
    affiliation: {
      institution: 'AI Center — Inkubator Inovasi Mandiri',
      university: 'Universitas Teknologi Nusantara',
      laboratory: 'Laboratorium Keamanan Sistem & Biometrik',
      research_partners: ['Unit Keamanan Fasilitas Kampus'],
      organizations: ['Komunitas Pengembang AI Terapan'],
    },
    haki_status: 'Terverifikasi HAKI',
    haki_number: 'EC00-2024-DEMO-0891 (Contoh Registrasi)',
    haki_type: 'Hak Cipta Perangkat Lunak Biometrik',
    haki_holder: 'Kevin Mahendra',
    haki_date: '2024-12-28',
    development_status: 'Completed',
    development_progress_note:
      'Versi produksi telah terpasang pada pintu masuk ruang laboratorium AI Center untuk evaluasi harian.',
    funding_source: 'Mandiri',
    funding_note: 'Pengembangan awal dan fabrikasi purwarupa didanai secara mandiri oleh tim inventor melalui program inkubasi AI Center.',
    asset_ownership: 'Pribadi',
    asset_owner: 'Kevin Mahendra (Inventor Utama)',
    asset_note: 'Hak kekayaan intelektual dan aset perangkat lunak dimiliki oleh pengembang pribadi dengan lisensi penggunaan uji coba di AI Center.',
    is_featured: true,
    published_at: '2025-01-10',
    created_at: '2024-05-20',
    updated_at: '2025-11-30',
  },
  {
    id: 5,
    product_id: 'AIC-2025-005',
    name: 'Smart Surveillance System',
    slug: 'smart-surveillance-system',
    category: 'AI',
    short_description:
      'Platform analitik video multi-kamera untuk deteksi intrusi zona terlarang, kerumunan, dan perilaku anomali secara terpusat.',
    description: {
      background:
        'Pengawasan puluhan kamera CCTV secara manual oleh petugas keamanan memiliki tingkat kelelahan tinggi sehingga insiden penting kerap terlewat.',
      problem:
        'Sistem perekaman konvensional hanya bersifat pasif untuk penelusuran pasca-kejadian tanpa kemampuan peringatan dini real-time.',
      concept:
        'Menghadirkan mesin analitik video terpusat yang memproses aliran RTSP dari kamera eksisting untuk mendeteksi pelanggaran zona dan anomali aktivitas.',
      technologies: ['DeepStream SDK', 'Multi-Camera Tracking', 'RTSP / ONVIF Pipeline', 'PostgreSQL Event Log', 'WebSocket Alert Engine'],
      advantages: [
        'Kompatibel dengan infrastruktur kamera IP/ONVIF yang sudah terpasang.',
        'Penandaan zona poligon fleksibel per kamera melalui antarmuka web.',
        'Mengurangi beban pemantauan manual dengan penyaringan klip kejadian relevan.',
      ],
    },
    main_function_summary:
      'Platform analitik video ini berfungsi memantau berbagai aliran kamera pengawas secara simultan untuk mendeteksi objek manusia dan kendaraan, mengirimkan peringatan dini apabila terjadi intrusi zona terlarang di luar jam operasional, melakukan pelacakan lintas-kamera di koridor gedung, serta mengarsipkan cuplikan kejadian secara otomatis.',
    main_function: [
      'Memantau beberapa aliran kamera secara simultan dengan deteksi orang dan kendaraan.',
      'Mengirimkan notifikasi instan ketika terdeteksi objek memasuki zona terlarang di luar jam operasional.',
      'Melakukan pelacakan lintas-kamera (cross-camera re-identification) pada koridor gedung.',
      'Mengarsipkan cuplikan kejadian otomatis untuk kebutuhan audit keamanan.',
    ],
    working_principle: {
      input: 'Aliran video RTSP terkompresi dari jaringan kamera pengawas gedung.',
      process: 'Dekode perangkat keras paralel dan deteksi objek dengan penentuan batas zona poligon.',
      system: 'Pipeline analitik video NVIDIA DeepStream dengan pelacak lintasan ByteTrack.',
      output: 'Peringatan pelanggaran zona beserta metadata koordinat dan cuplikan video singkat.',
      final_result: 'Peningkatan respons petugas keamanan terhadap potensi insiden fasilitas.',
    },
    image: null,
    plateType: 'surveillance',
    gallery: [
      {
        id: 'g-5-1',
        title: 'Arsitektur Multi-Stream DeepStream',
        caption: 'Skema pemrosesan 16 kanal RTSP pada server GPU lokal.',
        plateType: 'surveillance',
      },
      {
        id: 'g-5-2',
        title: 'Pemetaan Zona & Pelacakan',
        caption: 'Visualisasi deteksi pelanggaran garis batas dan tracking lintasan.',
        plateType: 'vision',
      },
    ],
    video_url: 'demo://smart-surveillance',
    video_title: 'Simulasi Deteksi Pelanggaran Zona Multi-Kamera',
    video_duration: '01:58',
    development_team: {
      name: 'Tim Video Analytics & Systems',
      description:
        'Tim insinyur sistem terdistribusi dan pemrosesan video berkecepatan tinggi.',
      task_distribution:
        'Optimasi dekode video GPU, pengembangan modul aturan zona, dan penyempurnaan akurasi pada kondisi minim cahaya.',
      members: [
        {
          id: 'm-12',
          name: 'Yusuf Ramadhan, M.T.',
          role: 'Video Pipeline Engineer',
          contribution: 'Implementasi DeepStream SDK dan optimasi throughput RTSP.',
          initials: 'YR',
        },
        {
          id: 'm-13',
          name: 'Meilina Sari',
          role: 'Backend & Event Architect',
          contribution: 'Manajemen event alert dan penyimpanan arsip cuplikan.',
          initials: 'MS',
        },
      ],
    },
    development_start_date: '2025-04-05',
    development_end_date: null,
    engineer: 'Yusuf Ramadhan, M.T.',
    responsible_team: {
      name: 'Prof. Ir. Bambang Santoso',
      position: 'Kepala Laboratorium Visi Komputer',
      division: 'Divisi Riset Kecerdasan Buatan Terapan',
      role: 'Penanggung Jawab Evaluasi Arsitektur',
      responsibility: 'Mengarahkan revisi algoritma pelacakan agar stabil pada kondisi malam hari.',
    },
    affiliation: {
      institution: 'AI Center — Pusat Riset & Inovasi Teknologi',
      university: 'Universitas Teknologi Nusantara',
      laboratory: 'Laboratorium Infrastruktur AI & Komputasi Visual',
      research_partners: ['Direktorat Sarana & Keamanan Kampus'],
      organizations: ['AI Center Systems Engineering Group'],
    },
    haki_status: 'Belum memiliki HAKI',
    haki_number: null,
    haki_type: null,
    haki_holder: null,
    haki_date: null,
    development_status: 'Revision',
    development_progress_note:
      'Sedang dalam tahap revisi modul pelacakan pada kondisi pencahayaan rendah dan bayangan bergerak sebelum memasuki uji coba lanjutan.',
    funding_source: 'AI Center',
    funding_note: 'Didanai oleh program riset internal infrastruktur cerdas AI Center.',
    asset_ownership: 'Kampus',
    asset_owner: 'Universitas Teknologi Nusantara (AI Center)',
    asset_note: 'Seluruh modul perangkat lunak dan konfigurasi sistem merupakan milik institusi.',
    is_featured: false,
    published_at: '2026-01-20',
    created_at: '2025-04-05',
    updated_at: '2026-05-14',
  },
  {
    id: 6,
    product_id: 'AIC-2026-006',
    name: 'Robotic Arm Controller',
    slug: 'robotic-arm-controller',
    category: 'Robotika',
    short_description:
      'Sistem kendali kinematika terbalik dan perencanaan gerak presisi untuk lengan robot kolaboratif 6-DOF di meja perakitan.',
    description: {
      background:
        'Pengajaran kinematika robotika dan riset perakitan mikro membutuhkan unit pengendali terbuka yang memungkinkan peneliti memodifikasi algoritma lintasan secara langsung.',
      problem:
        'Pengendali robot komersial umumnya tertutup (proprietary) sehingga menyulitkan integrasi sensor gaya eksternal atau algoritma perencana gerak berbasis AI.',
      concept:
        'Merancang kotak pengendali modular berbasis real-time Linux dengan antarmuka EtherCAT dan pustaka pemecah kinematika terbalik berlatensi mikrodetik.',
      technologies: ['Preempt-RT Linux', 'EtherCAT Master', 'Inverse Kinematics Solver', 'MoveIt 2', 'Force-Torque Feedback'],
      advantages: [
        'Arsitektur kendali terbuka untuk riset kinematika dan kendali impedansi.',
        'Frekuensi loop kendali sinkron hingga 1 kHz untuk pergerakan halus.',
        'Kompatibel dengan simulator digital twin sebelum eksekusi fisik.',
      ],
    },
    main_function_summary:
      'Unit pengendali ini berfungsi menghitung sudut sendi optimal melalui kinematika terbalik untuk menggerakkan lengan robot 6-DOF secara halus bebas sentakan, membaca umpan balik torsi setiap sendi guna mendeteksi benturan kolaboratif, serta menyediakan antarmuka pemrograman terbuka bagi peneliti otomasi.',
    main_function: [
      'Menghitung sudut sendi optimal untuk mencapai posisi dan orientasi gripper target.',
      'Menghasilkan kurva lintasan halus bebas sentakan (jerk-limited trajectory).',
      'Membaca umpan balik torsi dan arus motor setiap sendi untuk deteksi tabrakan kolaboratif.',
      'Menyediakan antarmuka pemrograman Python/C++ bagi peneliti otomasi.',
    ],
    working_principle: {
      input: 'Target koordinat Cartesian ruang kerja dan umpan balik encoder setiap sendi robot.',
      process: 'Penyelesaian kinematika terbalik numerik dan interpolasi lintasan waktu nyata.',
      system: 'Kontroler real-time Preempt-RT mengirim frame perintah torsi/posisi via EtherCAT.',
      output: 'Sinyal kendali servo sinkron untuk enam sumbu penggerak lengan robot.',
      final_result: 'Gerakan pick-and-place dan perakitan komponen dengan presisi sub-milimeter.',
    },
    image: '/src/assets/images/robotic_arm_controller_1796107194510.jpg',
    gallery: [
      {
        id: 'g-6-1',
        title: 'Lengan Robot & Unit Kontrol',
        caption: 'Integrasi konsep lengan robot 6-DOF dengan unit kendali meja lab.',
        image: '/src/assets/images/robotic_arm_controller_1796107194510.jpg',
      },
      {
        id: 'g-6-2',
        title: 'Blok Diagram Kendali 1 kHz',
        caption: 'Loop umpan balik encoder dan sensor torsi pada sistem real-time.',
        plateType: 'hardware',
      },
    ],
    video_url: null,
    development_team: {
      name: 'Tim Manipulator & Control Systems',
      description:
        'Tim peneliti muda yang berfokus pada kendali gerak real-time dan interaksi manusia-robot.',
      task_distribution:
        'Pemodelan kinematika, studi komparasi protokol EtherCAT, dan penyusunan dokumen desain arsitektur.',
      members: [
        {
          id: 'm-14',
          name: 'Andika Permana, M.T.',
          role: 'Control Systems Researcher',
          contribution: 'Perumusan model kinematika terbalik dan kendali impedansi.',
          initials: 'AP',
        },
        {
          id: 'm-15',
          name: 'Galuh Pratama',
          role: 'Mechatronics Engineer',
          contribution: 'Desain antarmuka kelistrikan pengendali dan panel darurat.',
          initials: 'GP',
        },
      ],
    },
    development_start_date: '2026-02-10',
    development_end_date: null,
    engineer: 'Andika Permana, M.T.',
    responsible_team: {
      name: 'Ir. Gunawan Halim, M.Sc.',
      position: 'Kepala Laboratorium Robotika',
      division: 'Divisi Sistem Otonom & Mekatronika',
      role: 'Penanggung Jawab Peninjauan Konsep',
      responsibility: 'Mengevaluasi kelayakan desain mekanik dan arsitektur kendali sebelum masuk tahap fabrikasi.',
    },
    affiliation: {
      institution: 'AI Center — Pusat Riset & Inovasi Teknologi',
      university: 'Universitas Teknologi Nusantara',
      laboratory: 'Laboratorium Robotika & Otomasi Industri',
      research_partners: ['Studio Otomasi Presisi Nusantara'],
      organizations: ['Kelompok Kajian Kinematika & Kontrol'],
    },
    haki_status: 'Belum memiliki HAKI',
    haki_number: null,
    haki_type: null,
    haki_holder: null,
    haki_date: null,
    development_status: 'Concept',
    development_progress_note:
      'Masih berada pada tahap perancangan arsitektur kinematika, simulasi digital twin, dan penentuan spesifikasi servo penggerak.',
    funding_source: 'Mandiri',
    funding_note: 'Tahap riset konseptual dan penyusunan simulasi didanai secara mandiri oleh tim peneliti.',
    asset_ownership: 'Bersama',
    asset_owner: 'Tim Peneliti & Studio Otomasi Presisi Nusantara',
    asset_note: 'Kesepakatan awal kepemilikan bersama atas desain sistem kendali terbuka antara pengembang dan mitra studio.',
    is_featured: true,
    published_at: '2026-06-15',
    created_at: '2026-02-10',
    updated_at: '2026-06-15',
  },
  {
    id: 7,
    product_id: 'AIC-2025-007',
    name: 'AIoT Environmental Monitoring',
    slug: 'aiot-environmental-monitoring',
    category: 'AIoT',
    short_description:
      'Node sensor modular untuk pemantauan kualitas udara PM2.5, VOC, kebisingan akustik, dan anomali lingkungan kawasan kampus.',
    description: {
      background:
        'Kualitas udara dan tingkat kebisingan di kawasan perkotaan maupun laboratorium kimia memerlukan pemantauan resolusi tinggi pada banyak titik.',
      problem:
        'Stasiun pemantau lingkungan standar berharga mahal dan berukuran besar sehingga sulit disebar merata di berbagai zona bangunan.',
      concept:
        'Membangun perangkat sensor modular berbiaya efisien dengan ruang pelindung berlapis (louvered chamber) dan deteksi anomali polutan di sisi edge.',
      technologies: ['Laser Particulate Sensor', 'MOX Gas VOC Array', 'Edge Anomaly Detection', 'Dual-Band Wi-Fi / BLE', 'Calibration Curve Engine'],
      advantages: [
        'Desain housing modular mudah dibersihkan saat penggantian kartrid sensor.',
        'Koreksi otomatis pembacaan gas berdasarkan kompensasi suhu dan kelembaban.',
        'Deteksi lonjakan polutan mendadak secara lokal sebelum dikirim ke pusat data.',
      ],
    },
    main_function_summary:
      'Node sensor modular ini berfungsi mengukur konsentrasi partikel halus PM2.5, PM10, gas VOC, suhu, dan tekanan udara secara terus-menerus, menerapkan kalibrasi kompensasi termal otomatis, mendeteksi lonjakan polutan mendadak di sisi edge, serta menyusun aliran data terstruktur untuk kajian kualitas lingkungan kawasan.',
    main_function: [
      'Mengukur konsentrasi partikel halus PM2.5, PM10, senyawa organik volatil (VOC), suhu, dan tekanan udara.',
      'Melakukan kalibrasi kompensasi silang untuk mengurangi pergeseran pembacaan sensor.',
      'Mendeteksi pola anomali kualitas udara secara otomatis di dalam unit sensor.',
      'Menyediakan aliran data terstruktur untuk kajian indeks kenyamanan lingkungan.',
    ],
    working_principle: {
      input: 'Sampel udara ambien yang mengalir melalui ruang sensor terlindung.',
      process: 'Pembacaan hamburan laser partikulat, resistansi sensor gas, dan kompensasi termal.',
      system: 'Prosesor edge menjalankan algoritma koreksi kurva dan deteksi anomali statistik.',
      output: 'Paket data kualitas udara terkalibrasi dan flag peringatan ambang batas.',
      final_result: 'Peta profil kualitas udara kawasan secara berkala untuk mitigasi lingkungan.',
    },
    image: '/src/assets/images/environmental_aiot_node_1796107194726.jpg',
    gallery: [
      {
        id: 'g-7-1',
        title: 'Unit Node Sensor Modular',
        caption: 'Tampak unit dengan ruang sensor berventilasi dan basis aluminium.',
        image: '/src/assets/images/environmental_aiot_node_1796107194726.jpg',
      },
      {
        id: 'g-7-2',
        title: 'Arsitektur Kalibrasi Sensor',
        caption: 'Diagram kompensasi termal dan pengiriman data telemetri.',
        plateType: 'telemetry',
      },
    ],
    video_url: 'demo://aiot-environmental',
    video_title: 'Pengujian Ruang Sensor & Respon Kalibrasi Udara',
    video_duration: '01:30',
    development_team: {
      name: 'Tim Sensorik & Lingkungan Cerdas',
      description:
        'Tim pengembang perangkat keras sensor lingkungan dan pemrosesan sinyal.',
      task_distribution:
        'Desain mekanik ruang sensor, integrasi modul partikulat, dan penyusunan algoritma kompensasi suhu.',
      members: [
        {
          id: 'm-16',
          name: 'Bayu Segara, S.T.',
          role: 'Sensor Hardware Engineer',
          contribution: 'Desain PCB akuisisi data dan mekanik pelindung sensor.',
          initials: 'BS',
        },
        {
          id: 'm-17',
          name: 'Larasati Dewi',
          role: 'Signal Processing Developer',
          contribution: 'Algoritma kalibrasi kurva dan deteksi anomali polutan.',
          initials: 'LD',
        },
      ],
    },
    development_start_date: '2025-05-12',
    development_end_date: null,
    engineer: 'Bayu Segara, S.T.',
    responsible_team: {
      name: 'Dr. Eng. Ratna Dewi',
      position: 'Koordinator Riset AIoT & Lingkungan',
      division: 'Divisi Sistem Cerdas Terdistribusi',
      role: 'Penanggung Jawab Penyelesaian Modul',
      responsibility: 'Mengawal penyelesaian modul ketahanan cuaca yang saat ini tertunda pada tahap pengujian.',
    },
    affiliation: {
      institution: 'AI Center — Pusat Riset & Inovasi Teknologi',
      university: 'Universitas Teknologi Nusantara',
      laboratory: 'Laboratorium Instrumentasi & AIoT',
      research_partners: ['Pusat Studi Lingkungan Kampus'],
      organizations: ['AI Center Hardware Lab'],
    },
    haki_status: 'Belum memiliki HAKI',
    haki_number: null,
    haki_type: null,
    haki_holder: null,
    haki_date: null,
    development_status: 'Not Completed',
    development_progress_note:
      'Pengembangan perangkat lunak kalibrasi dan modul ketahanan kelembaban tinggi belum selesai karena menunggu komponen sensor referensi baru.',
    funding_source: 'AI Center',
    funding_note: 'Pendanaan riset berasal dari alokasi anggaran Laboratorium Instrumentasi AI Center.',
    asset_ownership: 'Kampus',
    asset_owner: 'Universitas Teknologi Nusantara (AI Center)',
    asset_note: 'Purwarupa fisik dan skematik rangkaian merupakan aset laboratorium kampus.',
    is_featured: true,
    published_at: '2025-12-08',
    created_at: '2025-05-12',
    updated_at: '2026-07-09',
  },
  {
    id: 8,
    product_id: 'AIC-2023-008',
    name: 'Machine Learning Prediction System',
    slug: 'machine-learning-prediction-system',
    category: 'Machine Learning',
    short_description:
      'Mesin peramalan beban energi dan pemeliharaan prediktif berbasis gradient boosting untuk data deret waktu industri.',
    description: {
      background:
        'Fasilitas gedung bertingkat memerlukan proyeksi konsumsi energi listrik dan identifikasi dini penurunan performa mesin pendingin.',
      problem:
        'Perencanaan beban daya berbasis rata-rata historis sederhana gagal menangkap lonjakan musiman dan pola degradasi peralatan.',
      concept:
        'Membangun pipeline Machine Learning terotomatisasi yang melatih ulang model ensemble deret waktu untuk memproyeksikan beban harian dan skor risiko gangguan.',
      technologies: ['XGBoost & LightGBM', 'Scikit-Learn Pipeline', 'FastAPI Inference', 'Feature Store', 'Drift Monitoring'],
      advantages: [
        'Mampu memproses data multi-variat dari ratusan meteran daya secara terjadwal.',
        'Menyediakan penjelasan kontribusi fitur (SHAP values) untuk setiap prediksi.',
        'Arsitektur modular memudahkan migrasi ke pipeline data baru di masa depan.',
      ],
    },
    main_function_summary:
      'Sistem prediksi ini berfungsi mengolah data historis deret waktu konsumsi daya gedung untuk menghasilkan proyeksi beban listrik 24 jam hingga 7 hari ke depan, mendeteksi pergeseran pola konsumsi (data drift), serta menyediakan antarmuka API terstandar bagi perencanaan kapasitas energi dan pemeliharaan preventif.',
    main_function: [
      'Membersihkan dan mengekstraksi fitur kalender serta lag statistik dari data deret waktu energi.',
      'Menghasilkan proyeksi beban daya 24 jam hingga 7 hari ke depan.',
      'Mengidentifikasi pergeseran pola (data drift) pada konsumsi listrik gedung.',
      'Menyediakan antarmuka API prediksi terstandar untuk sistem manajemen gedung.',
    ],
    working_principle: {
      input: 'Data historis konsumsi daya per jam, suhu luar ruangan, dan jadwal okupansi gedung.',
      process: 'Imputasi nilai hilang, rekayasa fitur deret waktu, dan pelatihan ulang model ensemble.',
      system: 'Mesin inferensi LightGBM & XGBoost terkemas dalam layanan API Python.',
      output: 'Kurva proyeksi beban listrik dan interval kepercayaan prediksi.',
      final_result: 'Dokumen perencanaan kapasitas daya dan jadwal pemeliharaan preventif.',
    },
    image: null,
    plateType: 'prediction',
    gallery: [
      {
        id: 'g-8-1',
        title: 'Arsitektur Pipeline Prediktif',
        caption: 'Skema ekstraksi fitur deret waktu, pelatihan model, dan evaluasi drift.',
        plateType: 'prediction',
      },
      {
        id: 'g-8-2',
        title: 'Skema Penjelasan Fitur SHAP',
        caption: 'Pemetaan bobot pengaruh variabel cuaca dan okupansi terhadap beban daya.',
        plateType: 'architecture',
      },
    ],
    video_url: null,
    development_team: {
      name: 'Tim Data Science & Predictive Analytics',
      description:
        'Tim analis data dan insinyur machine learning yang mengembangkan model peramalan generasi pertama.',
      task_distribution:
        'Eksplorasi data historis, eksperimen fitur deret waktu, validasi silang model, dan pengemasan API.',
      members: [
        {
          id: 'm-18',
          name: 'Reza Alamsyah, M.Si.',
          role: 'Lead Data Scientist',
          contribution: 'Pengembangan model ensemble LightGBM dan evaluasi metrik MAPE.',
          initials: 'RA',
        },
        {
          id: 'm-19',
          name: 'Dina Kartika',
          role: 'MLOps Engineer',
          contribution: 'Otomatisasi pipeline pelatihan dan layanan API prediksi.',
          initials: 'DK',
        },
      ],
    },
    development_start_date: '2023-04-01',
    development_end_date: '2024-02-18',
    engineer: 'Reza Alamsyah, M.Si.',
    responsible_team: {
      name: 'Dr. Hendra Wijaya',
      position: 'Koordinator Arsip Riset AI Center',
      division: 'Divisi Data Science & Analitik Prediktif',
      role: 'Penanggung Jawab Dokumentasi Arsip',
      responsibility: 'Menjaga kelengkapan arsip model dan dokumentasi teknis untuk referensi riset lanjutan.',
    },
    affiliation: {
      institution: 'AI Center — Pusat Riset & Inovasi Teknologi',
      university: 'Universitas Teknologi Nusantara',
      laboratory: 'Laboratorium Data Science & Komputasi Statistik',
      research_partners: ['Tim Pengelola Energi Mandiri'],
      organizations: ['Forum Riset Sains Data Terapan'],
    },
    haki_status: 'Terverifikasi HAKI',
    haki_number: 'EC00-2024-DEMO-0317 (Contoh Registrasi)',
    haki_type: 'Hak Cipta Algoritma & Modul Peramalan',
    haki_holder: 'Reza Alamsyah',
    haki_date: '2024-03-05',
    development_status: 'Inactive',
    development_progress_note:
      'Proyek telah diarsipkan dan berstatus tidak aktif sejak transisi ke platform analitik generasi baru; kode sumber tetap tersimpan sebagai dokumentasi riset.',
    funding_source: 'Mandiri',
    funding_note: 'Dikembangkan melalui pendanaan mandiri tim peneliti untuk proyek percontohan efisiensi energi.',
    asset_ownership: 'Pribadi',
    asset_owner: 'Reza Alamsyah',
    asset_note: 'Aset intelektual tercatat atas nama peneliti utama dengan dokumentasi arsip terbuka di repositori AI Center.',
    is_featured: false,
    published_at: '2024-03-15',
    created_at: '2023-04-01',
    updated_at: '2025-06-01',
  },
];
