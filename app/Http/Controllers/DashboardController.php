<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\Stock;
use App\Models\StockMovement;

class DashboardController extends Controller
{
    public function index()
    {
        $stocks = Stock::with('product')->get();

        $inventoryValue = $stocks->sum(fn (Stock $stock) => $stock->quantity * ($stock->product?->price ?? 0));
        $lowStock = $stocks->filter(fn (Stock $stock) => $stock->quantity <= $stock->minimum_quantity);

        $pendingPurchaseOrders = PurchaseOrder::where('status', 'pending')->count();
        $pendingSalesOrders = SalesOrder::where('status', 'pending')->count();

        $recentMovements = StockMovement::with('product', 'user')->latest()->limit(8)->get();
        $recentPurchaseOrders = PurchaseOrder::with('supplier')->latest()->limit(5)->get();
        $recentSalesOrders = SalesOrder::latest()->limit(5)->get();
        $productCount = Product::count();

        return view('dashboard', compact(
            'productCount',
            'inventoryValue',
            'lowStock',
            'pendingPurchaseOrders',
            'pendingSalesOrders',
            'recentMovements',
            'recentPurchaseOrders',
            'recentSalesOrders',
        ));
    }
}
