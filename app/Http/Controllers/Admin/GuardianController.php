<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\GuardianRequest;
use App\Models\AuditLog;
use App\Models\Guardian;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GuardianController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        return view('admin.guardians.index', [
            'items' => Guardian::withCount('students')
                ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")->orWhere('phone', 'like', "%{$q}%");
                }))
                ->orderBy('name')
                ->paginate(15)
                ->withQueryString(),
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        return view('admin.guardians.form', ['item' => new Guardian()]);
    }

    public function store(GuardianRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request) {
            $userId = null;

            if ($request->boolean('create_login')) {
                $userId = User::create([
                    'name' => $data['name'],
                    'email' => $data['login_email'],
                    'password' => $data['login_password'],
                    'phone' => $data['phone'],
                    'role' => Role::Guardian,
                    'status' => 'active',
                ])->id;
            }

            $guardian = Guardian::create(
                collect($data)->only(['name', 'phone', 'email', 'occupation', 'address'])->all() + ['user_id' => $userId]
            );

            AuditLog::record('guardian.created', $guardian);
        });

        return redirect()->route('admin.guardians.index')->with('success', 'Parent/guardian created.');
    }

    public function edit(Guardian $guardian): View
    {
        return view('admin.guardians.form', ['item' => $guardian->load('students')]);
    }

    public function update(GuardianRequest $request, Guardian $guardian): RedirectResponse
    {
        $old = $guardian->only(['name', 'phone', 'email']);
        $guardian->update($request->validated());
        $guardian->user?->update(['name' => $guardian->name, 'phone' => $guardian->phone]);

        // Contact detail changes are audited (doc 5.5).
        AuditLog::record('guardian.updated', $guardian, $old, $guardian->only(['name', 'phone', 'email']));

        return redirect()->route('admin.guardians.index')->with('success', 'Parent/guardian updated.');
    }

    public function destroy(Guardian $guardian): RedirectResponse
    {
        if ($guardian->students()->exists()) {
            return back()->withErrors(['delete' => 'Unlink all students before deleting this parent/guardian.']);
        }

        $guardian->user?->update(['status' => 'inactive']);
        AuditLog::record('guardian.deleted', $guardian);
        $guardian->delete();

        return back()->with('success', 'Parent/guardian deleted.');
    }
}
