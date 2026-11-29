<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\AuditLog;
use App\Models\Enrollment;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesSchoolData;
use Tests\TestCase;

class AdmissionTest extends TestCase
{
    use CreatesSchoolData;
    use RefreshDatabase;

    public function test_admin_can_admit_student_with_new_guardian(): void
    {
        $session = $this->activeSession();
        $section = $this->makeSection();

        $this->actingAs($this->admin())
            ->post('/admin/students', $this->admissionPayload($section, $session))
            ->assertSessionHasNoErrors();

        $student = Student::where('admission_no', 'ADM-100')->firstOrFail();

        $this->assertDatabaseHas('parents', ['name' => 'Ramesh Verma']);
        $this->assertTrue($student->guardians()->where('name', 'Ramesh Verma')->exists());
        $this->assertDatabaseHas('student_enrollments', [
            'student_id' => $student->id,
            'academic_session_id' => $session->id,
            'section_id' => $section->id,
            'roll_number' => 1,
        ]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'student.admitted', 'entity_id' => $student->id]);
    }

    public function test_admission_can_link_existing_guardian(): void
    {
        $session = $this->activeSession();
        $section = $this->makeSection();
        $guardian = Guardian::create(['name' => 'Existing', 'phone' => '111']);

        $this->actingAs($this->admin())
            ->post('/admin/students', $this->admissionPayload($section, $session, [
                'guardian_id' => $guardian->id,
                'guardian_name' => null,
                'guardian_phone' => null,
            ]))
            ->assertSessionHasNoErrors();

        $this->assertSame(1, Guardian::count());
        $this->assertTrue(Student::first()->guardians->contains($guardian));
    }

    public function test_admission_can_create_student_login(): void
    {
        $session = $this->activeSession();
        $section = $this->makeSection();

        $this->actingAs($this->admin())
            ->post('/admin/students', $this->admissionPayload($section, $session, [
                'create_login' => '1',
                'login_email' => 'asha@school.test',
                'login_password' => 'secret-pass-1',
            ]))
            ->assertSessionHasNoErrors();

        $user = User::where('email', 'asha@school.test')->firstOrFail();
        $this->assertSame(Role::Student, $user->role);
        $this->assertSame($user->id, Student::first()->user_id);
    }

    public function test_duplicate_admission_number_is_rejected(): void
    {
        $session = $this->activeSession();
        $section = $this->makeSection();
        $this->makeStudent($section, $session, 'ADM-100');

        $this->actingAs($this->admin())
            ->post('/admin/students', $this->admissionPayload($section, $session))
            ->assertSessionHasErrors('admission_no');

        $this->assertSame(1, Student::count());
    }

    public function test_section_must_belong_to_selected_class(): void
    {
        $session = $this->activeSession();
        $class1 = $this->makeSection('Class 1', 'A');
        $class2Section = $this->makeSection('Class 2', 'A');

        $this->actingAs($this->admin())
            ->post('/admin/students', $this->admissionPayload($class1, $session, ['section_id' => $class2Section->id]))
            ->assertSessionHasErrors('section_id');
    }

    public function test_future_birth_date_is_rejected(): void
    {
        $session = $this->activeSession();
        $section = $this->makeSection();

        $this->actingAs($this->admin())
            ->post('/admin/students', $this->admissionPayload($section, $session, [
                'date_of_birth' => now()->addDay()->toDateString(),
            ]))
            ->assertSessionHasErrors('date_of_birth');
    }

    public function test_roll_number_must_be_unique_within_section_and_session(): void
    {
        $session = $this->activeSession();
        $section = $this->makeSection();
        $existing = $this->makeStudent($section, $session, 'FIRST');
        Enrollment::where('student_id', $existing->id)->update(['roll_number' => 1]);

        $this->actingAs($this->admin())
            ->post('/admin/students', $this->admissionPayload($section, $session, ['roll_number' => 1]))
            ->assertSessionHasErrors('roll_number');
    }

    public function test_failed_admission_creates_nothing(): void
    {
        $session = $this->activeSession();
        $section = $this->makeSection();

        $this->actingAs($this->admin())
            ->post('/admin/students', $this->admissionPayload($section, $session, ['guardian_phone' => null]))
            ->assertSessionHasErrors('guardian_phone');

        $this->assertSame(0, Student::count());
        $this->assertSame(0, Guardian::count());
    }

    public function test_non_admin_cannot_admit(): void
    {
        $session = $this->activeSession();
        $section = $this->makeSection();
        [$teacherUser] = $this->makeTeacher();

        $this->actingAs($teacherUser)
            ->post('/admin/students', $this->admissionPayload($section, $session))
            ->assertForbidden();

        $this->assertSame(0, Student::count());
    }

    public function test_admin_can_update_and_archive_student(): void
    {
        $session = $this->activeSession();
        $section = $this->makeSection();
        $student = $this->makeStudent($section, $session, 'EDIT');
        $admin = $this->admin();

        $this->actingAs($admin)
            ->put("/admin/students/{$student->id}", $this->admissionPayload($section, $session, [
                'admission_no' => 'EDIT',
                'first_name' => 'Renamed',
            ]))
            ->assertSessionHasNoErrors();

        $this->assertSame('Renamed', $student->fresh()->first_name);

        $this->actingAs($admin)->delete("/admin/students/{$student->id}")->assertRedirect();
        $this->assertSame('inactive', $student->fresh()->status);
        $this->assertTrue(AuditLog::where('action', 'student.archived')->exists());
    }

    public function test_admin_can_link_and_unlink_guardian(): void
    {
        $session = $this->activeSession();
        $section = $this->makeSection();
        $student = $this->makeStudent($section, $session);
        $guardian = Guardian::create(['name' => 'G', 'phone' => '1']);
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post("/admin/students/{$student->id}/guardians", ['guardian_id' => $guardian->id, 'relationship' => 'mother'])
            ->assertSessionHasNoErrors();
        $this->assertTrue($student->guardians()->whereKey($guardian->id)->exists());

        $this->actingAs($admin)->delete("/admin/students/{$student->id}/guardians/{$guardian->id}");
        $this->assertFalse($student->guardians()->whereKey($guardian->id)->exists());
    }
}
