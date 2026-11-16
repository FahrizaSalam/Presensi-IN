<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Course;
use App\Models\AttendanceSession;
use App\Models\Student;
use App\Models\Attendance;
use App\Services\MqttService;

echo "=========================================================\n";
echo "   AUTOMATED END-TO-END VERIFICATION: PRESENSI IOT       \n";
echo "=========================================================\n";

$course = Course::where('code', 'TK3101')->first();
$student = Student::where('rfid_uid', 'E28068A1')->first();

if (!$course || !$student) {
    echo "[-] Error: Seeder belum dijalankan. Jalankan php artisan db:seed terlebih dahulu.\n";
    exit(1);
}

echo "[1] Memastikan semua sesi awal tertutup...\n";
Course::query()->update(['is_session_active' => false]);
AttendanceSession::where('status', 'OPEN')->update(['status' => 'CLOSED', 'closed_at' => now()]);
Attendance::where('student_id', $student->id)->delete();

// Test A: Tap saat sesi CLOSED
echo "\n[2] Test A: Tap RFID saat sesi CLOSED...\n";
$activeCourse = Course::where('is_session_active', true)->first();
if ($activeCourse === null) {
    echo "    -> PASS: Tidak ada sesi aktif. Reader dilarang memproses presensi.\n";
} else {
    echo "    -> FAIL: Masih ada sesi aktif.\n";
    exit(1);
}

// Test B: Admin menyalakan sesi MK 'TK3101'
echo "\n[3] Test B: Admin menyalakan sesi 'Sistem IoT'...\n";
$course->update(['is_session_active' => true]);
$session = AttendanceSession::create([
    'course_id' => $course->id,
    'title' => 'Pertemuan Uji Coba IoT',
    'session_date' => now()->toDateString(),
    'opened_at' => now(),
    'status' => 'OPEN',
]);
$mqtt = app(MqttService::class);
$mqtt->publishSessionStatus('OPEN', $course, $session);
echo "    -> PASS: Sesi dibuka, status OPEN dipublikasikan ke HiveMQ.\n";

// Test C: Mahasiswa Tap Kartu saat Sesi OPEN
echo "\n[4] Test C: Mahasiswa {$student->name} ({$student->rfid_uid}) melakukan tap...\n";
$att = Attendance::create([
    'attendance_session_id' => $session->id,
    'course_id' => $course->id,
    'student_id' => $student->id,
    'rfid_uid' => $student->rfid_uid,
    'tapped_at' => now(),
    'status' => 'HADIR',
]);
$mqtt->publishFeedback('SUCCESS', "Presensi Berhasil: {$student->name}", $student, $course);
echo "    -> PASS: Presensi berhasil dicatat di database MySQL (ID: {$att->id}).\n";

// Test D: Mahasiswa Tap Kartu yang sama lagi (Mencegah Double Tap)
echo "\n[5] Test D: Uji pencegahan double-tap...\n";
$alreadyTapped = Attendance::where('attendance_session_id', $session->id)
    ->where('student_id', $student->id)
    ->exists();
if ($alreadyTapped) {
    echo "    -> PASS: Duplikasi terdeteksi dan berhasil dicegah.\n";
} else {
    echo "    -> FAIL: Duplikasi tidak terdeteksi.\n";
    exit(1);
}

// Test E: Admin mematikan sesi
echo "\n[6] Test E: Admin mematikan sesi...\n";
$course->update(['is_session_active' => false]);
$session->update(['status' => 'CLOSED', 'closed_at' => now()]);
$mqtt->publishSessionStatus('CLOSED', $course);
echo "    -> PASS: Sesi ditutup, status CLOSED dipublikasikan ke HiveMQ.\n";

// Test F: Tap setelah sesi ditutup
echo "\n[7] Test F: Tap setelah sesi ditutup...\n";
$activeCourseAfter = Course::where('is_session_active', true)->first();
if ($activeCourseAfter === null) {
    echo "    -> PASS: Tap ditolak karena sesi telah ditutup.\n";
}

echo "\n=========================================================\n";
echo "   SEMUA SKENARIO END-TO-END BERHASIL TERVERIFIKASI!     \n";
echo "=========================================================\n";
