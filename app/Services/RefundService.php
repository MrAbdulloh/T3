<?php

namespace App\Services;

use App\Models\BatchItem;
use App\Models\ClientReturn;
use App\Models\OrderItem;
use App\Models\ProviderReturn;
use Exception;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RefundService
{
    public function refundToProvider(int $batchItemId, float $quantity, ?string $reason = null): ProviderReturn
    {
        return DB::transaction(function () use ($batchItemId, $quantity, $reason) {
            $batchItem = BatchItem::lockForUpdate()->findOrFail($batchItemId);

            if ($batchItem->remaining_quantity < $quantity) {
                throw new Exception("Qaytarish uchun yetarli miqdorda sotilmagan mahsulotlar mavjud emas. mavjut: {$batchItem->remaining_quantity}");
            }

            $batchItem->decrement('remaining_quantity', $quantity);

            return ProviderReturn::create([
                'batch_item_id' => $batchItemId,
                'quantity' => $quantity,
                'reason' => $reason,
                'returned_at' => Carbon::now(),
            ]);
        });
    }
    public function refundFromClient(int $orderItemId, float $quantity): void
    {
        DB::transaction(function () use ($orderItemId, $quantity) {
            $orderItem = OrderItem::with('allocations.batchItem')->findOrFail($orderItemId);


            $alreadyReturned = $orderItem->returns()->sum('quantity');
            if (($alreadyReturned + $quantity) > $orderItem->quantity) {
                throw new Exception("Sotib olinganidan ko'proq narsani qaytarib bera olmaysiz.");
            }

            $remainingToReturn = $quantity;

            foreach ($orderItem->allocations as $allocation) {
                if ($remainingToReturn <= 0) break;


                $alreadyReturnedInAlloc = $allocation->clientReturns()->sum('quantity');
                $canReturnInAlloc = $allocation->quantity - $alreadyReturnedInAlloc;

                if ($canReturnInAlloc <= 0) continue;

                $refundQty = min($canReturnInAlloc, $remainingToReturn);

                ClientReturn::create([
                    'order_item_id' => $orderItemId,
                    'allocation_id' => $allocation->id,
                    'quantity' => $refundQty,
                    'returned_at' => Carbon::now(),
                ]);
                $allocation->batchItem->increment('remaining_quantity', $refundQty);

                $remainingToReturn -= $refundQty;
            }
        });
    }
}
