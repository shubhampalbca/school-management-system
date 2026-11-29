<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\AcademicSession;
use App\Models\ClassSubject;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesSchoolData;
use Tests\TestCase;

class AcademicSetupTest extends TestCase
{
    use CreatesSchoolData;
    use RefreshDatabase;

    public function test_admin_can_create_session_class_section_subject(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/academic-sessions', [
            'name' => '2027-28', 'start_date' => '2027-04-01', 'end_date' => '2028-03-31', 'is_active' => '1',
        ])->assertSessionHasNoErrors();

        $this->actingAs($admin)->post('/admin/classes', ['name' => 'Class 9'])->assertSessionHasNoErrors();
        $class = SchoolClass::where('name', 'Class 9')->firstOrFail();

        $this->actingAs($admin)->post('/admin/sections', ['class_id' => $class->id, 'name' => 'A'])->assertSessionHasNoErrors();
        $this->actingAs($admin)->post('/admin/subjects', ['name' => 'Physics', 'code' => 'PHY'])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('sections', ['class_id' => $class->id, 'name' => 'A']);
        $this->assertDatabaseHas('subjects', ['code' => 'PHY']);
    }

    public function test_only_one_session_can_be_active(): void
    {
        $old = $this->activeSession('2026-27');

        $this->actingAs($this->admin())->post('/admin/academic-sessions', [
            'name' => '2027-28', 'start_date' => '2027-04-01', 'end_date' => '2028-03-31', 'is_active' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertFalse($old->fresh()->is_active);
        $this->assertSame(1, AcademicSession::where('is_active', true)->count());
    }

    public function test_session_end_must_be_after_start(): void
    {
        $this->actingAs($this->admin())->post('/admin/academic-sessions', [
            'name' => 'Bad', 'start_date' => '2027-04-01', 'end_date' => '2027-03-01',
        ])->assertSessionHasErrors('end_date');
    }

    public function test_duplicate_section_in_same_class_is_rejected_but_allowed_in_another_class(): void
    {
        $admin = $this->admin();
        $section = $this->makeSection('Class 1', 'A');
        $otherClass = SchoolClass::create(['name' => 'Class 2']);

        $this->actingAs($admin)
            ->post('/admin/sections', ['class_id' => $section->class_id, 'name' => 'A'])
            ->assertSessionHasErrors('name');

        $this->actingAs($admin)
            ->post('/admin/sections', ['class_id' => $otherClass->id, 'name' => 'A'])
            ->assertSessionHasNoErrors();
    }

    public function test_duplicate_class_and_subject_code_are_rejected(): void
    {
        $admin = $this->admin();
        SchoolClass::create(['name' => 'Class 1']);
        Subject::create(['name' => 'Maths', 'code' => 'MATH']);

        $this->actingAs($admin)->post('/admin/classes', ['name' => 'Class 1'])->assertSessionHasErrors('name');
        $this->actingAs($admin)->post('/admin/subjects', ['name' => 'Math 2', 'code' => 'MATH'])->assertSessionHasErrors('code');
    }

    public function test_class_with_sections_cannot_be_deleted(): void
    {
        $section = $this->makeSection();

        $this->actingAs($this->admin())
            ->delete('/admin/classes/'.$section->class_id)
            ->assertSessionHasErrors('delete');

        $this->assertDatabaseHas('classes', ['id' => $section->class_id]);
    }

    public function test_session_with_enrollments_cannot_be_deleted(): void
    {
        $session = $this->activeSession();
        $this->makeStudent($this->makeSection(), $session);

        $this->actingAs($this->admin())
            ->delete('/admin/academic-sessions/'.$session->id)
            ->assertSessionHasErrors('delete');

        $this->assertDatabaseHas('academic_sessions', ['id' => $session->id]);
    }

    public function test_subject_assignment_cannot_be_duplicated(): void
    {
        $session = $this->activeSession();
        $section = $this->makeSection();
        $subject = Subject::create(['name' => 'Maths', 'code' => 'MATH']);
        [, $teacher] = $this->makeTeacher();

        $payload = [
            'academic_session_id' => $session->id,
            'class_id' => $section->class_id,
            'section_id' => $section->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
        ];

        $admin = $this->admin();
        $this->actingAs($admin)->post('/admin/class-subjects', $payload)->assertSessionHasNoErrors();
        $this->actingAs($admin)->post('/admin/class-subjects', $payload)->assertSessionHasErrors('subject_id');

        $this->assertSame(1, ClassSubject::count());
    }

    public function test_assignment_section_must_belong_to_class(): void
    {
        $session = $this->activeSession();
        $class1 = $this->makeSection('Class 1', 'A');
        $class2 = $this->makeSection('Class 2', 'A');
        $subject = Subject::create(['name' => 'Maths', 'code' => 'MATH']);

        $this->actingAs($this->admin())->post('/admin/class-subjects', [
            'academic_session_id' => $session->id,
            'class_id' => $class1->class_id,
            'section_id' => $class2->id,
            'subject_id' => $subject->id,
        ])->assertSessionHasErrors('section_id');
    }

    public function test_admin_can_create_teacher_with_login_and_archive_disables_login(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/teachers', [
            'name' => 'Mrs Rao',
            'employee_no' => 'T100',
            'email' => 'rao@school.test',
            'password' => 'secret-pass-1',
            'joining_date' => now()->subYear()->toDateString(),
            'status' => 'active',
        ])->assertSessionHasNoErrors();

        $teacher = Teacher::where('employee_no', 'T100')->firstOrFail();
        $this->assertSame(Role::Teacher, $teacher->user->role);

        $this->actingAs($admin)->delete("/admin/teachers/{$teacher->id}");

        $this->assertSame('inactive', $teacher->fresh()->status);
        $this->assertSame('inactive', $teacher->user->fresh()->status);
    }

    public function test_teacher_requires_password_and_unique_employee_number(): void
    {
        $admin = $this->admin();
        $this->makeTeacher('T100');

        $this->actingAs($admin)->post('/admin/teachers', [
            'name' => 'X', 'employee_no' => 'T100', 'email' => 'x@school.test',
            'joining_date' => now()->subYear()->toDateString(), 'status' => 'active',
        ])->assertSessionHasErrors(['employee_no', 'password']);
    }

    public function test_guardian_with_login_gets_parent_role(): void
    {
        $this->actingAs($this->admin())->post('/admin/guardians', [
            'name' => 'Parent One', 'phone' => '9876543210',
            'create_login' => '1', 'login_email' => 'p1@school.test', 'login_password' => 'secret-pass-1',
        ])->assertSessionHasNoErrors();

        $this->assertSame(Role::Guardian, User::where('email', 'p1@school.test')->firstOrFail()->role);
    }
}
