<?php

namespace App\Http\Controllers;

use App\Models\FlashSale;
use App\Models\FlashSaleOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class FlashSaleController extends Controller
{
    /**
     * Display the testing dashboard.
     */
    public function index()
    {
        $flashSales = FlashSale::withCount('orders')->latest()->get();
        $orders = FlashSaleOrder::with('flashSale')->latest()->take(30)->get();

        return view('flash_sale.index', compact('flashSales', 'orders'));
    }

    /**
     * Store a newly created Flash Sale product.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'original_price' => 'required|numeric|min:0',
            'flash_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:1',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after_or_equal:start_time',
        ]);

        $validated['initial_stock'] = $validated['stock'];
        $validated['is_active'] = true;

        FlashSale::create($validated);

        return redirect()->route('flash-sale.index')->with('success', 'Đã tạo sản phẩm Flash Sale thành công!');
    }

    /**
     * Process a Flash Sale purchase test.
     */
    public function buy(Request $request)
    {
        $request->validate([
            'flash_sale_id' => 'required|exists:flash_sales,id',
            'customer_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
        ]);

        $flashSaleId = $request->input('flash_sale_id');
        $customerName = $request->input('customer_name');
        $quantity = (int) $request->input('quantity');

        try {
            $result = DB::transaction(function () use ($flashSaleId, $customerName, $quantity) {
                // Lock the flash sale row for pessimistic concurrency control
                $flashSale = FlashSale::where('id', $flashSaleId)->lockForUpdate()->first();

                if (!$flashSale) {
                    throw new Exception('Sản phẩm Flash Sale không tồn tại.');
                }

                if (!$flashSale->is_active) {
                    throw new Exception('Chương trình Flash Sale đã tạm dừng.');
                }

                $now = now();
                if ($flashSale->start_time && $now->lt($flashSale->start_time)) {
                    throw new Exception('Chương trình Flash Sale chưa bắt đầu.');
                }

                if ($flashSale->end_time && $now->gt($flashSale->end_time)) {
                    throw new Exception('Chương trình Flash Sale đã kết thúc.');
                }

                if ($flashSale->stock < $quantity) {
                    // Record failed order attempt
                    FlashSaleOrder::create([
                        'flash_sale_id' => $flashSale->id,
                        'customer_name' => $customerName,
                        'quantity' => $quantity,
                        'total_price' => $flashSale->flash_price * $quantity,
                        'status' => 'FAILED_OUT_OF_STOCK',
                        'note' => 'Số lượng tồn kho không đủ (Hiện tại còn: ' . $flashSale->stock . ')',
                    ]);

                    return [
                        'success' => false,
                        'message' => 'Hết hàng! Tồn kho hiện tại (' . $flashSale->stock . ') không đủ cung cấp ' . $quantity . ' sản phẩm.',
                    ];
                }

                // Deduct stock safely inside transaction
                $flashSale->stock -= $quantity;
                $flashSale->save();

                $totalPrice = $flashSale->flash_price * $quantity;

                $order = FlashSaleOrder::create([
                    'flash_sale_id' => $flashSale->id,
                    'customer_name' => $customerName,
                    'quantity' => $quantity,
                    'total_price' => $totalPrice,
                    'status' => 'SUCCESS',
                    'note' => 'Đặt hàng thành công. Tồn kho còn lại: ' . $flashSale->stock,
                ]);

                return [
                    'success' => true,
                    'order' => $order,
                ];
            });

            if ($result['success']) {
                return redirect()->route('flash-sale.index')->with('success', '⚡ Mua thành công! Đơn hàng #' . $result['order']->id . ' đã được ghi nhận.');
            } else {
                return redirect()->route('flash-sale.index')->with('error', '❌ Đặt hàng thất bại: ' . $result['message']);
            }

        } catch (Exception $e) {
            return redirect()->route('flash-sale.index')->with('error', '❌ Đặt hàng thất bại: ' . $e->getMessage());
        }
    }

    /**
     * Batch simulation test for high concurrency/demand.
     */
    public function simulateBatch(Request $request)
    {
        $request->validate([
            'flash_sale_id' => 'required|exists:flash_sales,id',
            'order_count' => 'required|integer|min:1|max:50',
            'buy_qty' => 'required|integer|min:1',
        ]);

        $flashSaleId = $request->input('flash_sale_id');
        $orderCount = (int) $request->input('order_count');
        $buyQty = (int) $request->input('buy_qty');

        $successCount = 0;
        $failedCount = 0;

        for ($i = 1; $i <= $orderCount; $i++) {
            $customerName = 'Test User #' . rand(100, 999);

            try {
                DB::transaction(function () use ($flashSaleId, $customerName, $buyQty, &$successCount, &$failedCount) {
                    $flashSale = FlashSale::where('id', $flashSaleId)->lockForUpdate()->first();

                    if ($flashSale && $flashSale->is_active && $flashSale->stock >= $buyQty) {
                        $flashSale->stock -= $buyQty;
                        $flashSale->save();

                        FlashSaleOrder::create([
                            'flash_sale_id' => $flashSale->id,
                            'customer_name' => $customerName,
                            'quantity' => $buyQty,
                            'total_price' => $flashSale->flash_price * $buyQty,
                            'status' => 'SUCCESS',
                            'note' => 'Mô phỏng hàng loạt thành công',
                        ]);
                        $successCount++;
                    } else {
                        FlashSaleOrder::create([
                            'flash_sale_id' => $flashSaleId,
                            'customer_name' => $customerName,
                            'quantity' => $buyQty,
                            'total_price' => ($flashSale->flash_price ?? 0) * $buyQty,
                            'status' => 'FAILED_OUT_OF_STOCK',
                            'note' => 'Mô phỏng hàng loạt thất bại: Hết kho',
                        ]);
                        $failedCount++;
                    }
                });
            } catch (Exception $e) {
                $failedCount++;
            }
        }

        return redirect()->route('flash-sale.index')->with('success', "🚀 Đã mô phỏng $orderCount lượt mua! Thành công: $successCount, Thất bại (hết kho): $failedCount.");
    }

    /**
     * Reset test data.
     */
    public function reset(Request $request)
    {
        FlashSaleOrder::truncate();

        $flashSales = FlashSale::all();
        foreach ($flashSales as $sale) {
            $sale->stock = $sale->initial_stock;
            $sale->is_active = true;
            $sale->save();
        }

        return redirect()->route('flash-sale.index')->with('success', '🔄 Đã khôi phục số lượng tồn kho ban đầu và dọn dẹp các đơn hàng kiểm thử!');
    }
}
