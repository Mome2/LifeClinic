<?php

namespace App\Livewire\Patients;

use App\Livewire\CrudPage;
use App\Models\PrebuiltCondition;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class Conditions extends CrudPage
{
    protected ?string $model = PrebuiltCondition::class;

    protected string $title = 'pages.conditions';

    protected array $searchIn = ['name_ar', 'name_en'];

    protected array $required = ['name_ar'];

    protected function columns(): array
    {
        return ['name_ar', 'name_en', 'is_active'];
    }

    protected function fields(): array
    {
        return [
            $this->text('name_ar'),
            $this->text('name_en'),
            $this->toggle('is_active'),
        ];
    }
}
