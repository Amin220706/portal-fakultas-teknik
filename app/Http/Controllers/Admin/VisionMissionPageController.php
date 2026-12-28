<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Crud\PageCrudController;
use App\Models\Page;

class VisionMissionPageController extends PageCrudController
{
    protected string $title = 'Visi & Misi';

    protected string $subtitle = 'Kelola visi, misi, dan nilai-nilai fakultas.';

    protected string $icon = 'flag';

    protected string $routeName = 'admin.vision-missions';

    /** @var array<string, mixed> */
    protected array $fixed = ['type' => Page::TYPE_VISION_MISSION];
}
