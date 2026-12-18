<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicAppointmentRequest extends Model
{
    protected $fillable = [
        'patient_name',
        'phone',
        'service',
        'preferred_date',
        'message',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'datetime:Y-m-d h:i A',
            'created_at' => 'datetime:Y-m-d h:i A',
            'updated_at' => 'datetime:Y-m-d h:i A',
        ];
    }
}
