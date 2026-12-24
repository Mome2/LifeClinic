<?php

namespace App\Livewire\Reception;

use App\Livewire\CrudPage;
use App\Models\PublicContactMessage;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class ContactMessages extends CrudPage
{
    protected ?string $model = PublicContactMessage::class;

    protected string $title = 'pages.contact_messages';

    protected array $searchIn = ['name', 'phone', 'message'];

    protected array $without = ['create', 'update'];

    protected function columns(): array
    {
        return ['name', 'phone', 'message', 'created_at'];
    }

    protected function fields(): array
    {
        return [
            $this->text('name'),
            $this->text('phone', 'tel'),
            $this->textarea('message'),
        ];
    }
}
