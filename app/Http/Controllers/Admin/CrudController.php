<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

abstract class CrudController extends Controller
{
    use HandlesUploads;

    /** @var class-string<Model> */
    protected string $model;

    /** @var class-string<FormRequest> */
    protected string $requestClass;

    protected string $title = '';

    protected string $subtitle = '';

    protected string $icon = 'database';

    protected string $routeName = '';

    /** @var list<array<string, mixed>> */
    protected array $columns = [];

    /** @var list<string> */
    protected array $searchColumns = [];

    /** @var list<array<string, mixed>> */
    protected array $fields = [];

    /** @var array<string, mixed> */
    protected array $fixed = [];

    /** @var list<string> */
    protected array $relations = [];

    /** @var list<string> */
    protected array $uploadFields = [];

    protected ?string $slugField = null;

    protected string $slugSource = 'title';

    /** @var list<string> */
    protected array $booleanFields = ['is_active'];

    protected string $orderColumn = 'id';

    protected string $orderDirection = 'desc';

    protected int $perPage = 15;

    protected string $indexView = 'admin.crud.index';

    protected string $formView = 'admin.crud.form';

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', $this->model);

        $search = trim((string) $request->query('q', ''));
        $query = $this->model::query()->with($this->relations);

        foreach ($this->fixed as $column => $value) {
            $query->where($column, $value);
        }

        if ($search !== '' && $this->searchColumns !== []) {
            $query->where(function (Builder $builder) use ($search): void {
                foreach ($this->searchColumns as $index => $column) {
                    $index === 0
                        ? $builder->whereLike($column, '%'.$search.'%')
                        : $builder->orWhereLike($column, '%'.$search.'%');
                }
            });
        }

        $records = $query
            ->orderBy($this->orderColumn, $this->orderDirection)
            ->orderBy('id', $this->orderDirection)
            ->paginate($this->perPage)
            ->withQueryString();

        return view($this->indexView, array_merge($this->viewConfig(), [
            'records' => $records,
            'search' => $search,
        ]));
    }

    public function create(): View
    {
        Gate::authorize('create', $this->model);

        $record = $this->modelInstance();
        $record->forceFill($this->fixed);

        return view($this->formView, array_merge($this->viewConfig(), [
            'record' => $record,
        ]));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', $this->model);

        $data = $this->validatedData($request);
        $data = $this->prepareAttributes($request, $data);

        $this->model::query()->create($data);

        return redirect()->route($this->routeName.'.index')
            ->with('status', 'Data berhasil disimpan.');
    }

    public function edit(string $record): View
    {
        $model = $this->findRecord($record);
        Gate::authorize('update', $model);

        return view($this->formView, array_merge($this->viewConfig(), [
            'record' => $model,
        ]));
    }

    public function update(Request $request, string $record): RedirectResponse
    {
        $model = $this->findRecord($record);
        Gate::authorize('update', $model);

        $data = $this->validatedData($request);
        $data = $this->prepareAttributes($request, $data, $model);

        $model->fill($data)->save();

        return redirect()->route($this->routeName.'.index')
            ->with('status', 'Data berhasil diperbarui.');
    }

    public function destroy(string $record): RedirectResponse
    {
        $model = $this->findRecord($record);
        Gate::authorize('delete', $model);

        $this->removeUploads($model, $this->uploadFields);
        $model->delete();

        return redirect()->route($this->routeName.'.index')
            ->with('status', 'Data berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function viewConfig(): array
    {
        return [
            'modelClass' => $this->model,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'icon' => $this->icon,
            'routeName' => $this->routeName,
            'columns' => $this->columns,
            'fields' => $this->fields,
            'fixed' => $this->fixed,
            'uploadFields' => $this->uploadFields,
        ];
    }

    protected function modelInstance(): Model
    {
        return new ($this->model);
    }

    protected function findRecord(string $key): Model
    {
        $instance = $this->modelInstance();

        return $this->model::query()
            ->with($this->relations)
            ->where($instance->getRouteKeyName(), $key)
            ->firstOrFail();
    }

    /**
     * @return array<string, mixed>
     */
    protected function validatedData(Request $request): array
    {
        $request->merge($this->fixed);

        /** @var FormRequest $formRequest */
        $formRequest = app($this->requestClass);
        $data = $formRequest->validated();

        foreach ($this->booleanFields as $field) {
            $data[$field] = $request->boolean($field);
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function prepareAttributes(Request $request, array $data, ?Model $record = null): array
    {
        if ($this->slugField && empty($data[$this->slugField])) {
            $source = (string) ($data[$this->slugSource] ?? $record?->getAttribute($this->slugSource) ?? '');
            $data[$this->slugField] = $this->uniqueSlug($source, $record);
        }

        $data = $this->syncUploads($request, $record, $data, $this->uploadFields);

        return array_merge($data, $this->fixed);
    }

    protected function uniqueSlug(string $source, ?Model $ignore = null): string
    {
        $base = Str::substr(Str::slug($source) ?: 'item', 0, 180);
        $slug = $base;
        $suffix = 2;

        while ($this->model::query()
            ->where($this->slugField, $slug)
            ->when($ignore, fn (Builder $query) => $query->whereKeyNot($ignore->getKey()))
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
