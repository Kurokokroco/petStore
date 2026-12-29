<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductIndexRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class CategoryController extends Controller
{
    public function show(Category $category, ProductIndexRequest $request): View
    {
        abort_unless($category->is_active, 404);

        $filters = $request->validated();
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['name', 'slug']);
        $products = Product::query()
            ->catalog($filters)
            ->whereBelongsTo($category)
            ->paginate(12)
            ->withQueryString();

        return view('categories.show', compact('categories', 'category', 'filters', 'products'));
    }
}
