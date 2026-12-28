<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreNewsRequest;
use App\Http\Requests\Admin\UpdateNewsRequest;
use App\Models\Announcement;
use App\Models\News;
use App\Support\SupabaseStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class NewsController extends Controller
{
    public function __construct(private readonly SupabaseStorage $storage) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('kategori', '');
        $status = (string) $request->query('status', '');

        if (! in_array($category, ['', 'berita', 'pengumuman', 'prestasi'], true)) {
            $category = '';
        }

        if (! in_array($status, ['', News::STATUS_PUBLISHED, News::STATUS_DRAFT], true)) {
            $status = '';
        }

        $rows = collect();

        if (in_array($category, ['', 'berita', 'prestasi'], true)) {
            $newsQuery = News::query()->with('author');

            if ($search !== '') {
                $newsQuery->where(function (Builder $builder) use ($search): void {
                    $builder
                        ->whereLike('title', "%{$search}%")
                        ->orWhereLike('body', "%{$search}%");
                });
            }

            if ($category === 'berita') {
                $newsQuery->where('category', 'Berita');
            } elseif ($category === 'prestasi') {
                $newsQuery->where('category', 'Prestasi');
            }

            if ($status !== '') {
                $newsQuery->where('status', $status);
            }

            $rows = $rows->concat($newsQuery->get()->map(fn (News $item): array => [
                'type' => 'news',
                'id' => $item->id,
                'title' => $item->title,
                'category_label' => $item->category ?: 'Berita',
                'category_class' => $item->category_badge_class,
                'author' => $item->author?->name ?? 'Redaksi Kampus',
                'published_at' => $item->published_at,
                'status_label' => $item->status_label,
                'status_class' => $item->status_badge_class,
                'image_url' => $item->image_url,
                'view_url' => $item->status === News::STATUS_PUBLISHED && $item->published_at?->lte(now())
                    ? route('news.show', $item->slug)
                    : null,
                'edit_url' => route('admin.news.edit', $item),
                'destroy_url' => route('admin.news.destroy', $item),
            ]));
        }

        if (in_array($category, ['', 'pengumuman'], true)) {
            $announcementQuery = Announcement::query()->with('author');

            if ($search !== '') {
                $announcementQuery->where(function (Builder $builder) use ($search): void {
                    $builder
                        ->whereLike('title', "%{$search}%")
                        ->orWhereLike('body', "%{$search}%");
                });
            }

            if ($status !== '') {
                $announcementQuery->where('status', $status);
            }

            $rows = $rows->concat($announcementQuery->get()->map(fn (Announcement $item): array => [
                'type' => 'announcement',
                'id' => $item->id,
                'title' => $item->title,
                'category_label' => 'Pengumuman',
                'category_class' => 'bg-secondary-container text-on-secondary-container',
                'author' => $item->author?->name ?? 'Redaksi Kampus',
                'published_at' => $item->published_at,
                'status_label' => $item->status_label,
                'status_class' => $item->status_badge_class,
                'image_url' => $item->image_url,
                'view_url' => $item->status === Announcement::STATUS_PUBLISHED && $item->published_at?->lte(now())
                    ? route('announcements.show', $item->slug)
                    : null,
                'edit_url' => route('admin.announcements.edit', $item),
                'destroy_url' => route('admin.announcements.destroy', $item),
            ]));
        }

        $rows = $rows
            ->sortByDesc(fn (array $row) => $row['published_at']?->getTimestamp() ?? 0)
            ->values();

        $perPage = 10;
        $page = LengthAwarePaginator::resolveCurrentPage();
        $articles = new LengthAwarePaginator(
            $rows->forPage($page, $perPage)->values(),
            $rows->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ],
        );

        $counts = [
            'all' => News::query()->count() + Announcement::query()->count(),
            'berita' => News::query()->where('category', 'Berita')->count(),
            'pengumuman' => Announcement::query()->count(),
            'prestasi' => News::query()->where('category', 'Prestasi')->count(),
        ];

        return view('pages.admin.news.index', [
            'articles' => $articles,
            'search' => $search,
            'category' => $category,
            'status' => $status,
            'counts' => $counts,
        ]);
    }

    public function create(): View
    {
        return view('pages.admin.news.create', [
            'news' => new News([
                'category' => 'Berita',
                'status' => News::STATUS_PUBLISHED,
                'published_at' => now(),
            ]),
        ]);
    }

    public function store(StoreNewsRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['remove_image']);

        $data['user_id'] = $request->user()->id;

        if ($request->hasFile('image')) {
            $data['image'] = $this->storage->upload($request->file('image'), 'news');
        }

        $news = News::query()->create($data);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita "'.$news->title.'" berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('pages.admin.news.edit', [
            'news' => $news,
        ]);
    }

    public function update(UpdateNewsRequest $request, News $news): RedirectResponse
    {
        $data = $request->validated();
        $removeImage = $request->boolean('remove_image');
        unset($data['remove_image']);

        $data['user_id'] = $request->user()->id;

        $oldImage = $news->image;
        $oldImageWasUploaded = $news->hasUploadedImage();
        $imageChanged = false;

        if ($request->hasFile('image')) {
            $data['image'] = $this->storage->upload($request->file('image'), 'news');
            $imageChanged = true;
        } elseif ($removeImage && $oldImageWasUploaded) {
            $data['image'] = null;
            $imageChanged = true;
        }

        $news->update($data);

        if ($imageChanged && $oldImageWasUploaded && $oldImage) {
            $this->storage->delete($oldImage);
        }

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita "'.$news->title.'" berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $title = $news->title;

        if ($news->hasUploadedImage() && $news->image) {
            $this->storage->delete($news->image);
        }

        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita "'.$title.'" berhasil dihapus.');
    }
}
