<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Enums\RegistrationStatus;
use App\Models\Vehicle;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
use LogicException;

class AccountActivationNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly int $vehicleId,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $vehicle = Vehicle::query()->find($this->vehicleId);

        if (! $vehicle
            || $vehicle->registration_status !== RegistrationStatus::Approved
            || ! filled($vehicle->qr_code_reference)
        ) {
            throw new LogicException('The approval QR code is not available for this vehicle.');
        }

        $mime = 'image/png';
        $extension = 'png';

        try {
            if (! extension_loaded('gd')) {
                throw new LogicException('GD is unavailable.');
            }

            $result = new Builder(
                writer: new PngWriter(),
                data: $vehicle->qr_code_reference,
                encoding: new Encoding('UTF-8'),
                errorCorrectionLevel: ErrorCorrectionLevel::High,
                size: 360,
                margin: 12,
            );
            $qrData = $result->build()->getString();
        } catch (\Throwable) {
            $result = new Builder(
                writer: new SvgWriter(),
                data: $vehicle->qr_code_reference,
                encoding: new Encoding('UTF-8'),
                errorCorrectionLevel: ErrorCorrectionLevel::High,
                size: 360,
                margin: 12,
            );
            $qrData = $result->build()->getString();
            $mime = 'image/svg+xml';
            $extension = 'svg';
        }

        return (new MailMessage)
            ->subject('TsekQR account and vehicle approved')
            ->greeting('Hello '.$notifiable->first_name.'!')
            ->line('Your TsekQR account and '.$vehicle->plate_number.' vehicle registration have been approved.')
            ->line('Your vehicle QR code is attached to this email.')
            ->action('Open TsekQR', route('login'))
            ->line('You can now sign in to view or download your vehicle QR code.')
            ->line('If you did not submit this application, you may ignore this email.')
            ->attachData($qrData, 'vehicle-'.$vehicle->plate_number.'-qr.'.$extension, [
                'mime' => $mime,
            ]);
    }

    public function toArray(object $notifiable): array
    {
        return [];
    }
}
