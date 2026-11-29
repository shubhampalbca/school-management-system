<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\Enrollment;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdmissionService
{
    private const STUDENT_FIELDS = [
        'admission_no', 'first_name', 'last_name', 'gender', 'date_of_birth',
        'admission_date', 'phone', 'email', 'address', 'status',
    ];

    /** Admit a student: login (optional), profile, guardian link and enrollment in one transaction. */
    public function admit(array $data, ?UploadedFile $photo = null): Student
    {
        return DB::transaction(function () use ($data, $photo) {
            $userId = null;

            if (! empty($data['create_login'])) {
                $userId = User::create([
                    'name' => trim($data['first_name'].' '.($data['last_name'] ?? '')),
                    'email' => $data['login_email'],
                    'password' => $data['login_password'],
                    'role' => Role::Student,
                    'status' => 'active',
                ])->id;
            }

            $student = Student::create(array_merge(
                array_intersect_key($data, array_flip(self::STUDENT_FIELDS)),
                [
                    'user_id' => $userId,
                    'status' => $data['status'] ?? 'active',
                    'photo_path' => $photo?->store('students/photos', 'local'),
                ]
            ));

            $guardian = ! empty($data['guardian_id'])
                ? Guardian::findOrFail($data['guardian_id'])
                : Guardian::create([
                    'name' => $data['guardian_name'],
                    'phone' => $data['guardian_phone'],
                    'email' => $data['guardian_email'] ?? null,
                ]);

            $student->guardians()->attach($guardian->id, ['relationship' => $data['relationship']]);

            Enrollment::create([
                'student_id' => $student->id,
                'academic_session_id' => $data['academic_session_id'],
                'class_id' => $data['class_id'],
                'section_id' => $data['section_id'],
                'roll_number' => $data['roll_number'] ?? null,
            ]);

            AuditLog::record('student.admitted', $student, null, ['admission_no' => $student->admission_no]);

            return $student;
        });
    }

    public function update(Student $student, array $data, ?UploadedFile $photo = null): Student
    {
        return DB::transaction(function () use ($student, $data, $photo) {
            $old = $student->only(self::STUDENT_FIELDS);

            $fields = array_intersect_key($data, array_flip(self::STUDENT_FIELDS));

            if ($photo) {
                if ($student->photo_path) {
                    Storage::disk('local')->delete($student->photo_path);
                }
                $fields['photo_path'] = $photo->store('students/photos', 'local');
            }

            $student->update($fields);

            if ($student->user) {
                $student->user->update([
                    'name' => $student->full_name,
                    'status' => $student->status === 'active' ? 'active' : 'inactive',
                ]);
            }

            Enrollment::updateOrCreate(
                ['student_id' => $student->id, 'academic_session_id' => $data['academic_session_id']],
                [
                    'class_id' => $data['class_id'],
                    'section_id' => $data['section_id'],
                    'roll_number' => $data['roll_number'] ?? null,
                ]
            );

            AuditLog::record('student.updated', $student, $old, $student->only(self::STUDENT_FIELDS));

            return $student;
        });
    }
}
