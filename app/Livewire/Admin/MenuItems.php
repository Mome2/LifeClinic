<?php

namespace App\Livewire\Admin;

use App\Livewire\CrudPage;
use App\Models\MenuItem;
use App\Models\Resource;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class MenuItems extends CrudPage
{
    protected ?string $model = MenuItem::class;

    protected string $title = 'pages.menu_items';

    protected array $searchIn = ['name_ar', 'name_en', 'route_name'];

    protected array $required = ['name_ar', 'name_en'];

    protected function columns(): array
    {
        return ['name_ar', 'name_en', 'route_name', 'sort_order', 'is_active'];
    }

    protected function fields(): array
    {
        return [
            $this->relation('parent_id', MenuItem::class),
            $this->text('name_ar'),
            $this->text('name_en'),
            $this->text('icon'),
            $this->text('route_name'),
            $this->relation('resource_id', Resource::class, 'name', false),
            $this->number('sort_order'),
            $this->toggle('is_active'),
        ];
    }
}
