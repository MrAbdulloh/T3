<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\RefundController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/purchases', [PurchaseController::class, 'purchase']);

Route::post('/refunds/to-provider', [RefundController::class, 'refundToProvider']);
Route::post('/refunds/from-client', [RefundController::class, 'refundFromClient']);

Route::get('/products/available', [ProductController::class, 'getAvailable']);

Route::post('/orders', [OrderController::class, 'create']);

Route::get('/inventory/remaining', [InventoryController::class, 'getRemaining']);

Route::get('/analytics/profit-per-batch', [AnalyticsController::class, 'getProfit']);
