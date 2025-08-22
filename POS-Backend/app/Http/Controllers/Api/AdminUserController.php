<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AdminUserController extends Controller
{
    /**
     * Display a listing of admin users
     */
    public function index(): JsonResponse
    {
        try {
            $adminUsers = AdminUser::paginate(15);

            return response()->json([
                'success' => true,
                'data' => $adminUsers->items(),
                'meta' => [
                    'current_page' => $adminUsers->currentPage(),
                    'last_page' => $adminUsers->lastPage(),
                    'per_page' => $adminUsers->perPage(),
                    'total' => $adminUsers->total(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch admin users',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created admin user
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:admin_users,email',
            'password' => ['required', Password::defaults()],
            'role' => 'required|in:admin,manager,cashier',
        ]);

        try {
            $adminUser = AdminUser::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'password' => $request->password, // Model will hash it
                'role' => $request->role,
                'is_active' => true,
            ]);

            return response()->json([
                'success' => true,
                'data' => $adminUser,
                'message' => 'Admin user created successfully'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create admin user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified admin user
     */
    public function show(AdminUser $adminUser): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'data' => $adminUser
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch admin user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified admin user
     */
    public function update(Request $request, AdminUser $adminUser): JsonResponse
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:admin_users,email,' . $adminUser->id,
            'password' => ['nullable', Password::defaults()],
            'role' => 'required|in:admin,manager,cashier',
        ]);

        try {
            $updateData = [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'role' => $request->role,
            ];

            if ($request->filled('password')) {
                $updateData['password'] = $request->password; // Model will hash it
            }

            $adminUser->update($updateData);

            return response()->json([
                'success' => true,
                'data' => $adminUser->fresh(),
                'message' => 'Admin user updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update admin user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified admin user
     */
    public function destroy(AdminUser $adminUser): JsonResponse
    {
        try {
            $adminUser->delete();

            return response()->json([
                'success' => true,
                'message' => 'Admin user deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete admin user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Activate admin user
     */
    public function activate(AdminUser $adminUser): JsonResponse
    {
        try {
            $adminUser->update(['is_active' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Admin user activated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to activate admin user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Deactivate admin user
     */
    public function deactivate(AdminUser $adminUser): JsonResponse
    {
        try {
            $adminUser->update(['is_active' => false]);

            return response()->json([
                'success' => true,
                'message' => 'Admin user deactivated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to deactivate admin user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Unlock admin user
     */
    public function unlock(AdminUser $adminUser): JsonResponse
    {
        try {
            $adminUser->update([
                'failed_login_attempts' => 0,
                'locked_until' => null
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Admin user unlocked successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to unlock admin user',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reset admin user password
     */
    public function resetPassword(Request $request, AdminUser $adminUser): JsonResponse
    {
        $request->validate([
            'password' => ['required', Password::defaults()],
        ]);

        try {
            $adminUser->update([
                'password' => $request->password, // Model will hash it
                'password_changed_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Password reset successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to reset password',
                'error' => $e->getMessage()
            ], 500);
        }
    }
} 