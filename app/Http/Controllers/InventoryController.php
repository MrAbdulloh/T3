<?php

namespace App\Http\Controllers;

use App\Http\Requests\InventoryRequest;
use App\Http\Requests\OrderCreateRequest;
use App\Models\Order;
use App\Services\InventoryService;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function __construct(
        private InventoryService $inventoryService
    ) {}

    public function getRemaining(InventoryRequest $request): JsonResponse
    {
        $remaining = $this->inventoryService->getQuantitiesOnDate($request->string('date')->toString());

        return response()->json($remaining);
    }
}
