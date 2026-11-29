<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'class_id' => ['required', 'exists:classes,id'],
            'name' => [
                'required', 'string', 'max:20',
                Rule::unique('sections', 'name')
                    ->where('class_id', $this->input('class_id'))
                    ->ignore($this->route('section')?->id),
            ],
            'class_teacher_id' => ['nullable', 'exists:teachers,id'],
        ];
    }

    public function messages(): array
    {
        return ['name.unique' => 'This section already exists in the selected class.'];
    }
}
