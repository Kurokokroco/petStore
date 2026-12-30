<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'products' => Product::query()->count(),
            'categories' => Category::query()->count(),
            'customers' => User::query()->where('is_admin', false)->count(),
            'orders' => Order::query()->count(),
            'revenue' => Order::query()
                ->whereIn('status', ['completed', 'delivered'])
                ->sum('total_amount'),
        ];

        $recentOrders = Order::query()
            ->with('user')
            ->latest()
            ->limit(8)
            ->get();

        $sales = collect(range(6, 0))
            ->map(function (int $daysAgo): array {
                $date = Carbon::today()->subDays($daysAgo);

                return [
                    'label' => $date->format('d M'),
                    'total' => (float) Order::query()
                        ->whereDate('created_at', $date)
                        ->whereIn('status', ['completed', 'delivered'])
                        ->sum('total_amount'),
                ];
            });

        return view('admin.dashboard', compact('stats', 'recentOrders', 'sales'));
    }
}
