<?php declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Shop;
use  Illuminate\Support\Facades\Gate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->enum('status', OrderStatus::class);
        $shopId = $request->integer('shop');
        $shopName = $shopId ? Shop::find($shopId)?->name : null;

        $orders = Order::query()
            ->with('shop')
            ->when($status, fn(Builder $query) => $query->where('status', $status))
            ->when($shopId, fn(Builder $query) => $query->where('shop_id', $shopId))
            ->latest('ordered_at')
            ->paginate(25)->withQueryString();

        return view('orders.index', compact('orders', 'shopName', 'status'));
    }

    public function show(Order $order): View
    {
        $order->load('shop');

        return view('orders.show', compact('order'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        Gate::authorize('update', $order);

        $validated = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
        ]);

        $order->update($validated);

        return redirect()->route('orders.show', $order)->with('success', 'Order status updated.');
    }
}
