<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Student extends Authenticatable
{
    use HasFactory, HasApiTokens;

    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'grade_year',
        'is_phone_verified',
        'is_active',
        'account_status',
        'last_login_at',
    ];

    protected $casts = [
        'is_phone_verified' => 'boolean',
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    protected $hidden = [
        'remember_token',
    ];

    public function user() { return $this->belongsTo(User::class); }

    public function enrollments() { return $this->hasMany(CourseEnrollment::class); }

    public function courses() {
        return $this->belongsToMany(Course::class, 'course_enrollments')
            ->withPivot(['enrolled_at','expires_at','status'])
            ->withTimestamps();
    }

    public function examAttempts() { return $this->hasMany(ExamAttempt::class); }

    public function ratings() { return $this->hasMany(Rating::class); }

    public function sessions() { return $this->hasMany(UserSession::class); }
}
