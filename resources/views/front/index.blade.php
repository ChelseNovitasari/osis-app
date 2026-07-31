<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OSIS App - Portal Resmi Informasi OSIS</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f9fa;
        }

        .hero-section {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            padding: 90px 0 110px;
            border-radius: 0 0 40px 40px;
        }

        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .card-custom:hover {
            transform: translateY(-5px);
        }

        .navbar-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        .avatar-structure {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 12px;
        }

        .avatar-piket {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            font-weight: 700;
        }

        .event-img {
            height: 220px;
            object-fit: cover;
            width: 100%;
        }

        .social-link {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background-color: #f1f5f9;
            color: #475569;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .social-link:hover {
            background-color: #0d6efd;
            color: #fff;
            transform: translateY(-2px);
        }

    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light navbar-custom sticky-top shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 text-primary d-flex align-items-center gap-2" href="#">
                <i class="bi bi-shield-check fs-3"></i> OSIS APP
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3 text-dark" href="#about">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3 text-dark" href="#structure">Struktur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3 text-dark" href="#schedule">Jadwal Piket</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold px-3 text-dark" href="#events">Kegiatan</a>
                    </li>

                    <!-- Cek status Login Admin -->
                    @if (Route::has('login'))
                    @auth
                    <li class="nav-item ms-lg-3">
                        <a href="{{ url('/home') }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                    @else
                    <li class="nav-item ms-lg-3">
                        <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill px-4 fw-bold">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Login Admin
                        </a>
                    </li>
                    @endauth
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container">
            <span class="badge bg-white bg-opacity-20 text-white px-3 py-2 rounded-pill fw-semibold mb-3">
                ✨ Official Student Organization Portal
            </span>
            <h1 class="display-4 fw-extrabold mb-3">Selamat Datang di OSIS Portal</h1>
            <p class="lead opacity-75 max-w-600 mx-auto mb-4">
                Pusat informasi resmi kegiatan, acara terbaru, dan jadwal piket pengurus OSIS.
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container my-5" style="margin-top: -60px !important;">

        <!-- Section 1: About Us (Tentang Kami) -->
        <div id="about" class="row mb-5">
            <div class="col-12">
                <div class="card card-custom p-4 p-md-5">
                    <div class="row align-items-center g-4">
                        <div class="col-md-4 text-center">
                            <div class="p-4 bg-primary bg-opacity-10 rounded-4 text-primary d-inline-block">
                                <i class="bi bi-building fs-1"></i>
                            </div>
                            <h4 class="fw-bold mt-3 text-dark">OSIS Indonesia</h4>
                            <p class="text-muted small">Organisasi Siswa Intra Sekolah</p>
                        </div>
                        <div class="col-md-8">
                            <h4 class="fw-bold text-dark mb-3"><i
                                    class="bi bi-info-circle text-primary me-2"></i>Tentang OSIS</h4>
                            <p class="text-muted">
                                Organisasi Siswa Intra Sekolah (OSIS) adalah wadah utama bagi siswa untuk belajar
                                kepemimpinan, berorganisasi, serta menyalurkan minat dan bakat. Kami berkomitmen
                                menciptakan lingkungan sekolah yang aktif, kreatif, dan berintegritas tinggi.
                            </p>
                            <div class="row g-3 mt-2">
                                <div class="col-sm-6">
                                    <div class="d-flex align-items-start gap-2">
                                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                        <div>
                                            <strong class="d-block text-dark">Visi Utama</strong>
                                            <small class="text-muted">Membentuk karakter siswa berprestasi & berakhlak
                                                mulia.</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="d-flex align-items-start gap-2">
                                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                        <div>
                                            <strong class="d-block text-dark">Misi Kreatif</strong>
                                            <small class="text-muted">Menyelenggarakan kegiatan positif dan
                                                inovatif.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Structure (Struktur Organisasi) -->
        <div id="structure" class="row mb-5">
            <div class="col-12 text-center mb-4">
                <h4 class="fw-bold text-dark mb-1"><i class="bi bi-diagram-3 text-primary me-2"></i>Struktur Pengurus
                    OSIS</h4>
                <p class="text-muted small">Pengurus Inti Periode Aktif</p>
            </div>

            <!-- Pembina OSIS -->
            <div class="row justify-content-center mb-4">
                <div class="col-md-4 col-sm-8">
                    <div class="card card-custom p-4 text-center h-100 border-top border-4 border-dark shadow-sm">
                        <div class="avatar-structure bg-dark text-white mx-auto mb-3">
                            P
                        </div>
                        <h5 class="fw-bold text-dark mb-1">Hendra, S.Pd.</h5>
                        <span class="badge bg-dark bg-opacity-10 text-dark fw-bold mb-2">Pembina OSIS</span>
                        <small class="text-muted d-block fw-semibold">
                            <i class="bi bi-person-badge me-1"></i> Guru / Pembina Utama
                        </small>
                    </div>
                </div>
            </div>

            <hr class="my-4 opacity-25">

            <!-- Pengurus Inti OSIS -->
            <div class="row g-3">
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card card-custom p-4 text-center h-100 border-top border-4 border-primary">
                        <div class="avatar-structure bg-primary text-white mx-auto mb-3">
                            I
                        </div>
                        <h6 class="fw-extrabold text-dark mb-1">Ipan Muzaki</h6>
                        <span class="badge bg-primary bg-opacity-10 text-primary fw-bold mb-2">Ketua OSIS</span>
                        <div class="text-muted small mt-2">
                            <i class="bi bi-mortarboard-fill me-1 text-primary"></i> XII.2 MEKATRONIKA
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card card-custom p-4 text-center h-100 border-top border-4 border-info">
                        <div class="avatar-structure bg-info text-white mx-auto mb-3">
                            A
                        </div>
                        <h6 class="fw-extrabold text-dark mb-1">Amelia Ramadhani</h6>
                        <span class="badge bg-info bg-opacity-10 text-info fw-bold mb-2">Wakil Ketua OSIS</span>
                        <div class="text-muted small mt-2">
                            <i class="bi bi-mortarboard-fill me-1 text-info"></i> XI KULINER
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card card-custom p-4 text-center h-100 border-top border-4 border-success">
                        <div class="avatar-structure bg-success text-white mx-auto mb-3">
                            R
                        </div>
                        <h6 class="fw-extrabold text-dark mb-1">Rafif Hibatullah</h6>
                        <span class="badge bg-success bg-opacity-10 text-success fw-bold mb-2">Sekretaris</span>
                        <div class="text-muted small mt-2">
                            <i class="bi bi-mortarboard-fill me-1 text-success"></i> XII.4 REKAYASA PERANGKAT LUNAK
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card card-custom p-4 text-center h-100 border-top border-4 border-warning">
                        <div class="avatar-structure bg-warning text-white mx-auto mb-3">
                            C
                        </div>
                        <h6 class="fw-extrabold text-dark mb-1">Chelse Novitasari</h6>
                        <span class="badge bg-warning bg-opacity-10 text-warning fw-bold mb-2">Bendahara</span>
                        <div class="text-muted small mt-2">
                            <i class="bi bi-mortarboard-fill me-1 text-warning"></i> XII.2 REKAYASA PERANGKAT LUNAK
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Today's Duty Schedule -->
        <div id="schedule" class="row mb-5">
            <div class="col-12 mb-4">
                <div class="card card-custom p-4 p-md-5">
                    <div
                        class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-4 border-bottom pb-3 gap-2">
                        <div>
                            <h4 class="fw-bold text-dark mb-1">
                                <i class="bi bi-clock-history text-primary me-2"></i>Jadwal Piket Hari Ini
                            </h4>
                            <p class="text-muted small mb-0">Petugas piket aktif bertugas untuk hari <strong
                                    class="text-capitalize text-primary">{{ $todayName }}</strong>.</p>
                        </div>
                        <div>
                            <span class="badge bg-primary px-3 py-2 rounded-pill fs-6 fw-normal">
                                <i class="bi bi-calendar-check me-1"></i> {{ \Carbon\Carbon::now()->format('d M Y') }}
                            </span>
                        </div>
                    </div>

                    @if ($todaySchedules->count() > 0)
                    <div class="row g-4">
                        @foreach ($todaySchedules as $item)
                        <div class="col-12">
                            <div
                                class="p-4 bg-white rounded-4 border shadow-sm h-100 d-flex flex-column justify-content-between position-relative">
                                <div>
                                    <!-- Header Kartu Piket -->
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar-piket bg-primary bg-opacity-10 text-primary">
                                                {{ strtoupper(substr($item->member_name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <h5 class="fw-bold mb-0 text-dark">{{ $item->member_name }}</h5>
                                                <small class="text-muted d-block mt-1">
                                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> Area:
                                                    <strong>{{ $item->location }}</strong>
                                                </small>
                                            </div>
                                        </div>
                                        <span
                                            class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-2 rounded-pill">
                                            <i class="bi bi-check-circle me-1"></i> Petugas Aktif
                                        </span>
                                    </div>

                                    <!-- Deskripsi / Tugas -->
                                    <div class="bg-light p-3 rounded-3 mb-3 border-start border-3 border-primary">
                                        <small class="text-muted d-block fw-semibold mb-1">TUGAS & TANGGUNG
                                            JAWAB:</small>
                                        <span class="fw-bold text-dark fs-6">{{ $item->task_name }}</span>
                                    </div>
                                </div>

                                <!-- Jam Tugas -->
                                <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                                    <span class="text-muted small"><i class="bi bi-stopwatch me-1"></i> Jam
                                        Operational:</span>
                                    <span class="fw-bold text-primary bg-primary bg-opacity-10 px-3 py-1 rounded-pill">
                                        ⏱️ {{ \Carbon\Carbon::parse($item->start_time)->format('H:i') }} -
                                        {{ \Carbon\Carbon::parse($item->end_time)->format('H:i') }} WIB
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-emoji-smile fs-1 d-block mb-2 text-primary"></i>
                        <h5>Tidak Ada Tugas Piket</h5>
                        <p class="mb-0">Tidak ada jadwal piket pengurus yang terdaftar untuk hari ini.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Section 4: Upcoming Events -->
<div id="events" class="row">
    <!-- Menambahkan text-center agar judul dan ikon berada di tengah -->
    <div class="col-12 mb-4 text-center">
        <h4 class="fw-bold text-dark">
            <i class="bi bi-calendar-event text-success me-2"></i>Kegiatan OSIS Mendatang
        </h4>
    </div>

    @forelse ($upcomingEvents as $event)
        <div class="col-md-4 mb-4">
            <div class="card card-custom h-100 overflow-hidden position-relative">

                <!-- Badge Tanggal Overlay -->
                <div class="position-absolute top-0 start-0 m-3" style="z-index: 10;">
                    <span class="badge bg-primary shadow-sm px-3 py-2 rounded-pill fw-bold">
                        <i class="bi bi-calendar3 me-1"></i>
                        @if ($event->start_date)
                            {{ \Carbon\Carbon::parse($event->start_date)->translatedFormat('d M Y') }}
                        @else
                            Tanggal TBD
                        @endif
                    </span>
                </div>

                <!-- Foto Event -->
                <div style="height: 220px; overflow: hidden;" class="bg-secondary position-relative">
                    @if($event->image)
                                    <img src="{{ asset('storage/events/' . $event->image) }}" class="card-img-top" alt="{{ $event->title }}" style="height: 220px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 220px;">
                                        <i class="fas fa-image fa-3x opacity-50"></i>
                                    </div>
                                @endif
                </div>

                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Departemen -->
                        <span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-1 rounded-pill mb-3 d-inline-block">
                            {{ $event->departement ?? ($event->OsisDepartement->name ?? 'Event') }}
                        </span>

                        <!-- Judul Event -->
                        <h5 class="fw-bold text-dark mb-2">{{ $event->event ?? 'Kegiatan OSIS' }}</h5>

                        <!-- Deskripsi -->
                        <p class="text-muted small mb-3">
                            {{ Str::limit($event->description ?? 'Tidak ada deskripsi.', 100) }}
                        </p>
                    </div>

                    <div class="pt-3 border-top d-flex align-items-center justify-content-between text-muted small">
                        <!-- Waktu / Jam -->
                        <span>
                            <i class="bi bi-clock me-1"></i>
                            @if ($event->start_date && \Carbon\Carbon::parse($event->start_date)->format('H:i') !== '00:00')
                                {{ \Carbon\Carbon::parse($event->start_date)->format('H:i') }} WIB
                            @else
                                Selesai
                            @endif
                        </span>

                        <!-- Lokasi -->
                        <span>
                            <i class="bi bi-geo-alt-fill me-1 text-danger"></i>
                            {{ $event->location ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card card-custom p-4 text-center text-muted">
                Belum ada kegiatan OSIS yang dijadwalkan.
            </div>
        </div>
    @endforelse
</div>
    </div>

    <!-- Footer -->
    <footer class="bg-white py-4 border-top mt-5">
        <div
            class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 text-muted">
            <small>&copy; {{ date('Y') }} OSIS Application. All rights reserved.</small>

            <!-- Social Media Links -->
            <div class="d-flex align-items-center gap-2">
                <a href="https://www.instagram.com/osis.smkn3sekayu" target="_blank" class="social-link"
                    title="Instagram">
                    <i class="bi bi-instagram"></i>
                </a>
                <a href="https://www.tiktok.com/@osis.smektris" target="_blank" class="social-link" title="TikTok">
                    <i class="bi bi-tiktok"></i>
                </a>
                <a href="https://www.facebook.com/Osis Smektris" target="_blank" class="social-link" title="Facebook">
                    <i class="bi bi-facebook"></i>
                </a>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
