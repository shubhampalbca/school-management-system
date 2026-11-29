<?php

namespace App\Policies;

use App\Models\AcademicSession;
use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->hasRole('teacher');
    }

    public function view(User $user, Student $student): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->hasRole('teacher')) {
            $teacher = $user->teacher;
            $session = AcademicSession::current();

            return $teacher && $session
                && Student::query()->assignedTo($teacher, $session)->whereKey($student->id)->exists();
        }

        if ($user->hasRole('student')) {
            return $user->student?->id === $student->id;
        }

        if ($user->hasRole('parent')) {
            $guardian = $user->guardian;

            return $guardian !== null && $guardian->students()->whereKey($student->id)->exists();
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Student $student): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Student $student): bool
    {
        return $user->isAdmin();
    }
}
