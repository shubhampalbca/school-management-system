<?php

namespace App\Http\Controllers;

use App\Models\AcademicSession;
use App\Models\ClassSubject;
use App\Models\Guardian;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $session = AcademicSession::current();

        if ($user->isAdmin()) {
            return view('dashboard.admin', [
                'session' => $session,
                'stats' => [
                    'Active students' => Student::where('status', 'active')->count(),
                    'Active teachers' => Teacher::where('status', 'active')->count(),
                    'Parents' => Guardian::count(),
                    'Classes' => SchoolClass::count(),
                    'Sections' => Section::count(),
                    'Subjects' => Subject::count(),
                ],
                'recentStudents' => Student::latest()->limit(5)->get(),
            ]);
        }

        if ($user->hasRole('teacher')) {
            $assignments = ($user->teacher && $session)
                ? ClassSubject::with(['schoolClass', 'section', 'subject'])
                    ->where('academic_session_id', $session->id)
                    ->where('teacher_id', $user->teacher->id)
                    ->get()
                : collect();

            $ownSections = $user->teacher
                ? $user->teacher->sections()->with('schoolClass')->get()
                : collect();

            return view('dashboard.teacher', compact('session', 'assignments', 'ownSections'));
        }

        if ($user->hasRole('student')) {
            return view('dashboard.student', ['student' => $user->student, 'session' => $session]);
        }

        if ($user->hasRole('parent')) {
            $children = $user->guardian ? $user->guardian->students()->get() : collect();

            return view('dashboard.parent', compact('children'));
        }

        return view('dashboard.other');
    }
}
