<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SettingsController extends Controller
{
    /**
     * Get business settings
     */
    public function getBusinessSettings(): JsonResponse
    {
        try {
            $settings = [
                'business_name' => $this->getSetting('business_name', 'POS System'),
                'business_address' => $this->getSetting('business_address', ''),
                'business_phone' => $this->getSetting('business_phone', ''),
                'business_email' => $this->getSetting('business_email', ''),
                'currency' => $this->getSetting('currency', 'KES'),
                'tax_rate' => floatval($this->getSetting('tax_rate', '10')),
                'business_logo' => $this->getSetting('business_logo', ''),
            ];

            return response()->json([
                'success' => true,
                'data' => $settings
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch business settings',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update business settings
     */
    public function updateBusinessSettings(Request $request): JsonResponse
    {
        $request->validate([
            'business_name' => 'required|string|max:255',
            'business_address' => 'nullable|string',
            'business_phone' => 'nullable|string|max:20',
            'business_email' => 'nullable|email|max:255',
            'currency' => 'required|string|max:3',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'business_logo' => 'nullable|string',
        ]);

        try {
            foreach ($request->only(['business_name', 'business_address', 'business_phone', 'business_email', 'currency', 'tax_rate', 'business_logo']) as $key => $value) {
                $this->setSetting($key, $value);
            }

            return response()->json([
                'success' => true,
                'message' => 'Business settings updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update business settings',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get receipt settings
     */
    public function getReceiptSettings(): JsonResponse
    {
        try {
            $settings = [
                'receipt_header' => $this->getSetting('receipt_header', 'Thank you for your purchase!'),
                'receipt_footer' => $this->getSetting('receipt_footer', 'Please come again!'),
                'show_logo' => $this->getSetting('show_logo', 'true') === 'true',
                'show_tax_breakdown' => $this->getSetting('show_tax_breakdown', 'true') === 'true',
                'auto_print' => $this->getSetting('auto_print', 'false') === 'true',
            ];

            return response()->json([
                'success' => true,
                'data' => $settings
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch receipt settings',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update receipt settings
     */
    public function updateReceiptSettings(Request $request): JsonResponse
    {
        $request->validate([
            'receipt_header' => 'nullable|string',
            'receipt_footer' => 'nullable|string',
            'show_logo' => 'boolean',
            'show_tax_breakdown' => 'boolean',
            'auto_print' => 'boolean',
        ]);

        try {
            foreach ($request->only(['receipt_header', 'receipt_footer']) as $key => $value) {
                $this->setSetting($key, $value);
            }

            foreach (['show_logo', 'show_tax_breakdown', 'auto_print'] as $key) {
                if ($request->has($key)) {
                    $this->setSetting($key, $request->boolean($key) ? 'true' : 'false');
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Receipt settings updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update receipt settings',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get system information
     */
    public function getSystemInfo(): JsonResponse
    {
        try {
            $info = [
                'version' => '1.0.0',
                'environment' => app()->environment(),
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'database' => config('database.default'),
                'timezone' => config('app.timezone'),
                'server_time' => now()->toISOString(),
            ];

            return response()->json([
                'success' => true,
                'data' => $info
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch system information',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Helper method to get a setting value
     */
    private function getSetting(string $key, string $default = ''): string
    {
        try {
            $setting = BusinessSetting::where('key', $key)->first();
            return $setting ? $setting->value : $default;
        } catch (\Exception $e) {
            return $default;
        }
    }

    /**
     * Helper method to set a setting value
     */
    private function setSetting(string $key, string $value): void
    {
        BusinessSetting::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }
}
