<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * Display a listing of students in Teknik Komputer
     */
    public function index(Request $request): View
    {
        $query = Student::query()->where('prodi', 'Teknik Komputer');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nim', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('rfid_uid', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('rfid_status')) {
            if ($status === 'paired') {
                $query->whereNotNull('rfid_uid');
            } elseif ($status === 'unpaired') {
                $query->whereNull('rfid_uid');
            }
        }

        $students = $query->orderBy('nim')->paginate(15)->withQueryString();

        $stats = [
            'total' => Student::where('prodi', 'Teknik Komputer')->count(),
            'paired' => Student::where('prodi', 'Teknik Komputer')->whereNotNull('rfid_uid')->count(),
            'unpaired' => Student::where('prodi', 'Teknik Komputer')->whereNull('rfid_uid')->count(),
        ];

        return view('students.index', compact('students', 'stats'));
    }

    /**
     * Store a newly created student
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nim' => 'required|string|max:20|unique:students,nim',
            'name' => 'required|string|max:150',
            'rfid_uid' => 'nullable|string|max:50|unique:students,rfid_uid',
            'class_group' => 'required|string|max:20',
            'angkatan' => 'required|integer|min:2018|max:2030',
        ]);

        $validated['prodi'] = 'Teknik Komputer';
        if (!empty($validated['rfid_uid'])) {
            $validated['rfid_uid'] = strtoupper(trim($validated['rfid_uid']));
        }

        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', "Mahasiswa {$validated['name']} ({$validated['nim']}) berhasil ditambahkan.");
    }

    /**
     * Update the specified student
     */
    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'nim' => 'required|string|max:20|unique:students,nim,' . $student->id,
            'name' => 'required|string|max:150',
            'rfid_uid' => 'nullable|string|max:50|unique:students,rfid_uid,' . $student->id,
            'class_group' => 'required|string|max:20',
            'angkatan' => 'required|integer|min:2018|max:2030',
        ]);

        if (!empty($validated['rfid_uid'])) {
            $validated['rfid_uid'] = strtoupper(trim($validated['rfid_uid']));
        } else {
            $validated['rfid_uid'] = null;
        }

        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', "Data mahasiswa {$student->name} berhasil diperbarui.");
    }

    /**
     * Remove the specified student
     */
    public function destroy(Student $student): RedirectResponse
    {
        $name = $student->name;
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', "Mahasiswa {$name} berhasil dihapus.");
    }

    /**
     * Pair or update RFID UID for a student
     */
    public function pairRfid(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate([
            'rfid_uid' => 'nullable|string|max:50|unique:students,rfid_uid,' . $student->id,
        ]);

        $uid = !empty($validated['rfid_uid']) ? strtoupper(trim($validated['rfid_uid'])) : null;
        $student->update(['rfid_uid' => $uid]);

        $msg = $uid
            ? "Kartu RFID ({$uid}) berhasil di-pairing ke mahasiswa {$student->name}."
            : "Pairing kartu RFID mahasiswa {$student->name} telah dilepas.";

        return redirect()->route('students.index')->with('success', $msg);
    }
}
