<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\LaboratoryController;
use App\Http\Controllers\Admin\LabScheduleController;
use App\Http\Controllers\Admin\LeaderPageController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\VisionMissionPageController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Public\PublicController;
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
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profile'])->name('profile');
Route::get('/program-studi', [PublicController::class, 'studyPrograms'])->name('study-programs');
Route::get('/fasilitas', [PublicController::class, 'facilities'])->name('facilities');
Route::get('/berita', [PublicController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PublicController::class, 'newsShow'])->name('news.show');
Route::get('/laboratorium', [PublicController::class, 'laboratories'])->name('laboratories');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::prefix('admin')->name('admin.')->middleware('role:admin,editor')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::middleware('can:viewAny,'.Post::class)->group(function () {
            Route::resource('berita', NewsController::class)->except(['show'])
                ->parameters(['berita' => 'record'])->names('news');
            Route::resource('pengumuman', AnnouncementController::class)->except(['show'])
                ->parameters(['pengumuman' => 'record'])->names('announcements');
        });

        Route::middleware('can:viewAny,'.HeroSlide::class)->group(function () {
            Route::resource('hero-slider', HeroSlideController::class)->except(['show'])
                ->parameters(['hero-slider' => 'record'])->names('hero-slides');
        });

        Route::middleware('can:viewAny,'.Page::class)->group(function () {
            Route::resource('sambutan', LeaderPageController::class)->except(['show'])
                ->parameters(['sambutan' => 'record'])->names('leaders');
            Route::resource('visi-misi', VisionMissionPageController::class)->except(['show'])
                ->parameters(['visi-misi' => 'record'])->names('vision-missions');
        });

        Route::middleware('can:viewAny,'.StudyProgram::class)->group(function () {
            Route::resource('program-studi', StudyProgramController::class)->except(['show'])
                ->parameters(['program-studi' => 'record'])->names('study-programs');
        });

        Route::middleware('can:viewAny,'.Facility::class)->group(function () {
            Route::resource('fasilitas', FacilityController::class)->except(['show'])
                ->parameters(['fasilitas' => 'record'])->names('facilities');
        });

        Route::middleware('can:viewAny,'.Testimonial::class)->group(function () {
            Route::resource('testimoni', TestimonialController::class)->except(['show'])
                ->parameters(['testimoni' => 'record'])->names('testimonials');
        });

        Route::middleware('can:viewAny,'.SiteLink::class)->group(function () {
            Route::resource('tautan', SiteLinkController::class)->except(['show'])
                ->parameters(['tautan' => 'record'])->names('site-links');
        });

        Route::middleware('can:viewAny,'.Laboratory::class)->group(function () {
            Route::resource('laboratorium', LaboratoryController::class)->except(['show'])
                ->parameters(['laboratorium' => 'record'])->names('laboratories');
        });

        Route::middleware('can:viewAny,'.LabSchedule::class)->group(function () {
            Route::resource('jadwal-lab', LabScheduleController::class)->except(['show'])
                ->parameters(['jadwal-lab' => 'record'])->names('lab-schedules');
        });

        Route::middleware('can:viewAny,'.User::class)->group(function () {
            Route::resource('pengguna', UserManagementController::class)->except(['show'])
                ->parameters(['pengguna' => 'record'])->names('users');
        });
    });
});
