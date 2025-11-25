<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ActivityLog extends Model
{
    protected $fillable = [
        'loggable_type',
        'loggable_id',
        'action',
        'description',
        'properties',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'properties' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the owning loggable model (Student, Teacher, or User)
     */
    public function loggable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the user name for display
     */
    public function getUserNameAttribute(): string
    {
        if ($this->loggable instanceof Student) {
            return $this->loggable->name;
        }

        if ($this->loggable instanceof Teacher) {
            return $this->loggable->user->name ?? 'Unknown';
        }

        if ($this->loggable instanceof User) {
            return $this->loggable->name;
        }

        return 'Unknown User';
    }
}
