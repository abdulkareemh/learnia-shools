<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LessonAsset extends Model
{
    use HasFactory;

    protected $fillable = ['lesson_id','type','path','url','title','order'];

    protected $casts = [
        'order' => 'integer',
    ];

    public function lesson() { return $this->belongsTo(Lesson::class); }
}
