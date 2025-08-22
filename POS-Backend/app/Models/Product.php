<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'sku',
        'barcode',
        'category_id',
        'price',
        'cost_price',
        'stock_quantity',
        'min_stock_level',
        'unit',
        'image_path',
        'images',
        'track_stock',
        'is_active',
        'tax_rate',
        'tags',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'min_stock_level' => 'integer',
        'track_stock' => 'boolean',
        'is_active' => 'boolean',
        'tax_rate' => 'decimal:2',
        'images' => 'array',
    ];

    protected $attributes = [
        'stock_quantity' => 0,
        'min_stock_level' => 5,
        'unit' => 'piece',
        'track_stock' => true,
        'is_active' => true,
        'tax_rate' => 0.00,
    ];

    protected $appends = [
        'formatted_price',
        'profit_margin',
        'is_low_stock',
        'is_out_of_stock',
        'image_url',
    ];

    // Relationships
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function analytics(): HasMany
    {
        return $this->hasMany(ProductAnalytics::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock($query)
    {
        return $query->whereColumn('stock_quantity', '<=', 'min_stock_level')
                    ->where('track_stock', true);
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('stock_quantity', 0)
                    ->where('track_stock', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0)
                    ->orWhere('track_stock', false);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('sku', 'like', "%{$search}%")
              ->orWhere('barcode', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('tags', 'like', "%{$search}%");
        });
    }

    public function scopePriceRange($query, $minPrice = null, $maxPrice = null)
    {
        if ($minPrice !== null) {
            $query->where('price', '>=', $minPrice);
        }
        if ($maxPrice !== null) {
            $query->where('price', '<=', $maxPrice);
        }
        return $query;
    }

    public function scopePopular($query, $limit = 10)
    {
        return $query->join('order_items', 'products.id', '=', 'order_items.product_id')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->where('orders.status', 'completed')
                    ->selectRaw('products.*, SUM(order_items.quantity) as total_sold')
                    ->groupBy('products.id')
                    ->orderByDesc('total_sold')
                    ->limit($limit);
    }

    // Accessors
    public function getFormattedPriceAttribute()
    {
        return 'KSh ' . number_format($this->price, 2);
    }

    public function getProfitMarginAttribute()
    {
        if (!$this->cost_price || $this->cost_price <= 0) {
            return null;
        }
        return round((($this->price - $this->cost_price) / $this->cost_price) * 100, 2);
    }

    public function getIsLowStockAttribute()
    {
        return $this->track_stock && $this->stock_quantity <= $this->min_stock_level;
    }

    public function getIsOutOfStockAttribute()
    {
        return $this->track_stock && $this->stock_quantity <= 0;
    }

    public function getImageUrlAttribute()
    {
        if ($this->image_path) {
            return Storage::disk('public')->url($this->image_path);
        }
        return null;
    }

    public function getStockStatusAttribute()
    {
        if (!$this->track_stock) {
            return 'unlimited';
        }
        if ($this->stock_quantity <= 0) {
            return 'out_of_stock';
        }
        if ($this->stock_quantity <= $this->min_stock_level) {
            return 'low_stock';
        }
        return 'in_stock';
    }

    // Mutators
    public function setSkuAttribute($value)
    {
        $this->attributes['sku'] = strtoupper(trim($value));
    }

    public function setNameAttribute($value)
    {
        $this->attributes['name'] = ucwords(trim($value));
    }

    public function setPriceAttribute($value)
    {
        $this->attributes['price'] = max(0, (float) $value);
    }

    public function setCostPriceAttribute($value)
    {
        $this->attributes['cost_price'] = $value ? max(0, (float) $value) : null;
    }

    public function setStockQuantityAttribute($value)
    {
        $this->attributes['stock_quantity'] = max(0, (int) $value);
    }

    public function setTagsAttribute($value)
    {
        if (is_array($value)) {
            $this->attributes['tags'] = implode(',', $value);
        } else {
            $this->attributes['tags'] = $value;
        }
    }

    // Methods
    public function adjustStock(int $quantity, string $reason = 'manual'): bool
    {
        if (!$this->track_stock) {
            return true;
        }

        $newQuantity = $this->stock_quantity + $quantity;
        if ($newQuantity < 0) {
            return false; // Cannot have negative stock
        }

        $this->stock_quantity = $newQuantity;
        return $this->save();
    }

    public function reduceStock(int $quantity): bool
    {
        return $this->adjustStock(-$quantity, 'sale');
    }

    public function addStock(int $quantity): bool
    {
        return $this->adjustStock($quantity, 'restock');
    }

    public function canSell(int $quantity = 1): bool
    {
        if (!$this->is_active) {
            return false;
        }
        if (!$this->track_stock) {
            return true;
        }
        return $this->stock_quantity >= $quantity;
    }

    public function getTotalSold(): int
    {
        return $this->orderItems()
                   ->whereHas('order', function ($query) {
                       $query->where('status', 'completed');
                   })
                   ->sum('quantity');
    }

    public function getTotalRevenue(): float
    {
        return $this->orderItems()
                   ->whereHas('order', function ($query) {
                       $query->where('status', 'completed');
                   })
                   ->sum('line_total');
    }

    public function getAverageRating(): ?float
    {
        // Placeholder for review system
        return null;
    }

    public function generateSku(): string
    {
        $category = $this->category;
        $categoryCode = $category ? strtoupper(substr($category->name, 0, 3)) : 'GEN';
        $timestamp = now()->format('ymdHis');
        $random = str_pad(random_int(1, 999), 3, '0', STR_PAD_LEFT);
        
        return "{$categoryCode}-{$timestamp}-{$random}";
    }

    public function generateBarcode(): string
    {
        return '8' . str_pad($this->id, 11, '0', STR_PAD_LEFT) . $this->calculateCheckDigit();
    }

    private function calculateCheckDigit(): string
    {
        $code = '8' . str_pad($this->id, 11, '0', STR_PAD_LEFT);
        $sum = 0;
        
        for ($i = 0; $i < strlen($code); $i++) {
            $digit = (int) $code[$i];
            $sum += ($i % 2 === 0) ? $digit : $digit * 3;
        }
        
        $checkDigit = (10 - ($sum % 10)) % 10;
        return (string) $checkDigit;
    }

    public function getTagsArray(): array
    {
        return $this->tags ? explode(',', $this->tags) : [];
    }

    // Boot method
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            if (empty($product->sku)) {
                $product->sku = $product->generateSku();
            }
        });

        static::created(function ($product) {
            if (empty($product->barcode)) {
                $product->barcode = $product->generateBarcode();
                $product->saveQuietly();
            }
        });
    }
}
