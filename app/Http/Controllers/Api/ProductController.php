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
        $query = Product::query();

        if ($request->has('category')) {
            $slug = $request->input('category');
            $query->whereHas('category', function ($q) use ($slug) {
                $q->where('slug', $slug);
            });
        }

        return response()->json($query->paginate(12));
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