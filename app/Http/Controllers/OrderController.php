<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->enum('status', OrderStatus::class);

        $orders = Order::query()
            ->with('shop')
            ->when($status, fn(Builder $query) => $query->where('status', $status))
            ->latest('ordered_at')
            ->paginate(25)->withQueryString();


        return view('orders.index', compact('orders'));
    }
}
