<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class GalleryController
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('id')->get();

        $query = Product::with('category')->orderBy('id');

        if ($request->filled('category')) {
            $slug = $request->input('category');
            $query->whereHas('category', function ($q) use ($slug) {
                $q->where('slug', $slug);
            });
        }

        $products = $query->paginate(12)->withQueryString();

        return view('pages.gallery', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }
}
