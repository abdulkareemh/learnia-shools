<?php

namespace App\Models;

use App\Traits\HasFilters;
use App\Traits\HasSorting;
use App\Traits\HasPagination;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use HasFactory, SoftDeletes, HasFilters, HasSorting, HasPagination;

    protected $fillable = [
        'teacher_id','study_year_id','title','slug','description','intro_video_id',
        'is_published','yearly_price'
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function studyYear() { return $this->belongsTo(StudyYear::class); }

    public function teacher() { return $this->belongsTo(Teacher::class); }

    public function lessons() { return $this->hasMany(Lesson::class)->orderBy('order'); }

    public function introVideo() { return $this->belongsTo(Video::class, 'intro_video_id'); }

    public function enrollments() { return $this->hasMany(CourseEnrollment::class); }

    public function students() {
        return $this->belongsToMany(Student::class, 'course_enrollments')
            ->withPivot(['enrolled_at','expires_at','status'])
            ->withTimestamps();
    }

    public function exams() { return $this->hasMany(Exam::class); }

    public function ratings() { return $this->hasMany(Rating::class); }

    public function announcements() { return $this->hasMany(Announcement::class); }

    // Sorting configuration
    protected $defaultSortField = 'created_at';
    protected $defaultSortDirection = 'desc';
    protected $defaultPerPage = 15;
    protected $maxPerPage = 100;
    protected $allowedPerPageSizes = [10, 15, 25, 50, 100];

    /**
     * Get filterable fields
     */
    protected function getFilterableFields(): array
    {
        return [
            'title' => ['type' => 'like'],
            'description' => ['type' => 'like'],
            'is_published' => ['type' => 'boolean'],
            'yearly_price' => ['type' => 'range'],
            'study_year_id' => ['type' => 'exact'],
            'teacher_id' => ['type' => 'exact'],
            'teacher_name' => [
                'type' => 'like',
                'relation' => 'teacher',
                'column' => 'name'
            ],
            'study_year_name' => [
                'type' => 'like',
                'relation' => 'studyYear',
                'column' => 'name'
            ],
        ];
    }

    /**
     * Get sortable fields
     */
    protected function getSortableFields(): array
    {
        return [
            'id' => [],
            'title' => [],
            'yearly_price' => [],
            'created_at' => [],
            'updated_at' => [],
            'teacher_name' => ['relation' => 'teacher', 'column' => 'name'],
            'study_year_name' => ['relation' => 'studyYear', 'column' => 'name'],
        ];
    }

    /**
     * Get searchable fields
     */
    public function getSearchableFields(): array
    {
        return ['title', 'description'];
    }

    /**
     * Scope for published courses
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}
