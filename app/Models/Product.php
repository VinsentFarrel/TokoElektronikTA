<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

use function PHPSTORM_META\type;

class Product extends Model
{
    use HasFactory;
    public function category():BelongsTo{
        return $this->belongsTo(Category::class, 'categories_id');
    }

    public function serialNumbers(): HasMany {
        return $this->hasMany(SerialNumber::class, 'products_id');
    }

    public function brand():BelongsTo{
        return $this->belongsTo(Brand::class, 'brands_id');
    }

    public function supplier():BelongsTo{
        return $this->belongsTo(Supplier::class, 'suppliers_id');
    }

    public function imageProduct(): HasMany {
        return $this->hasMany(ImageProduct::class, 'products_id');
    }

    public function forecast(): HasMany {
        return $this->hasMany(Forecast::class, 'products_id');
    }
    public static function boot()
{
    parent::boot();

    static::saving(function ($product) {
        $product->selling_price = $product->normal_price - ($product->normal_price * ($product->discount_percentage / 100));
    });
}

}
