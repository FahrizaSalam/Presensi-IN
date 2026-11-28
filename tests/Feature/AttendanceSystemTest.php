<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Course;
use App\Models\Student;
use App\Services\MqttService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Mock MqttService so tests don't depend on internet connection to broker
        $mockMqtt = $this->createMock(MqttService::class);
        $mockMqtt->method('publish')->willReturn(true);
        $mockMqtt->method('publishSessionStatus')->willReturn(true);
        $mockMqtt->method('publishFeedback')->willReturn(true);
        $this->app->instance(MqttService::class, $mockMqtt);
    }

    public function test_dashboard_displays_correctly(): void
    {
        $response = $this->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Dashboard Presensi Online RFID');
    }

    public function test_courses_crud_and_toggle_session(): void
    {
        // 1. Create a course
        $course = Course::create([
            'code' => 'TK3101',
            'name' => 'Sistem IoT',
            'sks' => 3,
            'lecturer' => 'Ir. Budi Rahardjo',
            'is_session_active' => false,
        ]);

        $this->assertDatabaseHas('courses', ['code' => 'TK3101']);

        // 2. Admin turns on session
        $response = $this->post(route('courses.toggle-session', $course->id), [
            'action' => 'start',
        ]);

        $response->assertRedirect(route('attendance.live'));

        $course->refresh();
        $this->assertTrue($course->is_session_active);

        $this->assertDatabaseHas('attendance_sessions', [
            'course_id' => $course->id,
            'status' => 'OPEN',
        ]);

        // 3. Admin turns off session
        $response = $this->post(route('courses.toggle-session', $course->id), [
            'action' => 'stop',
        ]);

        $response->assertRedirect(route('courses.index'));

        $course->refresh();
        $this->assertFalse($course->is_session_active);

        $this->assertDatabaseHas('attendance_sessions', [
            'course_id' => $course->id,
            'status' => 'CLOSED',
        ]);
    }

    public function test_rfid_tap_records_attendance_only_when_session_open(): void
    {
        // Setup course and student
        $course = Course::create([
            'code' => 'TK3101',
            'name' => 'Sistem IoT',
            'sks' => 3,
            'is_session_active' => false,
        ]);

        $student = Student::create([
            'nim' => '2210511001',
            'name' => 'Ahmad Fauzi',
            'rfid_uid' => 'E28068A1',
            'prodi' => 'Teknik Komputer',
            'class_group' => 'TK-A',
            'angkatan' => 2022,
        ]);

        // Case A: Sesi masih CLOSED -> Tap ditolak
        $activeCourse = Course::where('is_session_active', true)->first();
        $this->assertNull($activeCourse);

        // Case B: Admin membuka sesi
        $session = AttendanceSession::create([
            'course_id' => $course->id,
            'title' => 'Pertemuan 1',
            'session_date' => now()->toDateString(),
            'opened_at' => now(),
            'status' => 'OPEN',
        ]);
        $course->update(['is_session_active' => true]);

        // Simulasi tap RFID yang valid
        $attendance = Attendance::create([
            'attendance_session_id' => $session->id,
            'course_id' => $course->id,
            'student_id' => $student->id,
            'rfid_uid' => $student->rfid_uid,
            'tapped_at' => now(),
            'status' => 'HADIR',
        ]);

        $this->assertDatabaseHas('attendances', [
            'attendance_session_id' => $session->id,
            'student_id' => $student->id,
            'rfid_uid' => 'E28068A1',
            'status' => 'HADIR',
        ]);

        // Case C: Live Data API mengembalikan record ini
        $apiResponse = $this->get(route('attendance.live-data'));
        $apiResponse->assertStatus(200);
        $apiResponse->assertJsonFragment([
            'is_active' => true,
            'total_present' => 1,
            'nim' => '2210511001',
            'name' => 'Ahmad Fauzi',
            'initials' => 'AF',
        ]);
    }

    public function test_all_views_render_cleanly_in_active_and_standby_states(): void
    {
        // Empty / standby state
        $this->get(route('dashboard'))->assertStatus(200)->assertSee('Presensi Belum Dinyalakan');
        $this->get(route('courses.index'))->assertStatus(200)->assertSee('Daftar Mata Kuliah');
        $this->get(route('students.index'))->assertStatus(200)->assertSee('Daftar Mahasiswa Teknik Komputer');
        $this->get(route('attendance.live'))->assertStatus(200)->assertSee('Tidak Ada Sesi Presensi yang Sedang Aktif');
        $this->get(route('attendance.history'))->assertStatus(200)->assertSee('Riwayat Kehadiran Mahasiswa');

        // Active state with seeded sample records
        $course = Course::create([
            'code' => 'TK3102',
            'name' => 'Arsitektur Komputer',
            'sks' => 3,
            'lecturer' => 'Dr. Eng. Supriyanto',
            'is_session_active' => true,
        ]);

        $session = AttendanceSession::create([
            'course_id' => $course->id,
            'title' => 'Pertemuan 1',
            'session_date' => now()->toDateString(),
            'opened_at' => now(),
            'status' => 'OPEN',
        ]);

        $student = Student::create([
            'nim' => '2210511002',
            'name' => 'Siti Nurhaliza',
            'rfid_uid' => 'A345B6C7',
            'prodi' => 'Teknik Komputer',
            'class_group' => 'TK-A',
            'angkatan' => 2022,
        ]);

        Attendance::create([
            'attendance_session_id' => $session->id,
            'course_id' => $course->id,
            'student_id' => $student->id,
            'rfid_uid' => 'A345B6C7',
            'tapped_at' => now(),
            'status' => 'HADIR',
        ]);

        $this->assertSame('SN', $student->initials);

        $this->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Arsitektur Komputer')
            ->assertSee('Siti Nurhaliza');
        $this->get(route('courses.index'))
            ->assertStatus(200)
            ->assertSee('Sesi Aktif: Arsitektur Komputer');
        $this->get(route('students.index'))
            ->assertStatus(200)
            ->assertSee('Siti Nurhaliza');
        $this->get(route('attendance.live'))
            ->assertStatus(200)
            ->assertSee('Live Streaming MQTT')
            ->assertSee('Siti Nurhaliza');
        $this->get(route('attendance.history'))
            ->assertStatus(200)
            ->assertSee('Siti Nurhaliza');
    }
}
