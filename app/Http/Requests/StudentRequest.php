<?php

namespace App\Http\Requests;

use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        /** @var Student|null $student */
        $student = $this->route('student');

        $enrollmentId = $student?->enrollments()
            ->where('academic_session_id', $this->input('academic_session_id'))
            ->value('id');

        $rules = [
            'admission_no' => ['required', 'string', 'max:30', Rule::unique('students', 'admission_no')->ignore($student?->id)],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'gender' => ['required', Rule::in(Student::GENDERS)],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'admission_date' => ['required', 'date', 'before_or_equal:today'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'status' => ['required', Rule::in(Student::STATUSES)],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],

            'academic_session_id' => ['required', 'exists:academic_sessions,id'],
            'class_id' => ['required', 'exists:classes,id'],
            'section_id' => ['required', Rule::exists('sections', 'id')->where('class_id', $this->input('class_id'))],
            'roll_number' => [
                'nullable', 'integer', 'min:1', 'max:9999',
                Rule::unique('student_enrollments', 'roll_number')
                    ->where('academic_session_id', $this->input('academic_session_id'))
                    ->where('section_id', $this->input('section_id'))
                    ->ignore($enrollmentId),
            ],
        ];

        if ($student === null) {
            $rules += [
                'guardian_id' => ['nullable', 'exists:parents,id'],
                'guardian_name' => ['required_without:guardian_id', 'nullable', 'string', 'max:150'],
                'guardian_phone' => ['required_without:guardian_id', 'nullable', 'string', 'max:20'],
                'guardian_email' => ['nullable', 'email', 'max:255'],
                'relationship' => ['required', Rule::in(['father', 'mother', 'guardian', 'other'])],

                'create_login' => ['nullable', 'boolean'],
                'login_email' => ['required_if:create_login,1', 'nullable', 'email', 'max:255', 'unique:users,email'],
                'login_password' => ['required_if:create_login,1', 'nullable', 'string', 'min:8'],
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'roll_number.unique' => 'This roll number is already used in the selected section for this session.',
            'section_id.exists' => 'The selected section does not belong to the selected class.',
        ];
    }
}
