<?php

namespace App\Services;

use App\Models\BatchItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemBatchAllocation;
use App\Models\Product;
use Exception;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function createOrder(int $clientId, array $products): Order
    {
        return DB::transaction(function () use ($clientId, $products) {
            $order = Order::create([
                'client_id' => $clientId,
                'ordered_at' => Carbon::now(),
            ]);
            foreach ($products as $productData) {
                $this->processProductAllocation($order, $productData);
            }
            return $order;
        });
    }

    public function processProductAllocation(Order $order, array $productData): void
    {
        $productId = $productData['id'];
        $requestedQty = $productData['qty'];

        $totalAvailable = BatchItem::where('product_id', $productId)
            ->where('remaining_quantity', '>', 0)
            ->sum('remaining_quantity');

        if ($totalAvailable < $requestedQty) {
            $product = Product::find($productId);
            throw new Exception("{$product->name} bunday tavar mavjud emas. bor shuncha: {$totalAvailable}, so'rayotgan: {$requestedQty}");
        }
        $batchItems = BatchItem::join('batches', 'batch_items.batch_id', '=', 'batches.id')
            ->where('product_id', $productId)
            ->where('remaining_quantity', '>', 0)
            ->orderBy('batches.received_at', 'asc')
            ->orderBy('batches.id', 'asc')
            ->select('batch_items.*')
            ->get();

        $salePrice = $this->calculateSalePrice($batchItems->first());

        $prderItem = OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $productId,
            'quantity' => $requestedQty,
            'sale_price' => $salePrice,
        ]);
        $remainingToAllocate = $requestedQty;
        foreach ($batchItems as $batchItem) {
            if ($remainingToAllocate <= 0) break;

            $allocatedQty = min($batchItem->remaining_quantity, $remainingToAllocate);

            OrderItemBatchAllocation::create([
                'order_item_id' => $prderItem->id,
                'batch_item_id' => $batchItem->id,
                'quantity' => $allocatedQty,
            ]);
            $batchItem->decrement('remaining_quantity', $allocatedQty);
            $remainingToAllocate -= $allocatedQty;
        }
    }
    private function calculateSalePrice(BatchItem $batchItem): float
    {
        $markup = 1.20;
        return (float) $batchItem->purchase_price * $markup;
    }

}
