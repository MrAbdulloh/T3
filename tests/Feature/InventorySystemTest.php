<?php

namespace Tests\Feature;

use App\Models\Batch;
use App\Models\BatchItem;
use App\Models\Category;
use App\Models\Client;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderItemBatchAllocation;
use App\Models\Product;
use App\Models\Provider;
use App\Models\Storage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class InventorySystemTest extends TestCase
{
    use RefreshDatabase;

    private Provider $provider;
    private Category $category;
    private Product $product;
    private Storage $storage;
    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();
        $this->provider = Provider::create(['name' => 'Ahmad Tea']);
        $this->category = Category::create([
            'name' => 'Black Tea',
            'provider_id' => $this->provider->id,
        ]);
        $this->product = Product::create([
            'name' => 'Ahmad Tea EarlGrey, 500g',
            'category_id' => $this->category->id,
        ]);

        $this->storage = Storage::create(['name' => 'Main Warehouse']);
        $this->client = Client::create(['name' => 'Supermarket Vector']);
    }

    /*
     * Tovarlarni sotib olish va omborga qo'shishni sinovdan o'tkazish

      */
//
    public function test_purchase_products_successfully(): void
    {
        $response = $this->postJson('/api/purchases', [
            'provider_id' => $this->provider->id,
            'batch_number' => '13154',
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'storage_id' => $this->storage->id,
                    'quantity' => 100,
                    'price' => 10,
                ]
            ]
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('batch_items', [
            'product_id' => $this->product->id,
            'initial_quantity' => 100,
            'remaining_quantity' => 100,
        ]);
    }
    /**
     * 2Sotilmagan tovarlarning bir qismini yetkazib beruvchiga qaytarish uchun sinov.
     */
    public function test_refund_to_provider_partially():void
    {
        $batch = Batch::create([
            'provider_id' => $this->provider->id,
            'received_at' => Carbon::now(),
        ]);

        $batchItem = BatchItem::create([
            'batch_id' => $batch->id,
            'product_id' => $this->product->id,
            'storage_id' => $this->storage->id,
            'initial_quantity' => 100,
            'remaining_quantity' => 100,
            'purchase_price' => 10,
        ]);
        $response = $this->postJson('/api/refunds/to-provider', [
            'batch_item_id' => $batchItem->id,
            'quantity' => 30,
            'reason' => 'Defect',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('batch_items', [
            'id' => $batchItem->id,
            'remaining_quantity' => 70,
        ]);
    }
    /**
     * 3. Mavjud mahsulotlar ro'yxatini olish uchun sinov.
     */
    public function test_get_available_products():void
    {
        $batch = Batch::create([
            'provider_id' => $this->provider->id,
            'received_at' => Carbon::now(),
        ]);
        BatchItem::create([
           'batch_id' => $batch->id,
           'product_id' => $this->product->id,
            'storage_id' => $this->storage->id,
            'initial_quantity' => 50,
            'remaining_quantity' => 50,
            'purchase_price' => 10.00,
        ]);
        $response = $this->getJson('/api/products/available');
        $response->assertStatus(200)
            ->assertJsonFragment([
                'name' => $this->product->name,
                'qty' => 50,
            ]);
    }
    /**
     * 4. FIFO hisobdan chiqarish usuli bilan mijoz buyurtmasini yaratishni sinab ko'ring.
     */
    public function test_create_order_with_fifo_allocation():void
    {
        $oldBatch = Batch::create([
            'provider_id' => $this->provider->id,
            'received_at' => Carbon::now()->subDays(10),
        ]);
        $oldItem = BatchItem::create([
            'batch_id' => $oldBatch->id,
            'product_id' => $this->product->id,
            'storage_id' => $this->storage->id,
            'initial_quantity' => 10,
            'remaining_quantity' => 10,
            'purchase_price' => 10,
        ]);
        $newBatch = Batch::create([
            'provider_id' => $this->provider->id,
            'received_at' => Carbon::now(),
        ]);

        $newItem = BatchItem::create([
            'batch_id' => $newBatch->id,
            'product_id' => $this->product->id,
            'storage_id' => $this->storage->id,
            'initial_quantity' => 20,
            'remaining_quantity' => 20,
            'purchase_price' => 12,
        ]);

        $response = $this->postJson('/api/orders', [
            'client_id' => $this->client->id,
            'products' => [
                ['id' => $this->product->id, 'qty' => 15]
            ]
        ]);
        $response->assertStatus(201);
        $this->assertEquals(0, $oldItem->fresh()->remaining_quantity);
        $this->assertEquals(15, $newItem->fresh()->remaining_quantity);
        $this->assertDatabaseCount('order_item_batch_allocations', 2);
    }
    /**
     * 5 Sana holatiga ko'ra qoldiqlarni hisoblash uchun test.
     */
    public function test_calculate_remaining_quantities_on_date(): void
    {
        $batch = Batch::create([
            'provider_id' => $this->provider->id,
            'received_at' => Carbon::now()->subDays(5),
        ]);
        BatchItem::create([
            'batch_id' => $batch->id,
            'product_id' => $this->product->id,
            'storage_id' => $this->storage->id,
            'initial_quantity' => 100,
            'remaining_quantity' => 100,
            'purchase_price' => 10,
        ]);

        $order = Order::create(['client_id' => $this->client->id, 'ordered_at' => Carbon::now()->subDay()]);
        OrderItem::create(['order_id' => $order->id, 'product_id' => $this->product->id, 'quantity' => 20, 'sale_price' => 15]);

        $response = $this->getJson('/api/inventory/remaining?date=' . Carbon::now()->subDay()->format('Y-m-d'));
        $response->assertStatus(200);
        $response->assertJsonFragment(['qty' => 80]);

        $response = $this->getJson('/api/inventory/remaining?date=' . Carbon::now()->subDays(10)->format('Y-m-d'));
        $response->assertJsonFragment(['qty' => 0]);
    }

    /**
     * 65 ta partiyaviy foydani hisoblash testi.
     */
    public function test_calculate_profit_per_batch(): void
    {
        $batch = Batch::create([
            'provider_id' => $this->provider->id,
            'received_at' => Carbon::now(),
        ]);
        $batchItem = BatchItem::create([
            'batch_id' => $batch->id,
            'product_id' => $this->product->id,
            'storage_id' => $this->storage->id,
            'initial_quantity' => 10,
            'remaining_quantity' => 0,
            'purchase_price' => 10,
        ]);


        $order = Order::create(['client_id' => $this->client->id, 'ordered_at' => Carbon::now()]);
        $orderItem = OrderItem::create(['order_id' => $order->id, 'product_id' => $this->product->id, 'quantity' => 10, 'sale_price' => 15]);
        OrderItemBatchAllocation::create([
            'order_item_id' => $orderItem->id,
            'batch_item_id' => $batchItem->id,
            'quantity' => 10,
        ]);

        $response = $this->getJson('/api/analytics/profit-per-batch');
        $response->assertStatus(200);
        $response->assertJsonFragment(['total_profit' => 50]);
    }
}
