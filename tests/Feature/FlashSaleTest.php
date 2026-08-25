<?php

namespace Tests\Feature;

use App\Models\FlashSale;
use App\Models\FlashSaleOrder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FlashSaleTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function tc_fs_01_can_create_flash_sale_product_with_valid_data()
    {
        $response = $this->post(route('flash-sale.store'), [
            'product_name' => 'iPhone 15 Pro Max',
            'original_price' => 30000000,
            'flash_price' => 19990000,
            'stock' => 10,
        ]);

        $response->assertRedirect(route('flash-sale.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('flash_sales', [
            'product_name' => 'iPhone 15 Pro Max',
            'original_price' => 30000000,
            'flash_price' => 19990000,
            'stock' => 10,
            'initial_stock' => 10,
            'is_active' => true,
        ]);
    }

    /** @test */
    public function tc_fs_02_validation_fails_when_product_name_is_empty()
    {
        $response = $this->post(route('flash-sale.store'), [
            'product_name' => '',
            'original_price' => 10000000,
            'flash_price' => 5000000,
            'stock' => 5,
        ]);

        $response->assertSessionHasErrors(['product_name']);
    }

    /** @test */
    public function tc_fs_03_validation_fails_when_stock_is_less_than_1()
    {
        $response = $this->post(route('flash-sale.store'), [
            'product_name' => 'Sản phẩm lỗi kho',
            'original_price' => 10000000,
            'flash_price' => 5000000,
            'stock' => 0,
        ]);

        $response->assertSessionHasErrors(['stock']);
    }

    /** @test */
    public function tc_fs_04_can_create_flash_sale_with_start_and_end_times()
    {
        $startTime = now()->addHour()->format('Y-m-d\TH:i');
        $endTime = now()->addHours(3)->format('Y-m-d\TH:i');

        $response = $this->post(route('flash-sale.store'), [
            'product_name' => 'Flash Sale Hạn Giờ',
            'original_price' => 20000000,
            'flash_price' => 15000000,
            'stock' => 5,
            'start_time' => $startTime,
            'end_time' => $endTime,
        ]);

        $response->assertRedirect(route('flash-sale.index'));
        $this->assertDatabaseHas('flash_sales', [
            'product_name' => 'Flash Sale Hạn Giờ',
        ]);
    }

    /** @test */
    public function tc_fs_05_validation_fails_when_end_time_is_before_start_time()
    {
        $startTime = now()->addHours(3)->format('Y-m-d\TH:i');
        $endTime = now()->addHour()->format('Y-m-d\TH:i');

        $response = $this->post(route('flash-sale.store'), [
            'product_name' => 'Sản phẩm lỗi giờ',
            'original_price' => 20000000,
            'flash_price' => 15000000,
            'stock' => 5,
            'start_time' => $startTime,
            'end_time' => $endTime,
        ]);

        $response->assertSessionHasErrors(['end_time']);
    }

    /** @test */
    public function tc_fs_06_can_buy_single_item_when_stock_is_sufficient()
    {
        $sale = FlashSale::create([
            'product_name' => 'Laptop Gaming',
            'original_price' => 25000000,
            'flash_price' => 18000000,
            'stock' => 5,
            'initial_stock' => 5,
            'is_active' => true,
        ]);

        $response = $this->post(route('flash-sale.buy'), [
            'flash_sale_id' => $sale->id,
            'customer_name' => 'Nguyen Van A',
            'quantity' => 1,
        ]);

        $response->assertRedirect(route('flash-sale.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('flash_sales', [
            'id' => $sale->id,
            'stock' => 4,
        ]);

        $this->assertDatabaseHas('flash_sale_orders', [
            'flash_sale_id' => $sale->id,
            'customer_name' => 'Nguyen Van A',
            'quantity' => 1,
            'status' => 'SUCCESS',
        ]);
    }

    /** @test */
    public function tc_fs_07_can_buy_exact_remaining_stock()
    {
        $sale = FlashSale::create([
            'product_name' => 'Tai nghe Bluetooth',
            'original_price' => 1000000,
            'flash_price' => 500000,
            'stock' => 3,
            'initial_stock' => 3,
            'is_active' => true,
        ]);

        $response = $this->post(route('flash-sale.buy'), [
            'flash_sale_id' => $sale->id,
            'customer_name' => 'Tran Van B',
            'quantity' => 3,
        ]);

        $response->assertRedirect(route('flash-sale.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('flash_sales', [
            'id' => $sale->id,
            'stock' => 0,
        ]);
    }

    /** @test */
    public function tc_fs_08_buy_fails_when_quantity_exceeds_stock()
    {
        $sale = FlashSale::create([
            'product_name' => 'Bàn phím cơ',
            'original_price' => 2000000,
            'flash_price' => 1200000,
            'stock' => 2,
            'initial_stock' => 2,
            'is_active' => true,
        ]);

        $response = $this->post(route('flash-sale.buy'), [
            'flash_sale_id' => $sale->id,
            'customer_name' => 'Le Van C',
            'quantity' => 5,
        ]);

        $response->assertRedirect(route('flash-sale.index'));
        $response->assertSessionHas('error');

        // Stock should remain unchanged
        $this->assertDatabaseHas('flash_sales', [
            'id' => $sale->id,
            'stock' => 2,
        ]);

        // Failed order record should be logged
        $this->assertDatabaseHas('flash_sale_orders', [
            'flash_sale_id' => $sale->id,
            'customer_name' => 'Le Van C',
            'quantity' => 5,
            'status' => 'FAILED_OUT_OF_STOCK',
        ]);
    }

    /** @test */
    public function tc_fs_09_buy_fails_when_stock_is_zero()
    {
        $sale = FlashSale::create([
            'product_name' => 'Chuột không dây',
            'original_price' => 500000,
            'flash_price' => 250000,
            'stock' => 0,
            'initial_stock' => 5,
            'is_active' => true,
        ]);

        $response = $this->post(route('flash-sale.buy'), [
            'flash_sale_id' => $sale->id,
            'customer_name' => 'Pham Van D',
            'quantity' => 1,
        ]);

        $response->assertRedirect(route('flash-sale.index'));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('flash_sales', [
            'id' => $sale->id,
            'stock' => 0,
        ]);
    }

    /** @test */
    public function tc_fs_10_buy_fails_when_flash_sale_has_not_started()
    {
        $sale = FlashSale::create([
            'product_name' => 'Đồng hồ thông minh',
            'original_price' => 4000000,
            'flash_price' => 2000000,
            'stock' => 10,
            'initial_stock' => 10,
            'start_time' => now()->addHour(),
            'is_active' => true,
        ]);

        $response = $this->post(route('flash-sale.buy'), [
            'flash_sale_id' => $sale->id,
            'customer_name' => 'Hoang Van E',
            'quantity' => 1,
        ]);

        $response->assertRedirect(route('flash-sale.index'));
        $response->assertSessionHas('error');
    }

    /** @test */
    public function tc_fs_11_buy_fails_when_flash_sale_has_ended()
    {
        $sale = FlashSale::create([
            'product_name' => 'Loa Bluetooth',
            'original_price' => 1500000,
            'flash_price' => 800000,
            'stock' => 10,
            'initial_stock' => 10,
            'end_time' => now()->subHour(),
            'is_active' => true,
        ]);

        $response = $this->post(route('flash-sale.buy'), [
            'flash_sale_id' => $sale->id,
            'customer_name' => 'Vu Van F',
            'quantity' => 1,
        ]);

        $response->assertRedirect(route('flash-sale.index'));
        $response->assertSessionHas('error');
    }

    /** @test */
    public function tc_fs_12_simulate_batch_orders_successfully_when_stock_is_sufficient()
    {
        $sale = FlashSale::create([
            'product_name' => 'Sạc dự phòng',
            'original_price' => 600000,
            'flash_price' => 300000,
            'stock' => 15,
            'initial_stock' => 15,
            'is_active' => true,
        ]);

        $response = $this->post(route('flash-sale.simulate'), [
            'flash_sale_id' => $sale->id,
            'order_count' => 10,
            'buy_qty' => 1,
        ]);

        $response->assertRedirect(route('flash-sale.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('flash_sales', [
            'id' => $sale->id,
            'stock' => 5,
        ]);
    }

    /** @test */
    public function tc_fs_13_simulate_batch_prevents_negative_stock()
    {
        $sale = FlashSale::create([
            'product_name' => 'Tai nghe Gaming',
            'original_price' => 1200000,
            'flash_price' => 600000,
            'stock' => 4,
            'initial_stock' => 4,
            'is_active' => true,
        ]);

        $response = $this->post(route('flash-sale.simulate'), [
            'flash_sale_id' => $sale->id,
            'order_count' => 10,
            'buy_qty' => 1,
        ]);

        $response->assertRedirect(route('flash-sale.index'));

        // Stock must be 0, never negative
        $this->assertDatabaseHas('flash_sales', [
            'id' => $sale->id,
            'stock' => 0,
        ]);

        $this->assertEquals(4, FlashSaleOrder::where('flash_sale_id', $sale->id)->where('status', 'SUCCESS')->count());
        $this->assertEquals(6, FlashSaleOrder::where('flash_sale_id', $sale->id)->where('status', 'FAILED_OUT_OF_STOCK')->count());
    }

    /** @test */
    public function tc_fs_14_reset_data_restores_initial_stock_and_clears_orders()
    {
        $sale = FlashSale::create([
            'product_name' => 'Ổ cứng SSD',
            'original_price' => 2000000,
            'flash_price' => 1200000,
            'stock' => 1,
            'initial_stock' => 10,
            'is_active' => true,
        ]);

        FlashSaleOrder::create([
            'flash_sale_id' => $sale->id,
            'customer_name' => 'Test User',
            'quantity' => 1,
            'total_price' => 1200000,
            'status' => 'SUCCESS',
            'note' => 'Test Order',
        ]);

        $response = $this->post(route('flash-sale.reset'));

        $response->assertRedirect(route('flash-sale.index'));

        $this->assertDatabaseHas('flash_sales', [
            'id' => $sale->id,
            'stock' => 10,
        ]);

        $this->assertEquals(0, FlashSaleOrder::count());
    }
}
