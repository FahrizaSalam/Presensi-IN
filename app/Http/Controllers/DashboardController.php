<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\Course;
use App\Models\Student;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the main system dashboard
     */
    public function index(): View
    {
        $totalStudents = Student::where('prodi', 'Teknik Komputer')->count();
        $pairedCards = Student::where('prodi', 'Teknik Komputer')->whereNotNull('rfid_uid')->count();
        $totalCourses = Course::count();
        $todayAttendances = Attendance::whereDate('tapped_at', today())->count();

        // Cek apakah ada mata kuliah dengan sesi aktif
        $activeCourse = Course::where('is_session_active', true)->first();
        $activeSession = null;
        $activeSessionPresentCount = 0;

        if ($activeCourse) {
            $activeSession = AttendanceSession::where('course_id', $activeCourse->id)
                ->where('status', 'OPEN')
                ->latest('opened_at')
                ->first();

            if ($activeSession) {
                $activeSessionPresentCount = Attendance::where('attendance_session_id', $activeSession->id)->count();
            }
        }

        $recentAttendances = Attendance::with(['student', 'course'])
            ->latest('tapped_at')
            ->take(10)
            ->get();

        $courses = Course::orderBy('name')->get();

        return view('dashboard.index', compact(
            'totalStudents',
            'pairedCards',
            'totalCourses',
            'todayAttendances',
            'activeCourse',
            'activeSession',
            'activeSessionPresentCount',
            'recentAttendances',
            'courses'
        ));
    }
}
