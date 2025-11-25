<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamAttempt extends Model
{
    use HasFactory;

    protected $fillable = ['exam_id','student_id','started_at','submitted_at','score','answers','meta'];

    protected $casts = [
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'score' => 'integer',
        'answers' => 'array',
        'meta' => 'array',
    ];

    public function exam() { return $this->belongsTo(Exam::class); }

    public function student() { return $this->belongsTo(Student::class); }
}
