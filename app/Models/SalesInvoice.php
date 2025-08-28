<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SalesInvoice extends Model
{
    use HasFactory;

    protected $table = 'sales_invoice'; // karena nama tabel bukan jamak secara default

    protected $fillable = [
        'users_id',
        'customers_id',
        'payment_id',
        'total_price',
        'payment_type',
        'payment_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customers_id');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class, 'sales_invoice_id');
    }

    public function serialNumbers()
    {
        return $this->belongsToMany(SerialNumber::class, 'sales_invoice_has_serial_number', 'sales_invoice_id', 'serial_number_id')
                    ->withPivot('price_transaction', 'discount_percentage')
                    ->withTimestamps();
    }
    public function deliveries(): BelongsToMany
    {
        return $this->belongsToMany(Delivery::class, 'sales_invoice_has_delivery', 'sales_invoice_id', 'delivery_id');
    }
}
