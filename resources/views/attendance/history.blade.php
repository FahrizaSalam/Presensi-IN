@extends('layouts.app')

@section('title', 'Rekapitulasi Presensi')
@section('header_title', 'Rekapitulasi Riwayat Presensi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold mb-1">Riwayat Kehadiran Mahasiswa</h5>
        <p class="text-muted small mb-0">Lihat rekapitulasi presensi hasil tap RFID berdasarkan mata kuliah dan tanggal.</p>
    </div>
    <div>
        <a href="{{ route('attendance.live') }}" class="btn btn-outline-primary">
            <i class="bi bi-broadcast me-1"></i> Buka Live Monitor
        </a>
    </div>
</div>

<!-- Filter Box -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('attendance.history') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">Mata Kuliah</label>
                <select name="course_id" class="form-select">
                    <option value="">Semua Mata Kuliah</option>
                    @foreach($courses as $c)
                        <option value="{{ $c->id }}" {{ request('course_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->code }} - {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Tanggal Presensi</label>
                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="HADIR" {{ request('status') == 'HADIR' ? 'selected' : '' }}>HADIR</option>
                    <option value="TERLAMBAT" {{ request('status') == 'TERLAMBAT' ? 'selected' : '' }}>TERLAMBAT</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                @if(request('course_id') || request('date') || request('status'))
                    <a href="{{ route('attendance.history') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Attendance Records Table -->
<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Tanggal & Waktu</th>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Mata Kuliah</th>
                        <th>Sesi</th>
                        <th>RFID UID</th>
                        <th class="text-end pe-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $att)
                        <tr>
                            <td class="ps-3">
                                <div class="fw-semibold text-dark">{{ $att->tapped_at->format('d/m/Y') }}</div>
                                <div class="small text-muted"><i class="bi bi-clock me-1"></i>{{ $att->tapped_at->format('H:i:s') }} WIB</div>
                            </td>
                            <td class="font-monospace fw-bold text-primary">
                                {{ $att->student ? $att->student->nim : '-' }}
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $att->student ? $att->student->name : 'N/A' }}</div>
                                <div class="small text-muted">Kelas: {{ $att->student ? $att->student->class_group : '-' }}</div>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary me-1">{{ $att->course ? $att->course->code : '' }}</span>
                                <span class="fw-semibold">{{ $att->course ? $att->course->name : '-' }}</span>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $att->attendanceSession ? $att->attendanceSession->title : 'Sesi Presensi' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-light text-muted border font-monospace">{{ $att->rfid_uid }}</span>
                            </td>
                            <td class="text-end pe-3">
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1">
                                    <i class="bi bi-check2-circle me-1"></i>{{ $att->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block opacity-50 mb-2"></i>
                                Tidak ada data presensi yang sesuai kriteria filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($attendances->hasPages())
            <div class="p-3 border-top">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
