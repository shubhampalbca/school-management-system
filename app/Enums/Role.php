<?php

namespace App\Enums;

enum Role: string
{
    case SuperAdmin = 'super_admin';
    case SchoolAdmin = 'school_admin';
    case Teacher = 'teacher';
    case Student = 'student';
    case Guardian = 'parent';
    case Accountant = 'accountant';
    case Librarian = 'librarian';

    public function label(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::SchoolAdmin => 'School Admin',
            self::Teacher => 'Teacher',
            self::Student => 'Student',
            self::Guardian => 'Parent',
            self::Accountant => 'Accountant',
            self::Librarian => 'Librarian',
        };
    }
}
