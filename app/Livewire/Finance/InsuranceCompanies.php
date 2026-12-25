<?php

namespace App\Livewire\Finance;

use App\Livewire\CrudPage;
use App\Models\InsuranceCompany;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class InsuranceCompanies extends CrudPage
{
    protected ?string $model = InsuranceCompany::class;

    protected string $title = 'pages.insurance_companies';

    protected array $searchIn = ['name', 'phone', 'email'];

    protected array $required = ['name'];

    protected function columns(): array
    {
        return ['name', 'phone', 'email', 'is_active'];
    }

    protected function fields(): array
    {
        return [
            $this->text('name'),
            $this->text('phone', 'tel'),
            $this->text('email', 'email'),
            $this->textarea('notes'),
            $this->toggle('is_active'),
        ];
    }
}
