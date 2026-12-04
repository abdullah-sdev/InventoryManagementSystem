<?php

namespace App\Http\Controllers;

use App\Jobs\NotifyLowStock;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('q')->trim()->value();
        $status = $request->string('status')->trim()->value();

        $orders = PurchaseOrder::with('supplier')
            ->when($search, fn ($query) => $query->whereHas('supplier', fn (Builder $query) => $query->where('name', 'like', "%{$search}%")))
            ->when(in_array($status, ['pending', 'received'], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('purchaseorders.index', compact('orders', 'search', 'status'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $products = Product::all();

        return view('purchaseorders.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateOrder($request);

        DB::transaction(function () use ($validated): void {
            $po = PurchaseOrder::create([
                'supplier_id' => $validated['supplier_id'],
                'status' => 'pending',
                'date' => $validated['date'],
                'total' => $this->total($validated['items']),
            ]);

            foreach ($validated['items'] as $item) {
                $po->items()->create($item);
            }
        });

        return to_route('admin.purchaseorders.index')->with('success', 'Purchase order created.');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load('supplier', 'items.product');

        return view('purchaseorders.show')->with('order', $purchaseOrder);
    }

    public function edit(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status === 'received') {
            return to_route('admin.purchaseorders.index')
                ->with('error', 'Received purchase orders cannot be edited.');
        }

        $purchaseOrder->load('items');
        $suppliers = Supplier::all();
        $products = Product::all();

        return view('purchaseorders.edit', compact('purchaseOrder', 'suppliers', 'products'));
    }

    public function update(Request $request, PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status === 'received') {
            return to_route('admin.purchaseorders.index')
                ->with('error', 'Received purchase orders cannot be edited.');
        }

        $validated = $this->validateOrder($request);

        DB::transaction(function () use ($purchaseOrder, $validated): void {
            $purchaseOrder->update([
                'supplier_id' => $validated['supplier_id'],
                'date' => $validated['date'],
                'total' => $this->total($validated['items']),
            ]);

            $purchaseOrder->items()->delete();

            foreach ($validated['items'] as $item) {
                $purchaseOrder->items()->create($item);
            }
        });

        return to_route('admin.purchaseorders.index')->with('success', 'Purchase order updated.');
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        if ($purchaseOrder->status === 'received') {
            return back()->with('error', 'Received purchase orders cannot be deleted.');
        }

        DB::transaction(function () use ($purchaseOrder): void {
            $purchaseOrder->items()->delete();
            $purchaseOrder->delete();
        });

        return to_route('admin.purchaseorders.index')->with('success', 'Purchase order deleted.');
    }

    public function markAsReceived(PurchaseOrder $purchaseOrder)
    {
        $received = DB::transaction(function () use ($purchaseOrder): bool {
            $order = PurchaseOrder::whereKey($purchaseOrder->getKey())->lockForUpdate()->firstOrFail();

            if ($order->status === 'received') {
                return false;
            }

            $order->update(['status' => 'received']);

            foreach ($order->items as $item) {
                $stock = Stock::firstOrCreate(
                    ['product_id' => $item->product_id],
                    ['quantity' => 0, 'minimum_quantity' => 5]
                );

                $stock = Stock::whereKey($stock->getKey())->lockForUpdate()->firstOrFail();
                $stock->increment('quantity', $item->quantity);

                StockMovement::create([
                    'product_id' => $item->product_id,
                    'user_id' => auth()->id(),
                    'type' => 'in',
                    'quantity' => $item->quantity,
                    'reason' => 'Purchase Order #'.$order->id,
                ]);
            }

            return true;
        });

        if ($received) {
            NotifyLowStock::dispatch();
        }

        return $received
            ? back()->with('success', 'Purchase order marked as received. Stock updated.')
            : back()->with('info', 'Already received.');
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     */
    private function total(array $items): float
    {
        return collect($items)->sum(fn (array $item) => $item['quantity'] * $item['unit_price']);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateOrder(Request $request): array
    {
        return $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'date' => ['required', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);
    }
}
