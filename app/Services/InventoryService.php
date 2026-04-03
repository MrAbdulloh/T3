<?php

namespace App\Services;

use App\Models\BatchItem;
use App\Models\ClientReturn;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProviderReturn;
use Illuminate\Support\Carbon;

class InventoryService
{
    public function getAvailableProducts():array
    {
        return Product::join('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.id', 'products.name', 'categories.name as category_name')
            ->with(['batchItems' => function($q) {
                $q->where('remaining_quantity', '>', 0);
            }])
            ->get()
            ->map(function($product) {
                $totalQty = $product->batchItems->sum('remaining_quantity');
                $lastBatchItem = $product->batchItems()->orderBy('id', 'desc')->first();
                $lastPurchasePrice = $lastBatchItem ? $lastBatchItem->purchase_price : 0;
                $salePrice = round((float) $lastPurchasePrice * 1.20, 2);

                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'category_name' => $product->category_name,
                    'price' => $salePrice,
                    'qty' => $totalQty,
                ];
            })
            ->filter(fn($p) => $p['qty'] > 0)
            ->values()
            ->toArray();
    }

    public function getQuantitiesOnDate(string $date): array
    {
        $targetDate = Carbon::parse($date)->endOfDay();
        return Product::all()->map(function ($product) use ($targetDate) {

            $purchased = BatchItem::where('product_id', $product->id)
                ->whereHas('batch', fn($q) => $q->where('received_at', '<=', $targetDate))
                ->sum('initial_quantity');


            $sold = OrderItem::where('product_id', $product->id)
                ->whereHas('order', fn($q) => $q->where('ordered_at', '<=', $targetDate))
                ->sum('quantity');

            $returnedToProvider = ProviderReturn::whereHas('batchItem', fn($q) => $q->where('product_id', $product->id))
                ->where('returned_at', '<=', $targetDate)
                ->sum('quantity');

            $returnedFromClient = ClientReturn::whereHas('orderItem', fn($q) => $q->where('product_id', $product->id))
                ->where('returned_at', '<=', $targetDate)
                ->sum('quantity');

            $finalQty = $purchased - $sold - $returnedToProvider + $returnedFromClient;

            return [
                'id' => $product->id,
                'name' => $product->name,
                'qty' => max(0, $finalQty),
            ];
        })->toArray();
    }
}
