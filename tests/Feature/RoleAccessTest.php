<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesSchoolData;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use CreatesSchoolData;
    use RefreshDatabase;

    public function test_admin_can_open_admin_pages(): void
    {
        $admin = $this->admin();

        foreach (['academic-sessions', 'classes', 'sections', 'subjects', 'class-subjects', 'students', 'guardians', 'teachers'] as $page) {
            $this->actingAs($admin)->get("/admin/{$page}")->assertOk();
        }
    }

    public function test_non_admin_roles_cannot_open_admin_pages(): void
    {
        foreach ([Role::Teacher, Role::Student, Role::Guardian, Role::Accountant, Role::Librarian] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get('/admin/students')->assertForbidden();
            $this->actingAs($user)->get('/admin/teachers')->assertForbidden();
        }
    }

    public function test_every_role_gets_a_dashboard(): void
    {
        foreach (Role::cases() as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get('/dashboard')->assertOk();
        }
    }

    public function test_deactivated_user_is_logged_out_on_next_request(): void
    {
        $user = User::factory()->inactive()->create();

        $this->actingAs($user)->get('/dashboard')->assertRedirect('/login');
    }

    public function test_teacher_sees_only_assigned_students(): void
    {
        $session = $this->activeSession();
        $sectionA = $this->makeSection('Class 1', 'A');
        $sectionB = $this->makeSection('Class 1', 'B');
        $mine = $this->makeStudent($sectionA, $session, 'MINE');
        $other = $this->makeStudent($sectionB, $session, 'OTHER');

        [$user, $teacher] = $this->makeTeacher();
        $this->assignTeacher($teacher, $session, $sectionA);

        $this->actingAs($user)->get("/teacher/students/{$mine->id}")->assertOk();
        $this->actingAs($user)->get("/teacher/students/{$other->id}")->assertForbidden();

        $this->actingAs($user)->get('/teacher/students')
            ->assertOk()
            ->assertSee('MINE')
            ->assertDontSee('OTHER');
    }

    public function test_class_teacher_can_see_own_section(): void
    {
        $session = $this->activeSession();
        $section = $this->makeSection();
        $student = $this->makeStudent($section, $session);

        [$user, $teacher] = $this->makeTeacher();
        $section->update(['class_teacher_id' => $teacher->id]);

        $this->actingAs($user)->get("/teacher/students/{$student->id}")->assertOk();
    }

    public function test_parent_can_view_only_linked_child(): void
    {
        $session = $this->activeSession();
        $section = $this->makeSection();
        $child = $this->makeStudent($section, $session, 'CHILD');
        $stranger = $this->makeStudent($section, $session, 'STRANGER');

        [$parent] = $this->makeParentFor($child);

        $this->actingAs($parent)->get("/parent/children/{$child->id}")->assertOk();
        // Changing the id in the URL must not expose another family's child.
        $this->actingAs($parent)->get("/parent/children/{$stranger->id}")->assertForbidden();
    }

    public function test_student_sees_own_profile_and_not_others_photo(): void
    {
        $session = $this->activeSession();
        $section = $this->makeSection();
        $me = $this->makeStudent($section, $session, 'ME');
        $other = $this->makeStudent($section, $session, 'OTHER');

        $user = User::factory()->create(['role' => Role::Student]);
        $me->update(['user_id' => $user->id]);

        $this->actingAs($user)->get('/my-profile')->assertOk()->assertSee('ME');
        $this->actingAs($user)->get("/students/{$other->id}/photo")->assertForbidden();
    }
}
