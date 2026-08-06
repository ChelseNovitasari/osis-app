<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi Kegiatan - OSIS SMKN 3 Sekayu</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- AOS CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --brand-blue: #2563eb;
            --bg-light: #f8fafc;
            --card-border: rgba(226, 232, 240, 0.8);
            --shadow-sm: 0 4px 20px -2px rgba(15, 23, 42, 0.05);
            --shadow-lg: 0 20px 40px -15px rgba(15, 23, 42, 0.12);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: #1e293b;
        }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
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
            background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
            color: #ffffff;
            transform: translateY(-3px);
        }

    </style>
</head>

<body>

    <!-- Navbar Lengkap -->
    <nav class="navbar navbar-expand-lg navbar-light navbar-custom sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-extrabold fs-4 d-flex align-items-center gap-2" href="{{ url('/') }}">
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
                        <a class="nav-link nav-link-custom" href="{{ url('/') }}#about">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ url('/') }}#structure">Struktur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="{{ url('/') }}#schedule">Jadwal Piket</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom active text-primary"
                            href="{{ route('front.event.index') }}">Kegiatan</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">

        <!-- Section Title Header -->
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8 text-center" data-aos="fade-up">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2">
                    <i class="bi bi-grid-1x2-fill me-1"></i> DIVISI KEPENGURUSAN
                </span>
                <h3 class="fw-bold text-dark mb-2">Seksi Bidang (Sekbid) OSIS</h3>
                <p class="text-muted small mb-0">Pilih salah satu divisi di bawah ini untuk melihat jajaran pengurus &
                    program kerjanya.</p>
            </div>
        </div>

        <!-- Scrollable Tab Container -->
        <div class="row mb-4">
            <div class="col-12 sekbid-scroll-container" data-aos="fade-up" data-aos-delay="100">
                <ul class="nav nav-pills nav-pills-custom flex-nowrap justify-content-start gap-2" id="sekbidTab"
                    role="tablist">

                    <li class="nav-item" role="presentation">
                        <button class="nav-link active d-inline-flex align-items-center gap-2" id="bela-negara-tab"
                            data-bs-toggle="pill" data-bs-target="#bela-negara" type="button" role="tab"
                            aria-controls="bela-negara" aria-selected="true">
                            <span class="tab-icon"><i class="bi bi-shield-check"></i></span>
                            <span>Bela Negara & HAM</span>
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link d-inline-flex align-items-center gap-2" id="keagamaan-tab"
                            data-bs-toggle="pill" data-bs-target="#keagamaan" type="button" role="tab"
                            aria-controls="keagamaan" aria-selected="false">
                            <span class="tab-icon"><i class="bi bi-moon-stars-fill"></i></span>
                            <span>Keagamaan</span>
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link d-inline-flex align-items-center gap-2" id="seni-olahraga-tab"
                            data-bs-toggle="pill" data-bs-target="#seni-olahraga" type="button" role="tab"
                            aria-controls="seni-olahraga" aria-selected="false">
                            <span class="tab-icon"><i class="bi bi-trophy-fill"></i></span>
                            <span>Seni & Olahraga</span>
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link d-inline-flex align-items-center gap-2" id="sastra-bahasa-tab"
                            data-bs-toggle="pill" data-bs-target="#sastra-bahasa" type="button" role="tab"
                            aria-controls="sastra-bahasa" aria-selected="false">
                            <span class="tab-icon"><i class="bi bi-journal-bookmark-fill"></i></span>
                            <span>Sastra, Budaya & Bahasa</span>
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link d-inline-flex align-items-center gap-2" id="tik-tab"
                            data-bs-toggle="pill" data-bs-target="#tik" type="button" role="tab" aria-controls="tik"
                            aria-selected="false">
                            <span class="tab-icon"><i class="bi bi-laptop-fill"></i></span>
                            <span>TIK & Komunikasi</span>
                        </button>
                    </li>

                    <li class="nav-item" role="presentation">
                        <button class="nav-link d-inline-flex align-items-center gap-2" id="umum-tab"
                            data-bs-toggle="pill" data-bs-target="#umum" type="button" role="tab" aria-controls="umum"
                            aria-selected="false">
                            <span class="tab-icon"><i class="bi bi-globe2"></i></span>
                            <span>Humas & Umum</span>
                        </button>
                    </li>

                </ul>
            </div>
        </div>

    </div>

    <!-- Tab Content (Isi Anggota Sekbid) -->
    <div class="tab-content" id="sekbidTabContent">

        <!-- 1. Sekbid Bela Negara dan HAM -->
        <div class="tab-pane fade show active" id="bela-negara" role="tabpanel">
            <div class="card card-custom p-4 bg-white border">
                <h5 class="fw-bold text-primary mb-4 border-bottom pb-2">Pengurus Sekbid Bela Negara dan HAM
                </h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light text-center">
                            <span class="badge bg-primary mb-2">Ketua</span>
                            <h6 class="fw-bold text-dark mb-0">Gayung</h6>
                            <small class="text-muted">Kelas XII.3 Rekayasa Perangkat Lunak</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light text-center">
                            <span class="badge bg-info mb-2">Wakil Ketua</span>
                            <h6 class="fw-bold text-dark mb-0">Rapky Pratama</h6>
                            <small class="text-muted">Kelas XI. Kuliner</small>
                        </div>
                    </div>
                    <!-- Kartu Anggota Sekbid Mode Tabel -->
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light">
                            <div class="text-center mb-2">
                                <span class="badge bg-secondary">Anggota</span>
                            </div>

                            <table class="table table-sm table-borderless mb-0 align-middle small">
                                <thead>
                                    <tr class="border-bottom text-muted">
                                        <th style="width: 10%">No</th>
                                        <th>Nama</th>
                                        <th class="text-end">Kelas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1.</td>
                                        <td class="fw-semibold text-dark">Zaidina Azzahra</td>
                                        <td class="text-end text-muted">XII.4 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>2.</td>
                                        <td class="fw-semibold text-dark">Cindy Oktarianti</td>
                                        <td class="text-end text-muted">XI.1 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>3.</td>
                                        <td class="fw-semibold text-dark">Errita Okta Rianti</td>
                                        <td class="text-end text-muted">XII.1 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>4.</td>
                                        <td class="fw-semibold text-dark">Charles</td>
                                        <td class="text-end text-muted">XI.1 MEKA</td>
                                    </tr>
                                    <tr>
                                        <td>5.</td>
                                        <td class="fw-semibold text-dark">Niko Pratama</td>
                                        <td class="text-end text-muted">XI.2 TKR</td>
                                    </tr>
                                    <tr>
                                        <td>6.</td>
                                        <td class="fw-semibold text-dark">Nur Huda Ibrahim</td>
                                        <td class="text-end text-muted">XI.2 TKR</td>
                                    </tr>
                                    <tr>
                                        <td>7.</td>
                                        <td class="fw-semibold text-dark">Lira Sagita</td>
                                        <td class="text-end text-muted">XI.4 RPL</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Sekbid Keagamaan -->
        <div class="tab-pane fade" id="keagamaan" role="tabpanel">
            <div class="card card-custom p-4 bg-white border">
                <h5 class="fw-bold text-primary mb-4 border-bottom pb-2">Pengurus Sekbid Keagamaan</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light text-center">
                            <span class="badge bg-primary mb-2">Ketua Sekbid</span>
                            <h6 class="fw-bold text-dark mb-0">Riska Amelia</h6>
                            <small class="text-muted">Kelas XII.4 Rekayasa Perangkat Lunak</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light text-center">
                            <span class="badge bg-info mb-2">Wakil Sekbid</span>
                            <h6 class="fw-bold text-dark mb-0">Zildah Novita</h6>
                            <small class="text-muted">Kelas XI.1 Rekayasa Perangkat Lunak</small>
                        </div>
                    </div>
                    <!-- Kartu Anggota Sekbid Mode Tabel -->
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light">
                            <div class="text-center mb-2">
                                <span class="badge bg-secondary">Anggota</span>
                            </div>

                            <table class="table table-sm table-borderless mb-0 align-middle small">
                                <thead>
                                    <tr class="border-bottom text-muted">
                                        <th style="width: 10%">No</th>
                                        <th>Nama</th>
                                        <th class="text-end">Kelas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1.</td>
                                        <td class="fw-semibold text-dark">Anjasmara</td>
                                        <td class="text-end text-muted">XII.1 MEKA</td>
                                    </tr>
                                    <tr>
                                        <td>2.</td>
                                        <td class="fw-semibold text-dark">Siffa Dinarta Chairunnisa</td>
                                        <td class="text-end text-muted">XII.4 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>3.</td>
                                        <td class="fw-semibold text-dark">Kamelia Jelita</td>
                                        <td class="text-end text-muted">XII.2 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>4.</td>
                                        <td class="fw-semibold text-dark">Tanzilal</td>
                                        <td class="text-end text-muted">XI.1 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>5.</td>
                                        <td class="fw-semibold text-dark">Radivan Fadhil Al Fakhir</td>
                                        <td class="text-end text-muted">XI.1 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>6.</td>
                                        <td class="fw-semibold text-dark">Riska Mareta</td>
                                        <td class="text-end text-muted">XI. Kuliner</td>
                                    </tr>
                                    <tr>
                                        <td>7.</td>
                                        <td class="fw-semibold text-dark">Moza Aulia</td>
                                        <td class="text-end text-muted">XI.4 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>8.</td>
                                        <td class="fw-semibold text-dark">Dini Alya Zafira</td>
                                        <td class="text-end text-muted">XI.4 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>9.</td>
                                        <td class="fw-semibold text-dark">Azzahra</td>
                                        <td class="text-end text-muted">XI.1 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>10.</td>
                                        <td class="fw-semibold text-dark">Devi Shinta RP.</td>
                                        <td class="text-end text-muted">XI. Kuliner</td>
                                    </tr>
                                    <tr>
                                        <td>11.</td>
                                        <td class="fw-semibold text-dark">Arni Permata Sari</td>
                                        <td class="text-end text-muted">XI. Kuliner</td>
                                    </tr>
                                    <tr>
                                        <td>12.</td>
                                        <td class="fw-semibold text-dark">Khaoirun Ni'mah</td>
                                        <td class="text-end text-muted">XI.2 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>13.</td>
                                        <td class="fw-semibold text-dark">Oktariana</td>
                                        <td class="text-end text-muted">XI.4 RPL</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Sekbid Seni & Olahraga -->
        <div class="tab-pane fade" id="seni-olahraga" role="tabpanel">
            <div class="card card-custom p-4 bg-white border">
                <h5 class="fw-bold text-primary mb-4 border-bottom pb-2">Pengurus Sekbid Seni dan Olahraga</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light text-center">
                            <span class="badge bg-primary mb-2">Ketua Sekbid</span>
                            <h6 class="fw-bold text-dark mb-0">Alif Juney Marfins</h6>
                            <small class="text-muted">Kelas XII.4 Rekayasa Perangkat Lunak</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light text-center">
                            <span class="badge bg-info mb-2">Wakil Sekbid</span>
                            <h6 class="fw-bold text-dark mb-0">Almira Hoirun Nisa Aris </h6>
                            <small class="text-muted">Kelas XI. Kuliner</small>
                        </div>
                    </div>
                    <!-- Kartu Anggota Sekbid Mode Tabel -->
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light">
                            <div class="text-center mb-2">
                                <span class="badge bg-secondary">Anggota</span>
                            </div>

                            <table class="table table-sm table-borderless mb-0 align-middle small">
                                <thead>
                                    <tr class="border-bottom text-muted">
                                        <th style="width: 10%">No</th>
                                        <th>Nama</th>
                                        <th class="text-end">Kelas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1.</td>
                                        <td class="fw-semibold text-dark">Aldy Alpansyah</td>
                                        <td class="text-end text-muted">XII. Kuliner</td>
                                    </tr>
                                    <tr>
                                        <td>2.</td>
                                        <td class="fw-semibold text-dark">M. Farel G.</td>
                                        <td class="text-end text-muted">XII.4 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>3.</td>
                                        <td class="fw-semibold text-dark">Rangga Gunawan</td>
                                        <td class="text-end text-muted">XII.4 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>4.</td>
                                        <td class="fw-semibold text-dark">Dirli Pratama</td>
                                        <td class="text-end text-muted">XI.3 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>5.</td>
                                        <td class="fw-semibold text-dark">Saaril</td>
                                        <td class="text-end text-muted">XI.1 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>6.</td>
                                        <td class="fw-semibold text-dark">Salsabila Maharani</td>
                                        <td class="text-end text-muted">XI.1 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>7.</td>
                                        <td class="fw-semibold text-dark">Michel Saffea A.</td>
                                        <td class="text-end text-muted">XI.1 RPL</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Sekbid Sastra, Budaya dan Bahasa -->
        <div class="tab-pane fade" id="sastra-bahasa" role="tabpanel">
            <div class="card card-custom p-4 bg-white border">
                <h5 class="fw-bold text-primary mb-4 border-bottom pb-2">Pengurus Sekbid Sastra, Budaya dan
                    Bahasa</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light text-center">
                            <span class="badge bg-primary mb-2">Ketua Sekbid</span>
                            <h6 class="fw-bold text-dark mb-0">Yasmin</h6>
                            <small class="text-muted">Kelas XII.4 Rekayasa Perangkat Lunak</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light text-center">
                            <span class="badge bg-info mb-2">Wakil Sekbid</span>
                            <h6 class="fw-bold text-dark mb-0">Suci Ramadhan Rahim</h6>
                            <small class="text-muted">Kelas XI. Geomatika</small>
                        </div>
                    </div>
                    <!-- Kartu Anggota Sekbid Mode Tabel -->
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light">
                            <div class="text-center mb-2">
                                <span class="badge bg-secondary">Anggota</span>
                            </div>

                            <table class="table table-sm table-borderless mb-0 align-middle small">
                                <thead>
                                    <tr class="border-bottom text-muted">
                                        <th style="width: 10%">No</th>
                                        <th>Nama</th>
                                        <th class="text-end">Kelas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1.</td>
                                        <td class="fw-semibold text-dark">Talita Sari</td>
                                        <td class="text-end text-muted">XII.1 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>2.</td>
                                        <td class="fw-semibold text-dark">Nasyifatun Nisa</td>
                                        <td class="text-end text-muted">XI.1 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>3.</td>
                                        <td class="fw-semibold text-dark">Suci Ayu Andira</td>
                                        <td class="text-end text-muted">XI.1 RPL</td>
                                    </tr>
                                    <tr>
                                        <td>4.</td>
                                        <td class="fw-semibold text-dark">Aurelia Dwi Zafira</td>
                                        <td class="text-end text-muted">XI.1 RPL</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 5. Sekbid TIK -->
        <div class="tab-pane fade" id="tik" role="tabpanel">
            <div class="card card-custom p-4 bg-white border">
                <h5 class="fw-bold text-primary mb-4 border-bottom pb-2">Pengurus Sekbid Teknologi Informasi dan
                    Komunikasi (TIK)</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light text-center">
                            <span class="badge bg-primary mb-2">Ketua Sekbid</span>
                            <h6 class="fw-bold text-dark mb-0">Dimar Nicolas Saputra</h6>
                            <small class="text-muted">Kelas XI.1 Rekayasa Perangkat Lunak</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light text-center">
                            <span class="badge bg-info mb-2">Wakil Sekbid</span>
                            <h6 class="fw-bold text-dark mb-0">-</h6>
                            <small class="text-muted">Kelas -</small>
                        </div>
                    </div>
                    <!-- Kartu Anggota Sekbid Mode Tabel -->
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light">
                            <div class="text-center mb-2">
                                <span class="badge bg-secondary">Anggota</span>
                            </div>

                            <table class="table table-sm table-borderless mb-0 align-middle small">
                                <thead>
                                    <tr class="border-bottom text-muted">
                                        <th style="width: 10%">No</th>
                                        <th>Nama</th>
                                        <th class="text-end">Kelas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1.</td>
                                        <td class="fw-semibold text-dark">Ilham Ramadhan</td>
                                        <td class="text-end text-muted">XI.1 RPL</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 6. Sekbid Umum -->
        <div class="tab-pane fade" id="umum" role="tabpanel">
            <div class="card card-custom p-4 bg-white border">
                <h5 class="fw-bold text-primary mb-4 border-bottom pb-2">Pengurus Sekbid Umum</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light text-center">
                            <span class="badge bg-primary mb-2">Ketua Sekbid</span>
                            <h6 class="fw-bold text-dark mb-0">Bagus Satria</h6>
                            <small class="text-muted">Kelas XII.4 Rekayasa Perangkat Lunak</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light text-center">
                            <span class="badge bg-info mb-2">Wakil Sekbid</span>
                            <h6 class="fw-bold text-dark mb-0">Egius Dewangga</h6>
                            <small class="text-muted">Kelas XI.1 Teknik Kendaraan Ringan</small>
                        </div>
                    </div>
                    <!-- Kartu Anggota Sekbid Mode Tabel -->
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light">
                            <div class="text-center mb-2">
                                <span class="badge bg-secondary">Anggota</span>
                            </div>

                            <table class="table table-sm table-borderless mb-0 align-middle small">
                                <thead>
                                    <tr class="border-bottom text-muted">
                                        <th style="width: 10%">No</th>
                                        <th>Nama</th>
                                        <th class="text-end">Kelas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1.</td>
                                        <td class="fw-semibold text-dark">Rifky Risulah</td>
                                        <td class="text-end text-muted">XII.3 TKR</td>
                                    </tr>
                                    <tr>
                                        <td>2.</td>
                                        <td class="fw-semibold text-dark">Haibi</td>
                                        <td class="text-end text-muted">XI.3 TKR</td>
                                    </tr>
                                    <tr>
                                        <td>3.</td>
                                        <td class="fw-semibold text-dark">David Kurniawan</td>
                                        <td class="text-end text-muted">XI. Kuliner</td>
                                    </tr>
                                    <tr>
                                        <td>4.</td>
                                        <td class="fw-semibold text-dark">Ferdi</td>
                                        <td class="text-end text-muted">XI.1 TKR</td>
                                    </tr>
                                    <tr>
                                        <td>5.</td>
                                        <td class="fw-semibold text-dark">Bento Saputra</td>
                                        <td class="text-end text-muted">XI. Kuliner</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Tombol Kembali ke Beranda -->
    <div class="d-flex justify-content-end mt-1" data-aos="fade-up">
        <a href="{{ url('/') }}" class="btn btn-outline-secondary rounded-pill btn-sm px-4 py-2 shadow-sm fw-semibold">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
        </a>
    </div>

    </div>

    <!-- Footer -->
    <footer class="bg-white py-4 border-top mt-5">
        <div
            class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 text-muted">
            <div>
                <small class="d-block">&copy; {{ date('Y') }} OSIS SMKN 3 Sekayu. All rights reserved.</small>
                <small class="text-muted">Developed by <span class="fw-semibold text-dark">Chelse
                        Novitasari</span></small>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="https://www.instagram.com/osis.smkn3sekayu" target="_blank" class="social-link"
                    title="Instagram">
                    <i class="bi bi-instagram fs-5"></i>
                </a>
                <a href="https://www.tiktok.com/@osis.smektris" target="_blank" class="social-link" title="TikTok">
                    <i class="bi bi-tiktok fs-5"></i>
                </a>
                <a href="https://www.facebook.com/Osis%20Smektris" target="_blank" class="social-link" title="Facebook">
                    <i class="bi bi-facebook fs-5"></i>
                </a>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS & AOS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            duration: 800,
            easing: 'ease-out-cubic'
        });

    </script>
</body>

</html>
