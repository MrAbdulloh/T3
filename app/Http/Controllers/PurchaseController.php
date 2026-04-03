<?php

namespace App\Http\Controllers;

use App\Http\Requests\PurchaseRequest;
use App\Services\PurchaseService;
use Illuminate\Http\JsonResponse;

class PurchaseController extends Controller
{
    public function __construct(
        private PurchaseService $purchaseService
    )
    {
    }

    public function purchase(PurchaseRequest $request): JsonResponse
    {
        $batch = $this->purchaseService->purchase(
            $request->integer('provider_id'),
            $request->input('items'),
            $request->input('batch_number')
        );

        return response()->json([
            'message' => "To'plam muvaffaqiyatli qabul qilindi",
            'batch_id' => $batch->id,
        ], 201);
    }
}
