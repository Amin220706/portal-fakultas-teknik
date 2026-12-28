<?php

namespace App\Http\Controllers\Admin\Crud;

use App\Http\Controllers\Admin\CrudController;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Models\User;

abstract class PostCrudController extends CrudController
{
    protected string $model = Post::class;

    protected string $requestClass = PostRequest::class;

    /** @var list<string> */
    protected array $relations = ['author'];

    /** @var list<string> */
    protected array $booleanFields = ['is_featured', 'is_published'];

    /** @var list<string> */
    protected array $searchColumns = ['title', 'excerpt', 'body', 'category', 'author_name'];

    /** @var list<string> */
    protected array $uploadFields = ['image'];

    protected ?string $slugField = 'slug';

    protected string $slugSource = 'title';

    /** @var list<array<string, mixed>> */
    protected array $columns = [
        ['label' => 'Judul', 'value' => 'title'],
        ['label' => 'Kategori', 'value' => 'category', 'type' => 'chip'],
        ['label' => 'Penulis', 'value' => 'author_name'],
        ['label' => 'Terbit', 'value' => 'published_at', 'type' => 'date'],
        ['label' => 'Publikasi', 'value' => 'is_published', 'type' => 'boolean'],
    ];

    /** @var list<array<string, mixed>> */
    protected array $fields = [
        ['name' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true],
        ['name' => 'slug', 'label' => 'Slug (opsional, otomatis jika kosong)', 'type' => 'text'],
        ['name' => 'category', 'label' => 'Kategori', 'type' => 'text'],
        ['name' => 'author_name', 'label' => 'Nama Penulis', 'type' => 'text'],
        ['name' => 'author_id', 'label' => 'Akun Penulis', 'type' => 'author'],
        ['name' => 'published_at', 'label' => 'Tanggal Terbit', 'type' => 'date'],
        ['name' => 'excerpt', 'label' => 'Ringkasan', 'type' => 'textarea'],
        ['name' => 'body', 'label' => 'Isi Konten', 'type' => 'textarea', 'required' => true, 'rows' => 8],
        ['name' => 'image', 'label' => 'Gambar Utama', 'type' => 'file'],
        ['name' => 'is_featured', 'label' => 'Tandai sebagai unggulan', 'type' => 'checkbox'],
        ['name' => 'is_published', 'label' => 'Terbitkan', 'type' => 'checkbox'],
    ];

    /**
     * @return array<string, mixed>
     */
    protected function viewConfig(): array
    {
        return array_merge(parent::viewConfig(), [
            'authorOptions' => User::query()->orderBy('name')->pluck('name', 'id')->all(),
        ]);
    }
}
