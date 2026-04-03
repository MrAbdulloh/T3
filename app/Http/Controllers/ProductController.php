<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct(
        private InventoryService $inventoryService
    )
    {
    }

    public function getAvailable(): JsonResponse
    {
        $products = $this->inventoryService->getAvailableProducts();
        return response()->json($products);
    }
}
