<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FlashSale;

class FlashSaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        FlashSale::create([
            'product_name' => 'iPhone 15 Pro Max 256GB (Bản Test Flash Sale)',
            'original_price' => 34990000,
            'flash_price' => 19990000,
            'stock' => 5,
            'initial_stock' => 5,
            'is_active' => true,
        ]);

        FlashSale::create([
            'product_name' => 'Sony PlayStation 5 Slim',
            'original_price' => 13990000,
            'flash_price' => 8990000,
            'stock' => 10,
            'initial_stock' => 10,
            'is_active' => true,
        ]);
    }
}
