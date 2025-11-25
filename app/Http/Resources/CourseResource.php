<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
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
            'study_year' => new StudyYearResource($this->whenLoaded('studyYear')),
            'teacher' => new TeacherResource($this->whenLoaded('teacher')),
            'intro_video' => new VideoResource($this->whenLoaded('introVideo')),
            'lessons' => LessonResource::collection($this->whenLoaded('lessons')),
            'ratings' => RatingResource::collection($this->whenLoaded('ratings')),
            'announcements' => AnnouncementResource::collection($this->whenLoaded('announcements')),

            // Computed attributes
            'enrollments_count' => $this->when(isset($this->enrollments_count), $this->enrollments_count),
            'ratings_count' => $this->when(isset($this->ratings_count), $this->ratings_count),
            'ratings_avg' => $this->when(isset($this->ratings_avg_stars), round($this->ratings_avg_stars, 1)),
            'is_enrolled' => $this->when(auth('sanctum')->check(), function () {
                return $this->enrollments()
                    ->where('student_id', auth('sanctum')->user()->student?->id)
                    ->where('status', 'active')
                    ->exists();
            }),
        ];
    }
}