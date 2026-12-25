<?php

namespace App\Livewire\Setup;

use App\Livewire\CrudPage;
use App\Models\Branch;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class Branches extends CrudPage
{
    protected ?string $model = Branch::class;

    protected string $title = 'pages.branches';

    protected array $searchIn = ['name_ar', 'name_en', 'address_ar', 'address_en'];

    protected array $required = ['name_ar', 'name_en', 'address_ar', 'address_en', 'attendance_radius_m'];

    protected function columns(): array
    {
        return ['name_ar', 'name_en', 'whatsapp', 'sort_order', 'is_active'];
    }

    protected function fields(): array
    {
        return [
            $this->text('name_ar'),
            $this->text('name_en'),
            $this->text('address_ar'),
            $this->text('address_en'),
            $this->text('hours_ar'),
            $this->text('hours_en'),
            $this->text('whatsapp', 'tel'),
            $this->text('map_url', 'url'),
            $this->number('latitude'),
            $this->number('longitude'),
            $this->number('attendance_radius_m') + ['default' => 200],
            $this->number('sort_order'),
            $this->toggle('is_active'),
        ];
    }
}
