<?php

namespace App\Http\Controllers\Api;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\PaymentTransaction;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    /**
     * Get dashboard overview data
     */
    public function dashboard(): JsonResponse
    {
        try {
            $today = Carbon::today();
            $yesterday = Carbon::yesterday();
            $thisMonth = Carbon::now()->startOfMonth();
            $lastMonth = Carbon::now()->subMonth()->startOfMonth();
            $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();

            // Sales metrics
            $todaySales = Order::whereDate('created_at', $today)
                ->where('payment_status', 'paid')
                ->sum('total_amount');

            $yesterdaySales = Order::whereDate('created_at', $yesterday)
                ->where('payment_status', 'paid')
                ->sum('total_amount');

            $thisMonthSales = Order::whereDate('created_at', '>=', $thisMonth)
                ->where('payment_status', 'paid')
                ->sum('total_amount');

            $lastMonthSales = Order::whereBetween('created_at', [$lastMonth, $lastMonthEnd])
                ->where('payment_status', 'paid')
                ->sum('total_amount');

            // Order metrics
            $todayOrders = Order::whereDate('created_at', $today)->count();
            $yesterdayOrders = Order::whereDate('created_at', $yesterday)->count();
            $thisMonthOrders = Order::whereDate('created_at', '>=', $thisMonth)->count();

            // Product metrics
            $totalProducts = Product::where('is_active', true)->count();
            $lowStockProducts = Product::where('is_active', true)
                ->whereRaw('stock_quantity <= min_stock_level')
                ->count();
            $outOfStockProducts = Product::where('is_active', true)
                ->where('stock_quantity', 0)
                ->count();

            // Payment method breakdown (today)
            $paymentMethods = PaymentTransaction::whereDate('created_at', $today)
                ->where('status', 'completed')
                ->select('payment_method', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as count'))
                ->groupBy('payment_method')
                ->get();

            // Calculate percentage changes
            $salesChange = $yesterdaySales > 0 ? 
                (($todaySales - $yesterdaySales) / $yesterdaySales) * 100 : 
                ($todaySales > 0 ? 100 : 0);

            $ordersChange = $yesterdayOrders > 0 ? 
                (($todayOrders - $yesterdayOrders) / $yesterdayOrders) * 100 : 
                ($todayOrders > 0 ? 100 : 0);

            $monthlyChange = $lastMonthSales > 0 ? 
                (($thisMonthSales - $lastMonthSales) / $lastMonthSales) * 100 : 
                ($thisMonthSales > 0 ? 100 : 0);

            // Recent orders
            $recentOrders = Order::with(['items.product'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            // Top selling products (this month)
            $topProducts = Product::query()
            ->join('order_items', 'products.id', '=', 'order_items.product_id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.payment_status', 'paid')
            ->where('orders.created_at', '>=', $thisMonth)  // keep it index-friendly
            ->select([
                'products.id',
                'products.name',
                'products.sku',
                DB::raw('SUM(order_items.quantity) as total_sold'),
            ])
            ->groupBy('products.id', 'products.name', 'products.sku')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'sales' => [
                        'today' => floatval($todaySales),
                        'yesterday' => floatval($yesterdaySales),
                        'this_month' => floatval($thisMonthSales),
                        'last_month' => floatval($lastMonthSales),
                        'daily_change' => round($salesChange, 2),
                        'monthly_change' => round($monthlyChange, 2)
                    ],
                    'orders' => [
                        'today' => $todayOrders,
                        'yesterday' => $yesterdayOrders,
                        'this_month' => $thisMonthOrders,
                        'change' => round($ordersChange, 2)
                    ],
                    'products' => [
                        'total' => $totalProducts,
                        'low_stock' => $lowStockProducts,
                        'out_of_stock' => $outOfStockProducts
                    ],
                    'payment_methods' => $paymentMethods->map(function ($payment) {
                        return [
                            'method' => $payment->payment_method,
                            'total' => floatval($payment->total),
                            'count' => $payment->count
                        ];
                    }),
                    'recent_orders' => $recentOrders,
                    'top_products' => $topProducts
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Dashboard error', [
        'message' => $e->getMessage(),
        'trace' => $e->getTraceAsString(),
    ]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch dashboard data',
                'error' => app()->hasDebugModeEnabled() ? $e->getMessage() : null,
            ], 500);
        }
    }

    /**
     * Get sales reports with date filtering
     */
    public function salesReports(Request $request): JsonResponse
    {
        try {
            $startDate = $request->get('start_date', Carbon::now()->startOfMonth());
            $endDate = $request->get('end_date', Carbon::now()->endOfMonth());

            // Daily sales for the period
            $dailySales = Order::select(
                    DB::raw('DATE(created_at) as date'),
                    DB::raw('SUM(total_amount) as total_sales'),
                    DB::raw('COUNT(*) as total_orders'),
                    DB::raw('AVG(total_amount) as avg_order_value')
                )
                ->where('payment_status', 'paid')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy(DB::raw('DATE(created_at)'))
                ->orderBy('date')
                ->get();

            // Hourly sales for the period
            $hourlySales = Order::select(
                    DB::raw('HOUR(created_at) as hour'),
                    DB::raw('SUM(total_amount) as total_sales'),
                    DB::raw('COUNT(*) as total_orders')
                )
                ->where('payment_status', 'paid')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy(DB::raw('HOUR(created_at)'))
                ->orderBy('hour')
                ->get();

            // Transform hourly data for frontend consumption
            $hourlyData = [];
            for ($i = 9; $i <= 20; $i++) { // 9 AM to 8 PM
                $hourData = $hourlySales->firstWhere('hour', $i);
                $hourFormat = ($i == 12) ? '12PM' : (($i < 12) ? $i . 'AM' : ($i - 12) . 'PM');
                $hourlyData[] = [
                    'hour' => $hourFormat,
                    'sales' => $hourData ? intval($hourData->total_sales) : 0,
                    'orders' => $hourData ? intval($hourData->total_orders) : 0
                ];
            }

            // Peak hours analysis
            $peakHours = Order::select(
                    DB::raw('HOUR(created_at) as hour'),
                    DB::raw('SUM(total_amount) as revenue'),
                    DB::raw('COUNT(*) as orders')
                )
                ->where('payment_status', 'paid')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy(DB::raw('HOUR(created_at)'))
                ->orderByDesc('revenue')
                ->limit(4)
                ->get()
                ->map(function ($hour) {
                    $hourNum = intval($hour->hour);
                    $startTime = $hourNum <= 12 ? 
                        ($hourNum == 0 ? '12:00 AM' : ($hourNum == 12 ? '12:00 PM' : $hourNum . ':00 AM')) :
                        ($hourNum - 12) . ':00 PM';
                    $endTime = ($hourNum + 1) <= 12 ? 
                        (($hourNum + 1) == 0 ? '12:00 AM' : (($hourNum + 1) == 12 ? '12:00 PM' : ($hourNum + 1) . ':00 AM')) :
                        (($hourNum + 1) - 12) . ':00 PM';
                    
                    return [
                        'time' => $startTime . ' - ' . $endTime,
                        'orders' => intval($hour->orders),
                        'revenue' => floatval($hour->revenue)
                    ];
                })->values();

            // Sales by payment method
            $paymentBreakdown = PaymentTransaction::select(
                    'payment_method',
                    DB::raw('SUM(amount) as total'),
                    DB::raw('COUNT(*) as count'),
                    DB::raw('AVG(amount) as average')
                )
                ->where('status', 'completed')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy('payment_method')
                ->get();

            // Sales by category
            $categorySales = Category::select(
                    'categories.name',
                    'categories.id',
                    DB::raw('SUM(order_items.line_total) as total_sales'),
                    DB::raw('SUM(order_items.quantity) as total_quantity')
                )
                ->join('products', 'categories.id', '=', 'products.category_id')
                ->join('order_items', 'products.id', '=', 'order_items.product_id')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('orders.payment_status', 'paid')
                ->whereBetween('orders.created_at', [$startDate, $endDate])
                ->groupBy('categories.id', 'categories.name')
                ->get();

            // Calculate category percentages
            $totalCategorySales = $categorySales->sum('total_sales');
            $categoryData = $categorySales->map(function ($category, $index) use ($totalCategorySales) {
                $colors = ['#f97316', '#3b82f6', '#ec4899', '#10b981', '#8b5cf6', '#f59e0b'];
                $percentage = $totalCategorySales > 0 ? ($category->total_sales / $totalCategorySales) * 100 : 0;
                
                return [
                    'name' => $category->name,
                    'value' => floatval($category->total_sales),
                    'percentage' => round($percentage, 1),
                    'color' => $colors[$index % count($colors)]
                ];
            })->values();

            // Top selling products for the period
            $topSellingItems = Product::select([
                    'products.name',
                    'products.price',
                    DB::raw('SUM(order_items.quantity) as sales'),
                    DB::raw('SUM(order_items.line_total) as revenue')
                ])
                ->join('order_items', 'products.id', '=', 'order_items.product_id')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('orders.payment_status', 'paid')
                ->whereBetween('orders.created_at', [$startDate, $endDate])
                ->groupBy('products.id', 'products.name', 'products.price')
                ->orderByDesc('revenue')
                ->limit(4)
                ->get()
                ->map(function ($item) {
                    return [
                        'name' => $item->name,
                        'sales' => intval($item->sales),
                        'revenue' => floatval($item->revenue)
                    ];
                })->values();

            // Summary totals
            $totalSales = floatval($dailySales->sum('total_sales'));
            $totalOrders = $dailySales->sum('total_orders');
            $avgOrderValue = $totalOrders > 0 ? $totalSales / $totalOrders : 0;

            return response()->json([
                'success' => true,
                'data' => [
                    'period' => [
                        'start_date' => $startDate,
                        'end_date' => $endDate
                    ],
                    'summary' => [
                        'total_sales' => $totalSales,
                        'total_orders' => $totalOrders,
                        'average_order_value' => round($avgOrderValue, 2)
                    ],
                    'daily_sales' => $dailySales,
                    'hourly_sales' => $hourlyData,
                    'peak_hours' => $peakHours,
                    'payment_breakdown' => $paymentBreakdown,
                    'category_sales' => $categorySales,
                    'category_data' => $categoryData,
                    'top_selling_items' => $topSellingItems
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch sales reports',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get system status
     */
    public function systemStatus(): JsonResponse
    {
        try {
            $dbStatus = 'connected';
            try {
                DB::connection()->getPdo();
            } catch (\Exception $e) {
                $dbStatus = 'disconnected';
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'database' => $dbStatus,
                    'server_time' => now()->toISOString(),
                    'environment' => app()->environment(),
                    'version' => '1.0.0'
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch system status',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
