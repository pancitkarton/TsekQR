<?php

namespace App\Livewire;

use App\Services\AdminAttentionCounts;
use Livewire\Attributes\On;
use Livewire\Component;

class AdminNotificationSummary extends Component
{
    #[On('admin-records-updated')]
    public function refreshSummary(): void
    {
    }

    public function render()
    {
        $counts = app(AdminAttentionCounts::class)->all();
        $items = [];

        if ($counts['pending_accounts'] > 0) {
            $items[] = [
                'label' => 'Account approvals',
                'tab' => 'account-approvals',
                'count' => $counts['pending_accounts'],
                'message' => 'User account'.($counts['pending_accounts'] === 1 ? ' is' : 's are').' waiting for review.',
            ];
        }

        if ($counts['pending_vehicles'] > 0) {
            $items[] = [
                'label' => 'Vehicle approvals',
                'tab' => 'vehicle-approvals',
                'count' => $counts['pending_vehicles'],
                'message' => 'Vehicle registration'.($counts['pending_vehicles'] === 1 ? ' needs' : 's need').' attention.',
            ];
        }

        if ($counts['open_violations'] > 0) {
            $items[] = [
                'label' => 'Violations',
                'tab' => 'violations',
                'count' => $counts['open_violations'],
                'message' => 'Violation record'.($counts['open_violations'] === 1 ? ' needs' : 's need').' attention.',
            ];
        }

        if ($counts['pending_renewals'] > 0) {
            $items[] = [
                'label' => 'Renewal applications',
                'tab' => 'renewal-applications',
                'count' => $counts['pending_renewals'],
                'message' => 'Vehicle renewal'.($counts['pending_renewals'] === 1 ? ' needs' : 's need').' administrator review.',
            ];
        }

        $total = array_sum([
            $counts['pending_accounts'],
            $counts['pending_vehicles'],
            $counts['open_violations'],
            $counts['pending_renewals'],
        ]);

        return view('livewire.admin-notification-summary', [
            'count' => $total,
            'items' => $items,
        ]);
    }
}
