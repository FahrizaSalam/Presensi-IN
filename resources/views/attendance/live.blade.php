@extends('layouts.app')

@section('title', 'Live Monitor Presensi RFID')
@section('header_title', 'Live Monitoring Presensi RFID (Real-Time)')

@section('content')
@if($activeCourse && $activeSession)
    <!-- Active Session Telemetry Hero -->
    <div class="hero-telemetry p-4 p-lg-5 mb-4">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-4">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="badge bg-success bg-opacity-25 text-white border border-success border-opacity-50 rounded-pill d-inline-flex align-items-center gap-2 px-3 py-2 fw-semibold">
                        <span class="live-dot live-dot-white"></span> Live Streaming MQTT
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
                    <span><i class="bi bi-person me-1"></i> {{ $activeCourse->lecturer ?? 'Dosen Pengampu' }}</span>
                    <span><i class="bi bi-calendar-event me-1"></i> {{ $activeSession->session_date->locale('id')->translatedFormat('d M Y') }}</span>
                    <span><i class="bi bi-clock me-1"></i> Dibuka pukul <span class="font-mono text-white">{{ $activeSession->opened_at->format('H:i:s') }}</span> WIB</span>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-stretch gap-3 w-100 w-lg-auto justify-content-lg-end">
                <div class="hero-glass-box px-4 py-3 text-center d-flex flex-column justify-content-center" style="min-width: 145px;">
                    <div class="display-6 fw-bold text-warning tabular-nums lh-1 mb-1" id="countPresent">{{ $attendances->count() }}</div>
                    <div class="small text-white-50">Mahasiswa hadir</div>
                </div>
                <div class="d-flex align-items-center">
                    <form action="{{ route('courses.toggle-session', $activeCourse->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mematikan sesi presensi mata kuliah ini?')">
                        @csrf
                        <input type="hidden" name="action" value="stop">
                        <button type="submit" class="btn btn-danger btn-lg px-4">
                            <i class="bi bi-stop-circle"></i> Matikan Sesi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Progress Bar -->
    <div class="card mb-4">
        <div class="card-body py-3 px-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small fw-semibold text-muted">Persentase Kehadiran Kelas</span>
                <span class="small fw-bold text-primary tabular-nums" id="progressText">
                    {{ $attendances->count() }} dari {{ $totalStudents }} Mahasiswa ({{ $totalStudents > 0 ? round(($attendances->count() / $totalStudents) * 100) : 0 }}%)
                </span>
            </div>
            <div class="progress rounded-pill bg-light" style="height: 10px;">
                <div class="progress-bar rounded-pill bg-success" id="progressBar" role="progressbar" style="width: 0%; transition: width 400ms ease;" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $totalStudents > 0 ? round(($attendances->count() / $totalStudents) * 100) : 0 }}"></div>
            </div>
        </div>
    </div>

    <div id="liveMonitorConfig" class="d-none"
        data-total-students="{{ $totalStudents }}"
        data-previous-count="{{ $attendances->count() }}"
        data-initial-percent="{{ $totalStudents > 0 ? round(($attendances->count() / $totalStudents) * 100) : 0 }}"
        data-live-url="{{ route('attendance.live-data') }}"
        data-rendered-ids="{{ $attendances->pluck('id')->values()->toJson() }}">
    </div>

    <!-- Live Attendance Log Table -->
    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h5 class="mb-0 fw-bold"><i class="bi bi-broadcast text-primary me-2"></i>Daftar Mahasiswa Masuk</h5>
                <span class="badge-soft badge-soft-neutral" id="pollingStatus">
                    <i class="bi bi-arrow-repeat icon-spin"></i> Sinkron otomatis 2.5s
                </span>
            </div>
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" id="soundToggle" checked>
                <label class="form-check-label small fw-medium text-muted" for="soundToggle">Suara Notifikasi Tap</label>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern" id="attendanceTable">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 64px;">No</th>
                            <th>NIM</th>
                            <th>Mahasiswa</th>
                            <th>Kelas</th>
                            <th>UID Kartu</th>
                            <th>Waktu Tap</th>
                            <th class="text-end pe-4">Status</th>
                        </tr>
                    </thead>
                    <tbody id="attendanceList">
                        @forelse($attendances as $att)
                            <tr data-id="{{ $att->id }}">
                                <td class="ps-4 fw-semibold text-muted tabular-nums">{{ $loop->iteration }}</td>
                                <td class="font-mono fw-semibold text-primary">{{ $att->student ? $att->student->nim : '-' }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-initials">{{ $att->student ? $att->student->initials : 'NA' }}</div>
                                        <div class="fw-semibold text-dark">{{ $att->student ? $att->student->name : 'N/A' }}</div>
                                    </div>
                                </td>
                                <td><span class="badge-soft badge-soft-neutral">{{ $att->student ? $att->student->class_group : '-' }}</span></td>
                                <td><span class="badge-soft badge-soft-neutral font-mono">{{ $att->rfid_uid }}</span></td>
                                <td class="font-mono small">
                                    <i class="bi bi-clock me-1 text-muted"></i>{{ $att->tapped_at->format('H:i:s') }}
                                </td>
                                <td class="text-end pe-4">
                                    <span class="badge-soft badge-soft-success">
                                        <i class="bi bi-check2-circle"></i> {{ $att->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr id="emptyRow">
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <div class="stat-icon mx-auto mb-3 bg-primary bg-opacity-10 text-primary" style="width: 56px; height: 56px; border-radius: 16px;">
                                        <i class="bi bi-upc-scan fs-3"></i>
                                    </div>
                                    <h6 class="fw-bold text-dark mb-1">Sesi Presensi Siap</h6>
                                    <p class="small mb-0">Tempelkan kartu RFID mahasiswa pada reader ESP32 untuk mencatat kehadiran.</p>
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
    <div class="card py-5 text-center">
        <div class="card-body">
            <div class="stat-icon mx-auto mb-3" style="width: 60px; height: 60px; border-radius: 16px; background: var(--amber-soft); color: #d97706;">
                <i class="bi bi-shield-lock fs-3"></i>
            </div>
            <h4 class="fw-bold mb-2">Tidak Ada Sesi Presensi yang Sedang Aktif</h4>
            <p class="text-muted col-md-6 mx-auto mb-4 small" style="text-wrap: pretty;">
                Pemindai RFID dikunci hingga sesi presensi mata kuliah dinyalakan oleh admin atau dosen. Buka daftar mata kuliah dan klik tombol <strong>Nyalakan Sesi</strong>.
            </p>
            <a href="{{ route('courses.index') }}" class="btn btn-primary px-4">
                <i class="bi bi-play-circle"></i> Buka Menu Mata Kuliah
            </a>
        </div>
    </div>
@endif
@endsection

@push('scripts')
@if($activeCourse && $activeSession)
<script>
    const configEl = document.getElementById('liveMonitorConfig');
    const totalStudents = Number(configEl?.dataset.totalStudents || 0);
    let renderedIds = new Set(JSON.parse(configEl?.dataset.renderedIds || '[]'));
    let previousCount = Number(configEl?.dataset.previousCount || 0);
    const liveDataUrl = configEl?.dataset.liveUrl || '';
    const soundToggle = document.getElementById('soundToggle');

    const initialBar = document.getElementById('progressBar');
    if (initialBar) {
        initialBar.style.width = `${Number(configEl?.dataset.initialPercent || 0)}%`;
    }

    function playChime() {
        if (!soundToggle || !soundToggle.checked) return;
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(880, ctx.currentTime);
            osc.frequency.exponentialRampToValueAtTime(1760, ctx.currentTime + 0.15);
            gain.gain.setValueAtTime(0.18, ctx.currentTime);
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
            const response = await fetch(liveDataUrl);
            const data = await response.json();

            if (!data.is_active) {
                location.reload();
                return;
            }

            const currentCount = data.total_present;
            const countElem = document.getElementById('countPresent');
            if (countElem) {
                countElem.textContent = currentCount;
            }

            const percent = totalStudents > 0 ? Math.round((currentCount / totalStudents) * 100) : 0;
            const progressBar = document.getElementById('progressBar');
            const progressText = document.getElementById('progressText');
            if (progressBar) progressBar.style.width = percent + '%';
            if (progressText) progressText.textContent = `${currentCount} dari ${totalStudents} Mahasiswa (${percent}%)`;

            if (currentCount > previousCount) {
                playChime();
                renderTable(data.attendances);
                previousCount = currentCount;
            }
        } catch (err) {
            console.error('Polling error:', err);
        }
    }

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str ?? '';
        return div.innerHTML;
    }

    function renderTable(attendances) {
        const tbody = document.getElementById('attendanceList');
        if (!tbody || attendances.length === 0) return;

        let html = '';
        attendances.forEach((att, index) => {
            const isNew = !renderedIds.has(att.id);
            renderedIds.add(att.id);
            html += `
                <tr data-id="${att.id}" class="${isNew ? 'row-enter' : ''}">
                    <td class="ps-4 fw-semibold text-muted tabular-nums">${index + 1}</td>
                    <td class="font-mono fw-semibold text-primary">${escapeHtml(att.nim)}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-initials">${escapeHtml(att.initials || 'NA')}</div>
                            <div class="fw-semibold text-dark">${escapeHtml(att.name)}</div>
                        </div>
                    </td>
                    <td><span class="badge-soft badge-soft-neutral">${escapeHtml(att.class_group)}</span></td>
                    <td><span class="badge-soft badge-soft-neutral font-mono">${escapeHtml(att.rfid_uid)}</span></td>
                    <td class="font-mono small"><i class="bi bi-clock me-1 text-muted"></i>${escapeHtml(att.tapped_at)}</td>
                    <td class="text-end pe-4">
                        <span class="badge-soft badge-soft-success">
                            <i class="bi bi-check2-circle"></i> ${escapeHtml(att.status)}
                        </span>
                    </td>
                </tr>
            `;
        });
        tbody.innerHTML = html;
    }

    setInterval(pollLiveData, 2500);
</script>
@endif
@endpush
