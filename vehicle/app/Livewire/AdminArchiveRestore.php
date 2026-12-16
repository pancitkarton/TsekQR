<?php

namespace App\Livewire;

use App\Enums\UserRole;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\ArchiveService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class AdminArchiveRestore extends Component
{
    use WithPagination;

    public string $inventory = 'vehicles';

    public string $search = '';

    public string $dateFrom = '';

    public string $dateTo = '';

    public string $action = '';

    public ?int $recordId = null;

    public string $reason = '';

    protected $queryString = [
        'inventory' => ['except' => 'vehicles'],
        'search' => ['except' => ''],
        'dateFrom' => ['except' => ''],
        'dateTo' => ['except' => ''],
    ];

    public function mount(): void
    {
        abort_unless(auth()->user()?->role === UserRole::Administrator, 403);
    }

    public function updatedInventory(): void
    {
        $this->resetPage();
        $this->closeAction();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedDateFrom(): void
    {
        $this->resetPage();
    }

    public function updatedDateTo(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->dateFrom = '';
        $this->dateTo = '';
        $this->resetPage();
    }

    public function confirmArchive(string $type, int $id): void
    {
        $this->action = 'archive';
        $this->inventory = $type === 'user' ? 'users' : 'vehicles';
        $this->recordId = $id;
        $this->reason = '';
    }

    #[On('archive-request')]
    public function beginArchiveFromDashboard(string $type, int $id): void
    {
        if (! in_array($type, ['user', 'vehicle'], true)) {
            return;
        }

        $this->confirmArchive($type, $id);
        $this->dispatch('switch-tab', tab: 'restore');
    }

    public function confirmRestore(string $type, int $id): void
    {
        $this->action = 'restore';
        $this->inventory = $type === 'user' ? 'users' : 'vehicles';
        $this->recordId = $id;
        $this->reason = '';
    }

    public function closeAction(): void
    {
        $this->action = '';
        $this->recordId = null;
        $this->reason = '';
        $this->resetValidation();
    }

    public function archive(): void
    {
        $this->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $admin = auth()->user();

        if ($this->inventory === 'users') {
            $record = User::query()->findOrFail($this->recordId);
            app(ArchiveService::class)->archiveUser($record, $admin, $this->reason);
        } else {
            $record = Vehicle::query()->findOrFail($this->recordId);
            app(ArchiveService::class)->archiveVehicle($record, $admin, $this->reason);
        }

        session()->flash('success', 'The record was archived. Its status was preserved.');
        $this->closeAction();
    }

    public function restore(): void
    {
        $this->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $admin = auth()->user();

        if ($this->inventory === 'users') {
            $record = User::withTrashed()->findOrFail($this->recordId);
            app(ArchiveService::class)->restoreUser($record, $admin, $this->reason);
        } else {
            $record = Vehicle::withTrashed()->findOrFail($this->recordId);
            app(ArchiveService::class)->restoreVehicle($record, $admin, $this->reason);
        }

        session()->flash('success', 'The record was restored without changing its previous status.');
        $this->closeAction();
    }

    public function render(): View
    {
        $archived = $this->inventory === 'users'
            ? $this->archivedUsers()
            : $this->archivedVehicles();

        return view('livewire.admin-archive-restore', [
            'archived' => $archived,
        ]);
    }

    private function archivedUsers()
    {
        return User::withTrashed()
            ->whereNotNull('users.deleted_at')
            ->when($this->search !== '', function ($query): void {
                $term = '%' . $this->search . '%';
                $query->where(function ($nested) use ($term): void {
                    $nested->where('name', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('id_number', 'like', $term);
                });
            })
            ->when($this->dateFrom !== '', fn ($query) => $query->whereDate('deleted_at', '>=', Carbon::parse($this->dateFrom)))
            ->when($this->dateTo !== '', fn ($query) => $query->whereDate('deleted_at', '<=', Carbon::parse($this->dateTo)))
            ->latest('deleted_at')
            ->paginate(10, pageName: 'usersPage');
    }

    private function archivedVehicles()
    {
        return Vehicle::withTrashed()
            ->whereNotNull('vehicles.deleted_at')
            ->when($this->search !== '', function ($query): void {
                $term = '%' . $this->search . '%';
                $query->where(function ($nested) use ($term): void {
                    $nested->where('plate_number', 'like', $term)
                        ->orWhere('make', 'like', $term)
                        ->orWhere('model', 'like', $term);
                });
            })
            ->when($this->dateFrom !== '', fn ($query) => $query->whereDate('deleted_at', '>=', Carbon::parse($this->dateFrom)))
            ->when($this->dateTo !== '', fn ($query) => $query->whereDate('deleted_at', '<=', Carbon::parse($this->dateTo)))
            ->latest('deleted_at')
            ->paginate(10, pageName: 'vehiclesPage');
    }
}
