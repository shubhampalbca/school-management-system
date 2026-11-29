<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentRequest;
use App\Models\AcademicSession;
use App\Models\AuditLog;
use App\Models\Guardian;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Services\AdmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function __construct(private readonly AdmissionService $admissions)
    {
    }

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Student::class);

        $session = AcademicSession::current();
        $q = trim((string) $request->query('q'));

        $students = Student::query()
            ->with(['enrollments' => fn ($e) => $e
                ->when($session, fn ($x) => $x->where('academic_session_id', $session->id))
                ->with(['schoolClass', 'section'])])
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('admission_no', 'like', "%{$q}%")
                    ->orWhere('first_name', 'like', "%{$q}%")
                    ->orWhere('last_name', 'like', "%{$q}%");
            }))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->query('status')))
            ->when($request->filled('class_id') || $request->filled('section_id'), function ($query) use ($request, $session) {
                $query->whereHas('enrollments', function ($e) use ($request, $session) {
                    $session && $e->where('academic_session_id', $session->id);
                    $request->filled('class_id') && $e->where('class_id', $request->integer('class_id'));
                    $request->filled('section_id') && $e->where('section_id', $request->integer('section_id'));
                });
            })
            ->orderBy('first_name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.students.index', [
            'students' => $students,
            'session' => $session,
            'classes' => SchoolClass::orderBy('sort_order')->orderBy('name')->get(),
            'sections' => Section::with('schoolClass')->orderBy('name')->get(),
            'filters' => $request->only(['q', 'status', 'class_id', 'section_id']),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Student::class);

        return view('admin.students.form', $this->formData(new Student()));
    }

    public function store(StudentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['create_login'] = $request->boolean('create_login');

        $student = $this->admissions->admit($data, $request->file('photo'));

        return redirect()->route('admin.students.show', $student)->with('success', 'Student admitted.');
    }

    public function show(Student $student): View
    {
        Gate::authorize('view', $student);

        return view('students.show', [
            'student' => $student->load(['guardians', 'user', 'enrollments.academicSession', 'enrollments.schoolClass', 'enrollments.section']),
            'allGuardians' => Guardian::orderBy('name')->get(),
        ]);
    }

    public function edit(Student $student): View
    {
        Gate::authorize('update', $student);

        return view('admin.students.form', $this->formData($student));
    }

    public function update(StudentRequest $request, Student $student): RedirectResponse
    {
        $this->admissions->update($student, $request->validated(), $request->file('photo'));

        return redirect()->route('admin.students.show', $student)->with('success', 'Student updated.');
    }

    /** Students are archived (status = inactive, login disabled), never hard-deleted. */
    public function destroy(Student $student): RedirectResponse
    {
        Gate::authorize('delete', $student);

        DB::transaction(function () use ($student) {
            $student->update(['status' => 'inactive']);
            $student->user?->update(['status' => 'inactive']);
            AuditLog::record('student.archived', $student);
        });

        return redirect()->route('admin.students.index')->with('success', 'Student archived.');
    }

    public function attachGuardian(Request $request, Student $student): RedirectResponse
    {
        Gate::authorize('update', $student);

        $data = $request->validate([
            'guardian_id' => ['required', 'exists:parents,id'],
            'relationship' => ['required', Rule::in(['father', 'mother', 'guardian', 'other'])],
        ]);

        if ($student->guardians()->whereKey($data['guardian_id'])->exists()) {
            return back()->withErrors(['guardian_id' => 'This guardian is already linked.']);
        }

        $student->guardians()->attach($data['guardian_id'], ['relationship' => $data['relationship']]);
        AuditLog::record('student.guardian_linked', $student, null, ['guardian_id' => (int) $data['guardian_id']]);

        return back()->with('success', 'Guardian linked.');
    }

    public function detachGuardian(Student $student, Guardian $guardian): RedirectResponse
    {
        Gate::authorize('update', $student);

        $student->guardians()->detach($guardian->id);
        AuditLog::record('student.guardian_unlinked', $student, ['guardian_id' => $guardian->id]);

        return back()->with('success', 'Guardian unlinked.');
    }

    private function formData(Student $student): array
    {
        $session = AcademicSession::current();
        $enrollment = $student->exists && $session
            ? $student->enrollments()->where('academic_session_id', $session->id)->first()
            : null;

        return [
            'item' => $student,
            'enrollment' => $enrollment,
            'sessions' => AcademicSession::orderByDesc('start_date')->get(),
            'currentSession' => $session,
            'classes' => SchoolClass::orderBy('sort_order')->orderBy('name')->get(),
            'sections' => Section::orderBy('name')->get(),
            'guardians' => Guardian::orderBy('name')->get(),
        ];
    }
}
