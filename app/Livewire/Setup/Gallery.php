<?php

namespace App\Livewire\Setup;

use App\Livewire\CrudPage;
use App\Models\GalleryItem;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class Gallery extends CrudPage
{
    protected ?string $model = GalleryItem::class;

    protected string $title = 'pages.gallery';

    protected array $searchIn = ['alt_ar', 'alt_en'];

    protected function columns(): array
    {
        return ['image_path', 'alt_en', 'sort_order', 'is_active'];
    }

    protected function fields(): array
    {
        return [
            $this->text('image_path'),
            $this->text('alt_ar'),
            $this->text('alt_en'),
            $this->number('sort_order'),
            $this->toggle('is_active'),
        ];
    }
}
