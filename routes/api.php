<?php

use App\Http\Controllers\Api\AnnouncementController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\EnrollmentController;
use App\Http\Controllers\Api\ExamController;
use App\Http\Controllers\Api\LessonController;
use App\Http\Controllers\Api\RatingController;
use App\Http\Controllers\Api\SessionController;
use App\Http\Controllers\Api\StudyYearController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Authentication routes (Public)
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
    Route::post('/resend-otp', [AuthController::class, 'resendOtp']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Public routes - Course catalog
Route::prefix('study-years')->group(function () {
    Route::get('/', [StudyYearController::class, 'index']);
    Route::get('/{id}', [StudyYearController::class, 'show']);
    Route::get('/{studyYearId}/courses', [CourseController::class, 'byStudyYear']);
});

Route::prefix('courses')->group(function () {
    Route::get('/', [CourseController::class, 'index']);
    Route::get('/search', [CourseController::class, 'search']);
    Route::get('/featured', [CourseController::class, 'featured']);
    Route::get('/{id}', [CourseController::class, 'show']);
    Route::get('/{id}/ratings', [RatingController::class, 'index']);
    Route::get('/{id}/exams', [ExamController::class, 'index']);
});

// Public announcements
Route::get('/announcements', [AnnouncementController::class, 'index']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // User profile
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Authentication
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Session Management (NFR-1)
    Route::prefix('sessions')->group(function () {
        Route::get('/', [SessionController::class, 'index']); // View all sessions
        Route::delete('/{sessionId}', [SessionController::class, 'destroy']); // Logout from specific session
        Route::post('/logout-others', [SessionController::class, 'destroyOthers']); // Logout from all other devices
    });

    // Course enrollment
    Route::prefix('courses/{courseId}')->group(function () {
        Route::post('/enroll', [EnrollmentController::class, 'enroll']);
        Route::post('/ratings', [RatingController::class, 'store']);
    });

    // Student dashboard
    Route::prefix('my')->group(function () {
        Route::get('/courses', [EnrollmentController::class, 'myCourses']);
        Route::get('/courses/{courseId}/lessons', [LessonController::class, 'courseContent']);
    });

    // Lessons and content
    Route::prefix('lessons')->group(function () {
        Route::get('/{id}', [LessonController::class, 'show']);
        Route::get('/{id}/video-url', [LessonController::class, 'getVideoUrl']);
        Route::post('/{id}/progress', [LessonController::class, 'updateProgress']);
    });

    // Exams and attempts
    Route::prefix('exams')->group(function () {
        Route::get('/{id}', [ExamController::class, 'show']);
        Route::post('/{id}/attempts', [ExamController::class, 'startAttempt']);
    });

    Route::prefix('attempts')->group(function () {
        Route::get('/{id}', [ExamController::class, 'getAttempt']);
        Route::post('/{id}/submit', [ExamController::class, 'submitAttempt']);
    });

    // Assets download
    Route::get('/assets/{assetId}/download', [LessonController::class, 'downloadAsset']);
});
