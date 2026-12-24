<?php

namespace App\Livewire\Admin;

use App\Livewire\CrudPage;
use App\Models\Role;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class Roles extends CrudPage
{
    protected ?string $model = Role::class;

    protected string $title = 'pages.roles';

    protected array $searchIn = ['name', 'slug'];

    protected function columns(): array
    {
        return ['name', 'slug', 'description'];
    }

    protected function fields(): array
    {
        return [
            $this->text('name'),
            $this->text('slug'),
            $this->textarea('description'),
        ];
    }
}
