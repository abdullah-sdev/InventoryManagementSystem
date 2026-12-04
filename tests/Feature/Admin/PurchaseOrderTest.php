<?php

use App\Models\PurchaseOrder;

test('purchase orders can be created with items', function (): void {
    $product = makeProduct();

    $this->actingAs(adminUser())
        ->post(route('admin.purchaseorders.store'), [
            'supplier_id' => $product->supplier_id,
            'date' => '2026-12-04',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 5, 'unit_price' => 8],
            ],
        ])
        ->assertRedirect(route('admin.purchaseorders.index'));

    $order = PurchaseOrder::firstOrFail();

    expect($order->items)->toHaveCount(1)
        ->and($order->items->first()->quantity)->toBe(5);
});

test('purchase order items are validated', function (): void {
    $product = makeProduct();

    $this->actingAs(adminUser())
        ->post(route('admin.purchaseorders.store'), [
            'supplier_id' => $product->supplier_id,
            'date' => '2026-12-04',
            'items' => [
                ['product_id' => 999999, 'quantity' => 0, 'unit_price' => -1],
            ],
        ])
        ->assertSessionHasErrors([
            'items.0.product_id',
            'items.0.quantity',
            'items.0.unit_price',
        ]);
});

test('receiving a purchase order increases stock and records a movement', function (): void {
    $product = makeProduct();

    $this->actingAs(adminUser())
        ->post(route('admin.purchaseorders.store'), [
            'supplier_id' => $product->supplier_id,
            'date' => '2026-12-04',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 5, 'unit_price' => 8],
            ],
        ]);

    $order = PurchaseOrder::firstOrFail();

    $this->actingAs(adminUser())
        ->post(route('admin.purchaseorders.receive', $order))
        ->assertSessionHas('success');

    expect($order->fresh()->status)->toBe('received')
        ->and($product->stock->fresh()->quantity)->toBe(15);

    $this->assertDatabaseHas('stock_movements', [
        'product_id' => $product->id,
        'type' => 'in',
        'quantity' => 5,
        'reason' => 'Purchase Order #'.$order->id,
    ]);
});

test('receiving the same purchase order twice does not double the stock', function (): void {
    $product = makeProduct();
    $order = PurchaseOrder::create([
        'supplier_id' => $product->supplier_id,
        'status' => 'received',
        'date' => '2026-12-04',
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 5,
        'unit_price' => 8,
    ]);

    $this->actingAs(adminUser())
        ->post(route('admin.purchaseorders.receive', $order))
        ->assertSessionHas('info');

    expect($product->stock->fresh()->quantity)->toBe(10);
});

test('purchase orders can be viewed', function (): void {
    $product = makeProduct();
    $order = PurchaseOrder::create([
        'supplier_id' => $product->supplier_id,
        'status' => 'pending',
        'date' => '2026-12-04',
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 5,
        'unit_price' => 8,
    ]);

    $this->actingAs(adminUser())
        ->get(route('admin.purchaseorders.show', $order))
        ->assertOk()
        ->assertSee($product->name)
        ->assertSee('Mark as Received');
});

test('pending purchase orders can be updated and deleted', function (): void {
    $product = makeProduct();
    $order = PurchaseOrder::create([
        'supplier_id' => $product->supplier_id,
        'status' => 'pending',
        'date' => '2026-12-04',
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 5,
        'unit_price' => 8,
    ]);

    $this->actingAs(adminUser())
        ->put(route('admin.purchaseorders.update', $order), [
            'supplier_id' => $product->supplier_id,
            'date' => '2026-12-05',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2, 'unit_price' => 9],
            ],
        ])
        ->assertRedirect(route('admin.purchaseorders.index'));

    expect($order->fresh()->date)->toBe('2026-12-05')
        ->and($order->items()->count())->toBe(1)
        ->and($order->items()->first()->quantity)->toBe(2);

    $this->actingAs(adminUser())
        ->delete(route('admin.purchaseorders.destroy', $order))
        ->assertRedirect(route('admin.purchaseorders.index'));

    expect(PurchaseOrder::find($order->id))->toBeNull();
});

test('received purchase orders cannot be edited or deleted', function (): void {
    $product = makeProduct();
    $order = PurchaseOrder::create([
        'supplier_id' => $product->supplier_id,
        'status' => 'received',
        'date' => '2026-12-04',
    ]);

    $this->actingAs(adminUser())
        ->get(route('admin.purchaseorders.edit', $order))
        ->assertRedirect(route('admin.purchaseorders.index'));

    $this->actingAs(adminUser())
        ->delete(route('admin.purchaseorders.destroy', $order))
        ->assertSessionHas('error');

    expect(PurchaseOrder::find($order->id))->not->toBeNull();
});
