<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\SiteLinkRequest;
use App\Models\SiteLink;

class SiteLinkController extends CrudController
{
    protected string $model = SiteLink::class;

    protected string $requestClass = SiteLinkRequest::class;

    protected string $title = 'Tautan Sistem Informasi';

    protected string $subtitle = 'Kelola tautan sistem informasi di footer.';

    protected string $icon = 'link';

    protected string $routeName = 'admin.site-links';

    protected string $orderColumn = 'sort_order';

    protected string $orderDirection = 'asc';

    /** @var list<string> */
    protected array $searchColumns = ['label', 'url'];

    /** @var list<array<string, mixed>> */
    protected array $columns = [
        ['label' => 'Label', 'value' => 'label'],
        ['label' => 'URL', 'value' => 'url'],
        ['label' => 'Urutan', 'value' => 'sort_order'],
        ['label' => 'Aktif', 'value' => 'is_active', 'type' => 'boolean'],
    ];

    /** @var list<array<string, mixed>> */
    protected array $fields = [
        ['name' => 'label', 'label' => 'Label Tautan', 'type' => 'text', 'required' => true],
        ['name' => 'url', 'label' => 'URL', 'type' => 'text', 'required' => true],
        ['name' => 'icon', 'label' => 'Ikon (opsional)', 'type' => 'text'],
        ['name' => 'sort_order', 'label' => 'Urutan', 'type' => 'number'],
        ['name' => 'is_active', 'label' => 'Aktif', 'type' => 'checkbox'],
    ];
}
