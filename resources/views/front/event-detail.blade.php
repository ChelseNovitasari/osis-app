@extends('layouts.app') {{-- Sesuaikan layout utama kamu --}}

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                <!-- Gambar Utama -->
                @if($event->image)
                    <img src="{{ asset('storage/events/' . $event->image) }}" class="img-fluid w-100" style="max-height: 400px; object-fit: cover;" alt="{{ $event->event }}">
                @endif

                <div class="card-body p-4">
                    <!-- Badge Sekbid (Ditampilkan di Detail) -->
                    <span class="badge bg-success px-3 py-2 rounded-pill mb-3">
                        <i class="bi bi-building me-1"></i>
                        {{ $event->OsisDepartement->name ?? ($event->departement ?? 'Sekbid OSIS') }}
                    </span>

                    <h2 class="fw-bold text-dark mb-3">{{ $event->event }}</h2>

                    <!-- Meta Info: Tanggal, Waktu, Lokasi -->
                    <div class="d-flex flex-wrap gap-3 text-muted small pb-3 mb-4 border-bottom">
                        <div>
                            <i class="bi bi-calendar3 text-primary me-1"></i>
                            {{ $event->start_date ? \Carbon\Carbon::parse($event->start_date)->translatedFormat('d F Y') : 'TBD' }}
                        </div>
                        <div>
                            <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                            {{ $event->location }}
                        </div>
                    </div>

                    <!-- Isi Deskripsi/Dokumentasi -->
                    <div class="text-dark style-description" style="line-height: 1.8;">
                        {!! nl2br(e($event->description)) !!}
                    </div>
                </div>
            </div>

             <!-- Tombol Kembali -->
             <div class="justify-content-end d-flex gap-2 mt-2">
            <a href="{{ route('front.index') }}" class="btn btn-outline-secondary btn-sm mb-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
            </a>
            </div>
        </div>
    </div>
</div>
@endsection
