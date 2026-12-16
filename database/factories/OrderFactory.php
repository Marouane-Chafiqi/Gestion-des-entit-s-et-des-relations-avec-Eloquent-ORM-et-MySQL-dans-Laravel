<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'total_amount' => 0,
            'status' => 'pending',
        ];
    }

    public function configure(): static
    {
        // total_amount = somme des lignes, calculée après la création des items
        return $this->afterCreating(function (Order $order) {
            $total = $order->items()->get()->sum(fn ($i) => $i->unit_price * $i->quantity);
            $order->update(['total_amount' => round($total, 2)]);
        });
    }
}
