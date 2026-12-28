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
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PrdAcceptanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_konten_yang_disimpan_admin_tampil_di_halaman_publik(): void
    {
        Storage::fake(config('portal.upload_disk'));

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.hero-slides.store'), [
            'title' => 'Hero dari Admin',
            'eyebrow' => 'Selamat Datang',
            'description' => 'Deskripsi hero dari admin.',
            'is_active' => true,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post(route('admin.leaders.store'), [
            'type' => Page::TYPE_LEADER,
            'title' => 'Sambutan Pimpinan',
            'subtitle' => 'Prof. Dr. Dekan Baru',
            'body' => 'Sambutan resmi dari pimpinan.',
            'items' => ['position' => 'Dekan', 'quote' => 'Berkarya untuk bangsa'],
            'is_active' => true,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post(route('admin.vision-missions.store'), [
            'type' => Page::TYPE_VISION_MISSION,
            'title' => 'Visi dan Misi',
            'body' => 'Visi fakultas yang diperbarui admin.',
            'items' => ['missions' => ['Misi unggulan pertama'], 'values' => ['Integritas|Berintegritas dalam semua kegiatan']],
            'is_active' => true,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post(route('admin.news.store'), [
            'title' => 'Berita Publik dari Admin',
            'body' => 'Isi lengkap berita publik dari admin.',
            'category' => 'Prestasi',
            'author_name' => 'Humas FT',
            'published_at' => '2026-05-01',
            'is_published' => true,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post(route('admin.announcements.store'), [
            'title' => 'Pengumuman Publik dari Admin',
            'body' => 'Pengumuman resmi dari admin.',
            'published_at' => '2026-05-02',
            'is_published' => true,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post(route('admin.study-programs.store'), [
            'name' => 'Teknik Publik',
            'description' => 'Program studi dari admin.',
            'degree' => 'S.T.',
            'is_active' => true,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post(route('admin.facilities.store'), [
            'name' => 'Fasilitas Publik',
            'description' => 'Fasilitas dari admin.',
            'is_active' => true,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post(route('admin.testimonials.store'), [
            'name' => 'Alumni Publik',
            'role' => 'Alumni',
            'quote' => 'Testimoni dari admin.',
            'is_active' => true,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post(route('admin.site-links.store'), [
            'label' => 'SIAKAD Publik',
            'url' => 'https://siakad.example.test',
            'is_active' => true,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Hero dari Admin')
            ->assertSee('Prof. Dr. Dekan Baru')
            ->assertSee('Sambutan resmi dari pimpinan.')
            ->assertSee('Berkarya untuk bangsa')
            ->assertSee('Berita Publik dari Admin')
            ->assertSee('Pengumuman Publik dari Admin')
            ->assertSee('Teknik Publik')
            ->assertSee('Fasilitas Publik')
            ->assertSee('Testimoni dari admin.')
            ->assertSee('SIAKAD Publik');

        $this->get(route('profile'))
            ->assertOk()
            ->assertSee('Visi fakultas yang diperbarui admin.')
            ->assertSee('Misi unggulan pertama')
            ->assertSee('Berintegritas dalam semua kegiatan');

        $this->get(route('study-programs'))
            ->assertOk()
            ->assertSee('Program studi dari admin.');

        $this->get(route('facilities'))
            ->assertOk()
            ->assertSee('Fasilitas dari admin.');

        $this->get(route('news.index', ['q' => 'Publik dari Admin']))
            ->assertOk()
            ->assertSee('Berita Publik dari Admin');

        $this->get(route('news.show', Post::query()->where('title', 'Berita Publik dari Admin')->firstOrFail()->slug))
            ->assertOk()
            ->assertSee('Isi lengkap berita publik dari admin.');
    }

    public function test_data_laboratorium_dan_jadwal_yang_disimpan_admin_tampil_di_halaman_publik(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.laboratories.store'), [
            'name' => 'Laboratorium Publik',
            'code' => 'LAB-PUB-01',
            'category' => 'Elektronika',
            'location' => 'Gedung B Lt. 2',
            'capacity' => 30,
            'head' => 'Dr. Teknisi',
            'description' => 'Deskripsi laboratorium dari admin.',
            'facilities' => ['Osciloskop', 'Multimeter'],
            'is_active' => true,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $laboratory = Laboratory::query()->where('code', 'LAB-PUB-01')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.lab-schedules.store'), [
            'laboratory_id' => $laboratory->id,
            'activity' => 'Praktikum Publik',
            'borrower' => 'Prodi Teknik Elektro',
            'date' => '2026-06-15',
            'start_time' => '09:00',
            'end_time' => '11:30',
            'status' => LabSchedule::STATUS_APPROVED,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->get(route('laboratories'))
            ->assertOk()
            ->assertSee('Laboratorium Publik')
            ->assertSee('Deskripsi laboratorium dari admin.')
            ->assertSee('Osciloskop')
            ->assertSee('Praktikum Publik')
            ->assertSee('Prodi Teknik Elektro')
            ->assertSee('09:00 - 11:30')
            ->assertSee('Disetujui');

        $this->get(route('laboratories', ['q' => 'LAB-PUB-01']))
            ->assertOk()
            ->assertSee('Laboratorium Publik')
            ->assertDontSee('Laboratorium tidak ditemukan');

        $this->get(route('laboratories', ['kategori' => 'Elektronika']))
            ->assertOk()
            ->assertSee('Laboratorium Publik');
    }

    public function test_editor_ditolak_403_pada_manajemen_pengguna(): void
    {
        $editor = User::factory()->editor()->create([
            'password' => Hash::make('rahasia-editor'),
        ]);
        $target = User::factory()->admin()->create();

        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.create'))->assertForbidden();
        $this->actingAs($editor)->post(route('admin.users.store'), [
            'name' => 'Dilarang',
            'email' => 'dilarang@example.test',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role' => User::ROLE_EDITOR,
        ])->assertForbidden();
        $this->actingAs($editor)->get(route('admin.users.edit', $target->getRouteKey()))->assertForbidden();
        $this->actingAs($editor)->put(route('admin.users.update', $target->getRouteKey()), [
            'name' => 'Dilarang',
            'email' => $target->email,
            'role' => User::ROLE_EDITOR,
        ])->assertForbidden();
        $this->actingAs($editor)->delete(route('admin.users.destroy', $target->getRouteKey()))->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $target->id, 'name' => $target->name]);
        $this->assertDatabaseMissing('users', ['email' => 'dilarang@example.test']);

        foreach ([
            'admin.hero-slides', 'admin.leaders', 'admin.vision-missions',
            'admin.study-programs', 'admin.facilities', 'admin.testimonials',
            'admin.site-links', 'admin.laboratories', 'admin.lab-schedules',
        ] as $routeName) {
            $this->actingAs($editor)->get(route($routeName.'.index'))->assertForbidden();
        }

        $this->actingAs($editor)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee(route('admin.users.index'), false)
            ->assertSee(route('admin.news.index'), false)
            ->assertSee(route('admin.announcements.index'), false);

        $this->actingAs($editor)->get(route('admin.news.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.announcements.index'))->assertOk();
    }

    public function test_tampilan_responsif_pada_lebar_360_dan_1366_piksel(): void
    {
        $this->seed();
        $admin = User::factory()->admin()->create();

        foreach ([route('home'), route('profile'), route('study-programs'), route('facilities'), route('news.index'), route('laboratories')] as $url) {
            $response = $this->get($url)->assertOk();

            $response->assertSee('name="viewport" content="width=device-width, initial-scale=1"', false)
                ->assertSee('container-page')
                ->assertSee('lg:hidden')
                ->assertSee('hidden lg:flex')
                ->assertSee('grid-cols-1');
        }

        $this->get(route('laboratories'))
            ->assertOk()
            ->assertSee('overflow-x-auto')
            ->assertSee('min-w-full');

        foreach ([route('admin.dashboard'), route('admin.news.index'), route('admin.news.create'), route('admin.laboratories.index')] as $url) {
            $this->actingAs($admin)->get($url)
                ->assertOk()
                ->assertSee('name="viewport" content="width=device-width, initial-scale=1"', false)
                ->assertSee('lg:hidden')
                ->assertSee('lg:static lg:translate-x-0')
                ->assertSee('min-w-0 flex-1');
        }
    }

    public function test_validasi_server_csrf_hash_password_paginasi_dan_slug_unik(): void
    {
        $admin = User::factory()->admin()->create();

        $this->assertContains('web', Route::getRoutes()->getByName('admin.news.store')->gatherMiddleware());
        $this->assertContains(
            PreventRequestForgery::class,
            app(Middleware::class)->getMiddlewareGroups()['web']
        );
        $this->get(route('login'))->assertSee('name="_token"', false);
        $this->actingAs($admin)->get(route('admin.news.create'))->assertSee('name="_token"', false);

        $csrf = new class(app(), app('encrypter')) extends PreventRequestForgery
        {
            protected function runningUnitTests()
            {
                return false;
            }
        };

        $request = Request::create('/admin/berita', 'POST');
        $request->setLaravelSession(app('session.store'));

        try {
            $csrf->handle($request, fn () => response('ok'));
            $this->fail('Permintaan tanpa token CSRF seharusnya ditolak.');
        } catch (TokenMismatchException) {
            $this->assertTrue(true);
        }

        $this->actingAs($admin)
            ->from(route('admin.news.create'))
            ->post(route('admin.news.store'), ['title' => '', 'body' => ''])
            ->assertSessionHasErrors(['title', 'body']);

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Pengguna Baru',
            'email' => 'pengguna-baru@example.test',
            'password' => 'sandi-rahasia-123',
            'password_confirmation' => 'sandi-rahasia-123',
            'role' => User::ROLE_EDITOR,
        ])->assertRedirect();

        $created = User::query()->where('email', 'pengguna-baru@example.test')->firstOrFail();
        $this->assertTrue(Hash::check('sandi-rahasia-123', $created->password));
        $this->assertNotSame('sandi-rahasia-123', $created->password);

        for ($i = 1; $i <= 17; $i++) {
            Post::factory()->news()->create([
                'title' => 'Berita Paginasi '.$i,
                'is_published' => true,
            ]);
        }

        $this->actingAs($admin)->get(route('admin.news.index'))
            ->assertOk()
            ->assertSee('Menampilkan')
            ->assertSee('15', false)
            ->assertSee(route('admin.news.index', ['page' => 2]), false);

        $this->actingAs($admin)->post(route('admin.news.store'), [
            'title' => 'Judul Sama',
            'body' => 'Isi pertama.',
            'is_published' => true,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->actingAs($admin)->post(route('admin.news.store'), [
            'title' => 'Judul Sama',
            'body' => 'Isi kedua.',
            'is_published' => true,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $slugs = Post::query()->where('title', 'Judul Sama')->pluck('slug')->all();
        $this->assertCount(2, $slugs);
        $this->assertNotSame($slugs[0], $slugs[1]);
        $this->assertStringEndsWith('-2', $slugs[1]);

        $this->actingAs($admin)
            ->from(route('admin.news.create'))
            ->post(route('admin.news.store'), [
                'title' => 'Judul Berbeda',
                'slug' => $slugs[0],
                'body' => 'Isi dengan slug duplikat.',
            ])->assertSessionHasErrors('slug');
    }

    public function test_admin_login_dashboard_crud_seluruh_modul_dan_tanpa_registrasi_publik(): void
    {
        $this->seed();

        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Publik',
            'email' => 'publik@example.test',
            'password' => 'password',
        ])->assertNotFound();

        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->post(route('login'), [
            'email' => config('portal.admin_email'),
            'password' => config('portal.admin_password'),
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs(User::query()->where('email', config('portal.admin_email'))->firstOrFail());

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin');

        $modules = [
            'admin.hero-slides', 'admin.leaders', 'admin.vision-missions',
            'admin.news', 'admin.announcements', 'admin.study-programs',
            'admin.facilities', 'admin.testimonials', 'admin.site-links',
            'admin.laboratories', 'admin.lab-schedules', 'admin.users',
        ];

        foreach ($modules as $routeName) {
            $this->get(route($routeName.'.index'))->assertOk();
            $this->get(route($routeName.'.create'))->assertOk();
        }

        $this->assertTrue(HeroSlide::query()->exists());
        $this->assertTrue(Page::query()->exists());
        $this->assertTrue(Post::query()->exists());
        $this->assertTrue(StudyProgram::query()->exists());
        $this->assertTrue(Facility::query()->exists());
        $this->assertTrue(Testimonial::query()->exists());
        $this->assertTrue(SiteLink::query()->exists());
        $this->assertTrue(Laboratory::query()->exists());
        $this->assertTrue(LabSchedule::query()->exists());
    }
}
