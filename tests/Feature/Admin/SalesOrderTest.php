<?php

use App\Models\SalesOrder;

test('sales orders can be created with items', function (): void {
    $product = makeProduct();

    $this->actingAs(adminUser())
        ->post(route('admin.salesorders.store'), [
            'customer_name' => 'Jane Doe',
            'date' => '2026-12-04',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 4, 'price' => 12.5],
            ],
        ])
        ->assertRedirect(route('admin.salesorders.index'));

    $order = SalesOrder::firstOrFail();

    expect($order->customer_name)->toBe('Jane Doe')
        ->and($order->items)->toHaveCount(1);
});

test('fulfilling a sales order reduces stock and records a movement', function (): void {
    $product = makeProduct();
    $order = SalesOrder::create([
        'customer_name' => 'Jane Doe',
        'status' => 'pending',
        'date' => '2026-12-04',
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 4,
        'price' => 12.5,
    ]);

    $this->actingAs(adminUser())
        ->post(route('admin.salesorders.fulfill', $order))
        ->assertSessionHas('success');

    expect($order->fresh()->status)->toBe('delivered')
        ->and($product->stock->fresh()->quantity)->toBe(6);

    $this->assertDatabaseHas('stock_movements', [
        'product_id' => $product->id,
        'type' => 'out',
        'quantity' => 4,
        'reason' => 'Sales Order #'.$order->id,
    ]);
});

test('a sales order cannot be fulfilled without enough stock', function (): void {
    $product = makeProduct();
    $order = SalesOrder::create([
        'customer_name' => 'Jane Doe',
        'status' => 'pending',
        'date' => '2026-12-04',
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 50,
        'price' => 12.5,
    ]);

    $this->actingAs(adminUser())
        ->post(route('admin.salesorders.fulfill', $order))
        ->assertSessionHasErrors('stock');

    expect($order->fresh()->status)->toBe('pending')
        ->and($product->stock->fresh()->quantity)->toBe(10);
});

test('sales orders can be viewed and updated', function (): void {
    $product = makeProduct();
    $order = SalesOrder::create([
        'customer_name' => 'Jane Doe',
        'status' => 'pending',
        'date' => '2026-12-04',
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 4,
        'price' => 12.5,
    ]);

    $this->actingAs(adminUser())
        ->get(route('admin.salesorders.show', $order))
        ->assertOk()
        ->assertSee('Jane Doe')
        ->assertSee('Mark as Delivered');

    $this->actingAs(adminUser())
        ->put(route('admin.salesorders.update', $order), [
            'customer_name' => 'John Doe',
            'date' => '2026-12-05',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2, 'price' => 10],
            ],
        ])
        ->assertRedirect(route('admin.salesorders.index'));

    expect($order->fresh()->customer_name)->toBe('John Doe')
        ->and($order->items()->first()->quantity)->toBe(2);
});

test('pending sales orders can be deleted', function (): void {
    $product = makeProduct();
    $order = SalesOrder::create([
        'customer_name' => 'Jane Doe',
        'status' => 'pending',
        'date' => '2026-12-04',
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 4,
        'price' => 12.5,
    ]);

    $this->actingAs(adminUser())
        ->delete(route('admin.salesorders.destroy', $order))
        ->assertRedirect(route('admin.salesorders.index'));

    expect(SalesOrder::find($order->id))->toBeNull();
});

test('delivered sales orders cannot be edited', function (): void {
    $product = makeProduct();
    $order = SalesOrder::create([
        'customer_name' => 'Jane Doe',
        'status' => 'delivered',
        'date' => '2026-12-04',
    ]);

    $this->actingAs(adminUser())
        ->get(route('admin.salesorders.edit', $order))
        ->assertRedirect(route('admin.salesorders.index'));
});
