<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FlashSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_name',
        'original_price',
        'flash_price',
        'stock',
        'initial_stock',
        'start_time',
        'end_time',
        'is_active',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'is_active' => 'boolean',
        'original_price' => 'float',
        'flash_price' => 'float',
    ];

    public function orders()
    {
        return $this->hasMany(FlashSaleOrder::class);
    }

    public function isAvailable()
    {
        if (!$this->is_active) {
            return false;
        }
        if ($this->stock <= 0) {
            return false;
        }
        $now = now();
        if ($this->start_time && $now->lt($this->start_time)) {
            return false;
        }
        if ($this->end_time && $now->gt($this->end_time)) {
            return false;
        }
        return true;
    }
}
