<?php

namespace App\Livewire\Hr;

use App\Livewire\CrudPage;
use App\Models\Branch;
use App\Models\User;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class Employees extends CrudPage
{
    protected ?string $model = User::class;

    protected string $title = 'pages.employees';

    protected array $searchIn = ['name_ar', 'name_en', 'username', 'phone'];

    protected bool $branchScoped = true;

    protected function columns(): array
    {
        return ['name_ar', 'name_en', 'username', 'phone', 'position_en', 'is_active'];
    }

    protected function fields(): array
    {
        return [
            $this->text('name_ar'),
            $this->text('name_en'),
            $this->text('username'),
            $this->text('email', 'email'),
            $this->text('phone', 'tel'),
            $this->text('position_ar'),
            $this->text('position_en'),
            $this->relation('branch_id', Branch::class),
            $this->text('password', 'password'),
            $this->toggle('is_active'),
        ];
    }
}
