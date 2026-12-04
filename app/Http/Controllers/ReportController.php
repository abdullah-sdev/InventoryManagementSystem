<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\Stock;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        $from = $validated['from'] ?? null;
        $to = $validated['to'] ?? null;

        $allStocks = Stock::with('product')->get();
        $lowStock = $allStocks->filter(fn (Stock $stock) => $stock->quantity <= $stock->minimum_quantity);
        $inventoryValue = $allStocks->sum(fn (Stock $stock) => $stock->quantity * ($stock->product?->price ?? 0));

        $stocks = Stock::with('product')
            ->orderBy('product_id')
            ->paginate(15)
            ->withQueryString();

        $purchaseOrders = PurchaseOrder::with('supplier')
            ->when($from, fn ($query) => $query->whereDate('date', '>=', $from))
            ->when($to, fn ($query) => $query->whereDate('date', '<=', $to))
            ->latest('date')
            ->limit(10)
            ->get();

        $salesOrders = SalesOrder::when($from, fn ($query) => $query->whereDate('date', '>=', $from))
            ->when($to, fn ($query) => $query->whereDate('date', '<=', $to))
            ->latest('date')
            ->limit(10)
            ->get();

        $stockCount = $allStocks->count();

        return view('reports.index', compact(
            'stocks',
            'lowStock',
            'inventoryValue',
            'stockCount',
            'purchaseOrders',
            'salesOrders',
            'from',
            'to',
        ));
    }
}
