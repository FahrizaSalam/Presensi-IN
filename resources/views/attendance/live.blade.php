@extends('layouts.app')

@section('title', 'Live Monitor Presensi RFID')
@section('header_title', 'Live Monitoring Presensi RFID (Real-Time)')

@section('content')
@if($activeCourse && $activeSession)
    <!-- Active Session Hero Bar -->
    <div class="card bg-dark text-white border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-success d-inline-flex align-items-center gap-2 px-3 py-2 text-uppercase fw-bold">
                            <span class="badge-live-pulse bg-white"></span> LIVE STREAMING MQTT
                        </span>
                        <span class="badge bg-secondary font-monospace">{{ $activeCourse->code }}</span>
                        <span class="badge bg-primary">{{ $activeSession->title }}</span>
                    </div>
                    <h2 class="fw-bold mb-1">{{ $activeCourse->name }}</h2>
                    <p class="text-white-50 mb-0">
                        <i class="bi bi-person me-1"></i> Dosen: <strong>{{ $activeCourse->lecturer ?? 'Dosen Pengampu' }}</strong>
                        <span class="mx-2">•</span>
                        <i class="bi bi-calendar-event me-1"></i> {{ $activeSession->session_date->format('d M Y') }}
                        <span class="mx-2">•</span>
                        <i class="bi bi-clock me-1"></i> Dibuka pukul {{ $activeSession->opened_at->format('H:i:s') }} WIB
                    </p>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-secondary bg-opacity-25 border border-secondary rounded px-4 py-2 text-center">
                        <div class="display-6 fw-bold text-warning" id="countPresent">{{ $attendances->count() }}</div>
                        <div class="small text-white-50">Mahasiswa Hadir</div>
                    </div>
                    <form action="{{ route('courses.toggle-session', $activeCourse->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mematikan sesi presensi mata kuliah ini?')">
                        @csrf
                        <input type="hidden" name="action" value="stop">
                        <button type="submit" class="btn btn-danger btn-lg fw-bold">
                            <i class="bi bi-stop-circle me-1"></i> Matikan Sesi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Progress and Status -->
    <div class="card shadow-sm mb-4">
        <div class="card-body py-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small fw-semibold text-muted text-uppercase">Persentase Kehadiran Kelas</span>
                <span class="small fw-bold text-primary" id="progressText">
                    {{ $attendances->count() }} dari {{ $totalStudents }} Mahasiswa ({{ $totalStudents > 0 ? round(($attendances->count() / $totalStudents) * 100) : 0 }}%)
                </span>
            </div>
            <div class="progress" style="height: 10px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" id="progressBar" role="progressbar" style="width: {{ $totalStudents > 0 ? ($attendances->count() / $totalStudents) * 100 : 0 }}%;"></div>
            </div>
        </div>
    </div>

    <!-- Live Attendance Log Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
            <div class="d-flex align-items-center gap-2">
                <h5 class="mb-0 fw-bold"><i class="bi bi-broadcast text-primary me-2"></i>Daftar Mahasiswa Masuk</h5>
                <span class="badge bg-light text-muted border" id="pollingStatus">
                    <i class="bi bi-arrow-repeat spin me-1"></i> Auto-Sync Tiap 2.5s
                </span>
            </div>
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" id="soundToggle" checked>
                <label class="form-check-label small fw-semibold text-muted" for="soundToggle">Suara Notifikasi Tap</label>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="attendanceTable">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 60px;">No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                            <th>Kelas</th>
                            <th>UID Kartu</th>
                            <th>Waktu Tap</th>
                            <th class="text-end pe-4">Status</th>
                        </tr>
                    </thead>
                    <tbody id="attendanceList">
                        @forelse($attendances as $idx => $att)
                            <tr data-id="{{ $att->id }}">
                                <td class="ps-4 fw-bold text-muted">{{ $loop->iteration }}</td>
                                <td class="font-monospace fw-bold text-primary">{{ $att->student ? $att->student->nim : '-' }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $att->student ? $att->student->name : 'N/A' }}</div>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $att->student ? $att->student->class_group : '-' }}</span></td>
                                <td><span class="badge bg-secondary-subtle text-secondary font-monospace">{{ $att->rfid_uid }}</span></td>
                                <td>
                                    <i class="bi bi-clock me-1 text-muted"></i>{{ $att->tapped_at->format('H:i:s') }}
                                </td>
                                <td class="text-end pe-4">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1">
                                        <i class="bi bi-check2-circle me-1"></i>{{ $att->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr id="emptyRow">
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <div class="fs-1 text-secondary opacity-50 mb-2"><i class="bi bi-upc-scan"></i></div>
                                    <h6 class="fw-bold mb-1">Sesi Presensi Siap</h6>
                                    <p class="small mb-0">Silakan tap kartu RFID mahasiswa pada perangkat pemindai.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@else
    <!-- No Active Session Notice -->
    <div class="card border-0 shadow-sm py-5 text-center">
        <div class="card-body">
            <div class="fs-1 text-warning mb-3">
                <i class="bi bi-exclamation-triangle"></i>
            </div>
            <h4 class="fw-bold mb-2">Tidak Ada Sesi Presensi yang Sedang Aktif</h4>
            <p class="text-muted col-md-6 mx-auto mb-4">
                Sistem RFID reader dikunci hingga sesi presensi mata kuliah dinyalakan oleh admin atau dosen. Silakan buka daftar mata kuliah dan klik <strong>"Nyalakan Sesi"</strong>.
            </p>
            <a href="{{ route('courses.index') }}" class="btn btn-primary btn-lg fw-semibold">
                <i class="bi bi-play-circle me-1"></i> Buka Menu Mata Kuliah
            </a>
        </div>
    </div>
@endif
@endsection

@push('scripts')
@if($activeCourse && $activeSession)
<script>
    const totalStudents = {{ $totalStudents }};
    let previousCount = {{ $attendances->count() }};
    const soundToggle = document.getElementById('soundToggle');

    // Web Audio API simple chime
    function playChime() {
        if (!soundToggle || !soundToggle.checked) return;
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(880, ctx.currentTime); // Note A5
            osc.frequency.exponentialRampToValueAtTime(1760, ctx.currentTime + 0.15); // Note A6
            gain.gain.setValueAtTime(0.2, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.3);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.3);
        } catch (e) {
            console.error('Audio chime error:', e);
        }
    }

    async function pollLiveData() {
        try {
            const response = await fetch("{{ route('attendance.live-data') }}");
            const data = await response.json();

            if (!data.is_active) {
                // If session was closed from elsewhere, reload page
                location.reload();
                return;
            }

            const currentCount = data.total_present;
            const countElem = document.getElementById('countPresent');
            if (countElem) {
                countElem.textContent = currentCount;
            }

            // Update Progress bar
            const percent = totalStudents > 0 ? Math.round((currentCount / totalStudents) * 100) : 0;
            const progressBar = document.getElementById('progressBar');
            const progressText = document.getElementById('progressText');
            if (progressBar) progressBar.style.width = percent + '%';
            if (progressText) progressText.textContent = `${currentCount} dari ${totalStudents} Mahasiswa (${percent}%)`;

            // If new attendance arrived
            if (currentCount > previousCount) {
                playChime();
                renderTable(data.attendances);
                previousCount = currentCount;
            }
        } catch (err) {
            console.error('Polling error:', err);
        }
    }

    function renderTable(attendances) {
        const tbody = document.getElementById('attendanceList');
        if (!tbody) return;

        if (attendances.length === 0) return;

        let html = '';
        attendances.forEach((att, index) => {
            html += `
                <tr class="table-success-subtle">
                    <td class="ps-4 fw-bold text-muted">${index + 1}</td>
                    <td class="font-monospace fw-bold text-primary">${att.nim}</td>
                    <td><div class="fw-semibold">${att.name}</div></td>
                    <td><span class="badge bg-light text-dark border">${att.class_group}</span></td>
                    <td><span class="badge bg-secondary-subtle text-secondary font-monospace">${att.rfid_uid}</span></td>
                    <td><i class="bi bi-clock me-1 text-muted"></i>${att.tapped_at}</td>
                    <td class="text-end pe-4">
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1">
                            <i class="bi bi-check2-circle me-1"></i>${att.status}
                        </span>
                    </td>
                </tr>
            `;
        });
        tbody.innerHTML = html;
    }

    // Polling interval every 2500ms
    setInterval(pollLiveData, 2500);
</script>
@endif
@endpush
