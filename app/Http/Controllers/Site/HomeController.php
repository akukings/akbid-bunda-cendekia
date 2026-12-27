<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\CampusProfile;
use App\Models\CommunityService;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $profile = CampusProfile::query()->firstOrFail();

        $news = News::query()
            ->published()
            ->latest('published_at')
            ->limit(2)
            ->get();

        $announcements = Announcement::query()
            ->published()
            ->with('author')
            ->latest('published_at')
            ->limit(3)
            ->get();

        $communityServices = CommunityService::query()
            ->orderByDesc('activity_date')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $studyPrograms = StudyProgram::query()
            ->with(['courses' => fn ($query) => $query->orderBy('semester')->orderBy('code')])
            ->orderBy('id')
            ->get();
        $facilities = Facility::query()->orderBy('id')->get();

        return view('pages.home', [
            'profile' => $profile,
            'news' => $news,
            'announcements' => $announcements,
            'communityServices' => $communityServices,
            'studyPrograms' => $studyPrograms,
            'facilities' => $facilities,
        ]);
    }
}
