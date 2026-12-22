<?php

namespace App\Policies;

class PublicContactMessagePolicy extends ResourcePolicy
{
    protected string $resource = 'contact-messages';
}
