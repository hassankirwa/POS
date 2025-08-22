<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\AnalyticsController;
use App\Http\Controllers\Api\SettingsController;
use App\Http\Controllers\Api\AdminUserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes (no authentication required)
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/test', function () {
        try {
            $user = App\Models\AdminUser::where('email', 'admin@possystem.com')->first();
            return response()->json([
                'success' => true,
                'data' => [
                    'user_exists' => $user ? true : false,
                    'user_email' => $user ? $user->email : null,
                    'user_role' => $user ? $user->role : null,
                    'total_users' => App\Models\AdminUser::count()
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    });

    Route::post('/test-login', function (Illuminate\Http\Request $request) {
        try {
            $email = $request->input('email');
            $password = $request->input('password');
            
            $user = App\Models\AdminUser::where('email', $email)->first();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'error' => 'User not found'
                ], 404);
            }
            
            $passwordCheck = Illuminate\Support\Facades\Hash::check($password, $user->password);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'email' => $email,
                    'user_found' => true,
                    'password_match' => $passwordCheck,
                    'user_active' => $user->is_active,
                    'user_role' => $user->role
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    });
});

// Public POS routes (for POS terminal usage without login)
Route::prefix('pos')->group(function () {
    // Public product routes for POS
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::get('/products/search', [ProductController::class, 'search']);
    Route::get('/products/barcode/{barcode}', [ProductController::class, 'findByBarcode']);
    
    // Public category routes for POS
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{category}', [CategoryController::class, 'show']);
    Route::get('/categories/{category}/products', [CategoryController::class, 'products']);
    
    // Public order creation for POS
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
    
    // Public payment processing for POS
    Route::post('/payments/cash', [PaymentController::class, 'processCashPayment']);
    Route::post('/payments/card', [PaymentController::class, 'processCardPayment']);
    Route::post('/payments/mpesa', [PaymentController::class, 'initiateMpesaPayment']);
    Route::get('/payments/mpesa/{transactionId}/status', [PaymentController::class, 'checkMpesaStatus']);
    Route::get('/payments/methods', [PaymentController::class, 'getPaymentMethods']);
});



// Public health check
Route::get('/health', function () {
    return response()->json([
        'success' => true,
        'data' => [
            'status' => 'healthy',
            'timestamp' => now()->toISOString(),
            'version' => '1.0.0',
            'environment' => app()->environment(),
        ]
    ]);
});

