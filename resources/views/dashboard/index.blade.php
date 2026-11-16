@extends('layouts.app')

@section('title', 'Dashboard Presensi')
@section('header_title', 'Dashboard Presensi Online RFID')

@section('content')
<!-- Active Session Banner -->
<div class="row mb-4">
    <div class="col-12">
        @if($activeCourse && $activeSession)
            <div class="card border-0 shadow-sm bg-primary text-white position-relative overflow-hidden">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-success d-inline-flex align-items-center gap-2 px-3 py-2 text-uppercase fw-semibold">
                                    <span class="badge-live-pulse bg-white"></span> Sesi Presensi Aktif
                                </span>
                                <span class="badge bg-light text-primary fw-semibold">{{ $activeCourse->code }}</span>
                            </div>
                            <h3 class="fw-bold mb-1">{{ $activeCourse->name }}</h3>
                            <p class="mb-0 text-white-50">
                                <i class="bi bi-person-badge me-1"></i> Dosen: {{ $activeCourse->lecturer ?? 'Dosen Pengampu' }}
                                <span class="mx-2">•</span>
                                <i class="bi bi-clock me-1"></i> Dibuka sejak: {{ $activeSession->opened_at->format('H:i:s') }} WIB
                            </p>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="text-center bg-white bg-opacity-25 px-4 py-2 rounded">
                                <div class="fs-3 fw-bold">{{ $activeSessionPresentCount }}</div>
                                <div class="small text-white-50">Mahasiswa Hadir</div>
                            </div>
                            <div class="d-flex flex-column gap-2">
                                <a href="{{ route('attendance.live') }}" class="btn btn-light fw-semibold text-primary">
                                    <i class="bi bi-display me-1"></i> Buka Live Monitor
                                </a>
                                <form action="{{ route('courses.toggle-session', $activeCourse->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mematikan sesi presensi ini?')">
                                    @csrf
                                    <input type="hidden" name="action" value="stop">
                                    <button type="submit" class="btn btn-danger btn-sm w-100 fw-semibold">
                                        <i class="bi bi-stop-circle me-1"></i> Matikan Sesi
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="card border-0 shadow-sm border-start border-4 border-warning bg-white">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="badge bg-secondary text-uppercase fw-semibold">
                                    <i class="bi bi-shield-lock me-1"></i> Tidak Ada Sesi Aktif
                                </span>
                                <span class="badge bg-light text-muted border">RFID Reader Standby / Locked</span>
                            </div>
                            <h4 class="fw-bold text-dark mb-1">Presensi Belum Dinyalakan</h4>
                            <p class="text-muted mb-0 small">
                                Perangkat RFID scanner di kelas belum memproses tap kartu. Nyalakan sesi mata kuliah di bawah untuk membuka presensi.
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('courses.index') }}" class="btn btn-primary fw-semibold">
                                <i class="bi bi-play-circle me-1"></i> Pilih & Nyalakan Sesi MK
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Key Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-3 fs-3">
                    <i class="bi bi-mortarboard"></i>
                </div>
                <div>
                    <h6 class="card-title text-muted mb-1 small text-uppercase fw-semibold">Mahasiswa Tekkom</h6>
                    <h3 class="mb-0 fw-bold">{{ $totalStudents }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="p-3 bg-success bg-opacity-10 text-success rounded-3 fs-3">
                    <i class="bi bi-credit-card-2-front"></i>
                </div>
                <div>
                    <h6 class="card-title text-muted mb-1 small text-uppercase fw-semibold">Kartu Terdaftar</h6>
                    <h3 class="mb-0 fw-bold">{{ $pairedCards }} <span class="fs-6 fw-normal text-muted">/ {{ $totalStudents }}</span></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="p-3 bg-info bg-opacity-10 text-info rounded-3 fs-3">
                    <i class="bi bi-book"></i>
                </div>
                <div>
                    <h6 class="card-title text-muted mb-1 small text-uppercase fw-semibold">Mata Kuliah</h6>
                    <h3 class="mb-0 fw-bold">{{ $totalCourses }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="p-3 bg-warning bg-opacity-10 text-warning rounded-3 fs-3">
                    <i class="bi bi-check2-circle"></i>
                </div>
                <div>
                    <h6 class="card-title text-muted mb-1 small text-uppercase fw-semibold">Tap Hari Ini</h6>
                    <h3 class="mb-0 fw-bold">{{ $todayAttendances }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Quick Course Session Launcher -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                <h6 class="mb-0 fw-bold"><i class="bi bi-lightning-charge text-warning me-2"></i>Nyalakan Sesi Mata Kuliah</h6>
                <a href="{{ route('courses.index') }}" class="btn btn-sm btn-outline-secondary">Kelola MK</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($courses as $course)
                        <div class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-secondary">{{ $course->code }}</span>
                                    <span class="fw-semibold">{{ $course->name }}</span>
                                    @if($course->is_session_active)
                                        <span class="badge bg-success d-inline-flex align-items-center gap-1">
                                            <span class="badge-live-pulse bg-white" style="width: 6px; height: 6px;"></span> AKTIF
                                        </span>
                                    @endif
                                </div>
                                <div class="small text-muted mt-1">
                                    <i class="bi bi-person me-1"></i>{{ $course->lecturer ?? 'Dosen belum diset' }} ({{ $course->sks }} SKS)
                                </div>
                            </div>
                            <div>
                                @if($course->is_session_active)
                                    <form action="{{ route('courses.toggle-session', $course->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="stop">
                                        <button type="submit" class="btn btn-sm btn-danger fw-semibold">
                                            <i class="bi bi-stop-circle me-1"></i> Matikan
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('courses.toggle-session', $course->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="action" value="start">
                                        <button type="submit" class="btn btn-sm btn-success fw-semibold">
                                            <i class="bi bi-play-circle me-1"></i> Nyalakan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted">Belum ada mata kuliah yang terdaftar.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Attendance Logs -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history text-primary me-2"></i>Presensi Terakhir</h6>
                <a href="{{ route('attendance.history') }}" class="btn btn-sm btn-outline-secondary">Semua Log</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Mahasiswa</th>
                                <th>Mata Kuliah</th>
                                <th>Waktu</th>
                                <th class="text-end pe-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAttendances as $att)
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-semibold">{{ $att->student ? $att->student->name : 'N/A' }}</div>
                                        <div class="small text-muted">{{ $att->student ? $att->student->nim : '-' }}</div>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold">{{ $att->course ? $att->course->name : '-' }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">UID: <code>{{ $att->rfid_uid }}</code></div>
                                    </td>
                                    <td>
                                        <div class="small">{{ $att->tapped_at->format('H:i:s') }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $att->tapped_at->format('d/m/Y') }}</div>
                                    </td>
                                    <td class="text-end pe-3">
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            <i class="bi bi-check-lg me-1"></i>{{ $att->status }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada data presensi hari ini.</td>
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
