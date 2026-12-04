<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\Stock;
use App\Models\Supplier;
use Database\Seeders\DemoDataSeeder;

test('the demo data seeder creates a consistent dataset', function (): void {
    $this->seed(DemoDataSeeder::class);

    expect(Category::count())->toBe(6)
        ->and(Supplier::count())->toBe(6)
        ->and(Product::count())->toBe(25)
        ->and(Stock::count())->toBe(25)
        ->and(PurchaseOrder::count())->toBe(10)
        ->and(SalesOrder::count())->toBe(12)
        ->and(Stock::where('quantity', '<', 0)->count())->toBe(0)
        ->and(Stock::whereColumn('quantity', '<=', 'minimum_quantity')->count())->toBe(4);

    $badTotals = SalesOrder::with('items')->get()
        ->filter(fn (SalesOrder $order) => (float) $order->total !== round($order->items->sum(fn ($item) => $item->quantity * $item->price), 2))
        ->count();

    expect($badTotals)->toBe(0);

    $this->seed(DemoDataSeeder::class);

    expect(Product::count())->toBe(25);
});
