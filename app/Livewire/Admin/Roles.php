<?php

namespace App\Livewire\Admin;

use App\Livewire\CrudPage;
use App\Models\Role;
use App\Models\Permission;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class Roles extends CrudPage
{
    protected ?string $model = Role::class;

    protected string $title = 'pages.roles';

    protected array $searchIn = ['name_ar', 'name_en', 'slug'];

    protected array $required = ['name_ar', 'name_en', 'slug'];

    protected function fields(): array
    {
        $options = Permission::query()
            ->with(['resource', 'action'])
            ->get()
            ->mapWithKeys(fn (Permission $permission) => [
                $permission->id => $permission->resource->name . ' — ' . $permission->action->name,
            ])
            ->all();

        return [
            $this->text('name_ar'),
            $this->text('name_en'),
            $this->text('slug'),
            $this->textarea('description'),
            [
                'key' => 'permissions',
                'type' => 'multi-select',
                'options' => $options,
                'relation' => 'permissions',
                'relation_table' => (new Permission)->getTable(),
            ],
        ];
    }

    protected function columns(): array
    {
        return ['name_ar', 'name_en', 'slug', 'description'];
    }

}
