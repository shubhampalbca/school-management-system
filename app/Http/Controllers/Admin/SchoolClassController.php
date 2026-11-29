<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SchoolClassRequest;
use App\Models\SchoolClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SchoolClassController extends Controller
{
    public function index(): View
    {
        return view('admin.classes.index', [
            'items' => SchoolClass::withCount('sections')->orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.classes.form', ['item' => new SchoolClass()]);
    }

    public function store(SchoolClassRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;

        SchoolClass::create($data);

        return redirect()->route('admin.classes.index')->with('success', 'Class created.');
    }

    public function edit(SchoolClass $schoolClass): View
    {
        return view('admin.classes.form', ['item' => $schoolClass]);
    }

    public function update(SchoolClassRequest $request, SchoolClass $schoolClass): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $schoolClass->update($data);

        return redirect()->route('admin.classes.index')->with('success', 'Class updated.');
    }

    public function destroy(SchoolClass $schoolClass): RedirectResponse
    {
        if ($schoolClass->sections()->exists() || $schoolClass->enrollments()->exists()) {
            return back()->withErrors(['delete' => 'This class has sections or enrollments and cannot be deleted.']);
        }

        $schoolClass->delete();

        return back()->with('success', 'Class deleted.');
    }
}
