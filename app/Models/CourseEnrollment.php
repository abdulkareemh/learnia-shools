<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseEnrollment extends Model
{
    use HasFactory;

    protected $fillable = ['course_id','student_id','enrolled_at','expires_at','status'];

    protected $casts = [
        'enrolled_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function course() { return $this->belongsTo(Course::class); }

    public function student() { return $this->belongsTo(Student::class); }

    public function scopeActive($q) {
        return $q->where('status','active')->where('expires_at','>', now());
    }
}
