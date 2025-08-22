<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AuthController extends Controller
{
    /**
     * Admin login
     */
    public function login(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string', // Accept email field instead of username
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'VALIDATION_ERROR',
                    'message' => 'Validation failed',
                    'details' => $validator->errors()
                ]
            ], 422);
        }

        // Find user by username or email
        $user = AdminUser::where('username', $request->email)
                        ->orWhere('email', $request->email)
                        ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'INVALID_CREDENTIALS',
                    'message' => 'Invalid credentials provided'
                ]
            ], 401);
        }

        // Check if user can attempt login
        if (!$user->attemptLogin()) {
            $lockReason = $user->is_locked ? 'Account is temporarily locked' : 'Account is inactive';
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'ACCOUNT_LOCKED',
                    'message' => $lockReason,
                    'locked_until' => $user->locked_until
                ]
            ], 423);
        }

        // Verify password
        if (!Hash::check($request->password, $user->password)) {
            $user->recordLoginAttempt(false, $request->ip());
            
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'INVALID_CREDENTIALS',
                    'message' => 'Invalid credentials provided',
                    'attempts_remaining' => max(0, 5 - $user->login_attempts)
                ]
            ], 401);
        }

        // Successful login
        $user->recordLoginAttempt(true, $request->ip());

        // Create API token (simplified)
        $token = $user->createToken('pos-system')->plainTextToken;

        // Create session record (simplified)
        $sessionToken = Str::random(40);
        $session = null;
        try {
            $session = $user->createSession($sessionToken, [
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        } catch (\Exception $e) {
            // If session creation fails, continue without it
            $session = (object) ['id' => null];
        }

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'full_name' => $user->full_name,
                    'role' => $user->role,
                    'role_name' => $user->role_name,
                    'permissions' => $this->getUserPermissions($user),
                    'avatar_url' => $user->avatar_url,
                    'last_login_at' => $user->last_login_at,
                ],
                'token' => $token,
                'session_id' => $session->id ?? null,
                'expires_at' => now()->addDays(30)->toISOString(), // 30 days
            ],
            'message' => 'Login successful'
        ]);
    }

    /**
     * Admin registration
     */
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:admin_users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:admin,manager,cashier',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'VALIDATION_ERROR',
                    'message' => 'Validation failed',
                    'details' => $validator->errors()
                ]
            ], 422);
        }

        try {
            // Create the admin user
            $user = AdminUser::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'password' => $request->password, // Model will hash it
                'role' => $request->role,
                'is_active' => true,
            ]);

            // Refresh the user to get generated username
            $user = $user->fresh();

            // Create API token
            $token = $user->createToken('pos-system', ['*'], now()->addMinutes(config('session.lifetime', 120)))->plainTextToken;

            // Create session record
            $sessionToken = Str::random(40);
            $session = $user->createSession($sessionToken, [
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            return response()->json([
                'success' => true,
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'username' => $user->username,
                        'email' => $user->email,
                        'first_name' => $user->first_name,
                        'last_name' => $user->last_name,
                        'full_name' => $user->full_name,
                        'role' => $user->role,
                        'role_name' => $user->role_name,
                        'permissions' => $this->getUserPermissions($user),
                        'avatar_url' => $user->avatar_url,
                        'is_active' => $user->is_active,
                    ],
                    'token' => $token,
                    'session_id' => $session->id,
                    'expires_at' => now()->addMinutes(config('session.lifetime', 120))->toISOString(),
                ],
                'message' => 'Registration successful'
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'REGISTRATION_ERROR',
                    'message' => 'Failed to create admin user',
                    'details' => $e->getMessage()
                ]
            ], 500);
        }
    }

    /**
     * Admin logout
     */
    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        
        if ($user) {
            // Get session token from request header or parameter
            $sessionToken = $request->header('X-Session-Token') ?? $request->session_token;
            
            if ($sessionToken) {
                $user->endSession($sessionToken);
            }

            // Revoke current access token
            $request->user()->currentAccessToken()->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Logout successful'
        ]);
    }

    /**
     * Get authenticated user
     */
    public function user(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'UNAUTHENTICATED',
                    'message' => 'User not authenticated'
                ]
            ], 401);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'username' => $user->username,
                    'email' => $user->email,
                    'full_name' => $user->full_name,
                    'role' => $user->role,
                    'role_name' => $user->role_name,
                    'permissions' => $this->getUserPermissions($user),
                    'avatar_url' => $user->avatar_url,
                    'last_login_at' => $user->last_login_at,
                    'is_active' => $user->is_active,
                ],
                'session_info' => [
                    'active_sessions' => $user->activeSessions()->count(),
                    'current_ip' => request()->ip(),
                    'last_activity' => now()->toISOString(),
                ]
            ]
        ]);
    }

    /**
     * Refresh token
     */
    public function refresh(Request $request): JsonResponse
    {
        $user = $request->user();

        if (!$user || !$user->is_active) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'UNAUTHENTICATED',
                    'message' => 'User not authenticated or inactive'
                ]
            ], 401);
        }

        // Delete current token
        $request->user()->currentAccessToken()->delete();

        // Create new token
        $token = $user->createToken('pos-system', ['*'], now()->addMinutes(config('session.lifetime', 120)))->plainTextToken;

        return response()->json([
            'success' => true,
            'data' => [
                'token' => $token,
                'expires_at' => now()->addMinutes(config('session.lifetime', 120))->toISOString(),
            ],
            'message' => 'Token refreshed successfully'
        ]);
    }

    /**
     * Change password
     */
    public function changePassword(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'VALIDATION_ERROR',
                    'message' => 'Validation failed',
                    'details' => $validator->errors()
                ]
            ], 422);
        }

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'INVALID_PASSWORD',
                    'message' => 'Current password is incorrect'
                ]
            ], 401);
        }

        $user->password = $request->new_password;
        $user->save();

        // End all other sessions for security
        $user->endAllSessions();

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully'
        ]);
    }

    /**
     * Get user sessions
     */
    public function sessions(Request $request): JsonResponse
    {
        $user = $request->user();
        
        $sessions = $user->sessions()
                        ->latest('login_at')
                        ->limit(20)
                        ->get()
                        ->map(function ($session) {
                            return [
                                'id' => $session->id,
                                'ip_address' => $session->ip_address,
                                'device_type' => $session->device_type,
                                'browser' => $session->browser,
                                'platform' => $session->platform,
                                'login_at' => $session->login_at,
                                'last_activity_at' => $session->last_activity_at,
                                'logout_at' => $session->logout_at,
                                'is_active' => $session->is_active,
                                'is_current' => $session->session_token === $request->header('X-Session-Token'),
                            ];
                        });

        return response()->json([
            'success' => true,
            'data' => [
                'sessions' => $sessions,
                'total_sessions' => $user->sessions()->count(),
                'active_sessions' => $user->activeSessions()->count(),
            ]
        ]);
    }

    /**
     * End specific session
     */
    public function endSession(Request $request, $sessionId): JsonResponse
    {
        $user = $request->user();
        
        $session = $user->sessions()->findOrFail($sessionId);
        
        $session->update([
            'logout_at' => now(),
            'is_active' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Session ended successfully'
        ]);
    }

    /**
     * End all sessions except current
     */
    public function endAllSessions(Request $request): JsonResponse
    {
        $user = $request->user();
        $currentSessionToken = $request->header('X-Session-Token');
        
        $endedSessions = $user->sessions()
                             ->where('session_token', '!=', $currentSessionToken)
                             ->where('is_active', true)
                             ->update([
                                 'logout_at' => now(),
                                 'is_active' => false,
                             ]);

        return response()->json([
            'success' => true,
            'data' => [
                'sessions_ended' => $endedSessions
            ],
            'message' => 'All other sessions ended successfully'
        ]);
    }

    /**
     * Get user permissions based on role
     */
    private function getUserPermissions(AdminUser $user): array
    {
        $permissions = [];

        // Role-based permissions
        switch ($user->role) {
            case 'super_admin':
                $permissions = ['*']; // All permissions
                break;
            case 'admin':
                $permissions = [
                    'manage_users', 'manage_products', 'manage_categories',
                    'process_sales', 'view_reports', 'manage_settings',
                    'view_analytics', 'manage_inventory'
                ];
                break;
            case 'manager':
                $permissions = [
                    'manage_products', 'manage_categories', 'process_sales',
                    'view_reports', 'view_analytics', 'manage_inventory'
                ];
                break;
            case 'cashier':
                $permissions = [
                    'process_sales', 'view_products'
                ];
                break;
        }

        // Add custom permissions
        if ($user->permissions) {
            $permissions = array_merge($permissions, $user->permissions);
        }

        return array_unique($permissions);
    }
}
