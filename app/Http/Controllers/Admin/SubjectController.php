<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubjectRequest;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(): View
    {
        return view('admin.subjects.index', ['items' => Subject::orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('admin.subjects.form', ['item' => new Subject()]);
    }

    public function store(SubjectRequest $request): RedirectResponse
    {
        Subject::create($request->validated());

        return redirect()->route('admin.subjects.index')->with('success', 'Subject created.');
    }

    public function edit(Subject $subject): View
    {
        return view('admin.subjects.form', ['item' => $subject]);
    }

    public function update(SubjectRequest $request, Subject $subject): RedirectResponse
    {
        $subject->update($request->validated());

        return redirect()->route('admin.subjects.index')->with('success', 'Subject updated.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        if ($subject->classSubjects()->exists()) {
            return back()->withErrors(['delete' => 'This subject is assigned to classes and cannot be deleted.']);
        }

        $subject->delete();

        return back()->with('success', 'Subject deleted.');
    }
}
