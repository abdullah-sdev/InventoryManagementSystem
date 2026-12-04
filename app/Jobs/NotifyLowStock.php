<?php

namespace App\Jobs;

use App\Models\Stock;
use App\Models\User;
use App\Notifications\LowStockNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class NotifyLowStock implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public function handle(): void
    {
        $stocks = Stock::with('product')
            ->whereColumn('quantity', '<=', 'minimum_quantity')
            ->get();

        $admins = User::whereHas('roles', fn ($query) => $query->where('name', 'admin'))->get();

        if ($stocks->isEmpty() || $admins->isEmpty()) {
            return;
        }

        Notification::send($admins, new LowStockNotification($stocks));
    }
}
