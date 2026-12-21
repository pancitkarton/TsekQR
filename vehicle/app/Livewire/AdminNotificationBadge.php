<?php

namespace App\Livewire;

use App\Services\AdminAttentionCounts;
use Livewire\Attributes\On;
use Livewire\Component;

class AdminNotificationBadge extends Component
{
    public string $tab = '';

    #[On('admin-records-updated')]
    public function refreshBadge(): void
    {
    }

    public function render()
    {
        $counts = app(AdminAttentionCounts::class)->all();
        $count = match ($this->tab) {
            'account-approvals' => $counts['pending_accounts'],
            'vehicle-approvals' => $counts['pending_vehicles'],
            'violations' => $counts['open_violations'],
            'renewal-applications' => $counts['pending_renewals'],
            default => 0,
        };

        return view('livewire.admin-notification-badge', [
            'count' => $count,
        ]);
    }
}
