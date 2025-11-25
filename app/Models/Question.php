<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = ['exam_id','type','question_text','body','options','correct_answer','marks','score','order'];

    protected $casts = [
        'options' => 'array',
        'score' => 'integer',
        'order' => 'integer',
    ];

    public function exam() { return $this->belongsTo(Exam::class); }
}
