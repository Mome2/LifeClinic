<?php

namespace App\Livewire\Hr;

use App\Livewire\CrudPage;
use App\Models\Branch;
use App\Models\AttendanceRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class Attendance extends CrudPage
{
    protected ?string $model = AttendanceRecord::class;

    protected string $title = 'pages.attendance_records';

    protected bool $branchScoped = true;

    protected array $without = ['delete', 'restore', 'forceDelete'];

    protected array $required = ['user_id', 'branch_id', 'work_date'];

    protected function columns(): array
    {
        return ['user_id', 'work_date', 'check_in_at', 'check_out_at', 'method'];
    }

    protected function fields(): array
    {
        return [
            $this->relation('user_id', User::class),
            $this->relation('branch_id', Branch::class),
            $this->date('work_date'),
            $this->text('check_in_at', 'datetime-local'),
            $this->text('check_out_at', 'datetime-local'),
            $this->textarea('notes'),
        ];
    }

    protected function extraValidationRules(): array
    {
        return $this->mode === 'edit'
            ? ['form.notes' => ['required', 'string', 'max:10000']]
            : [];
    }

    protected function prepareAttributes(array $attributes, ?Model $record): array
    {
        $checkIn = array_key_exists('check_in_at', $attributes) ? $attributes['check_in_at'] : $record?->check_in_at;
        $checkOut = array_key_exists('check_out_at', $attributes) ? $attributes['check_out_at'] : $record?->check_out_at;

        if ($checkOut !== null && ($checkIn === null || strtotime((string) $checkOut) < strtotime((string) $checkIn))) {
            throw ValidationException::withMessages([
                'form.check_out_at' => __('validation.after_or_equal', ['date' => __('crud.field.check_in')]),
            ]);
        }

        $attributes['method'] = 'manual';
        if ($record !== null) {
            $attributes['corrected_by'] = auth()->id();
        }

        return $attributes;
    }
}
