<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VehicleRegistrationExpiryReminder extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $plateNumber,
        public string $expiryDate,
        public int $daysRemaining,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Vehicle registration expiry reminder')
            ->greeting('Hello ' . ($notifiable->name ?? 'Vehicle Owner') . ',')
            ->line("The registration for vehicle {$this->plateNumber} expires on {$this->expiryDate}.")
            ->line("There {$this->daysRemaining} day(s) remain. Please renew the OR/CR and campus registration before expiry.");
    }
}
