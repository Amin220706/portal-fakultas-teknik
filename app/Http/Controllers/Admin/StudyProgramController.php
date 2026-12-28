<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;

class StudyProgramController extends CrudController
{
    protected string $model = StudyProgram::class;

    protected string $requestClass = StudyProgramRequest::class;

    protected string $title = 'Program Studi';

    protected string $subtitle = 'Kelola daftar program studi dan akreditasi.';

    protected string $icon = 'school';

    protected string $routeName = 'admin.study-programs';

    protected string $orderColumn = 'sort_order';

    protected string $orderDirection = 'asc';

    protected ?string $slugField = 'slug';

    protected string $slugSource = 'name';

    /** @var list<string> */
    protected array $searchColumns = ['name', 'description', 'degree', 'accreditation'];

    /** @var list<array<string, mixed>> */
    protected array $columns = [
        ['label' => 'Nama', 'value' => 'name'],
        ['label' => 'Gelar', 'value' => 'degree', 'type' => 'chip'],
        ['label' => 'Akreditasi', 'value' => 'accreditation'],
        ['label' => 'Urutan', 'value' => 'sort_order'],
        ['label' => 'Aktif', 'value' => 'is_active', 'type' => 'boolean'],
    ];

    /** @var list<array<string, mixed>> */
    protected array $fields = [
        ['name' => 'name', 'label' => 'Nama Program Studi', 'type' => 'text', 'required' => true],
        ['name' => 'slug', 'label' => 'Slug (opsional, otomatis jika kosong)', 'type' => 'text'],
        ['name' => 'degree', 'label' => 'Gelar', 'type' => 'text', 'col' => 'half'],
        ['name' => 'accreditation', 'label' => 'Akreditasi', 'type' => 'text', 'col' => 'half'],
        ['name' => 'icon', 'label' => 'Ikon Material Symbols', 'type' => 'text'],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'required' => true],
        ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'],
        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
    ];
}
