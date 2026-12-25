<?php

namespace App\Livewire\Reception;

use App\Models\PatientVisit;
use App\Services\ClinicalVisitWorkflow;
use App\Services\CurrentBranch;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('app.layout')]
class Queue extends Component
{
    #[Url]
    public string $date = '';

    public array $rooms = [];

    public function mount(): void
    {
        Gate::authorize('viewAny', PatientVisit::class);
        $this->date = today()->toDateString();
    }

    public function move(int $visitId, string $status, ClinicalVisitWorkflow $workflow): void
    {
        $visit = $this->visit($visitId);
        Gate::authorize('update', $visit);
        $room = null;
        if ($status === 'in_session') {
            $this->validate(["rooms.{$visitId}" => ['required', 'string', 'max:80']]);
            $room = $this->rooms[$visitId];
        }
        $workflow->transition($visit, $status, $room);
        session()->flash('status', __('care.queue_updated'));
        unset($this->rooms[$visitId]);
    }

    public function render()
    {
        $this->validate(['date' => ['required', 'date']]);

        $query = PatientVisit::query()
            ->with(['patient', 'doctor', 'patientPackage.servicePackage'])
            ->whereDate('scheduled_at', $this->date)
            ->whereNotIn('status', ['cancelled', 'no_show']);

        $branchId = app(CurrentBranch::class)->id();
        if ($branchId !== null) {
            $query->where('branch_id', $branchId);
        }

        return view('livewire.reception.queue', [
            'visits' => $query->orderBy('scheduled_at')->get(),
            'currentBranchId' => $branchId,
        ])->title(__('pages.clinical_queue'));
    }

    private function visit(int $visitId): PatientVisit
    {
        $query = PatientVisit::query();
        $branchId = app(CurrentBranch::class)->id();
        if ($branchId !== null) {
            $query->where('branch_id', $branchId);
        }

        return $query->findOrFail($visitId);
    }
}
