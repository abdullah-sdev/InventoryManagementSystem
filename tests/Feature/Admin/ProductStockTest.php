<?php

use App\Models\Product;
use App\Models\PurchaseItem;
use App\Models\PurchaseOrder;
use App\Models\Stock;

test('products can be created with an initial stock row', function (): void {
    $product = makeProduct();
    $category = $product->category;
    $supplier = $product->supplier;

    $this->actingAs(adminUser())
        ->post(route('admin.products.store'), [
            'name' => 'Coffee',
            'SKU' => 'COF-1',
            'price' => 12.5,
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
        ])
        ->assertRedirect(route('admin.products.index'));

    $created = Product::where('SKU', 'COF-1')->firstOrFail();

    expect($created->stock)->not->toBeNull()
        ->and($created->stock->quantity)->toBe(0)
        ->and($created->stock->minimum_quantity)->toBe(5);
});

test('product validation rejects invalid input', function (): void {
    $product = makeProduct();

    $this->actingAs(adminUser())
        ->post(route('admin.products.store'), [
            'name' => '',
            'SKU' => $product->SKU,
            'price' => -1,
            'category_id' => 999999,
            'supplier_id' => 999999,
        ])
        ->assertSessionHasErrors(['name', 'SKU', 'price', 'category_id', 'supplier_id']);
});

test('products can be updated', function (): void {
    $product = makeProduct();

    $this->actingAs(adminUser())
        ->put(route('admin.products.update', $product), [
            'name' => 'Updated Product',
            'SKU' => $product->SKU,
            'price' => 99,
            'category_id' => $product->category_id,
            'supplier_id' => $product->supplier_id,
        ])
        ->assertRedirect(route('admin.products.index'));

    expect($product->fresh()->name)->toBe('Updated Product')
        ->and($product->fresh()->price)->toBe(99.0);
});

test('products can be viewed with their stock', function (): void {
    $product = makeProduct();

    $this->actingAs(adminUser())
        ->get(route('admin.products.show', $product))
        ->assertOk()
        ->assertSee($product->name)
        ->assertSee('10');
});

test('deleting a product removes its stock row', function (): void {
    $product = makeProduct();

    $this->actingAs(adminUser())
        ->delete(route('admin.products.destroy', $product))
        ->assertRedirect(route('admin.products.index'));

    expect($product->fresh())->toBeNull()
        ->and(Stock::where('product_id', $product->id)->exists())->toBeFalse();
});

test('a product used in an order cannot be deleted', function (): void {
    $product = makeProduct();
    $order = PurchaseOrder::create([
        'supplier_id' => $product->supplier_id,
        'status' => 'pending',
        'date' => '2026-12-04',
    ]);
    PurchaseItem::create([
        'purchase_order_id' => $order->id,
        'product_id' => $product->id,
        'quantity' => 1,
        'unit_price' => 10,
    ]);

    $this->actingAs(adminUser())
        ->delete(route('admin.products.destroy', $product))
        ->assertSessionHas('error');

    expect($product->fresh())->not->toBeNull();
});

test('stock quantities can be adjusted and movements are recorded', function (): void {
    $product = makeProduct();
    $stock = $product->stock;

    $this->actingAs(adminUser())
        ->put(route('admin.stocks.update', $stock), [
            'quantity' => 3,
            'minimum_quantity' => 5,
        ])
        ->assertRedirect(route('admin.stocks.index'));

    expect($stock->fresh()->quantity)->toBe(3);

    $this->assertDatabaseHas('stock_movements', [
        'product_id' => $product->id,
        'type' => 'out',
        'quantity' => 7,
        'reason' => 'Stock adjustment',
    ]);
});

test('stock records can be viewed with movement history', function (): void {
    $product = makeProduct();
    $stock = $product->stock;

    $this->actingAs(adminUser())
        ->get(route('admin.stocks.show', $stock))
        ->assertOk()
        ->assertSee($product->name)
        ->assertSee('Movement History');
});
