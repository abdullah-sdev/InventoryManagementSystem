<?php

namespace App\Http\Controllers;

use App\Jobs\NotifyLowStock;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Models\Stock;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SalesOrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('q')->trim()->value();
        $status = $request->string('status')->trim()->value();

        $orders = SalesOrder::with('items')
            ->when($search, fn ($query) => $query->where('customer_name', 'like', "%{$search}%"))
            ->when(in_array($status, ['pending', 'delivered'], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('salesorders.index', compact('orders', 'search', 'status'));
    }

    public function create()
    {
        $products = Product::with('stock')->get();

        return view('salesorders.create')->with('products', $products);
    }

    public function store(Request $request)
    {
        $validated = $this->validateOrder($request);

        DB::transaction(function () use ($validated): void {
            $order = SalesOrder::create([
                'customer_name' => $validated['customer_name'],
                'status' => 'pending',
                'date' => $validated['date'],
                'total' => $this->total($validated['items']),
            ]);

            foreach ($validated['items'] as $item) {
                $order->items()->create($item);
            }
        });

        return to_route('admin.salesorders.index')->with('success', 'Sales order created.');
    }

    public function show(SalesOrder $salesOrder)
    {
        $salesOrder->load('items.product');

        return view('salesorders.show')->with('order', $salesOrder);
    }

    public function edit(SalesOrder $salesOrder)
    {
        if ($salesOrder->status === 'delivered') {
            return to_route('admin.salesorders.index')
                ->with('error', 'Delivered sales orders cannot be edited.');
        }

        $salesOrder->load('items');
        $products = Product::with('stock')->get();

        return view('salesorders.edit', compact('salesOrder', 'products'));
    }

    public function update(Request $request, SalesOrder $salesOrder)
    {
        if ($salesOrder->status === 'delivered') {
            return to_route('admin.salesorders.index')
                ->with('error', 'Delivered sales orders cannot be edited.');
        }

        $validated = $this->validateOrder($request);

        DB::transaction(function () use ($salesOrder, $validated): void {
            $salesOrder->update([
                'customer_name' => $validated['customer_name'],
                'date' => $validated['date'],
                'total' => $this->total($validated['items']),
            ]);

            $salesOrder->items()->delete();

            foreach ($validated['items'] as $item) {
                $salesOrder->items()->create($item);
            }
        });

        return to_route('admin.salesorders.index')->with('success', 'Sales order updated.');
    }

    public function destroy(SalesOrder $salesOrder)
    {
        if ($salesOrder->status === 'delivered') {
            return back()->with('error', 'Delivered sales orders cannot be deleted.');
        }

        DB::transaction(function () use ($salesOrder): void {
            $salesOrder->items()->delete();
            $salesOrder->delete();
        });

        return to_route('admin.salesorders.index')->with('success', 'Sales order deleted.');
    }

    public function fulfill(SalesOrder $salesOrder)
    {
        $result = DB::transaction(function () use ($salesOrder): string {
            $order = SalesOrder::whereKey($salesOrder->getKey())->lockForUpdate()->firstOrFail();

            if ($order->status === 'delivered') {
                return 'already';
            }

            $items = $order->items()->with('product')->get();

            $required = [];
            foreach ($items as $item) {
                $required[$item->product_id] = ($required[$item->product_id] ?? 0) + $item->quantity;
            }

            $stocks = [];
            foreach ($required as $productId => $quantity) {
                $stock = Stock::firstOrCreate(
                    ['product_id' => $productId],
                    ['quantity' => 0, 'minimum_quantity' => 5]
                );

                $stock = Stock::whereKey($stock->getKey())->lockForUpdate()->firstOrFail();

                if ($stock->quantity < $quantity) {
                    $name = $items->firstWhere('product_id', $productId)?->product?->name;

                    throw ValidationException::withMessages([
                        'stock' => 'Not enough stock for '.$name.'.',
                    ]);
                }

                $stocks[$productId] = $stock;
            }

            foreach ($items as $item) {
                $stock = $stocks[$item->product_id];
                $stock->decrement('quantity', $item->quantity);

                StockMovement::create([
                    'product_id' => $item->product_id,
                    'user_id' => auth()->id(),
                    'type' => 'out',
                    'quantity' => $item->quantity,
                    'reason' => 'Sales Order #'.$order->id,
                ]);
            }

            $order->update(['status' => 'delivered']);

            return 'delivered';
        });

        if ($result === 'delivered') {
            NotifyLowStock::dispatch();
        }

        return $result === 'delivered'
            ? back()->with('success', 'Sales order delivered. Stock updated.')
            : back()->with('info', 'Already delivered.');
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    private function total(array $items): float
    {
        return collect($items)->sum(fn (array $item) => $item['quantity'] * $item['price']);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateOrder(Request $request): array
    {
        return $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.price' => ['required', 'numeric', 'min:0'],
        ]);
    }
}
