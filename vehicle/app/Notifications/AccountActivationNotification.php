<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class AccountActivationNotification extends Notification
{
    use Queueable;

    public function via(object $notifiable): array
    {
        // Existing active owners do not need another activation email when
        // they register an additional vehicle.
        return $notifiable->account_status?->value === 'active' ? [] : ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $activationUrl = URL::temporarySignedRoute(
            'account.activate',
            now()->addHours(24),
            ['user' => $notifiable->id],
        );

        return (new MailMessage)
            ->subject('Activate your TsekQR account')
            ->greeting('Hello '.$notifiable->first_name.'!')
            ->line('Your vehicle registration application has been approved.')
            ->line('Click the button below to activate your account.')
            ->action('Activate Account', $activationUrl)
            ->line('This activation link expires in 24 hours.')
            ->line('If you did not submit this application, you may ignore this email.');
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}
