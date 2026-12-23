<?php

namespace App\Console\Commands;

use App\Enums\RegistrationStatus;
use App\Enums\VehicleStatus;
use App\Models\Vehicle;
use App\Notifications\VehicleRegistrationExpiryReminder;
use App\Services\VehicleStatusService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ProcessVehicleRegistrationExpiries extends Command
{
    protected $signature = 'vehicles:process-registration-expiries';

    protected $description = 'Queue registration expiry reminders and deactivate expired vehicles.';

    public function handle(VehicleStatusService $statusService): int
    {
        $today = today();
        $reminders = 0;
        $deactivated = 0;

        Vehicle::query()
            ->with(['driver', 'latestApprovedRegistration'])
            ->where('registration_status', RegistrationStatus::Approved)
            ->chunkById(100, function ($vehicles) use ($today, $statusService, &$reminders, &$deactivated): void {
                foreach ($vehicles as $vehicle) {
                    $registration = $vehicle->latestApprovedRegistration;
                    if ($registration === null) {
                        continue;
                    }

                    $expiryDates = array_filter([
                        $registration->or_expiry_date?->toDateString() ?? $vehicle->or_expiry_date?->toDateString(),
                        $registration->valid_until?->toDateString() ?? $vehicle->semester_end_date?->toDateString(),
                    ]);
                    if ($expiryDates === []) {
                        continue;
                    }

                    $expiryDate = collect($expiryDates)->min();
                    $expiry = Carbon::parse($expiryDate)->startOfDay();

                    if ($expiry->lt($today) && $vehicle->status === VehicleStatus::Active) {
                        $statusService->deactivate($vehicle, null, 'Registration expired on ' . $expiry->toDateString() . '.');
                        $deactivated++;
                    }

                    if ($vehicle->driver === null) {
                        continue;
                    }

                    foreach ([30, 7] as $daysBefore) {
                        if (! $expiry->isSameDay($today->copy()->addDays($daysBefore))) {
                            continue;
                        }

                        $reminder = [
                            'vehicle_registration_id' => $registration->getKey(),
                            'days_before_expiry' => $daysBefore,
                            'queued_at' => now(),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                        $connection = DB::connection();
                        $inserted = $connection->getDriverName() === 'sqlsrv'
                            ? $connection->affectingStatement(
                                'insert into [vehicle_registration_reminders] ([vehicle_registration_id], [days_before_expiry], [queued_at], [created_at], [updated_at]) '
                                . 'select ?, ?, ?, ?, ? '
                                . 'where not exists (select 1 from [vehicle_registration_reminders] with (updlock, holdlock) '
                                . 'where [vehicle_registration_id] = ? and [days_before_expiry] = ?)',
                                [
                                    $reminder['vehicle_registration_id'],
                                    $reminder['days_before_expiry'],
                                    $reminder['queued_at'],
                                    $reminder['created_at'],
                                    $reminder['updated_at'],
                                    $reminder['vehicle_registration_id'],
                                    $reminder['days_before_expiry'],
                                ],
                            )
                            : $connection->table('vehicle_registration_reminders')->insertOrIgnore($reminder);

                        if ($inserted === 1) {
                            $vehicle->driver->notify(new VehicleRegistrationExpiryReminder(
                                $vehicle->plate_number,
                                $expiry->toDateString(),
                                $daysBefore,
                            ));
                            $reminders++;
                        }
                    }
                }
            });

        $this->info("Queued {$reminders} reminder(s); deactivated {$deactivated} expired vehicle(s).");

        return self::SUCCESS;
    }
}
