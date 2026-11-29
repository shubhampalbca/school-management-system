<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    public const STATUSES = ['active', 'transferred', 'graduated', 'inactive'];

    public const GENDERS = ['male', 'female', 'other'];

    protected $fillable = [
        'user_id', 'admission_no', 'first_name', 'last_name', 'gender',
        'date_of_birth', 'admission_date', 'phone', 'email', 'address',
        'photo_path', 'status',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'admission_date' => 'date',
        ];
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function guardians(): BelongsToMany
    {
        return $this->belongsToMany(Guardian::class, 'student_parent', 'student_id', 'parent_id')
            ->withPivot('relationship')
            ->withTimestamps();
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Students a teacher may see in a session: those in a section/class they
     * teach a subject for, or in a section where they are the class teacher.
     */
    public function scopeAssignedTo(Builder $query, Teacher $teacher, AcademicSession $session): Builder
    {
        $assignments = ClassSubject::query()
            ->where('academic_session_id', $session->id)
            ->where('teacher_id', $teacher->id);

        $wholeClasses = (clone $assignments)->whereNull('section_id')->select('class_id');
        $sections = (clone $assignments)->whereNotNull('section_id')->select('section_id');
        $ownSections = Section::query()->where('class_teacher_id', $teacher->id)->select('id');

        return $query->whereHas('enrollments', function (Builder $q) use ($session, $wholeClasses, $sections, $ownSections) {
            $q->where('academic_session_id', $session->id)
                ->where('status', 'active')
                ->where(function (Builder $w) use ($wholeClasses, $sections, $ownSections) {
                    $w->whereIn('class_id', $wholeClasses)
                        ->orWhereIn('section_id', $sections)
                        ->orWhereIn('section_id', $ownSections);
                });
        });
    }
}
