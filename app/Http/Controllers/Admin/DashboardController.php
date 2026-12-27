<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\CommunityService;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $program = StudyProgram::query()->orderBy('id')->first();

        $latestServices = CommunityService::query()
            ->orderByDesc('activity_date')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $latestNews = News::query()
            ->with('author')
            ->latest('published_at')
            ->limit(3)
            ->get()
            ->map(fn (News $item): array => [
                'title' => $item->title,
                'label' => $item->category ?: 'Berita',
                'label_class' => 'text-primary',
                'published_at' => $item->published_at,
            ]);

        $latestAnnouncements = Announcement::query()
            ->latest('published_at')
            ->limit(3)
            ->get()
            ->map(fn (Announcement $item): array => [
                'title' => $item->title,
                'label' => 'Pengumuman',
                'label_class' => 'text-secondary',
                'published_at' => $item->published_at,
            ]);

        $latestArticles = $latestNews
            ->concat($latestAnnouncements)
            ->sortByDesc(fn (array $item) => $item['published_at']?->getTimestamp() ?? 0)
            ->take(3)
            ->values();

        $facilityCount = Facility::query()->count();
        $readyFacilities = Facility::query()
            ->where('status', Facility::STATUS_READY)
            ->count();

        return view('pages.admin.dashboard.index', [
            'totalServices' => CommunityService::query()->count(),
            'upcomingServices' => CommunityService::query()->upcoming()->count(),
            'doneServices' => CommunityService::query()->done()->count(),
            'totalArticles' => News::query()->count() + Announcement::query()->count(),
            'publishedAnnouncements' => Announcement::query()->published()->count(),
            'studentCount' => $program?->student_count,
            'accreditation' => $program?->accreditation,
            'facilityCount' => $facilityCount,
            'readyFacilities' => $readyFacilities,
            'latestServices' => $latestServices,
            'latestArticles' => $latestArticles,
        ]);
    }
}
