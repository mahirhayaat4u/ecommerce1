<?php
// namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;

// class ProductImage extends Model
// {
//     use HasFactory;

//     protected $fillable = [
//         'product_id', 'image_path', 'is_primary'
//     ];

//     public function product()
//     {
//         return $this->belongsTo(Product::class);
//     }

//     public function getImageUrlAttribute()
//     {
//         if ($this->image_path) {
//             return asset('storage/' . $this->image_path);
//         }
//         return asset('images/default-product.png');
//     }
// }





// namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;

// class ProductImage extends Model
// {
//     use HasFactory;

//     protected $fillable = [
//         'product_id', 'image_path', 'is_primary'
//     ];

//     protected $casts = [
//         'is_primary' => 'boolean'
//     ];

//     public function product()
//     {
//         return $this->belongsTo(Product::class);
//     }

//     public function getImageUrlAttribute()
//     {
//         if ($this->image_path) {
//             // Check if it's a full URL
//             if (filter_var($this->image_path, FILTER_VALIDATE_URL)) {
//                 return $this->image_path;
//             }
            
//             // Check if file exists in storage
//             if (file_exists(storage_path('app/public/' . $this->image_path))) {
//                 return asset('storage/' . $this->image_path);
//             }
//         }
        
//         // Default placeholder image
//         return 'https://via.placeholder.com/400x400?text=No+Image';
//     }

//     // For backward compatibility
//     public function getImagePathAttribute($value)
//     {
//         if ($value && strpos($value, 'http') !== 0) {
//             return asset('storage/' . $value);
//         }
//         return $value ?: asset('images/default-product.png');
//     }



    
// }








namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'image_path', 'is_primary'
    ];

    protected $casts = [
        'is_primary' => 'boolean'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // public function getImageUrlAttribute()
    // {
    //     if ($this->image_path && file_exists(storage_path('app/public/' . $this->image_path))) {
    //         return asset('storage/' . $this->image_path);
    //     }
        
    //     // Default image
    //     return asset('images/default-product.png');
    // }


        public function getImageUrlAttribute()
    {
        if ($this->image_path) {
            // Check if it's a full URL
            if (filter_var($this->image_path, FILTER_VALIDATE_URL)) {
                return $this->image_path;
            }
            
            // Check if file exists in storage
            if (file_exists(storage_path('app/public/' . $this->image_path))) {
                return asset('storage/' . $this->image_path);
            }
        }
        
        // Default placeholder image
        return 'https://via.placeholder.com/400x400?text=No+Image';
    }

    // For backward compatibility
    public function getImagePathAttribute($value)
    {
        if ($value && strpos($value, 'http') !== 0) {
            return asset('storage/' . $value);
        }
        return $value ?: asset('images/default-product.png');
    }
}
