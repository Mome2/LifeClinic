<?php

namespace App\Livewire\Hr;

use App\Livewire\CrudPage;
use App\Models\Branch;
use App\Models\User;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class Attendance extends CrudPage
{
    protected ?string $model = null;

    protected string $title = 'pages.attendance_records';

    protected bool $branchScoped = true;

    protected function columns(): array
    {
        return ['work_date', 'check_in', 'check_out', 'method'];
    }

    protected function fields(): array
    {
        return [
            $this->relation('user_id', User::class),
            $this->relation('branch_id', Branch::class),
            $this->date('work_date'),
            $this->text('check_in', 'time'),
            $this->text('check_out', 'time'),
            $this->select('method', $this->options(['wifi', 'qr'])),
            $this->textarea('notes'),
        ];
    }
}
