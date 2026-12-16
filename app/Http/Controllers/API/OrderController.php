<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        // Eager loading : evite le probleme N+1
        $orders = Order::with('client', 'items.product')->latest()->paginate(10);

        return OrderResource::collection($orders);
    }

    public function store(StoreOrderRequest $request)
    {
        $data = $request->validated();

        $order = DB::transaction(function () use ($data) {
            $order = Order::create([
                'client_id' => $data['client_id'],
                'total_amount' => 0,
                'status' => 'pending',
            ]);

            $total = 0;

            foreach ($data['items'] as $item) {
                // Verrou pour eviter deux ventes simultanees du meme stock
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "Stock insuffisant pour le produit {$product->id}.",
                    ]);
                }

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                ]);

                $product->decrement('stock', $item['quantity']);
                $total += $product->price * $item['quantity'];
            }

            $order->update(['total_amount' => round($total, 2)]);

            return $order;
        });

        return response()->json([
            'message' => 'Order created successfully',
            'data' => new OrderResource($order->load('client', 'items.product')),
        ], 201);
    }

    public function show(Order $order)
    {
        return new OrderResource($order->load('client', 'items.product'));
    }

    public function update(UpdateOrderRequest $request, Order $order)
    {
        $order->update($request->validated());

        return new OrderResource($order->load('client', 'items.product'));
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return response()->noContent();
    }
}
