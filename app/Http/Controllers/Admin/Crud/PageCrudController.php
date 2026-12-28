<?php

namespace App\Http\Controllers\Admin\Crud;

use App\Http\Controllers\Admin\CrudController;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;

abstract class PageCrudController extends CrudController
{
    protected string $model = Page::class;

    protected string $requestClass = PageRequest::class;

    protected string $formView = 'admin.crud.page-form';

    /** @var list<string> */
    protected array $booleanFields = ['is_active'];

    /** @var list<string> */
    protected array $searchColumns = ['title', 'subtitle', 'body'];

    /** @var list<string> */
    protected array $uploadFields = ['photo'];

    protected ?string $slugField = 'slug';

    protected string $slugSource = 'title';

    /** @var list<array<string, mixed>> */
    protected array $columns = [
        ['label' => 'Judul', 'value' => 'title'],
        ['label' => 'Subtitle', 'value' => 'subtitle'],
        ['label' => 'Status', 'value' => 'is_active', 'type' => 'boolean'],
        ['label' => 'Diperbarui', 'value' => 'updated_at', 'type' => 'date'],
    ];

    /** @var list<array<string, mixed>> */
    protected array $fields = [];
}
