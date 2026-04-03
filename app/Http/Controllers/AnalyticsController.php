<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrderCreateRequest;
use App\Models\Order;
use App\Services\AnalyticsService;
use App\Services\OrderService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function __construct(
        private AnalyticsService $analyticsService
    ) {}

    public function getProfit(): JsonResponse
    {
        $profitData = $this->analyticsService->calculateProfitPerBatch();

        return response()->json($profitData);
    }
}
