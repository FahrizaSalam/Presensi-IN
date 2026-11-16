@extends('layouts.app')

@section('title', 'Mata Kuliah & Sesi Presensi')
@section('header_title', 'Manajemen Mata Kuliah Teknik Komputer')

@section('content')
<!-- Header & Action -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold mb-1">Daftar Mata Kuliah</h5>
        <p class="text-muted small mb-0">Kelola mata kuliah dan nyalakan/matikan sesi presensi untuk pemindaian RFID.</p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCourseModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Mata Kuliah
    </button>
</div>

@if($activeCourse)
    <div class="alert alert-success d-flex align-items-center justify-content-between mb-4 border-0 shadow-sm" role="alert">
        <div class="d-flex align-items-center gap-3">
            <span class="badge-live-pulse bg-success" style="width: 14px; height: 14px;"></span>
            <div>
                <strong>Sesi Aktif Saat Ini:</strong> {{ $activeCourse->name }} ({{ $activeCourse->code }}) — <em>{{ $activeCourse->lecturer }}</em>
                <div class="small text-muted">Perangkat RFID sedang menerima presensi untuk mata kuliah ini.</div>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('attendance.live') }}" class="btn btn-sm btn-outline-success fw-semibold">
                <i class="bi bi-display me-1"></i> Live Monitor
            </a>
            <form action="{{ route('courses.toggle-session', $activeCourse->id) }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="stop">
                <button type="submit" class="btn btn-sm btn-danger fw-semibold">
                    <i class="bi bi-stop-circle me-1"></i> Matikan Sesi
                </button>
            </form>
        </div>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 120px;">Kode MK</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Dosen Pengampu</th>
                        <th>Status Sesi</th>
                        <th>Total Presensi</th>
                        <th class="text-end pe-3" style="min-width: 250px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($courses as $course)
                        <tr class="{{ $course->is_session_active ? 'table-success-subtle' : '' }}">
                            <td class="ps-3">
                                <span class="badge bg-secondary font-monospace">{{ $course->code }}</span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $course->name }}</div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $course->sks }} SKS</span>
                            </td>
                            <td>
                                <span class="text-secondary small">{{ $course->lecturer ?? '-' }}</span>
                            </td>
                            <td>
                                @if($course->is_session_active)
                                    <span class="badge bg-success d-inline-flex align-items-center gap-1 px-2 py-1">
                                        <span class="badge-live-pulse bg-white" style="width: 6px; height: 6px;"></span> AKTIF (OPEN)
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border px-2 py-1">
                                        NONAKTIF
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info-subtle text-info border">
                                    {{ $course->attendances_count }} tap
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <div class="btn-group btn-group-sm" role="group">
                                    @if($course->is_session_active)
                                        <a href="{{ route('attendance.live') }}" class="btn btn-info text-white" title="Lihat Live Monitor">
                                            <i class="bi bi-display"></i> Monitor
                                        </a>
                                        <form action="{{ route('courses.toggle-session', $course->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Matikan sesi presensi untuk {{ $course->name }}?')">
                                            @csrf
                                            <input type="hidden" name="action" value="stop">
                                            <button type="submit" class="btn btn-danger" title="Matikan Sesi">
                                                <i class="bi bi-stop-circle"></i> Matikan
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('courses.toggle-session', $course->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="action" value="start">
                                            <button type="submit" class="btn btn-success" title="Nyalakan Sesi Presensi">
                                                <i class="bi bi-play-circle"></i> Nyalakan Sesi
                                            </button>
                                        </form>
                                    @endif

                                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editCourseModal{{ $course->id }}" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus mata kuliah {{ $course->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Edit Modal for this Course -->
                        <div class="modal fade" id="editCourseModal{{ $course->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('courses.update', $course->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Edit Mata Kuliah</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Kode Mata Kuliah <span class="text-danger">*</span></label>
                                                <input type="text" name="code" class="form-control" value="{{ old('code', $course->code) }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Nama Mata Kuliah <span class="text-danger">*</span></label>
                                                <input type="text" name="name" class="form-control" value="{{ old('name', $course->name) }}" required>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label fw-semibold">SKS <span class="text-danger">*</span></label>
                                                    <input type="number" name="sks" class="form-control" min="1" max="6" value="{{ old('sks', $course->sks) }}" required>
                                                </div>
                                                <div class="col-md-8 mb-3">
                                                    <label class="form-label fw-semibold">Dosen Pengampu</label>
                                                    <input type="text" name="lecturer" class="form-control" value="{{ old('lecturer', $course->lecturer) }}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada mata kuliah yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Mata Kuliah -->
<div class="modal fade" id="addCourseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('courses.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Mata Kuliah Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kode Mata Kuliah <span class="text-danger">*</span></label>
                        <input type="text" name="code" class="form-control" placeholder="Contoh: TK3105" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Mata Kuliah <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Pemrograman Internet of Things" required>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold">SKS <span class="text-danger">*</span></label>
                            <input type="number" name="sks" class="form-control" min="1" max="6" value="3" required>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-semibold">Dosen Pengampu</label>
                            <input type="text" name="lecturer" class="form-control" placeholder="Nama Dosen Lengkap">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Mata Kuliah</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
