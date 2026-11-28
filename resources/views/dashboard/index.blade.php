@extends('layouts.app')

@section('title', 'Dashboard Presensi')
@section('header_title', 'Dashboard Presensi Online RFID')

@section('content')
<!-- Active Session Telemetry Hero -->
<div class="mb-4">
    @if($activeCourse && $activeSession)
        <div class="hero-telemetry p-4 p-lg-5">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-4">
                <div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="badge bg-success bg-opacity-25 text-white border border-success border-opacity-50 rounded-pill d-inline-flex align-items-center gap-2 px-3 py-2 fw-semibold">
                            <span class="live-dot live-dot-white"></span> Sesi Presensi Aktif
                        </span>
                        <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-10 rounded-pill font-mono px-3 py-2">
                            {{ $activeCourse->code }}
                        </span>
                        <span class="badge bg-primary bg-opacity-50 text-white rounded-pill px-3 py-2">
                            {{ $activeSession->title }}
                        </span>
                    </div>
                    <h2 class="fw-bold mb-2">{{ $activeCourse->name }}</h2>
                    <div class="d-flex flex-wrap align-items-center gap-3 text-white-50 small">
                        <span><i class="bi bi-person-badge me-1"></i> {{ $activeCourse->lecturer ?? 'Dosen Pengampu' }}</span>
                        <span><i class="bi bi-clock me-1"></i> Dibuka pukul <span class="font-mono text-white">{{ $activeSession->opened_at->format('H:i:s') }}</span> WIB</span>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-stretch gap-3 w-100 w-lg-auto justify-content-lg-end">
                    <div class="hero-glass-box px-4 py-3 text-center d-flex flex-column justify-content-center" style="min-width: 140px;">
                        <div class="display-6 fw-bold tabular-nums lh-1 mb-1">{{ $activeSessionPresentCount }}</div>
                        <div class="small text-white-50">Mahasiswa hadir</div>
                    </div>
                    <div class="d-flex flex-column justify-content-center gap-2">
                        <a href="{{ route('attendance.live') }}" class="btn btn-light text-dark fw-semibold px-4">
                            <i class="bi bi-display"></i> Buka Live Monitor
                        </a>
                        <form action="{{ route('courses.toggle-session', $activeCourse->id) }}" method="POST" onsubmit="return confirm('Matikan sesi presensi mata kuliah {{ $activeCourse->name }}?')">
                            @csrf
                            <input type="hidden" name="action" value="stop">
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="bi bi-stop-circle"></i> Matikan Sesi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="card">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                    <div class="d-flex align-items-start gap-3">
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="badge-soft badge-soft-warning">Reader Standby</span>
                                <span class="badge-soft badge-soft-neutral">Tidak ada sesi aktif</span>
                            </div>
                            <h4 class="fw-bold mb-1">Presensi Belum Dinyalakan</h4>
                            <p class="text-muted mb-0 small" style="max-width: 60ch; text-wrap: pretty;">
                                Pemindai RFID di kelas belum memproses tap kartu. Nyalakan salah satu sesi mata kuliah di bawah untuk mulai menerima presensi.
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('courses.index') }}" class="btn btn-primary flex-shrink-0">
                        <i class="bi bi-play-circle"></i> Kelola & Nyalakan Sesi
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Key Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: rgba(37, 99, 235, 0.1); color: #2563eb;">
                    <i class="bi bi-mortarboard"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium mb-1">Mahasiswa Tekkom</div>
                    <div class="h3 mb-0 fw-bold tabular-nums">{{ $totalStudents }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: rgba(16, 185, 129, 0.12); color: #059669;">
                    <i class="bi bi-credit-card-2-front"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium mb-1">Kartu Terdaftar</div>
                    <div class="h3 mb-0 fw-bold tabular-nums">
                        {{ $pairedCards }} <span class="fs-6 fw-normal text-muted">/ {{ $totalStudents }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: rgba(14, 165, 233, 0.12); color: #0284c7;">
                    <i class="bi bi-book"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium mb-1">Mata Kuliah</div>
                    <div class="h3 mb-0 fw-bold tabular-nums">{{ $totalCourses }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: rgba(245, 158, 11, 0.12); color: #d97706;">
                    <i class="bi bi-check2-circle"></i>
                </div>
                <div>
                    <div class="text-muted small fw-medium mb-1">Tap Hari Ini</div>
                    <div class="h3 mb-0 fw-bold tabular-nums">{{ $todayAttendances }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Main Dashboard Grid -->
<div class="row g-4">
    <!-- Quick Course Session Launcher -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0 fw-bold"><i class="bi bi-lightning-charge text-warning me-2"></i>Kontrol Sesi Mata Kuliah</h6>
                </div>
                <a href="{{ route('courses.index') }}" class="btn btn-sm btn-soft-neutral">Kelola MK</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($courses as $course)
                        <div class="list-group-item d-flex justify-content-between align-items-center gap-3 px-4 py-3 border-light-subtle {{ $course->is_session_active ? 'table-row-active' : '' }}">
                            <div class="min-w-0">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <span class="badge-soft badge-soft-neutral font-mono">{{ $course->code }}</span>
                                    <span class="fw-semibold text-truncate">{{ $course->name }}</span>
                                    @if($course->is_session_active)
                                        <span class="badge-soft badge-soft-success">
                                            <span class="live-dot" style="width: 6px; height: 6px;"></span> Aktif
                                        </span>
                                    @endif
                                </div>
                                <div class="small text-muted text-truncate">
                                    <i class="bi bi-person me-1"></i>{{ $course->lecturer ?? 'Dosen belum diset' }} · {{ $course->sks }} SKS
                                </div>
                            </div>
                            <div class="flex-shrink-0">
                                @if($course->is_session_active)
                                    <form action="{{ route('courses.toggle-session', $course->id) }}" method="POST" onsubmit="return confirm('Matikan sesi mata kuliah {{ $course->name }}?')">
                                        @csrf
                                        <input type="hidden" name="action" value="stop">
                                        <button type="submit" class="btn btn-sm btn-soft-danger">
                                            <i class="bi bi-stop-circle"></i> Matikan
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('courses.toggle-session', $course->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="start">
                                        <button type="submit" class="btn btn-sm btn-soft-success">
                                            <i class="bi bi-play-circle"></i> Nyalakan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-5 text-center text-muted">
                            <i class="bi bi-book fs-2 d-block opacity-50 mb-2"></i>
                            Belum ada mata kuliah yang terdaftar.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Attendance Logs -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history text-primary me-2"></i>Presensi Terbaru</h6>
                <a href="{{ route('attendance.history') }}" class="btn btn-sm btn-soft-neutral">Semua Log</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th class="ps-4">Mahasiswa</th>
                                <th>Mata Kuliah</th>
                                <th>Waktu</th>
                                <th class="text-end pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAttendances as $att)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar-initials">
                                                {{ $att->student ? $att->student->initials : 'NA' }}
                                            </div>
                                            <div>
                                                <div class="fw-semibold">{{ $att->student ? $att->student->name : 'N/A' }}</div>
                                                <div class="small text-muted font-mono">{{ $att->student ? $att->student->nim : '-' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold">{{ $att->course ? $att->course->name : '-' }}</div>
                                        <div class="text-muted font-mono" style="font-size: 0.72rem;">UID: {{ $att->rfid_uid }}</div>
                                    </td>
                                    <td>
                                        <div class="small font-mono fw-medium">{{ $att->tapped_at->format('H:i:s') }}</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">{{ $att->tapped_at->format('d/m/Y') }}</div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <span class="badge-soft badge-soft-success">
                                            <i class="bi bi-check-lg"></i> {{ $att->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5">
                                        <i class="bi bi-inbox fs-2 d-block opacity-50 mb-2"></i>
                                        Belum ada data presensi masuk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
