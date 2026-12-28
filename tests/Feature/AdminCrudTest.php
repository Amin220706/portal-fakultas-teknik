<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Laboratory;
use App\Models\LabSchedule;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{route: string, payload: array<string, mixed>, model: class-string}>
     */
    private function modules(): array
    {
        return [
            'hero-slides' => [
                'route' => 'admin.hero-slides',
                'payload' => ['title' => 'Slide Uji', 'eyebrow' => 'Beranda', 'description' => 'Deskripsi slide', 'is_active' => true],
                'model' => HeroSlide::class,
            ],
            'leaders' => [
                'route' => 'admin.leaders',
                'payload' => [
                    'type' => Page::TYPE_LEADER,
                    'title' => 'Sambutan Baru',
                    'subtitle' => 'Dr. Ir. Nama Pimpinan',
                    'body' => 'Selamat datang di Fakultas Teknik.',
                    'items' => ['position' => 'Dekan', 'quote' => 'Berkarya bersama'],
                    'is_active' => true,
                ],
                'model' => Page::class,
            ],
            'vision-missions' => [
                'route' => 'admin.vision-missions',
                'payload' => [
                    'type' => Page::TYPE_VISION_MISSION,
                    'title' => 'Visi & Misi Baru',
                    'body' => 'Menjadi fakultas unggul.',
                    'items' => ['missions' => ['Misi satu', 'Misi dua']],
                    'is_active' => true,
                ],
                'model' => Page::class,
            ],
            'news' => [
                'route' => 'admin.news',
                'payload' => [
                    'title' => 'Berita Uji',
                    'body' => 'Isi berita uji.',
                    'category' => 'Akademik',
                    'author_name' => 'Humas FT',
                    'published_at' => '2026-05-01',
                    'is_published' => true,
                ],
                'model' => Post::class,
            ],
            'announcements' => [
                'route' => 'admin.announcements',
                'payload' => [
                    'title' => 'Pengumuman Uji',
                    'body' => 'Isi pengumuman uji.',
                    'category' => 'Layanan',
                    'published_at' => '2026-05-02',
                    'is_published' => true,
                ],
                'model' => Post::class,
            ],
            'study-programs' => [
                'route' => 'admin.study-programs',
                'payload' => ['name' => 'Teknik Uji', 'description' => 'Program studi uji.', 'degree' => 'S.T.'],
                'model' => StudyProgram::class,
            ],
            'facilities' => [
                'route' => 'admin.facilities',
                'payload' => ['name' => 'Fasilitas Uji', 'description' => 'Fasilitas uji.'],
                'model' => Facility::class,
            ],
            'testimonials' => [
                'route' => 'admin.testimonials',
                'payload' => ['name' => 'Alumni Uji', 'role' => 'Alumni', 'quote' => 'Kutipan uji'],
                'model' => Testimonial::class,
            ],
            'site-links' => [
                'route' => 'admin.site-links',
                'payload' => ['label' => 'SIAKAD Uji', 'url' => 'https://siakad.example.test', 'is_active' => true],
                'model' => SiteLink::class,
            ],
            'laboratories' => [
                'route' => 'admin.laboratories',
                'payload' => [
                    'name' => 'Laboratorium Uji',
                    'code' => 'LAB-UJI',
                    'category' => 'Komputer',
                    'description' => 'Laboratorium uji.',
                    'facilities' => ['Komputer', 'Proyektor'],
                    'is_active' => true,
                ],
                'model' => Laboratory::class,
            ],
            'lab-schedules' => [
                'route' => 'admin.lab-schedules',
                'payload' => [],
                'model' => LabSchedule::class,
            ],
            'users' => [
                'route' => 'admin.users',
                'payload' => [
                    'name' => 'Editor Baru',
                    'email' => 'editor-baru@example.test',
                    'password' => 'rahasia123',
                    'password_confirmation' => 'rahasia123',
                    'role' => User::ROLE_EDITOR,
                ],
                'model' => User::class,
            ],
        ];
    }

    public function test_admin_can_open_all_twelve_modules(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();

        foreach ($this->modules() as $module) {
            $this->actingAs($admin)
                ->get(route($module['route'].'.index'))
                ->assertOk()
                ->assertSee($module['route'] === 'admin.users' ? 'Manajemen Pengguna' : 'Tambah', false);

            $this->actingAs($admin)
                ->get(route($module['route'].'.create'))
                ->assertOk();
        }
    }

    public function test_editor_only_accesses_news_and_announcements(): void
    {
        $editor = User::factory()->editor()->create();

        foreach (['admin.news', 'admin.announcements'] as $route) {
            $this->actingAs($editor)->get(route($route.'.index'))->assertOk();
            $this->actingAs($editor)->get(route($route.'.create'))->assertOk();
        }

        foreach ($this->modules() as $key => $module) {
            if (in_array($module['route'], ['admin.news', 'admin.announcements'], true)) {
                continue;
            }

            $this->actingAs($editor)->get(route($module['route'].'.index'))->assertForbidden();
            $this->actingAs($editor)->get(route($module['route'].'.create'))->assertForbidden();
        }

        $this->actingAs($editor)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee(route('admin.users.index'), false)
            ->assertSee(route('admin.news.index'), false)
            ->assertSee(route('admin.announcements.index'), false);
    }

    public function test_admin_can_create_update_and_delete_every_module(): void
    {
        $admin = User::factory()->admin()->create();
        $laboratory = Laboratory::factory()->create();
        $modules = $this->modules();

        foreach ($modules as $key => $module) {
            $payload = $module['payload'];

            if ($key === 'lab-schedules') {
                $payload = [
                    'laboratory_id' => $laboratory->id,
                    'activity' => 'Praktikum Uji',
                    'borrower' => 'Prodi Uji',
                    'date' => '2026-05-10',
                    'start_time' => '08:00',
                    'end_time' => '10:00',
                    'status' => LabSchedule::STATUS_APPROVED,
                ];
            }

            $table = (new $module['model'])->getTable();
            $baseline = $module['model']::query()->count();

            $this->actingAs($admin)
                ->post(route($module['route'].'.store'), $payload)
                ->assertRedirect(route($module['route'].'.index'))
                ->assertSessionHas('status')
                ->assertSessionHasNoErrors();

            $record = $module['model']::query()->latest('id')->firstOrFail();

            $this->assertDatabaseCount($table, $baseline + 1);

            $this->actingAs($admin)
                ->get(route($module['route'].'.edit', $record->getRouteKey()))
                ->assertOk();

            $updatePayload = $payload;
            if ($key === 'users') {
                unset($updatePayload['password'], $updatePayload['password_confirmation']);
            }

            $this->actingAs($admin)
                ->put(route($module['route'].'.update', $record->getRouteKey()), $updatePayload)
                ->assertRedirect(route($module['route'].'.index'))
                ->assertSessionHasNoErrors();

            $this->actingAs($admin)
                ->delete(route($module['route'].'.destroy', $record->getRouteKey()))
                ->assertRedirect(route($module['route'].'.index'));

            $this->assertDatabaseCount($table, $baseline);
        }
    }

    public function test_editor_can_manage_only_news_and_announcements(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)
            ->post(route('admin.news.store'), [
                'title' => 'Berita Editor',
                'body' => 'Isi berita dari editor.',
                'is_published' => true,
            ])
            ->assertRedirect(route('admin.news.index'));

        $post = Post::query()->where('title', 'Berita Editor')->firstOrFail();
        $this->assertSame(Post::TYPE_NEWS, $post->type);

        $this->actingAs($editor)
            ->put(route('admin.news.update', $post->slug), [
                'title' => 'Berita Editor Diperbarui',
                'body' => 'Isi diperbarui.',
            ])
            ->assertRedirect(route('admin.news.index'));

        $this->assertDatabaseHas('posts', ['id' => $post->id, 'title' => 'Berita Editor Diperbarui']);

        $this->actingAs($editor)
            ->post(route('admin.hero-slides.store'), ['title' => 'Dilarang'])
            ->assertForbidden();

        $this->actingAs($editor)
            ->post(route('admin.users.store'), [
                'name' => 'Dilarang',
                'email' => 'dilarang@example.test',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'role' => User::ROLE_EDITOR,
            ])
            ->assertForbidden();
    }

    public function test_unique_slug_is_generated_and_explicit_duplicate_slug_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $modules = $this->modules();

        foreach (['news', 'study-programs', 'facilities', 'laboratories'] as $key) {
            $module = $modules[$key];
            $payload = $module['payload'];

            $this->actingAs($admin)
                ->post(route($module['route'].'.store'), $payload)
                ->assertRedirect()
                ->assertSessionHasNoErrors();

            $secondPayload = $payload;
            if ($key === 'laboratories') {
                $secondPayload['code'] = 'LAB-UJI-2';
            }

            $this->actingAs($admin)
                ->post(route($module['route'].'.store'), $secondPayload)
                ->assertRedirect()
                ->assertSessionHasNoErrors();

            $records = $module['model']::query()->orderBy('id')->get();
            $this->assertCount(2, $records);
            $this->assertNotSame($records[0]->slug, $records[1]->slug);
            $this->assertStringEndsWith('-2', $records[1]->slug);

            $duplicatePayload = $secondPayload;
            if ($key === 'laboratories') {
                $duplicatePayload['code'] = 'LAB-UJI-3';
            }

            $this->actingAs($admin)
                ->from(route($module['route'].'.create'))
                ->post(route($module['route'].'.store'), [...$duplicatePayload, 'slug' => $records[0]->slug])
                ->assertSessionHasErrors('slug');
        }
    }

    public function test_admin_search_uses_where_like_and_paginates(): void
    {
        $admin = User::factory()->admin()->create();

        for ($i = 1; $i <= 18; $i++) {
            Post::factory()->news()->create([
                'title' => 'Berita Unik '.$i,
                'body' => 'Isi berita '.$i,
                'is_published' => true,
            ]);
        }

        $this->actingAs($admin)
            ->get(route('admin.news.index'))
            ->assertOk()
            ->assertSee('Menampilkan')
            ->assertSee('18', false);

        $this->actingAs($admin)
            ->get(route('admin.news.index', ['q' => 'Unik 12']))
            ->assertOk()
            ->assertSee('Berita Unik 12')
            ->assertDontSee('Berita Unik 11');

        $this->assertSame(1, Post::query()->whereLike('title', '%Unik 12%')->count());
    }

    public function test_image_upload_uses_configured_storage_disk(): void
    {
        config()->set('portal.upload_disk', 'local');
        Storage::fake('local');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.hero-slides.store'), [
                'title' => 'Slide Berkas',
                'image' => UploadedFile::fake()->image('slide.jpg', 640, 360),
            ])
            ->assertRedirect(route('admin.hero-slides.index'))
            ->assertSessionHasNoErrors();

        $slide = HeroSlide::query()->firstOrFail();
        $firstPath = $slide->image;
        $this->assertNotNull($firstPath);
        Storage::disk('local')->assertExists($firstPath);
        $this->assertStringContainsString(config('portal.upload_directory').'/', $firstPath);

        $this->actingAs($admin)
            ->put(route('admin.hero-slides.update', $slide->getRouteKey()), [
                'title' => 'Slide Berkas',
                'image' => UploadedFile::fake()->image('baru.jpg', 640, 360),
            ])
            ->assertRedirect(route('admin.hero-slides.index'))
            ->assertSessionHasNoErrors();

        $slide->refresh();
        Storage::disk('local')->assertExists($slide->image);
        $this->assertNotSame($firstPath, $slide->image);
        Storage::disk('local')->assertMissing($firstPath);
    }

    public function test_admin_saved_content_appears_on_public_pages(): void
    {
        Storage::fake(config('portal.upload_disk'));

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.leaders.store'), [
            'type' => Page::TYPE_LEADER,
            'title' => 'Sambutan Publik',
            'subtitle' => 'Prof. Dr. Pimpinan Baru',
            'body' => 'Sambutan yang disimpan admin.',
            'items' => ['position' => 'Dekan Baru', 'quote' => 'Kutipan baru'],
            'is_active' => true,
            'photo' => UploadedFile::fake()->image('pimpinan.jpg', 400, 500),
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post(route('admin.vision-missions.store'), [
            'type' => Page::TYPE_VISION_MISSION,
            'title' => 'Visi Publik',
            'body' => 'Visi yang disimpan admin.',
            'items' => ['missions' => ['Misi publik satu']],
            'is_active' => true,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post(route('admin.news.store'), [
            'title' => 'Berita Publik Uji',
            'body' => 'Isi berita publik uji.',
            'category' => 'Prestasi',
            'author_name' => 'Humas FT',
            'published_at' => '2026-05-01',
            'is_published' => true,
        ])->assertRedirect();

        $this->actingAs($admin)->post(route('admin.announcements.store'), [
            'title' => 'Pengumuman Publik Uji',
            'body' => 'Pengumuman dari admin.',
            'published_at' => '2026-05-02',
            'is_published' => true,
        ])->assertRedirect();

        $this->actingAs($admin)->post(route('admin.hero-slides.store'), [
            'title' => 'Hero Publik Uji',
            'eyebrow' => 'Selamat Datang',
            'is_active' => true,
            'image' => UploadedFile::fake()->image('hero.jpg', 1200, 600),
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post(route('admin.site-links.store'), [
            'label' => 'Portal Uji Publik',
            'url' => 'https://portal.example.test',
            'is_active' => true,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Hero Publik Uji')
            ->assertSee('Prof. Dr. Pimpinan Baru')
            ->assertSee('Sambutan yang disimpan admin.')
            ->assertSee('Kutipan baru')
            ->assertSee('Berita Publik Uji')
            ->assertSee('Pengumuman Publik Uji')
            ->assertSee('Portal Uji Publik');

        $this->get(route('profile'))
            ->assertOk()
            ->assertSee('Visi yang disimpan admin.')
            ->assertSee('Misi publik satu');

        $this->get(route('news.index', ['q' => 'Publik Uji']))
            ->assertOk()
            ->assertSee('Berita Publik Uji');

        $this->get(route('news.show', Post::query()->where('title', 'Berita Publik Uji')->firstOrFail()->slug))
            ->assertOk()
            ->assertSee('Isi berita publik uji.');
    }

    public function test_admin_saved_laboratories_and_schedules_appear_on_public_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.laboratories.store'), [
            'name' => 'Lab Publik Uji',
            'code' => 'LAB-PUB',
            'category' => 'Elektronika',
            'location' => 'Gedung B Lt. 2',
            'capacity' => 30,
            'head' => 'Dr. Teknisi',
            'description' => 'Deskripsi lab publik uji.',
            'facilities' => ['Osciloskop', 'Multimeter'],
            'is_active' => true,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $lab = Laboratory::query()->where('code', 'LAB-PUB')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.lab-schedules.store'), [
            'laboratory_id' => $lab->id,
            'activity' => 'Praktikum Publik Uji',
            'borrower' => 'Prodi Teknik Elektro',
            'date' => '2026-06-15',
            'start_time' => '09:00',
            'end_time' => '11:30',
            'status' => LabSchedule::STATUS_APPROVED,
        ])->assertRedirect();

        $this->get(route('laboratories'))
            ->assertOk()
            ->assertSee('Lab Publik Uji')
            ->assertSee('Deskripsi lab publik uji.')
            ->assertSee('Osciloskop')
            ->assertSee('Praktikum Publik Uji')
            ->assertSee('09:00 - 11:30')
            ->assertSee('Disetujui');

        $this->get(route('laboratories', ['q' => 'LAB-PUB']))
            ->assertOk()
            ->assertSee('Lab Publik Uji');
    }

    public function test_passwords_are_hashed_when_created_and_updated(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Staf Baru',
            'email' => 'staf@example.test',
            'password' => 'kata-sandi-baru',
            'password_confirmation' => 'kata-sandi-baru',
            'role' => User::ROLE_EDITOR,
        ])->assertRedirect();

        $user = User::query()->where('email', 'staf@example.test')->firstOrFail();
        $this->assertTrue(Hash::check('kata-sandi-baru', $user->password));
        $this->assertNotSame('kata-sandi-baru', $user->password);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user->getRouteKey()), [
                'name' => 'Staf Diubah',
                'email' => 'staf@example.test',
                'role' => User::ROLE_EDITOR,
            ])
            ->assertRedirect();

        $user->refresh();
        $this->assertSame('Staf Diubah', $user->name);
        $this->assertTrue(Hash::check('kata-sandi-baru', $user->password));
    }
}
