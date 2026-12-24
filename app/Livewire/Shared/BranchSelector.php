<?php

namespace App\Livewire\Shared;

use App\Models\Branch;
use App\Services\CurrentBranch;
use Livewire\Component;

class BranchSelector extends Component
{
    public string $branchId = '';

    public function mount(CurrentBranch $current): void
    {
        $this->branchId = (string) ($current->selected() ?? '');
    }

    public function updatedBranchId(string $value): void
    {
        app(CurrentBranch::class)->select($value === '' ? null : (int) $value);

        $this->dispatch('branch-changed');
    }

    public function render()
    {
        // Users that belong to one branch never see the selector.
        $visible = auth()->user()?->branch_id === null;

        return view('livewire.shared.branch-selector', [
            'visible' => $visible,
            'branches' => $visible
                ? Branch::active()->get()->mapWithKeys(fn (Branch $branch) => [$branch->id => $branch->name])->all()
                : [],
        ]);
    }
}
