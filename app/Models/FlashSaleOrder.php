<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlashSaleOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'flash_sale_id',
        'customer_name',
        'quantity',
        'total_price',
        'status',
        'note',
    ];

    public function flashSale()
    {
        return $this->belongsTo(FlashSale::class);
    }
}
