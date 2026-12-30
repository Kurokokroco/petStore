<?php

namespace App\Http\Controllers;

use App\Http\Requests\Account\UpdateProfileRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function dashboard(): View
    {
        $user = request()->user();
        $orders = $user->orders()
            ->latest()
            ->limit(5)
            ->get();
        $orderCount = $user->orders()->count();
        $totalSpent = $user->orders()
            ->whereIn('status', ['completed', 'delivered'])
            ->sum('total_amount');

        return view('account.dashboard', compact('user', 'orders', 'orderCount', 'totalSpent'));
    }

    public function orders(): View
    {
        $orders = request()->user()
            ->orders()
            ->latest()
            ->paginate(10);

        return view('account.orders', compact('orders'));
    }

    public function order(Order $order): View
    {
        abort_unless(
            (int) $order->user_id === (int) request()->user()->id,
            404,
        );

        $order->load(['items']);

        return view('account.order-detail', compact('order'));
    }

    public function profile(): View
    {
        return view('account.profile', [
            'user' => request()->user(),
        ]);
    }

    public function updateProfile(UpdateProfileRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $user->update([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
        ]);

        return back()->with('status', 'Profil berhasil diperbarui.');
    }
}
