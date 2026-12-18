<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;

class TodayViolationReports extends Component
{
    #[On('violation-report-submitted')]
    public function refreshReports(): void
    {
    }

    public function render()
    {
        $reports = auth()->user()->violationLogsAsReporter()
            ->with(['vehicle', 'temporaryVisitor'])
            ->whereDate('recorded_at', today())
            ->latest('recorded_at')
            ->get();

        return view('livewire.today-violation-reports', [
            'reports' => $reports,
        ]);
    }
}
