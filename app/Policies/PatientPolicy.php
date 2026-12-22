<?php

namespace App\Policies;

class PatientPolicy extends ResourcePolicy
{
    protected string $resource = 'patients';
}
