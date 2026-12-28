<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\LaboratoryRequest;
use App\Models\Laboratory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class LaboratoryController extends CrudController
{
    protected string $model = Laboratory::class;

    protected string $requestClass = LaboratoryRequest::class;

    protected string $title = 'Laboratorium';

    protected string $subtitle = 'Kelola direktori laboratorium fakultas.';

    protected string $icon = 'science';

    protected string $routeName = 'admin.laboratories';

    protected string $orderColumn = 'sort_order';

    protected string $orderDirection = 'asc';

    protected ?string $slugField = 'slug';

    protected string $slugSource = 'name';

    /** @var list<string> */
    protected array $searchColumns = ['name', 'code', 'category', 'location', 'description'];

    /** @var list<string> */
    protected array $uploadFields = ['image'];

    /** @var list<array<string, mixed>> */
    protected array $columns = [
        ['label' => 'Gambar', 'value' => 'image_url', 'type' => 'image'],
        ['label' => 'Nama', 'value' => 'name'],
        ['label' => 'Kode', 'value' => 'code'],
        ['label' => 'Kategori', 'value' => 'category', 'type' => 'chip'],
        ['label' => 'Kapasitas', 'value' => 'capacity'],
        ['label' => 'Aktif', 'value' => 'is_active', 'type' => 'boolean'],
    ];

    /** @var list<array<string, mixed>> */
    protected array $fields = [
        ['name' => 'name', 'label' => 'Nama Laboratorium', 'type' => 'text', 'required' => true],
        ['name' => 'slug', 'label' => 'Slug (opsional, otomatis jika kosong)', 'type' => 'text'],
        ['name' => 'code', 'label' => 'Kode', 'type' => 'text', 'required' => true],
        ['name' => 'category', 'label' => 'Kategori', 'type' => 'text'],
        ['name' => 'location', 'label' => 'Lokasi', 'type' => 'text'],
        ['name' => 'capacity', 'label' => 'Kapasitas', 'type' => 'number'],
        ['name' => 'head', 'label' => 'Penanggung Jawab', 'type' => 'text'],
        ['name' => 'image', 'label' => 'Gambar', 'type' => 'file', 'help' => 'JPG, PNG, atau WebP maksimal 2 MB.'],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea'],
        ['name' => 'facilities', 'label' => 'Fasilitas (satu per baris)', 'type' => 'lines'],
        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
    ];

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function prepareAttributes(Request $request, array $data, ?Model $record = null): array
    {
        if (isset($data['facilities']) && is_array($data['facilities'])) {
            $data['facilities'] = array_values(array_filter($data['facilities']));
        }

        return parent::prepareAttributes($request, $data, $record);
    }
}
