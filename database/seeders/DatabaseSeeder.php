<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Client;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::factory()->count(5)->create();

        $products = Product::factory()
            ->count(30)
            ->state(fn () => [
                'category_id' => $categories->random()->id,
                'stock' => fake()->numberBetween(20, 100),
            ])
            ->create();

        Client::factory()->count(10)->create()->each(function (Client $client) use ($products) {
            Order::factory()
                ->for($client)
                ->has(
                    OrderItem::factory()->count(3)->state(function () use ($products) {
                        $product = $products->random();

                        return ['product_id' => $product->id, 'unit_price' => $product->price];
                    }),
                    'items'
                )
                ->create();
        });
    }
}
