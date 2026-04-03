<?php

namespace App\Services;

use App\Models\Batch;

class AnalyticsService
{
    public function calculateProfitPerBatch(): array
    {
        return Batch::with(['items.allocations.orderItem', 'items.allocations.clientReturns'])
            ->get()
            ->map(function ($batch) {
                $totalProfid = 0;
                $soldItemsCount = 0;

                foreach ($batch->items as $batchItem) {
                    $purchasePrice = (float) $batchItem->purchase_price;

                    foreach ($batchItem->allocations as $allocation) {
                        $salePrice = (float) $allocation->orderItem->sale_price;
                        $allocatedQty = (float) $allocation->quantity;
                        $returnedQty = (float) $allocation->clientReturns->sum('quantity');


                        $netSoldQty = $allocatedQty - $returnedQty;

                        $profidFromAllocation = $netSoldQty * ($salePrice - $purchasePrice);

                        $totalProfid += $profidFromAllocation;
                        $soldItemsCount += $netSoldQty;
                    }
                }

                return [
                    'batch_id' => $batch->id,
                    'batch_number' => $batch->batch_number,
                    'total_profit' => round($totalProfid, 2),
                    'net_sold_qty' => $soldItemsCount,
                    'is_fully_sold' => $batch->items->every(fn($item) => $item->remaining_quantity <= 0),
                ];
            })->toArray();
    }
}
