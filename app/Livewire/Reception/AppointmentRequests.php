<?php

namespace App\Livewire\Reception;

use App\Livewire\CrudPage;
use App\Models\Branch;
use App\Models\PublicAppointmentRequest;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class AppointmentRequests extends CrudPage
{
    protected ?string $model = PublicAppointmentRequest::class;

    protected string $title = 'pages.appointment_requests';

    protected array $searchIn = ['patient_name', 'phone'];

    protected bool $branchScoped = true;

    protected array $without = ['create'];

    protected function columns(): array
    {
        return ['patient_name', 'phone', 'whatsapp', 'service', 'date', 'time', 'is_insurance_patient', 'status'];
    }

    protected function fields(): array
    {
        return [
            $this->text('patient_name'),
            $this->text('phone', 'tel'),
            $this->text('whatsapp', 'tel'),
            $this->text('service'),
            $this->date('date'),
            $this->time('time'),
            $this->relation('branch_id', Branch::class),
            $this->select('status', $this->options(['pending', 'confirmed', 'cancelled'])),
            $this->textarea('message'),
            $this->toggle('is_insurance_patient'),
        ];
    }
}
