<?php

use App\Jobs\NotifyLowStock;
use App\Models\Stock;
use App\Notifications\LowStockNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;

test('stock update queues a low stock check', function (): void {
    $product = makeProduct();

    Queue::fake();

    $this->actingAs(adminUser())
        ->put(route('admin.stocks.update', $product->stock), [
            'quantity' => 2,
            'minimum_quantity' => 5,
        ])
        ->assertRedirect(route('admin.stocks.index'));

    Queue::assertPushed(NotifyLowStock::class);
});

test('low stock job notifies admins of products at or below minimum', function (): void {
    $admin = adminUser();
    $product = makeProduct(['name' => 'Running Low']);
    Stock::where('product_id', $product->id)->update(['quantity' => 5]);

    Notification::fake();

    (new NotifyLowStock)->handle();

    Notification::assertSentTo(
        $admin,
        LowStockNotification::class,
        fn (LowStockNotification $notification): bool => $notification->stocks->pluck('product_id')->contains($product->id)
    );
});

test('low stock job sends nothing when all stock is above minimum', function (): void {
    makeProduct();

    Notification::fake();

    (new NotifyLowStock)->handle();

    Notification::assertNothingSent();
});
