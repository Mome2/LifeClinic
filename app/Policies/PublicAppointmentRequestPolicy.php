<?php

namespace App\Policies;

class PublicAppointmentRequestPolicy extends ResourcePolicy
{
    protected string $resource = 'appointment-requests';
}
