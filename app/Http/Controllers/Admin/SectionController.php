<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SectionRequest;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Teacher;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SectionController extends Controller
{
    public function index(): View
    {
        return view('admin.sections.index', [
            'items' => Section::with(['schoolClass', 'classTeacher'])
                ->join('classes', 'classes.id', '=', 'sections.class_id')
                ->orderBy('classes.sort_order')->orderBy('classes.name')->orderBy('sections.name')
                ->select('sections.*')
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.sections.form', $this->formData(new Section()));
    }

    public function store(SectionRequest $request): RedirectResponse
    {
        Section::create($request->validated());

        return redirect()->route('admin.sections.index')->with('success', 'Section created.');
    }

    public function edit(Section $section): View
    {
        return view('admin.sections.form', $this->formData($section));
    }

    public function update(SectionRequest $request, Section $section): RedirectResponse
    {
        $section->update($request->validated());

        return redirect()->route('admin.sections.index')->with('success', 'Section updated.');
    }

    public function destroy(Section $section): RedirectResponse
    {
        if ($section->enrollments()->exists()) {
            return back()->withErrors(['delete' => 'This section has enrollments and cannot be deleted.']);
        }

        $section->delete();

        return back()->with('success', 'Section deleted.');
    }

    private function formData(Section $section): array
    {
        return [
            'item' => $section,
            'classes' => SchoolClass::orderBy('sort_order')->orderBy('name')->get(),
            'teachers' => Teacher::where('status', 'active')->orderBy('name')->get(),
        ];
    }
}
