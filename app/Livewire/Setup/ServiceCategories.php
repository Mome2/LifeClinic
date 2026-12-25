<?php

namespace App\Livewire\Setup;

use App\Livewire\CrudPage;
use App\Models\ServiceCategory;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class ServiceCategories extends CrudPage
{
    protected ?string $model = ServiceCategory::class;

    protected string $title = 'pages.service_categories';

    protected array $searchIn = ['name', 'slug'];

    protected array $required = ['name', 'slug'];

    protected function columns(): array
    {
        return ['name', 'slug', 'sort_order', 'is_active'];
    }

    protected function fields(): array
    {
        return [
            $this->text('name'),
            $this->text('slug'),
            $this->number('sort_order'),
            $this->toggle('is_active'),
        ];
    }
}
