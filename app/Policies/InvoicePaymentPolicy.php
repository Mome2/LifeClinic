<?php

namespace App\Policies;

class InvoicePaymentPolicy extends ResourcePolicy
{
    protected string $resource = 'invoice-payments';
}
