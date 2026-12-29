<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->limit(5)
            ->get();

        $latestProducts = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->latest()
            ->limit(4)
            ->get();

        $bestSellerProducts = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->orderByDesc('sold_count')
            ->latest()
            ->limit(4)
            ->get();

        return view('home', compact('categories', 'latestProducts', 'bestSellerProducts'));
    }
}
