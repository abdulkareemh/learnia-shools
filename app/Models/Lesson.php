<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lesson extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['course_id','title','video_id','order','is_free_preview'];

    protected $casts = ['is_free_preview' => 'boolean'];

    public function course() { return $this->belongsTo(Course::class); }

    public function video() { return $this->belongsTo(Video::class); }

    public function assets() { return $this->hasMany(LessonAsset::class)->orderBy('order'); }
}
