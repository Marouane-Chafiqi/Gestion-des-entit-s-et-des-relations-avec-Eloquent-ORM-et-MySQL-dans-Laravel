<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderRelationshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_has_items_and_client(): void
    {
        $order = Order::factory()
            ->has(OrderItem::factory()->count(3), 'items')
            ->create();

        $this->assertInstanceOf(Client::class, $order->client);
        $this->assertCount(3, $order->items);
        $this->assertEqualsWithDelta(
            $order->items->sum(fn ($item) => $item->unit_price * $item->quantity),
            (float) $order->total_amount,
            0.01
        );
    }

    public function test_store_order_computes_total_and_decrements_stock(): void
    {
        $client = Client::factory()->create();
        $product = Product::factory()->create(['price' => 10, 'stock' => 5]);

        $this->postJson('/api/orders', [
            'client_id' => $client->id,
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
        ])->assertCreated()->assertJsonPath('data.total_amount', '20.00');

        $this->assertSame(3, $product->fresh()->stock);
    }

    public function test_failed_order_is_rolled_back(): void
    {
        $client = Client::factory()->create();
        $product = Product::factory()->create(['stock' => 1]);

        $this->postJson('/api/orders', [
            'client_id' => $client->id,
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
        ])->assertUnprocessable();

        $this->assertDatabaseCount('orders', 0);
    }
}
