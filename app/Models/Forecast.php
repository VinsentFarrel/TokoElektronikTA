<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Forecast extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'products_id',
        'forecast_date',
        'forecast_value',
    ];
    
    public function product():BelongsTo{
        return $this->belongsTo(Product::class, 'products_id');
    }
}
