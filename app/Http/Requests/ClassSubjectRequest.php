<?php

namespace App\Http\Requests;

use App\Models\ClassSubject;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClassSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'academic_session_id' => ['required', 'exists:academic_sessions,id'],
            'class_id' => ['required', 'exists:classes,id'],
            'section_id' => [
                'nullable',
                Rule::exists('sections', 'id')->where('class_id', $this->input('class_id')),
            ],
            'subject_id' => [
                'required', 'exists:subjects,id',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $query = ClassSubject::query()
                        ->where('academic_session_id', $this->input('academic_session_id'))
                        ->where('class_id', $this->input('class_id'))
                        ->where('subject_id', $value);

                    $this->filled('section_id')
                        ? $query->where('section_id', $this->input('section_id'))
                        : $query->whereNull('section_id');

                    if ($current = $this->route('classSubject')) {
                        $query->where('id', '!=', $current->id);
                    }

                    if ($query->exists()) {
                        $fail('This subject is already assigned for the selected session/class/section.');
                    }
                },
            ],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
        ];
    }
}
