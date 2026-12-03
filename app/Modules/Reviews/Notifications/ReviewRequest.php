<?php

namespace App\Modules\Reviews\Notifications;

use App\Modules\Orders\Models\Order;
use App\Modules\Reviews\Services\ReviewInvite;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** 1.0.28: cererea de recenzie trimisă clientului din panou (comanda), cu linkul paginii de recenzie. */
class ReviewRequest extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $orderId) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $order = Order::findOrFail($this->orderId);

        return (new MailMessage)
            ->subject('Cum vi se par ochelarii? Lăsați-ne o recenzie')
            ->greeting('Bună ziua,')
            ->line("Vă mulțumim pentru comanda {$order->number}! Sperăm că sunteți mulțumit de ochelari.")
            ->line('Ne-ar ajuta mult să ne spuneți părerea: durează un minut, iar recenzia îi ajută pe alți clienți să aleagă.')
            ->action('Lasă o recenzie', app(ReviewInvite::class)->link($order))
            ->line('Recenzia apare pe site cu prenumele și inițiala numelui, după ce o citim. Dacă ceva nu a fost în regulă, răspundeți la acest email și vă ajutăm.')
            ->salutation('Echipa Optoplus');
    }
}
