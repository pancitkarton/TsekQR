<?php

namespace App\Livewire;

use App\Models\ViolationLog;
use Livewire\Attributes\On;
use Livewire\Component;

class TodayViolationReports extends Component
{
    #[On('violation-reported')]
    public function refreshReports(): void
    {
    }

    public function render()
    {
        $reports = ViolationLog::query()
            ->with(['vehicle', 'temporaryVisitor'])
            ->where('reported_by_user_id', auth()->id())
            ->whereDate('recorded_at', now()->toDateString())
            ->latest('recorded_at')
            ->get();

        return view('livewire.today-violation-reports', [
            'reports' => $reports,
        ]);
    }
}
