<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'file_path',
        'thumbnail_url',
        'hls_path',
        'path_master',
        'path_hls',
        'duration',
        'is_encrypted',
        'is_processed',
        'drm_level',
        'extra'
    ];

    protected $casts = [
        'duration' => 'integer',
        'is_encrypted' => 'boolean',
        'is_processed' => 'boolean',
        'extra' => 'array',
    ];

    public function lessons() { return $this->hasMany(Lesson::class); }

    /**
     * Get signed URL for video streaming with expiration
     * SECURITY: Generates temporary signed URL that expires
     */
    public function getSignedUrl(int $expirationMinutes = 60): string
    {
        // Use HLS path if available, otherwise fall back to master path
        $videoPath = $this->hls_path ?: $this->path_hls ?: $this->path_master;

        if (!$videoPath) {
            throw new \Exception('Video file path not found');
        }

        // Generate temporary signed URL (Laravel 11+ feature)
        // This URL expires after the specified time
        return Storage::temporaryUrl(
            $videoPath,
            now()->addMinutes($expirationMinutes),
            [
                'ResponseContentType' => 'application/x-mpegURL', // HLS content type
                'ResponseContentDisposition' => 'inline',
            ]
        );
    }

    /**
     * Get thumbnail URL
     */
    public function getThumbnailUrl(): ?string
    {
        if ($this->thumbnail_url) {
            return Storage::url($this->thumbnail_url);
        }

        return null;
    }

    /**
     * Check if video is ready for streaming
     */
    public function isReady(): bool
    {
        return $this->is_processed && !empty($this->hls_path ?: $this->path_hls);
    }
}
