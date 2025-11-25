<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VideoResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'duration' => $this->duration,
            'file_path' => $this->file_path,
            'thumbnail_url' => $this->thumbnail_url,
            'hls_path' => $this->hls_path,
            'is_processed' => $this->is_processed,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}