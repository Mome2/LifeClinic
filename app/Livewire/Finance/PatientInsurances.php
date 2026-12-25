<?php

namespace App\Livewire\Finance;

use App\Livewire\CrudPage;
use App\Models\Branch;
use App\Models\InsuranceCompany;
use App\Models\Patient;
use App\Models\PatientInsurance;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class PatientInsurances extends CrudPage
{
    protected ?string $model = PatientInsurance::class;

    protected string $title = 'pages.patient_insurances';

    protected bool $branchScoped = true;

    protected array $without = ['delete', 'restore', 'forceDelete'];

    protected array $searchIn = ['member_number', 'policy_number', 'authorization_number'];

    protected array $required = ['patient_id', 'insurance_company_id', 'branch_id', 'member_number'];

    protected function columns(): array
    {
        return ['patient_id', 'insurance_company_id', 'member_number', 'authorization_number', 'visits_used', 'claim_status'];
    }

    protected function fields(): array
    {
        return [
            $this->relation('patient_id', Patient::class),
            $this->relation('insurance_company_id', InsuranceCompany::class, 'name', false),
            $this->relation('branch_id', Branch::class),
            $this->text('member_number'),
            $this->text('policy_number'),
            $this->text('authorization_number'),
            $this->number('authorized_visits'),
            $this->number('visits_used'),
            $this->number('coverage_amount'),
            $this->select('claim_status', $this->options(['not_submitted', 'submitted', 'approved', 'rejected', 'paid'])),
            $this->date('valid_from'),
            $this->date('valid_until'),
            $this->textarea('notes'),
            $this->toggle('is_active'),
        ];
    }
}
