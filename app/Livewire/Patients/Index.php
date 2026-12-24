<?php

namespace App\Livewire\Patients;

use App\Enums\Gender;
use App\Livewire\CrudPage;
use App\Models\Branch;
use App\Models\Patient;
use App\Models\PrebuiltCondition;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class Index extends CrudPage
{
    protected ?string $model = Patient::class;

    protected string $title = 'pages.patients';

    protected array $searchIn = ['name_ar', 'name_en', 'phone'];

    protected bool $branchScoped = true;

    protected function columns(): array
    {
        return ['name_ar', 'name_en', 'phone', 'gender', 'date_of_birth', 'is_active'];
    }

    protected function fields(): array
    {
        return [
            $this->text('name_ar'),
            $this->text('name_en'),
            $this->text('phone', 'tel'),
            $this->text('phone_2', 'tel'),
            $this->select('gender', Gender::options()),
            $this->date('date_of_birth'),
            $this->text('address'),
            $this->text('job_title'),
            $this->relation('condition_id', PrebuiltCondition::class),
            $this->text('medical_condition'),
            $this->text('current_medications'),
            $this->text('referral_source'),
            $this->text('referral_details'),
            $this->relation('branch_id', Branch::class),
            $this->toggle('is_active'),
        ];
    }
}
