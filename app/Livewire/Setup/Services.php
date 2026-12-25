<?php

namespace App\Livewire\Setup;

use App\Livewire\CrudPage;
use App\Models\Service;
use App\Models\ServiceCategory;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class Services extends CrudPage
{
    protected ?string $model = Service::class;

    protected string $title = 'pages.services';

    protected array $searchIn = ['name_ar', 'name_en', 'slug'];

    protected array $required = ['category_id', 'name_ar', 'name_en', 'slug'];

    protected function columns(): array
    {
        return ['name_ar', 'name_en', 'slug', 'sort_order', 'is_active'];
    }

    protected function fields(): array
    {
        return [
            $this->relation('category_id', ServiceCategory::class, 'name', false),
            $this->text('name_ar'),
            $this->text('name_en'),
            $this->text('slug'),
            $this->textarea('description_ar'),
            $this->textarea('description_en'),
            $this->number('sort_order'),
            $this->toggle('is_active'),
        ];
    }
}
