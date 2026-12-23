<?php

namespace App\Http\Controllers;

use App\Enums\RegistrationStatus;
use App\Models\Vehicle;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Http\Response;

class VehicleQrCodeController extends Controller
{
    public function show(Vehicle $vehicle): Response
    {
        $user = auth()->user();

        abort_unless(
            $user?->isAdmin() || (int) $vehicle->driver_user_id === (int) $user?->getKey(),
            403
        );

        abort_unless(
            $vehicle->registration_status === RegistrationStatus::Approved
                && filled($vehicle->qr_code_reference),
            404
        );

        try {
            if (! extension_loaded('gd')) {
                throw new \LogicException('GD is unavailable.');
            }

            $result = new Builder(
                writer: new PngWriter(),
                data: $vehicle->qr_code_reference,
                encoding: new Encoding('UTF-8'),
                errorCorrectionLevel: ErrorCorrectionLevel::High,
                size: 360,
                margin: 12,
            );
            $result = $result->build();
            $extension = 'png';
        } catch (\Throwable) {
            $result = new Builder(
                writer: new SvgWriter(),
                data: $vehicle->qr_code_reference,
                encoding: new Encoding('UTF-8'),
                errorCorrectionLevel: ErrorCorrectionLevel::High,
                size: 360,
                margin: 12,
            )->build();
            $extension = 'svg';
        }

        return response($result->getString(), 200, [
            'Content-Type' => $result->getMimeType(),
            'Content-Disposition' => 'inline; filename="vehicle-'.$vehicle->plate_number.'.'.$extension.'"',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
