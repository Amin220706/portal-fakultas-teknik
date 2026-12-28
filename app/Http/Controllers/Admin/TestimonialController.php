<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Testimonial;

class TestimonialController extends CrudController
{
    protected string $model = Testimonial::class;

    protected string $requestClass = TestimonialRequest::class;

    protected string $title = 'Testimoni';

    protected string $subtitle = 'Kelola testimoni alumni, mahasiswa, dan mitra.';

    protected string $icon = 'format_quote';

    protected string $routeName = 'admin.testimonials';

    protected string $orderColumn = 'sort_order';

    protected string $orderDirection = 'asc';

    /** @var list<string> */
    protected array $searchColumns = ['name', 'role', 'quote'];

    /** @var list<string> */
    protected array $uploadFields = ['photo'];

    /** @var list<array<string, mixed>> */
    protected array $columns = [
        ['label' => 'Foto', 'value' => 'photo_url', 'type' => 'image'],
        ['label' => 'Nama', 'value' => 'name'],
        ['label' => 'Peran', 'value' => 'role'],
        ['label' => 'Urutan', 'value' => 'sort_order'],
        ['label' => 'Aktif', 'value' => 'is_active', 'type' => 'boolean'],
    ];

    /** @var list<array<string, mixed>> */
    protected array $fields = [
        ['name' => 'name', 'label' => 'Nama', 'type' => 'text', 'required' => true],
        ['name' => 'role', 'label' => 'Peran / Jabatan', 'type' => 'text'],
        ['name' => 'photo', 'label' => 'Foto', 'type' => 'file', 'help' => 'JPG, PNG, atau WebP maksimal 2 MB.'],
        ['name' => 'quote', 'label' => 'Kutipan', 'type' => 'textarea', 'required' => true],
        ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'],
        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
    ];
}
