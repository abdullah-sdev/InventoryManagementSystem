<?php

use App\Models\Category;
use App\Models\Supplier;

test('categories can be listed', function (): void {
    Category::create(['name' => 'Beverages']);

    $this->actingAs(adminUser())
        ->get(route('admin.categories.index'))
        ->assertOk()
        ->assertSee('Beverages');
});

test('categories can be created', function (): void {
    $this->actingAs(adminUser())
        ->post(route('admin.categories.store'), ['name' => 'Snacks'])
        ->assertRedirect(route('admin.categories.index'));

    expect(Category::where('name', 'Snacks')->exists())->toBeTrue();
});

test('category name is required and unique', function (): void {
    Category::create(['name' => 'Duplicate']);

    $this->actingAs(adminUser())
        ->post(route('admin.categories.store'), ['name' => ''])
        ->assertSessionHasErrors('name');

    $this->actingAs(adminUser())
        ->post(route('admin.categories.store'), ['name' => 'Duplicate'])
        ->assertSessionHasErrors('name');
});

test('categories can be updated', function (): void {
    $category = Category::create(['name' => 'Old']);

    $this->actingAs(adminUser())
        ->put(route('admin.categories.update', $category), ['name' => 'New'])
        ->assertRedirect(route('admin.categories.index'));

    expect($category->fresh()->name)->toBe('New');
});

test('categories can be deleted when unused', function (): void {
    $category = Category::create(['name' => 'Unused']);

    $this->actingAs(adminUser())
        ->delete(route('admin.categories.destroy', $category))
        ->assertRedirect(route('admin.categories.index'));

    expect($category->fresh())->toBeNull();
});

test('a category in use cannot be deleted', function (): void {
    $product = makeProduct();
    $category = $product->category;

    $this->actingAs(adminUser())
        ->delete(route('admin.categories.destroy', $category))
        ->assertSessionHas('error');

    expect($category->fresh())->not->toBeNull();
});

test('suppliers can be created and updated', function (): void {
    $this->actingAs(adminUser())
        ->post(route('admin.suppliers.store'), [
            'name' => 'Acme',
            'contact_info' => 'acme@example.com',
        ])
        ->assertRedirect(route('admin.suppliers.index'));

    $supplier = Supplier::where('name', 'Acme')->firstOrFail();

    $this->actingAs(adminUser())
        ->put(route('admin.suppliers.update', $supplier), [
            'name' => 'Acme Ltd',
            'contact_info' => 'sales@acme.test',
        ])
        ->assertRedirect(route('admin.suppliers.index'));

    expect($supplier->fresh()->name)->toBe('Acme Ltd');
});

test('suppliers can be viewed', function (): void {
    $product = makeProduct();
    $supplier = $product->supplier;

    $this->actingAs(adminUser())
        ->get(route('admin.suppliers.show', $supplier))
        ->assertOk()
        ->assertSee($supplier->name)
        ->assertSee($product->name);
});

test('a supplier in use cannot be deleted', function (): void {
    $supplier = makeProduct()->supplier;

    $this->actingAs(adminUser())
        ->delete(route('admin.suppliers.destroy', $supplier))
        ->assertSessionHas('error');

    expect($supplier->fresh())->not->toBeNull();
});
