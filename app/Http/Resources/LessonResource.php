<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LessonResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'order' => $this->order,
            'is_free_preview' => $this->is_free_preview,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            // Relationships
            'video' => new VideoResource($this->whenLoaded('video')),
            'assets' => LessonAssetResource::collection($this->whenLoaded('assets')),

            // User-specific data
            'is_locked' => $this->when(auth('sanctum')->check(), function () {
                if ($this->is_free_preview) {
                    return false;
                }

                // Check if user is enrolled in the course
                return !$this->course->enrollments()
                    ->where('student_id', auth('sanctum')->user()->student?->id)
                    ->where('status', 'active')
                    ->exists();
            }),
        ];
    }
}