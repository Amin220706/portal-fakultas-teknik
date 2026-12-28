<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;

class FacilityController extends CrudController
{
    protected string $model = Facility::class;

    protected string $requestClass = FacilityRequest::class;

    protected string $title = 'Fasilitas';

    protected string $subtitle = 'Kelola fasilitas penunjang akademik.';

    protected string $icon = 'apartment';

    protected string $routeName = 'admin.facilities';

    protected string $orderColumn = 'sort_order';

    protected string $orderDirection = 'asc';

    protected ?string $slugField = 'slug';

    protected string $slugSource = 'name';

    /** @var list<string> */
    protected array $searchColumns = ['name', 'description', 'icon'];

    /** @var list<string> */
    protected array $uploadFields = ['image'];

    /** @var list<array<string, mixed>> */
    protected array $columns = [
        ['label' => 'Gambar', 'value' => 'image_url', 'type' => 'image'],
        ['label' => 'Nama', 'value' => 'name'],
        ['label' => 'Ikon', 'value' => 'icon'],
        ['label' => 'Urutan', 'value' => 'sort_order'],
        ['label' => 'Aktif', 'value' => 'is_active', 'type' => 'boolean'],
    ];

    /** @var list<array<string, mixed>> */
    protected array $fields = [
        ['name' => 'name', 'label' => 'Nama Fasilitas', 'type' => 'text', 'required' => true],
        ['name' => 'slug', 'label' => 'Slug (opsional, otomatis jika kosong)', 'type' => 'text'],
        ['name' => 'icon', 'label' => 'Ikon Material Symbols', 'type' => 'text'],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea', 'required' => true],
        ['name' => 'image', 'label' => 'Gambar', 'type' => 'file', 'help' => 'JPG, PNG, atau WebP maksimal 2 MB.'],
        ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'],
        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
    ];
}
