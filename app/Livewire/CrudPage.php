<?php

namespace App\Livewire;

use App\Services\CurrentBranch;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * One class = one CRUD page. A page only declares its columns and form fields.
 * Listing, the modal state and the confirm state live here.
 * Saving and deleting are TODO stubs (next step).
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
        $column = $localized ? $label . '_' . (app()->isLocale('ar') ? 'ar' : 'en') : $label;

        return $this->select($key, $model::query()->orderBy($column)->pluck($column, 'id')->all());
    }

    /** @param list<string> $values */
    protected function options(array $values): array
    {
        return collect($values)->mapWithKeys(fn (string $v) => [$v => __("crud.option.{$v}")])->all();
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

        return $query->latest('id')->paginate(15)->through(fn (Model $record) => $this->row($record));
    }

    protected function row(Model $record): array
    {
        $trashed = method_exists($record, 'trashed') && $record->trashed();

        return [
            'id' => $record->getKey(),
            'trashed' => $trashed,
            'cells' => array_map(fn (string $column) => $this->cell($record, $column), $this->columns()),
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
            ->mapWithKeys(fn (array $f) => [$f['key'] => $f['type'] === 'toggle' ? true : ''])
            ->all();
    }

    private function formFrom(Model $record): array
    {
        return collect($this->fields())->mapWithKeys(function (array $f) use ($record) {
            $value = $record->getAttribute($f['key']);

            if ($f['type'] === 'password') {
                $value = '';
            }

            if ($value instanceof DateTimeInterface) {
                $value = $value->format('Y-m-d');
            }

            return [$f['key'] => $value ?? ($f['type'] === 'toggle' ? false : '')];
        })->all();
    }

    /** TODO (next step): validate $this->form, then create or update the record. */
    public function save(): void
    {
        $this->closeForm();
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

    /** TODO (next step): run delete / restore / forceDelete on $this->confirmId. */
    public function runConfirmed(): void
    {
        $this->cancelConfirm();
    }

    // ------------------------------------------------------------ view data

    public function render()
    {
        $showForm = $this->mode !== '';

        return view('livewire.crud.page', [
            'pageTitle' => __($this->title),
            'headings' => array_map(fn (string $c) => __("crud.field.{$c}"), $this->columns()),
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
        return collect($this->fields())
            ->reject(fn (array $f) => $this->mode === 'view' && $f['type'] === 'password')
            ->map(fn (array $f) => $f + ['label' => __("crud.field.{$f['key']}")])
            ->values()
            ->all();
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

        return $query->findOrFail($id);
    }
}
