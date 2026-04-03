<?php

namespace App\Http\Controllers;

use App\Http\Requests\RefundClientRequest;
use App\Http\Requests\RefundProviderRequest;
use App\Models\Product;
use App\Services\InventoryService;
use App\Services\RefundService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RefundController extends Controller
{
    public function __construct(
        private RefundService $refundService
    ) {}

    public function refundToProvider(RefundProviderRequest $request): JsonResponse
    {
        try {
            $refund = $this->refundService->refundToProvider(
                $request->integer('batch_item_id'),
                (float) $request->input('quantity'),
                $request->input('reason')
            );

            return response()->json([
                'message' => 'yetkazib beruvchiga qaytarish amalga oshirildi',
                'refund_id' => $refund->id,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
    public function refundFromClient(RefundClientRequest $request): JsonResponse
    {


        try {
            $this->refundService->refundFromClient(
                $request->integer('order_item_id'),
                (float)$request->input('quantity')
            );

            return response()->json(['message' => 'muvofiqiyatli qabul qilind']);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
