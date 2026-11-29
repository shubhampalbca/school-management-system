<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Read-only student profile for teacher / parent / student portals.
 * Record-level access is decided by StudentPolicy::view, never by the URL.
 */
class StudentProfileController extends Controller
{
    public function teacherIndex(Request $request): View
    {
        $teacher = $request->user()->teacher;
        $session = AcademicSession::current();
        $q = trim((string) $request->query('q'));

        $students = ($teacher && $session)
            ? Student::query()
                ->assignedTo($teacher, $session)
                ->with(['enrollments' => fn ($e) => $e->where('academic_session_id', $session->id)->with(['schoolClass', 'section'])])
                ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                    $w->where('admission_no', 'like', "%{$q}%")
                        ->orWhere('first_name', 'like', "%{$q}%")
                        ->orWhere('last_name', 'like', "%{$q}%");
                }))
                ->orderBy('first_name')
                ->paginate(20)
                ->withQueryString()
            : Student::query()->whereRaw('1 = 0')->paginate(20);

        return view('teacher.students', ['students' => $students, 'q' => $q, 'session' => $session]);
    }

    public function show(Student $student): View
    {
        Gate::authorize('view', $student);

        return view('students.show', [
            'student' => $student->load(['guardians', 'enrollments.academicSession', 'enrollments.schoolClass', 'enrollments.section']),
            'allGuardians' => collect(),
        ]);
    }

    public function own(Request $request): View
    {
        $student = $request->user()->student;
        abort_if($student === null, 404);

        return $this->show($student);
    }

    public function photo(Student $student): StreamedResponse
    {
        Gate::authorize('view', $student);

        abort_unless($student->photo_path && Storage::disk('local')->exists($student->photo_path), 404);

        return Storage::disk('local')->response($student->photo_path);
    }
}
