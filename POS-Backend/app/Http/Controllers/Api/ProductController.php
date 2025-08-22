<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class ProductController extends Controller
{
    /**
     * Get paginated list of products with filtering and search
     */
    public function index(Request $request): JsonResponse
    {
        $query = Product::with(['category']);

        // Apply filters
        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        if ($request->has('stock_status')) {
            switch ($request->stock_status) {
                case 'low':
                    $query->lowStock();
                    break;
                case 'out':
                    $query->outOfStock();
                    break;
                case 'in_stock':
                    $query->inStock();
                    break;
            }
        }

        if ($request->has('price_min') || $request->has('price_max')) {
            $query->priceRange($request->price_min, $request->price_max);
        }

        if ($request->has('search') && $request->search) {
            $query->search($request->search);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');
        
        $allowedSorts = ['name', 'price', 'stock_quantity', 'created_at', 'category_id'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        // Pagination
        $perPage = min($request->get('per_page', 15), 100);
        $products = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $products->items(),
            'meta' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
                'from' => $products->firstItem(),
                'to' => $products->lastItem(),
            ],
            'links' => [
                'first' => $products->url(1),
                'last' => $products->url($products->lastPage()),
                'prev' => $products->previousPageUrl(),
                'next' => $products->nextPageUrl(),
            ]
        ]);
    }

    /**
     * Store a new product
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sku' => 'nullable|string|max:100|unique:products,sku',
            'barcode' => 'nullable|string|max:100|unique:products,barcode',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock_level' => 'nullable|integer|min:0',
            'unit' => 'nullable|string|max:20',
            'track_stock' => 'boolean',
            'is_active' => 'boolean',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'tags' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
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

        $data = $validator->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $this->handleImageUpload($request->file('image'));
            $data['image_path'] = $imagePath;
        }

        $product = Product::create($data);

        return response()->json([
            'success' => true,
            'data' => $product->load('category'),
            'message' => 'Product created successfully'
        ], 201);
    }

    /**
     * Show a specific product
     */
    public function show(Product $product): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $product->load(['category', 'analytics' => function($query) {
                $query->latest()->limit(30); // Last 30 days of analytics
            }])
        ]);
    }

    /**
     * Update a product
     */
    public function update(Request $request, Product $product): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'sku' => 'sometimes|required|string|max:100|unique:products,sku,' . $product->id,
            'barcode' => 'nullable|string|max:100|unique:products,barcode,' . $product->id,
            'category_id' => 'sometimes|required|exists:categories,id',
            'price' => 'sometimes|required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock_quantity' => 'sometimes|required|integer|min:0',
            'min_stock_level' => 'nullable|integer|min:0',
            'unit' => 'nullable|string|max:20',
            'track_stock' => 'boolean',
            'is_active' => 'boolean',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'tags' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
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

        $data = $validator->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            
            $imagePath = $this->handleImageUpload($request->file('image'));
            $data['image_path'] = $imagePath;
        }

        $product->update($data);

        return response()->json([
            'success' => true,
            'data' => $product->fresh()->load('category'),
            'message' => 'Product updated successfully'
        ]);
    }

    /**
     * Delete a product (soft delete)
     */
    public function destroy(Product $product): JsonResponse
    {
        // Check if product has any order items
        $hasOrders = $product->orderItems()->exists();
        
        if ($hasOrders) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'PRODUCT_HAS_ORDERS',
                    'message' => 'Cannot delete product with existing orders. Consider deactivating instead.'
                ]
            ], 409);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully'
        ]);
    }

    /**
     * Get low stock products
     */
    public function lowStock(Request $request): JsonResponse
    {
        $threshold = $request->get('threshold');
        
        $query = Product::with('category')->lowStock();
        
        if ($threshold) {
            $query->where('min_stock_level', '<=', $threshold);
        }

        $products = $query->get();

        return response()->json([
            'success' => true,
            'data' => [
                'products' => $products,
                'count' => $products->count()
            ]
        ]);
    }

    /**
     * Get out of stock products
     */
    public function outOfStock(): JsonResponse
    {
        $products = Product::with('category')->outOfStock()->get();

        return response()->json([
            'success' => true,
            'data' => [
                'products' => $products,
                'count' => $products->count()
            ]
        ]);
    }

    /**
     * Get popular products
     */
    public function popular(Request $request): JsonResponse
    {
        $limit = min($request->get('limit', 10), 50);
        
        $products = Product::with('category')->popular($limit)->get();

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Restock a product
     */
    public function restock(Request $request, Product $product): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string|max:255',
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

        $oldQuantity = $product->stock_quantity;
        $success = $product->addStock($request->quantity);

        if (!$success) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'RESTOCK_FAILED',
                    'message' => 'Failed to restock product'
                ]
            ], 500);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'product' => $product->fresh(),
                'old_quantity' => $oldQuantity,
                'new_quantity' => $product->stock_quantity,
                'added_quantity' => $request->quantity
            ],
            'message' => 'Product restocked successfully'
        ]);
    }

    /**
     * Adjust stock (positive or negative)
     */
    public function adjustStock(Request $request, Product $product): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'adjustment' => 'required|integer',
            'reason' => 'required|string|max:255',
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

        $oldQuantity = $product->stock_quantity;
        $success = $product->adjustStock($request->adjustment, $request->reason);

        if (!$success) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'STOCK_ADJUSTMENT_FAILED',
                    'message' => 'Stock adjustment would result in negative inventory'
                ]
            ], 400);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'product' => $product->fresh(),
                'old_quantity' => $oldQuantity,
                'new_quantity' => $product->stock_quantity,
                'adjustment' => $request->adjustment,
                'reason' => $request->reason
            ],
            'message' => 'Stock adjusted successfully'
        ]);
    }

    /**
     * Search products
     */
    public function search(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'q' => 'required|string|min:2',
            'category_id' => 'nullable|exists:categories,id',
            'limit' => 'nullable|integer|min:1|max:50'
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

        $query = Product::with('category')->active()->search($request->q);
        
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $limit = $request->get('limit', 20);
        $products = $query->limit($limit)->get();

        return response()->json([
            'success' => true,
            'data' => [
                'products' => $products,
                'query' => $request->q,
                'count' => $products->count()
            ]
        ]);
    }

    /**
     * Find product by barcode
     */
    public function findByBarcode(string $barcode): JsonResponse
    {
        $product = Product::with('category')
                         ->where('barcode', $barcode)
                         ->orWhere('sku', $barcode)
                         ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'PRODUCT_NOT_FOUND',
                    'message' => 'Product not found with the given barcode/SKU'
                ]
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    }

    /**
     * Upload product image
     */
    public function uploadImage(Request $request, Product $product): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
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

        // Delete old image
        if ($product->image_path) {
            Storage::disk('public')->delete($product->image_path);
        }

        $imagePath = $this->handleImageUpload($request->file('image'));
        $product->update(['image_path' => $imagePath]);

        return response()->json([
            'success' => true,
            'data' => [
                'product' => $product->fresh(),
                'image_url' => $product->image_url
            ],
            'message' => 'Product image uploaded successfully'
        ]);
    }

    /**
     * Delete product image
     */
    public function deleteImage(Product $product): JsonResponse
    {
        if (!$product->image_path) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'NO_IMAGE_FOUND',
                    'message' => 'Product has no image to delete'
                ]
            ], 404);
        }

        Storage::disk('public')->delete($product->image_path);
        $product->update(['image_path' => null]);

        return response()->json([
            'success' => true,
            'message' => 'Product image deleted successfully'
        ]);
    }

    /**
     * Generate barcode for product
     */
    public function generateBarcode(Product $product): JsonResponse
    {
        if ($product->barcode) {
            return response()->json([
                'success' => false,
                'error' => [
                    'code' => 'BARCODE_EXISTS',
                    'message' => 'Product already has a barcode'
                ]
            ], 400);
        }

        $barcode = $product->generateBarcode();
        $product->update(['barcode' => $barcode]);

        return response()->json([
            'success' => true,
            'data' => [
                'product' => $product->fresh(),
                'barcode' => $barcode
            ],
            'message' => 'Barcode generated successfully'
        ]);
    }

    /**
     * Handle image upload and processing
     */
    private function handleImageUpload($file): string
    {
        $filename = uniqid() . '.' . $file->getClientOriginalExtension();
        $path = 'products/' . $filename;

        // Create optimized image
        $image = Image::read($file);
        $image->resize(800, 600, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        // Save to storage
        Storage::disk('public')->put($path, $image->encode());

        return $path;
    }
}
