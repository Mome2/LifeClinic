<?php

namespace App\Livewire\Hr;

use App\Livewire\CrudPage;
use App\Models\User;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class Payroll extends CrudPage
{
    protected ?string $model = null;

    protected string $title = 'pages.payroll';

    protected function columns(): array
    {
        return ['month', 'base_salary', 'net_salary', 'status'];
    }

    protected function fields(): array
    {
        return [
            $this->relation('user_id', User::class),
            $this->text('month', 'month'),
            $this->number('base_salary'),
            $this->number('bonuses'),
            $this->number('deductions'),
            $this->number('net_salary'),
            $this->select('status', $this->options(['draft', 'paid'])),
            $this->textarea('notes'),
        ];
    }
}
