<?php

namespace App\Notifications;

use App\Models\Stock;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Collection;

class LowStockNotification extends Notification
{
    use Queueable;

    /**
     * @param  Collection<int, Stock>  $stocks
     */
    public function __construct(public readonly Collection $stocks) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Low stock alert')
            ->line('The following products are at or below their minimum stock level:');

        foreach ($this->stocks as $stock) {
            $mail->line(sprintf(
                '%s (SKU %s) — %d left, minimum %d',
                $stock->product->name,
                $stock->product->SKU,
                $stock->quantity,
                $stock->minimum_quantity
            ));
        }

        return $mail
            ->action('View stock', url('/admin/stocks'))
            ->line('This is an automatic notification.');
    }
}
