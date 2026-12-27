<?php

namespace App\Livewire;

use App\Services\CurrentBranch;
use App\Models\ActivityLog;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * One class = one CRUD page. A page only declares its columns and form fields.
 * Listing, the modal state and the confirm state live here.
 * Saving and deleting are centralized here so every page uses the same
 * validation, authorization, branch scoping, and persistence behavior.
 */
abstract class CrudPage extends Component
{
    use WithPagination;

    /** Eloquent model of the page. null = table not built yet (empty state). */
    protected ?string $model = null;

    /** Translation key of the page title. */
    protected string $title = '';

    /** Columns searched by the search box. */
    protected array $searchIn = [];

    /** Filter rows by the selected branch (needs a branch_id column). */
    protected bool $branchScoped = false;

    /** Abilities switched off on this page: create, update, delete, restore, forceDelete. */
    protected array $without = [];

    /** Fields that must be supplied before a record can be saved. */
    protected array $required = [];

    private ?array $cachedFields = null;

    #[Url]
    public string $search = '';

    #[Url]
    public string $trashed = 'active';

    /** '', create, view, edit */
    public string $mode = '';

    public ?int $recordId = null;

    public array $form = [];

    /** '', delete, restore, forceDelete */
    public string $confirming = '';

    public ?int $confirmId = null;

    /** @return list<string> column keys shown in the table */
    abstract protected function columns(): array;

    /** @return list<array<string, mixed>> built with text(), select(), toggle()... */
    abstract protected function fields(): array;

    // ------------------------------------------------------------ field helpers

    protected function text(string $key, string $type = 'text'): array
    {
        return ['key' => $key, 'type' => $type, 'options' => []];
    }

    protected function textarea(string $key): array
    {
        return $this->text($key, 'textarea');
    }

    protected function number(string $key): array
    {
        return $this->text($key, 'number');
    }

    protected function date(string $key): array
    {
        return $this->text($key, 'date');
    }

    protected function time(string $key): array
    {
        return $this->text($key, 'time');
    }

    protected function toggle(string $key): array
    {
        return $this->text($key, 'toggle');
    }

    /** @param array<string, string> $options value => translated label */
    protected function select(string $key, array $options): array
    {
        return ['key' => $key, 'type' => 'select', 'options' => $options];
    }

    /** Select filled from another table. */
    protected function relation(string $key, string $model, string $label = 'name', bool $localized = true): array
    {
        $column = $this->relationLabelColumn($model, $label, $localized);
        $query = $model::query();
        $table = (new $model)->getTable();
        $branch = app(CurrentBranch::class)->id();

        if ($model === \App\Models\Role::class && ! auth()->user()?->isSuperAdmin()) {
            $query->where('slug', '!=', 'super-admin');
        }

        if ($branch !== null && Schema::hasColumn((new $model)->getTable(), 'branch_id')) {
            $query->where('branch_id', $branch);
        }

        return $this->select($key, $query->orderBy($column)->pluck($column, 'id')->all())
            + ['relation_table' => $table];
    }

    /** Multi-select backed by a belongs-to-many relation on the model. */
    protected function multiRelation(
        string $key,
        string $relation,
        string $model,
        string $label = 'name',
        bool $localized = true,
    ): array {
        $column = $this->relationLabelColumn($model, $label, $localized);
        $query = $model::query();
        $table = (new $model)->getTable();
        $branch = app(CurrentBranch::class)->id();

        if ($model === \App\Models\Role::class && ! auth()->user()?->isSuperAdmin()) {
            $query->where('slug', '!=', 'super-admin');
        }

        if ($branch !== null && Schema::hasColumn((new $model)->getTable(), 'branch_id')) {
            $query->where('branch_id', $branch);
        }

        return [
            'key' => $key,
            'type' => 'multi-select',
            'options' => $query->orderBy($column)->pluck($column, 'id')->all(),
            'relation' => $relation,
            'relation_table' => $table,
        ];
    }

    private function relationLabelColumn(string $model, string $label, bool $localized): string
    {
        $table = (new $model)->getTable();
        $columns = $localized
            ? [
                $label . '_' . (app()->isLocale('ar') ? 'ar' : 'en'),
                $label . '_' . (app()->isLocale('ar') ? 'en' : 'ar'),
                $label,
            ]
            : [$label];

        foreach ($columns as $column) {
            if (Schema::hasColumn($table, $column)) {
                return $column;
            }
        }

        throw new \InvalidArgumentException(
            "No usable relationship label column was found for {$model} on table {$table}. Checked: "
                . implode(', ', $columns),
        );
    }

