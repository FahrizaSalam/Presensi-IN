<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    /**
     * View Live Attendance Monitor
     */
    public function live(): View
    {
        $activeCourse = Course::where('is_session_active', true)->first();
        $activeSession = null;
        $attendances = collect();
        $totalStudents = Student::where('prodi', 'Teknik Komputer')->count();

        if ($activeCourse) {
            $activeSession = AttendanceSession::where('course_id', $activeCourse->id)
                ->where('status', 'OPEN')
                ->latest('opened_at')
                ->first();

            if ($activeSession) {
                $attendances = Attendance::with('student')
                    ->where('attendance_session_id', $activeSession->id)
                    ->latest('tapped_at')
                    ->get();
            }
        }

        return view('attendance.live', compact('activeCourse', 'activeSession', 'attendances', 'totalStudents'));
    }

    /**
     * JSON Endpoint for real-time AJAX Polling
     */
    public function liveData(): JsonResponse
    {
        $activeCourse = Course::where('is_session_active', true)->first();
        if (!$activeCourse) {
            return response()->json([
                'is_active' => false,
                'message' => 'Tidak ada sesi mata kuliah yang sedang aktif.',
                'attendances' => [],
                'total_present' => 0,
            ]);
        }

        $activeSession = AttendanceSession::where('course_id', $activeCourse->id)
            ->where('status', 'OPEN')
            ->latest('opened_at')
            ->first();

        if (!$activeSession) {
            return response()->json([
                'is_active' => false,
                'message' => 'Sesi belum dibuka.',
                'attendances' => [],
                'total_present' => 0,
            ]);
        }

        $attendances = Attendance::with('student')
            ->where('attendance_session_id', $activeSession->id)
            ->latest('tapped_at')
            ->get()
            ->map(function ($att) {
                return [
                    'id' => $att->id,
                    'nim' => $att->student ? $att->student->nim : '-',
                    'name' => $att->student ? $att->student->name : 'Tidak Terdaftar',
                    'initials' => $att->student ? $att->student->initials : 'NA',
                    'class_group' => $att->student ? $att->student->class_group : '-',
                    'rfid_uid' => $att->rfid_uid,
                    'tapped_at' => $att->tapped_at ? $att->tapped_at->format('H:i:s') : '-',
                    'status' => $att->status,
                ];
            });

        return response()->json([
            'is_active' => true,
            'course' => [
                'id' => $activeCourse->id,
                'code' => $activeCourse->code,
                'name' => $activeCourse->name,
                'lecturer' => $activeCourse->lecturer,
            ],
            'session' => [
                'id' => $activeSession->id,
                'title' => $activeSession->title,
                'opened_at' => $activeSession->opened_at ? $activeSession->opened_at->format('d M Y, H:i') : '-',
            ],
            'total_present' => $attendances->count(),
            'attendances' => $attendances,
        ]);
    }

    /**
     * View Attendance History / Rekapitulasi
     */
    public function history(Request $request): View
    {
        $courses = Course::orderBy('name')->get();
        $query = Attendance::with(['student', 'course', 'attendanceSession']);

        if ($courseId = $request->input('course_id')) {
            $query->where('course_id', $courseId);
        }

        if ($date = $request->input('date')) {
            $query->whereDate('tapped_at', $date);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $attendances = $query->latest('tapped_at')->paginate(20)->withQueryString();

        return view('attendance.history', compact('attendances', 'courses'));
    }
}
