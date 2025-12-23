<?php
// namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;

// class Product extends Model
// {
//     use HasFactory;

//     protected $fillable = [
//         'name', 'slug', 'description', 'price', 'compare_price',
//         'stock_quantity', 'sku', 'category_id', 'is_featured',
//         'is_giftable', 'customization_options', 'status'
//     ];

//     protected $casts = [
//         'customization_options' => 'array',
//         'is_featured' => 'boolean',
//         'is_giftable' => 'boolean',
//         'status' => 'boolean'
//     ];

//     public function category()
//     {
//         return $this->belongsTo(Category::class);
//     }

//     public function images()
//     {
//         return $this->hasMany(ProductImage::class);
//     }

//     public function primaryImage()
//     {
//         return $this->hasOne(ProductImage::class)->where('is_primary', true);
//     }

//     public function getRouteKeyName()
//     {
//         return 'slug';
//     }

//     public function getDiscountedPriceAttribute()
//     {
//         if ($this->compare_price && $this->compare_price > $this->price) {
//             $discount = (($this->compare_price - $this->price) / $this->compare_price) * 100;
//             return round($discount, 0);
//         }
//         return 0;
//     }
// }







// namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;

// class Product extends Model
// {
//     use HasFactory;

//     protected $fillable = [
//         'name', 'slug', 'description', 'price', 'compare_price',
//         'stock_quantity', 'sku', 'category_id', 'is_featured',
//         'is_giftable', 'customization_options', 'status'
//     ];

//     protected $casts = [
//         'customization_options' => 'array', // JSON को automatically array में convert करेगा
//         'is_featured' => 'boolean',
//         'is_giftable' => 'boolean',
//         'status' => 'boolean',
//         'price' => 'decimal:2',
//         'compare_price' => 'decimal:2'
//     ];

//     public function category()
//     {
//         return $this->belongsTo(Category::class);
//     }

//     public function images()
//     {
//         return $this->hasMany(ProductImage::class);
//     }

//     public function primaryImage()
//     {
//         return $this->hasOne(ProductImage::class)->where('is_primary', true);
//     }

//     public function getRouteKeyName()
//     {
//         return 'slug';
//     }

//     public function getDiscountedPriceAttribute()
//     {
//         if ($this->compare_price && $this->compare_price > $this->price) {
//             $discount = (($this->compare_price - $this->price) / $this->compare_price) * 100;
//             return round($discount, 0);
//         }
//         return 0;
//     }

//     // Custom method to get customization options as array
//     public function getCustomizationOptionsArrayAttribute()
//     {
//         if (empty($this->customization_options)) {
//             return [];
//         }
        
//         // If it's already an array, return it
//         if (is_array($this->customization_options)) {
//             return $this->customization_options;
//         }
        
//         // Try to decode JSON
//         $decoded = json_decode($this->customization_options, true);
//         return is_array($decoded) ? $decoded : [];
//     }

//     // Accessor for image URL
//     public function getMainImageUrlAttribute()
//     {
//         if ($this->images->count() > 0) {
//             return $this->images->first()->image_url;
//         }
//         return asset('images/default-product.png');
//     }
// }







namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'price', 'compare_price',
        'stock_quantity', 'sku', 'category_id', 'is_featured',
        'is_giftable', 'customization_options', 'status'
    ];

    protected $casts = [
        'customization_options' => 'array', // JSON को automatically array में convert करेगा
        'is_featured' => 'boolean',
        'is_giftable' => 'boolean',
        'status' => 'boolean',
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getDiscountedPriceAttribute()
    {
        if ($this->compare_price && $this->compare_price > $this->price) {
            $discount = (($this->compare_price - $this->price) / $this->compare_price) * 100;
            return round($discount, 0);
        }
        return 0;
    }

    // Custom method to get customization options as array
    public function getCustomizationOptionsArrayAttribute()
    {
        if (empty($this->customization_options)) {
            return [];
        }
        
        // If it's already an array, return it
        if (is_array($this->customization_options)) {
            return $this->customization_options;
        }
        
        // Try to decode JSON
        $decoded = json_decode($this->customization_options, true);
        return is_array($decoded) ? $decoded : [];
    }

    // Accessor for image URL
    public function getMainImageUrlAttribute()
    {
        if ($this->images->count() > 0) {
            return $this->images->first()->image_url;
        }
        return asset('images/default-product.png');
    }
}