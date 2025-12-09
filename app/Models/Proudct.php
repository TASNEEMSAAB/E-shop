<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

   
    protected $primaryKey = 'product_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'name',
        'description',
        'category_id',
        'price',
        'stock_quantity',
        'image',
        'sku',
        'value_name',
        'is_active',
        'admin_id'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $appends = ['image_url', 'is_in_stock'];

    
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    
    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id', 'admin_id');
    }

    
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'product_id', 'product_id');
    }

   
    public function promotions()
    {
        return $this->hasMany(Promotion::class, 'product_id', 'product_id');
    }

    
    public function websiteItems()
    {
        return $this->hasMany(WebsiteItem::class, 'product_id', 'product_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

   
    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }

    
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%")
                    ->orWhere('sku', 'LIKE', "%{$search}%");
    }

    
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/default-product.jpg');
    }

    
    public function getIsInStockAttribute()
    {
        return $this->stock_quantity > 0;
    }

  
    public function getDiscountedPriceAttribute()
    {
        
        $activePromotion = $this->promotions()
            ->where('valid_from', '<=', now())
            ->where('valid_to', '>=', now())
            ->first();

        if ($activePromotion) {
            return $this->price - ($this->price * $activePromotion->discount_percentage / 100);
        }

        return $this->price;
    }

   
    public function decreaseStock($quantity)
    {
        if ($this->stock_quantity >= $quantity) {
            $this->decrement('stock_quantity', $quantity);
            return true;
        }
        return false;
    }

    public function increaseStock($quantity)
    {
        $this->increment('stock_quantity', $quantity);
        return true;
    }

    
    public function hasStock($quantity)
    {
        return $this->stock_quantity >= $quantity;
    }

    public static function generateSku()
    {
        $sku = 'PROD-' . strtoupper(uniqid());
        while (self::where('sku', $sku)->exists()) {
            $sku = 'PROD-' . strtoupper(uniqid());
        }
        return $sku;
    }
}