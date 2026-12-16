<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // Liste blanche : on ne passe jamais une colonne arbitraire a orderBy
        $sort = $request->query('sort');
        $sort = in_array($sort, ['name', 'price', 'stock', 'created_at'], true) ? $sort : 'name';
        $perPage = max(1, min($request->integer('per_page', 15), 100));

        $products = Product::with('category')
            ->search($request->query('q'))
            ->orderBy($sort)
            ->paginate($perPage)
            ->withQueryString();

        return ProductResource::collection($products);
    }

    public function store(StoreProductRequest $request)
    {
        $product = Product::create($request->validated());

        return new ProductResource($product);
    }

    public function show(Product $product)
    {
        $product->load('category');

        return new ProductResource($product);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());

        return new ProductResource($product);
    }

    public function destroy(Product $product)
    {
        if ($product->orderItems()->exists()) {
            return response()->json(['message' => 'Produit present dans une commande.'], 409);
        }

        $product->delete();

        return response()->noContent();
    }
}
