<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController
{
    public function index(Request $request)
{
    $query = Product::with('category');

    if ($request->has('category')) {
        $slug = $request->input('category');
        $query->whereHas('category', function ($q) use ($slug) {
            $q->where('slug', $slug);
        });
    }

    $perPage = min((int) $request->input('per_page', 12), 100);
    $products = $query->orderBy('id')->paginate($perPage);

    $products->getCollection()->transform(fn ($p) => [
        'id' => $p->id,
        'name' => $p->name,
        'category' => $p->category->name,
        'specs' => $p->specs,
        'price' => $p->price,
        'stock' => $p->stock,
        'sold' => $p->sold,
        'image' => $p->image,
    ]);

    return response()->json($products);
}

    public function categories()
    {
        return response()->json(Category::all());
    }

    public function store(ProductRequest $request)
    {
        $product = Product::create($request->validated());

        return response()->json(['message' => 'Товар успешно создан', 'product' => $product], 201);
    }

    public function update(ProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update($request->validated());

        return response()->json(['message' => 'Товар обновлён', 'product' => $product]);
    }

    public function destroy(Request $request, $id)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Доступ запрещен. Вы не администратор.'], 403);
        }

        Product::findOrFail($id)->delete();

        return response()->json(['message' => 'Товар удалён']);
    }
}