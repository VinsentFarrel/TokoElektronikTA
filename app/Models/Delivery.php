<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory;
    protected $table = 'delivery';
    protected $fillable = [
        'delivery_date', 'delivery_type', 'courier_name', 'tracking_number', 'delivery_status'
    ];

    // App\Models\Delivery.php
    public function purchaseInvoice()
    {
        return $this->belongsToMany(PurchaseInvoice::class, 'purchase_invoice_has_delivery');
    }

    public function salesInvoice()
    {
        return $this->belongsToMany(SalesInvoice::class, 'sales_invoice_has_delivery');
    }
}
