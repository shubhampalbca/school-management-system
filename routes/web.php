<?php

use App\Http\Controllers\Admin\AcademicSessionController;
use App\Http\Controllers\Admin\ClassSubjectController;
use App\Http\Controllers\Admin\GuardianController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Portal\StudentProfileController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store'])->name('login.store');

    Route::get('forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('forgot-password', [PasswordResetController::class, 'email'])->middleware('throttle:5,1')->name('password.email');
    Route::get('reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
    Route::post('reset-password', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::middleware(['auth', 'active'])->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::get('profile/password', [ProfileController::class, 'edit'])->name('profile.password');
    Route::put('profile/password', [ProfileController::class, 'update'])->name('profile.password.update');

    // Authorised per record by StudentPolicy::view
    Route::get('students/{student}/photo', [StudentProfileController::class, 'photo'])->name('students.photo');

    // ---- Admin portal (super admin + school admin) ----
    Route::prefix('admin')->name('admin.')->middleware('role:super_admin,school_admin')->group(function () {
        Route::resource('academic-sessions', AcademicSessionController::class)
            ->except('show')->parameters(['academic-sessions' => 'academicSession']);
        Route::resource('classes', SchoolClassController::class)
            ->except('show')->parameters(['classes' => 'schoolClass']);
        Route::resource('sections', SectionController::class)->except('show');
        Route::resource('subjects', SubjectController::class)->except('show');
        Route::resource('class-subjects', ClassSubjectController::class)
            ->except('show')->parameters(['class-subjects' => 'classSubject']);

        Route::resource('students', StudentController::class);
        Route::post('students/{student}/guardians', [StudentController::class, 'attachGuardian'])->name('students.guardians.attach');
        Route::delete('students/{student}/guardians/{guardian}', [StudentController::class, 'detachGuardian'])->name('students.guardians.detach');

        Route::resource('guardians', GuardianController::class)->except('show');
        Route::resource('teachers', TeacherController::class)->except('show');
    });

    // ---- Teacher portal ----
    Route::prefix('teacher')->name('teacher.')->middleware('role:teacher')->group(function () {
        Route::get('students', [StudentProfileController::class, 'teacherIndex'])->name('students.index');
        Route::get('students/{student}', [StudentProfileController::class, 'show'])->name('students.show');
    });

    // ---- Student portal ----
    Route::get('my-profile', [StudentProfileController::class, 'own'])->middleware('role:student')->name('student.profile');

    // ---- Parent portal ----
    Route::prefix('parent')->name('parent.')->middleware('role:parent')->group(function () {
        Route::get('children/{student}', [StudentProfileController::class, 'show'])->name('children.show');
    });
});
