<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\BatchItem;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PurchaseService
{
    public function purchase(int $providerId, array $items, ?string $batchNumber = null): Batch
    {
        return DB::transaction(function () use ($providerId, $items, $batchNumber) {
            $batch = Batch::create([
                'provider_id' => $providerId,
                'batch_number' => $batchNumber,
                'received_at' => Carbon::now(),
            ]);

            foreach ($items as $item) {
                BatchItem::create([
                    'batch_id' => $batch->id,
                    'product_id' => $item['product_id'],
                    'storage_id' => $item['storage_id'],
                    'initial_quantity' => $item['quantity'],
                    'remaining_quantity' => $item['quantity'],
                    'purchase_price' => $item['price'],
                ]);
            }

            return $batch;
        });
    }
}
