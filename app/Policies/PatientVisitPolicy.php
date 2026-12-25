<?php

namespace App\Policies;

class PatientVisitPolicy extends ResourcePolicy
{
    protected string $resource = 'clinical-visits';
}
