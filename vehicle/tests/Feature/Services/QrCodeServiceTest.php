<?php

use App\Enums\RegistrationStatus;
use App\Models\Vehicle;
use App\Services\QrCodeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;

uses(RefreshDatabase::class);

function makeQrVehicle(RegistrationStatus $status): Vehicle
{
    return Vehicle::create([
        'plate_number' => fake()->unique()->bothify('???-####'),
        'vehicle_type' => 'Sedan',
        'make' => 'Toyota',
        'model' => 'Vios',
        'color' => 'Silver',
        'registration_status' => $status,
    ]);
}

it('issues a QR reference only once for an approved vehicle', function () {
    $vehicle = makeQrVehicle(RegistrationStatus::Approved);

    $service = app(QrCodeService::class);
    $issuedVehicle = $service->issue($vehicle);
    $sameVehicle = $service->issue($issuedVehicle);

    expect($issuedVehicle->qr_code_reference)
        ->toBeString()
        ->toHaveLength(64)
        ->and($sameVehicle->qr_code_reference)
        ->toBe($issuedVehicle->qr_code_reference);
});

it('reissues a different QR reference and can revoke it', function () {
    $vehicle = makeQrVehicle(RegistrationStatus::Approved);
    $service = app(QrCodeService::class);

    $firstToken = $service->issue($vehicle)->qr_code_reference;
    $secondToken = $service->reissue($vehicle)->qr_code_reference;

    expect($secondToken)->not->toBe($firstToken);
    expect($service->revoke($vehicle)->qr_code_reference)->toBeNull();
});

it('refuses to issue a QR reference for an unapproved vehicle', function () {
    $vehicle = makeQrVehicle(RegistrationStatus::Pending);

    expect(fn () => app(QrCodeService::class)->issue($vehicle))
        ->toThrow(LogicException::class);
});
