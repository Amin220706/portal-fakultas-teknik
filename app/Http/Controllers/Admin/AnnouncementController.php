<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Crud\PostCrudController;
use App\Models\Post;

class AnnouncementController extends PostCrudController
{
    protected string $title = 'Pengumuman';

    protected string $subtitle = 'Kelola pengumuman resmi fakultas.';

    protected string $icon = 'campaign';

    protected string $routeName = 'admin.announcements';

    /** @var array<string, mixed> */
    protected array $fixed = ['type' => Post::TYPE_ANNOUNCEMENT];
}
