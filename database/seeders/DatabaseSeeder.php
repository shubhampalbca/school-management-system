<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\AcademicSession;
use App\Models\Section;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Initial administrator. CHANGE THIS PASSWORD IMMEDIATELY after first login.
        User::updateOrCreate(
            ['email' => 'admin@school.test'],
            ['name' => 'Super Admin', 'password' => '12345678', 'role' => Role::SuperAdmin, 'status' => 'active']
        );

        // Demo data: local development only. Never seeded in production.
        if (! app()->environment('local')) {
            return;
        }

        AcademicSession::firstOrCreate(
            ['name' => '2026-27'],
            ['start_date' => '2026-04-01', 'end_date' => '2027-03-31', 'is_active' => true]
        );

        foreach (range(1, 5) as $n) {
            $class = SchoolClass::firstOrCreate(['name' => "Class {$n}"], ['sort_order' => $n]);
            foreach (['A', 'B'] as $name) {
                Section::firstOrCreate(['class_id' => $class->id, 'name' => $name]);
            }
        }

        foreach (['ENG' => 'English', 'MATH' => 'Mathematics', 'SCI' => 'Science', 'HIN' => 'Hindi'] as $code => $name) {
            Subject::firstOrCreate(['code' => $code], ['name' => $name]);
        }

        $user = User::updateOrCreate(
            ['email' => 'teacher@school.test'],
            ['name' => 'Demo Teacher', 'password' => '12345678', 'role' => Role::Teacher, 'status' => 'active']
        );
        Teacher::firstOrCreate(
            ['employee_no' => 'T001'],
            ['user_id' => $user->id, 'name' => 'Demo Teacher', 'email' => 'teacher@school.test', 'joining_date' => '2020-06-01', 'designation' => 'Teacher', 'status' => 'active']
        );
    }
}
