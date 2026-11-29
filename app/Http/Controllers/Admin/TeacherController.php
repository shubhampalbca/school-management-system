<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\TeacherRequest;
use App\Models\AuditLog;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TeacherController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        return view('admin.teachers.index', [
            'items' => Teacher::query()
                ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")->orWhere('employee_no', 'like', "%{$q}%");
                }))
                ->orderBy('name')
                ->paginate(15)
                ->withQueryString(),
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        return view('admin.teachers.form', ['item' => new Teacher()]);
    }

    public function store(TeacherRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $teacher = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'phone' => $data['phone'] ?? null,
                'role' => Role::Teacher,
                'status' => $data['status'],
            ]);

            $teacher = Teacher::create(collect($data)->except('password')->all() + ['user_id' => $user->id]);
            AuditLog::record('teacher.created', $teacher, null, ['employee_no' => $teacher->employee_no]);

            return $teacher;
        });

        return redirect()->route('admin.teachers.index')->with('success', "Teacher {$teacher->name} created.");
    }

    public function edit(Teacher $teacher): View
    {
        return view('admin.teachers.form', ['item' => $teacher]);
    }

    public function update(TeacherRequest $request, Teacher $teacher): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $teacher) {
            $old = $teacher->only(['employee_no', 'name', 'email', 'status']);

            $teacher->update(collect($data)->except('password')->all());

            if ($teacher->user) {
                $userData = [
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'] ?? null,
                    'status' => $data['status'],
                ];
                if (! empty($data['password'])) {
                    $userData['password'] = $data['password'];
                }
                $teacher->user->update($userData);
            }

            AuditLog::record('teacher.updated', $teacher, $old, $teacher->only(['employee_no', 'name', 'email', 'status']));
        });

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher updated.');
    }

    /** Teachers are archived (status = inactive, login disabled), never hard-deleted. */
    public function destroy(Teacher $teacher): RedirectResponse
    {
        DB::transaction(function () use ($teacher) {
            $teacher->update(['status' => 'inactive']);
            $teacher->user?->update(['status' => 'inactive']);
            AuditLog::record('teacher.archived', $teacher);
        });

        return back()->with('success', 'Teacher archived and login disabled.');
    }
}
