<?php

use App\Models\Product;
use App\Models\PurchaseOrder;
use App\Models\SalesOrder;
use App\Models\Stock;
use App\Models\Supplier;
use App\Models\User;
use Spatie\Permission\Models\Role;

test('the dashboard shows inventory statistics and low stock', function (): void {
    $product = makeProduct(['name' => 'Widget']);
    $product->stock->update(['quantity' => 2, 'minimum_quantity' => 5]);

    $this->actingAs(adminUser())
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('Inventory Value')
        ->assertSee('Low Stock Alerts')
        ->assertSee('Widget');
});

test('unverified users are sent to the verification notice', function (): void {
    $user = User::factory()->unverified()->create();
    $user->syncRoles(Role::findOrCreate('admin', 'web'));

    $this->actingAs($user)
        ->get('/admin/products')
        ->assertRedirect(route('verification.notice'));

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertRedirect(route('verification.notice'));
});

test('products can be searched by name or SKU', function (): void {
    makeProduct(['name' => 'Alpha Product', 'SKU' => 'ALPHA-1']);
    makeProduct(['name' => 'Beta Product', 'SKU' => 'BETA-1']);

    $this->actingAs(adminUser())
        ->get(route('admin.products.index', ['q' => 'ALPHA-1']))
        ->assertOk()
        ->assertSee('Alpha Product')
        ->assertDontSee('Beta Product');
});

test('product lists are paginated', function (): void {
    foreach (range(1, 11) as $index) {
        makeProduct(['name' => 'Product '.$index, 'SKU' => 'SKU-'.$index]);
    }

    $products = $this->actingAs(adminUser())
        ->get(route('admin.products.index'))
        ->viewData('products');

    expect($products->total())->toBe(11)
        ->and($products->count())->toBe(10);
});

test('stock can be filtered to low stock only', function (): void {
    $low = makeProduct(['name' => 'Low Product']);
    $low->stock->update(['quantity' => 1, 'minimum_quantity' => 5]);

    $healthy = makeProduct(['name' => 'Healthy Product']);
    $healthy->stock->update(['quantity' => 20, 'minimum_quantity' => 5]);

    $stocks = $this->actingAs(adminUser())
        ->get(route('admin.stocks.index', ['low' => 1]))
        ->viewData('stocks');

    expect($stocks->pluck('product_id')->all())->toBe([$low->id]);
});

test('stock can be searched by product name', function (): void {
    $alpha = makeProduct(['name' => 'Alpha Stock']);
    makeProduct(['name' => 'Beta Stock']);

    $stocks = $this->actingAs(adminUser())
        ->get(route('admin.stocks.index', ['q' => 'Alpha']))
        ->viewData('stocks');

    expect($stocks->pluck('product_id')->all())->toBe([$alpha->id]);
});

test('purchase orders can be filtered by status', function (): void {
    $product = makeProduct();

    $pending = PurchaseOrder::create([
        'supplier_id' => $product->supplier_id,
        'status' => 'pending',
        'date' => '2026-12-04',
    ]);

    $received = PurchaseOrder::create([
        'supplier_id' => $product->supplier_id,
        'status' => 'received',
        'date' => '2026-12-04',
    ]);

    $orders = $this->actingAs(adminUser())
        ->get(route('admin.purchaseorders.index', ['status' => 'received']))
        ->viewData('orders');

    expect($orders->pluck('id')->all())->toBe([$received->id]);
});

test('product creation accepts a minimum stock level', function (): void {
    $product = makeProduct();
    $category = $product->category;
    $supplier = $product->supplier;

    $this->actingAs(adminUser())
        ->post(route('admin.products.store'), [
            'name' => 'Tea',
            'SKU' => 'TEA-1',
            'price' => 5,
            'category_id' => $category->id,
            'supplier_id' => $supplier->id,
            'minimum_quantity' => 2,
        ])
        ->assertRedirect(route('admin.products.index'));

    $created = Product::where('SKU', 'TEA-1')->firstOrFail();

    expect($created->stock->minimum_quantity)->toBe(2);
});

test('order totals are stored when created and updated', function (): void {
    $product = makeProduct();

    $this->actingAs(adminUser())
        ->post(route('admin.purchaseorders.store'), [
            'supplier_id' => $product->supplier_id,
            'date' => '2026-12-04',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 5, 'unit_price' => 8],
            ],
        ]);

    $purchaseOrder = PurchaseOrder::firstOrFail();
    expect((float) $purchaseOrder->total)->toBe(40.0);

    $this->actingAs(adminUser())
        ->put(route('admin.purchaseorders.update', $purchaseOrder), [
            'supplier_id' => $product->supplier_id,
            'date' => '2026-12-05',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 2, 'unit_price' => 9],
            ],
        ]);

    expect((float) $purchaseOrder->fresh()->total)->toBe(18.0);

    $this->actingAs(adminUser())
        ->post(route('admin.salesorders.store'), [
            'customer_name' => 'Jane Doe',
            'date' => '2026-12-04',
            'items' => [
                ['product_id' => $product->id, 'quantity' => 3, 'price' => 12.5],
            ],
        ]);

    expect((float) SalesOrder::firstOrFail()->total)->toBe(37.5);
});

test('stock with quantity or history cannot be deleted', function (): void {
    $product = makeProduct();
    $stock = $product->stock;

    $this->actingAs(adminUser())
        ->delete(route('admin.stocks.destroy', $stock))
        ->assertSessionHas('error');

    expect(Stock::find($stock->id))->not->toBeNull();

    $stock->update(['quantity' => 0]);

    $this->actingAs(adminUser())
        ->delete(route('admin.stocks.destroy', $stock))
        ->assertRedirect(route('admin.stocks.index'));

    expect(Stock::find($stock->id))->toBeNull();
});

test('stock movements record the acting user', function (): void {
    $product = makeProduct();
    $admin = adminUser();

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

    $this->actingAs($admin)
        ->post(route('admin.purchaseorders.receive', $order));

    $this->assertDatabaseHas('stock_movements', [
        'product_id' => $product->id,
        'user_id' => $admin->id,
        'type' => 'in',
    ]);
});

test('reports can filter orders by date range', function (): void {
    $product = makeProduct();
    $supplierA = Supplier::create(['name' => 'Supplier A', 'contact_info' => 'a']);
    $supplierB = Supplier::create(['name' => 'Supplier B', 'contact_info' => 'b']);

    $early = PurchaseOrder::create([
        'supplier_id' => $supplierA->id,
        'status' => 'pending',
        'date' => '2026-01-15',
    ]);

    $late = PurchaseOrder::create([
        'supplier_id' => $supplierB->id,
        'status' => 'pending',
        'date' => '2026-06-15',
    ]);

    $orders = $this->actingAs(adminUser())
        ->get(route('admin.reports.index', ['from' => '2026-05-01', 'to' => '2026-06-30']))
        ->viewData('purchaseOrders');

    expect($orders->pluck('id')->all())->toBe([$late->id])
        ->and($orders->pluck('id')->all())->not->toContain($early->id);
});

test('a product cannot have two stock rows', function (): void {
    $product = makeProduct();

    $this->actingAs(adminUser())
        ->post(route('admin.stocks.store'), [
            'product_id' => $product->id,
            'quantity' => 1,
            'minimum_quantity' => 1,
        ])
        ->assertSessionHasErrors('product_id');
});
