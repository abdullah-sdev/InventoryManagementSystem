<?php

namespace App\Http\Controllers;

use App\Jobs\NotifyLowStock;
use App\Models\Product;
use App\Models\Stock;
use App\Models\StockMovement;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('q')->trim()->value();
        $lowOnly = $request->boolean('low');

        $stocks = Stock::with('product')
            ->when($search, fn ($query) => $query->whereHas('product', fn (Builder $query) => $query->where(function (Builder $query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('SKU', 'like', "%{$search}%");
            })))
            ->when($lowOnly, fn ($query) => $query->whereColumn('quantity', '<=', 'minimum_quantity'))
            ->orderBy('product_id')
            ->paginate(10)
            ->withQueryString();

        return view('stocks.index', compact('stocks', 'search', 'lowOnly'));
    }

    public function create()
    {
        $products = Product::whereDoesntHave('stock')->get();

        return view('stocks.create')->with('products', $products);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id', 'unique:stocks,product_id'],
            'quantity' => ['required', 'integer', 'min:0'],
            'minimum_quantity' => ['required', 'integer', 'min:0'],
        ]);

        $stock = Stock::create($validated);

        if ($stock->quantity > 0) {
            StockMovement::create([
                'product_id' => $stock->product_id,
                'user_id' => auth()->id(),
                'type' => 'in',
                'quantity' => $stock->quantity,
                'reason' => 'Initial stock',
            ]);
        }

        NotifyLowStock::dispatch();

        return to_route('admin.stocks.index')->with('success', 'Stock created.');
    }

    public function show(Stock $stock)
    {
        $stock->load('product.stockMovements.user');

        return view('stocks.show')->with('stock', $stock);
    }

    public function edit(Stock $stock)
    {
        return view('stocks.edit')->with('stock', $stock);
    }

    public function update(Request $request, Stock $stock)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0'],
            'minimum_quantity' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($stock, $validated): void {
            $locked = Stock::whereKey($stock->getKey())->lockForUpdate()->firstOrFail();
            $difference = $validated['quantity'] - $locked->quantity;

            $locked->update($validated);

            if ($difference !== 0) {
                StockMovement::create([
                    'product_id' => $locked->product_id,
                    'user_id' => auth()->id(),
                    'type' => $difference > 0 ? 'in' : 'out',
                    'quantity' => abs($difference),
                    'reason' => 'Stock adjustment',
                ]);
            }
        });

        NotifyLowStock::dispatch();

        return to_route('admin.stocks.index')->with('success', 'Stock updated.');
    }

    public function destroy(Stock $stock)
    {
        if ($stock->quantity > 0 || StockMovement::where('product_id', $stock->product_id)->exists()) {
            return back()->with('error', 'Cannot delete stock that has quantity or movement history.');
        }

        $stock->delete();

        return to_route('admin.stocks.index')->with('success', 'Stock record deleted.');
    }
}
