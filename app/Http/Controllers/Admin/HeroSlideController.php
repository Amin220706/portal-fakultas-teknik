<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\HeroSlideRequest;
use App\Models\HeroSlide;

class HeroSlideController extends CrudController
{
    protected string $model = HeroSlide::class;

    protected string $requestClass = HeroSlideRequest::class;

    protected string $title = 'Hero Slider';

    protected string $subtitle = 'Kelola slide utama yang tampil di beranda.';

    protected string $icon = 'slideshow';

    protected string $routeName = 'admin.hero-slides';

    protected string $orderColumn = 'sort_order';

    protected string $orderDirection = 'asc';

    /** @var list<string> */
    protected array $searchColumns = ['title', 'eyebrow', 'description'];

    /** @var list<string> */
    protected array $uploadFields = ['image'];

    /** @var list<array<string, mixed>> */
    protected array $columns = [
        ['label' => 'Gambar', 'value' => 'image_url', 'type' => 'image'],
        ['label' => 'Judul', 'value' => 'title'],
        ['label' => 'Eyebrow', 'value' => 'eyebrow'],
        ['label' => 'Urutan', 'value' => 'sort_order'],
        ['label' => 'Aktif', 'value' => 'is_active', 'type' => 'boolean'],
    ];

    /** @var list<array<string, mixed>> */
    protected array $fields = [
        ['name' => 'eyebrow', 'label' => 'Eyebrow', 'type' => 'text'],
        ['name' => 'title', 'label' => 'Judul Slide', 'type' => 'text', 'required' => true],
        ['name' => 'description', 'label' => 'Deskripsi', 'type' => 'textarea'],
        ['name' => 'image', 'label' => 'Gambar Slide', 'type' => 'file', 'help' => 'JPG, PNG, atau WebP maksimal 2 MB.'],
        ['name' => 'primary_label', 'label' => 'Label Tombol Utama', 'type' => 'text', 'col' => 'half'],
        ['name' => 'primary_url', 'label' => 'Tautan Tombol Utama', 'type' => 'text', 'col' => 'half'],
        ['name' => 'secondary_label', 'label' => 'Label Tombol Kedua', 'type' => 'text', 'col' => 'half'],
        ['name' => 'secondary_url', 'label' => 'Tautan Tombol Kedua', 'type' => 'text', 'col' => 'half'],
        ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'],
        ['name' => 'is_active', 'label' => 'Tampilkan di beranda', 'type' => 'checkbox'],
    ];
}
