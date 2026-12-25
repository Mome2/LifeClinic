<?php

namespace App\Livewire\Hr;

use App\Livewire\CrudPage;
use App\Models\PayrollRecord;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class Payroll extends CrudPage
{
    protected ?string $model = PayrollRecord::class;

    protected string $title = 'pages.payroll';

    protected bool $branchScoped = true;

    protected array $without = ['delete', 'restore', 'forceDelete'];

    protected array $required = ['user_id', 'branch_id', 'month', 'base_salary'];

    protected function columns(): array
    {
        return ['month', 'base_salary', 'net_salary', 'status'];
    }

    protected function fields(): array
    {
        return [
            $this->relation('user_id', User::class),
            $this->relation('branch_id', Branch::class),
            $this->text('month', 'month'),
            $this->number('base_salary'),
            $this->number('bonuses'),
            $this->number('deductions'),
            $this->number('net_salary'),
            $this->select('status', $this->options(['draft', 'paid'])),
            $this->textarea('notes'),
        ];
    }

    protected function prepareAttributes(array $attributes, ?Model $record): array
    {
        $base = (float) ($attributes['base_salary'] ?? $record?->base_salary ?? 0);
        $bonuses = (float) ($attributes['bonuses'] ?? $record?->bonuses ?? 0);
        $deductions = (float) ($attributes['deductions'] ?? $record?->deductions ?? 0);
        $attributes['net_salary'] = round($base + $bonuses - $deductions, 2);

        if (($attributes['status'] ?? $record?->status) === 'paid') {
            $attributes['processed_by'] = auth()->id();
            $attributes['paid_at'] = $record?->paid_at ?? now();
        }

        return $attributes;
    }
}
