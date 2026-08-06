<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumentasi Kegiatan - OSIS SMKN 3 Sekayu</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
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
                        <a class="nav-link nav-link-custom active text-primary" href="{{ route('front.event.index') }}">Kegiatan</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header Section -->
    <section class="py-5 bg-white border-bottom">
        <div class="container text-center py-4">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold mb-2">GALERI & DOKUMENTASI</span>
            <h2 class="fw-bold text-dark display-6">Seluruh Kegiatan OSIS</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                Jelajahi seluruh arsip kegiatan, dokumentasi acara, dan berita terkini dari OSIS SMK Negeri 3 Sekayu.
            </p>
        </div>
    </section>

    <!-- Main Content Container -->
    <div class="container my-5">

        <!-- Grid Event -->
        <div class="row g-4">
            @forelse ($events as $event)
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3 + 1) * 100 }}">
                <div class="card card-custom h-100 d-flex flex-column justify-content-between">
                    <div>
                        <!-- Container Image Zoom -->
                        <div class="img-zoom-container bg-light" style="height: 220px;">
                            <span class="badge bg-dark bg-opacity-75 backdrop-blur position-absolute top-0 start-0 m-3 px-3 py-2 rounded-pill fw-normal small" style="z-index: 2;">
                                <i class="bi bi-calendar3 me-1"></i>
                                @if ($event->start_date)
                                    {{ \Carbon\Carbon::parse($event->start_date)->translatedFormat('d M Y') }}
                                @else
                                    Tanggal TBD
                                @endif
                            </span>

                            @if($event->image)
                                <img src="{{ asset('storage/events/' . $event->image) }}" class="w-100 h-100 object-fit-cover" alt="{{ $event->event }}">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted bg-slate-100">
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
                        <div class="pt-3 mb-3 border-top d-flex align-items-center justify-content-between text-muted small">
                            <span>
                                <i class="bi bi-clock me-1 text-primary"></i>
                                @if ($event->start_date && \Carbon\Carbon::parse($event->start_date)->format('H:i') !== '00:00')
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

                        <a href="{{ route('front.event.show', $event->id) }}" class="btn btn-outline-primary btn-sm w-100 rounded-pill fw-semibold py-2">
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
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5">
            {{ $events->links() }}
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
        <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 text-muted">
            <div>
                <small class="d-block">&copy; {{ date('Y') }} OSIS SMKN 3 Sekayu. All rights reserved.</small>
                <small class="text-muted">Developed by <span class="fw-semibold text-dark">Chelse Novitasari</span></small>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="https://www.instagram.com/osis.smkn3sekayu" target="_blank" class="social-link" title="Instagram">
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
