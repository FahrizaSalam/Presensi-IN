@extends('layouts.app')

@section('title', 'Data Mahasiswa & RFID')
@section('header_title', 'Data Mahasiswa Teknik Komputer & RFID')

@section('content')
<!-- Header & Actions -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h5 class="fw-bold mb-1">Daftar Mahasiswa Teknik Komputer</h5>
        <p class="text-muted small mb-0">Kelola data mahasiswa dan pairing nomor seri kartu RFID UID.</p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">
        <i class="bi bi-person-plus"></i> Tambah Mahasiswa
    </button>
</div>

<!-- Stats Strip -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: rgba(37, 99, 235, 0.1); color: #2563eb;">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <div class="small text-muted fw-medium">Total Mahasiswa</div>
                    <div class="h4 fw-bold mb-0 tabular-nums">{{ $stats['total'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: rgba(16, 185, 129, 0.12); color: #059669;">
                    <i class="bi bi-credit-card-2-front"></i>
                </div>
                <div>
                    <div class="small text-muted fw-medium">Kartu Ter-pairing</div>
                    <div class="h4 fw-bold mb-0 text-success tabular-nums">{{ $stats['paired'] }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="stat-icon" style="background: rgba(245, 158, 11, 0.12); color: #d97706;">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
                <div>
                    <div class="small text-muted fw-medium">Belum Punya Kartu</div>
                    <div class="h4 fw-bold mb-0 text-warning tabular-nums">{{ $stats['unpaired'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" action="{{ route('students.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 10px 0 0 10px; border-color: var(--border-strong);">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-1" style="border-radius: 0 10px 10px 0;" placeholder="Cari NIM, Nama, atau UID kartu..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-4">
                <select name="rfid_status" class="form-select">
                    <option value="">Semua Status RFID</option>
                    <option value="paired" {{ request('rfid_status') == 'paired' ? 'selected' : '' }}>Sudah Ada Kartu RFID</option>
                    <option value="unpaired" {{ request('rfid_status') == 'unpaired' ? 'selected' : '' }}>Belum Ada Kartu RFID</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-soft-primary w-100">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                @if(request('search') || request('rfid_status'))
                    <a href="{{ route('students.index') }}" class="btn btn-soft-neutral">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Students Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern">
                <thead>
                    <tr>
                        <th class="ps-4">NIM</th>
                        <th>Mahasiswa</th>
                        <th>Prodi / Kelas</th>
                        <th>Angkatan</th>
                        <th>Kartu RFID UID</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td class="ps-4 fw-semibold font-mono text-primary">
                                {{ $student->nim }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-initials">{{ $student->initials }}</div>
                                    <div class="fw-semibold text-dark">{{ $student->name }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span class="badge-soft badge-soft-neutral">{{ $student->prodi }}</span>
                                    <span class="small text-muted">{{ $student->class_group }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge-soft badge-soft-neutral tabular-nums">{{ $student->angkatan }}</span>
                            </td>
                            <td>
                                @if($student->rfid_uid)
                                    <span class="badge-soft badge-soft-success font-mono">
                                        <i class="bi bi-check2-circle"></i> {{ $student->rfid_uid }}
                                    </span>
                                @else
                                    <span class="badge-soft badge-soft-warning">
                                        <i class="bi bi-dash-circle"></i> Belum Dipairing
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                    <button type="button" class="btn btn-sm btn-soft-primary" data-bs-toggle="modal" data-bs-target="#pairModal{{ $student->id }}" title="Pairing Kartu RFID">
                                        <i class="bi bi-credit-card"></i> Pair
                                    </button>
                                    <button type="button" class="btn btn-soft-neutral btn-icon" data-bs-toggle="modal" data-bs-target="#editModal{{ $student->id }}" title="Edit Mahasiswa" aria-label="Edit {{ $student->name }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data mahasiswa {{ $student->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-soft-danger btn-icon" title="Hapus Mahasiswa" aria-label="Hapus {{ $student->name }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-people fs-2 d-block opacity-50 mb-2"></i>
                                Data mahasiswa tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($students->hasPages())
            <div class="p-3 px-4 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="small text-muted">
                    Menampilkan {{ $students->firstItem() }}–{{ $students->lastItem() }} dari {{ $students->total() }} mahasiswa
                </div>
                <div>
                    {{ $students->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('modals')
@foreach($students as $student)
    <!-- Modal Pair RFID -->
    <div class="modal fade" id="pairModal{{ $student->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('students.pair-rfid', $student->id) }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Pairing Kartu RFID</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <p class="small text-muted mb-3">
                            Masukkan kode UID kartu RFID (hexadecimal) milik mahasiswa <strong>{{ $student->name }}</strong> (<span class="font-mono">{{ $student->nim }}</span>).
                        </p>
                        <div>
                            <label class="form-label fw-semibold small">Nomor RFID UID</label>
                            <input type="text" name="rfid_uid" class="form-control font-mono" placeholder="Contoh: E28068A1" value="{{ old('rfid_uid', $student->rfid_uid) }}">
                            <div class="form-text">Kosongkan bila ingin melepaskan pairing kartu dari mahasiswa ini.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-soft-neutral" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Pairing</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Mahasiswa -->
    <div class="modal fade" id="editModal{{ $student->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('students.update', $student->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Edit Mahasiswa</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">NIM <span class="text-danger">*</span></label>
                            <input type="text" name="nim" class="form-control font-mono" value="{{ old('nim', $student->nim) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $student->name) }}" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold small">Kelas <span class="text-danger">*</span></label>
                                <input type="text" name="class_group" class="form-control" value="{{ old('class_group', $student->class_group) }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold small">Angkatan <span class="text-danger">*</span></label>
                                <input type="number" name="angkatan" class="form-control" value="{{ old('angkatan', $student->angkatan) }}" required>
                            </div>
                        </div>
                        <div>
                            <label class="form-label fw-semibold small">RFID UID (Opsional)</label>
                            <input type="text" name="rfid_uid" class="form-control font-mono" value="{{ old('rfid_uid', $student->rfid_uid) }}">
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

<!-- Modal Tambah Mahasiswa -->
<div class="modal fade" id="addStudentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('students.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Mahasiswa Teknik Komputer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">NIM <span class="text-danger">*</span></label>
                        <input type="text" name="nim" class="form-control font-mono" placeholder="Contoh: 2210511011" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Nama Mahasiswa" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small">Kelas <span class="text-danger">*</span></label>
                            <input type="text" name="class_group" class="form-control" placeholder="TK-A" value="TK-A" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold small">Angkatan <span class="text-danger">*</span></label>
                            <input type="number" name="angkatan" class="form-control" value="2022" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label fw-semibold small">RFID UID (Opsional)</label>
                        <input type="text" name="rfid_uid" class="form-control font-mono" placeholder="Contoh: AABBCCDD">
                        <div class="form-text">Dapat diisi nanti setelah kartu RFID tersedia.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-neutral" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Mahasiswa</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endpush
