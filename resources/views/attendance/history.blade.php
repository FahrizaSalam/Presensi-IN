@extends('layouts.app')

@section('title', 'Rekapitulasi Presensi')
@section('header_title', 'Rekapitulasi Riwayat Presensi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h5 class="fw-bold mb-1">Riwayat Kehadiran Mahasiswa</h5>
        <p class="text-muted small mb-0">Telusuri riwayat presensi hasil tap RFID berdasarkan mata kuliah, tanggal, dan status.</p>
    </div>
    <a href="{{ route('attendance.live') }}" class="btn btn-soft-primary">
        <i class="bi bi-broadcast"></i> Buka Live Monitor
    </a>
</div>

<!-- Filter Box -->
<div class="card mb-4">
    <div class="card-body py-3">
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
                    <i class="bi bi-funnel"></i> Filter
                </button>
                @if(request('course_id') || request('date') || request('status'))
                    <a href="{{ route('attendance.history') }}" class="btn btn-soft-neutral">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Attendance Records Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th class="ps-4">Tanggal & Waktu</th>
                        <th>NIM</th>
                        <th>Mahasiswa</th>
                        <th>Mata Kuliah</th>
                        <th>Sesi</th>
                        <th>RFID UID</th>
                        <th class="text-end pe-4">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $att)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-semibold text-dark tabular-nums">{{ $att->tapped_at->format('d/m/Y') }}</div>
                                <div class="small text-muted font-mono"><i class="bi bi-clock me-1"></i>{{ $att->tapped_at->format('H:i:s') }} WIB</div>
                            </td>
                            <td class="font-mono fw-semibold text-primary">
                                {{ $att->student ? $att->student->nim : '-' }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-initials">{{ $att->student ? $att->student->initials : 'NA' }}</div>
                                    <div>
                                        <div class="fw-semibold text-dark">{{ $att->student ? $att->student->name : 'N/A' }}</div>
                                        <div class="small text-muted">Kelas {{ $att->student ? $att->student->class_group : '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="badge-soft badge-soft-neutral font-mono">{{ $att->course ? $att->course->code : '' }}</span>
                                    <span class="fw-semibold text-dark">{{ $att->course ? $att->course->name : '-' }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge-soft badge-soft-neutral">
                                    {{ $att->attendanceSession ? $att->attendanceSession->title : 'Sesi Presensi' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-soft badge-soft-neutral font-mono">{{ $att->rfid_uid }}</span>
                            </td>
                            <td class="text-end pe-4">
                                <span class="badge-soft badge-soft-success">
                                    <i class="bi bi-check2-circle"></i> {{ $att->status }}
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
            <div class="p-3 px-4 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="small text-muted">
                    Menampilkan {{ $attendances->firstItem() }}–{{ $attendances->lastItem() }} dari {{ $attendances->total() }} catatan
                </div>
                <div>
                    {{ $attendances->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
