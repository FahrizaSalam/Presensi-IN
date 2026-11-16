<?php

namespace App\Http\Controllers;

use App\Models\AttendanceSession;
use App\Models\Course;
use App\Services\MqttService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    /**
     * Display a listing of courses with active session state
     */
    public function index(): View
    {
        $courses = Course::with(['attendanceSessions' => function ($q) {
            $q->latest('opened_at');
        }])
        ->withCount('attendances')
        ->orderBy('code')
        ->get();

        $activeCourse = Course::where('is_session_active', true)->first();

        return view('courses.index', compact('courses', 'activeCourse'));
    }

    /**
     * Store a newly created course
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:courses,code',
            'name' => 'required|string|max:150',
            'sks' => 'required|integer|min:1|max:6',
            'lecturer' => 'nullable|string|max:150',
        ]);

        Course::create($validated);

        return redirect()->route('courses.index')
            ->with('success', "Mata kuliah {$validated['name']} ({$validated['code']}) berhasil ditambahkan.");
    }

    /**
     * Update the specified course
     */
    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:courses,code,' . $course->id,
            'name' => 'required|string|max:150',
            'sks' => 'required|integer|min:1|max:6',
            'lecturer' => 'nullable|string|max:150',
        ]);

        $course->update($validated);

        return redirect()->route('courses.index')
            ->with('success', "Data mata kuliah {$course->name} berhasil diperbarui.");
    }

    /**
     * Remove the specified course
     */
    public function destroy(Course $course): RedirectResponse
    {
        $name = $course->name;

        // If active, turn off session first
        if ($course->is_session_active) {
            app(MqttService::class)->publishSessionStatus('CLOSED', $course);
        }

        $course->delete();

        return redirect()->route('courses.index')
            ->with('success', "Mata kuliah {$name} berhasil dihapus.");
    }

    /**
     * Toggle session active state (Nyalakan / Matikan Sesi Presensi)
     */
    public function toggleSession(Request $request, Course $course, MqttService $mqttService): RedirectResponse
    {
        $action = $request->input('action', 'start');

        if ($action === 'start') {
            // 1. Matikan sesi aktif pada mata kuliah lain agar RFID fokus pada 1 mata kuliah yang diajarkan
            Course::where('id', '!=', $course->id)
                ->where('is_session_active', true)
                ->update(['is_session_active' => false]);

            AttendanceSession::where('course_id', '!=', $course->id)
                ->where('status', 'OPEN')
                ->update([
                    'status' => 'CLOSED',
                    'closed_at' => now(),
                ]);

            // 2. Aktifkan mata kuliah ini
            $course->update(['is_session_active' => true]);

            // 3. Buat attendance session baru
            $sessionCount = AttendanceSession::where('course_id', $course->id)->count();
            $newSession = AttendanceSession::create([
                'course_id' => $course->id,
                'title' => 'Pertemuan ' . ($sessionCount + 1),
                'session_date' => now()->toDateString(),
                'opened_at' => now(),
                'status' => 'OPEN',
            ]);

            // 4. Publikasikan status OPEN ke HiveMQ
            $mqttPublished = $mqttService->publishSessionStatus('OPEN', $course, $newSession);

            $statusMsg = $mqttPublished
                ? "Sesi presensi untuk {$course->name} BERHASIL dinyalakan! Status dipublikasikan ke HiveMQ."
                : "Sesi presensi dinyalakan (catatan: broker MQTT sedang offline/unreachable).";

            return redirect()->route('attendance.live')
                ->with('success', $statusMsg);
        } else {
            // Matikan Sesi
            $course->update(['is_session_active' => false]);

            AttendanceSession::where('course_id', $course->id)
                ->where('status', 'OPEN')
                ->update([
                    'status' => 'CLOSED',
                    'closed_at' => now(),
                ]);

            $mqttService->publishSessionStatus('CLOSED', $course);

            return redirect()->route('courses.index')
                ->with('success', "Sesi presensi mata kuliah {$course->name} telah DIMATIKAN.");
        }
    }
}
