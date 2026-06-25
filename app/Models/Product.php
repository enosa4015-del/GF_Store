<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'price', 'sale_price',
        'main_image', 'category_id', 'stock_quantity', 'is_active',
        'is_best_seller', 'has_special_offer', 'sort_order', 'branch_id'
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'is_active' => 'boolean',
            'is_best_seller' => 'boolean',
            'has_special_offer' => 'boolean',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->name) . '-' . uniqid();
            }
        });
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }
    public function images() {
        return $this->hasMany(ProductImage::class);
    }
    public function reviews() {
        return $this->hasMany(Review::class);
    }
    public function orderItems() {
        return $this->hasMany(OrderItem::class);
    }
    public function branch() {
        return $this->belongsTo(Branch::class);
    }
    public function inventory() {
        return $this->hasOne(BranchInventory::class);
    }
    public function getAvgRatingAttribute() {
        return $this->reviews()->where('is_approved', true)->avg('rating') ?? 0;
    }
    public function getReviewsCountAttribute() {
        return $this->reviews()->where('is_approved', true)->count();
    }
    public function getEffectivePriceAttribute() {
        return $this->sale_price ?? $this->price;
    }
}
