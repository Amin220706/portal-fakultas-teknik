<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Laboratory;
use App\Models\LabSchedule;
use App\Models\Page;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * @return array<string, mixed>
     */
    protected function shared(): array
    {
        return [
            'siteName' => 'Fakultas Teknik',
            'siteTagline' => 'Portal Resmi Fakultas Teknik',
            'siteAddress' => 'Jl. Pendidikan No. 1, Kota Akademik, Indonesia 12345',
            'sitePhone' => '(021) 555-0123',
            'siteEmail' => 'info@ft.ac.id',
            'siteLinks' => SiteLink::query()->active()
                ->orderBy('sort_order')->orderBy('id')
                ->get()
                ->map(fn (SiteLink $link): array => [
                    'label' => $link->label,
                    'url' => $link->url,
                ])
                ->all(),
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    protected function leaderData(): ?array
    {
        $page = Page::query()->active()
            ->where('type', Page::TYPE_LEADER)
            ->orderBy('id')
            ->first();

        if (! $page) {
            return null;
        }

        $items = is_array($page->items) ? $page->items : [];

        return [
            'name' => $page->subtitle,
            'title' => $items['position'] ?? '',
            'photo' => $page->photo_url,
            'greeting' => $page->body,
            'quote' => $items['quote'] ?? '',
        ];
    }

    public function home(): View
    {
        return view('public.home', array_merge($this->shared(), [
            'slides' => HeroSlide::query()->active()
                ->orderBy('sort_order')->orderBy('id')->get(),
            'leader' => $this->leaderData(),
            'latestNews' => Post::query()->published()->ofType(Post::TYPE_NEWS)
                ->orderByDesc('published_at')->orderByDesc('id')->limit(3)->get(),
            'announcements' => Post::query()->published()->ofType(Post::TYPE_ANNOUNCEMENT)
                ->orderByDesc('published_at')->orderByDesc('id')->limit(4)->get(),
            'studyPrograms' => StudyProgram::query()->active()
                ->orderBy('sort_order')->orderBy('id')->limit(4)->get(),
            'facilities' => Facility::query()->active()
                ->orderBy('sort_order')->orderBy('id')->limit(4)->get(),
            'testimonials' => Testimonial::query()->active()
                ->orderBy('sort_order')->orderBy('id')->get(),
        ]));
    }

    public function profile(): View
    {
        $visionMission = Page::query()->active()
            ->where('type', Page::TYPE_VISION_MISSION)
            ->orderBy('id')
            ->first();

        $items = is_array($visionMission?->items) ? $visionMission->items : [];

        return view('public.profile', array_merge($this->shared(), [
            'leader' => $this->leaderData(),
            'vision' => $visionMission?->body ?? '',
            'missions' => $items['missions'] ?? [],
            'values' => $items['values'] ?? [],
            'studyProgramCount' => StudyProgram::query()->active()->count(),
            'laboratoryCount' => Laboratory::query()->active()->count(),
        ]));
    }

    public function studyPrograms(): View
    {
        return view('public.study-programs', array_merge($this->shared(), [
            'studyPrograms' => StudyProgram::query()->active()
                ->orderBy('sort_order')->orderBy('id')->get(),
        ]));
    }

    public function facilities(): View
    {
        return view('public.facilities', array_merge($this->shared(), [
            'facilities' => Facility::query()->active()
                ->orderBy('sort_order')->orderBy('id')->get(),
        ]));
    }

    public function newsIndex(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('kategori', ''));

        $news = Post::query()->published()->ofType(Post::TYPE_NEWS)
            ->when($query !== '', function (Builder $builder) use ($query): void {
                $builder->where(function (Builder $builder) use ($query): void {
                    $builder->whereLike('title', '%'.$query.'%')
                        ->orWhereLike('excerpt', '%'.$query.'%')
                        ->orWhereLike('category', '%'.$query.'%');
                });
            })
            ->when($category !== '', fn (Builder $builder) => $builder->where('category', $category))
            ->orderByDesc('published_at')->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        $categories = Post::query()->published()->ofType(Post::TYPE_NEWS)
            ->whereNotNull('category')
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all();

        return view('public.news.index', array_merge($this->shared(), [
            'news' => $news,
            'categories' => $categories,
            'activeCategory' => $category,
            'q' => $query,
        ]));
    }

    public function newsShow(string $slug): View
    {
        $article = Post::query()->published()->ofType(Post::TYPE_NEWS)
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Post::query()->published()->ofType(Post::TYPE_NEWS)
            ->whereKeyNot($article->getKey())
            ->orderByDesc('published_at')->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('public.news.show', array_merge($this->shared(), [
            'article' => $article,
            'related' => $related,
        ]));
    }

    public function laboratories(Request $request): View
    {
        $query = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('kategori', ''));

        $laboratories = Laboratory::query()->active()
            ->when($query !== '', function (Builder $builder) use ($query): void {
                $builder->where(function (Builder $builder) use ($query): void {
                    $builder->whereLike('name', '%'.$query.'%')
                        ->orWhereLike('code', '%'.$query.'%')
                        ->orWhereLike('description', '%'.$query.'%');
                });
            })
            ->when($category !== '', fn (Builder $builder) => $builder->where('category', $category))
            ->orderBy('sort_order')->orderBy('id')
            ->get();

        $categories = Laboratory::query()->active()
            ->whereNotNull('category')
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all();

        $schedules = LabSchedule::query()
            ->with('laboratory')
            ->whereIn('laboratory_id', $laboratories->pluck('id'))
            ->orderByDesc('date')->orderBy('start_time')
            ->get();

        return view('public.laboratories', array_merge($this->shared(), [
            'laboratories' => $laboratories,
            'schedules' => $schedules,
            'categories' => $categories,
            'activeCategory' => $category,
            'q' => $query,
        ]));
    }
}
