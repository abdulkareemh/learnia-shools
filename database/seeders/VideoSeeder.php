<?php

namespace Database\Seeders;

use App\Models\Video;
use Illuminate\Database\Seeder;

class VideoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $videos = [
            [
                'title' => 'Introduction to Algebra',
                'duration' => 1800, // 30 minutes in seconds
                'file_path' => 'videos/math/intro_algebra.mp4',
                'thumbnail_url' => 'thumbnails/math/intro_algebra.jpg',
                'hls_path' => 'hls/math/intro_algebra/playlist.m3u8',
                'is_processed' => true,
            ],
            [
                'title' => 'Basic Geometry Concepts',
                'duration' => 2100, // 35 minutes
                'file_path' => 'videos/math/basic_geometry.mp4',
                'thumbnail_url' => 'thumbnails/math/basic_geometry.jpg',
                'hls_path' => 'hls/math/basic_geometry/playlist.m3u8',
                'is_processed' => true,
            ],
            [
                'title' => 'Physics Fundamentals',
                'duration' => 2400, // 40 minutes
                'file_path' => 'videos/physics/fundamentals.mp4',
                'thumbnail_url' => 'thumbnails/physics/fundamentals.jpg',
                'hls_path' => 'hls/physics/fundamentals/playlist.m3u8',
                'is_processed' => true,
            ],
            [
                'title' => 'Mechanics Introduction',
                'duration' => 2700, // 45 minutes
                'file_path' => 'videos/physics/mechanics_intro.mp4',
                'thumbnail_url' => 'thumbnails/physics/mechanics_intro.jpg',
                'hls_path' => 'hls/physics/mechanics_intro/playlist.m3u8',
                'is_processed' => true,
            ],
            [
                'title' => 'Chemical Reactions Basics',
                'duration' => 1950, // 32.5 minutes
                'file_path' => 'videos/chemistry/reactions_basics.mp4',
                'thumbnail_url' => 'thumbnails/chemistry/reactions_basics.jpg',
                'hls_path' => 'hls/chemistry/reactions_basics/playlist.m3u8',
                'is_processed' => true,
            ],
            [
                'title' => 'Arabic Grammar Introduction',
                'duration' => 1680, // 28 minutes
                'file_path' => 'videos/arabic/grammar_intro.mp4',
                'thumbnail_url' => 'thumbnails/arabic/grammar_intro.jpg',
                'hls_path' => 'hls/arabic/grammar_intro/playlist.m3u8',
                'is_processed' => true,
            ],
            [
                'title' => 'English Grammar Basics',
                'duration' => 1560, // 26 minutes
                'file_path' => 'videos/english/grammar_basics.mp4',
                'thumbnail_url' => 'thumbnails/english/grammar_basics.jpg',
                'hls_path' => 'hls/english/grammar_basics/playlist.m3u8',
                'is_processed' => true,
            ],
        ];

        foreach ($videos as $video) {
            Video::firstOrCreate(
                ['title' => $video['title']],
                array_merge($video, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}