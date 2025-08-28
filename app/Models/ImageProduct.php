<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class ImageProduct extends Model
{
    use HasFactory;

    protected $table = 'image_products';

    protected $fillable = [
        'products_id',
        'file_image',
    ];

    public $timestamps = false;

    public function product():BelongsTo{
        return $this->belongsTo(Product::class, 'products_id');
    }
}
