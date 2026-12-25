<?php

namespace App\Livewire\Setup;

use App\Livewire\CrudPage;
use App\Models\Service;
use App\Models\ServicePackage;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class ServicePackages extends CrudPage
{
    protected ?string $model = ServicePackage::class;

    protected string $title = 'pages.service_packages';

    protected array $searchIn = ['name_ar', 'name_en'];

    protected array $required = ['service_id', 'services', 'name_ar', 'name_en', 'unit', 'quantity', 'unit_price', 'price'];

    protected function columns(): array
    {
        return ['name_ar', 'name_en', 'quantity', 'unit_price', 'price', 'is_active'];
    }

    protected function fields(): array
    {
        return [
            $this->relation('service_id', Service::class),
            $this->multiRelation('services', 'services', Service::class),
            $this->text('name_ar'),
            $this->text('name_en'),
            $this->textarea('description_ar'),
            $this->textarea('description_en'),
            $this->text('unit'),
            $this->number('quantity'),
            $this->number('unit_price'),
            $this->number('price'),
            $this->number('validity_days'),
            $this->toggle('is_active'),
        ];
    }
}
