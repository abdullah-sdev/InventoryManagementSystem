<?php

use App\Models\PurchaseOrder;
use App\Models\SalesOrder;

test('every admin screen renders', function (): void {
    $product = makeProduct();
    $category = $product->category;
    $supplier = $product->supplier;
    $stock = $product->stock;

    $purchaseOrder = PurchaseOrder::create([
        'supplier_id' => $supplier->id,
        'status' => 'pending',
        'date' => '2026-12-04',
    ]);
    $purchaseOrder->items()->create([
        'product_id' => $product->id,
        'quantity' => 2,
        'unit_price' => 5,
    ]);

    $salesOrder = SalesOrder::create([
        'customer_name' => 'Jane Doe',
        'status' => 'pending',
        'date' => '2026-12-04',
    ]);
    $salesOrder->items()->create([
        'product_id' => $product->id,
        'quantity' => 2,
        'price' => 5,
    ]);

    $urls = [
        route('admin.categories.index'),
        route('admin.categories.create'),
        route('admin.categories.edit', $category),
        route('admin.suppliers.index'),
        route('admin.suppliers.create'),
        route('admin.suppliers.show', $supplier),
        route('admin.suppliers.edit', $supplier),
        route('admin.products.index'),
        route('admin.products.create'),
        route('admin.products.show', $product),
        route('admin.products.edit', $product),
        route('admin.stocks.index'),
        route('admin.stocks.create'),
        route('admin.stocks.show', $stock),
        route('admin.stocks.edit', $stock),
        route('admin.purchaseorders.index'),
        route('admin.purchaseorders.create'),
        route('admin.purchaseorders.show', $purchaseOrder),
        route('admin.purchaseorders.edit', $purchaseOrder),
        route('admin.salesorders.index'),
        route('admin.salesorders.create'),
        route('admin.salesorders.show', $salesOrder),
        route('admin.salesorders.edit', $salesOrder),
        route('admin.reports.index'),
    ];

    $this->actingAs(adminUser());

    foreach ($urls as $url) {
        $this->get($url)->assertOk();
    }
});
