<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\News;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = Str::lower(trim((string) $request->query('kategori', '')));

        if (! in_array($category, ['', 'berita', 'prestasi'], true)) {
            $category = '';
        }

        $query = News::query()->published()->with('author');

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search): void {
                $builder
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        if ($category === 'berita') {
            $query->where('category', 'Berita');
        } elseif ($category === 'prestasi') {
            $query->where('category', 'Prestasi');
        }

        $news = $query
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        $announcements = Announcement::query()
            ->published()
            ->with('author')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $counts = [
            'all' => News::query()->published()->count(),
            'berita' => News::query()->published()->where('category', 'Berita')->count(),
            'prestasi' => News::query()->published()->where('category', 'Prestasi')->count(),
            'announcements' => Announcement::query()->published()->count(),
        ];

        return view('pages.news.index', [
            'news' => $news,
            'announcements' => $announcements,
            'search' => $search,
            'category' => $category,
            'counts' => $counts,
        ]);
    }

    public function show(string $slug): View
    {
        $news = News::query()
            ->published()
            ->with('author')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedNews = News::query()
            ->published()
            ->where('id', '!=', $news->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $announcements = Announcement::query()
            ->published()
            ->with('author')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('pages.news.show', [
            'news' => $news,
            'relatedNews' => $relatedNews,
            'announcements' => $announcements,
        ]);
    }
}
