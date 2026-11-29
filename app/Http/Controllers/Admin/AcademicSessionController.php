<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AcademicSessionRequest;
use App\Models\AcademicSession;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AcademicSessionController extends Controller
{
    public function index(): View
    {
        return view('admin.academic-sessions.index', [
            'items' => AcademicSession::orderByDesc('start_date')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.academic-sessions.form', ['item' => new AcademicSession()]);
    }

    public function store(AcademicSessionRequest $request): RedirectResponse
    {
        $session = $this->save(new AcademicSession(), $request->validated(), $request->boolean('is_active'));

        return redirect()->route('admin.academic-sessions.index')->with('success', "Session {$session->name} created.");
    }

    public function edit(AcademicSession $academicSession): View
    {
        return view('admin.academic-sessions.form', ['item' => $academicSession]);
    }

    public function update(AcademicSessionRequest $request, AcademicSession $academicSession): RedirectResponse
    {
        $this->save($academicSession, $request->validated(), $request->boolean('is_active'));

        return redirect()->route('admin.academic-sessions.index')->with('success', 'Session updated.');
    }

    public function destroy(AcademicSession $academicSession): RedirectResponse
    {
        if ($academicSession->enrollments()->exists()) {
            return back()->withErrors(['delete' => 'This session has enrollments and cannot be deleted.']);
        }

        $academicSession->delete();

        return back()->with('success', 'Session deleted.');
    }

    /** Exactly one session may be active; activating one deactivates the rest. */
    private function save(AcademicSession $session, array $data, bool $active): AcademicSession
    {
        return DB::transaction(function () use ($session, $data, $active) {
            $session->fill($data);
            $session->is_active = $active;
            $session->save();

            if ($active) {
                AcademicSession::where('id', '!=', $session->id)->update(['is_active' => false]);
                AuditLog::record('session.activated', $session, null, ['name' => $session->name]);
            }

            return $session;
        });
    }
}
