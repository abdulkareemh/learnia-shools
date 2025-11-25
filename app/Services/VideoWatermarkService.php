<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Video;
use Illuminate\Support\Facades\URL;

/**
 * Video Watermarking Service
 * NFR-2: Video Protection - Watermarking Implementation
 *
 * This service handles video watermarking by:
 * 1. Generating watermarked video URLs with student information
 * 2. Creating signed URLs with watermark parameters
 * 3. Supporting dynamic watermark overlays
 */
class VideoWatermarkService
{
    /**
     * Generate a watermarked video URL for a specific student
     *
     * @param Video $video
     * @param Student $student
     * @return string Signed URL with watermark parameters
     */
    public function generateWatermarkedUrl(Video $video, Student $student): string
    {
        // Watermark text to overlay on video
        $watermarkText = $this->generateWatermarkText($student);

        // Generate signed URL with watermark parameters
        // The video player will overlay this text on the video
        $params = [
            'video_id' => $video->id,
            'student_id' => $student->id,
            'watermark' => base64_encode($watermarkText),
            'position' => 'bottom-right', // Position of watermark
            'opacity' => '0.6', // Semi-transparent (60%)
            'expires' => now()->addHour()->timestamp,
        ];

        // Create signed URL that expires in 1 hour
        return URL::temporarySignedRoute(
            'video.stream',
            now()->addHour(),
            $params
        );
    }

    /**
     * Generate watermark text from student information
     *
     * @param Student $student
     * @return string
     */
    protected function generateWatermarkText(Student $student): string
    {
        // Format: "Student Name - 05XXXXXXXX"
        $maskedPhone = $this->maskPhone($student->phone);
        return "{$student->name} - {$maskedPhone}";
    }

    /**
     * Mask phone number for privacy (show first 2 and last 2 digits)
     *
     * @param string $phone
     * @return string
     */
    protected function maskPhone(string $phone): string
    {
        if (strlen($phone) <= 4) {
            return $phone;
        }

        $firstTwo = substr($phone, 0, 2);
        $lastTwo = substr($phone, -2);
        $middleLength = strlen($phone) - 4;
        $masked = str_repeat('X', $middleLength);

        return $firstTwo . $masked . $lastTwo;
    }

    /**
     * Validate watermark signature
     *
     * @param array $params
     * @return bool
     */
    public function validateWatermark(array $params): bool
    {
        // Check if URL has expired
        if (isset($params['expires']) && time() > $params['expires']) {
            return false;
        }

        // Verify student and video exist
        if (!isset($params['student_id']) || !isset($params['video_id'])) {
            return false;
        }

        $student = Student::find($params['student_id']);
        $video = Video::find($params['video_id']);

        return $student && $video;
    }

    /**
     * Generate watermark overlay data for video player
     * This data is used by the frontend video player to display watermark
     *
     * @param array $params
     * @return array
     */
    public function getWatermarkOverlay(array $params): array
    {
        return [
            'text' => base64_decode($params['watermark'] ?? ''),
            'position' => $params['position'] ?? 'bottom-right',
            'opacity' => floatval($params['opacity'] ?? 0.6),
            'fontSize' => '14px',
            'color' => '#ffffff',
            'backgroundColor' => 'rgba(0, 0, 0, 0.5)',
            'padding' => '5px 10px',
        ];
    }

    /**
     * Generate HLS playlist with watermark parameters
     * For advanced implementation with server-side watermarking
     *
     * @param Video $video
     * @param Student $student
     * @return string
     */
    public function generateWatermarkedHLSPlaylist(Video $video, Student $student): string
    {
        $watermarkText = $this->generateWatermarkText($student);

        // In a full implementation, this would:
        // 1. Use FFmpeg to add watermark to video segments
        // 2. Generate new HLS playlist with watermarked segments
        // 3. Store watermarked segments temporarily
        // 4. Return URL to watermarked playlist

        // For MVP, return the original HLS URL with watermark metadata
        $playlistUrl = $video->hls_path ?? $video->file_path;

        return $playlistUrl . '?watermark=' . urlencode($watermarkText);
    }
}