// Protected routes (authentication required)
Route::middleware('auth:api')->group(function () {
    
    // Authentication routes
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/user', [AuthController::class, 'user']);
        Route::post('/refresh', [AuthController::class, 'refresh']);
        Route::post('/change-password', [AuthController::class, 'changePassword']);
        Route::get('/sessions', [AuthController::class, 'sessions']);
        Route::delete('/sessions/{sessionId}', [AuthController::class, 'endSession']);
        Route::delete('/sessions', [AuthController::class, 'endAllSessions']);
    });

    // Category Management Routes
    Route::prefix('categories')->group(function () {
        Route::get('/', [CategoryController::class, 'index']);
        Route::post('/', [CategoryController::class, 'store'])->middleware('permission:manage_categories');
        Route::get('/{category}', [CategoryController::class, 'show']);
        Route::put('/{category}', [CategoryController::class, 'update'])->middleware('permission:manage_categories');
        Route::delete('/{category}', [CategoryController::class, 'destroy'])->middleware('permission:manage_categories');
        Route::get('/{category}/products', [CategoryController::class, 'products']);
    });

    // Product Management Routes
    Route::prefix('products')->group(function () {
        Route::get('/', [ProductController::class, 'index']);
        Route::post('/', [ProductController::class, 'store'])->middleware('permission:manage_products');
        Route::get('/low-stock', [ProductController::class, 'lowStock']);
        Route::get('/out-of-stock', [ProductController::class, 'outOfStock']);
        Route::get('/popular', [ProductController::class, 'popular']);
        Route::get('/{product}', [ProductController::class, 'show']);
        Route::put('/{product}', [ProductController::class, 'update'])->middleware('permission:manage_products');
        Route::delete('/{product}', [ProductController::class, 'destroy'])->middleware('permission:manage_products');
        Route::post('/{product}/restock', [ProductController::class, 'restock'])->middleware('permission:manage_inventory');
        Route::post('/{product}/adjust-stock', [ProductController::class, 'adjustStock'])->middleware('permission:manage_inventory');
        Route::post('/{product}/upload-image', [ProductController::class, 'uploadImage'])->middleware('permission:manage_products');
        Route::delete('/{product}/image', [ProductController::class, 'deleteImage'])->middleware('permission:manage_products');
    });

    // Order Management Routes
    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'index']);
        Route::post('/', [OrderController::class, 'store'])->middleware('permission:process_sales');
        Route::get('/recent', [OrderController::class, 'recent']);
        Route::get('/{order}', [OrderController::class, 'show']);
        Route::put('/{order}/status', [OrderController::class, 'updateStatus'])->middleware('permission:process_sales');
        Route::post('/{order}/refund', [OrderController::class, 'refund'])->middleware('permission:process_sales');
        Route::get('/{order}/receipt', [OrderController::class, 'receipt']);
        Route::post('/{order}/email-receipt', [OrderController::class, 'emailReceipt'])->middleware('permission:process_sales');
    });

    // Payment Processing Routes
    Route::prefix('payments')->group(function () {
        Route::post('/cash', [PaymentController::class, 'processCashPayment'])->middleware('permission:process_sales');
        Route::post('/card', [PaymentController::class, 'processCardPayment'])->middleware('permission:process_sales');
        Route::post('/mpesa', [PaymentController::class, 'initiateMpesaPayment'])->middleware('permission:process_sales');
        Route::get('/mpesa/{transactionId}/status', [PaymentController::class, 'checkMpesaStatus']);
        Route::post('/mpesa/callback', [PaymentController::class, 'mpesaCallback']); // No auth required for callbacks
        Route::get('/methods', [PaymentController::class, 'getPaymentMethods']);
        Route::get('/{transaction}', [PaymentController::class, 'getTransaction']);
    });

    // Analytics and Reports Routes
    Route::prefix('analytics')->group(function () {
        Route::get('/dashboard', [AnalyticsController::class, 'dashboard']);
        Route::get('/sales', [AnalyticsController::class, 'salesReports']);
        Route::get('/products', [AnalyticsController::class, 'productAnalytics'])->middleware('permission:view_reports');
        Route::get('/payments', [AnalyticsController::class, 'paymentAnalytics'])->middleware('permission:view_reports');
        Route::get('/customers', [AnalyticsController::class, 'customerAnalytics'])->middleware('permission:view_reports');
        Route::get('/inventory', [AnalyticsController::class, 'inventoryReports'])->middleware('permission:view_reports');
        Route::post('/export', [AnalyticsController::class, 'exportReports'])->middleware('permission:view_reports');
        Route::get('/export/{file}', [AnalyticsController::class, 'downloadExport'])->middleware('permission:view_reports');
    });

    // System Settings Routes
    Route::prefix('settings')->group(function () {
        // Business Settings
        Route::get('/business', [SettingsController::class, 'getBusinessSettings']);
        Route::put('/business', [SettingsController::class, 'updateBusinessSettings'])->middleware('permission:manage_settings');
        
        // Receipt Settings
        Route::get('/receipt', [SettingsController::class, 'getReceiptSettings']);
        Route::put('/receipt', [SettingsController::class, 'updateReceiptSettings'])->middleware('permission:manage_settings');
        
        // Theme Settings
        Route::get('/theme', [SettingsController::class, 'getThemeSettings']);
        Route::put('/theme', [SettingsController::class, 'updateThemeSettings'])->middleware('permission:manage_settings');
        
        // Notification Settings
        Route::get('/notifications', [SettingsController::class, 'getNotificationSettings']);
        Route::put('/notifications', [SettingsController::class, 'updateNotificationSettings'])->middleware('permission:manage_settings');
        
        // System Information
        Route::get('/system', [SettingsController::class, 'getSystemInfo'])->middleware('permission:manage_settings');
        
        // Backup and Restore
        Route::post('/backup', [SettingsController::class, 'createBackup'])->middleware('permission:manage_settings');
        Route::get('/backups', [SettingsController::class, 'listBackups'])->middleware('permission:manage_settings');
        Route::post('/restore', [SettingsController::class, 'restoreBackup'])->middleware('permission:manage_settings');
    });

    // Admin User Management Routes (for admin users only)
    Route::middleware('permission:manage_users')->prefix('admin-users')->group(function () {
        Route::get('/', [AdminUserController::class, 'index']);
        Route::post('/', [AdminUserController::class, 'store']);
        Route::get('/{adminUser}', [AdminUserController::class, 'show']);
        Route::put('/{adminUser}', [AdminUserController::class, 'update']);
        Route::delete('/{adminUser}', [AdminUserController::class, 'destroy']);
        Route::put('/{adminUser}/activate', [AdminUserController::class, 'activate']);
        Route::put('/{adminUser}/deactivate', [AdminUserController::class, 'deactivate']);
        Route::put('/{adminUser}/unlock', [AdminUserController::class, 'unlock']);
        Route::post('/{adminUser}/reset-password', [AdminUserController::class, 'resetPassword']);
    });

    // Search Routes
    Route::prefix('search')->group(function () {
        Route::get('/products', [ProductController::class, 'search']);
        Route::get('/orders', [OrderController::class, 'search']);
    });

    // Barcode/Scanner Routes
    Route::prefix('barcode')->group(function () {
        Route::get('/product/{barcode}', [ProductController::class, 'findByBarcode']);
        Route::post('/generate', [ProductController::class, 'generateBarcode'])->middleware('permission:manage_products');
    });

    // Health Check and Status Routes
    Route::get('/health', function () {
        return response()->json([
            'success' => true,
            'data' => [
                'status' => 'healthy',
                'timestamp' => now()->toISOString(),
                'version' => '1.0.0',
                'environment' => app()->environment(),
            ]
        ]);
    });

    // System Status for Dashboard
    Route::get('/status', [AnalyticsController::class, 'systemStatus']);
});

// Webhook routes (no authentication)
Route::prefix('webhooks')->group(function () {
    Route::post('/mpesa/callback', [PaymentController::class, 'mpesaCallback']);
    Route::post('/mpesa/timeout', [PaymentController::class, 'mpesaTimeout']);
    Route::post('/mpesa/result', [PaymentController::class, 'mpesaResult']);
}); 