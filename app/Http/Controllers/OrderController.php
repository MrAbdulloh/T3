<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderCreateRequest;
use App\Models\Order;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $orderService
    )
    {
    }

    public function create(OrderCreateRequest $request)
    {
        try {
            $order = $this->orderService->createOrder(
                $request->integer('client_id'),
                $request->input('products')
            );

            return response()->json([
                'message' => 'zakaz yaratildi',
                'order_id' => $order->id,
            ], 201);
        } catch (Exception $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }
}
