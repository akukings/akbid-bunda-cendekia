<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\News;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('kategori', ''));

        if (! in_array($category, Announcement::categoryOptions(), true)) {
            $category = '';
        }

        $query = Announcement::query()->published()->with('author');

        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search): void {
                $builder
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        if ($category !== '') {
            $query->where('category', $category);
        }

        $announcements = $query
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        $counts = [
            'all' => Announcement::query()->published()->count(),
        ];

        foreach (Announcement::categoryOptions() as $option) {
            $counts[$option] = Announcement::query()
                ->published()
                ->where('category', $option)
                ->count();
        }

        return view('pages.announcements.index', [
            'announcements' => $announcements,
            'search' => $search,
            'category' => $category,
            'counts' => $counts,
        ]);
    }

    public function show(string $slug): View
    {
        $announcement = Announcement::query()
            ->published()
            ->with('author')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedAnnouncements = Announcement::query()
            ->published()
            ->with('author')
            ->where('id', '!=', $announcement->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        $latestNews = News::query()
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('pages.announcements.show', [
            'announcement' => $announcement,
            'relatedAnnouncements' => $relatedAnnouncements,
            'latestNews' => $latestNews,
        ]);
    }
}
