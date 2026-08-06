<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OSIS App - Portal Resmi OSIS SMK Negeri 3 Sekayu</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- AOS (Animate On Scroll) CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #1e3a8a 100%);
            --accent-gradient: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            --brand-blue: #2563eb;
            --bg-light: #f8fafc;
            --card-border: rgba(226, 232, 240, 0.8);
            --shadow-sm: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
            --shadow-lg: 0 20px 40px -15px rgba(15, 23, 42, 0.12);

            /* GANTI PATH GAMBAR OSIS ANDA DI SINI */
            --hero-bg-img: url("{{ asset('storage/images/bg-osis.jpg') }}");
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: #1e293b;
            overflow-x: hidden;
        }

        /* Glass Navbar */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            transition: all 0.3s ease;
        }

        .nav-link-custom {
            color: #475569;
            font-weight: 600;
            padding: 8px 16px !important;
            border-radius: 50px;
            transition: all 0.2s ease;
        }

        .nav-link-custom:hover {
            color: var(--brand-blue);
            background: rgba(37, 99, 235, 0.08);
        }

        /* Premium Hero Section with Background Photo & Overlay */
        .hero-section {
            background:
                linear-gradient(180deg, rgba(15, 23, 42, 0.75) 0%, rgba(15, 23, 42, 0.92) 100%),
                var(--hero-bg-img) center/cover no-repeat;
            color: white;
            padding: 130px 0 170px;
            border-radius: 0 0 48px 48px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.25);
        }

        /* Decorative Light Glows */
        .hero-section::before {
            content: '';
            position: absolute;
            top: -20%;
            left: 50%;
            transform: translateX(-50%);
            width: 800px;
            height: 400px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.3) 0%, rgba(0, 0, 0, 0) 70%);
            pointer-events: none;
        }

        .hero-badge {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #f1f5f9;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
        }

        /* Cards Styling */
        .card-custom {
            border: 1px solid var(--card-border);
            border-radius: 24px;
            background: #ffffff;
            box-shadow: var(--shadow-sm);
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .card-custom:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(37, 99, 235, 0.3);
        }

        /* Avatars */
        .avatar-structure {
            width: 72px;
            height: 72px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            font-weight: 800;
        }

        .avatar-piket {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            font-weight: 800;
        }

        /* Live Status Pulse Animation */
        .pulse-indicator {
            width: 10px;
            height: 10px;
            background-color: #10b981;
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: pulse 1.8s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            }

            70% {
                transform: scale(1);
                box-shadow: 0 0 0 8px rgba(16, 185, 129, 0);
            }

            100% {
                transform: scale(0.95);
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        /* Zoom Container */
        .img-zoom-container {
            overflow: hidden;
            border-radius: 24px 24px 0 0;
            position: relative;
        }

        .img-zoom-container img {
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .card-custom:hover .img-zoom-container img {
            transform: scale(1.08);
        }

        /* Social Link Buttons */
        .social-link {
            width: 44px;
            height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background-color: #f1f5f9;
            color: #475569;
            transition: all 0.25s ease;
            text-decoration: none;
        }

        .social-link:hover {
            background: var(--accent-gradient);
            color: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(37, 99, 235, 0.25);
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light navbar-custom sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-extrabold fs-4 d-flex align-items-center gap-2" href="#">
                <img src="{{ asset('images/logoosis.png') }}" alt="Logo OSIS" style="height: 40px; width: auto;">
                <span class="tracking-tight text-dark fw-bold">OSIS<span class="text-primary">APP</span></span>
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#about">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#structure">Struktur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#schedule">Jadwal Piket</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#events">Kegiatan</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center position-relative text-white"
        style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('images/bg.jpeg') center/cover no-repeat; padding: 100px 0;">

        <div class="container position-relative" style="z-index: 2;" data-aos="fade-up" data-aos-duration="1000">
            <div class="hero-badge px-3 py-2 rounded-pill fw-medium mb-3 mx-auto small">
                <i class="bi bi-stars text-warning fs-6"></i> Portal Resmi OSIS SMK Negeri 3 Sekayu
            </div>
            <h1 class="display-4 fw-extrabold mb-3 tracking-tight">Inovasi, Integritas, & Kolaborasi</h1>
            <p class="lead text-white-50 mx-auto mb-4" style="max-width: 650px; font-size: 1.1rem;">
                Pusat informasi terpadu kegiatan siswa, kepengurusan organisasi, dan transparansi jadwal piket harian
                pengurus.
            </p>
        </div>
    </section>

    <!-- Main Content Container -->
    <div class="container my-5" style="margin-top: -90px !important; position: relative; z-index: 3;">

        <!-- Section 1: About Us -->
        <div id="about" class="row mb-5" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100">
            <div class="col-12">
                <div class="card card-custom p-4 p-md-5">
                    <div class="row align-items-center g-4">
                        <div class="col-md-4 text-center border-end-md">
                            <div class="p-3 bg-light rounded-4 d-inline-block shadow-sm mb-3">
                                <img src="{{ asset('images/logoosis.png') }}" alt="Logo OSIS"
                                    style="max-height: 200px; width: auto;">
                            </div>
                            <h4 class="fw-bold text-dark mb-0">OSIS SMKN 3 Sekayu</h4>
                            <p class="text-muted small">Organisasi Siswa Intra Sekolah</p>
                        </div>
                        <div class="col-md-8 ps-md-4">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span
                                    class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill fw-bold">PROFIL
                                    ORGANISASI</span>
                            </div>
                            <h3 class="fw-bold text-dark mb-3">Wadah Aspirasi & Pengembangan Diri</h3>
                            <p class="text-secondary leading-relaxed mb-4">
                                Organisasi Siswa Intra Sekolah (OSIS) SMKN 3 Sekayu berfokus membentuk pemimpin masa
                                depan melalui kegiatan akademik maupun non-akademik yang terstruktur, kreatif, dan
                                berdampak bagi seluruh warga sekolah.
                            </p>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <div class="p-3 bg-light rounded-4 d-flex align-items-center gap-3 border">
                                        <div class="p-2 bg-primary bg-opacity-10 text-primary rounded-3">
                                            <i class="bi bi-shield-check fs-4"></i>
                                        </div>
                                        <div>
                                            <strong class="d-block text-dark small">Visi Utama</strong>
                                            <span class="text-muted small">Mewujudkan peserta didik yang beriman,
                                                berkarakter, disiplin, berprestasi, dan bertanggung jawab.</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="p-3 bg-light rounded-4 d-flex align-items-center gap-3 border">
                                        <div class="p-2 bg-success bg-opacity-10 text-success rounded-3">
                                            <i class="bi bi-rocket-takeoff fs-4"></i>
                                        </div>
                                        <div>
                                            <strong class="d-block text-dark small">Misi Proaktif</strong>
                                            <ul class="text-muted small mb-0 ps-3">
                                                <li>Meningkatkan keimanan dan ketakwaan kepada Tuhan Yang Maha Esa.</li>
                                                <li>Menumbuhkan sikap disiplin, tanggung jawab, dan kepemimpinan.</li>
                                                <li>Mengembangkan potensi siswa melalui kegiatan akademik dan
                                                    non-akademik.</li>
                                                <li>Menjalin kebersamaan, kepedulian, dan semangat gotong royong.</li>
                                                <li>Mewakili aspirasi siswa secara aktif dan bertanggung jawab.</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Structure -->
        <div id="structure" class="row mb-5" data-aos="fade-up" data-aos-duration="1000">
            <div class="col-12 text-center mb-4">
                <span
                    class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2">KEPENGURUSAN</span>
                <h3 class="fw-bold text-dark">Struktur Inti OSIS</h3>
                <p class="text-muted small">Masa Bakti Kepengurusan 2025/2026</p>
            </div>

            <!-- Pembina OSIS -->
            <div class="row justify-content-center mb-4">
                <div class="col-md-4 col-sm-8" data-aos="zoom-in" data-aos-duration="800">
                    <div class="card card-custom p-4 text-center h-100 border-top border-4 border-dark">
                        <div class="avatar-structure bg-dark text-white mx-auto mb-3 shadow-sm">H</div>
                        <h5 class="fw-bold text-dark mb-1">Hendra, S.Pd.</h5>
                        <span class="badge bg-dark bg-opacity-10 text-dark fw-bold px-3 py-1 rounded-pill mb-2">Pembina
                            OSIS</span>
                        <small class="text-muted d-block fw-medium">
                            <i class="bi bi-person-badge me-1"></i> Guru / Pembina Utama
                        </small>
                    </div>
                </div>
            </div>

            <!-- Pengurus Inti OSIS -->
            <div class="row g-4 mb-4">
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="card card-custom p-4 text-center h-100 border-top border-4 border-primary">
                        <div class="avatar-structure bg-primary bg-opacity-10 text-primary mx-auto mb-3">I</div>
                        <h6 class="fw-bold text-dark mb-1">Ipan Muzaki</h6>
                        <span class="badge bg-primary text-white fw-semibold mb-3">Ketua OSIS</span>
                        <div class="text-muted small bg-light py-2 px-3 rounded-pill">
                            <i class="bi bi-mortarboard me-1 text-primary"></i>Kelas XII.2 MEKATRONIKA
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="card card-custom p-4 text-center h-100 border-top border-4 border-info">
                        <div class="avatar-structure bg-info bg-opacity-10 text-info mx-auto mb-3">A</div>
                        <h6 class="fw-bold text-dark mb-1">Amelia Ramadhani</h6>
                        <span class="badge bg-info text-white fw-semibold mb-3">Wakil Ketua OSIS</span>
                        <div class="text-muted small bg-light py-2 px-3 rounded-pill">
                            <i class="bi bi-mortarboard me-1 text-info"></i>Kelas XI KULINER
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="card card-custom p-4 text-center h-100 border-top border-4 border-success">
                        <div class="avatar-structure bg-success bg-opacity-10 text-success mx-auto mb-3">R</div>
                        <h6 class="fw-bold text-dark mb-1">Rafif Hibatullah</h6>
                        <span class="badge bg-success text-white fw-semibold mb-3">Sekretaris</span>
                        <div class="text-muted small bg-light py-2 px-3 rounded-pill">
                            <i class="bi bi-mortarboard me-1 text-success"></i>Kelas XII.4 RPL
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="card card-custom p-4 text-center h-100 border-top border-4 border-warning">
                        <div class="avatar-structure bg-warning bg-opacity-10 text-warning mx-auto mb-3">C</div>
                        <h6 class="fw-bold text-dark mb-1">Chelse Novitasari</h6>
                        <span class="badge bg-warning text-dark fw-semibold mb-3">Bendahara</span>
                        <div class="text-muted small bg-light py-2 px-3 rounded-pill">
                            <i class="bi bi-mortarboard me-1 text-warning"></i>Kelas XII.2 RPL
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 text-center mt-2" data-aos="zoom-in" data-aos-duration="800">
                <div
                    class="p-4 bg-white rounded-4 card-custom d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
                    <div class="text-start">
                        <h5 class="fw-bold text-dark mb-1">Eksplorasi Sekbid</h5>
                        <p class="text-muted small mb-0">Lihat seluruh anggota dari Seksi Bidang OSIS.</p>
                    </div>
                    <a href="{{ route('sekbid.index') }}"
                        class="btn btn-primary rounded-pill px-4 py-2.5 fw-semibold shadow-sm">
                        Lihat Seluruh Sekbid <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Section 3: Today's Duty Schedule -->
        <div id="schedule" class="row mb-5" data-aos="fade-up" data-aos-duration="1000">
            <div class="col-12">
                <div class="card card-custom p-4 p-md-5">
                    <div
                        class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 pb-3 border-bottom gap-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="pulse-indicator"></span>
                                <h4 class="fw-bold text-dark mb-0">Jadwal Piket Hari Ini</h4>
                            </div>
                            <p class="text-muted small mb-0">Petugas piket aktif untuk hari <strong
                                    class="text-capitalize text-primary">{{ $todayName }}</strong></p>
                        </div>
                        <div>
                            <span
                                class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fs-6 fw-semibold border border-primary border-opacity-10">
                                <i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::now()->format('d M Y') }}
                            </span>
                        </div>
                    </div>

                    @if ($todaySchedules->count() > 0)
                    <div class="row g-4">
                        @foreach ($todaySchedules as $item)
                        <div class="col-12" data-aos="fade-up" data-aos-delay="100">
                            <div class="p-4 bg-light rounded-4 border d-flex flex-column justify-content-between">
                                <div>
                                    <div
                                        class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between mb-3 gap-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar-piket bg-primary text-white shadow-sm">
                                                {{ strtoupper(substr($item->member_name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <h5 class="fw-bold mb-0 text-dark">{{ $item->member_name }}</h5>
                                                <small class="text-muted">
                                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> Area:
                                                    <strong>{{ $item->location }}</strong>
                                                </small>
                                            </div>
                                        </div>
                                        <span
                                            class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 fw-medium px-3 py-2 rounded-pill align-self-start align-self-sm-center">
                                            <i class="bi bi-check-circle-fill me-1"></i> Petugas Aktif
                                        </span>
                                    </div>

                                    <div
                                        class="bg-white p-3 rounded-3 mb-3 border-start border-4 border-primary shadow-sm">
                                        <small class="text-muted d-block fw-bold text-uppercase mb-1"
                                            style="font-size: 0.7rem; letter-spacing: 0.5px;">Tugas & Tanggung
                                            Jawab:</small>
                                        <span class="fw-semibold text-dark">{{ $item->task_name }}</span>
                                    </div>
                                </div>

                                <div class="pt-2 d-flex justify-content-between align-items-center">
                                    <span class="text-muted small"><i class="bi bi-clock me-1"></i> Jam
                                        Operasional:</span>
                                    <span
                                        class="fw-bold text-primary bg-white px-3 py-1 rounded-pill shadow-sm border small">
                                        {{ \Carbon\Carbon::parse($item->start_time)->format('H:i') }} -
                                        {{ \Carbon\Carbon::parse($item->end_time)->format('H:i') }} WIB
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-5 text-muted">
                        <div class="p-3 bg-light rounded-circle d-inline-block mb-3">
                            <i class="bi bi-calendar2-x fs-1 text-secondary opacity-50"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Tidak Ada Tugas Piket</h5>
                        <p class="mb-0 small">Tidak ada jadwal piket pengurus yang terdaftar untuk hari ini.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Section 4: Documentation Events -->
        <div id="events" class="row" data-aos="fade-up" data-aos-duration="1000">
            <div class="col-12 mb-4 text-center">
                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-bold mb-2">GALERI &
                    BERITA</span>
                <h3 class="fw-bold text-dark">Dokumentasi Kegiatan</h3>
                <p class="text-muted small">Arsip foto dan pembaruan kegiatan OSIS SMKN 3 Sekayu</p>
            </div>

            @forelse ($upcomingEvents->take(3) as $event)
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="card card-custom h-100 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Container Image Zoom -->
                        <div class="img-zoom-container bg-light" style="height: 220px;">
                            <span
                                class="badge bg-dark bg-opacity-75 backdrop-blur position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill fw-normal small"
                                style="z-index: 2;">
                                <i class="bi bi-calendar3 me-1"></i>
                                @if ($event->start_date)
                                {{ \Carbon\Carbon::parse($event->start_date)->translatedFormat('d M Y') }}
                                @else
                                Tanggal TBD
                                @endif
                            </span>

                            @if($event->image)
                            <img src="{{ asset('storage/events/' . $event->image) }}"
                                class="w-100 h-100 object-fit-cover" alt="{{ $event->event }}">
                            @else
                            <div
                                class="w-100 h-100 d-flex align-items-center justify-content-center text-muted bg-slate-100">
                                <i class="bi bi-image fs-1 opacity-25"></i>
                            </div>
                            @endif
                        </div>

                        <!-- Card Body -->
                        <div class="p-4">
                            <h5 class="fw-bold text-dark mb-2 text-truncate-2" style="line-height: 1.4; height: 2.8em;">
                                {{ $event->event ?? 'Kegiatan OSIS' }}
                            </h5>
                            <p class="text-muted small mb-0">
                                {{ Str::limit(strip_tags($event->description ?? 'Tidak ada deskripsi.'), 85) }}
                            </p>
                        </div>
                    </div>

                    <div class="px-4 pb-4">
                        <div
                            class="pt-3 mb-3 border-top d-flex align-items-center justify-content-between text-muted small">
                            <span>
                                <i class="bi bi-clock me-1 text-primary"></i>
                                @if ($event->start_date && \Carbon\Carbon::parse($event->start_date)->format('H:i') !==
                                '00:00')
                                {{ \Carbon\Carbon::parse($event->start_date)->format('H:i') }} WIB
                                @else
                                Selesai
                                @endif
                            </span>
                            <span class="text-truncate ms-2" style="max-width: 130px;">
                                <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                {{ $event->location ?? '-' }}
                            </span>
                        </div>

                        <a href="{{ route('front.event.show', $event->id) }}"
                            class="btn btn-outline-primary btn-sm w-100 rounded-pill fw-semibold py-2">
                            Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="card card-custom p-5 text-center text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary opacity-50"></i>
                    Belum ada dokumentasi kegiatan yang diterbitkan.
                </div>
            </div>
            @endforelse

            <!-- Tombol Lihat Selengkapnya (Hanya tampil jika ada kegiatan) -->
            @if ($upcomingEvents->count() > 0)
            <div class="col-12 text-end mt-1" data-aos="fade-up">
                <a href="{{ route('front.event.index') }}"
                     class="btn btn-primary rounded-pill px-4 py-2.5 fw-semibold shadow-sm">
                        Lihat Selengkapnya <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>
            @endif
        </div>

    </div>

    <!-- Footer -->
    <footer class="bg-white py-4 border-top mt-5">
        <div
            class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 text-muted">
            <div>
                <small class="d-block">&copy; {{ date('Y') }} OSIS SMKN 3 Sekayu. All rights reserved.</small>
                <small class="text-muted">Developed by <span class="fw-semibold text-dark">ChelseNovitasari
                    </span></small>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="https://www.instagram.com/osis.smkn3sekayu" target="_blank" class="social-link"
                    title="Instagram">
                    <i class="bi bi-instagram fs-5"></i>
                </a>
                <a href="https://www.tiktok.com/@osis.smektris" target="_blank" class="social-link" title="TikTok">
                    <i class="bi bi-tiktok fs-5"></i>
                </a>
                <a href="https://www.facebook.com/Osis Smektris" target="_blank" class="social-link" title="Facebook">
                    <i class="bi bi-facebook fs-5"></i>
                </a>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS (Animate On Scroll) JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Inisialisasi efek Scroll
        AOS.init({
            once: true, // Animasi hanya berjalan 1 kali saat di-scroll
            duration: 800, // Durasi animasi (ms)
            easing: 'ease-out-cubic'
        });

    </script>
</body>

</html>
