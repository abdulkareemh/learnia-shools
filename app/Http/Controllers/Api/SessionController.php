<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    /**
     * Get all active sessions for the authenticated student
     * NFR-1: Session Management UI
     */
    public function index(Request $request): JsonResponse
    {
        $student = $request->user();

        $sessions = $student->sessions()
            ->where('is_active', true)
            ->orderBy('last_seen_at', 'desc')
            ->get()
            ->map(function ($session) use ($request) {
                return [
                    'id' => $session->id,
                    'device_info' => $session->device_info ?? 'Unknown Device',
                    'ip_address' => $session->ip_address ?? $session->ip,
                    'is_current' => $session->session_token === $request->bearerToken(),
                    'last_activity' => $session->last_seen_at?->diffForHumans() ?? $session->last_activity?->diffForHumans(),
                    'created_at' => $session->created_at->format('M d, Y H:i'),
                ];
            });

        return ApiResponse::success('Active sessions retrieved successfully', [
            'sessions' => $sessions,
            'total_active' => $sessions->count(),
        ]);
    }

    /**
     * Logout from a specific session
     * NFR-1: Session Management
     */
    public function destroy(Request $request, $sessionId): JsonResponse
    {
        $student = $request->user();

        $session = $student->sessions()
            ->where('id', $sessionId)
            ->where('is_active', true)
            ->first();

        if (!$session) {
            return ApiResponse::fail('Session not found', 404);
        }

        // Don't allow logging out current session via this endpoint
        if ($session->session_token === $request->bearerToken()) {
            return ApiResponse::fail('Cannot logout from current session. Use /auth/logout instead', 400);
        }

        // Revoke the session
        $session->update(['is_active' => false]);

        // Also revoke the associated token if exists
        if ($session->token_id) {
            $student->tokens()->where('id', $session->token_id)->delete();
        }

        return ApiResponse::success('Session terminated successfully');
    }

    /**
     * Logout from all other sessions (keep current session active)
     * NFR-1: "Logout from other devices" functionality
     */
    public function destroyOthers(Request $request): JsonResponse
    {
        $student = $request->user();
        $currentToken = $request->bearerToken();

        // Deactivate all sessions except current
        $student->sessions()
            ->where('session_token', '!=', $currentToken)
            ->where('is_active', true)
            ->update(['is_active' => false]);

        // Revoke all tokens except current
        $currentTokenId = $student->sessions()
            ->where('session_token', $currentToken)
            ->value('token_id');

        if ($currentTokenId) {
            $student->tokens()
                ->where('id', '!=', $currentTokenId)
                ->delete();
        } else {
            // If no token_id, just delete all other tokens
            $student->tokens()
                ->where('token', '!=', hash('sha256', $currentToken))
                ->delete();
        }

        return ApiResponse::success('All other sessions have been terminated', [
            'sessions_terminated' => $student->sessions()
                ->where('session_token', '!=', $currentToken)
                ->count(),
        ]);
    }
}
