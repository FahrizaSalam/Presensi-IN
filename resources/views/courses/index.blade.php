@extends('layouts.app')

@section('title', 'Mata Kuliah & Sesi Presensi')
@section('header_title', 'Manajemen Mata Kuliah Teknik Komputer')

@section('content')
<!-- Header & Action -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h5 class="fw-bold mb-1">Daftar Mata Kuliah</h5>
        <p class="text-muted small mb-0">Kelola mata kuliah dan nyalakan atau matikan sesi presensi untuk pemindaian RFID.</p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCourseModal">
        <i class="bi bi-plus-lg"></i> Tambah Mata Kuliah
    </button>
</div>

@if($activeCourse)
    <div class="card mb-4 border-success border-opacity-25 bg-success bg-opacity-10">
        <div class="card-body py-3 px-4 d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-success text-white" style="width: 42px; height: 42px; font-size: 1.15rem;">
                    <i class="bi bi-broadcast"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="live-dot"></span>
                        <span class="fw-bold text-dark">Sesi Aktif: {{ $activeCourse->name }}</span>
                        <span class="badge-soft badge-soft-neutral font-mono">{{ $activeCourse->code }}</span>
                    </div>
                    <div class="small text-muted">
                        {{ $activeCourse->lecturer ?? 'Dosen Pengampu' }} · Perangkat RFID siap menerima tap kartu mahasiswa.
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                <a href="{{ route('attendance.live') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-display"></i> Live Monitor
                </a>
                <form action="{{ route('courses.toggle-session', $activeCourse->id) }}" method="POST" onsubmit="return confirm('Matikan sesi presensi untuk {{ $activeCourse->name }}?')">
                    @csrf
                    <input type="hidden" name="action" value="stop">
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="bi bi-stop-circle"></i> Matikan Sesi
                    </button>
                </form>
            </div>
        </div>
    </div>
@endif

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th class="ps-4">Kode MK</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Dosen Pengampu</th>
                        <th>Status Sesi</th>
                        <th>Total Presensi</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                        <tr class="{{ $course->is_session_active ? 'table-row-active' : '' }}">
                            <td class="ps-4">
                                <span class="badge-soft badge-soft-neutral font-mono">{{ $course->code }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $course->name }}</div>
                            </td>
                            <td>
                                <span class="badge-soft badge-soft-neutral tabular-nums">{{ $course->sks }} SKS</span>
                            </td>
                            <td>
                                <span class="text-muted small">{{ $course->lecturer ?? '-' }}</span>
                            </td>
                            <td>
                                @if($course->is_session_active)
                                    <span class="badge-soft badge-soft-success">
                                        <span class="live-dot" style="width: 6px; height: 6px;"></span> Aktif (Open)
                                    </span>
                                @else
                                    <span class="badge-soft badge-soft-neutral">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge-soft badge-soft-primary tabular-nums">{{ $course->attendances_count }} tap</span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                    @if($course->is_session_active)
                                        <a href="{{ route('attendance.live') }}" class="btn btn-sm btn-soft-primary" title="Lihat Live Monitor">
                                            <i class="bi bi-display"></i> Monitor
                                        </a>
                                        <form action="{{ route('courses.toggle-session', $course->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Matikan sesi presensi untuk {{ $course->name }}?')">
                                            @csrf
                                            <input type="hidden" name="action" value="stop">
                                            <button type="submit" class="btn btn-sm btn-soft-danger" title="Matikan Sesi">
                                                <i class="bi bi-stop-circle"></i> Matikan
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('courses.toggle-session', $course->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="action" value="start">
                                            <button type="submit" class="btn btn-sm btn-soft-success" title="Nyalakan Sesi Presensi">
                                                <i class="bi bi-play-circle"></i> Nyalakan Sesi
                                            </button>
                                        </form>
                                    @endif

                                    <button type="button" class="btn btn-soft-neutral btn-icon" data-bs-toggle="modal" data-bs-target="#editCourseModal{{ $course->id }}" title="Edit Mata Kuliah" aria-label="Edit {{ $course->name }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus mata kuliah {{ $course->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-soft-danger btn-icon" title="Hapus Mata Kuliah" aria-label="Hapus {{ $course->name }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-book fs-2 d-block opacity-50 mb-2"></i>
                                <div class="fw-semibold text-dark mb-1">Belum ada mata kuliah</div>
                                <div class="small mb-3">Tambahkan mata kuliah pertama untuk mulai mengelola sesi presensi.</div>
                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addCourseModal">
                                    <i class="bi bi-plus-lg"></i> Tambah Mata Kuliah
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('modals')
@foreach($courses as $course)
    <div class="modal fade" id="editCourseModal{{ $course->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('courses.update', $course->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Edit Mata Kuliah</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Kode Mata Kuliah <span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control font-mono" value="{{ old('code', $course->code) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Nama Mata Kuliah <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $course->name) }}" required>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <label class="form-label fw-semibold small">SKS <span class="text-danger">*</span></label>
                                <input type="number" name="sks" class="form-control" min="1" max="6" value="{{ old('sks', $course->sks) }}" required>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-semibold small">Dosen Pengampu</label>
                                <input type="text" name="lecturer" class="form-control" value="{{ old('lecturer', $course->lecturer) }}">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-soft-neutral" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<div class="modal fade" id="addCourseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('courses.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Mata Kuliah Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Kode Mata Kuliah <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control font-mono" placeholder="Contoh: TK3105" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Mata Kuliah <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Pemrograman Internet of Things" required>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <label class="form-label fw-semibold small">SKS <span class="text-danger">*</span></label>
                            <input type="number" name="sks" class="form-control" min="1" max="6" value="3" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold small">Dosen Pengampu</label>
                            <input type="text" name="lecturer" class="form-control" placeholder="Nama Dosen Lengkap">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-neutral" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Mata Kuliah</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endpush
