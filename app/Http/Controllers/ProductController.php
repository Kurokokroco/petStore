<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductIndexRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function index(ProductIndexRequest $request): View
    {
        $filters = $request->validated();
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['name', 'slug']);

        $products = Product::query()
            ->catalog($filters)
            ->paginate(12)
            ->withQueryString();

        return view('products.index', compact('categories', 'filters', 'products'));
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load('category');

        return view('products.show', compact('product'));
    }
}
