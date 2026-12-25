<?php

namespace App\Services;

use App\Models\Branch;

class CurrentBranch
{
    private const KEY = 'current_branch_id';

    /** Branch the data must be limited to. null = all branches. */
    public function id(): ?int
    {
        $fixed = auth()->user()?->branch_id;

        if ($fixed !== null) {
            return (int) $fixed;
        }

        return $this->selected();
    }

    /** Branch picked in the selector (only users without a branch can pick). */
    public function selected(): ?int
    {
        $value = session(self::KEY);

        return $value === null ? null : (int) $value;
    }

    public function select(?int $branchId): void
    {
        if ($branchId === null) {
            session()->forget(self::KEY);

            return;
        }

        abort_unless(Branch::query()->active()->whereKey($branchId)->exists(), 404);
        session()->put(self::KEY, $branchId);
    }
}
