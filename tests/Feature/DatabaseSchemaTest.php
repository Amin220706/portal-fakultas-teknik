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
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_prd_tables_exist(): void
    {
        $tables = [
            'users',
            'posts',
            'pages',
            'study_programs',
            'facilities',
            'hero_slides',
            'testimonials',
            'site_links',
            'laboratories',
            'lab_schedules',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Tabel {$table} tidak ditemukan.");
        }
    }

    public function test_admin_account_is_seeded_from_env(): void
    {
        $this->seed(DatabaseSeeder::class);

        $email = config('portal.admin_email');
        $password = config('portal.admin_password');

        $this->assertNotNull($email);
        $this->assertNotNull($password);

        $admin = User::where('email', $email)->firstOrFail();

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($admin->isEditor());
        $this->assertTrue(Hash::check($password, $admin->password));
    }

    public function test_seeder_populates_content_and_relations(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(3, HeroSlide::count());
        $this->assertSame(2, Page::count());
        $this->assertSame(10, Post::count());
        $this->assertSame(6, Post::ofType(Post::TYPE_NEWS)->count());
        $this->assertSame(4, Post::ofType(Post::TYPE_ANNOUNCEMENT)->count());
        $this->assertSame(6, StudyProgram::count());
        $this->assertSame(4, Facility::count());
        $this->assertSame(3, Testimonial::count());
        $this->assertSame(6, SiteLink::count());
        $this->assertSame(6, Laboratory::count());
        $this->assertSame(7, LabSchedule::count());

        $admin = User::where('email', config('portal.admin_email'))->firstOrFail();
        $this->assertSame(10, $admin->posts()->count());

        $lab = Laboratory::where('slug', 'laboratorium-komputer-dasar')->firstOrFail();
        $this->assertIsArray($lab->facilities);
        $this->assertContains('40 PC Desktop', $lab->facilities);
        $this->assertSame(2, $lab->schedules()->count());

        $schedule = LabSchedule::where('activity', 'Praktikum Algoritma & Pemrograman')->firstOrFail();
        $this->assertTrue($schedule->laboratory->is($lab));
        $this->assertSame('08:00:00', $schedule->start_time);
        $this->assertSame('10:30:00', $schedule->end_time);
        $this->assertSame(LabSchedule::STATUS_APPROVED, $schedule->status);

        $visionMission = Page::where('slug', 'visi-misi')->firstOrFail();
        $this->assertIsArray($visionMission->items);
        $this->assertCount(5, $visionMission->items['missions']);
    }

    public function test_seeder_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, User::where('email', config('portal.admin_email'))->count());
        $this->assertSame(10, Post::count());
        $this->assertSame(6, Laboratory::count());
        $this->assertSame(7, LabSchedule::count());
    }

    public function test_factories_and_relations_work(): void
    {
        $editor = User::factory()->editor()->create();
        $posts = Post::factory()->count(2)->for($editor, 'author')->create();
        $this->assertTrue($editor->isEditor());
        $this->assertSame(2, $editor->posts()->count());
        $this->assertTrue($posts->first()->author->is($editor));

        HeroSlide::factory()->create();
        Page::factory()->visionMission()->create();
        StudyProgram::factory()->create();
        Facility::factory()->create();
        Testimonial::factory()->create();
        SiteLink::factory()->create();

        $laboratory = Laboratory::factory()->create();
        $schedule = LabSchedule::factory()->approved()->for($laboratory)->create();

        $this->assertTrue($schedule->laboratory->is($laboratory));
        $this->assertSame(1, $laboratory->schedules()->count());
        $this->assertSame(LabSchedule::STATUS_APPROVED, $schedule->status);
    }

    public function test_unique_slug_and_code_are_enforced(): void
    {
        $laboratory = Laboratory::factory()->create();

        $this->expectException(QueryException::class);

        Laboratory::factory()->create([
            'slug' => $laboratory->slug,
        ]);
    }

    public function test_deleting_laboratory_cascades_schedules(): void
    {
        $laboratory = Laboratory::factory()->create();
        LabSchedule::factory()->count(2)->for($laboratory)->create();

        $laboratory->delete();

        $this->assertSame(0, LabSchedule::where('laboratory_id', $laboratory->id)->count());
    }
}
