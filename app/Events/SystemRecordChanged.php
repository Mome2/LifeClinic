<?php

namespace App\Events;

use Illuminate\Database\Eloquent\Model;

class SystemRecordChanged
{
    public function __construct(
        public readonly Model $record,
        public readonly string $action,
    ) {}
}
