<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table('public_appointment_requests')]
#[Fillable(['patient_name', 'phone', 'whatsapp', 'service', 'date', 'time', 'branch_id', 'message', 'is_insurance_patient', 'status'])]
class PublicAppointmentRequest extends Model
{
    protected function casts(): array
    {
        return [
            'date' => 'date:Y-m-d',
            'is_insurance_patient' => 'boolean',
            'created_at' => 'datetime:Y-m-d h:i A',
            'updated_at' => 'datetime:Y-m-d h:i A',
        ];
    }
}
