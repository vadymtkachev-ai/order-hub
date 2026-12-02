<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Shop;
use App\Enums\ShopStatus;
use App\Http\Requests\ShopRequest;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->enum('status', ShopStatus::class);

        $shops = Shop::query()
            ->withCount('orders')
            ->when($status, fn(Builder $query) => $query->where('status', $status))
            ->get();

        return view('shops.index', compact('shops', 'status'));
    }

    public function create(): View
    {
        return view('shops.create', ['shop' => new Shop()]);
    }

    public function store(ShopRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Shop::create($validated);

        return redirect()->route('shops.index')->with('success', 'Shop created!');
    }

    public function edit(Shop $shop): View
    {
        return view('shops.edit', compact('shop'));
    }

    public function update(ShopRequest $request, Shop $shop): RedirectResponse
    {
        $validated = $request->validated();

        $shop->update($validated);

        return redirect()->route('shops.index')->with('success', 'Shop updated!');
    }

    public function destroy(Shop $shop): RedirectResponse
    {
        $shop->delete();

        return redirect()->route('shops.index')->with('success', 'Shop has been deleted!');
    }
}
