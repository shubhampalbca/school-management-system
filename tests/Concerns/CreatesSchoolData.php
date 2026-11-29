<?php

namespace Tests\Concerns;

use App\Enums\Role;
use App\Models\AcademicSession;
use App\Models\ClassSubject;
use App\Models\Enrollment;
use App\Models\Guardian;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;

trait CreatesSchoolData
{
    protected function admin(): User
    {
        return User::factory()->create(['role' => Role::SchoolAdmin]);
    }

    protected function activeSession(string $name = '2026-27'): AcademicSession
    {
        return AcademicSession::create([
            'name' => $name,
            'start_date' => now()->startOfYear()->toDateString(),
            'end_date' => now()->endOfYear()->toDateString(),
            'is_active' => true,
        ]);
    }

    protected function makeSection(string $class = 'Class 1', string $section = 'A'): Section
    {
        $schoolClass = SchoolClass::firstOrCreate(['name' => $class]);

        return Section::firstOrCreate(['class_id' => $schoolClass->id, 'name' => $section]);
    }

    protected function makeStudent(Section $section, AcademicSession $session, string $admissionNo = 'A001'): Student
    {
        $student = Student::create([
            'admission_no' => $admissionNo,
            'first_name' => 'Student '.$admissionNo,
            'gender' => 'male',
            'date_of_birth' => now()->subYears(10)->toDateString(),
            'admission_date' => now()->toDateString(),
            'status' => 'active',
        ]);

        Enrollment::create([
            'student_id' => $student->id,
            'academic_session_id' => $session->id,
            'class_id' => $section->class_id,
            'section_id' => $section->id,
        ]);

        return $student;
    }

    /** @return array{0: User, 1: Teacher} */
    protected function makeTeacher(string $employeeNo = 'T001'): array
    {
        $user = User::factory()->create(['role' => Role::Teacher]);
        $teacher = Teacher::create([
            'user_id' => $user->id,
            'employee_no' => $employeeNo,
            'name' => $user->name,
            'email' => $user->email,
            'joining_date' => now()->subYear()->toDateString(),
            'status' => 'active',
        ]);

        return [$user, $teacher];
    }

    protected function assignTeacher(Teacher $teacher, AcademicSession $session, Section $section, string $subjectCode = 'MATH'): ClassSubject
    {
        $subject = Subject::firstOrCreate(['code' => $subjectCode], ['name' => $subjectCode]);

        return ClassSubject::create([
            'academic_session_id' => $session->id,
            'class_id' => $section->class_id,
            'section_id' => $section->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
        ]);
    }

    /** @return array{0: User, 1: Guardian} */
    protected function makeParentFor(Student $student): array
    {
        $user = User::factory()->create(['role' => Role::Guardian]);
        $guardian = Guardian::create(['user_id' => $user->id, 'name' => $user->name, 'phone' => '9999999999']);
        $student->guardians()->attach($guardian->id, ['relationship' => 'father']);

        return [$user, $guardian];
    }

    protected function admissionPayload(Section $section, AcademicSession $session, array $overrides = []): array
    {
        return array_merge([
            'admission_no' => 'ADM-100',
            'first_name' => 'Asha',
            'last_name' => 'Verma',
            'gender' => 'female',
            'date_of_birth' => now()->subYears(9)->toDateString(),
            'admission_date' => now()->toDateString(),
            'status' => 'active',
            'academic_session_id' => $session->id,
            'class_id' => $section->class_id,
            'section_id' => $section->id,
            'roll_number' => 1,
            'guardian_name' => 'Ramesh Verma',
            'guardian_phone' => '9876543210',
            'relationship' => 'father',
        ], $overrides);
    }
}
