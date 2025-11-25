<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CourseDetailResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'yearly_price' => $this->yearly_price,
            'is_published' => $this->is_published,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            // Relationships
            'study_year' => new StudyYearResource($this->studyYear),
            'teacher' => new TeacherResource($this->teacher),
            'intro_video' => $this->when($this->introVideo, new VideoResource($this->introVideo)),
            'lessons' => LessonResource::collection($this->lessons),
            'ratings' => RatingResource::collection($this->ratings),
            'announcements' => AnnouncementResource::collection($this->announcements),

            // Statistics
            'enrollments_count' => $this->enrollments_count,
            'ratings_count' => $this->ratings_count,
            'rating_avg' => round($this->ratings_avg_stars ?? 0, 1),

            // User-specific data
            'is_enrolled' => $this->when(auth('sanctum')->check(), function () {
                return $this->enrollments()
                    ->where('student_id', auth('sanctum')->user()->student?->id)
                    ->where('status', 'active')
                    ->exists();
            }),

            // Preview URL (if intro video exists)
            'preview_url' => $this->when($this->introVideo, function () {
                // TODO: Generate signed HLS URL for intro video
                return $this->introVideo->getSignedUrl();
            }),
        ];
    }
}