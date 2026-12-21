<?php

namespace App\Console\Commands;

use App\Services\EligibilityStatusService;
use Illuminate\Console\Command;

class SyncEligibilityStatuses extends Command
{
    protected $signature = 'tsekqr:sync-eligibility-statuses';

    protected $description = 'Apply academic cutoff and OR expiration status rules';

    public function handle(EligibilityStatusService $service): int
    {
        $updates = $service->sync();
        $this->info(sprintf(
            'Eligibility sync complete: %d account updates, %d OR vehicle updates.',
            $updates['academic_cutoff_accounts'],
            $updates['or_expired_vehicles'],
        ));

        return self::SUCCESS;
    }
}
