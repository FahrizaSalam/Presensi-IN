@extends('layouts.app')

@section('title', 'Data Mahasiswa & RFID')
@section('header_title', 'Data Mahasiswa Teknik Komputer & RFID')

@section('content')
<!-- Header & Actions -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h5 class="fw-bold mb-1">Daftar Mahasiswa (Prodi Teknik Komputer)</h5>
        <p class="text-muted small mb-0">Kelola identitas mahasiswa dan kaitkan (pairing) nomor kartu RFID UID.</p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStudentModal">
        <i class="bi bi-person-plus me-1"></i> Tambah Mahasiswa
    </button>
</div>

<!-- Stats Strip -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card bg-white p-3 border-start border-4 border-primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted text-uppercase fw-semibold">Total Mahasiswa</div>
                    <h4 class="fw-bold mb-0">{{ $stats['total'] }}</h4>
                </div>
                <i class="bi bi-people fs-2 text-primary opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-white p-3 border-start border-4 border-success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted text-uppercase fw-semibold">Kartu Ter-pairing</div>
                    <h4 class="fw-bold mb-0 text-success">{{ $stats['paired'] }}</h4>
                </div>
                <i class="bi bi-credit-card-2-front fs-2 text-success opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-white p-3 border-start border-4 border-warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted text-uppercase fw-semibold">Belum Punya Kartu</div>
                    <h4 class="fw-bold mb-0 text-warning">{{ $stats['unpaired'] }}</h4>
                </div>
                <i class="bi bi-exclamation-circle fs-2 text-warning opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('students.index') }}" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan NIM, Nama, atau UID..." value="{{ request('search') }}">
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
                <button type="submit" class="btn btn-secondary w-100">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                @if(request('search') || request('rfid_status'))
                    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Students Table -->
<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">NIM</th>
                        <th>Nama Lengkap</th>
                        <th>Prodi / Kelas</th>
                        <th>Angkatan</th>
                        <th>Kartu RFID UID</th>
                        <th class="text-end pe-3" style="min-width: 180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td class="ps-3 fw-bold font-monospace text-primary">
                                {{ $student->nim }}
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $student->name }}</div>
                            </td>
                            <td>
                                <div><span class="badge bg-light text-dark border">{{ $student->prodi }}</span></div>
                                <small class="text-muted">Kelas: {{ $student->class_group }}</small>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary">{{ $student->angkatan }}</span>
                            </td>
                            <td>
                                @if($student->rfid_uid)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle font-monospace px-2 py-1">
                                        <i class="bi bi-check2-circle me-1"></i>{{ $student->rfid_uid }}
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">
                                        <i class="bi bi-dash-circle me-1"></i>Belum Dipairing
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-3">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#pairModal{{ $student->id }}" title="Pairing Kartu RFID">
                                        <i class="bi bi-credit-card"></i> Pair
                                    </button>
                                    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editModal{{ $student->id }}" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data mahasiswa {{ $student->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Pair RFID -->
                        <div class="modal fade" id="pairModal{{ $student->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('students.pair-rfid', $student->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Pairing Kartu RFID</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p class="small text-muted mb-3">
                                                Masukkan kode UID kartu RFID (hexadecimal) milik mahasiswa <strong>{{ $student->name }}</strong> (NIM: {{ $student->nim }}).
                                            </p>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Nomor RFID UID</label>
                                                <input type="text" name="rfid_uid" class="form-control font-monospace" placeholder="Contoh: E28068A1" value="{{ old('rfid_uid', $student->rfid_uid) }}">
                                                <div class="form-text">Biarkan kosong jika ingin melepaskan pairing kartu.</div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan Pairing</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Edit Mahasiswa -->
                        <div class="modal fade" id="editModal{{ $student->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('students.update', $student->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Edit Mahasiswa</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">NIM <span class="text-danger">*</span></label>
                                                <input type="text" name="nim" class="form-control" value="{{ old('nim', $student->nim) }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                                <input type="text" name="name" class="form-control" value="{{ old('name', $student->name) }}" required>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
                                                    <input type="text" name="class_group" class="form-control" value="{{ old('class_group', $student->class_group) }}" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">Angkatan <span class="text-danger">*</span></label>
                                                    <input type="number" name="angkatan" class="form-control" value="{{ old('angkatan', $student->angkatan) }}" required>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">RFID UID (Opsional)</label>
                                                <input type="text" name="rfid_uid" class="form-control font-monospace" value="{{ old('rfid_uid', $student->rfid_uid) }}">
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
                            <td colspan="6" class="text-center text-muted py-4">Data mahasiswa tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($students->hasPages())
            <div class="p-3 border-top">
                {{ $students->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Tambah Mahasiswa -->
<div class="modal fade" id="addStudentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('students.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Mahasiswa Teknik Komputer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">NIM <span class="text-danger">*</span></label>
                        <input type="text" name="nim" class="form-control" placeholder="Contoh: 2210511011" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Nama Mahasiswa" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
                            <input type="text" name="class_group" class="form-control" placeholder="TK-A" value="TK-A" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Angkatan <span class="text-danger">*</span></label>
                            <input type="number" name="angkatan" class="form-control" value="2022" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">RFID UID (Opsional)</label>
                        <input type="text" name="rfid_uid" class="form-control font-monospace" placeholder="Contoh: AABBCCDD">
                        <div class="form-text">Dapat diisi nanti setelah kartu RFID tersedia.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Mahasiswa</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
