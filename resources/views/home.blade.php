@extends('layouts.app')

@section('content')
<style>
    .stat-card {
        border-radius: 1rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08) !important;
    }
    .icon-shape {
        width: 54px;
        height: 54px;
        background: rgba(255, 255, 255, 0.25);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .avatar-circle {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background-color: #e9ecef;
        color: #495057;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .bg-gradient-primary-custom {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
    }
    .bg-gradient-success-custom {
        background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
    }
    .bg-gradient-warning-custom {
        background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);
    }
</style>

<div class="container py-3">
    <!-- Row 1: Header / Greeting -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Dashboard OSIS</h3>
            <p class="text-muted mb-0">Ringkasan statistik dan aktivitas piket harian.</p>
        </div>
        <div class="bg-white shadow-sm px-3 py-2 rounded-3 border">
            <span class="text-muted small me-2"><i class="bi bi-calendar3 me-1"></i> Hari Ini:</span>
            <strong class="text-dark">{{ \Carbon\Carbon::now()->format('d F Y') }}</strong>
        </div>
    </div>

    <!-- Row 2: Quick Stats Cards -->
    <div class="row g-3 mb-4">
        <!-- Total Members Card -->
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm stat-card bg-gradient-primary-custom text-white">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-uppercase fw-semibold tracking-wider opacity-75 small">Total Members</span>
                        <h2 class="display-6 fw-bold mb-0 mt-1">{{ $totalMembers }}</h2>
                    </div>
                    <div class="icon-shape">
                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-people-fill" viewBox="0 0 16 16">
                            <path d="M7 14s-1 0-1-1 1-4 5-4 5 3 5 4-1 1-1 1zm4-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5.784 6A2.24 2.24 0 0 1 5 13c0-1.355.68-2.75 1.936-3.72A6.3 6.3 0 0 0 5 9c-4 0-5 3-5 4s1 1 1 1zM4.5 8a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Events Card -->
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm stat-card bg-gradient-success-custom text-white">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-uppercase fw-semibold tracking-wider opacity-75 small">Total Events</span>
                        <h2 class="display-6 fw-bold mb-0 mt-1">{{ $totalEvents }}</h2>
                    </div>
                    <div class="icon-shape">
                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-calendar-event-fill" viewBox="0 0 16 16">
                            <path d="M4 .5a.5.5 0 0 0-1 0V1H2a2 2 0 0 0-2 2v1h16V3a2 2 0 0 0-2-2h-1V.5a.5.5 0 0 0-1 0V1H4zM16 14a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V5h16zm-5.146-5.146a.5.5 0 0 0-.708-.708L7.5 10.793 6.354 9.646a.5.5 0 1 0-.708.708l1.5 1.5a.5.5 0 0 0 .708 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Schedules Card -->
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm stat-card bg-gradient-warning-custom text-dark">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-uppercase fw-semibold tracking-wider opacity-75 small">Total Schedules</span>
                        <h2 class="display-6 fw-bold mb-0 mt-1">{{ $totalSchedules }}</h2>
                    </div>
                    <div class="icon-shape" style="background: rgba(0, 0, 0, 0.1);">
                        <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" fill="currentColor" class="bi bi-clock-history" viewBox="0 0 16 16">
                            <path d="M8.515 1.019A7 7 0 0 0 8 1V0a8 8 0 0 1 .589.022zm2.004.45a7 7 0 0 0-.985-.299l.219-.976c.383.086.76.2 1.122.34zm1.728 1.07a7 7 0 0 0-.797-.539l.461-.884c.312.162.612.343.896.54zm1.312 1.517a7 7 0 0 0-.54-.796l.884-.461c.2.284.381.584.54.896l-.884.361zM16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M1 8a7 7 0 1 0 14 0A7 7 0 0 0 1 8"/>
                            <path d="M8.5 4.5a.5.5 0 0 0-1 0v3.5a.5.5 0 0 0 .146.354l2.5 2.5a.5.5 0 0 0 .708-.708L8.5 7.707z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: Today's Duty Schedule -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 d-flex align-items-center justify-content-between border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fs-5">📌</span>
                        <h5 class="mb-0 fw-bold text-dark">Jadwal Piket Hari Ini</h5>
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill text-capitalize ms-1">
                            {{ $todayName }}
                        </span>
                    </div>
                </div>

                <div class="card-body p-0">
                    @if ($todaySchedules->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-muted small text-uppercase fw-semibold">
                                    <tr>
                                        <th class="ps-4 py-3" style="width: 50px;">#</th>
                                        <th class="py-3">Nama Petugas</th>
                                        <th class="py-3">Tugas Piket</th>
                                        <th class="py-3">Jam Piket</th>
                                        <th class="py-3">Lokasi</th>
                                        <th class="pe-4 py-3">Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($todaySchedules as $schedule)
                                    <tr>
                                        <td class="ps-4 text-muted fw-semibold">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="avatar-circle">
                                                    {{ strtoupper(substr($schedule->member_name, 0, 1)) }}
                                                </div>
                                                <span class="fw-bold text-dark">{{ $schedule->member_name }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info bg-opacity-10 text-info fw-semibold px-2.5 py-1.5 rounded-2">
                                                {{ $schedule->task_name }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-dark fw-medium">
                                                ⏱️ {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-secondary">📍 {{ $schedule->location }}</span>
                                        </td>
                                        <td class="pe-4 text-muted">
                                            {{ $schedule->notes ?? '-' }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <span class="display-4">🎉</span>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Tidak ada jadwal piket hari ini</h6>
                            <p class="text-muted small mb-0">Semua anggota bebas tugas untuk hari {{ ucfirst($todayName) }}.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