    /** @param list<string> $values */
    protected function options(array $values): array
    {
        return collect($values)->mapWithKeys(fn(string $v) => [$v => __("crud.option.{$v}")])->all();
    }

    // ------------------------------------------------------------ listing

    #[Computed]
    public function rows(): LengthAwarePaginator
    {
        if ($this->model === null) {
            return new LengthAwarePaginator([], 0, 15);
        }

        $query = $this->model::query();

        if ($this->usesSoftDeletes()) {
            match ($this->trashed) {
                'trashed' => $query->onlyTrashed(),
                'all' => $query->withTrashed(),
                default => null,
            };
        }

        $branch = app(CurrentBranch::class)->id();

        if ($this->branchScoped && $branch !== null) {
            $query->where('branch_id', $branch);
        }

        if ($this->search !== '' && $this->searchIn !== []) {
            $query->where(function (Builder $q): void {
                foreach ($this->searchIn as $column) {
                    $q->orWhere($column, 'like', "%{$this->search}%");
                }
            });
        }

        return $query->latest('id')->paginate(15)->through(fn(Model $record) => $this->row($record));
    }

    protected function row(Model $record): array
    {
        $trashed = method_exists($record, 'trashed') && $record->trashed();

        return [
            'id' => $record->getKey(),
            'trashed' => $trashed,
            'detailUrl' => $this->detailUrl($record),
            'cells' => array_map(fn(string $column) => $this->cell($record, $column), $this->columns()),
            'can' => [
                'view' => ! $trashed && $this->allows('view', $record),
                'update' => ! $trashed && $this->allows('update', $record),
                'delete' => ! $trashed && $this->allows('delete', $record),
                'restore' => $trashed && $this->allows('restore', $record),
                'forceDelete' => $trashed && $this->allows('forceDelete', $record),
            ],
        ];
    }

