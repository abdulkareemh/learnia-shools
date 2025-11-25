<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Requests\Api\VerifyOtpRequest;
use App\Http\Requests\Api\LoginRequest;
use App\Models\Student;
use App\Models\OtpCode;
use App\Models\UserSession;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * POST /api/auth/register
     * Register new student with phone number
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            // Check if phone already exists
            $existingStudent = Student::where('phone', $data['phone'])->first();
            if ($existingStudent) {
                return ApiResponse::fail('Phone number already registered', 409);
            }

            // Create student record
            $student = Student::create([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'grade_year' => $data['grade_year'],
                'is_phone_verified' => false,
            ]);

            // Generate and send OTP
            $this->generateAndSendOtp($student->phone);

            return ApiResponse::success(
                'Registration successful. OTP sent to your phone.',
                [
                    'student_id' => $student->id,
                    'phone' => $student->phone,
                    'requires_verification' => true
                ]
            );

        } catch (\Exception $e) {
            return ApiResponse::fail('Registration failed: ' . $e->getMessage(), 500);
        }
    }

    /**
     * POST /api/auth/verify-otp
     * Verify OTP code for phone verification
     */
    public function verifyOtp(VerifyOtpRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            // Find and validate OTP
            $otpRecord = OtpCode::where('phone', $data['phone'])
                ->where('code', $data['otp_code'])
                ->where('expires_at', '>', now())
                ->where('is_used', false)
                ->first();

            if (!$otpRecord) {
                return ApiResponse::fail('Invalid or expired OTP code', 400);
            }

            // Mark OTP as used
            $otpRecord->update(['is_used' => true]);

            // Find student and verify phone
            $student = Student::where('phone', $data['phone'])->first();
            if (!$student) {
                return ApiResponse::fail('Student not found', 404);
            }

            $student->update(['is_phone_verified' => true]);

            // Create auth token
            $token = $student->createToken('api-token')->plainTextToken;

            // Handle single session enforcement
            $this->handleSingleSession($student);

            return ApiResponse::success(
                'Phone verified successfully',
                [
                    'student' => [
                        'id' => $student->id,
                        'name' => $student->name,
                        'phone' => $student->phone,
                        'grade_year' => $student->grade_year,
                        'is_phone_verified' => $student->is_phone_verified,
                    ],
                    'access_token' => $token,
                    'token_type' => 'Bearer',
                ]
            );

        } catch (\Exception $e) {
            return ApiResponse::fail('OTP verification failed: ' . $e->getMessage(), 500);
        }
    }

    /**
     * POST /api/auth/resend-otp
     * Resend OTP code
     */
    public function resendOtp(Request $request): JsonResponse
    {
        try {
            $request->validate(['phone' => 'required|string']);

            $phone = $request->phone;

            // Check if student exists
            $student = Student::where('phone', $phone)->first();
            if (!$student) {
                return ApiResponse::fail('Phone number not registered', 404);
            }

            // Generate and send new OTP
            $this->generateAndSendOtp($phone);

            return ApiResponse::success('OTP resent successfully');

        } catch (\Exception $e) {
            return ApiResponse::fail('Failed to resend OTP: ' . $e->getMessage(), 500);
        }
    }

    /**
     * POST /api/auth/login
     * Login with phone number (sends OTP)
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $data = $request->validated();

            // Find student by phone
            $student = Student::where('phone', $data['phone'])->first();
            if (!$student) {
                return ApiResponse::fail('Phone number not registered', 404);
            }

            // Generate and send OTP for login
            $this->generateAndSendOtp($student->phone);

            return ApiResponse::success(
                'OTP sent to your phone for login verification',
                [
                    'student_id' => $student->id,
                    'phone' => $student->phone,
                    'requires_verification' => true
                ]
            );

        } catch (\Exception $e) {
            return ApiResponse::fail('Login failed: ' . $e->getMessage(), 500);
        }
    }

    /**
     * POST /api/auth/logout
     * Logout current user
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            $student = $request->user()->student;

            // Revoke current token
            $request->user()->currentAccessToken()->delete();

            // Clear session record
            UserSession::where('student_id', $student->id)->delete();

            return ApiResponse::success('Logged out successfully');

        } catch (\Exception $e) {
            return ApiResponse::fail('Logout failed: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Generate and send OTP code
     */
    private function generateAndSendOtp(string $phone): void
    {
        // Mark previous OTPs as used
        OtpCode::where('phone', $phone)->update(['is_used' => true]);

        // Generate new OTP
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store OTP
        OtpCode::create([
            'phone' => $phone,
            'code' => $code,
            'expires_at' => now()->addMinutes(10), // 10 minutes expiry
            'is_used' => false,
        ]);

        // TODO: Send SMS using SMS service
        // For development, we'll just log it
        \Log::info("OTP for {$phone}: {$code}");
    }

    /**
     * Handle single session enforcement
     */
    private function handleSingleSession(Student $student): void
    {
        // Clear existing sessions
        UserSession::where('student_id', $student->id)->delete();

        // Create new session record
        UserSession::create([
            'student_id' => $student->id,
            'session_token' => Str::random(60),
            'device_info' => request()->header('User-Agent'),
            'ip_address' => request()->ip(),
            'last_activity' => now(),
        ]);
    }
}