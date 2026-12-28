@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('subtitle', 'Ringkasan operasional portal berita dan jadwal laboratorium')

@section('content')
    @php
        $newsCount = App\Models\Post::published()->ofType(App\Models\Post::TYPE_NEWS)->count();
        $announcementCount = App\Models\Post::published()->ofType(App\Models\Post::TYPE_ANNOUNCEMENT)->count();
        $labCount = App\Models\Laboratory::active()->count();
        $pendingSchedules = App\Models\LabSchedule::forStatus(App\Models\LabSchedule::STATUS_PENDING)->count();
    @endphp

    <section aria-label="Ringkasan Metrik" class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <article class="card p-5 flex flex-col gap-3">
            <header class="flex items-center justify-between gap-2">
                <h2 class="text-sm font-medium text-on-surface-muted">Berita Terbit</h2>
                <span class="material-symbols-outlined text-[22px] text-primary" aria-hidden="true">article</span>
            </header>
            <p class="font-display text-3xl font-extrabold text-primary tabular-nums">{{ $newsCount }}</p>
            <p class="text-xs text-on-surface-muted">Artikel berita dipublikasikan</p>
        </article>

        <article class="card p-5 flex flex-col gap-3">
            <header class="flex items-center justify-between gap-2">
                <h2 class="text-sm font-medium text-on-surface-muted">Pengumuman</h2>
                <span class="material-symbols-outlined text-[22px] text-primary" aria-hidden="true">campaign</span>
            </header>
            <p class="font-display text-3xl font-extrabold text-primary tabular-nums">{{ $announcementCount }}</p>
            <p class="text-xs text-on-surface-muted">Pengumuman aktif</p>
        </article>

        <article class="card p-5 flex flex-col gap-3">
            <header class="flex items-center justify-between gap-2">
                <h2 class="text-sm font-medium text-on-surface-muted">Laboratorium Aktif</h2>
                <span class="material-symbols-outlined text-[22px] text-primary" aria-hidden="true">science</span>
            </header>
            <p class="font-display text-3xl font-extrabold text-primary tabular-nums">{{ $labCount }}</p>
            <p class="text-xs text-on-surface-muted">Tersedia di direktori publik</p>
        </article>

        <article class="card p-5 flex flex-col gap-3">
            <header class="flex items-center justify-between gap-2">
                <h2 class="text-sm font-medium text-on-surface-muted">Antrean Peminjaman</h2>
                <span class="material-symbols-outlined text-[22px] text-warning" aria-hidden="true">pending_actions</span>
            </header>
            <p class="font-display text-3xl font-extrabold text-primary tabular-nums">{{ $pendingSchedules }}</p>
            <p class="text-xs text-on-surface-muted">Berstatus Menunggu</p>
        </article>
    </section>

    <section aria-labelledby="modul-akses" class="mt-8">
        <h2 id="modul-akses" class="font-display text-lg font-extrabold text-primary">Modul yang dapat dikelola</h2>
        <p class="mt-1 text-sm text-on-surface-muted">Pilih modul untuk menambah, mengubah, atau menghapus data.</p>

        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @php
                $modules = [
                    ['label' => 'Berita', 'desc' => 'Artikel berita dan prestasi fakultas.', 'icon' => 'article', 'route' => route('admin.news.index'), 'model' => App\Models\Post::class],
                    ['label' => 'Pengumuman', 'desc' => 'Pengumuman resmi civitas akademika.', 'icon' => 'campaign', 'route' => route('admin.announcements.index'), 'model' => App\Models\Post::class],
                    ['label' => 'Hero Slider', 'desc' => 'Slide utama pada beranda.', 'icon' => 'slideshow', 'route' => route('admin.hero-slides.index'), 'model' => App\Models\HeroSlide::class],
                    ['label' => 'Sambutan Pimpinan', 'desc' => 'Sambutan dan foto pimpinan.', 'icon' => 'record_voice_over', 'route' => route('admin.leaders.index'), 'model' => App\Models\Page::class],
                    ['label' => 'Visi & Misi', 'desc' => 'Visi, misi, dan nilai fakultas.', 'icon' => 'flag', 'route' => route('admin.vision-missions.index'), 'model' => App\Models\Page::class],
                    ['label' => 'Program Studi', 'desc' => 'Daftar program studi dan akreditasi.', 'icon' => 'school', 'route' => route('admin.study-programs.index'), 'model' => App\Models\StudyProgram::class],
                    ['label' => 'Fasilitas', 'desc' => 'Sarana penunjang akademik.', 'icon' => 'apartment', 'route' => route('admin.facilities.index'), 'model' => App\Models\Facility::class],
                    ['label' => 'Testimoni', 'desc' => 'Kutipan alumni, mahasiswa, dan mitra.', 'icon' => 'format_quote', 'route' => route('admin.testimonials.index'), 'model' => App\Models\Testimonial::class],
                    ['label' => 'Tautan', 'desc' => 'Tautan sistem informasi di footer.', 'icon' => 'link', 'route' => route('admin.site-links.index'), 'model' => App\Models\SiteLink::class],
                    ['label' => 'Laboratorium', 'desc' => 'Direktori laboratorium fakultas.', 'icon' => 'science', 'route' => route('admin.laboratories.index'), 'model' => App\Models\Laboratory::class],
                    ['label' => 'Jadwal Peminjaman', 'desc' => 'Jadwal penggunaan laboratorium.', 'icon' => 'calendar_month', 'route' => route('admin.lab-schedules.index'), 'model' => App\Models\LabSchedule::class],
                    ['label' => 'Pengguna', 'desc' => 'Kelola akun admin dan editor.', 'icon' => 'group', 'route' => route('admin.users.index'), 'model' => App\Models\User::class],
                ];
            @endphp

            @foreach ($modules as $module)
                @can('viewAny', $module['model'])
                    <a href="{{ $module['route'] }}" class="card card-hover p-5 flex items-start gap-4">
                        <span class="material-symbols-outlined text-[26px] text-accent" aria-hidden="true">{{ $module['icon'] }}</span>
                        <div>
                            <h3 class="font-display text-base font-bold text-primary">{{ $module['label'] }}</h3>
                            <p class="mt-1 text-xs text-on-surface-muted">{{ $module['desc'] }}</p>
                        </div>
                    </a>
                @endcan
            @endforeach
        </div>
    </section>
@endsection