    protected function cell(Model $record, string $column): string
    {
        $value = $record->getAttribute($column);
        $field = $this->fieldDefinitions()[$column] ?? null;

        if ($field !== null && isset($field['options']) && ! is_array($value)) {
            return $field['options'][(string) $value] ?? $field['options'][$value] ?? '—';
        }

        return match (true) {
            is_bool($value) => __($value ? 'crud.yes' : 'crud.no'),
            $value instanceof DateTimeInterface => $value->format('Y-m-d'),
            is_array($value) => implode(', ', $value),
            $value === null || $value === '' => '—',
            default => Str::limit((string) $value, 60),
        };
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingTrashed(): void
    {
        $this->resetPage();
    }

    #[On('branch-changed')]
    public function branchChanged(): void
    {
        $this->resetPage();
    }

    protected function detailUrl(Model $record): ?string
    {
        return null;
    }

    // ------------------------------------------------------------ modal

    public function openCreate(): void
    {
        abort_unless($this->allows('create'), 403);

        $this->recordId = null;
        $this->form = $this->emptyForm();
        $this->mode = 'create';
    }

    public function openView(int $id): void
    {
        $this->openRecord($id, 'view');
    }

    public function openEdit(int $id): void
    {
        $this->openRecord($id, 'edit');
    }

    public function closeForm(): void
    {
        $this->reset(['mode', 'recordId', 'form']);
        $this->resetValidation();
    }

    private function openRecord(int $id, string $mode): void
    {
        $record = $this->find($id);

        abort_unless($this->allows($mode === 'edit' ? 'update' : 'view', $record), 403);

        $this->recordId = $id;
        $this->form = $this->formFrom($record);
        $this->mode = $mode;
    }

    private function emptyForm(): array
    {
        return collect($this->fields())
            ->mapWithKeys(fn(array $f) => [
                $f['key'] => $f['default'] ?? match ($f['type']) {
                    'toggle' => true,
                    'multi-select' => [],
                    default => '',
                },
            ])
            ->all();
    }

    private function formFrom(Model $record): array
    {
        return collect($this->fields())->mapWithKeys(function (array $f) use ($record) {
            $value = $f['type'] === 'multi-select' && isset($f['relation'])
                ? $record->{$f['relation']}()->pluck($record->{$f['relation']}()->getRelated()->getQualifiedKeyName())->all()
                : $record->getAttribute($f['key']);

            if ($f['type'] === 'password') {
                $value = '';
            }

            if ($value instanceof DateTimeInterface) {
                $value = $value->format('Y-m-d');
            }

            return [$f['key'] => $value ?? ($f['type'] === 'toggle' ? false : '')];
        })->all();
    }

    public function save(): void
    {
        abort_unless(in_array($this->mode, ['create', 'edit'], true), 403);
        abort_if($this->model === null, 404);

        $record = $this->mode === 'edit'
            ? $this->find($this->recordId ?? abort(404))
            : null;
        $ability = $this->mode === 'create' ? 'create' : 'update';

        abort_unless($this->allows($ability, $record), 403);

        $validated = $this->validate($this->validationRules());
        $fieldDefinitions = collect($this->fields())->keyBy('key');
        $attributes = collect($validated['form'])
            ->only(array_column($this->fields(), 'key'))
            ->reject(fn($value, string $key) => $fieldDefinitions[$key]['type'] === 'multi-select')
            ->map(fn($value) => $value === '' ? null : $value)
            ->all();
        $modelClass = $this->model;
        $columns = collect(Schema::getColumns((new $modelClass)->getTable()))->keyBy('name');
        foreach ($attributes as $key => $value) {
            $column = $columns[$key] ?? null;
            if ($value === null && $column !== null && ! $column['nullable'] && $column['default'] !== null) {
                unset($attributes[$key]);
            }
        }

        foreach ($this->fields() as $field) {
            if ($field['type'] === 'toggle') {
                $attributes[$field['key']] = (bool) ($attributes[$field['key']] ?? false);
            }
        }

        if (array_key_exists('password', $attributes) && $attributes['password'] === null) {
            unset($attributes['password']);
        }

        $branchId = app(CurrentBranch::class)->id();
        if ($this->branchScoped && $branchId !== null && array_key_exists('branch_id', $attributes)) {
            $attributes['branch_id'] = $branchId;
        }

        $attributes = $this->prepareAttributes($attributes, $record);
        $changedFields = array_keys($attributes);
        $event = $this->mode === 'create' ? 'created' : 'updated';
        DB::transaction(function () use (&$record, $attributes, $validated, $event, $changedFields): void {
            if ($record === null) {
                $record = $this->model::query()->create($attributes);
            } else {
                $record->fill($attributes)->save();
            }

            foreach ($this->fields() as $field) {
                if ($field['type'] === 'multi-select' && isset($field['relation'])) {
                    $record->{$field['relation']}()->sync($validated['form'][$field['key']] ?? []);
                }
            }

            $this->logActivity($record, $event, $changedFields);
        });

        $this->closeForm();
        unset($this->rows);
        session()->flash('status', __('crud.saved'));
    }

    // ------------------------------------------------------------ confirm dialog

    public function askConfirm(string $action, int $id): void
    {
        abort_unless(in_array($action, ['delete', 'restore', 'forceDelete'], true), 404);
        abort_unless($this->allows($action, $this->find($id)), 403);

        $this->confirming = $action;
        $this->confirmId = $id;
    }

    public function cancelConfirm(): void
    {
        $this->reset(['confirming', 'confirmId']);
    }

    public function runConfirmed(): void
    {
        abort_unless(in_array($this->confirming, ['delete', 'restore', 'forceDelete'], true), 404);
        abort_if($this->confirmId === null, 404);

        $record = $this->find($this->confirmId);
        abort_unless($this->allows($this->confirming, $record), 403);

        $action = $this->confirming;
        DB::transaction(function () use ($record, $action): void {
            if ($action === 'delete') {
                abort_if(method_exists($record, 'trashed') && $record->trashed(), 404);
                $record->delete();
            } elseif ($action === 'restore') {
                abort_unless(method_exists($record, 'trashed') && $record->trashed(), 404);
                $this->restore($record);
            } else {
                abort_unless(method_exists($record, 'trashed') && $record->trashed(), 404);
                $this->forceDelete($record);
            }

            $this->logActivity($record, $action, []);
        });

        $this->cancelConfirm();
        unset($this->rows);
        session()->flash('status', __([
            'delete' => 'crud.deleted',
            'restore' => 'crud.restored',
            'forceDelete' => 'crud.permanently_deleted',
        ][$action]));
    }

    // ------------------------------------------------------------ view data

    public function render()
    {
        $showForm = $this->mode !== '';

        return view('livewire.crud.page', [
            'pageTitle' => __($this->title),
            'headings' => array_map(fn(string $c) => __("crud.field.{$c}"), $this->columns()),
            'rows' => $this->rows,
            'can' => ['create' => $this->allows('create')],
            'hasTrash' => $this->usesSoftDeletes(),
            'showForm' => $showForm,
            'readonly' => $this->mode === 'view',
            'modalTitle' => $showForm ? __("crud.mode.{$this->mode}") . ' — ' . __($this->title) : '',
            'fieldList' => $showForm ? $this->fieldList() : [],
            'showConfirm' => $this->confirming !== '',
            'confirmMessage' => $this->confirming === '' ? '' : __("crud.confirm.{$this->confirming}"),
            'confirmTone' => $this->confirming === 'restore' ? 'safe' : 'danger',
        ])->title(__($this->title));
    }

    private function fieldList(): array
    {
        return collect($this->fieldDefinitions())
            ->reject(fn(array $f) => $this->mode === 'view' && $f['type'] === 'password')
            ->map(fn(array $f) => $f + ['label' => __("crud.field.{$f['key']}")])
            ->values()
            ->all();
    }

    private function fieldDefinitions(): array
    {
        return $this->cachedFields ??= $this->fields();
    }

    private function validationRules(): array
    {
        $rules = [];

        foreach ($this->fields() as $field) {
            $key = $field['key'];
            $required = in_array($key, $this->required, true);
            $rule = $required ? 'required' : 'nullable';

            $rules["form.{$key}"] = match ($field['type']) {
                'toggle' => ['boolean'],
                'number' => [$rule, 'numeric', 'min:0'],
                'date', 'datetime-local' => [$rule, 'date'],
                'month' => [$rule, 'date_format:Y-m'],
                'email' => [$rule, 'email', 'max:255'],
                'url' => [$rule, 'url', 'max:2048'],
                'password' => [$required ? 'required' : 'nullable', 'string', 'min:8', 'max:255'],
                'multi-select' => [$rule, 'array', 'max:50'],
                'select' => isset($field['relation_table'])
                    ? [$rule, 'integer', $this->relationExistsRule($field['relation_table']), Rule::in(array_keys($field['options']))]
                    : array_merge(
                        [$rule, 'string'],
                        $field['options'] === [] ? [] : ['in:' . implode(',', array_keys($field['options']))],
                    ),
                'textarea' => [$rule, 'string', 'max:10000'],
                default => [$rule, 'string', 'max:255'],
            };

            if ($field['type'] === 'multi-select') {
                $rules["form.{$key}.*"] = [
                    'integer',
                    'distinct',
                    $this->relationExistsRule($field['relation_table']),
                    Rule::in(array_keys($field['options'])),
                ];
            }
        }

        return array_merge($rules, $this->extraValidationRules());
    }

    /** Pages may add cross-field or uniqueness rules without replacing field validation. */
    protected function extraValidationRules(): array
    {
        return [];
    }

    protected function prepareAttributes(array $attributes, ?Model $record): array
    {
        return $attributes;
    }

    private function relationExistsRule(string $table): mixed
    {
        $rule = Rule::exists($table, 'id');
        $branch = app(CurrentBranch::class)->id();

        return $branch !== null && Schema::hasColumn($table, 'branch_id')
            ? $rule->where('branch_id', $branch)
            : $rule;
    }

    private function restore(Model $record): void
    {
        abort_unless(method_exists($record, 'restore'), 404);
        $record->restore();
    }

    private function forceDelete(Model $record): void
    {
        abort_unless(method_exists($record, 'forceDelete'), 404);
        $record->forceDelete();
    }

    private function logActivity(Model $record, string $event, array $fields): void
    {
        ActivityLog::query()->create([
            'user_id' => auth()->id(),
            'branch_id' => $record->getAttribute('branch_id') ?? app(CurrentBranch::class)->id(),
            'event' => $event,
            'subject_type' => $record::class,
            'subject_id' => $record->getKey(),
            'changed_fields' => array_values(array_unique($fields)),
            'ip_address' => request()->ip(),
        ]);
    }

    // ------------------------------------------------------------ helpers

    protected function allows(string $ability, ?Model $record = null): bool
    {
        if (in_array($ability, $this->without, true)) {
            return false;
        }

        // Table not built yet: only the super admin may see the page.
        if ($this->model === null) {
            return (bool) auth()->user()?->isSuperAdmin();
        }

        return Gate::allows($ability, $record ?? $this->model);
    }

    protected function usesSoftDeletes(): bool
    {
        return $this->model !== null
            && in_array(SoftDeletes::class, class_uses_recursive($this->model), true);
    }

    private function find(int $id): Model
    {
        abort_if($this->model === null, 404);

        $query = $this->model::query();

        if ($this->usesSoftDeletes()) {
            $query->withTrashed();
        }

        $branch = app(CurrentBranch::class)->id();
        if ($this->branchScoped && $branch !== null) {
            $query->where('branch_id', $branch);
        }

        return $query->findOrFail($id);
    }
}
