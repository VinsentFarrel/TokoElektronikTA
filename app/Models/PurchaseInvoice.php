<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;

class PurchaseInvoice extends Model
{
    use HasFactory;

    protected $table = 'purchase_invoice'; // jika nama tabel bukan plural Laravel-style

    
    public function getCanCancelAttribute()
    {
        $items = DB::table('purchase_invoice_has_products')
            ->where('purchases_id', $this->id)
            ->get();

        return $items->every(function ($item) {
            return $item->sisa_receive == $item->quantity;
        });
    }

    // Relasi ke supplier
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'suppliers_id');
    }

    // Relasi ke user (optional, jika ingin tahu siapa yang input)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    // Relasi ke produk lewat tabel pivot
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'purchase_invoice_has_products', 'purchases_id', 'products_id')
                    ->withPivot('quantity', 'subtotal')
                    ->withTimestamps();
    }

    public function deliveries(): BelongsToMany
    {
        return $this->belongsToMany(Delivery::class, 'purchases_has_delivery', 'purchase_invoice_id', 'delivery_id');
    }
}
