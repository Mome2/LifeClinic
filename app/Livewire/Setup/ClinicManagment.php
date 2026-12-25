<?php

namespace App\Livewire\Setup;

use App\Livewire\CrudPage;
use App\Models\Clinic;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class ClinicManagment extends CrudPage
{
    protected ?string $model = Clinic::class;

    protected string $title = 'pages.clinic';

    protected array $without = ['create', 'delete', 'restore', 'forceDelete'];

    protected array $required = ['name_ar', 'name_en'];

    protected function columns(): array
    {
        return ['name_ar', 'name_en', 'email'];
    }

    protected function fields(): array
    {
        return [
            $this->text('name_ar'),
            $this->text('name_en'),
            $this->text('email', 'email'),
            $this->text('hours_ar'),
            $this->text('hours_en'),
        ];
    }
}
