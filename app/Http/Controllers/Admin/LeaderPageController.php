<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Crud\PageCrudController;
use App\Models\Page;

class LeaderPageController extends PageCrudController
{
    protected string $title = 'Sambutan Pimpinan';

    protected string $subtitle = 'Kelola sambutan dan foto pimpinan fakultas.';

    protected string $icon = 'record_voice_over';

    protected string $routeName = 'admin.leaders';

    /** @var array<string, mixed> */
    protected array $fixed = ['type' => Page::TYPE_LEADER];
}
