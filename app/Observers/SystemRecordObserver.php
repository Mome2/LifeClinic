<?php

namespace App\Observers;

use App\Events\SystemRecordChanged;
use Illuminate\Database\Eloquent\Model;

class SystemRecordObserver
{
    public function created(Model $record): void
    {
        event(new SystemRecordChanged($record, 'created'));
    }

    public function deleted(Model $record): void
    {
        event(new SystemRecordChanged($record, 'deleted'));
    }
}
