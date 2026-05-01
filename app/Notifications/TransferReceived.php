<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TransferReceived extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public array $payload)
    {
        $this->onQueue('emails');
    }

    public function via(): array
    {
        return ['database', 'mail', 'broadcast'];
    }

    public function toArray(): array
    {
        return $this->payload;
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject('Transfer received')
            ->greeting("Hello {$notifiable->name},")
            ->line("You received {$this->payload['amount']} from {$this->payload['sender']}.");
    }

    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        return new BroadcastMessage($this->payload);
    }
}
