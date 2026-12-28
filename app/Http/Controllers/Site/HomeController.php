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
        $profile = CampusProfile::query()->first() ?? new CampusProfile([
            'director_name' => 'Dr. Hj. Ratna Kusumawardani, S.SiT., M.Keb.',
            'director_role' => 'Direktur Akademi Kebidanan Bunda Cendekia',
            'address' => 'Jl. Pendidikan Kesehatan No. 45, Sleman, Daerah Istimewa Yogyakarta 55281',
            'phone' => '(0274) 558-2190',
            'email' => 'info@bundacendekia.ac.id',
            'office_hours' => 'Senin–Jumat, 08.00–16.00 WIB',
        ]);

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
