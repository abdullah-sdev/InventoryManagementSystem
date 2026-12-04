<?php

test('the reports page shows inventory and low stock alerts', function (): void {
    $product = makeProduct(['name' => 'Low Stock Product']);
    $product->stock->update(['quantity' => 2, 'minimum_quantity' => 5]);

    $this->actingAs(adminUser())
        ->get(route('admin.reports.index'))
        ->assertOk()
        ->assertSee('Low Stock Alerts')
        ->assertSee('Low Stock Product')
        ->assertSee('Inventory Value');
});
