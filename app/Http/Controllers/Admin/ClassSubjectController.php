<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ClassSubjectRequest;
use App\Models\AcademicSession;
use App\Models\AuditLog;
use App\Models\ClassSubject;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Subject / teacher assignments for a class (or one section) in a session. */
class ClassSubjectController extends Controller
{
    public function index(Request $request): View
    {
        $sessions = AcademicSession::orderByDesc('start_date')->get();
        $sessionId = $request->integer('session') ?: AcademicSession::current()?->id;

        return view('admin.class-subjects.index', [
            'sessions' => $sessions,
            'sessionId' => $sessionId,
            'items' => ClassSubject::with(['schoolClass', 'section', 'subject', 'teacher'])
                ->when($sessionId, fn ($q) => $q->where('academic_session_id', $sessionId))
                ->orderBy('class_id')->orderBy('section_id')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.class-subjects.form', $this->formData(new ClassSubject()));
    }

    public function store(ClassSubjectRequest $request): RedirectResponse
    {
        $assignment = ClassSubject::create($this->payload($request));
        AuditLog::record('assignment.created', $assignment, null, $assignment->only(['class_id', 'section_id', 'subject_id', 'teacher_id']));

        return redirect()->route('admin.class-subjects.index')->with('success', 'Assignment saved.');
    }

    public function edit(ClassSubject $classSubject): View
    {
        return view('admin.class-subjects.form', $this->formData($classSubject));
    }

    public function update(ClassSubjectRequest $request, ClassSubject $classSubject): RedirectResponse
    {
        $old = $classSubject->only(['class_id', 'section_id', 'subject_id', 'teacher_id']);
        $classSubject->update($this->payload($request));
        AuditLog::record('assignment.updated', $classSubject, $old, $classSubject->only(['class_id', 'section_id', 'subject_id', 'teacher_id']));

        return redirect()->route('admin.class-subjects.index')->with('success', 'Assignment updated.');
    }

    public function destroy(ClassSubject $classSubject): RedirectResponse
    {
        AuditLog::record('assignment.deleted', $classSubject, $classSubject->only(['class_id', 'section_id', 'subject_id', 'teacher_id']));
        $classSubject->delete();

        return back()->with('success', 'Assignment removed.');
    }

    private function payload(ClassSubjectRequest $request): array
    {
        $data = $request->validated();
        $data['section_id'] = $data['section_id'] ?? null;
        $data['teacher_id'] = $data['teacher_id'] ?? null;

        return $data;
    }

    private function formData(ClassSubject $item): array
    {
        return [
            'item' => $item,
            'sessions' => AcademicSession::orderByDesc('start_date')->get(),
            'classes' => SchoolClass::orderBy('sort_order')->orderBy('name')->get(),
            'sections' => Section::orderBy('name')->get(),
            'subjects' => Subject::orderBy('name')->get(),
            'teachers' => Teacher::where('status', 'active')->orderBy('name')->get(),
        ];
    }
}
