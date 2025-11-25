<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Exam extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['course_id','title','total_score','is_published'];

    protected $casts = [
        'total_score' => 'integer',
        'is_published' => 'boolean',
    ];

    public function course() { return $this->belongsTo(Course::class); }

    public function questions() { return $this->hasMany(Question::class)->orderBy('order'); }

    public function attempts() { return $this->hasMany(ExamAttempt::class); }
}
