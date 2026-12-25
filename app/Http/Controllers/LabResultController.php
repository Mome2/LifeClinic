<?php

namespace App\Http\Controllers;

use App\Models\LabOrder;
use App\Services\CurrentBranch;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LabResultController extends Controller
{
    public function download(LabOrder $labOrder, CurrentBranch $currentBranch): StreamedResponse
    {
        Gate::authorize('view', $labOrder);

        $branchId = $currentBranch->id();
        abort_if($branchId !== null && $labOrder->patient?->branch_id !== $branchId, 404);
        abort_if($labOrder->result_path === null, 404);
        abort_unless(Storage::disk('local')->exists($labOrder->result_path), 404);

        return Storage::disk('local')->download(
            $labOrder->result_path,
            "lab-result-{$labOrder->id}." . pathinfo($labOrder->result_path, PATHINFO_EXTENSION),
        );
    }
}
