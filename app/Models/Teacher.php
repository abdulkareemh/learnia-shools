<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'specialization',
        'bio',
        'is_active',
        'is_approved',
        'account_status',
        'last_login_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_approved' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    public function user() { return $this->belongsTo(User::class); }

    public function courses() { return $this->hasMany(Course::class); }

    public function messages() { return $this->hasMany(Message::class); }
}
