<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Crud\PostCrudController;
use App\Models\Post;

class NewsController extends PostCrudController
{
    protected string $title = 'Berita';

    protected string $subtitle = 'Kelola berita yang tampil di halaman publik.';

    protected string $icon = 'article';

    protected string $routeName = 'admin.news';

    /** @var array<string, mixed> */
    protected array $fixed = ['type' => Post::TYPE_NEWS];
}
