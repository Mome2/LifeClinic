<?php

namespace App\Livewire\Hr;

use App\Livewire\CrudPage;
use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Livewire\Attributes\Layout;

#[Layout('app.layout')]
class Employees extends CrudPage
{
    protected ?string $model = User::class;

    protected string $title = 'pages.employees';

    protected array $searchIn = ['name_ar', 'name_en', 'username', 'phone'];

    protected bool $branchScoped = true;

    protected array $required = ['name_ar', 'name_en', 'username'];

    protected function columns(): array
    {
        return ['name_ar', 'name_en', 'username', 'phone', 'position_en', 'is_active'];
    }

    protected function fields(): array
    {
        return [
            $this->text('name_ar'),
            $this->text('name_en'),
            $this->text('username'),
            $this->text('email', 'email'),
            $this->text('phone', 'tel'),
            $this->text('position_ar'),
            $this->text('position_en'),
            $this->select('position', $this->options(['doctor', 'receptionist', 'accountant', 'admin', 'staff'])),
            $this->relation('branch_id', Branch::class),
            $this->multiRelation('roles', 'roles', Role::class),
            $this->text('password', 'password'),
            $this->toggle('is_active'),
        ];
    }

    protected function extraValidationRules(): array
    {
        $id = $this->recordId;

        return [
            'form.username' => ['required', 'string', 'max:20', \Illuminate\Validation\Rule::unique('users', 'username')->ignore($id)],
            'form.email' => ['nullable', 'email', 'max:255', \Illuminate\Validation\Rule::unique('users', 'email')->ignore($id)],
            'form.password' => [$this->mode === 'create' ? 'required' : 'nullable', 'string', 'min:8', 'max:255'],
        ];
    }

    protected function allows(string $ability, ?Model $record = null): bool
    {
        if ($record instanceof User && $record->isSuperAdmin() && ! auth()->user()?->isSuperAdmin()) {
            return false;
        }

        return parent::allows($ability, $record);
    }
}
